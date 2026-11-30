@extends('layouts.app')

@section('title', 'Pembayaran Simulasi — SportField')

@section('content')
<div class="container">
    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center gap-3 mb-4">
        <i class="bi bi-info-circle-fill fs-4"></i>
        <div>
            <div class="fw-bold">Mode Simulasi — Mock Payment Gateway</div>
            <div class="small">
                QRIS dan Virtual Account di halaman ini hanya simulasi. Tidak ada uang sungguhan yang ditransaksikan dan bukan verifikasi transfer bank nyata.
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Ringkasan Tagihan -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h1 class="h5 fw-bold mb-0">Ringkasan Tagihan</h1>
                </div>
                <div class="card-body p-4">
                    <div class="bg-warning-subtle border border-warning rounded-3 p-3 text-center mb-4">
                        <div class="small text-warning-emphasis fw-semibold">Batas Waktu Pembayaran (5 Menit)</div>
                        <div class="fs-3 fw-bold text-danger" id="countdownTimer" data-expires-at="{{ $reservation->expires_at?->toIso8601String() }}">
                            --:--
                        </div>
                        <div class="small text-muted">
                            Berakhir pukul {{ $reservation->expires_at?->format('H:i:s') }} WIB
                        </div>
                    </div>

                    <dl class="row small mb-0">
                        <dt class="col-5 text-muted">Kode Reservasi</dt>
                        <dd class="col-7 fw-semibold">{{ $reservation->reservation_code }}</dd>

                        <dt class="col-5 text-muted">Kode Tagihan</dt>
                        <dd class="col-7 fw-semibold">{{ $reservation->payment->payment_code }}</dd>

                        <dt class="col-5 text-muted">Lapangan</dt>
                        <dd class="col-7">{{ $reservation->field->name }}</dd>

                        <dt class="col-5 text-muted">Tanggal</dt>
                        <dd class="col-7">{{ $reservation->reservation_date->format('d F Y') }}</dd>

                        <dt class="col-5 text-muted">Waktu</dt>
                        <dd class="col-7 fw-semibold">{{ $reservation->start_time }}–{{ $reservation->end_time }} ({{ $reservation->duration_hours }} jam)</dd>

                        <dt class="col-5 text-muted pt-2 border-top mt-2">Total Bayar</dt>
                        <dd class="col-7 fs-5 fw-bold text-success pt-2 border-top mt-2">{{ $reservation->formattedTotalPrice() }}</dd>
                    </dl>
                </div>
            </div>

            @if (app()->isLocal())
                <div class="card border-warning shadow-sm mt-3">
                    <div class="card-body">
                        <div class="small fw-bold text-warning-emphasis mb-1">
                            <i class="bi bi-tools me-1"></i>Bantuan Pengujian Lokal (Dev/Testing)
                        </div>
                        <p class="small text-muted mb-2">
                            Uji mekanisme kedaluwarsa 5 menit secara langsung tanpa harus menunggu 5 menit:
                        </p>
                        <form method="POST" action="{{ route('reservations.payment.simulate-expire', $reservation) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-warning btn-sm w-100 fw-semibold">
                                <i class="bi bi-hourglass-bottom me-1"></i>Simulasi Batas Waktu 5 Menit Habis
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        <!-- Pilihan Metode Mock Payment & Aksi -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h5 fw-bold mb-0">Pilih Metode Pembayaran Simulasi</h2>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('reservations.payment.process', $reservation) }}" id="paymentForm">
                        @csrf

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <input type="radio" class="btn-check" name="method" id="methodQris" value="qris" autocomplete="off" checked>
                                <label class="btn btn-outline-success w-100 p-3 text-start h-100" for="methodQris">
                                    <div class="fw-bold"><i class="bi bi-qr-code-scan me-2"></i>QRIS Simulasi</div>
                                    <div class="small opacity-75">Tampilan kode QR simulasi instan</div>
                                </label>
                            </div>
                            <div class="col-sm-6">
                                <input type="radio" class="btn-check" name="method" id="methodVa" value="virtual_account" autocomplete="off">
                                <label class="btn btn-outline-success w-100 p-3 text-start h-100" for="methodVa">
                                    <div class="fw-bold"><i class="bi bi-bank me-2"></i>Virtual Account Simulasi</div>
                                    <div class="small opacity-75">Nomor rekening virtual simulasi</div>
                                </label>
                            </div>
                        </div>

                        <!-- Panel QRIS Simulasi -->
                        <div id="qrisPanel" class="border rounded-3 p-4 text-center bg-light mb-4">
                            <span class="badge bg-dark mb-2">QRIS SIMULASI</span>
                            <div class="fw-semibold mb-2">SportField Simulation Merchant</div>
                            <div class="d-inline-block bg-white p-3 rounded border shadow-sm mb-2">
                                <svg width="140" height="140" viewBox="0 0 140 140" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="QRIS Simulasi">
                                    <rect width="140" height="140" fill="#ffffff"/>
                                    <rect x="10" y="10" width="36" height="36" fill="none" stroke="#111" stroke-width="6"/>
                                    <rect x="20" y="20" width="16" height="16" fill="#111"/>
                                    <rect x="94" y="10" width="36" height="36" fill="none" stroke="#111" stroke-width="6"/>
                                    <rect x="104" y="20" width="16" height="16" fill="#111"/>
                                    <rect x="10" y="94" width="36" height="36" fill="none" stroke="#111" stroke-width="6"/>
                                    <rect x="20" y="104" width="16" height="16" fill="#111"/>
                                    <rect x="58" y="18" width="10" height="10" fill="#111"/>
                                    <rect x="72" y="30" width="12" height="12" fill="#111"/>
                                    <rect x="56" y="54" width="28" height="28" fill="#198754"/>
                                    <rect x="18" y="60" width="14" height="14" fill="#111"/>
                                    <rect x="96" y="60" width="18" height="12" fill="#111"/>
                                    <rect x="60" y="96" width="16" height="16" fill="#111"/>
                                    <rect x="94" y="98" width="14" height="14" fill="#111"/>
                                    <rect x="114" y="114" width="16" height="16" fill="#111"/>
                                </svg>
                            </div>
                            <div class="small text-muted">Nominal Tagihan: <strong>{{ $reservation->formattedTotalPrice() }}</strong></div>
                        </div>

                        <!-- Panel Virtual Account Simulasi -->
                        <div id="vaPanel" class="border rounded-3 p-4 bg-light mb-4 d-none">
                            <span class="badge bg-primary mb-2">VIRTUAL ACCOUNT SIMULASI</span>
                            <div class="small text-muted mb-1">Bank Simulasi SportField</div>
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 bg-white border rounded p-3 mb-2">
                                <span class="fs-4 fw-bold letter-spacing-1" id="vaNumber">{{ $reservation->payment->simulatedVirtualAccountNumber() }}</span>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="copyVaBtn">
                                    <i class="bi bi-clipboard me-1"></i>Salin Nomor
                                </button>
                            </div>
                            <div class="small text-muted">Total Pembayaran Simulasi: <strong>{{ $reservation->formattedTotalPrice() }}</strong></div>
                        </div>

                        <hr class="my-4">

                        <p class="small text-muted mb-3">
                            Pilih salah satu hasil simulasi di bawah ini untuk menguji alur pembayaran:
                        </p>

                        <div class="d-grid gap-2 d-sm-flex">
                            <button type="submit" name="outcome" value="success" class="btn btn-success flex-fill fw-semibold py-2">
                                <i class="bi bi-check-circle-fill me-1"></i>Simulasi Pembayaran Berhasil
                            </button>
                            <button type="submit" name="outcome" value="failed" class="btn btn-outline-danger flex-fill fw-semibold py-2">
                                <i class="bi bi-x-circle-fill me-1"></i>Simulasi Pembayaran Gagal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const methodQris = document.getElementById('methodQris');
    const methodVa = document.getElementById('methodVa');
    const qrisPanel = document.getElementById('qrisPanel');
    const vaPanel = document.getElementById('vaPanel');
    const copyVaBtn = document.getElementById('copyVaBtn');
    const vaNumber = document.getElementById('vaNumber');
    const timerEl = document.getElementById('countdownTimer');

    function syncMethodPanel() {
        if (methodVa.checked) {
            qrisPanel.classList.add('d-none');
            vaPanel.classList.remove('d-none');
        } else {
            vaPanel.classList.add('d-none');
            qrisPanel.classList.remove('d-none');
        }
    }

    methodQris.addEventListener('change', syncMethodPanel);
    methodVa.addEventListener('change', syncMethodPanel);
    syncMethodPanel();

    if (copyVaBtn && vaNumber) {
        copyVaBtn.addEventListener('click', function () {
            navigator.clipboard?.writeText(vaNumber.textContent.trim());
            copyVaBtn.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin';
            setTimeout(() => {
                copyVaBtn.innerHTML = '<i class="bi bi-clipboard me-1"></i>Salin Nomor';
            }, 1500);
        });
    }

    if (timerEl && timerEl.dataset.expiresAt) {
        const expiresAt = new Date(timerEl.dataset.expiresAt).getTime();

        function updateTimer() {
            const diffSeconds = Math.floor((expiresAt - Date.now()) / 1000);
            if (diffSeconds <= 0) {
                timerEl.textContent = '00:00 (Kedaluwarsa)';
                return;
            }
            const mins = String(Math.floor(diffSeconds / 60)).padStart(2, '0');
            const secs = String(diffSeconds % 60).padStart(2, '0');
            timerEl.textContent = mins + ':' + secs;
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    }
});
</script>
@endpush
