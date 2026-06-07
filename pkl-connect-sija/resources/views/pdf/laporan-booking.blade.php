<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Booking PKL</title>
    <style>
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 12px; 
            line-height: 1.5;
        }
        h2 { 
            text-align: center; 
            text-transform: uppercase;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            margin-bottom: 30px;
        }
        table, th, td { 
            border: 1px solid #000; 
            padding: 8px; 
            text-align: left; 
        }
        th { 
            background-color: #f2f2f2; 
        }
        .footer-wrapper {
            margin-top: 50px;
            width: 100%;
        }
        .signature-box {
            float: right; 
            width: 300px; 
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>{{ $title }}</h2>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th>Nama Siswa</th>
                <th>DUDI (Perusahaan)</th>
                <th>Status</th>
                <th>Tanggal Booking</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $index => $item)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $item->siswa->nama ?? '-' }}</td>
                <td>{{ $item->dudi->nama_perusahaan ?? '-' }}</td>
                <td>{{ ucfirst($item->status) }}</td>
                <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer-wrapper">
        <div class="signature-box">
            <p>Dicetak pada: {{ date('d-m-Y') }}</p>
            <p>Mengetahui,</p>
            <br><br><br>
            <p><strong>Ratna Puspita Sari, S.ST.</strong></p>
            <p>NIP. 19850603 200903 2 003</p>
        </div>
    </div>

</body>
</html>