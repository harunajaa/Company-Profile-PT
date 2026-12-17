<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Tambahkan ini untuk fungsi Autentikasi
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman form login (Tampilan UI)
     */
    public function show()
    {
        // Ini akan memanggil file resources/views/auth/login.blade.php
        return view('auth.login');
    }

    /**
     * Memproses data saat tombol SIGN IN ditekan
     */
    public function authenticate(Request $request)
    {
        // 1. Validasi input: Pastikan email dan password tidak kosong
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $throttleKey = 'pelamar-login:' . Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login gagal. Silakan tunggu {$seconds} detik sebelum mencoba lagi.",
            ])->onlyInput('email');
        }

        // Cek apakah kotak "Remember me" dicentang
        $remember = $request->has('remember');

        // 2. Coba melakukan proses login mencocokkan dengan database
        if (Auth::attempt($credentials, $remember)) {
            RateLimiter::clear($throttleKey);

            // Jika login berhasil, regenerasi session untuk mencegah serangan keamanan (session fixation)
            $request->session()->regenerate();

            // Arahkan ke dashboard pelamar
            return redirect()->intended('dashboard-pelamar'); 
        }

        RateLimiter::hit($throttleKey, 60);

        // 3. Jika email/password salah, kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email'); // Ini agar kolom email tetap terisi setelah halaman di-refresh
    }
}