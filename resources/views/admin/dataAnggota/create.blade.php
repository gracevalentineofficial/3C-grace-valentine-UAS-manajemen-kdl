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
            <form method="POST" action="{{ route('anggotaStore') }}" enctype="multipart/form-data">
                @csrf

                <div class="row mb-4">
                    <div class="col-6">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
                        @error('nama')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="PB">Perintis Biasa</option>
                            <option value="PX">Perintis Extra</option>
                            <option value="Umum">Penyiar</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Peran</label>
                        <select name="peran" class="form-control">
                            <option value="1">Admin</option>
                            <option value="0">Anggota</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-6">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control">
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-6">
                        <label class="form-label">Foto Profil</label>
                        <input type="file" name="profil" class="form-control">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-sm btn-success">
                        <i class="fas fa-save mr-2"></i>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
@endsection