<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Siswa;
use App\Models\WaliKelas;
use App\Models\Kakonsli;
use App\Models\Dudi;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'username' => '123456',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);

        // Kakonsli
        $uKakonsli = User::create([
            'username' => '198506032009032003',
            'password' => Hash::make('198506032009032003'),
            'role' => 'kakonsli'
        ]);
        Kakonsli::create([
            'user_id' => $uKakonsli->id,
            'nama' => 'Ratna Puspita Sari, S.ST.',
            'nip' => '198506032009032003',
            'jabatan' => 'Kepala Konsentrasi Keahlian SIJA'
        ]);

        // Wali Kelas XII SIJA 1
        $uWali1 = User::create([
            'username' => '198611182022212008',
            'password' => Hash::make('198611182022212008'),
            'role' => 'walikelas'
        ]);
        WaliKelas::create([
            'user_id' => $uWali1->id,
            'nama' => 'Kurnita Listiani,S.Pd.',
            'nip' => '198611182022212008',
            'kelas_diampu' => 'XII SIJA 1'
        ]);

        // Wali Kelas XII SIJA 2
        $uWali2 = User::create([
            'username' => '199104282022211015',
            'password' => Hash::make('199104282022211015'),
            'role' => 'walikelas'
        ]);
        WaliKelas::create([
            'user_id' => $uWali2->id,
            'nama' => 'Wali XII SIJA 2',
            'nip' => '199104282022211015',
            'kelas_diampu' => 'XII SIJA 2'
        ]);

        // Perusahaan DUDI
        Dudi::create([
            'nama_perusahaan' => 'PT Telkom Indonesia',
            'alamat' => 'Jl. Jend. Gatot Subroto No.17, Jakarta',
            'deskripsi' => 'Perusahaan BUMN telekomunikasi digital terkemuka di Indonesia.',
            'kuota' => 5,
            'foto_perusahaan' => null
        ]);

        Dudi::create([
            'nama_perusahaan' => 'CV Digital Nusantara',
            'alamat' => 'Jl. Soekarno-Hatta No.25, Malang',
            'deskripsi' => 'Software House & Agency pengembangan aplikasi web dan seluler.',
            'kuota' => 3,
            'foto_perusahaan' => null
        ]);

        Dudi::create([
            'nama_perusahaan' => 'PT Malang Techno',
            'alamat' => 'Kawasan Industri Candi Blok A4, Malang',
            'deskripsi' => 'Penyedia infrastruktur jaringan, cloud system dan IoT solutions.',
            'kuota' => 2,
            'foto_perusahaan' => null
        ]);


        // Siswa 1
        $uSiswa1 = User::create([
            'username' => '18427/102/065',
            'password' => Hash::make('18427/102/065'),
            'role' => 'siswa'
        ]);
        Siswa::create([
            'user_id' => $uSiswa1->id,
            'nama' => 'MOCHAMMAD VICKY ISLAMI',
            'nis' => '18427/102/065',
            'kelas' => 'XII SIJA 1',
            'jurusan' => 'SIJA'
        ]);

        // Siswa 2
        $uSiswa2 = User::create([
            'username' => '18453/129/065',
            'password' => Hash::make('218453/129/0652'),
            'role' => 'siswa'
        ]);
        Siswa::create([
            'user_id' => $uSiswa2->id,
            'nama' => 'SILVI ANITASARI',
            'nis' => '218453/129/0652',
            'kelas' => 'XII SIJA 2',
            'jurusan' => 'SIJA'
        ]);
    }
}