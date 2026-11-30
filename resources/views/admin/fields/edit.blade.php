@extends('layouts.admin')

@section('title', 'Edit Lapangan — SportField')
@section('page-title', 'Edit Lapangan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.fields.update', $field) }}">
            @csrf
            @method('PUT')
            @include('admin.fields._form', ['field' => $field])

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
                <a href="{{ route('admin.fields.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
