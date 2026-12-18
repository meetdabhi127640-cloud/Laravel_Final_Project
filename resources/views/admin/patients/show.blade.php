@extends('layouts.app')

@section('title', 'Patient Details - ' . $patient->full_name)
@section('page_title', $patient->full_name)
@section('breadcrumb', 'Patients / ' . $patient->patient_reference)

@section('content')
<!-- Header Card -->
<div class="card card-custom mb-4">
    <div class="card-body-custom">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper stat-icon-primary" style="width: 64px; height: 64px; font-size: 2rem;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="fw-bold mb-0">{{ $patient->full_name }}</h4>
                        <span class="badge bg-primary">{{ $patient->patient_reference }}</span>
                        @if($patient->user && $patient->user->status === 'active')
                            <span class="badge bg-success-light text-success border border-success-subtle">Active</span>
                        @else
                            <span class="badge bg-danger-light text-danger border border-danger-subtle">Inactive</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-0 mt-1">
                        Registered on {{ $patient->created_at->format('M d, Y') }} ({{ $patient->created_at->diffForHumans() }})
                    </p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.patients.edit', $patient->id) }}" class="btn btn-outline-custom btn-sm">
                    <i class="bi bi-pencil me-1"></i> Edit Details
                </a>
                <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-custom btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to Patients
                </a>
            </div>
        </div>

        <hr class="my-3">

        <div class="row g-3 small">
            <div class="col-sm-6 col-md-3">
                <div class="text-muted">Email Address</div>
                <div class="fw-bold">{{ $patient->user->email ?? 'N/A' }}</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="text-muted">Phone Number</div>
                <div class="fw-bold">{{ $patient->user->phone ?? 'N/A' }}</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="text-muted">Gender / Date of Birth</div>
                <div class="fw-bold">
                    {{ $patient->gender ?? 'Unspecified' }} /
                    {{ $patient->date_of_birth ? $patient->date_of_birth->format('M d, Y') . ' (' . $patient->date_of_birth->age . ' yrs)' : 'N/A' }}
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="text-muted">Residential Address</div>
                <div class="fw-bold">{{ $patient->address ?? 'None Provided' }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs: Appointments vs Prescriptions vs Follow-ups -->
<ul class="nav nav-pills mb-3 gap-2" id="patientTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-semibold" id="prescriptions-tab" data-bs-toggle="pill" data-bs-target="#prescriptions" type="button" role="tab">
            <i class="bi bi-prescription2 me-1"></i> Prescriptions ({{ $patient->prescriptions->count() }})
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-semibold" id="appointments-tab" data-bs-toggle="pill" data-bs-target="#appointments" type="button" role="tab">
            <i class="bi bi-calendar-check me-1"></i> Appointments ({{ $patient->appointments->count() }})
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-semibold" id="followups-tab" data-bs-toggle="pill" data-bs-target="#followups" type="button" role="tab">
            <i class="bi bi-arrow-repeat me-1"></i> Follow-up Schedule ({{ $patient->followUps->count() }})
        </button>
    </li>
</ul>

<div class="tab-content" id="patientTabContent">
    <!-- Prescriptions Tab -->
    <div class="tab-pane fade show active" id="prescriptions" role="tabpanel">
        <div class="card card-custom">
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Rx Code</th>
                                <th>Prescription Date</th>
                                <th>Consulting Doctor</th>
                                <th>Diagnosis</th>
                                <th>Medications</th>
                                <th>Follow-up Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($patient->prescriptions as $rx)
                                <tr>
                                    <td><span class="badge bg-primary">{{ $rx->getPrescriptionCode() }}</span></td>
                                    <td>{{ $rx->prescription_date->format('M d, Y') }}</td>
                                    <td>
                                        <div class="fw-semibold">Dr. {{ $rx->doctor->user->name }}</div>
                                        <small class="text-muted">{{ $rx->doctor->specialization }}</small>
                                    </td>
                                    <td>{{ Str::limit($rx->diagnosis_notes, 40) }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $rx->medicines->count() }} medicines</span>
                                    </td>
                                    <td>
                                        @if($rx->follow_up_date)
                                            <span class="badge bg-info text-dark">{{ $rx->follow_up_date->format('M d, Y') }}</span>
                                        @else
                                            <span class="text-muted small">None</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.prescriptions.show', $rx->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Prescription">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.prescriptions.print', $rx->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Print Rx">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-secondary">No prescriptions issued for this patient yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointments Tab -->
    <div class="tab-pane fade" id="appointments" role="tabpanel">
        <div class="card card-custom">
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date & Time</th>
                                <th>Doctor</th>
                                <th>Department</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($patient->appointments as $appt)
                                <tr>
                                    <td>#{{ $appt->id }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $appt->appointment_date->format('M d, Y') }}</div>
                                        <small class="text-muted">{{ $appt->appointment_time }}</small>
                                    </td>
                                    <td>Dr. {{ $appt->doctor->user->name }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $appt->doctor->department }}</span></td>
                                    <td>{{ $appt->reason }}</td>
                                    <td>{!! $appt->status_badge !!}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.appointments.show', $appt->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No appointments booked by this patient.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Follow-ups Tab -->
    <div class="tab-pane fade" id="followups" role="tabpanel">
        <div class="card card-custom">
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Follow-up Date</th>
                                <th>Doctor</th>
                                <th>Prescription Link</th>
                                <th>Status</th>
                                <th>Completed At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($patient->followUps as $fu)
                                <tr>
                                    <td class="fw-bold">{{ $fu->follow_up_date->format('M d, Y') }}</td>
                                    <td>Dr. {{ $fu->doctor->user->name }}</td>
                                    <td>
                                        <a href="{{ route('admin.prescriptions.show', $fu->prescription_id) }}" class="text-decoration-none">
                                            {{ $fu->prescription->getPrescriptionCode() }}
                                        </a>
                                    </td>
                                    <td>{!! $fu->status_badge !!}</td>
                                    <td>{{ $fu->completed_at ? $fu->completed_at->format('M d, Y H:i') : '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No follow-ups recorded for this patient.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
