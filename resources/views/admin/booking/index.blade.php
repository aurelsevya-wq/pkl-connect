@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h3 class="fw-bold text-dark">Persetujuan Pengajuan PKL</h3>
        <p class="text-muted">Validasi dan kelola permohonan booking tempat penempatan PKL dari siswa.</p>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.booking.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status Pengajuan --</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                    <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Disetujui (Diterima)</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-secondary w-100"><i class="bi bi-filter"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Siswa (XII SIJA)</th>
                        <th>Perusahaan (DUDI)</th>
                        <th>Tanggal Pengajuan</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 200px;">Aksi Validasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $index => $booking)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $booking->siswa->nama ?? 'Siswa Terhapus' }}</div>
                                <small class="text-muted">NIS: {{ $booking->siswa->nis ?? '-' }}</small>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $booking->dudi->nama_perusahaan ?? 'Perusahaan Terhapus' }}</div>
                                <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ Str::limit($booking->dudi->alamat ?? '-', 30) }}</small>
                            </td>
                            <td>{{ $booking->created_at->translatedFormat('d F Y') }}</td>
                            <td class="text-center">
                                @if($booking->status == 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                                @elseif($booking->status == 'diterima')
                                    <span class="badge bg-success px-3 py-2">Disetujui</span>
                                @else
                                    <span class="badge bg-danger px-3 py-2">Ditolak</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($booking->status == 'pending')
                                    <div class="d-flex gap-2 justify-content-center">
                                        <form action="{{ route('admin.booking.approve', $booking->id) }}" method="POST" onsubmit="return confirm('Setujui pengajuan PKL siswa ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success d-flex align-items-center">
                                                <i class="bi bi-check-lg me-1"></i> Terima
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.booking.reject', $booking->id) }}" method="POST" onsubmit="return confirm('Tolak pengajuan PKL siswa ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger d-flex align-items-center">
                                                <i class="bi bi-x-lg me-1"></i> Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <button class="btn btn-sm btn-light text-muted" disabled>Sudah Diproses</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-clipboard-x fs-1 d-block mb-2"></i> Belum ada riwayat pengajuan booking pendaftaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection