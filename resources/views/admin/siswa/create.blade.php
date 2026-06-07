@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h3 class="fw-bold text-dark">Registrasi Siswa Baru</h3>
        <p class="text-muted">Tambahkan data siswa kelas XII SIJA ke dalam sistem untuk monitoring PKL.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.siswa.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nis" class="form-label fw-bold">NIS (Nomor Induk Siswa)</label>
                        <input type="text" name="nis" id="nis" class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis') }}" placeholder="Masukkan NIS siswa (akan jadi username login)..." required>
                        @error('nis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">Password bawaan akun baru akan disamakan dengan NIS.</div>
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-bold">Nama Lengkap Siswa</label>
                        <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap siswa..." required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kelas" class="form-label fw-bold">Kelas</label>
                            <select name="kelas" id="kelas" class="form-select @error('kelas') is-invalid @enderror" required>
                                <option value="">-- Pilih Kelas --</option>
                                <option value="XII SIJA 1" {{ old('kelas') == 'XII SIJA 1' ? 'selected' : '' }}>XII SIJA 1</option>
                                <option value="XII SIJA 2" {{ old('kelas') == 'XII SIJA 2' ? 'selected' : '' }}>XII SIJA 2</option>
                            </select>
                            @error('kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="jurusan" class="form-label fw-bold">Jurusan</label>
                            <input type="text" name="jurusan" id="jurusan" class="form-control" value="SIJA" readonly>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold d-block">Jenis Kelamin</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_l" value="L" {{ old('jenis_kelamin') == 'L' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="jk_l">Laki-laki</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_p" value="P" {{ old('jenis_kelamin') == 'P' ? 'checked' : '' }}>
                            <label class="form-check-label" for="jk_p">Perempuan</label>
                        </div>
                        @error('jenis_kelamin')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Daftarkan Siswa
                        </button>
                        <a href="{{ route('admin.siswa.index') }}" class="btn btn-light px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection