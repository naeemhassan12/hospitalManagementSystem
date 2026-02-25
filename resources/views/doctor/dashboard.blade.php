@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-5 reveal">
        <div>
            <h2 class="fw-bold mb-1">Doctor Portal</h2>
            <p class="text-muted">Manage your patient schedule and consultations.</p>
        </div>
        <div class="d-flex gap-2">
            <div class="glass-card py-2 px-3 border-0 shadow-sm d-flex align-items-center gap-2">
                <i class="fas fa-calendar-day text-primary"></i>
                <span class="fw-bold text-dark">{{ now()->format('M d, Y') }}</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Quick Stats -->
        <div class="col-md-4 reveal" style="animation-delay: 0.1s">
            <div class="glass-card text-center py-4">
                <h6 class="text-muted small text-uppercase fw-bold mb-3">Pending Approval</h6>
                <h2 class="fw-bold mb-0 text-warning">{{ $appointments->where('status', 'pending')->count() }}</h2>
            </div>
        </div>
        <div class="col-md-4 reveal" style="animation-delay: 0.2s">
            <div class="glass-card text-center py-4">
                <h6 class="text-muted small text-uppercase fw-bold mb-3">Today's Sessions</h6>
                <h2 class="fw-bold mb-0 text-primary">{{ $appointments->where('status', 'confirmed')->count() }}</h2>
            </div>
        </div>
        <div class="col-md-4 reveal" style="animation-delay: 0.3s">
            <div class="glass-card text-center py-4">
                <h6 class="text-muted small text-uppercase fw-bold mb-3">Total Consultations</h6>
                <h2 class="fw-bold mb-0 text-success">{{ $appointments->count() }}</h2>
            </div>
        </div>

        <!-- Appointment Table -->
        <div class="col-12 mt-4 reveal" style="animation-delay: 0.4s">
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-4">Upcoming Appointments</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Patient Details</th>
                                <th>Schedule</th>
                                <th>Reason / Notes</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($appointments as $app)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary-soft rounded-circle p-2 me-3" style="background: rgba(37, 99, 235, 0.1)">
                                            <i class="fas fa-user-injured text-primary"></i>
                                        </div>
                                        <div>
                                            <p class="mb-0 fw-bold">{{ $app->patient->user->name ?? 'Patient' }}</p>
                                            <small class="text-muted text-uppercase" style="font-size: 0.65rem">ID: #{{ $app->patient->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="mb-0 fw-medium">{{ $app->appointment_date ? $app->appointment_date->format('M d, Y') : 'TBD' }}</p>
                                    <small class="text-muted">{{ $app->appointment_date ? $app->appointment_date->format('H:i A') : '' }}</small>
                                </td>
                                <td>
                                    <p class="mb-0 small text-truncate" style="max-width: 200px;">{{ $app->notes ?: 'No notes provided' }}</p>
                                </td>
                                <td>
                                    @php
                                        $badgeClass = match($app->status) {
                                            'pending' => 'bg-warning-soft text-warning',
                                            'confirmed' => 'bg-success-soft text-success',
                                            'cancelled' => 'bg-danger-soft text-danger',
                                            default => 'bg-secondary-soft text-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }} px-3 py-2">
                                        {{ ucfirst($app->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @if($app->status == 'pending')
                                    <div class="btn-group shadow-sm">
                                        <button class="btn btn-sm btn-success update-status" data-id="{{ $app->id }}" data-status="confirmed">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger update-status" data-id="{{ $app->id }}" data-status="cancelled">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    @else
                                    <button class="btn btn-sm btn-premium-outline">View Details</button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="opacity-25 mb-3">
                                        <i class="fas fa-clipboard-list fa-4x"></i>
                                    </div>
                                    <p class="text-muted">No appointments found.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-warning-soft { background: rgba(245, 158, 11, 0.1); }
    .bg-success-soft { background: rgba(16, 185, 129, 0.1); }
    .bg-danger-soft { background: rgba(239, 68, 68, 0.1); }
    .bg-secondary-soft { background: rgba(107, 114, 128, 0.1); }
    .bg-primary-soft { background: rgba(37, 99, 235, 0.1); }
</style>

@section('scripts')
<script>
$('.update-status').click(function() {
    var id = $(this).data('id');
    var status = $(this).data('status');
    var btn = $(this);
    
    $.ajax({
        url: "/appointments/" + id + "/status",
        method: "POST",
        data: { status: status },
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: 'Appointment status has been updated.',
                showConfirmButton: false,
                timer: 1000
            }).then(() => location.reload());
        }
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
@endsection
