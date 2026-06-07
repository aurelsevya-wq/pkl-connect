@extends('layouts.app')

@section('content')
<style>
    /* Global Overrides & Variables */
    :root {
        --subtle-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        --card-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
    }

    body {
        background-color: #f8fafc;
    }

    .booking-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .custom-table {
        margin-bottom: 0;
    }

    .custom-table thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 700;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .custom-table tbody tr {
        transition: all 0.2s ease-in-out;
        border-bottom: 1px solid #f1f5f9;
    }

    .custom-table tbody tr:last-child {
        border-bottom: none;
    }

    .custom-table tbody tr:hover {
        background-color: #f8fafc; 
        transform: scale(1.002);
    }

    .custom-table tbody td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        color: #334155;
    }

    /* Styling Badge Status Premium */
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        letter-spacing: 0.025em;
    }

    /* Status Dot Indicator */
    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }

    .badge-pending {
        background-color: #fef3c7;
        color: #d97706;
        border: 1px solid #fde68a;
    }
    .badge-pending .status-dot {
        background-color: #d97706;
        box-shadow: 0 0 8px #d97706;
    }

    .badge-diterima {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .badge-diterima .status-dot {
        background-color: #15803d;
        box-shadow: 0 0 8px #15803d;
    }

    .badge-ditolak {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .badge-ditolak .status-dot {
        background-color: #b91c1c;
        box-shadow: 0 0 8px #b91c1c;
    }

    /* Avatar Minimalis Berposisi Tengah Sempurna */
    .avatar-icon {
        width: 40px;
        height: 40px;
        background-color: #eff6ff;
        color: #2563eb;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        flex-shrink: 0;
    }

    .company-icon {
        width: 40px;
        height: 40px;
        background-color: #f0fdf4;
        color: #16a34a;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        flex-shrink: 0;
    }
</style>

<div class="container-fluid py-5" style="max-width: 1400px;">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 pb-4 border-bottom">
        <div class="mb-3 mb-md-0">
            <h2 class="fw-extrabold text-dark mb-1" style="letter-spacing: -0.03em; font-weight: 800;">
                Riwayat Booking Kelas {{ Auth::user()->waliKelas->kelas_diampu ?? 'SIJA' }}
            </h2>
            <p class="text-muted mb-0" style="font-size: 0.95rem;">Memantau seluruh log pengajuan tempat prakerin oleh siswa secara real-time.</p>
        </div>
        <div>
            <div class="badge bg-white text-dark border px-3 py-2 rounded-3 shadow-sm d-flex align-items-center gap-2" style="font-size: 0.9rem;">
                <span class="text-muted font-monospace">Total Log:</span>
                <span class="fw-bold bg-dark text-white px-2 py-0.5 rounded">{{ count($bookings) }}</span>
            </div>
        </div>
    </div>

    <div class="card booking-card">
        <div class="table-responsive">
            <table class="table custom-table table-borderless align-middle">
                <thead>
                    <tr>
                        <th style="width: 40%;">Siswa</th>
                        <th style="width: 40%;">DUDI (Instansi/Perusahaan)</th>
                        <th style="width: 20%;" class="text-center">Status Akses</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-icon">
                                    {{ strtoupper(substr($booking->siswa->nama ?? 'S', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark mb-0" style="font-size: 0.95rem;">{{ $booking->siswa->nama ?? '-' }}</div>
                                    <small class="text-muted font-monospace" style="font-size: 0.8rem;">NIS: {{ $booking->siswa->nis ?? $booking->siswa->username ?? '-' }}</small>
                                </div>
                            </div>
                        </td>
                        
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="company-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-building" viewBox="0 0 16 16">
                                        <path d="M4 2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5 .5v1a.5.5 0 0 1-.5 .5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5 .5v1a.5.5 0 0 1-.5 .5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5 .5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zM4 5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5 .5v1a.5.5 0 0 1-.5 .5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5 .5v1a.5.5 0 0 1-.5 .5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5 .5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zM4 8.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5 .5v1a.5.5 0 0 1-.5 .5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5 .5v1a.5.5 0 0 1-.5 .5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5 .5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm-7 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5 .5v1a.5.5 0 0 1-.5 .5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5 .5v1a.5.5 0 0 1-.5 .5h-1a.5.5 0 0 1-.5-.5z"/>
                                        <path d="M2 1a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1zm11 0H3v14h3v-2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5 .5V15h3z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark mb-0" style="font-size: 0.95rem;">{{ $booking->dudi->nama_perusahaan ?? '-' }}</div>
                                    <small class="text-muted" style="font-size: 0.85rem;">{{ $booking->dudi->bidang_usaha ?? 'Sektor Industri' }}</small>
                                </div>
                            </div>
                        </td>
                        
                        <td class="text-center">
                            @php
                                $statusLower = strtolower($booking->status);
                                $badgeClass = 'badge-pending';
                                $statusText = 'Pending';

                                if (in_array($statusLower, ['diterima', 'disetujui', 'approved'])) {
                                    $badgeClass = 'badge-diterima';
                                    $statusText = 'Diterima';
                                } elseif (in_array($statusLower, ['ditolak', 'rejected'])) {
                                    $badgeClass = 'badge-ditolak';
                                    $statusText = 'Ditolak';
                                }
                            @endphp
                            
                            <span class="status-badge {{ $badgeClass }}">
                                <span class="status-dot"></span>
                                {{ $statusText }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-5 my-4 text-muted">
                            <div class="mb-3 text-secondary" style="opacity: 0.6;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-inboxes" viewBox="0 0 16 16">
                                    <path d="M4.98 4a.5.5 0 0 0-.39.188L1.54 8H6a.5.5 0 0 1 .5 .5 1.5 1.5 0 0 0 3 0A.5.5 0 0 1 10 8h4.46l-3.05-3.812A.5.5 0 0 0 11.02 4H4.98zm9.917 5H10.5a2.5 2.5 0 0 1-5 0H1.103l.512 4.149A1.5 1.5 0 0 0 3.104 15h9.792a1.5 1.5 0 0 0 1.489-1.351L14.897 9zm-13-1L1.14 7.51A1.5 1.5 0 0 1 2.525 5h10.95a1.5 1.5 0 0 1 1.385 2.51l-.758.948A2.5 2.5 0 0 0 12.5 8H14a1 1 0 0 1 1 1v4.5a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V9a1 1 0 0 1 1-1h1.5a2.5 2.5 0 0 0-1.53-.49z"/>
                                </svg>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Tidak Ada Data Pengajuan</h6>
                            <p class="small text-muted mb-0">Belum ada riwayat pendaftaran atau booking dari kelas ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection