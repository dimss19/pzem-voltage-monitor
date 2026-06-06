@extends('layouts.app')

@section('title', 'Register - PZEM-004T Energy Monitor')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
@endsection

@section('content')
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <img src="{{ asset('assets/icon/lightning.svg') }}" alt="Logo" class="auth-logo">
                <h1>Daftar Akun</h1>
                <p>Energy Monitor System</p>
            </div>

            <!-- Menampilkan Validation Errors -->
            @if ($errors->any())
            <div class="alert alert-error">
                <img src="{{ asset('assets/icon/alert.svg') }}" alt="Error" class="alert-icon">
                <ul style="margin: 0; padding-left: 15px; text-align: left; font-size: 13px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="auth-form">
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
                        placeholder="Minimal 3 karakter"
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
                        placeholder="Minimal 6 karakter"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <div class="form-group">
                    <label for="confirm_sandi">
                        <img src="{{ asset('assets/icon/lock.svg') }}" alt="Confirm Password" class="label-icon">
                        Konfirmasi Password
                    </label>
                    <input 
                        type="password" 
                        id="confirm_sandi" 
                        name="confirm_sandi" 
                        placeholder="Masukkan password lagi"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    <img src="{{ asset('assets/icon/user-plus.svg') }}" alt="Register" class="btn-icon">
                    Daftar
                </button>
            </form>

            <div class="auth-footer">
                <p>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
            </div>
        </div>

        <div class="auth-background">
            <div class="circle circle-1"></div>
            <div class="circle circle-2"></div>
            <div class="circle circle-3"></div>
        </div>
    </div>
@endsection
