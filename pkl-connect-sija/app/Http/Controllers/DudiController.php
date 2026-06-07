<?php

namespace App\Http\Controllers;

use App\Models\Dudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DudiController extends Controller {
    public function index(Request $request) {
        $search = $request->input('search');
        
        // Cari berdasarkan nama_perusahaan
        $dudis = Dudi::when($search, function ($query, $search) {
            return $query->where('nama_perusahaan', 'like', "%{$search}%");
        })->get();

        return view('admin.dudi.index', compact('dudis'));
    }

    public function create() {
        return view('admin.dudi.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'deskripsi' => 'required|string',
            'kuota' => 'required|integer|min:1',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $data = $request->only(['nama_perusahaan', 'alamat', 'deskripsi', 'kuota']);

        if ($request->hasFile('foto')) {
            // Simpan ke folder 'dudi' dalam public storage
            $path = $request->file('foto')->store('dudi', 'public');
            $data['foto_perusahaan'] = $path; // Sesuai dengan kolom di model Dudi
        }

        Dudi::create($data);
        return redirect()->route('admin.dudi.index')->with('success', 'Data DUDI berhasil ditambahkan!');
    }

    public function edit($id) {
        $dudi = Dudi::findOrFail($id);
        return view('admin.dudi.edit', compact('dudi'));
    }

    public function update(Request $request, $id) {
        $dudi = Dudi::findOrFail($id);

        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'deskripsi' => 'required|string',
            'kuota' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $data = $request->only(['nama_perusahaan', 'alamat', 'deskripsi', 'kuota']);

        if ($request->hasFile('foto')) {
            // Hapus file lama jika ada
            if ($dudi->foto_perusahaan) {
                Storage::disk('public')->delete($dudi->foto_perusahaan);
            }
            $path = $request->file('foto')->store('dudi', 'public');
            $data['foto_perusahaan'] = $path; // Sesuai dengan kolom di model Dudi
        }

        $dudi->update($data);
        return redirect()->route('admin.dudi.index')->with('success', 'Data DUDI berhasil diperbarui!');
    }

    public function destroy($id) {
        $dudi = Dudi::findOrFail($id);
        if ($dudi->foto_perusahaan) {
            Storage::disk('public')->delete($dudi->foto_perusahaan);
        }
        $dudi->delete();
        return redirect()->route('admin.dudi.index')->with('success', 'Data DUDI berhasil dihapus!');
    }
}