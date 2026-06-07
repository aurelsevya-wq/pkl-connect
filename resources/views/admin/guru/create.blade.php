@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h3 class="fw-bold text-dark">Registrasi Guru Baru</h3>
        <p class="text-muted">
            Tambahkan data Guru Pembimbing, Wali Kelas atau Kakonsli ke dalam sistem.
        </p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form action="{{ route('admin.guru.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            NIP (Nomor Induk Pegawai)
                        </label>

                        <input
                            type="text"
                            name="nip"
                            class="form-control @error('nip') is-invalid @enderror"
                            value="{{ old('nip') }}"
                            placeholder="Masukkan NIP Guru"
                            required>

                        @error('nip')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            name="nama"
                            class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan Nama Guru"
                            required>

                        @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            Jabatan / Role Terdaftar
                        </label>

                        <select
                            name="jabatan"
                            class="form-select @error('jabatan') is-invalid @enderror"
                            required>

                            <option value="">
                                -- Pilih Jabatan --
                            </option>

                            <option value="Guru Pembimbing"
                                {{ old('jabatan') == 'Guru Pembimbing' ? 'selected' : '' }}>
                                Guru Pembimbing
                            </option>

                            <option value="walikelas XII SIJA 1"
                                {{ old('jabatan') == 'walikelas XII SIJA 1' ? 'selected' : '' }}>
                                Wali Kelas XII SIJA 1
                            </option>

                            <option value="walikelas XII SIJA 2"
                                {{ old('jabatan') == 'walikelas XII SIJA 2' ? 'selected' : '' }}>
                                Wali Kelas XII SIJA 2
                            </option>

                            <option value="Kepala Program Keahlian"
                                {{ old('jabatan') == 'Kepala Program Keahlian' ? 'selected' : '' }}>
                                Kepala Program Keahlian (Kakonsli)
                            </option>

                        </select>

                        @error('jabatan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i>
                            Simpan Data
                        </button>

                        <a href="{{ route('admin.guru.index') }}"
                           class="btn btn-secondary px-4">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection