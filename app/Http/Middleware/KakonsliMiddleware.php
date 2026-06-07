<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KakonsliMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Pastikan user sudah login dan rolenya adalah kakonsli
        if (Auth::check() && Auth::user()->role === 'kakonsli') {
            return $next($request);
        }

        // Jika bukan kakonsli, lempar ke halaman login atau dashboard sesuai role masing-masing
        return redirect('/')->with('error', 'Anda tidak memiliki hak akses ke halaman Kepala Program Keahlian.');
    }
}