@extends('layouts.app')

@section('content')
<style>
    .profile-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .profile-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06);
    }

    .data-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.25rem;
        position: relative;
        overflow: hidden;
        transition: all 0.25s ease;
    }

    .data-box:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    /* Aksen garis vertikal tebal di kiri */
    .data-box::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: #0284c7; /* Warna utama biru modern */
    }

    .data-box.box-nip::before { background: #64748b; }
    .data-box.box-kelas::before { background: #10b981; }
    .data-box.box-username::before { background: #f59e0b; }

    .data-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 0.35rem;
    }

    .data-value {
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
    }

    .notice-box {
        background-color: #f0fdf4;
        border: 1px dashed #bbf7d0;
        border-radius: 12px;
    }
</style>

<div class="container-fluid py-4" style="max-width: 1200px;">
    <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
        <div class="p-2 bg-primary bg-opacity-10 rounded-3 me-3 text-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-person-badge" viewBox="0 0 16 16">
                <path d="M6.5 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1zM11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                <path d="M4.5 0A2.5 2.5 0 0 0 2 2.5V14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2.5A2.5 2.5 0 0 0 11.5 0zM3 2.5A1.5 1.5 0 0 1 4.5 1h7A1.5 1.5 0 0 1 13 2.5V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>
                <path d="M2 11.5a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5"/>
            </svg>
        </div>
        <div>
            <h3 class="fw-bold text-dark mb-0" style="letter-spacing: -0.5px;">Profil Wali Kelas</h3>
            <p class="text-muted small mb-0">Manajemen data diri dan otorisasi tingkat kelas dalam sistem PKL Connect.</p>
        </div>
    </div>

    <div class="card profile-card border-0">
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('walikelas.profile.update') }}" method="POST">
                @csrf
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="data-box box-nama">
                            <div class="data-label">Nama Lengkap</div>
                            <div class="data-value">{{ $walikelas->nama }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="data-box box-nip">
                            <div class="data-label">Nomor Induk Pegawai (NIP)</div>
                            <div class="data-value">{{ $walikelas->nip }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="data-box box-kelas">
                            <div class="data-label">Kelas Yang Diampu</div>
                            <div class="data-value text-success fw-bold">{{ $walikelas->kelas_diampu }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="data-box box-username">
                            <div class="data-label">Username Login</div>
                            <div class="data-value font-monospace text-secondary">{{ Auth::user()->username }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-5 p-4 notice-box">
                    <div class="d-flex align-items-start">
                        <div class="text-success me-3 mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-shield-lock-fill" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.262c-.596 4.477.787 7.795 2.465 9.99a11.8 11.8 0 0 0 2.517 2.453c.386.273.744.482 1.048.625.28.132.581.24.829.24s.548-.108.829-.24a7 7 0 0 0 1.048-.625 11.8 11.8 0 0 0 2.517-2.453c1.678-2.195 3.061-5.513 2.465-9.99a1.54 1.54 0 0 0-1.044-1.263 63 63 0 0 0-2.887-.87C9.843.266 8.69 0 8 0m0 5a1.5 1.5 0 0 1 .5 2.915l.385 1.99a.5.5 0 0 1-.491.595h-.788a.5.5 0 0 1-.49-.595l.384-1.99A1.5 1.5 0 0 1 8 5"/>
                            </svg>
                        </div>
                        <div>
                            <h6 class="fw-bold text-success mb-1" style="font-size: 0.9rem;">Data Terkunci Keamanan Sistem</h6>
                            <p class="text-muted small mb-0 line-height-base">
                                Untuk menjaga integritas data pelaporan prakerin, data profil di atas diatur secara otomatis oleh sistem. Jika terdapat kesalahan penulisan nama, NIP, atau kelas, silakan ajukan laporan perubahan data melalui <span class="fw-bold text-dark">Tim Admin PKL Connect</span>.
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection