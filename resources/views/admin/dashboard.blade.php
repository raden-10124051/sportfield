@extends('layouts.admin')

@section('title', 'Dashboard Admin — SportField')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Total Lapangan</div>
                        <div class="fs-3 fw-bold mt-1">{{ $totalFields }}</div>
                        <div class="small text-success">{{ $activeFields }} aktif</div>
                    </div>
                    <span class="badge bg-success-subtle text-success p-2 fs-5"><i class="bi bi-grid-3x3-gap"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Total Reservasi</div>
                        <div class="fs-3 fw-bold mt-1">{{ $totalReservations }}</div>
                        <div class="small text-muted">Semua status</div>
                    </div>
                    <span class="badge bg-primary-subtle text-primary p-2 fs-5"><i class="bi bi-calendar2-check"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Menunggu Pembayaran</div>
                        <div class="fs-3 fw-bold mt-1 text-warning">{{ $pendingReservations }}</div>
                        <div class="small text-muted">Batas 5 menit</div>
                    </div>
                    <span class="badge bg-warning-subtle text-warning p-2 fs-5"><i class="bi bi-hourglass-split"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small">Terkonfirmasi</div>
                        <div class="fs-3 fw-bold mt-1 text-success">{{ $confirmedReservations }}</div>
                        <div class="small text-muted">Batal/Kedaluwarsa: {{ $cancelledOrExpiredReservations }}</div>
                    </div>
                    <span class="badge bg-success-subtle text-success p-2 fs-5"><i class="bi bi-check-circle"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h2 class="h6 text-muted mb-2">Total Simulasi Pembayaran Berhasil</h2>
                    <div class="fs-3 fw-bold text-success">Rp {{ number_format($totalSimulatedRevenue, 0, ',', '.') }}</div>
                    <p class="small text-muted mt-2 mb-0">
                        Nilai dihitung dari reservasi dengan status pembayaran simulasi <strong>Paid</strong>.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="{{ route('admin.fields.create') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Lapangan
                    </a>
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-clock me-1"></i>Jadwal Operasional
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0 fw-bold">Reservasi Terbaru</h2>
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Pemain</th>
                            <th>Lapangan</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentReservations as $reservation)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.reservations.show', $reservation) }}" class="fw-semibold text-decoration-none">
                                        {{ $reservation->reservation_code }}
                                    </a>
                                </td>
                                <td>{{ $reservation->user->name }}</td>
                                <td>{{ $reservation->field->name }}</td>
                                <td class="small">
                                    {{ $reservation->reservation_date->format('d M Y') }}<br>
                                    <span class="text-muted">{{ $reservation->start_time }}–{{ $reservation->end_time }}</span>
                                </td>
                                <td><span class="badge {{ $reservation->statusBadgeClass() }}">{{ $reservation->statusLabel() }}</span></td>
                                <td>
                                    @if ($reservation->payment)
                                        <span class="badge {{ $reservation->payment->statusBadgeClass() }}">{{ $reservation->payment->statusLabel() }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data reservasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
