<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        // Cek login (menggunakan tabel users yang sudah kamu buat)
        // Karena di database kamu passwordnya MD5 (dari SQL dump awal), 
        // tapi Laravel defaultnya Bcrypt. 
        // Untuk simulasi ini kita pakai Auth::attempt standar Laravel.
        // Pastikan user di database passwordnya sudah di-hash pakai Bcrypt atau buat user baru lewat seeder.
        
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('admin');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}