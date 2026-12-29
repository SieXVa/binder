@extends('layouts.V_auth')

@section('title', 'Register')

@section('content')
    <h2 class="login-title">Register</h2>
    <p class="login-subtitle">Buat akun Binder baru</p>

    <form action="{{ route('register') }}" method="POST" novalidate>
        @csrf
        <div class="login-form-group">
            <label class="login-form-label">Daftar sebagai</label>
            <div class="d-flex gap-2">
                <label class="binder-role-option flex-fill">
                    <input class="form-check-input-custom" type="radio" name="role" id="roleUmkm" value="umkm" @checked(old('role') === 'umkm')>
                    <i class="bi bi-shop"></i> UMKM
                </label>
                <label class="binder-role-option flex-fill">
                    <input class="form-check-input-custom" type="radio" name="role" id="roleInvestor" value="investor" @checked(old('role') === 'investor')>
                    <i class="bi bi-cash-coin"></i> Investor
                </label>
            </div>
            @error('role')
                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="login-form-group">
            <label for="name" class="login-form-label">Nama</label>
            <div class="login-input-group">
                <i class="bi bi-person input-icon"></i>
                <input type="text" id="name" name="name" class="login-input @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" placeholder="Nama lengkap" required>
            </div>
            @error('name')
                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="login-form-group">
            <label for="email" class="login-form-label">Email Address</label>
            <div class="login-input-group">
                <i class="bi bi-envelope input-icon"></i>
                <input type="email" id="email" name="email" class="login-input @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" placeholder="nama@email.com" required>
            </div>
            @error('email')
                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="login-form-group">
            <label for="password" class="login-form-label">Password</label>
            <div class="login-input-group">
                <i class="bi bi-shield-lock input-icon"></i>
                <input type="password" id="password" name="password" class="login-input login-input-password @error('password') is-invalid @enderror"
                    placeholder="••••••••" required>
                <button type="button" class="password-toggle-btn" id="toggle-password" aria-label="Show password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="login-form-group">
            <label for="password_confirmation" class="login-form-label">Konfirmasi Password</label>
            <div class="login-input-group">
                <i class="bi bi-shield-check input-icon"></i>
                <input type="password" id="password_confirmation" name="password_confirmation" class="login-input" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" class="btn-login">
            <span>Daftar Sekarang</span>
            <i class="bi bi-arrow-right"></i>
        </button>
    </form>

    <p class="login-footer-text mt-4">
        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
    </p>
@endsection
