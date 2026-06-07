@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Edit Data DUDI</h3>
        <a href="{{ route('admin.dudi.index') }}" class="btn btn-secondary px-4">Kembali</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            {{-- PENTING: Gunakan enctype="multipart/form-data" untuk upload file --}}
            <form action="{{ route('admin.dudi.update', $dudi->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label">Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan" class="form-control" value="{{ old('nama_perusahaan', $dudi->nama_perusahaan) }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', $dudi->alamat) }}</textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi', $dudi->deskripsi) }}</textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Kuota (Siswa)</label>
                    <input type="number" name="kuota" class="form-control" value="{{ old('kuota', $dudi->kuota) }}" required min="0">
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Foto Perusahaan</label>
                    
                    {{-- Menampilkan foto lama jika ada --}}
                    @if($dudi->foto_perusahaan)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $dudi->foto_perusahaan) }}" alt="Foto DUDI" class="img-thumbnail rounded" style="max-width: 200px; display: block;">
                            <small class="text-muted">Foto saat ini</small>
                        </div>
                    @endif
                    
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</small>
                </div>
                
                <hr>
                
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> Update Data
                </button>
            </form>
        </div>
    </div>
</div>
@endsection