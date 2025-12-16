@extends('layouts.admin')

@section('content')
<h3>Data Pendaftaran Masuk</h3>
<div class="card mt-3">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Asal Sekolah</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendaftarans as $p)
                <tr>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ $p->asal_sekolah }}</td>
                    <td>
                        <td>
                            @if($p->status_pendaftaran == 'new')
                                <span class="badge bg-info">Baru Masuk</span>
                            
                            @elseif($p->status_pendaftaran == 'revisi')
                                <span class="badge bg-warning text-dark">Perlu Revisi</span>
                            
                            @elseif($p->status_pendaftaran == 'verified')
                                <span class="badge bg-primary">Lolos Admin (Belum Bayar)</span>
                            
                            @elseif($p->status_pendaftaran == 'payment_review')
                                <span class="badge bg-warning border border-dark text-dark">
                                    <i class="bi bi-wallet2"></i> Cek Pembayaran
                                </span>
                            
                            @elseif($p->status_pendaftaran == 'terdaftar')
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Resmi Terdaftar
                                </span>
                            
                            @elseif($p->status_pendaftaran == 'rejected')
                                <span class="badge bg-danger">Ditolak</span>
                            
                            @else
                                <span class="badge bg-secondary">{{ $p->status_pendaftaran }}</span>
                            @endif
                        </td>
                    </td>
                    <td>
                        <a href="{{ route('admin.pendaftaran.show', $p->id) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i> Detail & Verifikasi
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection