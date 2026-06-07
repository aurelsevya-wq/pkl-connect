@extends('layouts.app')

@section('content')
<style>
    /* Styling modern dengan gradasi lembut */
    .profile-card {
        border-radius: 24px;
        border: 1px solid rgba(0,0,0,0.05);
        background: #ffffff;
        box-shadow: 0 20px 40px -10px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    /* Input dibuat terlihat seperti teks biasa yang elegan */
    .display-field {
        background: transparent !important;
        border: none !important;
        font-weight: 600;
        color: #1e293b;
        font-size: 1.1rem;
        pointer-events: none;
        padding-left: 0 !important;
    }

    .icon-box {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #f1f5f9;
        color: #3b82f6;
        margin-right: 15px;
    }
</style>

<div class="container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-8">
            <h2 class="fw-bold text-dark mb-2">Profil Pengguna</h2>
            <p class="text-muted mb-0">Informasi detail profil Kepala Program Keahlian</p>
        </div>
    </div>

    <div class="row g-4">
        {{-- Kartu Data --}}
        <div class="col-lg-7">
            <div class="card profile-card p-4 p-md-5">
                <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-person-badge me-2"></i>Data Identitas</h5>
                
                <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                    <div class="icon-box"><i class="bi bi-person fs-4"></i></div>
                    <div class="w-100">
                        <small class="text-muted fw-bold d-block text-uppercase small">Nama Lengkap</small>
                        <input type="text" class="form-control display-field" value="{{ $kakonsli->nama }}">
                    </div>
                </div>

                <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                    <div class="icon-box" style="background: #eef2ff;"><i class="bi bi-briefcase fs-4"></i></div>
                    <div class="w-100">
                        <small class="text-muted fw-bold d-block text-uppercase small">Jabatan</small>
                        <input type="text" class="form-control display-field" value="{{ $kakonsli->jabatan }}">
                    </div>
                </div>

                <div class="d-flex align-items-center">
                    <div class="icon-box" style="background: #f0fdf4;"><i class="bi bi-card-text fs-4"></i></div>
                    <div class="w-100">
                        <small class="text-muted fw-bold d-block text-uppercase small">NIP</small>
                        <input type="text" class="form-control display-field" value="{{ $kakonsli->nip }}">
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Panel Samping --}}
        <div class="col-lg-5">
            <div class="card profile-card p-4 bg-dark text-white border-0 h-100">
                <div class="d-flex flex-column h-100">
                    <div class="mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex p-3 mb-3">
                            <i class="bi bi-shield-lock fs-3"></i>
                        </div>
                        <h4 class="fw-bold">Keamanan Data</h4>
                        <p class="text-white-50">Sistem ini menggunakan sinkronisasi data terpusat. Informasi profil tidak dapat diubah secara manual untuk menjaga validitas data laporan.</p>
                    </div>
                    
                    <div class="mt-auto pt-4 border-top border-secondary">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-info-circle-fill text-primary me-2"></i>
                            <span class="small text-white-50">Data diperbarui secara otomatis dari sistem kepegawaian.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection