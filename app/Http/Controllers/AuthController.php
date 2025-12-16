<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ==========================================================
    // BAGIAN REGISTER (PENDAFTARAN)
    // ==========================================================

    // 1. Menampilkan Form Register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // 2. Memproses Data Register
    public function register(Request $request)
    {
        // Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // butuh field password_confirmation di form
        ]);

        // Buat User Baru
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'calon_mahasiswa', // Default role
        ]);

        // Redirect ke halaman Login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // ==========================================================
    // BAGIAN LOGIN & LOGOUT
    // ==========================================================

    // 3. Menampilkan Form Login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // 4. Proses Login
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Coba login
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            // Cek Role dan Redirect sesuai hak akses
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->intended('admin/dashboard'); 
            } else {
                return redirect()->intended('mahasiswa/dashboard'); 
            }
        }

        // Jika login gagal
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // 5. Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}