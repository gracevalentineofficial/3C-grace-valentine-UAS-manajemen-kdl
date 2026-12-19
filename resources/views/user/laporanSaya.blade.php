@extends('layouts/app') 

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">{{ $title }}</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Judul Laporan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($laporan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->judul_laporan }}</td>
                            <td>
                                @if($item->status == 'sudah')
                                    <span class="badge bg-success">Sudah Diisi</span>
                                @else
                                    <span class="badge bg-info">Belum Diisi</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status == 'belum')
                                    <a href="{{ route('laporanIsi', $item->id) }}" class="btn btn-primary btn-sm">
                                        Isi Laporan
                                    </a>
                                @else
                                    <span class="badge bg-info">Terkirim</span>
                                @endif                                
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection