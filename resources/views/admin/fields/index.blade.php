@extends('layouts.admin')

@section('title', 'Kelola Lapangan — SportField')
@section('page-title', 'Kelola Lapangan')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
    <form method="GET" action="{{ route('admin.fields.index') }}" class="d-flex gap-2">
        <select name="sport_type" class="form-select form-select-sm" style="width: 180px;">
            <option value="">Semua Olahraga</option>
            @foreach (\App\Models\Field::SPORT_TYPES as $value => $label)
                <option value="{{ $value }}" {{ $sportType === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline-secondary btn-sm">Filter</button>
        @if ($sportType)
            <a href="{{ route('admin.fields.index') }}" class="btn btn-link btn-sm text-decoration-none">Reset</a>
        @endif
    </form>

    <a href="{{ route('admin.fields.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Lapangan
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Lapangan</th>
                    <th>Jenis</th>
                    <th>Harga / Jam</th>
                    <th>Jam Operasional</th>
                    <th>Status</th>
                    <th>Reservasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($fields as $field)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $field->name }}</div>
                            @if ($field->description)
                                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($field->description, 60) }}</div>
                            @endif
                        </td>
                        <td><span class="badge bg-info-subtle text-info-emphasis">{{ $field->sportLabel() }}</span></td>
                        <td class="fw-semibold">{{ $field->formattedPrice() }}</td>
                        <td>
                            @if ($field->operationalSchedule)
                                <span class="small">
                                    {{ $field->operationalSchedule->open_time }}–{{ $field->operationalSchedule->close_time }}
                                    @if (! $field->operationalSchedule->is_active)
                                        <span class="badge bg-secondary ms-1">Tutup</span>
                                    @endif
                                </span>
                            @else
                                <a href="{{ route('admin.schedules.create') }}" class="badge bg-warning text-dark text-decoration-none">
                                    Belum Diatur
                                </a>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $field->isActive() ? 'bg-success' : 'bg-secondary' }}">
                                {{ $field->statusLabel() }}
                            </span>
                        </td>
                        <td>{{ $field->reservations_count }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.fields.edit', $field) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-outline-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteFieldModal{{ $field->id }}"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                            <div class="modal fade text-start" id="deleteFieldModal{{ $field->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Konfirmasi Hapus Lapangan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            Apakah Anda yakin ingin menghapus <strong>{{ $field->name }}</strong>?
                                            @if ($field->reservations_count > 0)
                                                <div class="alert alert-warning small mt-2 mb-0">
                                                    Lapangan ini memiliki {{ $field->reservations_count }} data reservasi sehingga penghapusan akan ditolak.
                                                </div>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <form method="POST" action="{{ route('admin.fields.destroy', $field) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Ya, Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data lapangan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $fields->links('pagination::bootstrap-5') }}
</div>
@endsection
