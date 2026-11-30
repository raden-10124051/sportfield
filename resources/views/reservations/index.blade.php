@extends('layouts.app')

@section('title', 'Riwayat Reservasi Saya — SportField')

@section('content')
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Riwayat Reservasi Saya</h1>
            <p class="text-muted small mb-0">Pantau status reservasi dan pembayaran simulasi Anda.</p>
        </div>

        <div class="d-flex gap-2">
            <form method="GET" action="{{ route('reservations.index') }}" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm" style="width: 200px;">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\Reservation::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-outline-success btn-sm">Filter</button>
            </form>
            <a href="{{ route('fields.index') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Pesan Lapangan
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Lapangan</th>
                        <th>Tanggal &amp; Jam</th>
                        <th>Durasi</th>
                        <th>Total Harga</th>
                        <th>Status Reservasi</th>
                        <th>Pembayaran</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservations as $reservation)
                        <tr>
                            <td class="fw-semibold small">{{ $reservation->reservation_code }}</td>
                            <td>
                                <div class="fw-semibold">{{ $reservation->field->name }}</div>
                                <span class="badge bg-info-subtle text-info-emphasis">{{ $reservation->field->sportLabel() }}</span>
                            </td>
                            <td class="small">
                                <div>{{ $reservation->reservation_date->format('d M Y') }}</div>
                                <div class="fw-semibold">{{ $reservation->start_time }}–{{ $reservation->end_time }}</div>
                            </td>
                            <td>{{ $reservation->duration_hours }} jam</td>
                            <td class="fw-semibold">{{ $reservation->formattedTotalPrice() }}</td>
                            <td>
                                <span class="badge {{ $reservation->statusBadgeClass() }}">{{ $reservation->statusLabel() }}</span>
                            </td>
                            <td>
                                @if ($reservation->payment)
                                    <span class="badge {{ $reservation->payment->statusBadgeClass() }}">
                                        {{ $reservation->payment->statusLabel() }}
                                    </span>
                                    @if ($reservation->payment->method)
                                        <div class="small text-muted mt-1">{{ $reservation->payment->methodLabel() }}</div>
                                    @endif
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    @if ($reservation->isPendingPayment())
                                        <a href="{{ route('reservations.payment', $reservation) }}" class="btn btn-warning btn-sm fw-semibold">
                                            Bayar
                                        </a>
                                    @endif
                                    <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-outline-primary btn-sm">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                                Anda belum memiliki riwayat reservasi.
                                <div class="mt-2">
                                    <a href="{{ route('fields.index') }}" class="btn btn-success btn-sm">Cari Lapangan Sekarang</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $reservations->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
