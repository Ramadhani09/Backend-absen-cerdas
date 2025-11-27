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
        Schema::create('students', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nis', 20)->unique()->comment('Nomor Induk Siswa untuk Login');
            $table->string('name', 255);
            $table->unsignedBigInteger('class_id')->comment('Foreign Key ke classes.id');
            $table->string('password', 255)->comment('Password ter-hash');
            $table->timestamps();

            $table->foreign('class_id')->references('id')->on('classes')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
