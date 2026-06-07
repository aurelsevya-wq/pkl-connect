@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-4">Dashboard Siswa</h3>

    <div class="row">
        {{-- CARD STATUS PKL --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body text-center p-4">
                    <h6 class="text-muted">STATUS PKL</h6>
                    <h4 class="fw-bold my-3 text-uppercase">AKTIF</h4>
                    
                    {{-- Logika Badge yang lebih akurat --}}
                    @php
                        $status = strtolower($siswa->status_pkl);
                    @endphp
                    
                    <span class="badge rounded-pill px-3 py-2
                        @if($status == 'diterima') bg-success 
                        @elseif($status == 'ditolak') bg-danger 
                        @elseif($status == 'booking') bg-info text-dark
                        @elseif($status == 'pending') bg-warning text-dark
                        @else bg-secondary @endif">
                        {{ $status == 'belum' ? 'Belum Booking' : ucfirst($status) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- CARD INFORMASI BOOKING TERAKHIR --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h6 class="text-muted mb-3">Informasi Booking Terakhir</h6>
                    
                    @php $latest = $siswa->latestBooking; @endphp
                    
                    @if($latest)
                        <div class="d-flex align-items-center">
                            <div class="bg-primary-subtle text-primary rounded-circle p-3 me-3">
                                <i class="bi bi-building fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">{{ $latest->dudi->nama_perusahaan ?? 'Perusahaan Tidak Ditemukan' }}</h5>
                                <p class="text-muted mb-0">Status: {{ ucfirst($latest->status) }}</p>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <p class="text-muted">Anda belum memiliki riwayat booking.</p>
                            <a href="{{ route('siswa.booking.index') }}" class="btn btn-primary btn-sm">Cari DUDI</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection