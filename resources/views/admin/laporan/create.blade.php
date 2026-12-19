@extends('layouts/app')

@section('content')

<h1 class="h3 mb-4">
    <i class="fas fa-plus mr-2"></i>
    {{ $title }}
</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('laporanStore') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Judul Laporan</label>
                <input type="text" name="judul_laporan" class="form-control" value="{{ old('judul_laporan') }}" placeholder="Contoh: Laporan Dinas Januari 2026">
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="fas fa-save mr-2"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection