# 🎓 Sistem Informasi Pendaftaran Mahasiswa Baru (PMB) - Universitas Unggul

Sistem ini adalah aplikasi berbasis web yang dibangun menggunakan **Laravel Framework** untuk memfasilitasi proses pendaftaran mahasiswa baru secara online. Sistem mencakup alur lengkap mulai dari pendaftaran akun, pengisian formulir, verifikasi berkas, revisi data, pembayaran, hingga pengumuman kelulusan.

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)

---

## ✨ Fitur Unggulan

### 👨‍🎓 Modul Calon Mahasiswa
1.  **Registrasi & Login:** Pembuatan akun mandiri dengan keamanan password terenkripsi.
2.  **Dashboard Informatif:** Memantau status pendaftaran secara real-time (Pending, Revisi, Lolos Berkas, Terdaftar).
3.  **Pengisian Formulir:** Input data diri, asal sekolah, dan nilai rata-rata.
4.  **Fitur Revisi Data:** Dapat memperbaiki data jika Admin meminta revisi (tanpa harus input ulang dari nol).
5.  **Upload Pembayaran:** Mengunggah bukti bayar setelah lolos verifikasi berkas.
6.  **Pusat Informasi:** Melihat pengumuman (Publik & Internal) lengkap dengan gambar/video.
7.  **Cetak Bukti:** (Simulasi) Mencetak bukti setelah resmi terdaftar.

### 👮‍♂️ Modul Administrator
1.  **Dashboard Statistik:** Ringkasan jumlah pendaftar, user pending, dan pembayaran masuk.
2.  **Verifikasi Akun:** Mengaktifkan akun user baru sebelum mereka bisa mengisi formulir.
3.  **Verifikasi Berkas:** * Menerima (Verified).
    * Menolak (Rejected).
    * **Meminta Revisi** (dengan catatan khusus yang akan muncul di dashboard mahasiswa).
4.  **Verifikasi Pembayaran:** Mengecek bukti transfer dan mengubah status menjadi "Terdaftar" atau menolaknya.
5.  **Manajemen Pengumuman (CMS):**
    * CRUD (Create, Read, Update, Delete) Pengumuman.
    * Upload Media (Foto/Video).
    * Setting Target Audiens (Publik untuk Landing Page / Khusus Mahasiswa).

### 🌐 Landing Page (Halaman Depan)
* Integrasi data pengumuman dinamis dari database (hanya menampilkan pengumuman publik).
* Navigasi responsif dan desain modern (Bootstrap 5).

---

## 🛠️ Teknologi yang Digunakan

* **Backend:** Laravel Framework (PHP).
* **Frontend:** Blade Template Engine, Bootstrap 5 (CDN).
* **Database:** MySQL.
* **Icons:** Bootstrap Icons.
* **Storage:** Laravel Storage Link (Symlink) untuk manajemen file upload.

---

## 🚀 Panduan Instalasi (Cara Menjalankan)

Ikuti langkah ini jika ingin menjalankan project di komputer baru:

### 1. Persiapan Awal
Pastikan komputer sudah terinstall:
* PHP (XAMPP/Laragon).
* Composer.
* Web Browser.

### 2. Clone / Download Project
Masuk ke folder project melalui terminal/command prompt.

### 3. Install Dependencies
composer install

### 4. Konfigurasi Environtment
Salin file .env.example menjadi .env dan atur database:
cp .env.example .env

Buka file .env dan edit bagian database:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_lsp  # Sesuaikan dengan nama database Anda
DB_USERNAME=root
DB_PASSWORD=

### 5. Generate Key & migrasi Database
php artisan key:generate
php artisan migrate

### 6. Setup penyimpanan gambar
Agar gambar pengumuman dan bukti bayar bisa muncul, jalankan perintah ini untuk membuat symlink:
php artisan storage:link

### 7. Membuat akun admin
Karena tidak ada halaman registrasi untuk Admin (demi keamanan), buat akun admin lewat terminal:
php artisan db:seed

### 8. Jalankan Server
php artisan serve


