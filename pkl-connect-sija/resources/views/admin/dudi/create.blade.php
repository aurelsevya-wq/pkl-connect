@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-4">Tambah Data DUDI</h3>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            {{-- PENTING: Gunakan enctype="multipart/form-data" agar file foto bisa terkirim --}}
            <form action="{{ route('admin.dudi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required></textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                </div>
                
                {{-- Baris baru untuk Kuota dan Foto Perusahaan agar sejajar rapi --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kuota</label>
                        <input type="number" name="kuota" class="form-control" min="1" required>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Foto Perusahaan</label>
                        <input type="file" name="foto_perusahaan" id="foto_perusahaan" class="form-control" accept="image/*" onchange="previewImage()">
                        <small class="text-muted d-block mt-1">Format gambar: JPG, JPEG, atau PNG. Maksimal 2MB.</small>
                        
                        {{-- Wadah Preview Gambar Unggahan --}}
                        <div class="mt-2">
                            <img id="img-preview" class="img-fluid rounded-3 shadow-sm d-none" style="max-height: 130px; object-fit: cover;">
                        </div>
                    </div>
                </div>
                
                <div class="mt-2">
                    <button type="submit" class="btn btn-primary px-4 rounded-3">Simpan Data</button>
                    <a href="{{ route('admin.dudi.index') }}" class="btn btn-secondary px-4 rounded-3">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JavaScript untuk melakukan preview gambar secara realtime sebelum form disubmit --}}
<script>
    function previewImage() {
        const image = document.querySelector('#foto_perusahaan');
        const imgPreview = document.querySelector('#img-preview');

        if (image.files && image.files[0]) {
            imgPreview.classList.remove('d-none');
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
    }
</script>
@endsection