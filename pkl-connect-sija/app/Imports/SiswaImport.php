<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SiswaImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // 1. Validasi: Lewati baris jika data NIS kosong pada file Excel
        if (!isset($row['nis']) || empty($row['nis'])) {
            return null;
        }

        // 2. Cek apakah siswa dengan NIS tersebut sudah terdaftar di database
        $siswaEksis = Siswa::where('nis', trim($row['nis']))->first();
        if ($siswaEksis) {
            return null; // Lewati jika sudah ada
        }

        // 3. Ambil status akun dari Excel (kolom 'status' atau sejenisnya)
        // Jika di excel tertulis "Tidak Aktif" / "tidak aktif", simpan sebagai 'tidak_aktif'
        $statusInput = isset($row['status']) ? strtolower(trim($row['status'])) : 'aktif';
        $statusAkun = ($statusInput == 'tidak aktif' || $statusInput == 'tidak_aktif') ? 'tidak_aktif' : 'aktif';

        // 4. Ambil dan normalisasi status PKL dari Excel agar tidak kena error "Data truncated"
        $statusPklInput = isset($row['status_pkl']) ? strtolower(trim($row['status_pkl'])) : 'belum';
        if (str_contains($statusPklInput, 'belum') || str_contains($statusPklInput, 'booking')) {
            $statusPkl = 'belum';
        } elseif (str_contains($statusPklInput, 'pending')) {
            $statusPkl = 'pending';
        } elseif (str_contains($statusPklInput, 'terima')) {
            $statusPkl = 'diterima';
        } elseif (str_contains($statusPklInput, 'tolak')) {
            $statusPkl = 'ditolak';
        } else {
            $statusPkl = 'belum';
        }

        // 5. Buat akun User otomatis dengan status dinamis sesuai Excel
        $user = User::create([
            'username' => trim($row['nis']),
            'password' => Hash::make(trim($row['nis'])),
            'role'     => 'siswa',
            'status'   => $statusAkun, // Menyimpan status akun dinamis ('aktif' / 'tidak_aktif')
        ]);

        // 6. Masukkan data profil lengkap siswa ke dalam tabel siswas
        return new Siswa([
            'user_id'       => $user->id,
            'nis'           => trim($row['nis']),
            'nama'          => $row['nama'],
            'kelas'         => $row['kelas'] ?? 'XII SIJA 2',
            'jurusan'       => 'SIJA',
            'jenis_kelamin' => isset($row['jk']) ? strtoupper(trim($row['jk'])) : 'L',
            'status_pkl'    => $statusPkl, 
        ]);
    }
}