<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\{
    AuthController, DashboardController, DudiController, BookingController, 
    SiswaController, ProfileSiswaController, ProfileKakonsliController, 
    ProfileWalikelasController, ExportPdfController, DeveloperController, GuruController
};

// Auth & Welcome Routes
Route::get('/', [WelcomeController::class, 'index'])->name('welcome'); // Halaman Utama
Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); // Login pindah ke /login
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Developer Team
Route::get('/developer-team', [DeveloperController::class, 'index'])->name('developer.team');

// Group Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    
    // Route khusus dipindahkan ke atas agar tidak terbaca sebagai parameter oleh resource
    Route::post('/siswa/import', [SiswaController::class, 'importExcel'])->name('siswa.import');
    Route::get('/siswa/export-pdf', [SiswaController::class, 'exportPdf'])->name('siswa.export.pdf');
    
    Route::resource('dudi', DudiController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('guru', GuruController::class);
    
    Route::get('/booking', [BookingController::class, 'adminIndex'])->name('booking.index');
    Route::post('/booking/{id}/approve', [BookingController::class, 'approve'])->name('booking.approve');
    Route::post('/booking/{id}/reject', [BookingController::class, 'reject'])->name('booking.reject');
});

// Group Siswa
Route::middleware(['auth', 'siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'siswa'])->name('dashboard');
    Route::get('/profile', [ProfileSiswaController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileSiswaController::class, 'update'])->name('profile.update');
    Route::get('/booking', [BookingController::class, 'siswaIndex'])->name('booking.index');
    Route::post('/booking/{dudiId}', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/riwayat', [BookingController::class, 'siswaRiwayat'])->name('riwayat');
    Route::post('/booking/{id}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
});

// Group Kakonsli
Route::middleware(['auth', 'kakonsli'])->prefix('kakonsli')->name('kakonsli.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'kakonsli'])->name('dashboard');
    Route::get('/profile', [ProfileKakonsliController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileKakonsliController::class, 'update'])->name('profile.update');
    Route::get('/siswa', [SiswaController::class, 'kakonsliIndex'])->name('siswa.index');
    Route::get('/booking', [BookingController::class, 'kakonsliIndex'])->name('booking.index');
    Route::get('/export/pdf', [ExportPdfController::class, 'kakonsliExport'])->name('export.pdf');
    Route::get('/booking/export', [ExportPdfController::class, 'kakonsliBookingExport'])->name('booking.export');
});

// Group Wali Kelas
Route::middleware(['auth', 'walikelas'])->prefix('walikelas')->name('walikelas.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'walikelas'])->name('dashboard');

    Route::get('/profile', [ProfileWalikelasController::class, 'index'])->name('profile');

    Route::post('/profile/update', [ProfileWalikelasController::class, 'update'])->name('profile.update');

    Route::get('/siswa', [SiswaController::class, 'walikelasIndex'])->name('siswa.index');

    Route::get('/booking', [BookingController::class, 'walikelasRiwayat'])->name('booking.riwayat');

    // INI YANG DIGANTI
    Route::get('/siswa/export-pdf', [ExportPdfController::class, 'walikelasExport'])
        ->name('siswa.export.pdf');

    Route::get('/booking/export-pdf', [ExportPdfController::class, 'kakonsliBookingExport'])
        ->name('booking.export.pdf');
});
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])
    ->name('profile');

    Route::post('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])
    ->name('profile.password');