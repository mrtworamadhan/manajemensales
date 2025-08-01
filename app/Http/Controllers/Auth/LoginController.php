<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan halaman form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Memproses data login yang dikirim dari form
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba untuk login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // === PERUBAHAN DIMULAI DI SINI ===

            // Ambil data user yang baru saja login
            $user = Auth::user();

            // Cek peran (role) user
            if ($user->role === 'admin') {
                // Jika admin, arahkan ke dasbor Filament
                return redirect()->intended('/admin');
            }

            // Jika bukan admin (berarti konsumen), arahkan ke katalog
            return redirect()->intended('/katalog');

            // === AKHIR PERUBAHAN ===
        }

        // Jika gagal, kembali ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}