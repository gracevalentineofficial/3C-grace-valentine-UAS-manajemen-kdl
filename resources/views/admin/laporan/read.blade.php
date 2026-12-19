@extends('layouts/app')

@section('content')

    <h1 class="h3 mb-4">
        <i class="fas fa-eye mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="{{ route('pelaporan') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <tbody>
                        <tr>
                            <th>ID Anggota</th>
                            <td>{{ $laporanMasuk->anggota_id }}</td>
                        </tr>
                        <tr>
                            <th>Judul Laporan</th>
                            <td>{{ $laporanMasuk->judul_laporan }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge badge-success">{{ $laporanMasuk->status }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td>Tanggal Dikirim</td>
                            <td>{{ $laporanMasuk->updated_at}}</td>
                        </tr>
                        <tr>
                            <td>Isi Laporan</th>
                            <td>{{$laporanMasuk->isiLaporan}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection