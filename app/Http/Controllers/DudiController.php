<?php

namespace App\Http\Controllers;

use App\Models\Dudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Guru;

class DudiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $dudis = Dudi::when($search, function ($query, $search) {
            return $query->where('nama_perusahaan', 'like', "%{$search}%");
        })->get();

        return view('admin.dudi.index', compact('dudis'));
    }

   public function create()
{
    $gurus = Guru::where('jabatan', 'Guru Pembimbing')->get();

    return view('admin.dudi.create', compact('gurus'));
}

    public function store(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'deskripsi' => 'required|string',
            'kuota' => 'required|integer|min:1',
            'guru_pembimbing_sekolah' => 'nullable|string|max:255',
            'guru_pembimbing_dudi' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,tidak_aktif',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $data = $request->only([
            'nama_perusahaan',
            'alamat',
            'deskripsi',
            'kuota',
            'guru_pembimbing_sekolah',
            'guru_pembimbing_dudi',
            'status'
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('dudi', 'public');
            $data['foto_perusahaan'] = $path;
        }

        Dudi::create($data);

        return redirect()
            ->route('admin.dudi.index')
            ->with('success', 'Data DUDI berhasil ditambahkan!');
    }

        public function edit($id)
        {
            $dudi = Dudi::findOrFail($id);

            $gurus = Guru::where('jabatan', 'Guru Pembimbing')->get();

            return view('admin.dudi.edit', compact('dudi','gurus'));
        }

    public function update(Request $request, $id)
    {
        $dudi = Dudi::findOrFail($id);

        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'deskripsi' => 'required|string',
            'kuota' => 'required|integer|min:0',
            'guru_pembimbing_sekolah' => 'nullable|string|max:255',
            'guru_pembimbing_dudi' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,tidak_aktif',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $data = $request->only([
            'nama_perusahaan',
            'alamat',
            'deskripsi',
            'kuota',
            'guru_pembimbing_sekolah',
            'guru_pembimbing_dudi',
            'status'
        ]);

        if ($request->hasFile('foto')) {

            if ($dudi->foto_perusahaan) {
                Storage::disk('public')->delete($dudi->foto_perusahaan);
            }

            $path = $request->file('foto')->store('dudi', 'public');
            $data['foto_perusahaan'] = $path;
        }

        $dudi->update($data);

        return redirect()
            ->route('admin.dudi.index')
            ->with('success', 'Data DUDI berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $dudi = Dudi::findOrFail($id);

        if ($dudi->foto_perusahaan) {
            Storage::disk('public')->delete($dudi->foto_perusahaan);
        }

        $dudi->delete();

        return redirect()
            ->route('admin.dudi.index')
            ->with('success', 'Data DUDI berhasil dihapus!');
    }
}