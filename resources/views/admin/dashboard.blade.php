<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between mb-4">
        <h3 class="text-primary fw-bold">Dashboard Admin</h3>
        <form action="{{ route('logout') }}" method="POST">@csrf <button class="btn btn-danger">Logout</button></form>
    </div>

    <div class="card mb-5 border-0 shadow">
        <div class="card-header bg-warning text-dark fw-bold">1. Verifikasi Akun Baru (User Register)</div>
        <div class="card-body">
            @if($newUsers->count() > 0)
                <table class="table">
                    <thead><tr><th>Nama</th><th>Email</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($newUsers as $u)
                        <tr>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>
                                <form action="{{ route('admin.verify.user', $u->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-success">Aktifkan Akun</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted text-center">Tidak ada user baru yang perlu diverifikasi.</p>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow">
        <div class="card-header bg-primary text-white fw-bold">2. Verifikasi Data Calon Mahasiswa</div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Nama Maba</th>
                        <th>Asal Sekolah</th>
                        <th>Nilai Rata-rata</th>
                        <th>Status Saat Ini</th>
                        <th>Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendaftarans as $p)
                    <tr>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ $p->asal_sekolah }}</td>
                        <td>{{ $p->nilai_rata_rata }}</td>
                        <td>
                            @if($p->status_pendaftaran == 'new') <span class="badge bg-secondary">Baru Masuk</span>
                            @elseif($p->status_pendaftaran == 'verified') <span class="badge bg-success">Diterima</span>
                            @else <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <form action="{{ route('admin.verify.pendaftaran', $p->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="verified">
                                    <button class="btn btn-sm btn-primary">Terima</button>
                                </form>
                                <form action="{{ route('admin.verify.pendaftaran', $p->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button class="btn btn-sm btn-outline-danger">Tolak</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>