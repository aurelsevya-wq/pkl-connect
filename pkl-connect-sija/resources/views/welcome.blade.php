<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>PKL Connect</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{

            font-family:'Poppins',sans-serif;

            overflow-x:hidden;

            background:#020617;

        }

        /* ================= NAVBAR ================= */

        .navbar{

            background:
            rgba(2,6,23,0.75);

            backdrop-filter:blur(15px);

            border-bottom:
            1px solid rgba(255,255,255,0.08);

            padding:20px 0;

        }

        .navbar-brand{

            font-size:34px;

            font-weight:900;

            color:white !important;

            letter-spacing:1px;

        }

        .navbar-brand i{

            color:#38bdf8;

            margin-right:8px;

        }

        /* ================= HERO ================= */

        .hero{

            min-height:100vh;

            display:flex;
            align-items:center;

            position:relative;

            overflow:hidden;

            background:
            linear-gradient(
                135deg,
                #020617 0%,
                #0f172a 40%,
                #1d4ed8 100%
            );

        }

        .hero::before{

            content:'';

            position:absolute;

            width:700px;
            height:700px;

            background:
            rgba(59,130,246,0.25);

            border-radius:50%;

            top:-250px;
            left:-250px;

            filter:blur(120px);

        }

        .hero::after{

            content:'';

            position:absolute;

            width:600px;
            height:600px;

            background:
            rgba(14,165,233,0.18);

            border-radius:50%;

            bottom:-220px;
            right:-220px;

            filter:blur(120px);

        }

        .hero-content{

            position:relative;
            z-index:2;

        }

        .mini-badge{

            display:inline-block;

            padding:12px 24px;

            border-radius:50px;

            background:
            rgba(255,255,255,0.08);

            border:
            1px solid rgba(255,255,255,0.12);

            color:#7dd3fc;

            font-size:14px;

            font-weight:600;

            margin-bottom:28px;

            backdrop-filter:blur(10px);

        }

        .hero h1{

            font-size:72px;

            line-height:1.15;

            font-weight:900;

            color:white;

            margin-bottom:28px;

        }

        .hero h1 span{

            color:#38bdf8;

        }

        .hero p{

            color:#cbd5e1;

            font-size:20px;

            line-height:1.9;

            margin-bottom:45px;

            max-width:650px;

        }

        .btn-main{

            background:
            linear-gradient(
                135deg,
                #38bdf8,
                #2563eb
            );

            border:none;

            padding:18px 42px;

            border-radius:18px;

            color:white;

            font-size:18px;

            font-weight:700;

            text-decoration:none;

            display:inline-flex;
            align-items:center;
            gap:10px;

            transition:.35s;

            box-shadow:
            0 15px 35px rgba(37,99,235,0.35);

        }

        .btn-main:hover{

            transform:
            translateY(-6px);

            color:white;

            box-shadow:
            0 22px 45px rgba(56,189,248,0.4);

        }

        /* ================= HERO IMAGE ================= */

        .hero-image{

            position:relative;

            z-index:2;

        }

        .hero-image img{

            width:100%;

            max-width:560px;

            animation:
            floating 4s ease-in-out infinite;

            filter:
            drop-shadow(0 30px 60px rgba(0,0,0,0.4));

        }

        @keyframes floating{

            0%{
                transform:translateY(0px);
            }

            50%{
                transform:translateY(-18px);
            }

            100%{
                transform:translateY(0px);
            }

        }

        /* ================= FITUR ================= */

        .fitur{

            padding:120px 0;

            background:
            linear-gradient(
                180deg,
                #f8fafc,
                #e2e8f0
            );

        }

        .section-title{

            font-size:54px;

            font-weight:900;

            color:#020617;

            margin-bottom:15px;

        }

        .section-subtitle{

            color:#64748b;

            font-size:19px;

            margin-bottom:70px;

        }

        .feature-card{

            position:relative;

            background:
            rgba(255,255,255,0.85);

            border-radius:32px;

            padding:50px 35px;

            overflow:hidden;

            transition:.4s;

            backdrop-filter:blur(12px);

            border:
            1px solid rgba(255,255,255,0.3);

            box-shadow:
            0 15px 40px rgba(0,0,0,0.08);

            height:100%;

        }

        .feature-card:hover{

            transform:
            translateY(-14px);

            box-shadow:
            0 25px 50px rgba(37,99,235,0.18);

        }

        .feature-card::before{

            content:'';

            position:absolute;

            width:180px;
            height:180px;

            background:
            rgba(59,130,246,0.08);

            border-radius:50%;

            top:-60px;
            right:-60px;

        }

        .icon-circle{

            width:110px;
            height:110px;

            border-radius:28px;

            display:flex;
            align-items:center;
            justify-content:center;

            margin:auto;

            margin-bottom:35px;

            background:
            linear-gradient(
                135deg,
                #38bdf8,
                #2563eb
            );

            color:white;

            font-size:42px;

            box-shadow:
            0 15px 30px rgba(37,99,235,0.25);

        }

        .feature-card h4{

            font-size:30px;

            font-weight:800;

            color:#020617;

            margin-bottom:18px;

        }

        .feature-card p{

            color:#64748b;

            font-size:16px;

            line-height:1.9;

        }

        /* ================= CTA ================= */

        .cta{

            padding:120px 0;

            position:relative;

            overflow:hidden;

            background:
            linear-gradient(
                135deg,
                #020617,
                #0f172a,
                #1e40af
            );

        }

        .cta::before{

            content:'';

            position:absolute;

            width:450px;
            height:450px;

            background:
            rgba(56,189,248,0.12);

            border-radius:50%;

            top:-180px;
            right:-150px;

            filter:blur(80px);

        }

        .cta h2{

            color:white;

            font-size:58px;

            font-weight:900;

            margin-bottom:22px;

        }

        .cta p{

            color:#cbd5e1;

            font-size:20px;

            margin-bottom:40px;

        }

        /* ================= FOOTER ================= */

        footer{

            background:#020617;

            color:#94a3b8;

            padding:32px;

            text-align:center;

            font-size:15px;

            border-top:
            1px solid rgba(255,255,255,0.05);

        }

        /* ================= RESPONSIVE ================= */

        @media(max-width:768px){

            .hero{

                text-align:center;

                padding-top:120px;

            }

            .hero h1{

                font-size:46px;

            }

            .hero p{

                font-size:18px;

            }

            .hero-image{

                margin-top:50px;

            }

            .section-title{

                font-size:38px;

            }

            .cta h2{

                font-size:40px;

            }

        }

    </style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg fixed-top">

    <div class="container">

        <a class="navbar-brand"
           href="{{ route('welcome') }}">

            <i class="fa-solid fa-building-columns"></i>

            PKL Connect

        </a>

    </div>

