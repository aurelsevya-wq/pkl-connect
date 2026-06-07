<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique(); // NIS untuk Siswa, NIP untuk Guru/Staff, 123456 untuk Admin
            $table->string('password');
            $table->enum('role', ['admin', 'siswa', 'kakonsli', 'walikelas', 'guru']);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('users');
    }
};
