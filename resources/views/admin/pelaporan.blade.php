@extends('layouts/app')

@section('content')
<h1 class="h3 mb-4">
    <i class="fas fa-file-alt mr-2"></i>
    {{$title}}
</h1>

    <div class="card shadow mb-4">                   
        <div class="card-body">                 
            <div class="table-responsive"> 
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead class="text-center bg-primary text-white">
                    <tr>
                        <th>No.</th>
                        <th>ID-Anggota</th>
                        <th>Status</th>
                        <th>Laporan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($laporanMasuk as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->anggota_id }}</td>
                            <td>{{ $item->status }}</td>
                            <td>{{ $item->judul_laporan }}</td>
                            <td class="text-center">
                                <a href="{{ route('pelaporanDetail', $item->id) }}" class="btn btn-warning btn-sm mb-1">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endsection