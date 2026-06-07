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
    Schema::table('dudis', function (Blueprint $table) {

        if (!Schema::hasColumn('dudis', 'guru_pembimbing_dudi')) {
            $table->string('guru_pembimbing_dudi')->nullable();
        }

        if (!Schema::hasColumn('dudis', 'guru_pembimbing_sekolah')) {
            $table->string('guru_pembimbing_sekolah')->nullable();
        }

        if (!Schema::hasColumn('dudis', 'status')) {
            $table->enum('status', ['aktif', 'tidak_aktif'])
                  ->default('aktif');
        }

    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dudis', function (Blueprint $table) {
            //
        });
    }
};
