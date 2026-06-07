@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <h3 class="fw-bold text-dark">Dashboard Analitis Admin</h3>
        <p class="text-muted">Ikhtisar data real-time penempatan Praktik Kerja Lapangan (PKL).</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Card Stat Total Siswa -->
    <div class="col-md-4 col-xl-3">
        <div class="card dashboard-card bg-white p-3 border-start border-primary border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Siswa</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $total_siswa }}</h3>
                </div>
                <div class="p-3 bg-light-primary rounded-circle text-primary">
                    <i class="bi bi-people fs-2"></i>
                </div>
            </div>
        </div>
    </div>
    <!-- Card Stat Total DUDI -->
    <div class="col-md-4 col-xl-3">
        <div class="card dashboard-card bg-white p-3 border-start border-success border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total DUDI</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $total_dudi }}</h3>
                </div>
                <div class="p-3 bg-light-success rounded-circle text-success">
                    <i class="bi bi-building fs-2"></i>
                </div>
            </div>
        </div>
    </div>
    <!-- Card Stat Total Booking -->
    <div class="col-md-4 col-xl-3">
        <div class="card dashboard-card bg-white p-3 border-start border-warning border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Booking</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $total_booking }}</h3>
                </div>
                <div class="p-3 bg-light-warning rounded-circle text-warning">
                    <i class="bi bi-journal-bookmark fs-2"></i>
                </div>
            </div>
        </div>
    </div>
    <!-- Card Stat Belum Booking -->
    <div class="col-md-4 col-xl-3">
        <div class="card dashboard-card bg-white p-3 border-start border-danger border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Belum Booking</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $belum_booking }}</h3>
                </div>
                <div class="p-3 bg-light-danger rounded-circle text-danger">
                    <i class="bi bi-x-circle fs-2"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Chart Visualisation -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3">Persentase Status Penempatan PKL</h5>
            <div style="max-height: 300px; display: flex; justify-content: center;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
    <!-- Quick Overview Info -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm p-4 h-100">
            <h5 class="fw-bold mb-3">Tindakan Cepat Sistem</h5>
            <div class="list-group">
                <a href="{{ route('admin.booking.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3">
                    <div>
                        <i class="bi bi-clipboard-check text-warning me-2 fs-5"></i>
                        <span>Persetujuan Pengajuan Masuk</span>
                    </div>
                    <span class="badge bg-warning text-dark pill">{{ $total_pending }} Pending</span>
                </a>
                <a href="{{ route('admin.dudi.create') }}" class="list-group-item list-group-item-action d-flex align-items-center p-3">
                    <i class="bi bi-plus-circle-fill text-primary me-2 fs-5"></i>
                    <span>Tambah Industri (DUDI) Baru</span>
                </a>
                <a href="{{ route('admin.siswa.create') }}" class="list-group-item list-group-item-action d-flex align-items-center p-3">
                    <i class="bi bi-person-plus-fill text-success me-2 fs-5"></i>
                    <span>Registrasi Siswa SIJA Baru</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const ctx = document.getElementById('statusChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Disetujui', 'Pending', 'Ditolak', 'Belum Mendaftar'],
            datasets: [{
                data: [{{ $total_diterima }}, {{ $total_pending }}, {{ $total_ditolak }}, {{ $belum_booking }}],
                backgroundColor: ['#198754', '#ffc107', '#dc3545', '#6c757d'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
</script>
@endsection