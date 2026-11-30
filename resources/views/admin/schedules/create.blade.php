@extends('layouts.admin')

@section('title', 'Tambah Jadwal Operasional — SportField')
@section('page-title', 'Tambah Jadwal Operasional')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        @if ($fields->isEmpty())
            <div class="alert alert-info mb-3">
                Semua lapangan yang ada saat ini sudah memiliki jadwal operasional. Anda dapat mengedit jadwal yang sudah ada.
            </div>
            <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Kembali</a>
        @else
            <form method="POST" action="{{ route('admin.schedules.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="field_id" class="form-label fw-semibold">Lapangan</label>
                        <select name="field_id" id="field_id" class="form-select @error('field_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Lapangan --</option>
                            @foreach ($fields as $field)
                                <option value="{{ $field->id }}" {{ (string) old('field_id') === (string) $field->id ? 'selected' : '' }}>
                                    {{ $field->name }} ({{ $field->sportLabel() }})
                                </option>
                            @endforeach
                        </select>
                        @error('field_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="is_active" class="form-label fw-semibold">Status Operasional</label>
                        <select name="is_active" id="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                            <option value="1" {{ old('is_active', '1') === '1' ? 'selected' : '' }}>Buka (Aktif)</option>
                            <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Ditutup Sementara</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="open_time" class="form-label fw-semibold">Jam Buka</label>
                        <select name="open_time" id="open_time" class="form-select @error('open_time') is-invalid @enderror" required>
                            @foreach ($openHours as $hour)
                                <option value="{{ $hour }}" {{ old('open_time', '07:00') === $hour ? 'selected' : '' }}>
                                    {{ $hour }}
                                </option>
                            @endforeach
                        </select>
                        @error('open_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="close_time" class="form-label fw-semibold">Jam Tutup</label>
                        <select name="close_time" id="close_time" class="form-select @error('close_time') is-invalid @enderror" required>
                            @foreach ($closeHours as $hour)
                                <option value="{{ $hour }}" {{ old('close_time', '24:00') === $hour ? 'selected' : '' }}>
                                    {{ $hour }}
                                </option>
                            @endforeach
                        </select>
                        @error('close_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i>Simpan Jadwal
                    </button>
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
