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
        Schema::create('attendances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('student_id')->comment('Foreign Key ke students.id');
            $table->date('date');
            $table->time('time');
            $table->enum('status', ['Hadir', 'Terlambat', 'Izin', 'Sakit'])->default('Hadir');
            $table->string('device_info', 255)->nullable()->comment('Info device atau IP saat absen (opsional)');
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');

            // Add unique index to prevent double attendance on the same day
            $table->unique(['student_id', 'date'], 'idx_unique_attendance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
