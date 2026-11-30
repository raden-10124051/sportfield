@extends('layouts.app')

@section('title', 'SportField — Reservasi Lapangan Olahraga')

@section('content')
<div class="container">
    <!-- Hero -->
    <div class="hero-sportfield text-white rounded-4 p-4 p-md-5 mb-5 shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-semibold">
                    <i class="bi bi-lightning-charge-fill me-1"></i>Booking Cepat &amp; Real-Time
                </span>
                <h1 class="display-5 fw-bold mb-3">Reservasi Lapangan Olahraga Tanpa Ribet</h1>
                <p class="lead text-white-50 mb-4">
                    Cek ketersediaan jadwal lapangan Futsal, Basket, dan Badminton secara langsung, pilih jam bermain sesuai kebutuhan, dan konfirmasi reservasi dalam hitungan menit.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('fields.index') }}" class="btn btn-light text-success fw-semibold px-4 py-2">
                        <i class="bi bi-search me-1"></i>Cari Lapangan
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light px-4 py-2">
                            Daftar Pemain
                        </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-center">
                <div class="bg-white bg-opacity-10 rounded-4 p-4 border border-white border-opacity-25">
                    <i class="bi bi-calendar2-check display-3 text-warning"></i>
                    <div class="fw-bold fs-5 mt-3">3 Jenis Olahraga</div>
                    <div class="small text-white-50">Futsal &bull; Basket &bull; Badminton</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kategori Olahraga -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 fw-bold mb-0">Pilih Jenis Olahraga</h2>
            <a href="{{ route('fields.index') }}" class="text-success text-decoration-none fw-semibold small">
                Lihat semua lapangan <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @php
            $sportMeta = [
                \App\Models\Field::SPORT_FUTSAL => [
                    'title' => 'Futsal',
                    'icon' => 'bi-dribbble',
                    'desc' => 'Lapangan rumput sintetis & vinyl indoor siap untuk pertandingan tim.',
                ],
                \App\Models\Field::SPORT_BASKETBALL => [
                    'title' => 'Basket',
                    'icon' => 'bi-award',
                    'desc' => 'Lapangan basket indoor parket & semi-outdoor dengan ring standar.',
                ],
                \App\Models\Field::SPORT_BADMINTON => [
                    'title' => 'Badminton',
                    'icon' => 'bi-wind',
                    'desc' => 'Court bulutangkis indoor karpet vinyl dengan pencahayaan nyaman.',
                ],
            ];
        @endphp

        <div class="row g-3">
            @foreach ($sportMeta as $key => $meta)
                <div class="col-md-4">
                    <a href="{{ route('fields.index', ['sport_type' => $key]) }}" class="text-decoration-none text-dark">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge bg-success-subtle text-success p-3 rounded-3 fs-4">
                                        <i class="bi {{ $meta['icon'] }}"></i>
                                    </span>
                                    <span class="badge bg-light text-dark border">
                                        {{ $sportCounts[$key] ?? 0 }} Lapangan Aktif
                                    </span>
                                </div>
                                <h3 class="h5 fw-bold mb-2">{{ $meta['title'] }}</h3>
                                <p class="text-muted small mb-0">{{ $meta['desc'] }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Daftar Lapangan Pilihan -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 fw-bold mb-0">Lapangan Tersedia</h2>
            <a href="{{ route('fields.index') }}" class="btn btn-outline-success btn-sm">Semua Lapangan</a>
        </div>

        <div class="row g-4">
            @forelse ($featuredFields as $field)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-success-subtle text-success">{{ $field->sportLabel() }}</span>
                                <span class="small text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    @if ($field->operationalSchedule && $field->operationalSchedule->is_active)
                                        {{ $field->operationalSchedule->open_time }}–{{ $field->operationalSchedule->close_time }}
                                    @else
                                        Jadwal belum aktif
                                    @endif
                                </span>
                            </div>
                            <h3 class="h5 fw-bold mb-2">{{ $field->name }}</h3>
                            <p class="text-muted small flex-grow-1">
                                {{ \Illuminate\Support\Str::limit($field->description ?? 'Lapangan olahraga berkualitas siap digunakan.', 100) }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-2">
                                <div>
                                    <div class="small text-muted">Harga Sewa</div>
                                    <div class="fw-bold text-success">{{ $field->formattedPrice() }} <span class="fw-normal text-muted small">/ jam</span></div>
                                </div>
                                <a href="{{ route('fields.show', $field) }}" class="btn btn-success btn-sm px-3">
                                    Lihat Jadwal
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">Belum ada lapangan aktif yang tersedia saat ini.</div>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Alur Singkat -->
    <section class="bg-white rounded-4 p-4 shadow-sm">
        <h2 class="h5 fw-bold mb-3 text-center">Cara Reservasi di SportField</h2>
        <div class="row g-3 text-center">
            <div class="col-md-4">
                <div class="p-3">
                    <div class="badge bg-success rounded-circle p-3 mb-2 fs-5">1</div>
                    <h3 class="h6 fw-bold">Pilih Lapangan &amp; Jadwal</h3>
                    <p class="text-muted small mb-0">Pilih olahraga, lapangan, tanggal, jam mulai, dan durasi bermain kelipatan 1 jam.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <div class="badge bg-success rounded-circle p-3 mb-2 fs-5">2</div>
                    <h3 class="h6 fw-bold">Pembayaran Simulasi (5 Menit)</h3>
                    <p class="text-muted small mb-0">Pilih metode QRIS Simulasi atau Virtual Account Simulasi sebelum batas waktu 5 menit habis.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <div class="badge bg-success rounded-circle p-3 mb-2 fs-5">3</div>
                    <h3 class="h6 fw-bold">Reservasi Terkonfirmasi</h3>
                    <p class="text-muted small mb-0">Slot langsung terkunci untuk Anda dan dapat dipantau di halaman Riwayat Reservasi.</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
