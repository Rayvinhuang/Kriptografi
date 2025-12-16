<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - PMB Universitas Unggul</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #f8f9fa; 
        }
        .card-register { 
            border: none; 
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); 
            overflow: hidden; 
        }
        .form-control { 
            padding: 0.8rem 1rem; 
            border-radius: 10px; 
        }
        .btn-primary { 
            padding: 0.8rem; 
            border-radius: 10px; 
            font-weight: 600; 
        }
        /* Sidebar Gambar (Sisi Kiri) */
        .bg-register-image { 
            background-image: url('{{ asset("images/kampus.jpg") }}'); 
            background-size: cover; 
            background-position: center; 
        }
        .overlay {
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.9), rgba(13, 253, 233, 0.4));
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
        }
    </style>
</head>
<body>

<div class="container d-flex align-items-center min-vh-100 py-5">
    <div class="card card-register w-100 mx-auto" style="max-width: 1000px;">
        <div class="row g-0">
            
            <div class="col-lg-5 d-none d-lg-block position-relative bg-register-image">
                <div class="overlay"></div>
                <div class="position-relative h-100 p-5 d-flex flex-column justify-content-center text-white">
                    <h2 class="fw-bold mb-4">Mulai Perjalananmu Disini!</h2>
                    <p class="lead mb-4">Bergabunglah dengan Universitas Unggul. Sistem pendaftaran yang mudah, cepat, dan transparan.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill me-2"></i> Akses formulir 24 Jam</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill me-2"></i> Pantau status Real-time</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill me-2"></i> Pembayaran Online Mudah</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="p-5">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-dark">Buat Akun Baru</h3>
                        <p class="text-muted">Isi data diri Anda untuk membuat akun pendaftaran.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register.process') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control bg-light" placeholder="Sesuai Ijazah" value="{{ old('name') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Alamat Email</label>
                            <input type="email" name="email" class="form-control bg-light" placeholder="nama@email.com" value="{{ old('email') }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-muted">Password</label>
                                <input type="password" name="password" class="form-control bg-light" placeholder="Minimal 8 karakter" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-muted">Ulangi Password</label>
                                <input type="password" name="password_confirmation" class="form-control bg-light" placeholder="Ketik ulang password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 mt-2 shadow-sm">Daftar Sekarang</button>
                    </form>

                    <div class="text-center mt-4 border-top pt-3">
                        <p class="small text-muted mb-1">Sudah pernah mendaftar sebelumnya?</p>
                        <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none">Masuk ke Akun Saya</a>
                        <br>
                        <a href="{{ route('home') }}" class="small text-muted text-decoration-none mt-2 d-inline-block">&larr; Kembali ke Beranda</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

</body>
</html>