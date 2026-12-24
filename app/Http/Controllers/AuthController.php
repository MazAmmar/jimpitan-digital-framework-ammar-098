<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public static function beranda($user): string
    {
        return match ($user->role) {
            'admin' => route('admin.dashboard'),
            'petugas' => route('scan'),
            default => route('warga.beranda'),
        };
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = strtolower(trim($data['username']));

        if (Auth::attempt(['username' => $username, 'password' => $data['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(self::beranda($request->user()));
        }

        return back()->withErrors(['username' => 'Nama pengguna atau kata sandi salah.'])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
