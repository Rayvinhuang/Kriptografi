@extends('layouts.admin')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <h3 class="fw-bold text-dark">Dashboard Overview</h3>
        <p class="text-muted">Selamat datang kembali, Administrator.</p>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white bg-primary h-100">
            <div class="card-body">
                <h1 class="display-4 fw-bold">{{ $stats['users_pending'] }}</h1>
                <p class="mb-0">Akun Perlu Verifikasi</p>
            </div>
            <a href="{{ route('admin.users') }}" class="card-footer text-white bg-primary border-0 text-decoration-none small">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-dark bg-warning h-100">
            <div class="card-body">
                <h1 class="display-4 fw-bold">{{ $stats['maba_pending'] }}</h1>
                <p class="mb-0">Formulir Baru</p>
            </div>
            <a href="{{ route('admin.pendaftaran') }}" class="card-footer text-dark bg-warning border-0 text-decoration-none small">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white bg-info h-100">
            <div class="card-body">
                <h1 class="display-4 fw-bold">{{ $stats['payment_pending'] }}</h1>
                <p class="mb-0">Cek Pembayaran</p>
            </div>
            <a href="{{ route('admin.pembayaran') }}" class="card-footer text-white bg-info border-0 text-decoration-none small">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white bg-success h-100">
            <div class="card-body">
                <h1 class="display-4 fw-bold">{{ $stats['maba_total'] }}</h1>
                <p class="mb-0">Total Pendaftar</p>
            </div>
            <div class="card-footer text-white bg-success border-0 small">Total Keseluruhan</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Buat Pengumuman Baru</div>
            <div class="card-body">
                <form action="{{ route('admin.pengumuman.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="fw-bold small">Judul</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small">Target</label>
                        <select name="target" class="form-select">
                            <option value="public">Publik</option>
                            <option value="mahasiswa">Khusus Mahasiswa</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="Info">Info</option>
                            <option value="Penting">Penting</option>
                            <option value="Jadwal">Jadwal</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small">Isi</label>
                        <textarea name="isi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small">Lampiran (Foto/Video)</label>
                        <input type="file" name="lampiran" class="form-control">
                    </div>
                    <button class="btn btn-primary w-100">Terbitkan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Daftar Pengumuman</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Judul</th>
                                <th>Target</th>
                                <th>Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengumumans as $info)
                            <tr>
                                <td class="ps-4">{{ $info->judul }}</td>
                                <td><span class="badge bg-secondary">{{ $info->target }}</span></td>
                                <td><span class="badge bg-info">{{ $info->kategori }}</span></td>
                                <td>
                                    <form action="{{ route('admin.pengumuman.destroy', $info->id) }}" method="POST" onsubmit="return confirm('Hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger rounded-circle"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection