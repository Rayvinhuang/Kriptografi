<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumumans';

    // PENTING: guarded kosong artinya SEMUA kolom (termasuk lampiran) BOLEH diisi
    protected $guarded = []; 
}