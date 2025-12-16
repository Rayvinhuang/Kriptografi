<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;
    protected $guarded = [];

    // FUNGSI UNTUK MENCATAT LOG BARU (MINING THE BLOCK)
    public static function record($user_name, $action, $description)
    {
        // 1. Ambil Hash dari Log Terakhir (Previous Hash)
        $lastLog = self::latest('id')->first();
        $previousHash = $lastLog ? $lastLog->current_hash : 'GENESIS_BLOCK_0000000000'; // Hash awal jika tabel kosong

        // 2. Siapkan data untuk di-hash
        $timestamp = now()->toDateTimeString();
        
        // Data String = Gabungan Hash Lama + Data Baru + Waktu
        $dataToHash = $previousHash . $user_name . $action . $description . $timestamp;

        // 3. Hitung Hash Baru (SHA-256)
        $currentHash = hash('sha256', $dataToHash);

        // 4. Simpan ke Database
        self::create([
            'user_name'     => $user_name,
            'action'        => $action,
            'description'   => $description,
            'previous_hash' => $previousHash,
            'current_hash'  => $currentHash,
            'created_at'    => $timestamp,
            'updated_at'    => $timestamp
        ]);
    }
}