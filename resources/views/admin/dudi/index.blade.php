@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="row mb-4">
        <div class="col-md-12 d-flex justify-content-between align-items-center">

            <div>
                <h3 class="fw-bold text-dark">Daftar Data DUDI</h3>
                <p class="text-muted">
                    Kelola data perusahaan mitra PKL Connect.
                </p>
            </div>

            <a href="{{ route('admin.dudi.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah DUDI
            </a>

        </div>
    </div>

    {{-- FORM SEARCH --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('admin.dudi.index') }}"
                  method="GET">

                <div class="row">

                    <div class="col-md-10">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari nama perusahaan..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2 d-grid">
                        <button type="submit"
                                class="btn btn-outline-primary">
                            Cari
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th width="50">No</th>
                            <th width="90">Foto</th>
                            <th>Nama Perusahaan</th>
                            <th>Alamat</th>
                            <th width="100">Kuota</th>
                            <th>Guru Pembimbing Sekolah</th>
                            <th width="120">Status</th>
                            <th width="100">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                    @forelse($dudis as $index => $dudi)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>
                                @if($dudi->foto_perusahaan)
                                    <img src="{{ asset('storage/'.$dudi->foto_perusahaan) }}"
                                         class="rounded border"
                                         width="60"
                                         height="60"
                                         style="object-fit:cover;">
                                @else
                                    <img src="{{ asset('images/default-dudi.png') }}"
                                         class="rounded border"
                                         width="60"
                                         height="60"
                                         style="object-fit:cover;">
                                @endif
                            </td>

                            <td>
                                <strong>{{ $dudi->nama_perusahaan }}</strong>
                            </td>

                            <td>
                                {{ $dudi->alamat }}
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $dudi->kuota }} Siswa
                                </span>
                            </td>

                            <td>
                                {{ $dudi->guru_pembimbing_sekolah ?? '-' }}
                            </td>

                            <td>
                                @if($dudi->status == 'aktif')
                                    <span class="badge bg-success">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.dudi.edit', $dudi->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="text-center py-4 text-muted">

                                <i class="bi bi-building fs-1 d-block mb-2"></i>

                                Data DUDI belum tersedia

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