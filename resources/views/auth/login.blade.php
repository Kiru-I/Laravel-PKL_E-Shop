@extends('app')

@section('title', 'Login')

@section('content')
<div class="login-container">
    <div class="login-card" style="animation: fadeInUp 0.8s ease;">
        <div class="login-header">
            <h2 class="login-title">
                <span class="login-icon">🔐</span>
                Login
            </h2>
            <p class="login-subtitle">Welcome back! Please sign in to your account</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <div style="position: relative;">
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        id="email"
                        required
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        autocomplete="off"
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
                        placeholder="Enter your password"
                        autocomplete="current-password"
                    >
                    <i class="fas fa-lock input-icon"></i>
                </div>
                @error('password')
                    <div class="text-danger mt-1" style="font-size: 0.875rem;">
                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn-login" id="loginBtn">
                <span class="btn-text">Sign In</span>
            </button>

            <div class="register-link">
                <a href="{{ route('register') }}">
                    <i class="fas fa-user-plus me-1"></i>
                    Belum punya akun? Daftar
                </a>
            </div>
        </form>
    </div>
</div>

<script src="{{asset('js/auth/login.js')}}"></script>
<link rel="stylesheet" href="{{asset('css/auth/login.css')}}">
@endsection
