@extends('layouts.V_app')

@section('title', 'Register')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 p-md-5">
                            <div class="text-center mb-4">
                                <div class="hero-gradient text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                                    <i class="bi bi-person-plus-fill fs-3"></i>
                                </div>
                                <h3 class="fw-bold text-primary">Register</h3>
                                <p class="text-muted mb-0">Buat akun Binder baru</p>
                            </div>

                            <form action="{{ route('register') }}" method="POST" novalidate>
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-primary">Daftar sebagai</label>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <div class="form-check bg-primary-subtle rounded-3 p-3 m-0 @if(old('role') === 'umkm') border border-primary @endif">
                                                <input class="form-check-input" type="radio" name="role" id="roleUmkm" value="umkm" @checked(old('role') === 'umkm')>
                                                <label class="form-check-label fw-semibold text-primary" for="roleUmkm">
                                                    <i class="bi bi-shop me-1"></i>UMKM
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-check bg-primary-subtle rounded-3 p-3 m-0 @if(old('role') === 'investor') border border-primary @endif">
                                                <input class="form-check-input" type="radio" name="role" id="roleInvestor" value="investor" @checked(old('role') === 'investor')>
                                                <label class="form-check-label fw-semibold text-primary" for="roleInvestor">
                                                    <i class="bi bi-cash-coin me-1"></i>Investor
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    @error('role')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold text-primary">Nama</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold text-primary">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold text-primary">Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="password_confirmation" class="form-label fw-semibold text-primary">Konfirmasi Password</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Daftar Sekarang</button>
                            </form>

                            <p class="text-center text-muted mt-4 mb-0">
                                Sudah punya akun? <a href="{{ route('login') }}" class="text-primary fw-semibold">Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
