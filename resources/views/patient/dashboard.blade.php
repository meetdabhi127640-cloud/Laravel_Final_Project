@extends('layouts.app')

@section('title', 'Patient Dashboard')
@section('page_title', 'My Health Portal')
@section('breadcrumb', $patient->full_name . ' / Dashboard')

@section('content')
<!-- Welcome Banner -->
<div class="card card-custom mb-4 border-0 text-white" style="background: linear-gradient(135deg, #101D35 0%, #1E3A8A 60%, #2563EB 120%);">
    <div class="card-body-custom p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary-light text-primary mb-2 fw-semibold px-3 py-1">
                    <i class="bi bi-shield-check me-1"></i> Patient Reference: {{ $patient->patient_reference }}
                </span>
                <h3 class="fw-bold mb-1">Welcome, {{ $patient->full_name }}</h3>
                <p class="text-white-50 mb-0 small">
                    Manage your clinical appointments, access verified digital prescriptions, and view follow-up consultation reminders
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary-custom shadow">
                    <i class="bi bi-calendar-plus me-1"></i> Book Appointment
                </a>
                <a href="{{ route('patient.doctors.index') }}" class="btn btn-outline-light shadow-sm">
                    <i class="bi bi-search me-1"></i> Find Doctors
                </a>
            </div>
        </div>
    </div>
</div>

<!-- 5 Metric Cards -->
<div class="row g-3 mb-4">
    <!-- Total Appointments -->
    <div class="col-xl col-md-4 col-sm-6">
        <div class="stat-card primary">
            <div class="stat-content">
                <div class="stat-label">Total Visits</div>
                <h3 class="stat-number">{{ $totalAppointments }}</h3>
                <span class="stat-badge text-muted"><i class="bi bi-calendar-check"></i> All Bookings</span>
            </div>
        </div>
    </div>

    <!-- Pending Appointments -->
    <div class="col-xl col-md-4 col-sm-6">
        <div class="stat-card warning">
            <div class="stat-content">
                <div class="stat-label">Pending Requests</div>
                <h3 class="stat-number text-warning">{{ $pendingAppointments }}</h3>
                <span class="stat-badge text-warning"><i class="bi bi-hourglass-split"></i> Awaiting Doctor</span>
            </div>
        </div>
    </div>

    <!-- Upcoming Appointments -->
    <div class="col-xl col-md-4 col-sm-6">
        <div class="stat-card teal">
            <div class="stat-content">
                <div class="stat-label">Upcoming Visits</div>
                <h3 class="stat-number text-teal">{{ $upcomingAppointments }}</h3>
                <span class="stat-badge text-teal"><i class="bi bi-calendar-event"></i> Confirmed</span>
            </div>
        </div>
    </div>

    <!-- Total Prescriptions -->
    <div class="col-xl col-md-4 col-sm-6">
        <div class="stat-card success">
            <div class="stat-content">
                <div class="stat-label">Prescriptions</div>
                <h3 class="stat-number text-success">{{ $totalPrescriptions }}</h3>
                <span class="stat-badge text-success"><i class="bi bi-prescription2"></i> Medical Records</span>
            </div>
        </div>
    </div>

    <!-- Upcoming Follow-ups -->
    <div class="col-xl col-md-4 col-sm-6">
        <div class="stat-card primary">
            <div class="stat-content">
                <div class="stat-label">Follow-ups</div>
                <h3 class="stat-number text-primary">{{ $upcomingFollowUps }}</h3>
                <span class="stat-badge text-primary"><i class="bi bi-arrow-repeat"></i> Scheduled</span>
            </div>
        </div>
    </div>
</div>

<!-- Upcoming Appointments & Pending Requests Row -->
<div class="row g-4 mb-4">
    <!-- Confirmed Upcoming Appointments -->
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-calendar-check-fill text-primary"></i> Confirmed Upcoming Consultations</h5>
                <a href="{{ route('patient.appointments.index') }}" class="btn btn-sm btn-outline-custom">View All</a>
            </div>
            <div class="card-body-custom p-0">
                @if($upcomingAppointmentsList->isEmpty())
                    <div class="text-center py-5 text-muted small">
                        <i class="bi bi-calendar-x fs-2 text-secondary d-block mb-2"></i>
                        You have no upcoming confirmed appointments.
                        <div class="mt-2">
                            <a href="{{ route('patient.appointments.create') }}" class="btn btn-sm btn-primary-custom">Book an Appointment</a>
                        </div>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Attending Doctor</th>
                                    <th>Department</th>
                                    <th>Reason</th>
                                    <th class="text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($upcomingAppointmentsList as $appt)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ $appt->appointment_date->format('M d, Y') }}</div>
                                            <small class="text-primary fw-semibold"><i class="bi bi-clock me-1"></i>{{ $appt->appointment_time }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">Dr. {{ $appt->doctor->user->name }}</div>
                                            <small class="text-muted">{{ $appt->doctor->specialization }}</small>
                                        </td>
                                        <td><span class="badge bg-light text-dark border">{{ $appt->doctor->department }}</span></td>
                                        <td>{{ Str::limit($appt->reason, 30) }}</td>
                                        <td class="text-end">{!! $appt->status_badge !!}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Pending Requests Waiting for Doctor Confirmation -->
    <div class="col-lg-5">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-clock-history text-warning"></i> Appointment Requests</h5>
                <span class="badge bg-warning text-dark">{{ $pendingRequests->count() }} Pending</span>
            </div>
            <div class="card-body-custom p-0">
                @if($pendingRequests->isEmpty())
                    <div class="text-center py-5 text-muted small">No pending booking requests.</div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($pendingRequests as $req)
                            <div class="list-group-item p-3">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="fw-bold">Dr. {{ $req->doctor->user->name }} ({{ $req->doctor->specialization }})</div>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                </div>
                                <div class="small text-muted mb-2">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $req->appointment_date->format('M d, Y') }} at {{ $req->appointment_time }}
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-muted">{{ Str::limit($req->reason, 35) }}</span>
                                    <form action="{{ route('patient.appointments.cancel', $req->id) }}" method="POST" onsubmit="return confirm('Cancel this appointment request?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2 small">Cancel</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Prescriptions & Follow-up Schedule Row -->
