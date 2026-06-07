@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold text-dark">Daftar Data DUDI</h3>
                <p class="text-muted">Kelola data Mitra Industri Terdaftar untuk PKL Connect.</p>
            </div>
            <a href="{{ route('admin.dudi.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah DUDI
            </a>
        </div>
    </div>

    {{-- Form Pencarian --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.dudi.index') }}" method="GET" class="row g-2">
                <div class="col-md-10">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama perusahaan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('admin.dudi.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                            <th style="width: 80px;">Foto</th> {{-- Tambah Kolom Foto --}}
                            <th>Nama Perusahaan</th>
                            <th>Alamat</th>
                            <th>Kuota</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dudis as $index => $dudi)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                
                                {{-- Kolom Thumbnail Foto DUDI --}}
                                <td>
                                    @php
                                        $filename = $dudi->foto_perusahaan;
                                        $exists = $filename && file_exists(public_path('storage/' . $filename));
                                    @endphp
                                    <img src="{{ $exists ? asset('storage/' . $filename) : asset('images/default-dudi.png') }}" 
                                         alt="Logo" 
                                         class="rounded-3 shadow-sm border" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                </td>

                                <td class="fw-bold text-dark">{{ $dudi->nama_perusahaan }}</td>
                                <td>{{ Str::limit($dudi->alamat, 50) }}</td>
                                <td><span class="badge bg-primary">{{ $dudi->kuota }} Siswa</span></td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.dudi.edit', $dudi->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection