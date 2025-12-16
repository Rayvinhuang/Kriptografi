<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    // Pastikan semua kolom ini ada!
    protected $fillable = [
        'user_id',
        'alamat',
        'asal_sekolah',
        'nilai_rata_rata',
        'foto_ijazah',
        'status_pendaftaran',
        'catatan_revisi',
        
        // TAMBAHKAN INI:
        'bukti_pembayaran',
        'nama_pengirim',
        'tanggal_bayar'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}