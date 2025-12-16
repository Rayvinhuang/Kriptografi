@extends('layouts.student')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-lg border-0 rounded-4 text-center p-5">
            <div class="card-body">
                <div class="mb-4 text-warning">
                    <i class="bi bi-hourglass-split" style="font-size: 5rem;"></i>
                </div>
                
                <h2 class="fw-bold mb-3 text-dark">Akun Belum Aktif</h2>
                
                <p class="text-muted mb-4 lead">
                    Mohon maaf, <strong>Admin</strong> harus memverifikasi pendaftaran akun Anda terlebih dahulu sebelum Anda dapat mengisi formulir mahasiswa baru.
                </p>
                
                <div class="alert alert-warning border-0 bg-warning-subtle text-start d-flex align-items-center mb-4">
                    <i class="bi bi-info-circle-fill fs-4 me-3 text-warning"></i>
                    <div>
                        <small class="text-dark fw-bold">Info:</small><br>
                        <small class="text-muted">Proses verifikasi biasanya memakan waktu 1x24 jam kerja.</small>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-outline-primary rounded-pill">
                        <i class="bi bi-arrow-clockwise me-2"></i> Cek Status Lagi
                    </a>
                </div>
            </div>
        </div>
        
        <div class="mt-4 text-center text-muted small">
            &copy; {{ date('Y') }} PMB Universitas Unggul
        </div>
    </div>
</div>
@endsection