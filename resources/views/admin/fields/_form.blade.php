<div class="row g-3">
    <div class="col-md-6">
        <label for="sport_type" class="form-label fw-semibold">Jenis Olahraga</label>
        <select name="sport_type" id="sport_type" class="form-select @error('sport_type') is-invalid @enderror" required>
            <option value="">-- Pilih Jenis Olahraga --</option>
            @foreach (\App\Models\Field::SPORT_TYPES as $value => $label)
                <option value="{{ $value }}" {{ old('sport_type', $field->sport_type ?? '') === $value ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('sport_type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="status" class="form-label fw-semibold">Status Lapangan</label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach (\App\Models\Field::STATUS_LABELS as $value => $label)
                <option value="{{ $value }}" {{ old('status', $field->status ?? \App\Models\Field::STATUS_ACTIVE) === $value ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="name" class="form-label fw-semibold">Nama Lapangan</label>
        <input
            type="text"
            name="name"
            id="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $field->name ?? '') }}"
            placeholder="Contoh: Lapangan Futsal C"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="price_per_hour" class="form-label fw-semibold">Harga per Jam (Rp)</label>
        <input
            type="number"
            name="price_per_hour"
            id="price_per_hour"
            class="form-control @error('price_per_hour') is-invalid @enderror"
            value="{{ old('price_per_hour', isset($field) ? (int) $field->price_per_hour : '') }}"
            min="1000"
            step="1000"
            placeholder="150000"
            required
        >
        @error('price_per_hour')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Deskripsi Lapangan</label>
        <textarea
            name="description"
            id="description"
            rows="4"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="Jelaskan fasilitas, jenis lantai/rumput, pencahayaan, dll."
        >{{ old('description', $field->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
