@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row g-4">
        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <div class="glass-card reveal mb-4">
                <div class="text-center mb-4">
                    <div class="bg-primary-soft rounded-circle p-4 d-inline-block mb-3" style="background: rgba(37, 99, 235, 0.1)">
                        <i class="fas fa-user-circle fa-4x text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-0">{{ Auth::user()->name }}</h4>
                    <p class="text-muted small">Patient ID: #PAT-{{ Auth::user()->id }}</p>
                </div>
                <hr class="opacity-10">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Status</span>
                    <span class="badge bg-success">Active</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Last Visit</span>
                    <span class="text-dark fw-medium">Not recorded</span>
                </div>
            </div>

            <div class="glass-card reveal" style="animation-delay: 0.1s">
                <h5 class="fw-bold mb-4">Book Appointment</h5>
                <form id="bookAppointmentForm">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Select Specialist</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent"><i class="fas fa-user-md text-primary"></i></span>
                            <select name="doctor_id" class="form-select" required>
                                <option value="">-- Choose Doctor --</option>
                                @foreach($doctors as $doc)
                                    <option value="{{ $doc->id }}">
                                        {{ $doc->user->name ?? 'Dr.' }} ({{ $doc->specialization }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Preferred Date & Time</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent"><i class="fas fa-calendar-alt text-primary"></i></span>
                            <input type="datetime-local" name="appointment_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase">Chief Complaint / Notes</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Briefly describe your health concern..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-premium w-100 py-3">
                        Confirm Booking <i class="fas fa-check-circle ms-2"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="glass-card reveal h-100" style="animation-delay: 0.2s">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Upcoming Appointments</h5>
                    <button class="btn btn-sm btn-premium-outline">History</button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Specialist</th>
                                <th>Schedule</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($appointments as $app)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary-soft rounded-circle p-2 me-3" style="background: rgba(37, 99, 235, 0.1)">
                                            <i class="fas fa-user-md text-primary"></i>
                                        </div>
                                        <div>
                                            <p class="mb-0 fw-bold">{{ $app->doctor->user->name ?? 'Specialist' }}</p>
                                            <small class="text-muted">{{ $app->doctor->specialization ?? 'General' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="mb-0 fw-medium">{{ $app->appointment_date ? $app->appointment_date->format('M d, Y') : 'TBD' }}</p>
                                    <small class="text-muted">{{ $app->appointment_date ? $app->appointment_date->format('H:i A') : '' }}</small>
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
                                <td>
                                    <button class="btn btn-link link-danger p-0"><i class="fas fa-times-circle"></i></button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="opacity-25 mb-3">
                                        <i class="fas fa-calendar-times fa-4x"></i>
                                    </div>
                                    <p class="text-muted">No appointments scheduled.</p>
                                    <a href="#bookAppointmentForm" class="btn btn-sm btn-premium">Book Now</a>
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
</style>

@section('scripts')
<script>
$('#bookAppointmentForm').submit(function(e) {
    e.preventDefault();
    const btn = $(this).find('button[type="submit"]');
    const originalText = btn.html();
    
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Processing...');

    $.ajax({
        url: "{{ route('appointments.store') }}",
        method: "POST",
        data: $(this).serialize(),
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: response.success,
                showConfirmButton: false,
                timer: 1500
            }).then(() => location.reload());
        },
        error: function(xhr) {
            btn.prop('disabled', false).html(originalText);
            alert('Error: ' + (xhr.responseJSON.message || 'Could not book appointment'));
        }
    });
});
</script>
<!-- Add SweetAlert2 for better UX -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
@endsection
