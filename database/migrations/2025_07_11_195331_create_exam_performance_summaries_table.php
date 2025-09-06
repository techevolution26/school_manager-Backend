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
         Schema::create('exam_performance_summaries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->index();
            $table->unsignedBigInteger('exam_id')->index();
            $table->decimal('average_score',5,2)->default(0);
            $table->decimal('highest_score',5,2)->default(0);
            $table->decimal('lowest_score',5,2)->default(0);
            $table->timestamps();

            $table->unique(['exam_id']);
            $table->foreign('tenant_id')->references('id')->on('tenants');
            $table->foreign('exam_id')->references('id')->on('exams');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_performance_summaries');
    }
};
