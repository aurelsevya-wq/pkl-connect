@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Daftar DUDI Tersedia</h2>
            <p class="text-muted">Cari, periksa sisa kuota, dan ajukan tempat penempatan PKL Anda.</p>
        </div>
        
        <form action="{{ route('siswa.booking.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" class="form-control rounded-pill" placeholder="Cari perusahaan..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary rounded-pill ms-2 px-4">Cari</button>
        </form>
    </div>

    @if($is_locked)
    <div class="alert alert-info py-3 shadow-sm border-0 mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-info-circle-fill fs-3 me-3"></i>
            <div>
                <h6 class="alert-heading fw-bold mb-1">Status Pengajuan Anda Sedang Berjalan / Diterima</h6>
                <span>Anda tidak bisa melakukan pengajuan baru karena status Anda saat ini sedang diproses (Pending) atau sudah Diterima.</span>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        @forelse($dudis as $dudi)
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                
                @php
                    $imagePath = 'storage/' . $dudi->foto_perusahaan;
                    $exists = $dudi->foto_perusahaan && file_exists(public_path($imagePath));
                @endphp
                <div style="height: 180px; overflow: hidden;" class="rounded-top-4">
                    <img src="{{ $exists ? asset($imagePath) : asset('images/default-dudi.png') }}" 
                         class="card-img-top w-100 h-100" style="object-fit: cover;" alt="Foto DUDI">
                </div>

                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">{{ $dudi->nama_perusahaan }}</h5>
                    <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-1"></i> {{ $dudi->alamat }}</p>
                    <p class="small text-secondary" style="height: 60px; overflow: hidden;">{{ Str::limit($dudi->deskripsi, 100) }}</p>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block">Kuota Tersedia</small>
                            <span class="fw-bold text-primary fs-5">{{ $dudi->kuota }} Siswa</span>
                        </div>
                        
                        {{-- Logika Tombol Sederhana --}}
                        @if($is_locked)
                            <button class="btn btn-secondary px-3 rounded-pill" disabled>Terkunci</button>
                        @elseif($dudi->kuota <= 0)
                            <button class="btn btn-danger px-3 rounded-pill" disabled>Penuh</button>
                        @else
                            {{-- Form Kirim Booking --}}
                            <form action="{{ route('siswa.booking.store', $dudi->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary px-3 rounded-pill" 
                                        onclick="return confirm('Yakin ingin mengajukan PKL di {{ $dudi->nama_perusahaan }}?')">
                                    Ajukan PKL
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">Data perusahaan tidak ditemukan.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection