@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-4">Riwayat Booking PKL</h3>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-uppercase small text-muted">
                        <tr>
                            <th class="ps-4 py-3">No</th>
                            <th class="py-3">Perusahaan (DUDI)</th>
                            <th class="py-3">Tanggal Booking</th>
                            <th class="py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Pastikan di controller, kamu mengirim variabel $bookings --}}
                        @forelse($bookings as $index => $booking)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td>{{ $booking->dudi->nama_perusahaan ?? '-' }}</td>
                            <td>{{ $booking->created_at->format('d M Y') }}</td>
                            <td class="text-center">
                                <span class="badge bg-{{ $booking->status == 'diterima' ? 'success' : ($booking->status == 'pending' ? 'warning' : 'danger') }} rounded-pill px-3">
                                    {{ strtoupper($booking->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">Belum ada riwayat booking.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection