@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-4">Riwayat Booking Siswa - {{ auth()->user()->waliKelas->kelas_diampu }}</h3>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-uppercase small text-muted">
                        <tr>
                            <th class="ps-4 py-3">No</th>
                            <th class="py-3">Nama Siswa</th>
                            <th class="py-3">Perusahaan (DUDI)</th>
                            <th class="py-3">Tanggal Booking</th>
                            <th class="py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $index => $booking)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td>{{ $booking->siswa->nama ?? '-' }}</td>
                            <td>{{ $booking->dudi->nama_perusahaan ?? '-' }}</td>
                            <td>{{ $booking->created_at->format('d M Y') }}</td>
                            <td class="text-center">
                                @php
                                    $statusColors = ['diterima' => 'success', 'pending' => 'warning', 'ditolak' => 'danger'];
                                    $color = $statusColors[$booking->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $color }}-subtle text-{{ $color }} rounded-pill px-3">
                                    {{ strtoupper($booking->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Belum ada riwayat booking di kelas ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection