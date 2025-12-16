<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. BUAT AKUN ADMIN
        // ==========================================
        User::create([
            'name' => 'Administrator Utama',
            'email' => 'admin@unggul.ac.id',
            'password' => Hash::make('admin123'), // Password Admin
            'role' => 'admin',
            'status_akun' => 'active',
        ]);

        // ==========================================
        // 2. BUAT 5 MAHASISWA DENGAN BERBAGAI STATUS
        // ==========================================

        // KASUS A: Mahasiswa Baru Daftar (Akun Belum Aktif)
        // Skenario: Baru register, belum bisa login/isi form.
        User::create([
            'name' => 'Budi Belum Aktif',
            'email' => 'maba1@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'calon_mahasiswa',
            'status_akun' => 'pending', 
        ]);

        // KASUS B: Akun Aktif, Belum Isi Form
        // Skenario: Sudah di-approve admin, tapi belum submit biodata.
        User::create([
            'name' => 'Siti Belum Isi Form',
            'email' => 'maba2@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'calon_mahasiswa',
            'status_akun' => 'active',
        ]);

        // KASUS C: Sudah Isi Form (Status: New / Menunggu Verifikasi)
        // Skenario: Menunggu Admin memeriksa berkas sekolah.
        $maba3 = User::create([
            'name' => 'Agus Menunggu Verif',
            'email' => 'maba3@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'calon_mahasiswa',
            'status_akun' => 'active',
        ]);
        Pendaftaran::create([
            'user_id' => $maba3->id,
            'alamat' => 'Jl. Merdeka No. 45, Jakarta',
            'asal_sekolah' => 'SMA Negeri 1 Jakarta',
            'nilai_rata_rata' => 85.5,
            'status_pendaftaran' => 'new',
        ]);

        // KASUS D: Kena Revisi (Status: Revisi)
        // Skenario: Admin minta perbaikan data.
        $maba4 = User::create([
            'name' => 'Rina Revisi',
            'email' => 'maba4@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'calon_mahasiswa',
            'status_akun' => 'active',
        ]);
        Pendaftaran::create([
            'user_id' => $maba4->id,
            'alamat' => 'Jl. Salah Input, Bandung',
            'asal_sekolah' => 'SMK 2 Bandung',
            'nilai_rata_rata' => 70.0,
            'status_pendaftaran' => 'revisi',
            'catatan_revisi' => 'Nilai rata-rata tidak sesuai dengan foto ijazah. Mohon cek ulang.',
        ]);

        // KASUS E: Sedang Cek Pembayaran (Status: Payment Review)
        // Skenario: Sudah lolos berkas, sudah upload bukti bayar.
        $maba5 = User::create([
            'name' => 'Doni Sudah Bayar',
            'email' => 'maba5@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'calon_mahasiswa',
            'status_akun' => 'active',
        ]);
        Pendaftaran::create([
            'user_id' => $maba5->id,
            'alamat' => 'Jl. Sudirman, Surabaya',
            'asal_sekolah' => 'SMA Swasta Surabaya',
            'nilai_rata_rata' => 90.0,
            'status_pendaftaran' => 'payment_review',
            'bukti_pembayaran' => 'payments/dummy.jpg', // File dummy
            'nama_pengirim' => 'Doni S',
            'tanggal_bayar' => now(),
        ]);

        // KASUS F: Resmi Terdaftar (Status: Terdaftar)
        // Skenario: Sudah lunas dan diterima.
        $maba6 = User::create([
            'name' => 'Fani Mahasiswa Resmi',
            'email' => 'maba6@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'calon_mahasiswa',
            'status_akun' => 'active',
        ]);
        Pendaftaran::create([
            'user_id' => $maba6->id,
            'alamat' => 'Jl. Diponegoro, Semarang',
            'asal_sekolah' => 'MAN 1 Semarang',
            'nilai_rata_rata' => 92.5,
            'status_pendaftaran' => 'terdaftar',
            'bukti_pembayaran' => 'payments/dummy.jpg',
            'nama_pengirim' => 'Bapaknya Fani',
            'tanggal_bayar' => now()->subDays(2),
        ]);

        // ==========================================
        // 3. BUAT PENGUMUMAN DUMMY
        // ==========================================
        Pengumuman::create([
            'judul' => 'Selamat Datang Calon Mahasiswa 2024',
            'isi' => 'Selamat datang di portal pendaftaran Universitas Unggul. Silakan buat akun dan lengkapi berkas.',
            'kategori' => 'Info',
            'target' => 'public',
            'created_at' => now()->subDays(5),
        ]);

        Pengumuman::create([
            'judul' => 'Jadwal Ujian Masuk Gelombang 1',
            'isi' => 'Ujian akan dilaksanakan secara online pada tanggal 20 Agustus. Link akan dikirim via email.',
            'kategori' => 'Jadwal',
            'target' => 'public',
            'created_at' => now()->subDays(2),
        ]);

        Pengumuman::create([
            'judul' => 'Panduan Pembayaran Daftar Ulang',
            'isi' => 'Bagi mahasiswa yang lolos, pembayaran dilakukan ke Bank BRI. Simpan bukti transfer Anda.',
            'kategori' => 'Penting',
            'target' => 'mahasiswa', // Hanya muncul di dashboard login
            'created_at' => now(),
        ]);
    }
}