<div class="row g-4 mb-4">
    <!-- Recent Prescriptions -->
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-prescription2 text-success"></i> My Recent Prescriptions</h5>
                <a href="{{ route('patient.prescriptions.index') }}" class="btn btn-sm btn-outline-custom">All Prescriptions</a>
            </div>
            <div class="card-body-custom p-0">
                @if($recentPrescriptions->isEmpty())
                    <div class="text-center py-5 text-muted small">No prescriptions issued for your account yet.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Rx Code</th>
                                    <th>Date</th>
                                    <th>Doctor</th>
                                    <th>Medicines</th>
                                    <th>Follow-up</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentPrescriptions as $rx)
                                    <tr>
                                        <td><span class="badge bg-primary">{{ $rx->getPrescriptionCode() }}</span></td>
                                        <td>{{ $rx->prescription_date->format('M d, Y') }}</td>
                                        <td>Dr. {{ $rx->doctor->user->name }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $rx->medicines->count() }} items</span></td>
                                        <td>{{ $rx->follow_up_date ? $rx->follow_up_date->format('M d, Y') : '-' }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('patient.prescriptions.show', $rx->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Rx">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('patient.prescriptions.print', $rx->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Print Rx">
                                                <i class="bi bi-printer"></i>
                                            </a>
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

    <!-- Follow-up Schedule -->
    <div class="col-lg-5">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-arrow-repeat text-teal"></i> Follow-up Reminders</h5>
                <a href="{{ route('patient.follow-ups.index') }}" class="btn btn-sm btn-outline-custom">View All</a>
            </div>
            <div class="card-body-custom p-0">
                @if($followUpSchedule->isEmpty())
                    <div class="text-center py-5 text-muted small">No follow-up dates scheduled.</div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($followUpSchedule as $fu)
                            <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold">Dr. {{ $fu->doctor->user->name }}</div>
                                    <small class="text-muted">Follow-up: <strong>{{ $fu->follow_up_date->format('M d, Y') }}</strong></small>
                                </div>
                                <div>
                                    {!! $fu->status_badge !!}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Medical Categories Directory -->
<div class="card card-custom mb-4">
    <div class="card-header-custom">
        <h5><i class="bi bi-grid-fill text-primary"></i> Medical Categories ({{ $categories->count() }})</h5>
        <a href="{{ route('patient.categories.index') }}" class="btn btn-sm btn-outline-custom">Browse All</a>
    </div>
    <div class="card-body-custom">
        <div class="row g-2">
            @foreach($categories as $cat)
                <div class="col-xl-3 col-md-4 col-sm-6">
                    <a href="{{ route('patient.appointments.create', ['category_id' => $cat->id]) }}" class="text-decoration-none">
                        <div class="p-3 border rounded h-100 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark">
                                    <i class="bi {{ $cat->icon ?: 'bi-heart-pulse' }} text-primary me-1"></i>{{ $cat->name }}
                                </span>
                                <span class="badge bg-white text-primary border">{{ $cat->approved_doctors_count }} Docs</span>
                            </div>
                            <small class="text-muted d-block">{{ $cat->department }}</small>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Recommended Doctors Directory Shortcut -->
<div class="card card-custom">
    <div class="card-header-custom">
        <h5><i class="bi bi-hospital text-primary"></i> Available Hospital Doctors</h5>
        <a href="{{ route('patient.doctors.index') }}" class="btn btn-sm btn-primary-custom">Explore All Doctors</a>
    </div>
    <div class="card-body-custom">
        <div class="row g-3">
            @foreach($topDoctors as $doc)
                <div class="col-md-3 col-sm-6">
                    <div class="p-3 border rounded h-100 bg-light text-center">
                        <div class="stat-icon-wrapper stat-icon-teal mx-auto mb-2" style="width: 48px; height: 48px; font-size: 1.4rem;">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Dr. {{ $doc->user->name }}</h6>
                        <div class="badge bg-light text-primary border mb-2">{{ $doc->specialization }}</div>
                        <p class="text-muted small mb-3">{{ $doc->qualification }} &bull; {{ $doc->years_of_experience }} yrs exp</p>
                        <a href="{{ route('patient.appointments.create', ['doctor_id' => $doc->id]) }}" class="btn btn-sm btn-outline-primary w-100">
                            <i class="bi bi-calendar-plus me-1"></i> Book Visit
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
