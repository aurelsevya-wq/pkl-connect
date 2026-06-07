<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PKL Connect SIJA SMKN 6 Malang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            background-color: white;
            transition: transform 0.3s ease;
        }
        .login-card:hover {
            transform: scale(1.01);
        }
        .brand-section {
            background-color: #0d6efd;
            background-image: linear-gradient(180deg, #0d6efd 0%, #002e73 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }
        .brand-section img {
            max-width: 120px;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="card login-card">
                <div class="row g-0">
                    <div class="col-md-6 brand-section text-center">
                        <i class="bi bi-buildings-fill fs-1 mb-3"></i>
                        <h2 class="fw-bold mb-2">PKL Connect</h2>
                        <p class="text-light mb-0">Sistem Manajemen Praktik Kerja Lapangan</p>
                        <hr class="w-50 text-light my-3">
                        <small class="text-white-50">SIJA SMKN 6 MALANG</small>
                    </div>

                    <div class="col-md-6 p-5">
                        <h4 class="fw-bold text-dark mb-3">Login Sistem</h4>
                        <p class="text-muted mb-4">Gunakan NIS (Siswa) atau NIP (Guru/Staff) Anda untuk masuk.</p>
                        
                        @if($errors->any())
                            <div class="alert alert-danger p-2 mb-3">
                                <ul class="mb-0 small">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ url('/login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label text-dark fw-semibold">ID / Nomor Induk</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                                    <input type="text" name="username" class="form-control" placeholder="NIS / NIP / Kode Admin" required value="{{ old('username') }}">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label text-dark fw-semibold">Kata Sandi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Masukkan Kata Sandi" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2.5 fw-semibold shadow-sm mb-3">Masuk Sekarang</button>
                            
                            <a href="{{ url('/') }}" class="btn btn-outline-secondary w-100 py-2 fw-semibold">
                                <i class="bi bi-arrow-left-circle me-2"></i> Kembali ke Beranda
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>