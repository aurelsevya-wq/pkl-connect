<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Imports\SiswaImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller {
    
    public function index(Request $request) {
        $query = Siswa::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                  ->orWhere('nis', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        if ($request->filled('status_pkl')) {
            $query->where('status_pkl', $request->status_pkl);
        }

        $siswas = $query->orderBy('kelas', 'asc')
                ->orderBy('nama', 'asc')
                ->paginate(10)
                ->withQueryString();
        
        return view('admin.siswa.index', compact('siswas'));
    }

    // --- TAMBAHAN: Method show untuk fix Error ---
    public function show($id) {
        return redirect()->route('admin.siswa.index');
    }
    // ----------------------------------------------

    public function create() {
        return view('admin.siswa.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|unique:siswas,nis',
            'kelas' => 'required|string',
            'jurusan' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'username' => $request->nis,
                'password' => Hash::make($request->nis),
                'role' => 'siswa'
            ]);

            Siswa::create([
                'user_id' => $user->id,
                'nama' => $request->nama,
                'nis' => $request->nis,
                'kelas' => $request->kelas,
                'jurusan' => $request->jurusan,
                'jenis_kelamin' => $request->jenis_kelamin,
                'status_pkl' => 'belum'
            ]);
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa berhasil ditambahkan!');
    }

    public function edit($id) {
        $siswa = Siswa::findOrFail($id);
        return view('admin.siswa.edit', compact('siswa'));
    }

    public function update(Request $request, $id) {
        $siswa = Siswa::findOrFail($id);
        
        $request->validate([
            'nis' => 'required|string|unique:siswas,nis,' . $siswa->id,
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'status_pkl' => 'required|in:belum,booking,diterima,ditolak,pending'
        ]);

        DB::transaction(function () use ($request, $siswa) {
            $siswa->update([
                'nis' => $request->nis,
                'nama' => $request->nama,
                'kelas' => $request->kelas,
                'jenis_kelamin' => $request->jenis_kelamin,
                'status_pkl' => $request->status_pkl,
            ]);

            if ($siswa->user) {
                $siswa->user->update(['username' => $request->nis]);
            }
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa berhasil diperbarui!');
    }

    public function kakonsliIndex(Request $request) {
        $query = Siswa::with('user'); 

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                  ->orWhere('nis', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status_pkl')) {
            $query->where('status_pkl', $request->status_pkl);
        }

        $siswas = $query->orderBy('kelas', 'asc')->orderBy('nama', 'asc')->get();
        $groupedSiswas = $siswas->groupBy('kelas');
        
        return view('kakonsli.siswa.index', compact('groupedSiswas'));
    }

    public function walikelasIndex() {
        $kelas = Auth::user()->waliKelas->kelas_diampu;
        $siswaList = Siswa::with('user')->where('kelas', $kelas)->orderBy('nama', 'asc')->get();
        
        return view('walikelas.siswa.index', compact('siswaList', 'kelas'));
    }

    public function destroy($id) {
        $siswa = Siswa::findOrFail($id);
        
        DB::transaction(function () use ($siswa) {
            if ($siswa->user) {
                $siswa->user->delete();
            }
            $siswa->delete();
        });
        
        return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa berhasil dihapus!');
    }

    public function importExcel(Request $request) {
        $request->validate(['file_excel' => 'required|mimes:xlsx,xls,csv|max:5120']);
        try {
            Excel::import(new SiswaImport, $request->file('file_excel'));
            return back()->with('success', 'Data siswa berhasil diimpor!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function exportPdf(Request $request)
    {
        $query = Siswa::query();

        // Jika login sebagai walikelas
        if (Auth::user()->role == 'walikelas') {
            $kelas = Auth::user()->waliKelas->kelas_diampu;
            $query->where('kelas', $kelas);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', "%{$request->search}%")
                ->orWhere('nis', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('kelas') && Auth::user()->role != 'walikelas') {
            $query->where('kelas', $request->kelas);
        }

        if ($request->filled('status_pkl')) {
            $query->where('status_pkl', $request->status_pkl);
        }

        $data = $query->orderBy('nama')->get();

        $pdf = \PDF::loadView('admin.siswa.pdf', compact('data'));

        return $pdf->stream('Data-Siswa-SIJA.pdf');
    }
}