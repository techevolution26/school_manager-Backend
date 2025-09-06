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
        Schema::create('room_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dorm_room_id')->index();
            $table->unsignedBigInteger('student_id')->index();
            $table->date('from_date');
            $table->date('to_date')->nullable();
            $table->timestamps();

            $table->foreign('dorm_room_id')->references('id')->on('dorm_rooms')->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_assignments');
    }
};
