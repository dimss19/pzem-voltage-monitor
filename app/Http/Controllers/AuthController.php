<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    /**
     * Proses autentikasi login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'nama_user' => 'required|string',
            'sandi' => 'required|string',
        ], [
            'nama_user.required' => 'Username harus diisi!',
            'sandi.required' => 'Password harus diisi!',
        ]);

        $credentials = [
            'nama_user' => $request->nama_user,
            'password' => $request->sandi,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'error' => 'Username atau password salah!',
        ])->withInput($request->only('nama_user'));
    }

    /**
     * Tampilkan halaman registrasi.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    /**
     * Proses registrasi akun baru.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_user' => 'required|string|min:3|unique:users,nama_user',
            'sandi' => 'required|string|min:6',
            'confirm_sandi' => 'required|same:sandi',
        ], [
            'nama_user.required' => 'Username harus diisi!',
            'nama_user.min' => 'Username minimal 3 karakter!',
            'nama_user.unique' => 'Username sudah digunakan!',
            'sandi.required' => 'Password harus diisi!',
            'sandi.min' => 'Password minimal 6 karakter!',
            'confirm_sandi.required' => 'Konfirmasi password harus diisi!',
            'confirm_sandi.same' => 'Password dan konfirmasi password tidak sama!',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($request->only('nama_user'));
        }

        User::create([
            'nama_user' => trim($request->nama_user),
            'password' => Hash::make($request->sandi),
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    /**
     * Proses logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
