@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="mb-4">
                <h2 class="fw-bold text-dark">Riwayat Pengajuan PKL</h2>
                <p class="text-muted">Berikut adalah status terkini dari pengajuan tempat PKL Anda.</p>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-primary text-white py-3 px-4 border-0">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Status Pengajuan Anda</h5>
                </div>
                <div class="card-body p-4">
                    @if($booking)
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-light p-3 rounded-circle me-3">
                                <i class="bi bi-building fs-3 text-primary"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-1">{{ $booking->dudi->nama_perusahaan ?? 'Perusahaan Tidak Ditemukan' }}</h4>
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                        </div>
                        
                        <hr class="my-3">
                        
                        <div class="row mt-3">
                            <div class="col-sm-6">
                                <p class="text-muted mb-1 small">Tanggal Pengajuan</p>
                                <p class="fw-semibold">{{ $booking->created_at->format('d F Y') }}</p>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-file-earmark-x fs-1 text-muted"></i>
                            <p class="mt-3 text-muted">Belum ada pengajuan PKL yang tercatat.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('siswa.booking.index') }}" class="btn btn-outline-primary px-4 rounded-pill">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar DUDI
                </a>
            </div>
        </div>
    </div>
</div>
@endsection