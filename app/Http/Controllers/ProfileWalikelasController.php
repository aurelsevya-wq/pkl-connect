<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileWalikelasController extends Controller {
    public function index() {
        $walikelas = Auth::user()->waliKelas;
        return view('walikelas.profile', compact('walikelas'));
    }

    public function update(Request $request) {
        $walikelas = Auth::user()->waliKelas;
        $user = Auth::user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $walikelas->update([
            'nama' => $request->nama,
        ]);

        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        return back()->with('success', 'Profil Wali Kelas berhasil diperbarui!');
    }
}
