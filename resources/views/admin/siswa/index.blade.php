@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark">Data Siswa SIJA</h3>
            <p class="text-muted">Kelola status akun pendaftaran dan penempatan PKL siswa kelas XII SIJA.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.siswa.export.pdf', request()->all()) }}" target="_blank" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i> Cetak PDF
            </a>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importExcelModal">
                <i class="bi bi-file-earmark-excel me-1"></i> Impor via Excel
            </button>
            <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus me-1"></i> Registrasi Siswa
            </a>
        </div>
    </div>
</div>

{{-- Filter Form (Tetap sama) --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.siswa.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama atau NIS..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="kelas" class="form-select">
                    <option value="">-- Semua Kelas --</option>
                    <option value="XII SIJA 1" {{ request('kelas') == 'XII SIJA 1' ? 'selected' : '' }}>XII SIJA 1</option>
                    <option value="XII SIJA 2" {{ request('kelas') == 'XII SIJA 2' ? 'selected' : '' }}>XII SIJA 2</option>
                </select>
            </div>
            <div class="col-md-4">
                <select name="status_pkl" class="form-select">
                    <option value="">-- Filter Semua Status PKL --</option>
                    <option value="belum" {{ request('status_pkl') == 'belum' ? 'selected' : '' }}>Belum Booking</option>
                    <option value="pending" {{ request('status_pkl') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="diterima" {{ request('status_pkl') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                    <option value="ditolak" {{ request('status_pkl') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary w-100"><i class="bi bi-filter"></i> Filter</button>
                @if(request()->hasAny(['search', 'kelas', 'status_pkl']))
                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-light"><i class="bi bi-arrow-clockwise"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Data --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>NIS</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th class="text-center">Status Akun</th>
                        <th class="text-center">Status PKL</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswas as $siswa)
                        <tr>
                            <td>
                                {{ ($siswas->currentPage() - 1) * $siswas->perPage() + $loop->iteration }}
                            </td>
                            <td class="text-muted">{{ $siswa->nis }}</td>
                            <td class="fw-bold text-dark">{{ $siswa->nama }}</td>
                            <td><span class="badge bg-info text-dark">{{ $siswa->kelas }}</span></td>
                            <td class="text-center">
                                @if(($siswa->user && $siswa->user->status == 'tidak_aktif') || $siswa->status == 'tidak_aktif')
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1.5">Tidak Aktif</span>
                                @else
                                    <span class="badge bg-success bg-opacity-10 text-success px-2 py-1.5">Aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $siswa->status_pkl == 'diterima' ? 'bg-success' : 'bg-secondary' }} bg-opacity-10 text-dark">
                                    {{ ucfirst($siswa->status_pkl) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil-square"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Data tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3 d-flex justify-content-center">
    {{ $siswas->links() }}
</div>
    </div>
</div>

@if(view()->exists('admin.siswa.partials.import-modal'))
    @include('admin.siswa.partials.import-modal')
@endif
@endsection