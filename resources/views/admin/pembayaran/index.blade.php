@extends('layouts.admin')

@section('content')
<h3>Verifikasi Pembayaran Masuk</h3>
<div class="card mt-3">
    <div class="card-body">
        @if($pendaftarans->isEmpty())
            <p class="text-center text-muted py-4">Belum ada pembayaran baru yang perlu diverifikasi.</p>
        @else
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Nama Maba</th>
                        <th>Tanggal Bayar</th>
                        <th>Nama Pengirim</th>
                        <th>Bukti</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendaftarans as $p)
                    <tr>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ $p->tanggal_bayar }}</td>
                        <td>{{ $p->nama_pengirim }}</td>
                        <td>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#modalBukti{{ $p->id }}">
                                <img src="{{ asset('storage/' . $p->bukti_pembayaran) }}" alt="Bukti" class="img-thumbnail" style="height: 60px;">
                            </a>

                            <div class="modal fade" id="modalBukti{{ $p->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Bukti Bayar: {{ $p->user->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <img src="{{ asset('storage/' . $p->bukti_pembayaran) }}" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <form action="{{ route('admin.pembayaran.verify', $p->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="approve">
                                    <button class="btn btn-success btn-sm" onclick="return confirm('Yakin terima pembayaran ini?')">
                                        <i class="bi bi-check-lg"></i> Terima
                                    </button>
                                </form>

                                <form action="{{ route('admin.pembayaran.verify', $p->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="reject">
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Tolak pembayaran ini?')">
                                        <i class="bi bi-x-lg"></i> Tolak
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection