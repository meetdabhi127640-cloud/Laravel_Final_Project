@extends('layouts.app')

@section('title', 'Doctor Profile - Dr. ' . $doctor->user->name)
@section('page_title', 'Dr. ' . $doctor->user->name)
@section('breadcrumb', 'Doctors / ' . $doctor->specialization)

@section('content')
<!-- Doctor Profile Header Card -->
<div class="card card-custom mb-4">
    <div class="card-body-custom">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper stat-icon-teal" style="width: 64px; height: 64px; font-size: 2rem;">
                    <i class="bi bi-hospital"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="fw-bold mb-0">Dr. {{ $doctor->user->name }}</h4>
                        <span class="badge bg-light text-dark border">{{ $doctor->qualification }}</span>
                        @if($doctor->approval_status === 'approved')
                            <span class="badge bg-success-light text-success border border-success-subtle">Approved</span>
                        @elseif($doctor->approval_status === 'pending')
                            <span class="badge bg-warning-light text-warning border border-warning-subtle">Pending Approval</span>
                        @else
                            <span class="badge bg-danger-light text-danger border border-danger-subtle">Rejected</span>
                        @endif
                        @if($doctor->user->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-0 mt-1">
                        <strong>{{ $doctor->specialization }}</strong> &bull; {{ $doctor->department }} &bull; {{ $doctor->years_of_experience }} Years Clinical Experience
                    </p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.doctors.edit', $doctor->id) }}" class="btn btn-outline-custom btn-sm">
                    <i class="bi bi-pencil me-1"></i> Edit Details
                </a>
                <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-custom btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to Doctors
                </a>
            </div>
        </div>

        <hr class="my-3">

        <div class="row g-3 small">
            <div class="col-sm-6 col-md-3">
                <div class="text-muted">Email Address</div>
                <div class="fw-bold">{{ $doctor->user->email }}</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="text-muted">Contact Phone</div>
                <div class="fw-bold">{{ $doctor->user->phone ?? 'N/A' }}</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="text-muted">Medical Registration / Council No.</div>
                <div class="fw-bold font-monospace">{{ $doctor->medical_registration_number }}</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="text-muted">Total Consultations Issued</div>
                <div class="fw-bold text-teal">{{ $doctor->prescriptions->count() }} Prescriptions</div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs: Assigned Patients vs Appointments vs Prescriptions -->
<ul class="nav nav-pills mb-3 gap-2" id="doctorTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-semibold" id="assigned-tab" data-bs-toggle="pill" data-bs-target="#assigned" type="button" role="tab">
            <i class="bi bi-people me-1"></i> Assigned Patients ({{ $assignedPatients->count() }})
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-semibold" id="prescriptions-tab" data-bs-toggle="pill" data-bs-target="#prescriptions" type="button" role="tab">
            <i class="bi bi-prescription2 me-1"></i> Prescriptions Issued ({{ $doctor->prescriptions->count() }})
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-semibold" id="appointments-tab" data-bs-toggle="pill" data-bs-target="#appointments" type="button" role="tab">
            <i class="bi bi-calendar-check me-1"></i> Appointments ({{ $doctor->appointments->count() }})
        </button>
    </li>
</ul>

<div class="tab-content" id="doctorTabContent">
    <!-- Assigned Patients Tab -->
    <div class="tab-pane fade show active" id="assigned" role="tabpanel">
        <div class="card card-custom">
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Patient Name</th>
                                <th>Contact</th>
                                <th>Gender / Age</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assignedPatients as $pt)
                                <tr>
                                    <td><span class="badge bg-light text-primary border">{{ $pt->patient_reference }}</span></td>
                                    <td class="fw-bold">{{ $pt->full_name }}</td>
                                    <td>{{ $pt->user->phone ?? $pt->user->email }}</td>
                                    <td>{{ $pt->gender ?? 'N/A' }} / {{ $pt->date_of_birth ? $pt->date_of_birth->age . ' yrs' : 'N/A' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.patients.show', $pt->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                                            <i class="bi bi-eye me-1"></i> View History
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No patients assigned yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Prescriptions Issued Tab -->
    <div class="tab-pane fade" id="prescriptions" role="tabpanel">
        <div class="card card-custom">
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Rx Code</th>
                                <th>Date</th>
                                <th>Patient</th>
                                <th>Diagnosis</th>
                                <th>Medicines</th>
                                <th>Follow-up</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($doctor->prescriptions as $rx)
                                <tr>
                                    <td><span class="badge bg-primary">{{ $rx->getPrescriptionCode() }}</span></td>
                                    <td>{{ $rx->prescription_date->format('M d, Y') }}</td>
                                    <td>{{ $rx->patient->full_name }}</td>
                                    <td>{{ Str::limit($rx->diagnosis_notes, 40) }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $rx->medicines->count() }} items</span></td>
                                    <td>{{ $rx->follow_up_date ? $rx->follow_up_date->format('M d, Y') : '-' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.prescriptions.show', $rx->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.prescriptions.print', $rx->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-secondary">No prescriptions issued by this doctor.</td>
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
                                <th>Patient</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($doctor->appointments as $appt)
                                <tr>
                                    <td>#{{ $appt->id }}</td>
                                    <td>{{ $appt->appointment_date->format('M d, Y') }} at {{ $appt->appointment_time }}</td>
                                    <td>{{ $appt->patient->full_name }}</td>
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
                                    <td colspan="6" class="text-center py-4 text-muted">No appointments found.</td>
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
