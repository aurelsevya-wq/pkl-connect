@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <h3 class="fw-bold mb-4">Tambah Data DUDI</h3>

```
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">

        <form action="{{ route('admin.dudi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kuota</label>
                    <input type="number" name="kuota" class="form-control" min="1" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Status Perusahaan</label>
                    <select name="status" class="form-control">
                        <option value="aktif">Aktif</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
    Guru Pembimbing Sekolah
</label>

<select name="guru_pembimbing_sekolah" class="form-control">
    <option value="">-- Pilih Guru Pembimbing --</option>

    @foreach($gurus as $guru)
        <option value="{{ $guru->nama }}">
            {{ $guru->nama }}
        </option>
    @endforeach
</select>
            </div>


            <div class="mb-4">
                <label class="form-label fw-semibold">Foto Perusahaan</label>

                <input type="file"
                       name="foto"
                       id="foto"
                       class="form-control"
                       accept="image/*"
                       onchange="previewImage()">

                <div class="mt-3">
                    <img id="img-preview"
                         class="img-fluid rounded shadow d-none"
                         style="max-height:150px;">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Data
            </button>

            <a href="{{ route('admin.dudi.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>
```

</div>

<script>
function previewImage() {

    const image = document.querySelector('#foto');
    const preview = document.querySelector('#img-preview');

    if(image.files && image.files[0]){

        preview.classList.remove('d-none');

        const reader = new FileReader();

        reader.onload = function(e){
            preview.src = e.target.result;
        }

        reader.readAsDataURL(image.files[0]);
    }
}
</script>

@endsection
