<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            font-size: 11pt;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .school-title {
            text-align: center;
        }
        .school-title h2 {
            margin: 0;
            font-size: 16pt;
            font-weight: bold;
        }
        .school-title h1 {
            margin: 5px 0 0 0;
            font-size: 18pt;
            font-weight: bold;
            color: #1e3a8a;
        }
        .school-title p {
            margin: 5px 0 0 0;
            font-size: 9pt;
            color: #555;
        }
        .report-title {
            text-align: center;
            font-weight: bold;
            font-size: 14pt;
            text-transform: uppercase;
            margin-bottom: 25px;
        }
        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .content-table th {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 8px;
            font-weight: bold;
            font-size: 10pt;
            text-align: left;
        }
        .content-table td {
            border: 1px solid #e2e8f0;
            padding: 8px;
            font-size: 10pt;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-success { background-color: #d1fae5; color: #065f46; }
        .badge-warning { background-color: #fef3c7; color: #92400e; }
        .badge-danger { background-color: #fee2e2; color: #991b1b; }
        .footer-sig {
            margin-top: 50px;
            width: 100%;
        }
        .footer-sig td {
            font-size: 10pt;
        }
    </style>
</head>
<body>

    <!-- Kop Surat Formal -->
    <table class="header-table">
        <tr>
            <td class="school-title">
                <h2>PEMERINTAH PROVINSI JAWA TIMUR</h2>
                <h2>DINAS PENDIDIKAN</h2>
                <h1>SMK NEGERI 6 MALANG</h1>
                <p>Jl. Ki Ageng Gribig No. 28, Madyopuro, Kec. Kedungkandang, Kota Malang, Jawa Timur 65139</p>
            </td>
        </tr>
    </table>

    <!-- Judul Dokumen -->
    <div class="report-title">
        {{ $title }}
    </div>

    <!-- Tabel Data Siswa -->
    <table class="content-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">NIS</th>
                <th style="width: 25%;">Nama Lengkap</th>
                <th style="width: 15%;">Kelas</th>
                <th style="width: 25%;">Perusahaan Terpilih</th>
                <th style="width: 15%;">Status PKL</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswas as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nis }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->kelas }}</td>
                    <td>
                        @if($item->bookings->where('status', 'diterima')->first())
                            {{ $item->bookings->where('status', 'diterima')->first()->dudi->nama_perusahaan }}
                        @elseif($item->bookings->where('status', 'pending')->first())
                            {{ $item->bookings->where('status', 'pending')->first()->dudi->nama_perusahaan }} (Proses)
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($item->status_pkl === 'diterima')
                            <span class="badge badge-success">Diterima</span>
                        @elseif($item->status_pkl === 'booking')
                            <span class="badge badge-warning">Proses</span>
                        @else
                            <span class="badge badge-danger">Belum</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">Tidak ada data yang sesuai dengan kriteria filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan Formal -->
   <table class="footer-sig" style="margin-top: 60px;">
    <tr>
        <td style="width: 60%;"></td>
        <td style="text-align: center;">
    Malang, {{ date('d F Y') }}<br>

    @if(isset($nama_walikelas))
        Wali Kelas {{ $kelas }}<br><br><br><br>

        <strong>{{ $nama_walikelas }}</strong><br>
        NIP. {{ $nip_walikelas }}
    @else
        Kepala Program Keahlian SIJA<br><br><br><br>

        <strong>Ratna Puspita Sari, S.ST.</strong><br>
        NIP. 198506032009032003
    @endif
</td>
    </tr>
</table>

</body>
</html>
