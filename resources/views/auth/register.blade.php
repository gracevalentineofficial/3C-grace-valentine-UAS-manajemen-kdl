<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>KDL PWK | Register</title>

    <!-- Custom fonts for this template-->
    <link href="{{asset('sbadmin2/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{asset('sbadmin2/css/sb-admin-2.min.css')}}" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-6 col-lg-6 col-md-8">

                <div class="card bg-gradient-light o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-12">
                                <div class="p-5">
                                    <div class="text-center">
                                        <i class="fas fa-users"></i>
                                        <h1 class="h4 text-gray-900 mb-4 font-weight-bold">KDL PWK</h1>
                                    </div>

                                        <form action="{{ route('registerProses') }}" method="POST">
                                            @csrf

                                            <div class="form-group">
                                                <label>Nama Lengkap</label>
                                                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                                                @error('nama')
                                                    <small class="text-danger">{{('error')}}</small>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label>Email</label>
                                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                                @error('email')
                                                    <small class="text-danger">{{('error')}}</small>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label>Status</label>
                                                <input type="text" name="status" class="form-control" value="{{ old('status') }}" required>
                                                @error('status')
                                                    <small class="text-danger">{{('error')}}</small>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label>Password</label>
                                                <input type="password" name="password" class="form-control" required>
                                                @error('password')
                                                    <small class="text-danger">{{('error')}}</small>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label>Konfirmasi Password</label>
                                                <input type="password" name="password_confirmation" class="form-control" required>
                                                @error('password_confirmation')
                                                    <small class="text-danger">{{('error')}}</small>
                                                @enderror
                                            </div>

                                            <button type="submit" class="btn btn-primary btn-block">Daftar</button>
                                        </form>

                                        <div class="text-center mt-3">
                                            <a class="small" href="{{ route('login') }}">Sudah punya akun? Login di sini!</a>
                                        </div>
</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{asset('sbadmin2/vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js')}}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{asset('sbadmin2/js/sb-admin-2.min.js')}}"></script>

    <!-- sweetalert2 -->
     <script src="{{asset('sweetalert2/dist/sweetalert2.all.min.js')}}"></script>

    @session('success')
    <script>
        Swal.fire({
        title: "Sukses",
        text: "{{session('success')}}",
        icon: "success"
        });
    </script>
    @endsession

    @session('error')
    <script>
        Swal.fire({
        title: "Gagal",
        text: "{{session('error')}}",
        icon: "error"
        });
    </script>
    @endsession
</body>

</html>