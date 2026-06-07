@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h3 class="fw-bold text-dark">Ubah Data Guru</h3>
        <p class="text-muted">Perbarui informasi data diri atau perpindahan jabatan manajemen guru.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.guru.update', $guru->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nip" class="form-label fw-bold">NIP (Nomor Induk Pegawai)</label>
                        <input type="text" name="nip" id="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip', $guru->nip) }}" required>
                        @error('nip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-bold">Nama Lengkap beserta Gelar</label>
                        <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $guru->nama) }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="jabatan" class="form-label fw-bold">Jabatan / Role Terdaftar</label>
                        <select name="jabatan" id="jabatan" class="form-select @error('jabatan') is-invalid @enderror" required>
                            <option value="Guru Pembimbing" {{ old('jabatan', $guru->jabatan) == 'Guru Pembimbing' ? 'selected' : '' }}>Guru Pembimbing</option>
                            <option value="walikelas XII SIJA 1" {{ old('jabatan', $guru->jabatan) == 'walikelas XII SIJA 1' ? 'selected' : '' }}>Wali Kelas XII SIJA 1</option>
                            <option value="walikelas XII SIJA 2" {{ old('jabatan', $guru->jabatan) == 'walikelas XII SIJA 2' ? 'selected' : '' }}>Wali Kelas XII SIJA 2</option>
                            <option value="Kepala Program Keahlian" {{ old('jabatan', $guru->jabatan) == 'Kepala Program Keahlian' ? 'selected' : '' }}>Kepala Program Keahlian (Kakonsli)</option>
                        </select>
                        @error('jabatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning text-dark px-4 fw-semibold">
                            <i class="bi bi-arrow-clockwise me-1"></i> Perbarui Data
                        </button>
                        <a href="{{ route('admin.guru.index') }}" class="btn btn-light px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection