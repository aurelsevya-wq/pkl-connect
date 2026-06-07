@extends('layouts.app')

@section('content')
<style>
    /* Styling Modern */
    .card { border-radius: 20px; transition: 0.3s; }
    .table thead th { 
        text-transform: uppercase; 
        font-size: 0.85rem; 
        letter-spacing: 0.5px; 
        color: #64748b; 
    }
    .badge { 
        padding: 8px 12px; 
        border-radius: 8px; 
        font-weight: 600; 
    }
    .btn-filter { transition: 0.3s; }
    .btn-filter:hover { transform: translateY(-2px); }
    
    /* Custom Styling Table */
    .table-hover tbody tr:hover {
        background-color: #f8fafc;
    }
    .status-pill {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
    }
</style>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bolder text-dark">Riwayat Booking PKL</h3>
                <p class="text-muted mb-0">Monitoring seluruh aktivitas pengajuan PKL siswa.</p>
            </div>
            <a href="{{ route('kakonsli.booking.export', request()->all()) }}" class="btn btn-danger shadow-sm px-4">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <form action="{{ route('kakonsli.booking.index') }}" method="GET" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary">Cari Data</label>
                    <div class="input-group">
                        <span class="input-group-text border-0 bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-0 bg-light" placeholder="Nama siswa atau perusahaan..." value="{{ request('search') }}">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label fw-bold text-secondary">Filter Status</label>
                    <select name="status" class="form-select border-0 bg-light">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 btn-filter shadow-sm">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Card --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Siswa</th>
                            <th>Perusahaan (DUDI)</th>
                            <th>Status</th>
                            <th class="pe-4">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $index => $b)
                        <tr>
                            <td class="ps-4 fw-bold text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $b->siswa->nama ?? '-' }}</div>
                                <small class="text-muted">{{ $b->siswa->kelas ?? '' }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold text-primary">{{ $b->dudi->nama_perusahaan ?? '-' }}</div>
                            </td>
                            <td>
                                @if($b->status == 'diterima')
                                    <span class="badge bg-success-subtle text-success">Diterima</span>
                                @elseif($b->status == 'pending')
                                    <span class="badge bg-warning-subtle text-warning">Pending</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">Ditolak</span>
                                @endif
                            </td>
                            <td class="pe-4 text-muted small">{{ $b->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                Tidak ada data booking ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection