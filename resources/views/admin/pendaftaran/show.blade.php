@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-0">Detail Pendaftaran</h3>
        <p class="text-muted mb-0">Verifikasi data calon mahasiswa.</p>
    </div>
    <a href="{{ route('admin.pendaftaran') }}" class="btn btn-secondary rounded-pill px-4">
        <i class="bi bi-arrow-left me-2"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-bold py-3 border-bottom">
                <i class="bi bi-person-lines-fill me-2 text-primary"></i> Data Formulir
            </div>
            <div class="card-body">
                <table class="table table-borderless align-middle">
                    <tr>
                        <td width="35%" class="text-muted small fw-bold text-uppercase">Nama Lengkap</td>
                        <td class="fw-bold text-dark">{{ $pendaftaran->user->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small fw-bold text-uppercase">Email Akun</td>
                        <td>{{ $pendaftaran->user->email }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small fw-bold text-uppercase">Asal Sekolah</td>
                        <td>{{ $pendaftaran->asal_sekolah }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small fw-bold text-uppercase">Alamat Rumah</td>
                        <td>{{ $pendaftaran->alamat }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small fw-bold text-uppercase">Nilai Rata-rata</td>
                        <td>
                            <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill">
                                {{ $pendaftaran->nilai_rata_rata }}
                            </span>
                        </td>
                    </tr>
                    
                    <tr>
                        <td colspan="2" class="pt-4 border-top mt-3">
                            <p class="small fw-bold text-uppercase text-muted mb-3">
                                <i class="bi bi-file-earmark-image me-1"></i> Berkas Scan Ijazah
                            </p>
                            
                            @if($pendaftaran->foto_ijazah)
                                <div class="bg-light p-3 rounded text-center border">
                                    <img src="{{ asset('storage/' . $pendaftaran->foto_ijazah) }}" 
                                         class="img-fluid rounded shadow-sm mb-3" 
                                         style="max-height: 400px; width: auto;" 
                                         alt="Preview Ijazah">
                                    
                                    <br>
                                    
                                    <div class="btn-group">
                                        <a href="{{ asset('storage/' . $pendaftaran->foto_ijazah) }}" target="_blank" class="btn btn-primary btn-sm px-3">
                                            <i class="bi bi-zoom-in me-1"></i> Buka Full Size
                                        </a>
                                        <a href="{{ asset('storage/' . $pendaftaran->foto_ijazah) }}" download class="btn btn-outline-dark btn-sm px-3">
                                            <i class="bi bi-download me-1"></i> Download
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-danger d-flex align-items-center" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                                    <div>
                                        <strong>File Tidak Ditemukan!</strong><br>
                                        Mahasiswa ini belum mengupload ijazah.
                                    </div>
                                </div>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm border-0 sticky-top" style="top: 100px; z-index: 1;">
            <div class="card-header bg-dark text-white fw-bold py-3">
                <i class="bi bi-shield-check me-2"></i> Panel Verifikasi
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.pendaftaran.update', $pendaftaran->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Keputusan Admin</label>
                        <select name="status" id="statusSelect" class="form-select form-select-lg border-2" onchange="checkStatus(this)">
                            <option value="verified" {{ $pendaftaran->status_pendaftaran == 'verified' ? 'selected' : '' }} class="fw-bold text-success">
                                ✅ Terima (Lolos Berkas)
                            </option>
                            <option value="revisi" {{ $pendaftaran->status_pendaftaran == 'revisi' ? 'selected' : '' }} class="fw-bold text-warning">
                                ⚠️ Minta Revisi Data
                            </option>
                            <option value="rejected" {{ $pendaftaran->status_pendaftaran == 'rejected' ? 'selected' : '' }} class="fw-bold text-danger">
                                ❌ Tolak Permanen
                            </option>
                        </select>
                        <div class="form-text mt-2">
                            <i class="bi bi-info-circle"></i> Pilih "Terima" untuk meloloskan ke tahap pembayaran.
                        </div>
                    </div>

                    <div class="mb-4 bg-warning-subtle p-3 rounded border border-warning" id="revisiBox" style="display: none;">
                        <label class="form-label fw-bold text-danger">Catatan Revisi untuk Mahasiswa:</label>
                        <textarea name="catatan" class="form-control" rows="4" placeholder="Contoh: Foto ijazah buram, Nilai rata-rata tidak sesuai transkrip...">{{ $pendaftaran->catatan_revisi }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                        <i class="bi bi-save me-2"></i> Simpan Keputusan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function checkStatus(select) {
        var box = document.getElementById('revisiBox');
        if(select.value === 'revisi') {
            box.style.display = 'block';
        } else {
            box.style.display = 'none';
        }
    }
    // Jalankan saat halaman pertama kali dimuat (untuk handle status lama)
    document.addEventListener("DOMContentLoaded", function() {
        checkStatus(document.getElementById('statusSelect'));
    });
</script>

@endsection