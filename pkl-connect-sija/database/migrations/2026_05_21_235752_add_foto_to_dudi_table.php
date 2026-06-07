<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Diubah menjadi 'dudis' agar sesuai dengan tabel di database
        Schema::table('dudis', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('nama_perusahaan');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Diubah menjadi 'dudis' agar sesuai dengan tabel di database
        Schema::table('dudis', function (Blueprint $table) {
            $table->dropColumn('foto');
        });
    }
};