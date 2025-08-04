@extends('app')

@section('title', 'Register')

@section('content')
<div class="register-container">
    <div class="register-card" style="animation: fadeInUp 0.8s ease;">
        <div class="register-header">
            <h2 class="register-title">
                <span class="register-icon">📝</span>
                Daftar Akun
            </h2>
            <p class="register-subtitle">Buat akun baru untuk memulai berbelanja</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Terdapat kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <div style="position: relative;">
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        id="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        minlength="2"
                    >
                    <i class="fas fa-user input-icon"></i>
                </div>
                @error('name')
                    <div class="text-danger mt-1" style="font-size: 0.875rem;">
                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <div style="position: relative;">
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        id="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="Masukkan alamat email"
                        autocomplete="email"
                    >
                    <i class="fas fa-envelope input-icon"></i>
                </div>
                @error('email')
                    <div class="text-danger mt-1" style="font-size: 0.875rem;">
                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div style="position: relative;">
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        id="password"
                        required
                        placeholder="Masukkan password"
                        autocomplete="new-password"
                        minlength="8"
                    >
                    <i class="fas fa-lock input-icon"></i>
                </div>
                <div class="password-strength" id="passwordStrength">
                    <div class="strength-meter">
                        <div class="strength-fill"></div>
                    </div>
                    <div class="strength-text mt-1"></div>
                </div>
                @error('password')
                    <div class="text-danger mt-1" style="font-size: 0.875rem;">
                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <div style="position: relative;">
                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        id="password_confirmation"
                        required
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                    >
                    <i class="fas fa-lock input-icon"></i>
                </div>
                <div class="password-match" id="passwordMatch"></div>
                @error('password_confirmation')
                    <div class="text-danger mt-1" style="font-size: 0.875rem;">
                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn-register" id="registerBtn">
                <span class="btn-text">Daftar Sekarang</span>
            </button>

            <div class="login-link">
                <a href="{{ route('login') }}">
                    <i class="fas fa-sign-in-alt me-1"></i>
                    Sudah punya akun? Login
                </a>
            </div>
        </form>
    </div>
</div>
<link rel="stylesheet" href="{{asset('css/auth/register.css')}}">
<script src="{{ asset('js/auth/register.js') }}"></script>
@endsection
