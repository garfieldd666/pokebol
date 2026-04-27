<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function index() 
    {
        return view('auth.login');
    }

    /**
     * Menangani proses autentikasi.
     */
    public function authenticate(Request $request) 
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Mencoba login
        if (Auth::attempt($credentials)) {
            // Regenerasi session untuk keamanan (mencegah fixation attack)
            $request->session()->regenerate();

            // Redirect ke halaman yang dituju sebelumnya atau ke halaman utama
            return redirect()->intended('/dashboard');
        }

        // Jika gagal, kembali ke login dengan pesan error yang terbaca oleh $errors->any()
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email'); // Mempertahankan input email agar user tidak perlu mengetik ulang
    }

    /**
     * Menangani proses logout.
     */
    public function logout(Request $request) 
    {
        Auth::logout();

        // Menghapus data session secara menyeluruh
        $request->session()->invalidate();

        // Membuat ulang token CSRF
        $request->session()->regenerateToken();

        // Mengarahkan kembali ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari akun.');
    }
}