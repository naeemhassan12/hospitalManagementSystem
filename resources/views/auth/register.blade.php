@extends('layouts.app')

@section('content')
<div class="auth-wrapper" style="margin-top: -80px;">
    <div class="auth-overlay">
        <div class="auth-card reveal" style="max-width: 500px;">
            <div class="text-center mb-5">
                <a class="navbar-brand justify-content-center mb-3" href="{{ url('/') }}">
                    <i class="fas fa-hand-holding-medical"></i>
                    <span>LUMINA<span>HEALTH</span></span>
                </a>
                <h4 class="fw-bold">Create Account</h4>
                <p class="text-muted">Join our community for better health</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-semibold">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0"><i class="fas fa-user text-primary"></i></span>
                        <input type="text" name="name" class="form-control border-start-0" placeholder="John Doe" value="{{ old('name') }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0"><i class="fas fa-envelope text-primary"></i></span>
                        <input type="email" name="email" class="form-control border-start-0" placeholder="name@example.com" value="{{ old('email') }}" required>
                    </div>
                    @error('email') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0"><i class="fas fa-lock text-primary"></i></span>
                            <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Confirm</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0"><i class="fas fa-lock text-primary"></i></span>
                            <input type="password" name="password_confirmation" class="form-control border-start-0" placeholder="••••••••" required>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="terms" required>
                        <label class="form-check-label small" for="terms">
                            I agree to the <a href="#" class="text-primary text-decoration-none">Terms & Conditions</a>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-premium w-100 py-3 mb-4">
                    Register Now <i class="fas fa-user-plus ms-2"></i>
                </button>

                <div class="text-center">
                    <p class="small text-muted mb-0">Already have an account? <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none">Sign In</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
