@extends('layouts.app')

@section('content')
<style>
    /* Premium UI - Global Adjustments */
    .container-fluid { animation: fadeIn 0.6s ease; }
    
    .card {
        border-radius: 20px !important;
        border: 1px solid rgba(255, 255, 255, 0.3);
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
    }

    .table thead th {
        background: transparent !important;
        color: #94a3b8 !important;
        font-weight: 800 !important;
        border-bottom: 2px solid #f1f5f9 !important;
    }

    .table tbody tr {
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .table tbody tr:hover {
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.05);
    }

    /* Elegant Badges */
    .badge {
        padding: 0.5rem 1rem !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /* Floating Action Button Styling */
    .btn-export {
        background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
        border: none;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-export:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 20px rgba(220, 38, 38, 0.3);
    }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="container-fluid py-5 px-4">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bolder text-dark mb-1">Daftar Siswa</h1>
            <p class="text-secondary">Kelola data siswa untuk kelas <span class="fw-bold text-dark">{{ $kelas }}</span></p>
        </div>
        <a href="{{ route('walikelas.siswa.export.pdf') }}" class="btn btn-export">
            <i class="bi bi-cloud-download me-2"></i> Export Data
        </a>
    </div>

    <div class="card p-3 border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Identitas Siswa</th>
                        <th></th>
                        <th class="text-center">Status PKL</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($siswaList as $index => $siswa)
                    <tr>
                        <td class="ps-4 text-secondary fw-medium">#{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $siswa->nama }}</div>
                            <small class="text-muted">NIS: {{ $siswa->nis }}</small>
                        </td>
                        <td></td>
                        <td class="text-center">
                            @php
                                $status = strtolower($siswa->status_pkl);
                                $map = ['diterima' => 'bg-success', 'booking' => 'bg-warning', 'belum' => 'bg-secondary'];
                                $colorClass = $map[$status] ?? 'bg-secondary';
                            @endphp
                            <span class="badge {{ $colorClass }} bg-opacity-10 text-{{ str_replace('bg-', '', $colorClass) }}">
                                {{ strtoupper($siswa->status_pkl) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-secondary">
                            Data tidak ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection