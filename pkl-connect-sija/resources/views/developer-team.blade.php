@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12 text-center mb-5">
        <h2 class="fw-bold text-dark">Meet Our Developer Team</h2>
        <p class="text-muted">Tim Pengembang Kreatif Sistem Informasi PKL Connect - SIJA SMKN 6 Malang</p>
    </div>
</div>

<div class="row justify-content-center g-4">
    <!-- Dev 1: Alenta -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 text-center h-100">
            <div class="mb-3 d-flex justify-content-center">
                <img src="{{ asset('images/dev1.png') }}" alt="Alenta" class="rounded-circle border border-4 border-primary" style="width: 120px; height: 120px; object-fit: cover;">
            </div>
            <h5 class="fw-bold text-dark mb-1">Alenta Nada Putri Shifana</h5>
            <span class="text-primary small fw-semibold">Lead Developer & Backend</span>
            <hr>
            <p class="text-muted mb-1 small"><strong>Kelas:</strong> XI SIJA 1</p>
            <p class="text-muted mb-1 small"><strong>Tempat Tanggal Lahir:</strong> 30 September 2008</p>
            <p class="text-muted mb-1 small"><strong>Alamat:</strong> Jl. Sangadi No. 01, RT 21 / RW 07, Desa Wates, Kec. Poncokusumo, Kab. Malang, Jawa Timur</p>
            
            <div class="d-flex justify-content-center gap-2">
                <a href="https://wa.me/message/DWE3FSBCT4COF1" class="btn btn-sm btn-outline-success"><i class="bi bi-whatsapp"></i> WA</a>
                <a href="https://www.instagram.com/alntaasfna?igsh=eGd0Nmd2a2JscHF0" class="btn btn-sm btn-outline-danger"><i class="bi bi-instagram"></i> IG</a>
            </div>
            <span class="badge bg-light text-dark mt-3">Absen 05</span>
        </div>
    </div>

    <!-- Dev 2 -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 text-center h-100">
            <div class="mb-3 d-flex justify-content-center">
                <img src="{{ asset('images/dev2.jpeg') }}" alt="Developer 2" class="rounded-circle border border-4 border-success" style="width: 120px; height: 120px; object-fit: cover;">
            </div>
            <h5 class="fw-bold text-dark mb-1">Aurel Sevya Putri</h5>
            <span class="text-success small fw-semibold">UI/UX & Frontend Designer</span>
            <hr>
            <p class="text-muted mb-1 small"><strong>Kelas:</strong> XI SIJA 1</p>
            <p class="text-muted mb-1 small"><strong>Tempat Tanggal Lahir:</strong> 17 Mei 2009</p>
            <p class="text-muted mb-1 small"><strong>Alamat:</strong> Jl. Sidomakmur 3 RT.12/RW.03 Desa Lumbangsari,Kec. Bululawang,Kab. Malang,Jawa Timur</p>
            
            <div class="d-flex justify-content-center gap-2">
                <a href="https://wa.me/qr/MLTFL6PHAP7PC1" class="btn btn-sm btn-outline-success"><i class="bi bi-whatsapp"></i> WA</a>
                <a href="https://www.instagram.com/__4urelsva?igsh=MXNqbjEwZm5kdTQ4dA==" class="btn btn-sm btn-outline-danger"><i class="bi bi-instagram"></i> IG</a>
            </div>
            <span class="badge bg-light text-dark mt-3">Absen 11</span>
        </div>
    </div>

    <!-- Dev 3 -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 text-center h-100">
            <div class="mb-3 d-flex justify-content-center">
                <img src="{{ asset('images/dev3.jpeg') }}" alt="Developer 3" class="rounded-circle border border-4 border-warning" style="width: 120px; height: 120px; object-fit: cover;">
            </div>
            <h5 class="fw-bold text-dark mb-1">Febrian Tristan Sukarno</h5>
            <span class="text-warning small fw-semibold">Database Analyst & QC</span>
            <hr>
            <p class="text-muted mb-1 small"><strong>Kelas:</strong> XI SIJA 1</p>
            <p class="text-muted mb-3 small"><strong>Tempat Tanggal Lahir:</strong> 10 Februari 2009</p>
            <p class="text-muted mb-1 small"><strong>Alamat:</strong> Jl. Kluwe Dalam,RT 13 RW 03,Bumiayu,Malang,Jawa Timur</p>
            
            <div class="d-flex justify-content-center gap-2">
                <a href="https://wa.me/qr/FEGKPF7JM7M2F1" class="btn btn-sm btn-outline-success"><i class="bi bi-whatsapp"></i> WA</a>
                <a href="https://www.instagram.com/bryntris?igsh=MW93aDk5M2QwdWJ0dw==" class="btn btn-sm btn-outline-danger"><i class="bi bi-instagram"></i> IG</a>
            </div>
            <span class="badge bg-light text-dark mt-3">Absen 21</span>
        </div>
    </div>
</div>
@endsection