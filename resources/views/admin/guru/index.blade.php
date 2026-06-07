@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark">Data Guru & Staf Manajemen</h3>
            <p class="text-muted">
                Kelola data Guru Pembimbing, Wali Kelas, dan Kepala Program Keahlian.
            </p>
        </div>

        <div>
            <a href="{{ route('admin.guru.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus me-1"></i>
                Registrasi Guru
            </a>
        </div>
    </div>
</div>

{{-- FILTER --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">

        <form action="{{ route('admin.guru.index') }}" method="GET">

            <div class="row g-2">

                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari nama atau NIP..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-5">
                    <select name="jabatan" class="form-select">
                        <option value="">-- Semua Jabatan --</option>

                        <option value="Guru Pembimbing"
                            {{ request('jabatan') == 'Guru Pembimbing' ? 'selected' : '' }}>
                            Guru Pembimbing
                        </option>

                        <option value="walikelas XII SIJA 1"
                            {{ request('jabatan') == 'walikelas XII SIJA 1' ? 'selected' : '' }}>
                            Wali Kelas XII SIJA 1
                        </option>

                        <option value="walikelas XII SIJA 2"
                            {{ request('jabatan') == 'walikelas XII SIJA 2' ? 'selected' : '' }}>
                            Wali Kelas XII SIJA 2
                        </option>

                        <option value="Kepala Program Keahlian"
                            {{ request('jabatan') == 'Kepala Program Keahlian' ? 'selected' : '' }}>
                            Kepala Program Keahlian
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-outline-primary w-100">
                        <i class="bi bi-funnel"></i>
                        Filter
                    </button>

                    <a href="{{ route('admin.guru.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>

        </form>

    </div>
</div>

{{-- TABEL --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>NIP</th>
                        <th>Nama Lengkap</th>
                        <th>Jabatan</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($gurus as $index => $guru)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $guru->nip }}
                            </td>

                            <td class="fw-bold">
                                {{ $guru->nama }}
                            </td>

                            <td>

                                @if($guru->jabatan == 'Guru Pembimbing')

                                    <span class="badge bg-success">
                                        <i class="bi bi-person-workspace"></i>
                                        Guru Pembimbing
                                    </span>

                                @elseif($guru->jabatan == 'walikelas XII SIJA 1')

                                    <span class="badge bg-primary">
                                        <i class="bi bi-person-badge"></i>
                                        Wali Kelas XII SIJA 1
                                    </span>

                                @elseif($guru->jabatan == 'walikelas XII SIJA 2')

                                    <span class="badge bg-info text-dark">
                                        <i class="bi bi-person-badge"></i>
                                        Wali Kelas XII SIJA 2
                                    </span>

                                @elseif($guru->jabatan == 'Kepala Program Keahlian')

                                    <span class="badge bg-purple text-white"
                                          style="background:#6f42c1;">
                                        <i class="bi bi-shield-check"></i>
                                        Kepala Program Keahlian
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        {{ $guru->jabatan }}
                                    </span>

                                @endif

                            </td>

                            <td class="text-center">

                                <a href="{{ route('admin.guru.edit',$guru->id) }}"
                                   class="btn btn-sm btn-warning">

                                    <i class="bi bi-pencil-square"></i>
                                    Edit

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-4">

                                <i class="bi bi-person-x fs-2 d-block mb-2"></i>

                                Tidak ada data guru.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>
@endsection