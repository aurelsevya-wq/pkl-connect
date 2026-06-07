<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Booking; // Tambahkan ini
use App\Models\WaliKelas;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportPdfController extends Controller {
    
    public function kakonsliExport(Request $request) {
        $status = $request->query('status_pkl'); // Sesuaikan dengan filter status
        $query = Siswa::with('bookings.dudi');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")->orWhere('nis', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        if ($status && $status !== 'all') {
            $query->where('status_pkl', $status);
        }

        $siswas = $query->get();
        $title = "LAPORAN STATUS PKL - SELURUH SISWA SIJA";
        
        $pdf = Pdf::loadView('pdf.laporan', compact('siswas', 'title'));
        return $pdf->download('laporan-pkl-kakonsli-' . date('YmdHis') . '.pdf');
    }

    public function kakonsliBookingExport(Request $request) {
        $query = Booking::with(['siswa', 'dudi']);

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('siswa', function($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%");
            })->orWhereHas('dudi', function($q) use ($search) {
                $q->where('nama_perusahaan', 'LIKE', "%{$search}%");
            });
        }

        // Filter status booking
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->get();
        $title = "LAPORAN RIWAYAT BOOKING PKL";
        
        $pdf = Pdf::loadView('pdf.laporan-booking', compact('bookings', 'title'));
        return $pdf->download('laporan-booking-pkl-' . date('YmdHis') . '.pdf');
    }

    public function walikelasExport(Request $request) {
        $walikelas = Auth::user()->waliKelas;
        $kelas = $walikelas->kelas_diampu;
        $status = $request->query('status');

        $query = Siswa::where('kelas', $kelas)->with('bookings.dudi');

        if ($status && $status !== 'all') {
            $query->where('status_pkl', $status);
        }

        $siswas = $query->get();
        $title = "LAPORAN STATUS PKL - KELAS " . strtoupper($kelas);

        $pdf = Pdf::loadView('pdf.laporan', compact('siswas', 'title'));
        return $pdf->download('laporan-pkl-kelas-' . date('YmdHis') . '.pdf');
    }
}