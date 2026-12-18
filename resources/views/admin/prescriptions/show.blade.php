@extends('layouts.app')

@section('title', 'Prescription ' . $prescription->getPrescriptionCode())
@section('page_title', $prescription->getPrescriptionCode())
@section('breadcrumb', 'Prescriptions / ' . $prescription->getPrescriptionCode())

@section('content')
<div class="row">
    <div class="col-lg-9 mx-auto">
        <div class="card card-custom">
            <div class="card-header-custom">
                <div class="d-flex align-items-center gap-2">
                    <h5><i class="bi bi-file-earmark-medical-fill text-success"></i> Prescription: {{ $prescription->getPrescriptionCode() }}</h5>
                    <span class="badge bg-light text-dark border">{{ $prescription->prescription_date->format('M d, Y') }}</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.prescriptions.print', $prescription->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-printer me-1"></i> Print / Download
                    </a>
                    <a href="{{ route('admin.prescriptions.index') }}" class="btn btn-sm btn-outline-custom">
                        <i class="bi bi-arrow-left me-1"></i> Back to Prescriptions
                    </a>
                </div>
            </div>
            <div class="card-body-custom">
                <!-- Patient & Doctor Details -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 border rounded bg-light h-100">
                            <h6 class="text-primary fw-bold text-uppercase small mb-2"><i class="bi bi-person me-1"></i> Patient Demographics</h6>
                            <h5 class="fw-bold mb-1">{{ $prescription->patient->full_name }}</h5>
                            <span class="badge bg-primary mb-2">{{ $prescription->patient->patient_reference }}</span>
                            <div class="small text-muted">
                                <div><strong>Gender / DOB:</strong> {{ $prescription->patient->gender ?? 'N/A' }} / {{ $prescription->patient->date_of_birth ? $prescription->patient->date_of_birth->format('M d, Y') : 'N/A' }}</div>
                                <div><strong>Contact:</strong> {{ $prescription->patient->user->phone ?? 'N/A' }} &bull; {{ $prescription->patient->user->email }}</div>
                                @if($prescription->patient->address)
                                    <div><strong>Address:</strong> {{ $prescription->patient->address }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded bg-light h-100">
                            <h6 class="text-teal fw-bold text-uppercase small mb-2"><i class="bi bi-hospital me-1"></i> Attending Practitioner</h6>
                            <h5 class="fw-bold mb-1">Dr. {{ $prescription->doctor->user->name }}</h5>
                            <div class="badge bg-light text-dark border mb-2">{{ $prescription->doctor->qualification }} &bull; {{ $prescription->doctor->specialization }}</div>
                            <div class="small text-muted">
                                <div><strong>Department:</strong> {{ $prescription->doctor->department }}</div>
                                <div><strong>Council Reg No:</strong> {{ $prescription->doctor->medical_registration_number }}</div>
                                <div><strong>Experience:</strong> {{ $prescription->doctor->years_of_experience }} Years</div>
                            </div>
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

                <!-- Medicines Table -->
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
                                    <th>Special Instructions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prescription->medicines as $idx => $med)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td class="fw-bold text-primary">{{ $med->medicine_name }}</td>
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

                <!-- Follow-up Schedule Banner -->
                @if($prescription->follow_up_date)
                    <div class="alert alert-info border d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <i class="bi bi-calendar-event fs-4 me-2"></i>
                            <strong>Scheduled Follow-up Consultation:</strong>
                            {{ $prescription->follow_up_date->format('l, F d, Y') }}
                        </div>
                        @if($prescription->followUp)
                            <div>{!! $prescription->followUp->status_badge !!}</div>
                        @endif
                    </div>
                @endif

                <!-- Linked Appointment -->
                @if($prescription->appointment)
                    <div class="p-3 border rounded bg-light small text-muted d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-link-45deg me-1"></i>
                            Linked Appointment Consultation #{{ $prescription->appointment->id }} on {{ $prescription->appointment->appointment_date->format('M d, Y') }} at {{ $prescription->appointment->appointment_time }}
                        </div>
                        <a href="{{ route('admin.appointments.show', $prescription->appointment->id) }}" class="btn btn-sm btn-outline-secondary py-1">View Consultation</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
