@extends('layouts.app')

@section('title', 'Doctor Dashboard')
@section('page_title', 'Doctor Clinical Workspace')
@section('breadcrumb', 'Dr. ' . $doctor->user->name . ' / Dashboard')

@section('content')
<!-- Welcome Banner & Quick Actions -->
<div class="card card-custom mb-4 border-0 text-white" style="background: linear-gradient(135deg, #101D35 0%, #1A2E56 60%, #0EA5A4 120%);">
    <div class="card-body-custom p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-teal text-white mb-2"><i class="bi bi-patch-check-fill me-1"></i> Verified Practitioner</span>
                <h3 class="fw-bold mb-1">Welcome back, Dr. {{ $doctor->user->name }}</h3>
                <p class="text-white-50 mb-0 small">
                    {{ $doctor->qualification }} &bull; {{ $doctor->specialization }} ({{ $doctor->department }}) &bull; Council Reg: <code>{{ $doctor->medical_registration_number }}</code>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('doctor.prescriptions.create') }}" class="btn btn-teal-custom shadow">
                    <i class="bi bi-plus-circle me-1"></i> Issue New Prescription
                </a>
                <a href="{{ route('doctor.appointments.requests') }}" class="btn btn-warning fw-semibold shadow">
                    <i class="bi bi-inbox me-1"></i> Review Requests @if($pendingRequestsCount > 0) <span class="badge bg-danger ms-1">{{ $pendingRequestsCount }}</span> @endif
                </a>
            </div>
        </div>
    </div>
</div>

<!-- 6 Metric Cards -->
<div class="row g-3 mb-4">
    <!-- Total Assigned Patients -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="stat-card primary">
            <div class="stat-content">
                <div class="stat-label">Assigned Patients</div>
                <h3 class="stat-number">{{ $totalAssignedPatients }}</h3>
                <span class="stat-badge text-primary"><i class="bi bi-people"></i> Under Care</span>
            </div>
        </div>
    </div>

    <!-- Today's Appointments -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="stat-card teal">
            <div class="stat-content">
                <div class="stat-label">Today's Visits</div>
                <h3 class="stat-number text-teal">{{ $todayAppointmentsCount }}</h3>
                <span class="stat-badge text-teal"><i class="bi bi-calendar2-day"></i> Scheduled</span>
            </div>
        </div>
    </div>

    <!-- Pending Requests -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="stat-card warning">
            <div class="stat-content">
                <div class="stat-label">Pending Requests</div>
                <h3 class="stat-number text-warning">{{ $pendingRequestsCount }}</h3>
                <span class="stat-badge text-warning"><i class="bi bi-clock"></i> Action Needed</span>
            </div>
        </div>
    </div>

    <!-- Accepted Appointments -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="stat-card primary">
            <div class="stat-content">
                <div class="stat-label">Confirmed Visits</div>
                <h3 class="stat-number">{{ $acceptedAppointmentsCount }}</h3>
                <span class="stat-badge text-muted"><i class="bi bi-check2-circle"></i> Upcoming</span>
            </div>
        </div>
    </div>

    <!-- Total Prescriptions -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="stat-card success">
            <div class="stat-content">
                <div class="stat-label">Total Prescriptions</div>
                <h3 class="stat-number text-success">{{ $totalPrescriptionsCount }}</h3>
                <span class="stat-badge text-success"><i class="bi bi-file-medical"></i> Issued Rx</span>
            </div>
        </div>
    </div>

    <!-- Upcoming Follow-ups -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="stat-card primary">
            <div class="stat-content">
                <div class="stat-label">Active Follow-ups</div>
                <h3 class="stat-number">{{ $upcomingFollowUpsCount }}</h3>
                <span class="stat-badge text-primary"><i class="bi bi-arrow-repeat"></i> Scheduled</span>
            </div>
        </div>
    </div>
</div>

