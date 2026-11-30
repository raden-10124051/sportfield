@extends('layouts.app')

@section('title', 'Daftar Lapangan — SportField')

@section('content')
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Daftar Lapangan Olahraga</h1>
            <p class="text-muted small mb-0">Pilih lapangan untuk melihat jadwal ketersediaan dan melakukan reservasi.</p>
        </div>

        <form method="GET" action="{{ route('fields.index') }}" class="d-flex gap-2">
            @if ($sportType)
                <input type="hidden" name="sport_type" value="{{ $sportType }}">
            @endif
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama lapangan...">
            <button type="submit" class="btn btn-success btn-sm">Cari</button>
        </form>
    </div>

    <!-- Filter Jenis Olahraga -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('fields.index', $search ? ['search' => $search] : []) }}"
           class="btn btn-sm {{ ! $sportType ? 'btn-success' : 'btn-outline-success' }}">
            Semua Olahraga
        </a>
        @foreach (\App\Models\Field::SPORT_TYPES as $value => $label)
            <a href="{{ route('fields.index', array_filter(['sport_type' => $value, 'search' => $search])) }}"
               class="btn btn-sm {{ $sportType === $value ? 'btn-success' : 'btn-outline-success' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse ($fields as $field)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-success-subtle text-success">{{ $field->sportLabel() }}</span>
                            @if ($field->operationalSchedule && $field->operationalSchedule->is_active)
                                <span class="small text-muted">
                                    <i class="bi bi-clock me-1"></i>{{ $field->operationalSchedule->open_time }}–{{ $field->operationalSchedule->close_time }}
                                </span>
                            @else
                                <span class="badge bg-secondary">Jadwal Belum Tersedia</span>
                            @endif
                        </div>

                        <h2 class="h5 fw-bold mb-2">{{ $field->name }}</h2>
                        <p class="text-muted small flex-grow-1">
                            {{ $field->description ?: 'Lapangan olahraga dengan fasilitas standar siap pakai.' }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-2">
                            <div>
                                <div class="small text-muted">Tarif Sewa</div>
                                <div class="fw-bold text-success fs-6">
                                    {{ $field->formattedPrice() }} <span class="fw-normal text-muted small">/ jam</span>
                                </div>
                            </div>
                            <a href="{{ route('fields.show', $field) }}" class="btn btn-success btn-sm px-3">
                                Cek Jadwal &amp; Pesan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5 text-muted">
                        <i class="bi bi-search fs-1 d-block mb-2"></i>
                        Tidak ada lapangan yang sesuai dengan filter saat ini.
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
