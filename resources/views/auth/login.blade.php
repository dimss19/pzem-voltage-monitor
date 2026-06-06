@extends('layouts.app')

@section('title', 'Login - PZEM-004T Energy Monitor')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
@endsection

@section('content')
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <img src="{{ asset('assets/icon/lightning.svg') }}" alt="Logo" class="auth-logo">
                <h1>LOGIN</h1>
                <p>Energy Monitor System</p>
            </div>

            <!-- Menampilkan Error jika Autentikasi Gagal -->
            @if ($errors->has('error'))
            <div class="alert alert-error">
                <img src="{{ asset('assets/icon/alert.svg') }}" alt="Error" class="alert-icon">
                {{ $errors->first('error') }}
            </div>
            @endif

            <!-- Menampilkan Success jika baru Registrasi -->
            @if (session('success'))
            <div class="alert alert-success">
                <img src="{{ asset('assets/icon/check.svg') }}" alt="Success" class="alert-icon">
                {{ session('success') }}
            </div>
            @endif

            <!-- Validasi Input Dasar -->
            @if ($errors->any() && !$errors->has('error'))
            <div class="alert alert-error">
                <img src="{{ asset('assets/icon/alert.svg') }}" alt="Error" class="alert-icon">
                <ul style="margin: 0; padding-left: 15px; text-align: left; font-size: 13px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf
                <div class="form-group">
                    <label for="nama_user">
                        <img src="{{ asset('assets/icon/user.svg') }}" alt="User" class="label-icon">
                        Username
                    </label>
                    <input 
                        type="text" 
                        id="nama_user" 
                        name="nama_user" 
                        placeholder="Masukkan username"
                        required
                        autocomplete="username"
                        value="{{ old('nama_user') }}"
                    >
                </div>

                <div class="form-group">
                    <label for="sandi">
                        <img src="{{ asset('assets/icon/lock.svg') }}" alt="Password" class="label-icon">
                        Password
                    </label>
                    <input 
                        type="password" 
                        id="sandi" 
                        name="sandi" 
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    <img src="{{ asset('assets/icon/login.svg') }}" alt="Login" class="btn-icon">
                    Login
                </button>
            </form>

            <div class="auth-footer">
                <p>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
            </div>
        </div>

        <div class="auth-background">
            <div class="circle circle-1"></div>
            <div class="circle circle-2"></div>
            <div class="circle circle-3"></div>
        </div>
    </div>
@endsection
