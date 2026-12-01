<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Tampilkan form login
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $request->validate([
            'nama_user' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('nama_user', $request->nama_user)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'login_error' => 'Username atau password salah',
            ])->withInput($request->only('nama_user'));
        }

        if (!$user->is_active) {
            return back()->withErrors([
                'login_error' => 'Akun Anda tidak aktif. Hubungi administrator.',
            ])->withInput($request->only('nama_user'));
        }

        // Update last login
        $user->last_login = now();
        $user->save();

        // Login user
        Auth::login($user, $request->filled('remember'));
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout');
    }
}