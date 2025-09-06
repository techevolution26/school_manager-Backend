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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->index();
            $table->unsignedBigInteger('student_id')->index();  // users.id
            $table->string('invoice_number')->unique();         // e.g. INV-2025-0001
            $table->date('issued_at');
            $table->date('due_at')->nullable();
            $table->decimal('total_amount', 10, 2);
            $table->enum('status', ['draft','issued','paid','overdue'])->default('draft');
            $table->json('line_items');                         // [{ code, description, amount }, …]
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
        Schema::dropIfExists('invoices');
    }
};
