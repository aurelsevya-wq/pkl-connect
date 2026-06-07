<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('wali_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama');
            $table->string('nip')->unique();
            $table->string('kelas_diampu'); // "XII SIJA 1" atau "XII SIJA 2"
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('wali_kelas');
    }
};
