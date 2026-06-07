@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bolder text-dark mb-0">Monitoring Siswa</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item text-primary">Kakonsli</li>
                    <li class="breadcrumb-item active">Data Siswa</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('kakonsli.export.pdf', request()->all()) }}" class="btn btn-danger btn-lg shadow-sm">
            <i class="bi bi-file-earmark-pdf me-2"></i> Export Laporan
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4 rounded-4 overflow-hidden">
        <div class="card-body p-4 bg-light">
            <form action="{{ route('kakonsli.siswa.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-bold small text-muted">CARI SISWA</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Ketik nama atau NIS..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">STATUS PKL</label>
                    <select name="status_pkl" class="form-select border-0 shadow-none">
                        <option value="">Semua Status</option>
                        <option value="belum" {{ request('status_pkl') == 'belum' ? 'selected' : '' }}>Belum PKL</option>
                        <option value="booking" {{ request('status_pkl') == 'booking' ? 'selected' : '' }}>Booking</option>
                        <option value="diterima" {{ request('status_pkl') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3">
                        <i class="bi bi-funnel me-2"></i> Terapkan Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <ul class="nav nav-pills mb-3 gap-2" id="siswaTab" role="tablist">
        @foreach($groupedSiswas as $kelas => $siswaList)
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $loop->first ? 'active' : '' }} px-4 py-2 rounded-pill fw-bold" 
                    data-bs-toggle="tab" data-bs-target="#content-{{ Str::slug($kelas) }}" type="button">
                {{ $kelas }} 
                <span class="badge bg-white text-primary ms-2">{{ $siswaList->count() }}</span>
            </button>
        </li>
        @endforeach
    </ul>

    <div class="tab-content">
        @foreach($groupedSiswas as $kelas => $siswaList)
        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="content-{{ Str::slug($kelas) }}">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-uppercase small text-muted">
                                <tr>
                                    <th class="ps-4 py-3">No</th>
                                    <th class="py-3">NIS</th>
                                    <th class="py-3">Nama Siswa</th>
                                    <th class="py-3 text-center">Status Akun</th>
                                    <th class="py-3 text-center">Status PKL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($siswaList as $index => $siswa)
                                <tr>
                                    <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                    <td class="fw-bold">{{ $siswa->nis }}</td>
                                    <td>
                                        <span class="fw-semibold">{{ $siswa->nama }}</span>
                                    </td>
                                    <td class="text-center">
                                        @if($siswa->user)
                                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                                <i class="bi bi-check-circle-fill me-1"></i> AKTIF
                                            </span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2">
                                                <i class="bi bi-x-circle-fill me-1"></i> BELUM ADA
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $colors = ['diterima' => 'success', 'booking' => 'warning', 'belum' => 'secondary'];
                                            $c = $colors[$siswa->status_pkl] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $c }}-subtle text-{{ $c }} rounded-pill px-3 py-2">
                                            {{ strtoupper($siswa->status_pkl) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center py-5 text-muted">Data kosong</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection