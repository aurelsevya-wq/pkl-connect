<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'nama' => 'Kurnita Listiani,S.Pd.',
                'nip' => '198611182022212008',
                'jabatan' => 'walikelas XII SIJA 1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Herman Efendi, S.Kom, Gr.',
                'nip' => '199104282022211015',
                'jabatan' => 'walikelas XII SIJA 2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ratna Puspita Sari, S.ST.',
                'nip' => '198506032009032003',
                'jabatan' => 'Kepala Program Keahlian',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        foreach ($data as $guru) {
            // Menggunakan query builder agar aman tanpa perlu cek model Guru terlebih dahulu
            DB::table('gurus')->updateOrInsert(
                ['nip' => $guru['nip']],
                $guru
            );
        }
    }
}