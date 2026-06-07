@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark">Data Guru & Staf Manajemen</h3>
            <p class="text-muted">Kelola data Wali Kelas dan Kepala Program Keahlian (Kakonsli) SIJA kelas XII.</p>
        </div>
        <div>
            <a href="{{ route('admin.guru.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus me-1"></i> Registrasi Guru
            </a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.guru.index') }}" method="GET" class="row g-2 align-items-center">
            
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama atau NIP..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-5">
                <select name="jabatan" class="form-select">
                    <option value="">-- Semua Jabatan/Role --</option>
                    <option value="walikelas XII SIJA 1" {{ request('jabatan') == 'walikelas XII SIJA 1' ? 'selected' : '' }}>Wali Kelas XII SIJA 1</option>
                    <option value="walikelas XII SIJA 2" {{ request('jabatan') == 'walikelas XII SIJA 2' ? 'selected' : '' }}>Wali Kelas XII SIJA 2</option>
                    <option value="Kepala Program Keahlian" {{ request('jabatan') == 'Kepala Program Keahlian' ? 'selected' : '' }}>Kepala Program Keahlian (Kakonsli)</option>
                </select>
            </div>
            
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary w-100"><i class="bi bi-filter"></i> Filter</button>
                @if(request()->filled('search') || request()->filled('jabatan'))
                    <a href="{{ route('admin.guru.index') }}" class="btn btn-light" title="Reset Pencarian">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>NIP</th>
                        <th>Nama Lengkap</th>
                        <th>Jabatan Terdaftar</th>
                        <th class="text-center" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gurus as $index => $guru)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="text-muted">{{ $guru->nip }}</td>
                            <td class="fw-bold text-dark">{{ $guru->nama }}</td>
                            <td>
                                @if($guru->jabatan == 'Kepala Program Keahlian')
                                    <span class="badge text-white px-2 py-1.5 rounded" style="background-color: #6f42c1;">
                                        <i class="bi bi-shield-lock-fill me-1"></i> Kepala Program Keahlian
                                    </span>
                                @else
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1.5 rounded">
                                        <i class="bi bi-person-badge-fill me-1"></i> 
                                        @if($guru->jabatan == 'walikelas XII SIJA 1') Wali Kelas XII SIJA 1
                                        @elseif($guru->jabatan == 'walikelas XII SIJA 2') Wali Kelas XII SIJA 2
                                        @endif
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.guru.edit', $guru->id) }}" class="btn btn-sm btn-outline-warning" title="Edit Data Guru">
                                    <i class="bi bi-pencil-square text-warning"></i> Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="bi bi-person-x-fill fs-2 d-block mb-2"></i> Data guru tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection