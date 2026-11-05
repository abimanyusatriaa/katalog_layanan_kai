<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username atau NIPP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        session([
            'user' => [
                'name' => 'Rian Ardianto',
                'nipp' => '64892',
                'email' => 'rian.ardianto@kai.id',
                'role' => 'Administrator SI',
                'unit' => 'Divisi Sistem Informasi KAI Pusat'
            ]
        ]);

        return redirect()->route('dashboard')->with('success', 'Selamat datang di Sistem Katalog Layanan PT Kereta Api Indonesia.');
    }

    public function logout()
    {
        session()->forget('user');
        return redirect()->route('login')->with('info', 'Anda telah berhasil keluar dari sistem.');
    }
}

