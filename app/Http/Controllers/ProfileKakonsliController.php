<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileKakonsliController extends Controller
{
    /**
     * Menampilkan halaman profil Kakonsli
     */
    public function index()
    {
        // Mengambil data kakonsli yang berelasi dengan user yang sedang login
        $kakonsli = Auth::user()->kakonsli;

        // Jika data kakonsli tidak ditemukan (jaga-jaga jika ada eror relasi)
        if (!$kakonsli) {
            return back()->with('error', 'Data profil tidak ditemukan.');
        }

        return view('kakonsli.profile', compact('kakonsli'));
    }

    /**
     * Memperbarui data profil dan password
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $kakonsli = $user->kakonsli;

        // Validasi input
        $request->validate([
            'nama'     => 'required|string|max:255',
            'jabatan'  => 'required|string|max:255',
            'password' => 'nullable|string|min:6|confirmed', // 'confirmed' butuh field password_confirmation di form
        ]);

        // Update data di tabel kakonslis
        $kakonsli->update([
            'nama'    => $request->nama,
            'jabatan' => $request->jabatan,
        ]);

        // Update password jika diisi
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('kakonsli.profile')->with('success', 'Profil berhasil diperbarui!');
    }
}