@extends('layouts.app')

@section('title', 'Detail Reservasi ' . $reservation->reservation_code . ' — SportField')

@section('content')
<div class="container">
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat Reservasi
        </a>
        @if ($reservation->isPendingPayment())
            <a href="{{ route('reservations.payment', $reservation) }}" class="btn btn-warning btn-sm fw-semibold">
                <i class="bi bi-credit-card me-1"></i>Lanjutkan Pembayaran Simulasi
            </a>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h5 fw-bold mb-0">Detail Reservasi</h1>
                    <span class="badge {{ $reservation->statusBadgeClass() }} fs-6">{{ $reservation->statusLabel() }}</span>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Kode Reservasi</dt>
                        <dd class="col-sm-8 fw-bold">{{ $reservation->reservation_code }}</dd>

                        <dt class="col-sm-4 text-muted">Lapangan</dt>
                        <dd class="col-sm-8">{{ $reservation->field->name }}</dd>

                        <dt class="col-sm-4 text-muted">Jenis Olahraga</dt>
                        <dd class="col-sm-8">{{ $reservation->field->sportLabel() }}</dd>

                        <dt class="col-sm-4 text-muted">Tanggal Main</dt>
                        <dd class="col-sm-8">{{ $reservation->reservation_date->format('d F Y') }}</dd>

                        <dt class="col-sm-4 text-muted">Waktu Bermain</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $reservation->start_time }}–{{ $reservation->end_time }} ({{ $reservation->duration_hours }} jam)</dd>

                        <dt class="col-sm-4 text-muted">Harga / Jam</dt>
                        <dd class="col-sm-8">{{ $reservation->field->formattedPrice() }}</dd>

                        <dt class="col-sm-4 text-muted">Total Harga</dt>
                        <dd class="col-sm-8 fs-5 fw-bold text-success">{{ $reservation->formattedTotalPrice() }}</dd>

                        @if ($reservation->isPendingPayment() && $reservation->expires_at)
                            <dt class="col-sm-4 text-muted">Batas Pembayaran</dt>
                            <dd class="col-sm-8 text-danger fw-semibold">{{ $reservation->expires_at->format('d M Y H:i:s') }}</dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">Informasi Pembayaran Simulasi</h2>
                    @if ($reservation->payment)
                        <span class="badge {{ $reservation->payment->statusBadgeClass() }}">
                            {{ $reservation->payment->statusLabel() }}
                        </span>
                    @endif
                </div>
                <div class="card-body p-4">
                    @if ($reservation->payment)
                        <dl class="row mb-3">
                            <dt class="col-sm-5 text-muted">Kode Tagihan</dt>
                            <dd class="col-sm-7 fw-semibold">{{ $reservation->payment->payment_code }}</dd>

                            <dt class="col-sm-5 text-muted">Metode</dt>
                            <dd class="col-sm-7">{{ $reservation->payment->methodLabel() }}</dd>

                            <dt class="col-sm-5 text-muted">Nominal</dt>
                            <dd class="col-sm-7 fw-bold">{{ $reservation->payment->formattedAmount() }}</dd>

                            <dt class="col-sm-5 text-muted">Waktu Dibayar</dt>
                            <dd class="col-sm-7">{{ $reservation->payment->paid_at ? $reservation->payment->paid_at->format('d M Y H:i:s') : '-' }}</dd>
                        </dl>
                    @endif

                    @if ($reservation->isPendingPayment())
                        <a href="{{ route('reservations.payment', $reservation) }}" class="btn btn-warning w-100 fw-semibold mb-3">
                            <i class="bi bi-wallet2 me-1"></i>Buka Halaman Pembayaran Simulasi
                        </a>
                    @endif

                    <div class="alert alert-light border small mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Pembayaran pada SportField menggunakan <strong>Mock Payment Gateway</strong> untuk keperluan simulasi dan tugas kuliah.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
