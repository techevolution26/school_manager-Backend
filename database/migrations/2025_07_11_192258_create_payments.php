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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->index();
            $table->unsignedBigInteger('student_id')->index();
            $table->string('reference')->unique();             // e.g. PAY-ABC123
            $table->date('paid_at');
            $table->decimal('amount', 10, 2);
            $table->enum('method', ['cash','card','bank_transfer','mobile_money','cheque'])->default('cash');
            $table->json('details')->nullable();               // bank code, txn id, etc.
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants');
            $table->foreign('student_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
