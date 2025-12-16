<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMB Universitas Unggul</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
                <i class="bi bi-mortarboard-fill"></i> UNIV UNGGUL
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#alur">Alur Pendaftaran</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pengumuman">Pengumuman</a></li>
                    
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('login') }}" class="btn btn-outline-primary px-4 me-2">Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="btn btn-primary px-4">Daftar Akun</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="beranda" class="hero-section d-flex align-items-center text-white">
        <div class="overlay"></div>
        
        <video autoplay muted loop id="bg-video">
            <source src="https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoyrides.mp4" type="video/mp4">
        </video>

        <div class="container position-relative z-index-1 text-center">
            <h1 class="display-3 fw-bold mb-3">Raih Masa Depan Gemilang</h1>
            <p class="lead mb-4">Sistem Pendaftaran Mahasiswa Baru Online Terintegrasi Universitas Unggul.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}" class="btn btn-lg btn-primary rounded-pill px-5 shadow">Daftar Sekarang</a>
                <a href="#alur" class="btn btn-lg btn-outline-light rounded-pill px-5">Panduan</a>
            </div>
        </div>
    </section>

    <section id="alur" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Alur Pendaftaran</h2>
                <p class="text-muted">Langkah mudah menjadi bagian dari kami</p>
            </div>
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="card h-100 border-0 shadow-sm p-4 step-card">
                        <div class="icon-box mb-3 text-primary"><i class="bi bi-person-plus-fill fs-1"></i></div>
                        <h5>1. Buat Akun</h5>
                        <p class="small text-muted">Lakukan pendaftaran akun calon mahasiswa.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 border-0 shadow-sm p-4 step-card">
                        <div class="icon-box mb-3 text-primary"><i class="bi bi-file-earmark-text-fill fs-1"></i></div>
                        <h5>2. Daftar Maba</h5>
                        <p class="small text-muted">Login dan isi formulir pendaftaran lengkap.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 border-0 shadow-sm p-4 step-card">
                        <div class="icon-box mb-3 text-primary"><i class="bi bi-credit-card-fill fs-1"></i></div>
                        <h5>3. Pembayaran</h5>
                        <p class="small text-muted">Lakukan pembayaran dan konfirmasi bukti bayar.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 border-0 shadow-sm p-4 step-card">
                        <div class="icon-box mb-3 text-primary"><i class="bi bi-megaphone-fill fs-1"></i></div>
                        <h5>4. Pengumuman</h5>
                        <p class="small text-muted">Lihat hasil seleksi di dashboard akun Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="pengumuman" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5 d-none d-md-block">
                    <img src="{{ asset('images/kampus.jpg') }}" alt="Kampus" class="img-fluid rounded-4 shadow w-100" style="object-fit: cover; height: 400px;">
                </div>
                
                <div class="col-md-7 ps-md-5">
                    <h2 class="fw-bold mb-4 text-dark">Informasi Terkini</h2>
                    
                    @if($pengumumans->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($pengumumans as $info)
                            <div class="list-group-item list-group-item-action py-3 border-0 border-bottom">
                                <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                    <h6 class="mb-0 fw-bold text-primary">{{ $info->judul }}</h6>
                                    
                                    <span class="badge {{ $info->kategori == 'Penting' ? 'bg-danger' : 'bg-primary-subtle text-primary' }} rounded-pill px-3">
                                        {{ $info->kategori }}
                                    </span>
                                </div>
                                
                                <p class="mb-2 small text-muted">
                                    {{ Str::limit($info->isi, 80) }}
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted fst-italic" style="font-size: 0.75rem;">
                                        <i class="bi bi-clock"></i> {{ $info->created_at->diffForHumans() }}
                                    </small>
                                    
                                    @if($info->lampiran)
                                        <small class="text-secondary fw-bold" style="font-size: 0.75rem;">
                                            <i class="bi bi-paperclip"></i> Ada Lampiran
                                        </small>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-light border text-center py-4">
                            <i class="bi bi-info-circle text-muted fs-4 mb-2 d-block"></i>
                            Belum ada informasi terbaru dari Admin.
                        </div>
                    @endif
                    
                    <div class="mt-4">
                        <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-4">
                            Login untuk Info Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Universitas Unggul. Laravel Framework.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>