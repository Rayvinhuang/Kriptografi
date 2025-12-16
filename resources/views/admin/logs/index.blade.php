@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2><i class="bi bi-link-45deg"></i> Audit Trail (Blockchain Integrity)</h2>
    <p class="text-muted">Setiap aktivitas dikunci menggunakan *Chained SHA-256 Hashing*.</p>

    @if($isChainValid)
        <div class="alert alert-success shadow-sm">
            <h4 class="fw-bold"><i class="bi bi-shield-check"></i> SYSTEM INTEGRITY: SECURE</h4>
            Semua rantai log valid. Tidak ada manipulasi data yang terdeteksi.
        </div>
    @else
        <div class="alert alert-danger shadow fw-bold border-3 border-danger">
            <h4 class="fw-bold"><i class="bi bi-exclamation-triangle-fill"></i> CRITICAL WARNING: DATA TAMPERED!</h4>
            Terdeteksi perubahan ilegal pada Database! Rantai hash terputus pada <strong>Log ID #{{ $tamperedId }}</strong>.
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0" style="font-size: 0.9em;">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Aktivitas</th>
                        <th>Waktu</th>
                        <th>Hash Integrity (SHA-256)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr class="{{ (isset($tamperedId) && $log->id >= $tamperedId) ? 'table-danger' : '' }}">
                            <td>{{ $log->id }}</td>
                            <td>{{ $log->user_name }}</td>
                            <td><span class="badge bg-primary">{{ $log->action }}</span></td>
                            <td>{{ $log->created_at }}</td>
                            <td class="font-monospace text-muted" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <small>
                                    <strong>Prev:</strong> {{ substr($log->previous_hash, 0, 10) }}...<br>
                                    <strong>Hash:</strong> {{ substr($log->current_hash, 0, 10) }}...
                                </small>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection