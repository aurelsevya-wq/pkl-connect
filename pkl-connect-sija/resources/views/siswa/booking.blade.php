@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <h3 class="fw-bold text-dark">Daftar DUDI Tersedia</h3>
        <p class="text-muted">Cari, periksa sisa kuota, dan ajukan tempat penempatan PKL Anda.</p>
    </div>
</div>

@if($hasActiveBooking)
    <div class="alert alert-info py-3 shadow-sm border-0 mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-info-circle-fill fs-3 me-3"></i>
            <div>
                <h6 class="alert-heading fw-bold mb-1">Status Pengajuan Anda Sedang Berjalan</h6>
                <span>Sistem membatasi pendaftaran maksimal 1 pengajuan aktif. Selesaikan atau batalkan pengajuan sebelumnya jika ingin berganti perusahaan.</span>
            </div>
        </div>
    </div>
@endif

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    @forelse($dudis as $dudi)
        <div class="col">
            <div class="card h-100 border-0 shadow-sm p-3">
                <div class="d-flex align-items-center mb-3">
                    <div class="p-3 bg-light rounded-circle text-primary me-3">
                        <i class="bi bi-building fs-3"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-0">{{ $dudi->nama_perusahaan }}</h5>
                        <small class="text-muted"><i class="bi bi-geo-alt-fill me-1"></i>{{ Str::limit($dudi->alamat, 30) }}</small>
                    </div>
                </div>
                <p class="text-muted small mb-3">{{ Str::limit($dudi->deskripsi, 120) }}</p>
                <hr>
                <div class="d-flex justify-content-between align-items-center mt-auto">
                    <div>
                        <span class="text-muted small">Kuota Tersedia</span>
                        <h5 class="fw-bold mb-0 text-primary">{{ $dudi->kuota }} <span class="fs-6 text-muted">Siswa</span></h5>
                    </div>
                    
                    @if($hasActiveBooking)
                        <button class="btn btn-secondary btn-sm" disabled>Ajukan PKL</button>
                    @elseif($dudi->kuota <= 0)
                        <button class="btn btn-danger btn-sm" disabled>Kuota Habis</button>
                    @else
                        <form action="{{ route('siswa.booking.store', $dudi->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">Ajukan PKL</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-building-x fs-1 text-muted"></i>
            <h5 class="mt-3 text-muted">Belum ada data DUDI yang terdaftar.</h5>
        </div>
    @endforelse
</div>
@endsection