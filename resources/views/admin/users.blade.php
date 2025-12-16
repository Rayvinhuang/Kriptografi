@extends('layouts.admin')

@section('content')
<h3>Manajemen Akun Calon Mahasiswa</h3>
<div class="card mt-3">
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->status_akun == 'pending') <span class="badge bg-warning">Pending</span>
                        @else <span class="badge bg-success">Aktif</span> @endif
                    </td>
                    <td>
                        @if($user->status_akun == 'pending')
                            <form action="{{ route('admin.users.verify', $user->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-primary">Aktifkan</button>
                            </form>
                        @else
                            <button class="btn btn-sm btn-secondary" disabled>Sudah Aktif</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection