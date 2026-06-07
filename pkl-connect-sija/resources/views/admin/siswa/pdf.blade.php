<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Siswa SIJA</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Data Siswa PKL SIJA</h2>
        <p>SMK Negeri [Nama Sekolah Anda] | Tahun Ajaran 2026</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>NIS</th>
                <th>Nama Lengkap</th>
                <th>Kelas</th>
                <th>Status PKL</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $siswa)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $siswa->nis }}</td>
                <td>{{ $siswa->nama }}</td>
                <td>{{ $siswa->kelas }}</td>
                <td>{{ ucfirst($siswa->status_pkl) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
        <br><br><br>
        <p>Ratna Puspita Sari, S.ST.</p>
        <p>( _______________________ )</p>
        <p>NIP 198506032009032003</p>
    </div>

</body>
</html>