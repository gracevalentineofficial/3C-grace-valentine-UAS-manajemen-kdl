@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Edit Laporan</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('laporanUpdate', $laporan->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="judul_laporan" class="form-label">Judul Laporan</label>
                    <input
                        type="text"
                        name="judul_laporan"
                        id="judul_laporan"
                        class="form-control @error('judul_laporan') is-invalid @enderror"
                        value="{{ old('judul_laporan', $laporan->judul_laporan) }}"
                        required
                    >
                    @error('judul_laporan')
                        <div class="text-danger">
                            {{('judul_laporan')}}
                        </div>
                    @enderror
                </div>

                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection