@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-5 reveal">
        <div>
            <h2 class="fw-bold mb-1">Administrative Overview</h2>
            <p class="text-muted">Welcome back, administrator. Here's what's happening today.</p>
        </div>
        <a href="{{ route('admin.doctors.create') }}" class="btn btn-premium">
            <i class="fas fa-plus me-2"></i> Add New Doctor
        </a>
    </div>

    <div class="row g-4">
        <div class="col-md-3 reveal" style="animation-delay: 0.1s">
            <div class="glass-card text-center">
                <div class="bg-primary text-white rounded-circle p-3 d-inline-block mb-3 shadow">
                    <i class="fas fa-user-md fa-2x"></i>
                </div>
                <h5 class="text-muted small text-uppercase fw-bold">Total Doctors</h5>
                <h2 class="fw-bold mb-0 text-primary">{{ $totalDoctors ?? 0 }}</h2>
            </div>
        </div>
        <div class="col-md-3 reveal" style="animation-delay: 0.2s">
            <div class="glass-card text-center">
                <div class="bg-success text-white rounded-circle p-3 d-inline-block mb-3 shadow">
                    <i class="fas fa-user-injured fa-2x"></i>
                </div>
                <h5 class="text-muted small text-uppercase fw-bold">Total Patients</h5>
                <h2 class="fw-bold mb-0 text-success">{{ $totalPatients ?? 0 }}</h2>
            </div>
        </div>
        <div class="col-md-3 reveal" style="animation-delay: 0.3s">
            <div class="glass-card text-center">
                <div class="bg-info text-white rounded-circle p-3 d-inline-block mb-3 shadow">
                    <i class="fas fa-calendar-check fa-2x"></i>
                </div>
                <h5 class="text-muted small text-uppercase fw-bold">Appointments</h5>
                <h2 class="fw-bold mb-0 text-info">{{ $totalAppointments ?? 0 }}</h2>
            </div>
        </div>
        <div class="col-md-3 reveal" style="animation-delay: 0.4s">
            <div class="glass-card text-center">
                <div class="bg-warning text-white rounded-circle p-3 d-inline-block mb-3 shadow">
                    <i class="fas fa-users fa-2x"></i>
                </div>
                <h5 class="text-muted small text-uppercase fw-bold">Total Users</h5>
                <h2 class="fw-bold mb-0 text-warning">{{ $totalUsers ?? 0 }}</h2>
            </div>
        </div>
    </div>

    <div class="row mt-5 g-4 reveal" style="animation-delay: 0.5s">
        <div class="col-lg-8">
            <div class="glass-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Recent Activity</h5>
                    <a href="#" class="text-primary text-decoration-none small">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>System Event</th>
                                <th>Department</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><i class="fas fa-circle text-success me-2 small"></i> New User Registered</td>
                                <td>Internal</td>
                                <td>2 mins ago</td>
                                <td><span class="badge bg-success-soft text-success">Completed</span></td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-circle text-primary me-2 small"></i> Appointment Booked</td>
                                <td>Cardiology</td>
                                <td>15 mins ago</td>
                                <td><span class="badge bg-primary-soft text-primary">Pending</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
                <h5 class="fw-bold mb-4">Quick Actions</h5>
                <div class="d-grid gap-3">
                    <button class="btn btn-premium-outline text-start">
                        <i class="fas fa-file-medical me-2 text-primary"></i> Generate Monthly Report
                    </button>
                    <button class="btn btn-premium-outline text-start">
                        <i class="fas fa-cog me-2 text-primary"></i> System Configuration
                    </button>
                    <button class="btn btn-premium-outline text-start">
                        <i class="fas fa-shield-alt me-2 text-primary"></i> Security Logs
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-success-soft { background: rgba(16, 185, 129, 0.1); }
    .bg-primary-soft { background: rgba(37, 99, 235, 0.1); }
</style>
@endsection
