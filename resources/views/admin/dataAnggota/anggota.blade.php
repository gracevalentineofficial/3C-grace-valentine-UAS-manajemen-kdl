@extends('layouts/app')

@section('content')

    <h1 class="h3 mb-4">
        <i class="fas fa-users mr-2"></i>
        {{$title}}
    </h1>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-wrap justify-content-center justify-content-lg-between justify-content-xl-between">
            <div class="mb-1 mr-2">
                <a href="{{route('anggotaCreate')}}" class="btn btn-success rounded">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah
                </a>
            </div>  
        </div>                      
        <div class="card-body">                 
            <div class="table-responsive">                             
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">        
                    <thead class="text-center bg-primary text-white">        
                        <tr>
                            <th>No.</th>        
                            <th>Profil</th>        
                            <th>Nama</th>                        
                            <th>Email</th>                        
                            <th>Status</th>                        
                            <th>Peran</th>                        
                            <th>Aksi</th>                                        
                        </tr>                    
                    </thead>
                    <tbody>
                    @foreach ($anggota as $item)
                        <tr>
                            <td class="text-center">{{$loop->iteration}}</td>
                            <td class="text-center">
                                @if ($item->profil)
                                    <img src="{{ asset('storage/' . $item->profil) }}" width="50" class="rounded-circle">
                                @else
                                    <small><span class="text-danger">Belum ada</span></small>
                                @endif
                            </td>
                            <td>{{$item->nama}}</td>
                            <td>{{$item->email}}</td>
                            <td>{{$item->status}}</td>
                            <td class="text-center">
                                @if ($item->peran == true)
                                    <span class="badge badge-dark p-1">Admin</span>
                                @else
                                    <span class="badge badge-info p-1">Anggota</span>
                                @endif                        
                            </td>
                            <td class="text-center">
                                <a href="{{ route('anggotaEdit', $item->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('anggotaDestroy', $item->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach                            
                    </tbody>
                </table>
            </div>
        </div>
@endsection