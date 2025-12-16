<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use App\Models\ActivityLog;

class MahasiswaController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // LOGIKA 1: Cek Status Akun (Level 1)
        if ($user->status_akun == 'pending') {
            return view('mahasiswa.pending'); // Tampilan "Tunggu Verifikasi Admin"
        }

        // Ambil data pendaftaran jika ada
        $pendaftaran = $user->pendaftaran;
    
        // AMBIL PENGUMUMAN TERBARU (Limit 5 agar tidak kepanjangan)
        $pengumumans = Pengumuman::latest()->take(5)->get();

        // Kirim variable $pengumumans ke view
        return view('mahasiswa.dashboard', compact('user', 'pendaftaran', 'pengumumans'));

        
    }

    // Proses simpan formulir pendaftaran
    public function storePendaftaran(Request $request)
    {
        $request->validate([
            'alamat' => 'required',
            'asal_sekolah' => 'required',
            'nilai_rata_rata' => 'required|numeric',
            'foto_ijazah' => 'required|image|max:2048', // Validasi Wajib
        ]);

        $data = [
            'user_id' => Auth::id(),
            'alamat' => $request->alamat,
            'asal_sekolah' => $request->asal_sekolah,
            'nilai_rata_rata' => $request->nilai_rata_rata,
            'status_pendaftaran' => 'new'
        ];

        if ($request->hasFile('foto_ijazah')) {
            $data['foto_ijazah'] = $request->file('foto_ijazah')->store('ijazah', 'public');
        }

        Pendaftaran::create($data);

        ActivityLog::record(
            Auth::user()->name, 
            'PENDAFTARAN BARU', 
            'Mahasiswa telah mendaftar.'
        );

        return back()->with('success', 'Pendaftaran berhasil!');
    }
    // Tambahkan method ini di MahasiswaController
    public function updatePendaftaran(Request $request)
    {
        // 1. Validasi Input (Sama seperti saat daftar awal)
        $request->validate([
            'alamat' => 'required',
            'asal_sekolah' => 'required',
            'nilai_rata_rata' => 'required|numeric',
        ]);

        // 2. Ambil data pendaftaran milik user yang sedang login
        $pendaftaran = Auth::user()->pendaftaran;
        $data = $request->only(['alamat', 'asal_sekolah', 'nilai_rata_rata']);
        $data['status_pendaftaran'] = 'new'; // Reset status

        $pendaftaran->update($data); // Update data

        return back()->with('success', 'Data berhasil diperbaiki!');
    }

    // Proses Kirim Bukti Bayar
    public function submitPayment(Request $request)
    {
        $request->validate([
            'nama_pengirim' => 'required',
            'tanggal_bayar' => 'required|date',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
        ]);

        $pendaftaran = Auth::user()->pendaftaran;

        // 1. Upload File
        $pendaftaran = Auth::user()->pendaftaran;

        if ($request->hasFile('bukti_pembayaran')) {
            $path = $request->file('bukti_pembayaran')->store('payments', 'public');
            
            $pendaftaran->update([
                'nama_pengirim' => $request->nama_pengirim,
                'tanggal_bayar' => $request->tanggal_bayar,
                'bukti_pembayaran' => $path,
                
                // WAJIB ADA: Mengubah status agar terdeteksi Admin
                'status_pendaftaran' => 'payment_review' 
            ]);
        }

        return redirect()->route('mahasiswa.dashboard')->with('success', 'Bukti pembayaran berhasil dikirim! Menunggu verifikasi Admin.');
    }

    // Halaman Pembayaran (Hanya bisa diakses jika verified)
    public function payment()
    {
        $pendaftaran = Auth::user()->pendaftaran;
        
        if(!$pendaftaran || $pendaftaran->status_pendaftaran != 'verified') {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda belum lolos verifikasi!');
        }
        
        return view('mahasiswa.payment');
    }
}