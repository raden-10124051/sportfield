@extends('layouts.admin')

@section('title', 'Jadwal Operasional — SportField')
@section('page-title', 'Jadwal Operasional Lapangan')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
    <p class="text-muted small mb-0">
        Atur jam buka dan jam tutup setiap lapangan. Jadwal ini digunakan langsung oleh sistem reservasi pemain.
    </p>
    <a href="{{ route('admin.schedules.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Jadwal Operasional
    </a>
</div>

@if ($fieldsWithoutScheduleCount > 0)
    <div class="alert alert-info small d-flex justify-content-between align-items-center">
        <span><i class="bi bi-info-circle-fill me-2"></i>Ada <strong>{{ $fieldsWithoutScheduleCount }}</strong> lapangan yang belum memiliki jadwal operasional.</span>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-sm btn-primary">Atur Sekarang</a>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Lapangan</th>
                    <th>Jenis Olahraga</th>
                    <th>Jam Buka</th>
                    <th>Jam Tutup</th>
                    <th>Status Operasional</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($schedules as $schedule)
                    <tr>
                        <td class="fw-semibold">{{ $schedule->field->name }}</td>
                        <td><span class="badge bg-info-subtle text-info-emphasis">{{ $schedule->field->sportLabel() }}</span></td>
                        <td>{{ $schedule->open_time }}</td>
                        <td>{{ $schedule->close_time }}</td>
                        <td>
                            <span class="badge {{ $schedule->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $schedule->is_active ? 'Buka' : 'Ditutup' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-outline-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteScheduleModal{{ $schedule->id }}"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                            <div class="modal fade text-start" id="deleteScheduleModal{{ $schedule->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Konfirmasi Hapus Jadwal</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            Hapus jadwal operasional untuk <strong>{{ $schedule->field->name }}</strong>? Selama belum diatur kembali, lapangan ini tidak dapat dipesan.
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}">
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
                        <td colspan="6" class="text-center text-muted py-4">Belum ada jadwal operasional yang diatur.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $schedules->links('pagination::bootstrap-5') }}
</div>
@endsection
