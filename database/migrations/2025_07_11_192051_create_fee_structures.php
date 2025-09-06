<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->index();
            $table->string('code')->unique();           // e.g. “TUITION_STD”, “LAB_FEE”
            $table->string('name');                     // e.g. “Tuition Fee”, “Laboratory Fee”
            $table->decimal('amount', 10, 2);           // base amount
            $table->enum('frequency', ['one_time','termly','yearly'])->default('termly');
            $table->json('applicable_to')->nullable();  // e.g. grade_levels or classes
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_structures');
    }
};
