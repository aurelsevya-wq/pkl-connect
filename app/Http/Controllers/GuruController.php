<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('gurus');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                  ->orWhere('nip', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('jabatan')) {
            $query->where('jabatan', $request->jabatan);
        }

        $gurus = $query->orderBy('nama', 'asc')->get();

        return view('admin.guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|unique:gurus,nip',
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|in:Guru Pembimbing,walikelas XII SIJA 1,walikelas XII SIJA 2,Kepala Program Keahlian',
        ]);

        DB::table('gurus')->insert([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data Guru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $guru = DB::table('gurus')
            ->where('id', $id)
            ->first();

        if (!$guru) {
            abort(404);
        }

        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nip' => 'required|string|unique:gurus,nip,' . $id,
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|in:Guru Pembimbing,walikelas XII SIJA 1,walikelas XII SIJA 2,Kepala Program Keahlian',
        ]);

        DB::table('gurus')
            ->where('id', $id)
            ->update([
                'nip' => $request->nip,
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data Guru berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('gurus')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data Guru berhasil dihapus!');
    }
}