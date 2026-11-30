@extends('layouts.admin')

@section('title', 'Data Reservasi — SportField')
@section('page-title', 'Data Reservasi & Pembayaran')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reservations.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Cari Kode / Pemain</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="SF-... atau nama pemain">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Olahraga</label>
                <select name="sport_type" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Field::SPORT_TYPES as $value => $label)
                        <option value="{{ $value }}" {{ $sportType === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Status Reservasi</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\Reservation::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Tanggal Main</label>
                <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-success btn-sm w-100">Filter</button>
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pemain</th>
                    <th>Lapangan</th>
                    <th>Tanggal & Jam</th>
                    <th>Durasi</th>
                    <th>Total Harga</th>
                    <th>Status Reservasi</th>
                    <th>Status Pembayaran</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reservations as $reservation)
                    <tr>
                        <td class="fw-semibold small">{{ $reservation->reservation_code }}</td>
                        <td>
                            <div>{{ $reservation->user->name }}</div>
                            <div class="small text-muted">{{ $reservation->user->email }}</div>
                        </td>
                        <td>
                            <div>{{ $reservation->field->name }}</div>
                            <span class="badge bg-info-subtle text-info-emphasis">{{ $reservation->field->sportLabel() }}</span>
                        </td>
                        <td class="small">
                            <div>{{ $reservation->reservation_date->format('d M Y') }}</div>
                            <div class="fw-semibold">{{ $reservation->start_time }}–{{ $reservation->end_time }}</div>
                        </td>
                        <td>{{ $reservation->duration_hours }} jam</td>
                        <td class="fw-semibold">{{ $reservation->formattedTotalPrice() }}</td>
                        <td><span class="badge {{ $reservation->statusBadgeClass() }}">{{ $reservation->statusLabel() }}</span></td>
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
                            <a href="{{ route('admin.reservations.show', $reservation) }}" class="btn btn-outline-primary btn-sm">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Tidak ada data reservasi ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $reservations->links('pagination::bootstrap-5') }}
</div>
@endsection
