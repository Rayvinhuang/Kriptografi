<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PengumumanController;
use App\Models\Pengumuman;

//Route for landing page
Route::get('/', function () {
    // Ambil 3 pengumuman terbaru dari database
    $pengumumans = Pengumuman::latest()->take(3)->get();
    
    return view('landing', compact('pengumumans'));
})->name('home');

// --- AUTHENTICATION ROUTES ---

// Register
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

// Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Group Mahasiswa
Route::middleware(['auth'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');
    Route::post('/daftar', [MahasiswaController::class, 'storePendaftaran'])->name('daftar.store');
    
    // --- TAMBAHKAN RUTE INI UNTUK UPDATE DATA (REVISI) ---
    Route::put('/daftar/update', [MahasiswaController::class, 'updatePendaftaran'])->name('daftar.update');
    
    Route::get('/payment', [MahasiswaController::class, 'payment'])->name('payment');
    Route::post('/payment/submit', [MahasiswaController::class, 'submitPayment'])->name('payment.submit');
});

// Group Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{id}/verify', [AdminController::class, 'verifyUser'])->name('users.verify');

    // Pendaftaran Management
    Route::get('/pendaftaran', [AdminController::class, 'pendaftaran'])->name('pendaftaran');
    Route::get('/pendaftaran/{id}', [AdminController::class, 'showPendaftaran'])->name('pendaftaran.show'); // Halaman Detail
    Route::post('/pendaftaran/{id}', [AdminController::class, 'updatePendaftaran'])->name('pendaftaran.update');

    // Payment Management
    Route::get('/pembayaran', [AdminController::class, 'pembayaran'])->name('pembayaran');
    Route::post('/pembayaran/{id}', [AdminController::class, 'verifyPayment'])->name('pembayaran.verify');

    // Pengumuman Management
    Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman');
    Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
    Route::delete('/pengumuman/{id}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');
    
    // Activity Log
    Route::get('/admin/logs', [AdminController::class, 'showSystemLogs'])->name('logs');
});