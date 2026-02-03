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
        Schema::create('siswa_alumnis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('angkatan')->nullable();
            $table->string('kelas_jurusan')->nullable();
            $table->string('status')->default('siswa');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa_alumnis');
    }
};
