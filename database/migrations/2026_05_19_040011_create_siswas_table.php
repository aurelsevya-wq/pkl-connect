<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama');
            $table->string('nis')->unique();
            $table->string('kelas'); // "XII SIJA 1" atau "XII SIJA 2"
            $table->string('jurusan'); // SIJA (Sistem Informatika, Jaringan, dan Aplikasi)
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('status_pkl', ['belum', 'booking', 'diterima', 'ditolak', 'pending'])->default('belum');
        });
    }

    public function down(): void {
        Schema::dropIfExists('siswas');
    }
};
