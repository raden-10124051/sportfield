@extends('layouts.admin')

@section('title', 'Edit Jadwal Operasional — SportField')
@section('page-title', 'Edit Jadwal Operasional')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="mb-3">
            <span class="text-muted small">Lapangan:</span>
            <h2 class="h5 fw-bold mb-0">{{ $schedule->field->name }} <span class="badge bg-info-subtle text-info-emphasis ms-1">{{ $schedule->field->sportLabel() }}</span></h2>
        </div>

        <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="open_time" class="form-label fw-semibold">Jam Buka</label>
                    <select name="open_time" id="open_time" class="form-select @error('open_time') is-invalid @enderror" required>
                        @foreach ($openHours as $hour)
                            <option value="{{ $hour }}" {{ old('open_time', $schedule->open_time) === $hour ? 'selected' : '' }}>
                                {{ $hour }}
                            </option>
                        @endforeach
                    </select>
                    @error('open_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="close_time" class="form-label fw-semibold">Jam Tutup</label>
                    <select name="close_time" id="close_time" class="form-select @error('close_time') is-invalid @enderror" required>
                        @foreach ($closeHours as $hour)
                            <option value="{{ $hour }}" {{ old('close_time', $schedule->close_time) === $hour ? 'selected' : '' }}>
                                {{ $hour }}
                            </option>
                        @endforeach
                    </select>
                    @error('close_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="is_active" class="form-label fw-semibold">Status Operasional</label>
                    <select name="is_active" id="is_active" class="form-select" required>
                        <option value="1" {{ (string) old('is_active', $schedule->is_active ? '1' : '0') === '1' ? 'selected' : '' }}>Buka (Aktif)</option>
                        <option value="0" {{ (string) old('is_active', $schedule->is_active ? '1' : '0') === '0' ? 'selected' : '' }}>Ditutup Sementara</option>
                    </select>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
