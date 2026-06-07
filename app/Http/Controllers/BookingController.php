<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Dudi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    // --- DASHBOARD SISWA & DAFTAR DUDI ---
    public function siswaIndex(Request $request)
    {
        // Fitur Pencarian DUDI
        $query = Dudi::query();
        if ($request->filled('search')) {
            $query->where('nama_perusahaan', 'LIKE', "%{$request->search}%")
                  ->orWhere('alamat', 'LIKE', "%{$request->search}%");
        }
        $dudis = $query->get();

        $siswa = Siswa::where('user_id', Auth::id())->first();

        // FIX LOGIKA KUNCI: Hanya mengunci jika status booking adalah pending atau diterima
        // Jika statusnya 'ditolak', maka $hasActiveBooking akan bernilai false (bisa daftar lagi)
        $booking = null;
        $is_locked = false;

        if ($siswa) {
            $booking = Booking::where('siswa_id', $siswa->id)
                ->whereIn('status', ['pending', 'diterima'])
                ->first();
            
            if ($booking) {
                $is_locked = true;
            }
        }

        // Return ke view dudi index milik siswa
        return view('siswa.dudi.index', compact('dudis', 'booking', 'is_locked'));
    }

    // --- STORE BOOKING ---
    // Route: POST /siswa/booking/{dudiId}
    public function store(Request $request, $dudiId)
    {
        $siswa = Siswa::where('user_id', Auth::id())->first();

        if (!$siswa) {
            return back()->with('error', 'Data siswa tidak ditemukan.');
        }

        $sudahBooking = Booking::where('siswa_id', $siswa->id)
            ->whereIn('status', ['pending', 'diterima'])
            ->exists();

        if ($sudahBooking) {
            return back()->with('error', 'Anda sudah memiliki pengajuan PKL yang aktif.');
        }

        $dudi = Dudi::findOrFail($dudiId);

        if ($dudi->status != 'aktif') {
            return back()->with(
                'error',
                'Perusahaan sedang tidak menerima siswa PKL.'
            );
        }

        if ($dudi->kuota <= 0) {
            return back()->with('error', 'Maaf, kuota DUDI ini sudah penuh.');
        }

        DB::transaction(function () use ($siswa, $dudi) {

            Booking::create([
                'siswa_id' => $siswa->id,
                'dudi_id' => $dudi->id,
                'status' => 'pending'
            ]);

            $dudi->decrement('kuota');

            $siswa->update([
                'status_pkl' => 'booking'
            ]);
        });

        return back()->with(
            'success',
            'Pengajuan PKL berhasil dikirim! Menunggu persetujuan.'
        );
    }

    // --- CANCEL BOOKING ---
    public function cancel(Request $request, $id)
    {
        $siswa = Siswa::where('user_id', Auth::id())->first();

        $booking = Booking::where('id', $id)
            ->where('siswa_id', $siswa->id ?? null)
            ->firstOrFail();

        DB::transaction(function () use ($booking, $siswa) {

            if ($booking->dudi) {
                $booking->dudi->increment('kuota');
            }

            $booking->delete();

            if ($siswa) {
                $siswa->update([
                    'status_pkl' => 'belum'
                ]);
            }
        });

        return back()->with(
            'success',
            'Pengajuan PKL berhasil dibatalkan.'
        );
    }

    // --- RIWAYAT SISWA ---
    public function siswaRiwayat()
    {
        $siswa = Siswa::where('user_id', Auth::id())->first();

        $bookings = Booking::where('siswa_id', $siswa->id ?? null)
            ->with(['dudi'])
            ->latest()
            ->get();

        return view('siswa.riwayat', compact('bookings'));
    }

    // --- DASHBOARD ADMIN ---
    public function adminIndex(Request $request)
    {
        $bookings = Booking::with(['siswa', 'dudi'])
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->latest()->get();
        return view('admin.booking.index', compact('bookings'));
    }

    // --- DASHBOARD KAKONSLI ---
    public function kakonsliIndex(Request $request)
    {
        $bookings = Booking::with(['siswa', 'dudi'])
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->latest()->get();
        return view('kakonsli.booking.index', compact('bookings'));
    }

    // --- KHUSUS WALI KELAS ---
    public function walikelasRiwayat(Request $request)
    {
        $walikelas = Auth::user()->waliKelas;
        if (!$walikelas) return back()->with('error', 'Data wali kelas tidak ditemukan.');

        $kelas = $walikelas->kelas_diampu;

        $bookings = Booking::whereHas('siswa', function ($q) use ($kelas) {
            $q->where('kelas', $kelas);
        })
        ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
        ->with(['siswa', 'dudi'])
        ->latest()
        ->get();

        return view('walikelas.riwayat.index', compact('bookings'));
    }

    // --- PDF EXPORT ---
    public function exportPdfWalikelas()
    {
        $walikelas = Auth::user()->waliKelas;
        if (!$walikelas) return back()->with('error', 'Data tidak ditemukan.');

        $kelas = $walikelas->kelas_diampu;

        $bookings = Booking::whereHas('siswa', function ($q) use ($kelas) {
            $q->where('kelas', $kelas);
        })->with(['siswa', 'dudi'])->get();

        $pdf = Pdf::loadView('walikelas.riwayat.pdf', compact('bookings', 'walikelas'));
        return $pdf->download('Laporan_PKL_' . $kelas . '.pdf');
    }

    // --- PDF EXPORT KAKONSLI ---
    public function exportPdfKakonsli()
    {
        $bookings = Booking::with(['siswa', 'dudi'])->latest()->get();
        $pdf = Pdf::loadView('kakonsli.riwayat.pdf', compact('bookings'));
        return $pdf->download('Laporan_PKL_Seluruh_Siswa.pdf');
    }

    // --- AKSI ADMIN/KAKONSLI ---
    public function approve($id)
    {
        return DB::transaction(function () use ($id) {

            $booking = Booking::findOrFail($id);

            $booking->update([
                'status' => 'diterima'
            ]);

            if ($booking->siswa) {
                $booking->siswa->update([
                    'status_pkl' => 'diterima'
                ]);
            }

            return back()->with(
                'success',
                'Pengajuan disetujui.'
            );
        });
    }

    public function reject($id)
    {
        return DB::transaction(function () use ($id) {

            $booking = Booking::findOrFail($id);

            $booking->update([
                'status' => 'ditolak'
            ]);

            if ($booking->siswa) {
                $booking->siswa->update([
                    'status_pkl' => 'ditolak'
                ]);
            }

            if ($booking->dudi) {
                $booking->dudi->increment('kuota');
            }

            return back()->with(
                'success',
                'Pengajuan ditolak.'
            );
        });
    }
}