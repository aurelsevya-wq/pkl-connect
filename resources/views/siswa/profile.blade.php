@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <h3 class="fw-bold text-dark">Data Akademis & Akun</h3>
        <p class="text-muted">Periksa informasi profil Anda yang tercatat secara resmi di database.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm p-4 text-center">
            <div class="mb-3">
                <i class="bi bi-person-badge-fill text-primary" style="font-size: 80px;"></i>
            </div>
            <h4 class="fw-bold text-dark">{{ $siswa->nama }}</h4>
            <span class="badge bg-secondary mb-2">{{ $siswa->nis }}</span>
            <hr>
            <div class="text-start">
                <p class="mb-1 text-muted small">Status PKL Saat Ini</p>
                @if($siswa->status_pkl === 'diterima')
                    <span class="badge bg-success w-100 p-2 text-capitalize">Diterima PKL</span>
                @elseif($siswa->status_pkl === 'booking')
                    <span class="badge bg-warning text-dark w-100 p-2 text-capitalize">Sedang Booking</span>
                @else
                    <span class="badge bg-danger w-100 p-2 text-capitalize">Belum Terdaftar</span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold text-dark mb-4">Edit Data Diri & Keamanan</h5>
            
            <form action="{{ route('siswa.profile.update') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ $siswa->nama }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kelas</label>
                        <input type="text" class="form-control bg-light" value="{{ $siswa->kelas }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kompetensi Keahlian (Jurusan)</label>
                        <input type="text" class="form-control bg-light" value="{{ $siswa->jurusan }}" disabled>
                    </div>
                    
                    {{-- Kolom Jenis Kelamin diubah menjadi readonly/disabled agar siswa tidak bisa ubah --}}
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Jenis Kelamin</label>
                        <input type="text" class="form-control bg-light" value="{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}" disabled>
                    </div>
                    
                    <hr class="my-4">

                 
                </div>
            </form>
        </div>
    </div>
</div>
@endsection