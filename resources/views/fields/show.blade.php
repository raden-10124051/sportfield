@extends('layouts.app')

@section('title', $field->name . ' — SportField')

@section('content')
<div class="container">
    <div class="mb-3">
        <a href="{{ route('fields.index', ['sport_type' => $field->sport_type]) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Lapangan
        </a>
    </div>

    <div class="row g-4">
        <!-- Detail Lapangan & Jadwal Ketersediaan -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <span class="badge bg-success-subtle text-success px-3 py-2">{{ $field->sportLabel() }}</span>
                        <span class="badge {{ $field->isActive() ? 'bg-success' : 'bg-secondary' }}">
                            {{ $field->statusLabel() }}
                        </span>
                    </div>

                    <h1 class="h3 fw-bold mb-2">{{ $field->name }}</h1>
                    <p class="text-muted mb-3">{{ $field->description ?: 'Lapangan olahraga siap digunakan untuk latihan maupun pertandingan.' }}</p>

                    <div class="row g-3 bg-light rounded-3 p-3">
                        <div class="col-sm-6">
                            <div class="small text-muted">Harga Sewa per Jam</div>
                            <div class="fs-5 fw-bold text-success">{{ $field->formattedPrice() }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="small text-muted">Jam Operasional</div>
                            <div class="fs-5 fw-bold">
                                @if ($scheduleData['open_time'] && $scheduleData['close_time'])
                                    {{ $scheduleData['open_time'] }}–{{ $scheduleData['close_time'] }}
                                @else
                                    <span class="text-muted fs-6">Belum diatur / Tutup</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pilih Tanggal & Lihat Jadwal -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-calendar-week me-2 text-success"></i>Jadwal Ketersediaan</h2>
                    <form method="GET" action="{{ route('fields.show', $field) }}" class="d-flex align-items-center gap-2">
                        <label for="dateFilter" class="small text-muted mb-0">Tanggal:</label>
                        <input
                            type="date"
                            id="dateFilter"
                            name="date"
                            value="{{ $selectedDate }}"
                            min="{{ now()->toDateString() }}"
                            class="form-control form-control-sm"
                            onchange="this.form.submit()"
                        >
                        <button type="submit" class="btn btn-outline-success btn-sm">Cek</button>
                    </form>
                </div>

                <div class="card-body p-4">
                    @if (! $scheduleData['is_bookable'] && $scheduleData['reason'])
                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-exclamation-triangle me-1"></i>{{ $scheduleData['reason'] }}
                        </div>
                    @else
                        <!-- Rentang Jadwal Terisi -->
                        <div class="mb-4">
                            <div class="small fw-semibold text-muted mb-2">
                                Jadwal yang Sudah Terisi pada {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}:
                            </div>
                            @if ($scheduleData['active_bookings']->isEmpty())
                                <span class="badge bg-success-subtle text-success">Semua jam operasional masih kosong</span>
                            @else
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($scheduleData['active_bookings'] as $booking)
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis border px-3 py-2">
                                            <i class="bi bi-lock-fill me-1"></i>
                                            {{ $booking->start_time }}–{{ $booking->end_time }}
                                            ({{ $booking->status === \App\Models\Reservation::STATUS_CONFIRMED ? 'Terisi' : 'Menunggu Pembayaran' }})
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Grid Slot Jam -->
                        <div class="small fw-semibold text-muted mb-2">Pilih Jam Mulai (klik slot tersedia):</div>
                        <div class="row g-2" id="slotGrid">
                            @foreach ($scheduleData['slots'] as $slot)
                                <div class="col-6 col-sm-4 col-md-3">
                                    @if ($slot['state'] === 'available')
                                        <button
                                            type="button"
                                            class="btn w-100 border text-start p-2 slot-card slot-available bg-white"
                                            data-start-time="{{ $slot['start_time'] }}"
                                            data-max-duration="{{ $slot['max_duration'] }}"
                                        >
                                            <div class="fw-bold small">{{ $slot['start_time'] }}–{{ $slot['end_time'] }}</div>
                                            <div class="text-success" style="font-size: 0.72rem;">Tersedia</div>
                                        </button>
                                    @else
                                        <button
                                            type="button"
                                            class="btn w-100 border text-start p-2 slot-card slot-disabled"
                                            disabled
                                            title="{{ $slot['label'] }}"
                                        >
                                            <div class="fw-bold small">{{ $slot['start_time'] }}–{{ $slot['end_time'] }}</div>
                                            <div style="font-size: 0.72rem;">
                                                {{ $slot['state'] === 'booked' ? 'Sudah Terisi' : 'Terlewat' }}
                                            </div>
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="d-flex flex-wrap gap-3 mt-3 small text-muted">
                            <span><span class="badge bg-white text-dark border me-1">&nbsp;</span> Tersedia</span>
                            <span><span class="badge bg-success me-1">&nbsp;</span> Dipilih</span>
                            <span><span class="badge bg-secondary-subtle text-secondary border me-1">&nbsp;</span> Sudah Terisi / Tidak Tersedia</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Form Reservasi -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm sticky-top" style="top: 1.5rem;">
                <div class="card-header bg-success text-white py-3">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-calendar-plus me-2"></i>Form Reservasi Lapangan</h2>
                </div>
                <div class="card-body p-4">
                    @if (! $scheduleData['is_bookable'])
                        <div class="alert alert-secondary mb-0">
                            Reservasi tidak tersedia untuk tanggal atau lapangan ini.
                        </div>
                    @elseif (auth()->check() && auth()->user()->isAdmin())
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-shield-check me-1"></i>
                            Anda login sebagai <strong>Admin</strong>. Halaman pemesanan hanya diperuntukkan bagi akun pemain.
                        </div>
                    @else
                        @php
                            $availableSlots = collect($scheduleData['slots'])->where('state', 'available')->values();
                        @endphp

                        @if ($availableSlots->isEmpty())
                            <div class="alert alert-warning mb-0">
                                Tidak ada slot jam yang tersedia pada tanggal <strong>{{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}</strong>. Silakan pilih tanggal lain atau lapangan lain.
                            </div>
                        @else
                            <form method="POST" action="{{ route('reservations.store', $field) }}" id="reservationForm">
                                @csrf
                                <input type="hidden" name="reservation_date" value="{{ $selectedDate }}">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tanggal Main</label>
                                    <input type="text" class="form-control bg-light" value="{{ \Carbon\Carbon::parse($selectedDate)->format('d F Y') }}" readonly>
                                </div>

                                <div class="mb-3">
                                    <label for="start_time" class="form-label fw-semibold">Jam Mulai</label>
                                    <select name="start_time" id="start_time" class="form-select @error('start_time') is-invalid @enderror" required>
                                        <option value="">-- Pilih Jam Mulai --</option>
                                        @foreach ($availableSlots as $slot)
                                            <option
                                                value="{{ $slot['start_time'] }}"
                                                data-max-duration="{{ $slot['max_duration'] }}"
                                                {{ old('start_time') === $slot['start_time'] ? 'selected' : '' }}
                                            >
                                                {{ $slot['start_time'] }} (maks. {{ $slot['max_duration'] }} jam)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="duration_hours" class="form-label fw-semibold">Durasi Bermain (Kelipatan 1 Jam)</label>
                                    <select name="duration_hours" id="duration_hours" class="form-select @error('duration_hours') is-invalid @enderror" required>
                                        <option value="1">1 Jam</option>
                                    </select>
                                    @error('duration_hours')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="bg-light rounded-3 p-3 mb-3">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="text-muted">Jam Selesai Otomatis</span>
                                        <span class="fw-bold" id="previewEndTime">-</span>
                                    </div>
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="text-muted">Harga / Jam</span>
                                        <span>{{ $field->formattedPrice() }}</span>
                                    </div>
                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold">Estimasi Total Harga</span>
                                        <span class="fs-5 fw-bold text-success" id="previewTotalPrice">Rp 0</span>
                                    </div>
                                </div>

                                @guest
                                    <a href="{{ route('login') }}" class="btn btn-success w-100 fw-semibold">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk sebagai Pemain untuk Memesan
                                    </a>
                                @else
                                    <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
                                        <i class="bi bi-check2-circle me-1"></i>Buat Reservasi &amp; Bayar
                                    </button>
                                    <p class="small text-muted text-center mt-2 mb-0">
                                        Setelah dibuat, selesaikan pembayaran simulasi dalam 5 menit.
                                    </p>
                                @endguest
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const startSelect = document.getElementById('start_time');
    const durationSelect = document.getElementById('duration_hours');
    const previewEndTime = document.getElementById('previewEndTime');
    const previewTotalPrice = document.getElementById('previewTotalPrice');
    const slotButtons = document.querySelectorAll('.slot-available');
    const pricePerHour = {{ (int) $field->price_per_hour }};
    const oldDuration = {{ (int) old('duration_hours', 1) }};

    if (!startSelect || !durationSelect) return;

    function formatRupiah(amount) {
        return 'Rp ' + amount.toLocaleString('id-ID');
    }

    function updateSummary() {
        const startTime = startSelect.value;
        const duration = parseInt(durationSelect.value || '0', 10);

        if (!startTime || !duration) {
            previewEndTime.textContent = '-';
            previewTotalPrice.textContent = 'Rp 0';
            return;
        }

        const startHour = parseInt(startTime.substring(0, 2), 10);
        const endHour = startHour + duration;
        previewEndTime.textContent = String(endHour).padStart(2, '0') + ':00';
        previewTotalPrice.textContent = formatRupiah(duration * pricePerHour);
    }

    function populateDurationOptions(preferredDuration) {
        const selectedOption = startSelect.options[startSelect.selectedIndex];
        const maxDuration = selectedOption && selectedOption.dataset.maxDuration
            ? parseInt(selectedOption.dataset.maxDuration, 10)
            : 1;

        durationSelect.innerHTML = '';
        for (let i = 1; i <= maxDuration; i++) {
            const opt = document.createElement('option');
            opt.value = i;
            opt.textContent = i + ' Jam';
            if (i === preferredDuration) {
                opt.selected = true;
            }
            durationSelect.appendChild(opt);
        }

        updateSummary();
    }

    function highlightSlotButton(startTime) {
        slotButtons.forEach((btn) => {
            if (btn.dataset.startTime === startTime) {
                btn.classList.add('slot-selected');
            } else {
                btn.classList.remove('slot-selected');
            }
        });
    }

    slotButtons.forEach((btn) => {
        btn.addEventListener('click', function () {
            startSelect.value = btn.dataset.startTime;
            highlightSlotButton(btn.dataset.startTime);
            populateDurationOptions(1);
        });
    });

    startSelect.addEventListener('change', function () {
        highlightSlotButton(startSelect.value);
        populateDurationOptions(1);
    });

    durationSelect.addEventListener('change', updateSummary);

    // Initialize if old value or first option exists
    if (!startSelect.value && startSelect.options.length > 1) {
        startSelect.selectedIndex = 1;
    }
    highlightSlotButton(startSelect.value);
    populateDurationOptions(oldDuration);
});
</script>
@endpush
