@extends('layouts.app')

@section('content')
<style>
    /* Premium Hover Effects & Transitions */
    .stat-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: default;
        border-radius: 20px !important;
        overflow: hidden;
    }
    
    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15) !important;
    }

    .chart-box {
        background: #ffffff;
        border-radius: 24px;
        padding: 30px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.03);
    }

    /* Grid Custom */
    @media (min-width: 768px) { .col-md-2dot4 { flex: 0 0 20%; max-width: 20%; } }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bolder text-dark">Dashboard Wali Kelas: <span class="text-primary">{{ $walikelas->kelas_diampu }}</span></h3>
    </div>
    
    <!-- Stat Cards -->
    <div class="row mb-4">
        @php
            $stats = [
                ['label' => 'Total Siswa', 'val' => $data['total_siswa'], 'color' => 'bg-primary'],
                ['label' => 'Belum Booking', 'val' => $data['belum_booking'], 'color' => 'bg-secondary'],
                ['label' => 'Menunggu', 'val' => $data['pending'], 'color' => 'bg-warning'],
                ['label' => 'Diterima', 'val' => $data['disetujui'], 'color' => 'bg-success'],
                ['label' => 'Ditolak', 'val' => $data['ditolak'], 'color' => 'bg-danger'],
            ];
        @endphp

        @foreach($stats as $s)
        <div class="col-md-2dot4 col-sm-6 mb-3">
            <div class="card {{ $s['color'] }} text-white shadow-sm border-0 h-100 stat-card">
                <div class="card-body p-4">
                    <h6 class="text-white-50 small text-uppercase fw-bold mb-2">{{ $s['label'] }}</h6>
                    <h2 class="fw-bolder mb-0">{{ $s['val'] }}</h2>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Chart Section -->
    <div class="row">
        <div class="col-lg-5">
            <div class="chart-box">
                <h5 class="fw-bold text-dark mb-4">Persentase Status PKL</h5>
                <div style="height: 280px;">
                    <canvas id="chartStatusPenempatan"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('chartStatusPenempatan').getContext('2d');
        
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Disetujui', 'Pending', 'Ditolak', 'Belum'],
                datasets: [{
                    data: [{{ $data['disetujui'] }}, {{ $data['pending'] }}, {{ $data['ditolak'] }}, {{ $data['belum_booking'] }}],
                    backgroundColor: ['#198754', '#ffc107', '#dc3545', '#6c757d'],
                    borderWidth: 0,
                    spacing: 2, /* Memberikan sedikit celah agar terlihat lebih modern */
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
                }
            }
        });
    });
</script>
@endsection