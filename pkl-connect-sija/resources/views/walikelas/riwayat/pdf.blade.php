<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan PKL {{ $walikelas->kelas_diampu }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .status-diterima { color: green; font-weight: bold; }
        .status-ditolak { color: red; font-weight: bold; }
        .status-pending { color: orange; font-weight: bold; }
    </style>
</head>
<body>

    <h2>Laporan Monitoring PKL</h2>
    <div class="info">
        <strong>Kelas:</strong> {{ $walikelas->kelas_diampu }} <br>
        <strong>Wali Kelas:</strong> {{ $walikelas->nama }} <br>
        <strong>Tanggal Cetak:</strong> {{ date('d-m-Y') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Perusahaan (DUDI)</th>
                <th>Status</th>
                <th>Tanggal Booking</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $index => $b)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $b->siswa->nama ?? '-' }}</td>
                <td>{{ $b->dudi->nama_perusahaan ?? '-' }}</td>
                <td>
                    <span class="status-{{ $b->status }}">
                        {{ ucfirst($b->status) }}
                    </span>
                </td>
                <td>{{ $b->created_at ? $b->created_at->format('d-m-Y') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada data booking.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>