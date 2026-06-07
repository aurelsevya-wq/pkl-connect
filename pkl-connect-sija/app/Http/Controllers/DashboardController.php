<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Dudi;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller {

    // --- DASHBOARD ADMIN ---
    public function admin() {
        $data = [
            'total_siswa'    => Siswa::count(),
            'total_dudi'     => Dudi::count(),
            'total_booking'  => Booking::count(),
            'total_diterima' => Booking::where('status', 'diterima')->count(),
            'total_pending'  => Booking::where('status', 'pending')->count(),
            'total_ditolak'  => Booking::where('status', 'ditolak')->count(),
            'belum_booking'  => Siswa::whereDoesntHave('bookings')->count()
        ];
        return view('admin.dashboard', $data);
    }

    // --- DASHBOARD SISWA ---
    public function siswa() {
        // Mengambil data siswa terbaru
        $siswa = \App\Models\Siswa::where('user_id', Auth::id())->first();
        
        return view('siswa.dashboard', compact('siswa'));
    }

    // --- DASHBOARD KAKONSLI ---
    public function kakonsli() {
        $kakonsli = Auth::user()->kakonsli;
        
        // Perbaikan: Menghitung total semua riwayat booking (sesuai dengan tabel riwayat)
        $data = [
            'total_siswa'   => Siswa::count(),
            'total_booking' => Booking::count(), // Menggunakan Booking::count() agar sama dengan tabel riwayat
            'diterima'      => Booking::where('status', 'diterima')->count(),
            'pending'       => Booking::where('status', 'pending')->count(),
            'ditolak'       => Booking::where('status', 'ditolak')->count()
        ];
        
        return view('kakonsli.dashboard', compact('kakonsli', 'data'));
    }

   // --- DASHBOARD WALI KELAS ---
    public function walikelas() {
        $walikelas = Auth::user()->waliKelas;
        if (!$walikelas) return redirect()->back()->with('error', 'Data profil wali kelas tidak ditemukan.');

        $kelas = $walikelas->kelas_diampu;
        
        $data = [
            'total_siswa'   => Siswa::where('kelas', $kelas)->count(),
            'belum_booking' => Siswa::where('kelas', $kelas)->where('status_pkl', 'belum')->count(),
            'pending'       => Siswa::where('kelas', $kelas)->where('status_pkl', 'booking')->count(),
            'disetujui'     => Siswa::where('kelas', $kelas)->where('status_pkl', 'diterima')->count(),
            // Memperbaiki logika ditolak agar hanya menghitung siswa di kelas tersebut:
            'ditolak'       => Siswa::where('kelas', $kelas)->where('status_pkl', 'ditolak')->count()
        ];
        
        return view('walikelas.dashboard', compact('walikelas', 'data'));
    }
}