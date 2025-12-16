@extends('layouts.student')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        
        <div class="mb-4 text-center">
            <h3 class="fw-bold">Pembayaran Pendaftaran</h3>
            <p class="text-muted">Selesaikan satu langkah lagi untuk menjadi mahasiswa.</p>
        </div>

        <div class="card shadow border-0 rounded-3 overflow-hidden">
            <div class="card-header bg-primary text-white p-4 text-center">
                <h5 class="mb-1 text-white-50 text-uppercase ls-1" style="font-size: 0.85rem;">Total Tagihan</h5>
                <h2 class="fw-bold mb-3">Rp 350.000</h2>
                
                <div class="bg-white text-dark rounded p-3 d-inline-block shadow-sm">
                    <p class="mb-0 small fw-bold text-muted">Bank Transfer</p>
                    <h5 class="mb-0 fw-bold text-primary">BRI 1234-5678-9000</h5>
                    <small>a.n Universitas Unggul</small>
                </div>
            </div>

            <div class="card-body p-4">
                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('mahasiswa.payment.submit') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Nama Pengirim</label>
                        <input type="text" name="nama_pengirim" class="form-control bg-light" placeholder="Sesuai nama di rekening" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Tanggal Transfer</label>
                        <input type="date" name="tanggal_bayar" class="form-control bg-light" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase">Bukti Transfer</label>
                        <input type="file" name="bukti_pembayaran" class="form-control" accept="image/jpeg,image/png,image/jpg" required>
                        <div class="form-text text-muted">Format: JPG/PNG. Maksimal 2MB.</div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success py-2 fw-bold shadow-sm">
                            <i class="bi bi-send-check-fill me-2"></i> Konfirmasi Pembayaran
                        </button>
                        <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-link text-muted text-decoration-none">
                            Batal & Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection