@extends('layouts.auth')

@section('title', 'Login Admin')

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <div class="text-center mb-4">
                <span class="brand-mark mx-auto mb-3" style="width:56px;height:56px;font-size:1.6rem;border-radius:16px;">
                    <i class="bi bi-shield-lock-fill"></i>
                </span>
                <h3 class="fw-bold mb-1">Login Admin</h3>
                <p class="text-muted mb-0">Masuk untuk mengelola data produk UMKM.</p>
            </div>

            @if (session('error'))
                <div class="alert alert-danger border-0 py-2" style="border-radius: 12px;">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                </div>
            @endif
            @if (session('success'))
                <div class="alert alert-success border-0 py-2" style="border-radius: 12px;">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" id="username" name="username"
                               class="form-control @error('username') is-invalid @enderror"
                               value="{{ old('username') }}" placeholder="Masukkan username"
                               autocomplete="username" autofocus>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password" autocomplete="current-password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label text-muted" for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-gradient w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('home') }}" class="text-muted small"><i class="bi bi-arrow-left me-1"></i> Kembali ke beranda</a>
            </div>
        </div>
    </div>
@endsection
