@extends('layouts.app')

@section('title', 'Prescription ' . $prescription->getPrescriptionCode())
@section('page_title', $prescription->getPrescriptionCode())
@section('breadcrumb', 'Doctor / Prescriptions / ' . $prescription->getPrescriptionCode())

@section('content')
<div class="row">
    <div class="col-lg-9 mx-auto">
        <div class="card card-custom">
            <div class="card-header-custom">
                <div class="d-flex align-items-center gap-2">
                    <h5><i class="bi bi-file-earmark-medical-fill text-teal"></i> Prescription: {{ $prescription->getPrescriptionCode() }}</h5>
                    <span class="badge bg-light text-dark border">{{ $prescription->prescription_date->format('M d, Y') }}</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('doctor.prescriptions.print', $prescription->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-printer me-1"></i> Print Rx
                    </a>
                    <a href="{{ route('doctor.prescriptions.edit', $prescription->id) }}" class="btn btn-sm btn-outline-teal border">
                        <i class="bi bi-pencil me-1"></i> Edit Rx
                    </a>
                    <a href="{{ route('doctor.prescriptions.index') }}" class="btn btn-sm btn-outline-custom">
                        <i class="bi bi-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body-custom">
                <!-- Patient Profile Summary -->
                <div class="p-3 border rounded bg-light mb-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-primary fw-bold text-uppercase small"><i class="bi bi-person me-1"></i> Patient Record</span>
                            <h5 class="fw-bold mb-1 mt-1">{{ $prescription->patient->full_name }}</h5>
                            <span class="badge bg-primary mb-2">{{ $prescription->patient->patient_reference }}</span>
                        </div>
                        <div class="text-end small text-muted">
                            <div><strong>Gender:</strong> {{ $prescription->patient->gender ?? 'N/A' }}</div>
                            <div><strong>DOB:</strong> {{ $prescription->patient->date_of_birth ? $prescription->patient->date_of_birth->format('M d, Y') . ' (' . $prescription->patient->date_of_birth->age . ' yrs)' : 'N/A' }}</div>
                            <div><strong>Phone:</strong> {{ $prescription->patient->user->phone ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Diagnosis -->
                <div class="mb-4">
                    <h6 class="text-secondary fw-bold text-uppercase small mb-2"><i class="bi bi-clipboard2-pulse me-1"></i> Clinical Diagnosis & Observations</h6>
                    <div class="p-3 border rounded bg-white">
                        <p class="mb-0">{{ $prescription->diagnosis_notes }}</p>
                    </div>
                </div>

                <!-- Medications -->
                <div class="mb-4">
                    <h6 class="text-secondary fw-bold text-uppercase small mb-2"><i class="bi bi-capsule me-1"></i> Prescribed Medications ({{ $prescription->medicines->count() }})</h6>
                    <div class="table-responsive border rounded">
                        <table class="table align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>#</th>
                                    <th>Medicine Name</th>
                                    <th>Dosage</th>
                                    <th>Frequency</th>
                                    <th>Duration</th>
                                    <th>Instructions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prescription->medicines as $idx => $med)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td class="fw-bold text-teal">{{ $med->medicine_name }}</td>
                                        <td>{{ $med->dosage }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $med->frequency }}</span></td>
                                        <td>{{ $med->duration }}</td>
                                        <td class="small text-muted">{{ $med->instructions ?? 'As directed' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Follow-up -->
                @if($prescription->follow_up_date)
                    <div class="alert alert-info border d-flex justify-content-between align-items-center mb-0">
                        <div>
                            <i class="bi bi-calendar-event fs-4 me-2"></i>
                            <strong>Next Follow-up Consultation:</strong> {{ $prescription->follow_up_date->format('l, F d, Y') }}
                        </div>
                        @if($prescription->followUp)
                            <div>{!! $prescription->followUp->status_badge !!}</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
