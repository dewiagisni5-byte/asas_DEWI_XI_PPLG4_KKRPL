<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Memproses login admin
    public function login(LoginRequest $request)
    {
        // Memeriksa email dan password
        $request->authenticate();

        // Memperbarui session setelah login
        $request->session()->regenerate();

        // Memeriksa hak akses pengguna
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Login berhasil!');
        }

        // Jika bukan admin, keluarkan dari akun
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors([
                'email' => 'Akun ini tidak memiliki akses admin.'
            ]);
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('profil')
            ->with('success', 'Berhasil logout!');
    }
}