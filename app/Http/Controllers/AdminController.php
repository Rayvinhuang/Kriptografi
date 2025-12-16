<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // 1. DASHBOARD UTAMA (Statistik)
    public function index()
    {
        // 1. Data Statistik
        $stats = [
            'users_total' => User::where('role', 'calon_mahasiswa')->count(),
            'users_pending' => User::where('status_akun', 'pending')->count(),
            'maba_total' => Pendaftaran::count(),
            'maba_pending' => Pendaftaran::where('status_pendaftaran', 'new')->count(),
            'payment_pending' => Pendaftaran::where('status_pendaftaran', 'payment_review')->count(),
        ];

        // 2. Data Pengumuman
        $pengumumans = Pengumuman::latest()->get();

        // PENTING: Jangan mengirim compact('pendaftaran') disini karena admin tidak punya data pendaftaran sendiri
        return view('admin.index', compact('stats', 'pengumumans'));
    }

    // 2. HALAMAN VERIFIKASI AKUN (List Semua User)
    public function users()
    {
        // Menampilkan semua user (Pending ditaruh paling atas)
        $users = User::where('role', 'calon_mahasiswa')
                    ->orderByRaw("FIELD(status_akun, 'pending', 'active')")
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('admin.users', compact('users'));
    }

    public function verifyUser($id)
    {
        $user = User::findOrFail($id);
        $user->status_akun = 'active';
        $user->save();
        return back()->with('success', 'Akun berhasil diaktifkan.');
    }

    // 3. HALAMAN PENDAFTARAN (Tabel Ringkasan)
    public function pendaftaran()
    {
        // Menampilkan semua pendaftaran, status 'new' paling atas
        $pendaftarans = Pendaftaran::with('user')
                        ->orderByRaw("FIELD(status_pendaftaran, 'new', 'revisi', 'verified', 'rejected')")
                        ->get();

        return view('admin.pendaftaran.index', compact('pendaftarans'));
    }

    // 4. HALAMAN DETAIL PENDAFTARAN (Lihat Detail & Aksi)
    public function showPendaftaran($id)
    {
        $pendaftaran = Pendaftaran::with('user')->findOrFail($id);
        return view('admin.pendaftaran.show', compact('pendaftaran'));
    }

    // 5. PROSES VERIFIKASI / REVISI / TOLAK
    public function updatePendaftaran(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:verified,rejected,revisi',
            'catatan' => 'required_if:status,revisi|nullable|string' // Catatan wajib jika status revisi
        ]);

        $pendaftaran->status_pendaftaran = $request->status;
        
        // Jika status revisi, simpan catatan. Jika tidak, kosongkan.
        if($request->status == 'revisi') {
            $pendaftaran->catatan_revisi = $request->catatan;
        } else {
            $pendaftaran->catatan_revisi = null; // Reset jika sudah diapprove
        }

        $pendaftaran->save();

        return redirect()->route('admin.pendaftaran')->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
    
    // 6. HALAMAN LIST PEMBAYARAN (Hanya status 'payment_review')
    public function pembayaran()
    {
        $pendaftarans = Pendaftaran::with('user')
                        ->where('status_pendaftaran', 'payment_review')
                        ->get();

        return view('admin.pembayaran.index', compact('pendaftarans'));
    }

    // 7. PROSES VERIFIKASI PEMBAYARAN (Finalisasi)
    public function verifyPayment(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        
        if($request->action == 'approve') {
            $pendaftaran->status_pendaftaran = 'terdaftar'; // FINISH
            $pendaftaran->save();
            return back()->with('success', 'Pembayaran Diterima. Mahasiswa Resmi Terdaftar!');
        } elseif ($request->action == 'reject') {
            // Jika ditolak, kembalikan ke status 'verified' agar maba bisa upload ulang di menu payment
            // Atau ke 'revisi' jika ingin memberi catatan spesifik. 
            // Disini kita kembalikan ke 'verified' agar tombol bayar aktif lagi.
            $pendaftaran->status_pendaftaran = 'verified'; 
            $pendaftaran->save();
            return back()->with('error', 'Pembayaran Ditolak. Mahasiswa diminta upload ulang.');
        }
    }
}