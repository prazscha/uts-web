<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Mengubah nama dari showLogin menjadi showLoginForm sesuai materi dosen
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Mengubah nama dari login menjadi loginUser sesuai materi dosen
    public function loginUser(Request $request)
    {
        // Tetap menggunakan validasi agar aplikasi kamu aman dari input kosong
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Proses autentikasi menggunakan fitur bawaan Laravel seperti screenshot dosen
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('success', 'Login successful.');
        }

        // Jika gagal, balikkan ke halaman login dengan pesan error bawaan dosen
        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email');
    }

    // Fungsi logout tetap dipertahankan agar admin bisa keluar sistem
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}