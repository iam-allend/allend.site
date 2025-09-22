<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('backend.pages.auth.login', [
            'title' => 'Login',
        ]);
    }

    public function processLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->remember ?? false)) {
            $request->session()->regenerate();

            // cek role pakai spatie
            if (Auth::user()->hasRole('admin')) {
                notify()->success('Welcome back, Admin!', 'Login Berhasil');
                return redirect()->route('admin.dashboard');
            }

            notify()->success('Welcome back!', 'Login Berhasil');
            return redirect()->route('admin.dashboard'); // sesuaikan
        }

        notify()->error('Email atau password salah!', 'Login Gagal');
        return back()->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        notify()->success('Anda sudah logout');
        return redirect()->route('auth.login');
    }
}
