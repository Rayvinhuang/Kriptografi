@extends('layouts.student')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <h3 class="fw-bold text-dark">Dashboard Pendaftaran</h3>
        <p class="text-muted">Pantau status pendaftaran dan informasi terbaru.</p>
    </div>
</div>

<div class="row mb-5">
    <div class="col-12">
        @if(!$pendaftaran)
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white fw-bold py-3">
                    <i class="bi bi-pencil-square me-2"></i> Formulir Pendaftaran Mahasiswa Baru
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('mahasiswa.daftar.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="2" placeholder="Jalan, Kota, Provinsi" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Asal Sekolah</label>
                                <input type="text" name="asal_sekolah" class="form-control" placeholder="Nama SMA/SMK" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nilai Rata-rata</label>
                                <input type="number" step="0.01" name="nilai_rata_rata" class="form-control" placeholder="0.00" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Upload Scan Ijazah/SKL</label>
                            <input type="file" name="foto_ijazah" class="form-control" accept="image/*" required>
                            <div class="form-text">Format JPG/PNG. Maks 2MB.</div>
                        </div>
                        <button class="btn btn-primary w-100 py-2 fw-bold">Kirim Pendaftaran</button>
                    </form>
                </div>
            </div>
        @else
            <div class="card shadow-sm border-0 text-center p-5">
                @if($pendaftaran->status_pendaftaran == 'new')
                    <div class="alert alert-info border-info"><h4 class="fw-bold"><i class="bi bi-hourglass-split"></i> MENUNGGU VERIFIKASI</h4><p class="mb-0">Data sedang dicek Admin.</p></div>
                @elseif($pendaftaran->status_pendaftaran == 'verified')
                    <div class="alert alert-success border-success"><h4 class="fw-bold"><i class="bi bi-check-circle"></i> LOLOS BERKAS</h4><p>Silakan lanjut pembayaran.</p></div>
                    <a href="{{ route('mahasiswa.payment') }}" class="btn btn-success fw-bold mt-3 px-5">Bayar Sekarang</a>
                @elseif($pendaftaran->status_pendaftaran == 'revisi')
                    <div class="alert alert-warning border-warning text-start"><h4 class="fw-bold">PERLU REVISI</h4><p>Catatan: <span class="text-danger fw-bold">"{{ $pendaftaran->catatan_revisi }}"</span></p></div>
                    <div class="card card-body bg-light mt-3 text-start">
                        <form action="{{ route('mahasiswa.daftar.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <div class="mb-2"><label class="fw-bold">Alamat</label><input type="text" name="alamat" class="form-control" value="{{ $pendaftaran->alamat }}"></div>
                            <div class="mb-2"><label class="fw-bold">Sekolah</label><input type="text" name="asal_sekolah" class="form-control" value="{{ $pendaftaran->asal_sekolah }}"></div>
                            <div class="mb-2"><label class="fw-bold">Nilai</label><input type="number" step="0.01" name="nilai_rata_rata" class="form-control" value="{{ $pendaftaran->nilai_rata_rata }}"></div>
                            <div class="mb-3"><label class="fw-bold">Upload Ulang Ijazah</label><input type="file" name="foto_ijazah" class="form-control"></div>
                            <button class="btn btn-primary w-100">Kirim Revisi</button>
                        </form>
                    </div>
                @elseif($pendaftaran->status_pendaftaran == 'payment_review')
                    <div class="alert alert-info"><h4 class="fw-bold">PEMBAYARAN SEDANG DICEK</h4><p class="mb-0">Mohon tunggu verifikasi admin.</p></div>
                @elseif($pendaftaran->status_pendaftaran == 'terdaftar')
                    <div class="bg-success text-white p-5 rounded"><h1 class="display-1"><i class="bi bi-mortarboard"></i></h1><h2 class="fw-bold">RESMI TERDAFTAR!</h2><p>Selamat bergabung di Universitas Unggul.</p></div>
                @elseif($pendaftaran->status_pendaftaran == 'rejected')
                    <div class="alert alert-danger"><h4>PENDAFTARAN DITOLAK</h4></div>
                @endif
            </div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-12">
        <h4 class="mb-3 fw-bold border-start border-4 border-primary ps-3">Pusat Informasi</h4>
        
        @if(isset($pengumumans) && $pengumumans->count() > 0)
            <div class="list-group shadow-sm rounded-3">
                @foreach($pengumumans as $info)
                <div class="list-group-item list-group-item-action p-4 border-0 border-bottom">
                    <div class="d-flex w-100 justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1 fw-bold text-dark">{{ $info->judul }}</h5>
                            <span class="badge {{ $info->kategori == 'Penting' ? 'bg-danger' : 'bg-primary' }}">{{ $info->kategori }}</span>
                            <small class="text-muted ms-2">{{ $info->created_at->format('d M Y') }}</small>
                        </div>
                        <button class="btn btn-outline-primary btn-sm rounded-pill px-3" 
                                data-bs-toggle="modal" data-bs-target="#mabaModal{{ $info->id }}">
                            Baca Detail <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                    <p class="mb-0 mt-2 text-secondary">{{ Str::limit($info->isi, 100) }}</p>
                </div>

                <div class="modal fade" id="mabaModal{{ $info->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold fs-4">{{ $info->judul }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3 text-muted border-bottom pb-2">
                                    <small><i class="bi bi-calendar3"></i> {{ $info->created_at->format('l, d F Y') }}</small>
                                </div>

                                @if($info->lampiran)
                                    <div class="mb-4 text-center bg-light p-2 rounded">
                                        @php 
                                            $ext = pathinfo($info->lampiran, PATHINFO_EXTENSION);
                                            $imgs = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                                            $vids = ['mp4', 'mov', 'avi'];
                                        @endphp
                                        
                                        @if(in_array(strtolower($ext), $imgs))
                                            <img src="{{ asset('storage/' . $info->lampiran) }}" class="img-fluid rounded shadow-sm" style="max-height: 500px;">
                                        @elseif(in_array(strtolower($ext), $vids))
                                            <div class="ratio ratio-16x9">
                                                <video controls class="rounded shadow-sm"><source src="{{ asset('storage/' . $info->lampiran) }}"></video>
                                            </div>
                                        @else
                                            <a href="{{ asset('storage/' . $info->lampiran) }}" target="_blank" class="btn btn-primary"><i class="bi bi-download"></i> Download</a>
                                        @endif
                                    </div>
                                @endif
                                
                                <div style="white-space: pre-line;">{{ $info->isi }}</div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-light text-center border">Belum ada pengumuman terbaru.</div>
        @endif
    </div>
</div>
@endsection