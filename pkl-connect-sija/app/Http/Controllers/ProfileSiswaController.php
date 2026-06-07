<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileSiswaController extends Controller {
    public function index() {
        $siswa = Auth::user()->siswa;
        return view('siswa.profile', compact('siswa'));
    }

    public function update(Request $request) {
        $siswa = Auth::user()->siswa;
        $user = Auth::user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        // Simpan Data Akademis Inti Siswa
        $siswa->update([
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        // Update Password jika diisi
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        return back()->with('success', 'Profil akademik berhasil diperbarui!');
    }
}