<!-- Today's Schedule & Pending Requests Row -->
<div class="row g-4 mb-4">
    <!-- Today's Appointments List -->
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-calendar-day text-teal"></i> Today's Consultation Schedule ({{ date('M d, Y') }})</h5>
                <a href="{{ route('doctor.appointments.my') }}" class="btn btn-sm btn-outline-custom">All Appointments</a>
            </div>
            <div class="card-body-custom p-0">
                @if($todayAppointments->isEmpty())
                    <div class="text-center py-5 text-muted small">
                        <i class="bi bi-calendar-check fs-2 text-secondary d-block mb-2"></i>
                        No appointments scheduled for today.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Time</th>
                                    <th>Patient</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($todayAppointments as $appt)
                                    <tr>
                                        <td class="fw-bold text-primary">{{ $appt->appointment_time }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $appt->patient->full_name }}</div>
                                            <small class="text-muted">{{ $appt->patient->patient_reference }}</small>
                                        </td>
                                        <td>{{ Str::limit($appt->reason, 30) }}</td>
                                        <td>{!! $appt->status_badge !!}</td>
                                        <td class="text-end">
                                            @if($appt->status === 'accepted')
                                                <a href="{{ route('doctor.prescriptions.create', ['appointment_id' => $appt->id, 'patient_id' => $appt->patient_id]) }}" class="btn btn-sm btn-teal-custom py-1 px-2" title="Consult & Issue Rx">
                                                    <i class="bi bi-plus-circle me-1"></i> Issue Rx
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Pending Appointment Requests Queue -->
    <div class="col-lg-5">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-inbox-fill text-warning"></i> Pending Requests</h5>
                <a href="{{ route('doctor.appointments.requests') }}" class="btn btn-sm btn-outline-warning">View All</a>
            </div>
            <div class="card-body-custom p-0">
                @if($pendingRequests->isEmpty())
                    <div class="text-center py-5 text-muted small">
                        <i class="bi bi-check-circle text-success fs-2 d-block mb-2"></i>
                        No pending requests in your queue.
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($pendingRequests as $req)
                            <div class="list-group-item p-3">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div>
                                        <span class="fw-bold">{{ $req->patient->full_name }}</span>
                                        <span class="badge bg-light text-muted border ms-1">{{ $req->patient->patient_reference }}</span>
                                    </div>
                                    <small class="text-primary fw-semibold">{{ $req->appointment_date->format('M d') }} at {{ $req->appointment_time }}</small>
                                </div>
                                <p class="text-muted small mb-2">{{ Str::limit($req->reason, 45) }}</p>
                                <div class="d-flex gap-2">
                                    <form action="{{ route('doctor.appointments.accept', $req->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success py-1 px-2">Accept</button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" data-bs-toggle="modal" data-bs-target="#declineModal{{ $req->id }}">Decline</button>
                                </div>

                                <!-- Decline Reason Modal -->
                                <div class="modal fade" id="declineModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('doctor.appointments.reject', $req->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title h6 fw-bold text-danger">Decline Appointment Request</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="small text-muted mb-2">Please provide a reason to notify patient {{ $req->patient->full_name }}:</p>
                                                    <textarea name="reason" class="form-control" rows="2" placeholder="e.g. Doctor in surgery during requested time slot." required></textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-sm btn-danger">Decline Request</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Prescription Trend & Upcoming Follow-ups Row -->
<div class="row g-4 mb-4">
    <!-- Monthly Prescription Chart -->
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-graph-up-arrow text-primary"></i> Monthly Prescriptions Trend</h5>
                <span class="badge bg-light text-muted border">Personal Activity</span>
            </div>
            <div class="card-body-custom">
                <canvas id="doctorPrescriptionChart" height="230"></canvas>
            </div>
        </div>
    </div>

    <!-- Upcoming Follow-up Schedule -->
    <div class="col-lg-5">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-clock-history text-teal"></i> Upcoming Follow-ups</h5>
                <a href="{{ route('doctor.follow-ups.index') }}" class="btn btn-sm btn-outline-custom">View All</a>
            </div>
            <div class="card-body-custom p-0">
                @if($upcomingFollowUps->isEmpty())
                    <div class="text-center py-5 text-muted small">No upcoming patient follow-ups.</div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($upcomingFollowUps as $fu)
                            <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold">{{ $fu->patient->full_name }}</div>
                                    <small class="text-muted">Follow-up: <strong>{{ $fu->follow_up_date->format('M d, Y') }}</strong> ({{ $fu->follow_up_date->diffForHumans() }})</small>
                                </div>
                                <div>
                                    {!! $fu->status_badge !!}
                                    <a href="{{ route('doctor.prescriptions.show', $fu->prescription_id) }}" class="btn btn-sm btn-outline-primary ms-1 py-1 px-2" title="View Rx">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Hospital Medical Categories -->
<div class="card card-custom">
    <div class="card-header-custom">
        <h5><i class="bi bi-grid-fill text-primary"></i> Hospital Medical Categories ({{ $categories->count() }})</h5>
        <a href="{{ route('doctor.categories.index') }}" class="btn btn-sm btn-outline-custom">View All Categories</a>
    </div>
    <div class="card-body-custom">
        <div class="row g-2">
            @foreach($categories as $cat)
                @php
                    $isCurrent = $doctor->category_id === $cat->id || strcasecmp($doctor->specialization, $cat->name) === 0;
                @endphp
                <div class="col-xl-3 col-md-4 col-sm-6">
                    <div class="p-3 border rounded h-100 {{ $isCurrent ? 'bg-primary-subtle border-primary' : 'bg-light' }}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold {{ $isCurrent ? 'text-primary' : 'text-dark' }}">
                                <i class="bi {{ $cat->icon ?: 'bi-heart-pulse' }} me-1"></i>{{ $cat->name }}
                            </span>
                            <span class="badge {{ $isCurrent ? 'bg-primary' : 'bg-white text-dark border' }}">
                                {{ $isCurrent ? 'Yours' : $cat->approved_doctors_count . ' Docs' }}
                            </span>
                        </div>
                        <small class="text-muted d-block">{{ $cat->department }}</small>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('doctorPrescriptionChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($months) !!},
                datasets: [{
                    label: 'Prescriptions Issued',
                    data: {!! json_encode($monthlyPrescriptionCounts) !!},
                    borderColor: '#0EA5A4',
                    backgroundColor: 'rgba(14, 165, 164, 0.12)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }
});
</script>
@endpush
