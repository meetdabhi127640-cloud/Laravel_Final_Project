@extends('layouts.app')

@section('title', 'Patient Record - ' . $patient->full_name)
@section('page_title', $patient->full_name)
@section('breadcrumb', 'Patients / ' . $patient->patient_reference)

@section('content')
<!-- Patient Header Card -->
<div class="card card-custom mb-4">
    <div class="card-body-custom">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper stat-icon-primary" style="width: 60px; height: 60px; font-size: 1.8rem;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="fw-bold mb-0">{{ $patient->full_name }}</h4>
                        <span class="badge bg-primary">{{ $patient->patient_reference }}</span>
                    </div>
                    <p class="text-muted small mb-0 mt-1">
                        {{ $patient->gender ?? 'Gender N/A' }} &bull;
                        {{ $patient->date_of_birth ? $patient->date_of_birth->format('M d, Y') . ' (' . $patient->date_of_birth->age . ' yrs)' : 'DOB N/A' }} &bull;
                        Phone: {{ $patient->user->phone ?? 'N/A' }} &bull;
                        Email: {{ $patient->user->email }}
                    </p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('doctor.prescriptions.create', ['patient_id' => $patient->id]) }}" class="btn btn-teal-custom btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> Issue New Prescription
                </a>
                <a href="{{ route('doctor.patients.index') }}" class="btn btn-outline-custom btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to Patients
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Prescriptions Issued by You -->
<div class="card card-custom mb-4">
    <div class="card-header-custom">
        <h5><i class="bi bi-prescription2 text-teal"></i> Prescriptions Issued by You ({{ $patient->prescriptions->count() }})</h5>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Rx Code</th>
                        <th>Prescription Date</th>
                        <th>Diagnosis / Notes</th>
                        <th>Prescribed Medicines</th>
                        <th>Follow-up Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patient->prescriptions as $rx)
                        <tr>
                            <td><span class="badge bg-primary">{{ $rx->getPrescriptionCode() }}</span></td>
                            <td>{{ $rx->prescription_date->format('M d, Y') }}</td>
                            <td>{{ Str::limit($rx->diagnosis_notes, 40) }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $rx->medicines->count() }} items</span></td>
                            <td>{{ $rx->follow_up_date ? $rx->follow_up_date->format('M d, Y') : '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('doctor.prescriptions.show', $rx->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Prescription">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('doctor.prescriptions.print', $rx->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Print Rx">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary small">No prescriptions issued for this patient yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Past Consultations & Appointments -->
<div class="card card-custom">
    <div class="card-header-custom">
        <h5><i class="bi bi-calendar-check text-primary"></i> Consultation History with You ({{ $patient->appointments->count() }})</h5>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Reason for Consultation</th>
                        <th>Notes</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patient->appointments as $appt)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $appt->appointment_date->format('M d, Y') }}</div>
                                <small class="text-muted">{{ $appt->appointment_time }}</small>
                            </td>
                            <td>{{ $appt->reason }}</td>
                            <td>{{ $appt->notes ?? '-' }}</td>
                            <td>{!! $appt->status_badge !!}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted small">No consultation history recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
