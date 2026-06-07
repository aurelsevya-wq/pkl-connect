@extends('layouts.app')

@section('content')

<div class="container-fluid">

```
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Edit Data DUDI</h3>

    <a href="{{ route('admin.dudi.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">

        <form action="{{ route('admin.dudi.update',$dudi->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Perusahaan</label>
                <input type="text"
                       name="nama_perusahaan"
                       class="form-control"
                       value="{{ old('nama_perusahaan',$dudi->nama_perusahaan) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat"
                          class="form-control"
                          rows="3"
                          required>{{ old('alamat',$dudi->alamat) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="4"
                          required>{{ old('deskripsi',$dudi->deskripsi) }}</textarea>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kuota</label>
                    <input type="number"
                           name="kuota"
                           class="form-control"
                           value="{{ old('kuota',$dudi->kuota) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Status Perusahaan</label>

                    <select name="status" class="form-control">

                        <option value="aktif"
                            {{ $dudi->status == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="tidak_aktif"
                            {{ $dudi->status == 'tidak_aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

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

        <option value="{{ $guru->nama }}"
            {{ $dudi->guru_pembimbing_sekolah == $guru->nama ? 'selected' : '' }}>

            {{ $guru->nama }}

        </option>

    @endforeach

</select>

            @if($dudi->foto_perusahaan)
                <div class="mb-3">
                    <img src="{{ asset('storage/'.$dudi->foto_perusahaan) }}"
                         class="img-thumbnail"
                         style="max-width:200px">
                </div>
            @endif

            <div class="mb-4">
                <label class="form-label">Ganti Foto</label>

                <input type="file"
                       name="foto"
                       class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">
                Update Data
            </button>

        </form>

    </div>
</div>
```

</div>
@endsection
