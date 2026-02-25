@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-4 reveal">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-premium-outline me-3">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="fw-bold mb-0">Add New Doctor</h2>
            </div>

            <div class="glass-card reveal">
                <form action="{{ route('admin.doctors.store') }}" method="POST">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Doctor Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent"><i class="fas fa-user text-primary"></i></span>
                                <input type="text" name="name" class="form-control" placeholder="Dr. Jane Smith" value="{{ old('name') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent"><i class="fas fa-envelope text-primary"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="doctor@lumina.com" value="{{ old('email') }}" required>
                            </div>
                            @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent"><i class="fas fa-lock text-primary"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent"><i class="fas fa-lock text-primary"></i></span>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Medical Specialization</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent"><i class="fas fa-stethoscope text-primary"></i></span>
                                <input type="text" name="specialization" class="form-control" placeholder="e.g. Cardiologist, Neurologist" value="{{ old('specialization') }}" required>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Short Bio / Background</label>
                            <textarea name="bio" class="form-control" rows="4" placeholder="Brief professional background of the doctor...">{{ old('bio') }}</textarea>
                        </div>

                        <div class="col-12 mt-5">
                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-premium px-5 py-3">
                                    Register Doctor <i class="fas fa-save ms-2"></i>
                                </button>
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-premium-outline px-5 py-3">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
