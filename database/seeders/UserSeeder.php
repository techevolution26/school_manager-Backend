<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Tenant;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Ensuring tenants and roles exist
        $primary = Tenant::firstWhere('subdomain', 'primary') ?? Tenant::create(['name'=>'Primary School','subdomain'=>'primary']);
        $roles = Role::pluck('id', 'name')->toArray(); // ['admin' => 1, 'teacher' => 2, ...]

        // Creating an admin user for primary tenant (active)
        $adminEmail = 'techevo404@gmail.com';
        $admin = User::updateOrCreate(
            ['email' => $adminEmail, 'tenant_id' => $primary->id],
            [
                'name' => 'System Admin',
                'password' => Hash::make('tech_resolute26'), // dev password
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        // Attach pivot role_user (tenantized)
        if (isset($roles['admin'])) {
            // If using many-to-many roles relationship
            if (method_exists($admin, 'roles')) {
                $admin->roles()->syncWithoutDetaching([
                    $roles['admin'] => ['tenant_id' => $primary->id]
                ]);
            } else {
                // fallback: set role column already set
            }
        }

        // 2) Create some pending users to exercise Admin UI
        $pendingUsers = [
            ['name'=>'Alice Example','email'=>'alice@example.com','role'=>'teacher'],
            ['name'=>'Exterminator Johns','email'=>'exterminatorjones@gmail.com','role'=>'student'],
        ];

        foreach ($pendingUsers as $pu) {
            $u = User::updateOrCreate(
                ['email' => $pu['email'], 'tenant_id' => $primary->id],
                [
                    'name' => $pu['name'],
                    'password' => Hash::make('password123'),
                    'role' => $pu['role'],
                    'status' => 'pending',
                ]
            );
        }
    }
}
