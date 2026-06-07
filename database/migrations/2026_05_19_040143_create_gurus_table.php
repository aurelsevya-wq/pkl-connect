<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gurus', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique();
            $table->string('nama');

            $table->enum('jabatan', [
                'Guru Pembimbing',
                'walikelas XII SIJA 1',
                'walikelas XII SIJA 2',
                'Kepala Program Keahlian'
            ]);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gurus');
    }
};