@extends('layouts.admin')

@section('title', 'Detail Reservasi — SportField')
@section('page-title', 'Detail Reservasi ' . $reservation->reservation_code)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Reservasi
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0 fw-bold">Informasi Reservasi</h2>
                <span class="badge {{ $reservation->statusBadgeClass() }}">{{ $reservation->statusLabel() }}</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Kode Reservasi</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $reservation->reservation_code }}</dd>

                    <dt class="col-sm-4 text-muted">Pemain</dt>
                    <dd class="col-sm-8">{{ $reservation->user->name }} ({{ $reservation->user->email }})</dd>

                    <dt class="col-sm-4 text-muted">Lapangan</dt>
                    <dd class="col-sm-8">{{ $reservation->field->name }}</dd>

                    <dt class="col-sm-4 text-muted">Jenis Olahraga</dt>
                    <dd class="col-sm-8">{{ $reservation->field->sportLabel() }}</dd>

                    <dt class="col-sm-4 text-muted">Tanggal Main</dt>
                    <dd class="col-sm-8">{{ $reservation->reservation_date->format('d F Y') }}</dd>

                    <dt class="col-sm-4 text-muted">Jam Main</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $reservation->start_time }}–{{ $reservation->end_time }}</dd>

                    <dt class="col-sm-4 text-muted">Durasi</dt>
                    <dd class="col-sm-8">{{ $reservation->duration_hours }} jam</dd>

                    <dt class="col-sm-4 text-muted">Total Harga</dt>
                    <dd class="col-sm-8 fw-bold text-success">{{ $reservation->formattedTotalPrice() }}</dd>

                    @if ($reservation->expires_at && $reservation->isPendingPayment())
                        <dt class="col-sm-4 text-muted">Batas Pembayaran</dt>
                        <dd class="col-sm-8 text-warning-emphasis">{{ $reservation->expires_at->format('d M Y H:i:s') }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0 fw-bold">Status Pembayaran Simulasi</h2>
                @if ($reservation->payment)
                    <span class="badge {{ $reservation->payment->statusBadgeClass() }}">
                        {{ $reservation->payment->statusLabel() }}
                    </span>
                @endif
            </div>
            <div class="card-body">
                @if ($reservation->payment)
                    <dl class="row mb-3">
                        <dt class="col-sm-5 text-muted">Kode Tagihan</dt>
                        <dd class="col-sm-7 fw-semibold">{{ $reservation->payment->payment_code }}</dd>

                        <dt class="col-sm-5 text-muted">Metode Simulasi</dt>
                        <dd class="col-sm-7">{{ $reservation->payment->methodLabel() }}</dd>

                        <dt class="col-sm-5 text-muted">Nominal</dt>
                        <dd class="col-sm-7 fw-bold">{{ $reservation->payment->formattedAmount() }}</dd>

                        <dt class="col-sm-5 text-muted">Waktu Dibayar</dt>
                        <dd class="col-sm-7">{{ $reservation->payment->paid_at ? $reservation->payment->paid_at->format('d M Y H:i:s') : '-' }}</dd>
                    </dl>
                @endif

                <div class="alert alert-light border small mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Pembayaran dikelola otomatis oleh <strong>Mock Payment Gateway</strong>. Admin tidak melakukan verifikasi transfer bank manual.
                </div>
            </div>
        </div>

        @if (in_array($reservation->status, [\App\Models\Reservation::STATUS_PENDING_PAYMENT, \App\Models\Reservation::STATUS_CONFIRMED], true))
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h6 fw-bold text-danger">Tindakan Admin</h2>
                    <p class="small text-muted">
                        Jika lapangan tidak dapat digunakan (misalnya perawatan mendadak), admin dapat membatalkan reservasi ini untuk melepaskan slot.
                    </p>
                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#cancelReservationModal">
                        <i class="bi bi-x-octagon me-1"></i>Batalkan Reservasi
                    </button>
                </div>
            </div>

            <div class="modal fade" id="cancelReservationModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Konfirmasi Pembatalan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            Yakin ingin membatalkan reservasi <strong>{{ $reservation->reservation_code }}</strong> ({{ $reservation->start_time }}–{{ $reservation->end_time }})? Slot jadwal akan langsung dilepaskan.
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                            <form method="POST" action="{{ route('admin.reservations.cancel', $reservation) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-danger btn-sm">Ya, Batalkan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
