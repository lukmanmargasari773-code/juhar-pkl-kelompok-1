<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginform()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'salamat datang admin!');
            } elseif ($user->role === 'pembimbing') {
                return redirect()->route('pembimbing.dashboard')->with('success', 'selamat datang pembimbing!');
            } elseif ($user->role === 'siswa') {
                return redirect()->route('siswa.dashboard')->with('success', 'selamat datang siswa!');
            } else {
                Auth::logout();
                return redirect()->route('login')->withErrors('Role pengguna tidak dikenal');
            }
        }
        return back()->withErrors([
            'email' => 'email atau password salah'
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect()->route('login')->with('success', 'berhasil logout');
    }
}