</nav>

<!-- HERO -->

<section class="hero">

    <div class="container hero-content">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <div class="mini-badge">

                    🚀 Sistem PKL Digital Modern

                </div>

                <h1>

                    Masa Depan
                    <span>PKL Sekolah</span>
                    Dimulai Dari Sini

                </h1>

                <p>

                    PKL Connect membantu siswa
                    menemukan perusahaan terbaik,
                    melakukan booking PKL online,
                    dan memantau proses PKL secara
                    cepat, modern, dan profesional.

                </p>

                <a href="{{ route('login') }}"
                   class="btn-main">

                    <i class="fa-solid fa-arrow-right-to-bracket"></i>

                    Mulai Sekarang

                </a>

            </div>

            <div class="col-lg-6 text-center hero-image">

                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">

            </div>

        </div>

    </div>

</section>

<!-- FITUR -->

<section class="fitur">

    <div class="container text-center">

        <h2 class="section-title">

            Fitur Premium

        </h2>

        <p class="section-subtitle">

            Dibuat khusus untuk mempermudah
            pengelolaan Praktik Kerja Lapangan

        </p>

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="feature-card">

                    <div class="icon-circle">

                        <i class="fa-solid fa-building"></i>

                    </div>

                    <h4>

                        Data DUDI

                    </h4>

                    <p>

                        Kelola data perusahaan PKL
                        secara profesional dengan
                        tampilan modern dan realtime.

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="feature-card">

                    <div class="icon-circle">

                        <i class="fa-solid fa-book-open"></i>

                    </div>

                    <h4>

                        Booking Online

                    </h4>

                    <p>

                        Siswa dapat booking tempat
                        PKL langsung melalui sistem
                        digital tanpa ribet.

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="feature-card">

                    <div class="icon-circle">

                        <i class="fa-solid fa-chart-line"></i>

                    </div>

                    <h4>

                        Statistik PKL

                    </h4>

                    <p>

                        Pantau data siswa, status
                        booking, dan laporan PKL
                        secara realtime.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- CTA -->

<section class="cta">

    <div class="container text-center">

        <h2>

            Siap Memulai PKL?

        </h2>

        <p>

            Gunakan PKL Connect sekarang
            dan rasakan sistem PKL digital modern.

        </p>

      

    </div>

</section>

<!-- FOOTER -->

<footer>

    © {{ date('Y') }}
    PKL Connect • SIJA SMKN 6 MALANG

</footer>

</body>

</html>