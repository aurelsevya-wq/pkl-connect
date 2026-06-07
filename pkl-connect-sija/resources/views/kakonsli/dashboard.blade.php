@extends('layouts.app')

@section('content')
<style>
    .status-card-custom {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .status-card-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
</style>

<div class="row mb-4">
    <div class="col-md-12">
        <h3 class="fw-bold text-dark">Dashboard Kakonsli</h3>
        <p class="text-muted">Selamat datang, {{ Auth::user()->kakonsli->nama ?? 'Bapak/Ibu' }}. Berikut adalah monitoring PKL SIJA.</p>
    </div>
</div>

@php
    $totalSiswa = $data['total_siswa'] ?? 0;
    $pending = $data['pending'] ?? 0;
    $disetujui = $data['diterima'] ?? 0;
    $ditolak = $data['ditolak'] ?? 0;
    
    // Rumus sinkronisasi otomatis
    $belumBooking = $totalSiswa - ($pending + $disetujui + $ditolak);
    if($belumBooking < 0) $belumBooking = 0;
@endphp

<div class="row mb-2">
    {{-- Card Total Siswa --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 mb-3 status-card-custom">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 p-3 rounded text-primary fs-3 me-3">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Siswa</h6>
                    <h3 class="fw-bold mb-0">{{ $totalSiswa }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Total Riwayat Booking --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 mb-3 status-card-custom">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 p-3 rounded text-success fs-3 me-3">
                    <i class="bi bi-journal-check"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Riwayat Booking</h6>
                    <h3 class="fw-bold mb-0">{{ $data['total_booking'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Baris Status Ringkasan (Kini 4 Kolom Termasuk Belum Booking) --}}
<div class="row mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3 mb-3 text-center status-card-custom" style="border-top: 4px solid #6c757d !important;">
            <h6 class="text-secondary fw-semibold">Belum Booking</h6>
            <h4 class="fw-bold m-0 text-dark">{{ $belumBooking }}</h4>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3 mb-3 text-center status-card-custom" style="border-top: 4px solid #ffc107 !important;">
            <h6 class="text-warning fw-semibold">Pending</h6>
            <h4 class="fw-bold m-0 text-dark">{{ $pending }}</h4>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3 mb-3 text-center status-card-custom" style="border-top: 4px solid #198754 !important;">
            <h6 class="text-success fw-semibold">Disetujui</h6>
            <h4 class="fw-bold m-0 text-dark">{{ $disetujui }}</h4>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3 mb-3 text-center status-card-custom" style="border-top: 4px solid #dc3545 !important;">
            <h6 class="text-danger fw-semibold">Ditolak</h6>
            <h4 class="fw-bold m-0 text-dark">{{ $ditolak }}</h4>
        </div>
    </div>
</div>

{{-- Grafik Statistika --}}
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-pie-chart text-primary me-2"></i>Statistika Grafik Penempatan</h5>
                <div style="position: relative; height: 230px; width: 100%;">
                    <canvas id="chartKakonsli"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <h5 class="fw-bold text-dark mb-2"><i class="bi bi-info-circle text-info me-2"></i>Informasi Sistem</h5>
                    <p class="text-muted small">Silakan akses menu di sidebar untuk melihat data detail siswa dan status penempatan PKL masing-masing.</p>
                    <p class="text-muted small">Data jumlah siswa yang <strong>Belum Booking</strong> dihitung otomatis dari total siswa dikurangi pengajuan yang masuk agar sinkronisasi laporan valid.</p>
                </div>
                <div class="p-2 bg-light rounded text-center border small fw-semibold text-secondary">
                    Otoritas: Kepala Konsentrasi Keahlian (Kakonsli)
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('chartKakonsli').getContext('2d');
        
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Belum Booking', 'Pending', 'Disetujui', 'Ditolak'],
                datasets: [{
                    data: [{{ $belumBooking }}, {{ $pending }}, {{ $disetujui }}, {{ $ditolak }}],
                    backgroundColor: ['#6c757d', '#ffc107', '#198754', '#dc3545'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 12,
                            padding: 12
                        }
                    }
                },
                cutout: '70%'
            }
        });
    });
</script>
@endsection