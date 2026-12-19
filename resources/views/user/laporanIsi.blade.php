@extends('layouts/app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Isi: {{ $laporan->judul_laporan }}</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('laporanKirim', $laporan->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Isi Laporan</label>
                    <textarea name="isi_laporan" class="form-control" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-success">Kirim ke Admin</button>
                <a href="{{ route('laporanSaya') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection