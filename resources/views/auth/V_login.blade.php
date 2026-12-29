@extends('layouts.V_auth')

@section('title', 'Login')

@section('content')
    <h2 class="login-title">Login</h2>
    <p class="login-subtitle">Masuk ke akun Binder Anda</p>

    <form action="{{ route('login') }}" method="POST" id="loginForm" novalidate>
        @csrf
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

        <button type="submit" class="btn-login" id="btn-submit">
            <span>Masuk</span>
            <i class="bi bi-arrow-right"></i>
        </button>
    </form>

    <p class="login-footer-text mt-4">
        Belum punya akun? <a href="{{ route('register') }}" id="link-register">Register Now</a>
    </p>
@endsection
