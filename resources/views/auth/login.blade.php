@extends('layouts.app')

@section('content')
<div class="auth-wrapper" style="margin-top: -80px;">
    <div class="auth-overlay">
        <div class="auth-card reveal">
            <div class="text-center mb-5">
                <a class="navbar-brand justify-content-center mb-3" href="{{ url('/') }}">
                    <i class="fas fa-hand-holding-medical"></i>
                    <span>LUMINA<span>HEALTH</span></span>
                </a>
                <h4 class="fw-bold">Welcome Back</h4>
                <p class="text-muted">Login to access your medical dashboard</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-semibold">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0"><i class="fas fa-envelope text-primary"></i></span>
                        <input type="email" name="email" class="form-control border-start-0" placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                    </div>
                    @error('email') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0"><i class="fas fa-lock text-primary"></i></span>
                        <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="mb-4 d-flex justify-content-between">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label small" for="remember">Remember me</label>
                    </div>
                    <a href="#" class="small text-primary text-decoration-none">Forgot Password?</a>
                </div>

                <button type="submit" class="btn btn-premium w-100 py-3 mb-4">
                    Sign In <i class="fas fa-arrow-right ms-2"></i>
                </button>

                <div class="text-center">
                    <p class="small text-muted mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Create Account</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
