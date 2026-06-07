@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Siswa
        </a>
        <h3 class="fw-bold text-dark">Edit Data Siswa</h3>
        <p class="text-muted">Perbarui informasi profil, status akun, atau status PKL siswa.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nis" class="form-label fw-bold">NIS</label>
                        <input type="text" name="nis" id="nis" class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis', $siswa->nis) }}" required>
                        @error('nis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $siswa->nama) }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kelas" class="form-label fw-bold">Kelas</label>
                        <select name="kelas" id="kelas" class="form-select @error('kelas') is-invalid @enderror" required>
                            <option value="XII SIJA 1" {{ old('kelas', $siswa->kelas) == 'XII SIJA 1' ? 'selected' : '' }}>XII SIJA 1</option>
                            <option value="XII SIJA 2" {{ old('kelas', $siswa->kelas) == 'XII SIJA 2' ? 'selected' : '' }}>XII SIJA 2</option>
                        </select>
                        @error('kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jenis Kelamin</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_l" value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }} required>
                                <label class="form-check-label" href="#jk_l">Laki-laki</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_p" value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }} required>
                                <label class="form-check-label" href="#jk_p">Perempuan</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="status_pkl" class="form-label fw-bold">Status PKL</label>
                        <select name="status_pkl" id="status_pkl" class="form-select @error('status_pkl') is-invalid @enderror" required>
                            <option value="belum" {{ old('status_pkl', $siswa->status_pkl) == 'belum' ? 'selected' : '' }}>Belum Booking</option>
                            <option value="pending" {{ old('status_pkl', $siswa->status_pkl) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="diterima" {{ old('status_pkl', $siswa->status_pkl) == 'diterima' ? 'selected' : '' }}>Diterima</option>
                            <option value="ditolak" {{ old('status_pkl', $siswa->status_pkl) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.siswa.index') }}" class="btn btn-light">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection