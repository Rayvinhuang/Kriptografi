<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PMB Universitas Unggul</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .card-login { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); overflow: hidden; }
        .form-control { padding: 0.8rem 1rem; border-radius: 10px; }
        .btn-primary { padding: 0.8rem; border-radius: 10px; font-weight: 600; }
        /* Gambar disebelah kanan untuk variasi */
        .bg-login-image { 
            background-image: url('{{ asset("images/kampus.jpg") }}'); 
            background-size: cover; 
            background-position: center; 
        }
    </style>
</head>
<body>

<div class="container d-flex align-items-center min-vh-100 py-5">
    <div class="card card-login w-100 mx-auto" style="max-width: 900px;">
        <div class="row g-0">
            
            <div class="col-lg-6 p-5">
                <div class="mb-4">
                    <h3 class="fw-bold text-dark">Selamat Datang Kembali!</h3>
                    <p class="text-muted">Silakan login untuk mengakses akun Anda.</p>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Alamat Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="********" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">Masuk</button>
                </form>

                <div class="text-center mt-4">
                    <p class="small">Belum punya akun? <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Daftar disini</a></p>
                    <a href="{{ route('home') }}" class="small text-muted text-decoration-none">&larr; Kembali ke Beranda</a>
                </div>
            </div>

            <div class="col-lg-6 d-none d-lg-block bg-login-image position-relative">
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.3);"></div>
                <div class="position-relative h-100 d-flex flex-column justify-content-end p-5 text-white">
                    <h4 class="fw-bold">Portal PMB Online</h4>
                    <p class="mb-0">Universitas Unggul</p>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>