@extends('layouts/app')

@section ('content')

    <h1 class="h3 mb-4">
        <i class="fas fa-user mr-2"></i>
        {{$title}}
    </h1>
    
    <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap justify-content-center justify-content-lg-between justify-content-xl-between">
        <div class="mb-1 mr-2">
            <a href="{{route('dashboard')}}" class="btn btn-primary rounded">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
            <div class="row mb-4">
                <div class="col-6">
                    <span class="h5">Nama</span>
                    <h3 class="text-dark font-weight-bold">{{$profil->nama}}</h3>
                </div>
                <div class="col-6">
                    <span class="h5">Email</span>
                    <h3 class="text-dark font-weight-bold">{{$profil->email}}</h3>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-6">
                    <span class="h5">Status</span>
                    <h3 class="text-dark font-weight-bold">{{$profil->status}}</h3>
                </div>
                <div class="col-6">
                    <span class="h5">Peran</span>
                    <div>
                    @if ($profil->peran == true)
                        <h3 class="text-dark font-weight-bold">Admin</h3>
                    @else
                        <h3 class="text-dark font-weight-bold">Anggota</h3>
                    @endif
                    </div>
                </div>
            </div>
    </div>
</div>
@endsection