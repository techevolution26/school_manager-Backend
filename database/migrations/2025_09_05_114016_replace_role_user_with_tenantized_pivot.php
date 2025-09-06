<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ReplaceRoleUserWithTenantizedPivot extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('role_user')) {
            return;
        }

        // 1) create the new table (role_user_new) with the desired schema
        if (! Schema::hasTable('role_user_new')) {
            Schema::create('role_user_new', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('role_id');
                $table->unsignedBigInteger('tenant_id')->nullable();
                $table->timestamps();

                // foreign keys will be added after copy for safety
            });
        }

        // 2) copy rows from old role_user into role_user_new, backfilling tenant_id from users table
        $driver = Schema::getConnection()->getDriverName();

       if ($driver === 'mysql') {
    DB::statement("
        INSERT INTO role_user_new (user_id, role_id, tenant_id, created_at, updated_at)
        SELECT ru.user_id, ru.role_id,
               (SELECT u.tenant_id FROM users u WHERE u.id = ru.user_id LIMIT 1) AS tenant_id,
               NOW() AS created_at, NOW() AS updated_at
        FROM role_user ru
    ");
} elseif ($driver === 'pgsql') {
    DB::statement("
        INSERT INTO role_user_new (user_id, role_id, tenant_id, created_at, updated_at)
        SELECT ru.user_id, ru.role_id,
               u.tenant_id AS tenant_id,
               now() AS created_at, now() AS updated_at
        FROM role_user ru
        LEFT JOIN users u ON u.id = ru.user_id
    ");
} else {
    // sqlite fallback: chunk & insert
    DB::table('role_user')->orderBy('user_id')->chunk(500, function($rows) {
        foreach ($rows as $r) {
            $tenant = DB::table('users')->where('id', $r->user_id)->value('tenant_id');
            DB::table('role_user_new')->insert([
                'user_id' => $r->user_id,
                'role_id' => $r->role_id,
                'tenant_id' => $tenant,
                'created_at' => DB::raw('(SELECT CURRENT_TIMESTAMP)'),
                'updated_at' => DB::raw('(SELECT CURRENT_TIMESTAMP)'),
            ]);
        }
    });
}


        // 3) add indexes and FKs on the new table
        Schema::table('role_user_new', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('role_id');
            $table->index('tenant_id');
            $table->unique(['user_id', 'role_id', 'tenant_id'], 'role_user_user_role_tenant_unique_new');

            // add foreign keys if referenced tables exist
            if (Schema::hasTable('users')) {
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            }
            if (Schema::hasTable('roles')) {
                $table->foreign('role_id')->references('id')->on('roles')->cascadeOnDelete();
            }
            if (Schema::hasTable('tenants')) {
                $table->foreign('tenant_id')->references('id')->on('tenants')->nullOnDelete();
            }
        });

        // Use raw statements to ensure portability
        if ($driver === 'mysql') {
            DB::statement('RENAME TABLE role_user TO role_user_old, role_user_new TO role_user');
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE role_user RENAME TO role_user_old');
            DB::statement('ALTER TABLE role_user_new RENAME TO role_user');
        } else {
            // sqlite: drop old, rename new
            Schema::dropIfExists('role_user');
            Schema::rename('role_user_new', 'role_user');
        }

        // We leave role_user_old present so you can inspect and delete manually after verification.
    }

    public function down()
    {
        // attempt to restore previous state: drop current role_user and rename backup back
        if (Schema::hasTable('role_user_old') && ! Schema::hasTable('role_user')) {
            Schema::rename('role_user_old', 'role_user');
        }

        // if role_user_new still exists and role_user_old does not, you may want to reverse-copy;
        // but restoring perfectly depends on your previous PK structure. Manual restore may be required.
    }
}
