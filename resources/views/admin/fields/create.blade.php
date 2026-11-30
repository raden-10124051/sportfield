@extends('layouts.admin')

@section('title', 'Tambah Lapangan — SportField')
@section('page-title', 'Tambah Lapangan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.fields.store') }}">
            @csrf
            @include('admin.fields._form')

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>Simpan Lapangan
                </button>
                <a href="{{ route('admin.fields.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
