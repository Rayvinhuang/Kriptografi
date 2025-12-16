@extends('layouts.admin')

@section('content')
<h3>Kelola Pengumuman</h3>

<div class="card mt-3 mb-4 shadow-sm">
    <div class="card-header bg-primary text-white">Buat Pengumuman Baru</div>
    <div class="card-body">
        <form action="{{ route('admin.pengumuman.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-2">
                        <label class="fw-bold">Judul Pengumuman</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Jadwal Ujian Masuk Gelombang 1" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-2">
                        <label class="fw-bold">Kategori/Label</label>
                        <select name="kategori" class="form-select">
                            <option value="Info">Info Umum</option>
                            <option value="Penting">Penting</option>
                            <option value="Jadwal">Jadwal</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Isi Pengumuman</label>
                <textarea name="isi" class="form-control" rows="3" placeholder="Tulis detail pengumuman disini..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Terbitkan Pengumuman</button>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="card-title mb-3">Daftar Pengumuman Aktif</h5>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Isi Singkat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengumumans as $info)
                <tr>
                    <td>{{ $info->created_at->format('d M Y') }}</td>
                    <td class="fw-bold">{{ $info->judul }}</td>
                    <td>
                        <span class="badge bg-secondary">{{ $info->kategori }}</span>
                    </td>
                    <td>{{ Str::limit($info->isi, 50) }}</td>
                    <td>
                        <form action="{{ route('admin.pengumuman.destroy', $info->id) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection