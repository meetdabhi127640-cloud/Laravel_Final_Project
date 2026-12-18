@extends('layouts.app')

@section('title', 'Appointment Details #' . $appointment->id)
@section('page_title', 'Appointment Details #' . $appointment->id)
@section('breadcrumb', 'Appointments / Details')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card card-custom">
            <div class="card-header-custom">
                <div class="d-flex align-items-center gap-2">
                    <h5><i class="bi bi-calendar-event text-primary"></i> Consultation Booking #{{ $appointment->id }}</h5>
                    {!! $appointment->status_badge !!}
                </div>
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-sm btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Back to Appointments
                </a>
            </div>
            <div class="card-body-custom">
                <!-- Appointment Info Grid -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 border rounded bg-light h-100">
                            <h6 class="text-primary fw-bold text-uppercase small mb-2"><i class="bi bi-person me-1"></i> Patient Information</h6>
                            <div class="fw-bold fs-6">{{ $appointment->patient->full_name }}</div>
                            <div class="badge bg-secondary mb-2">{{ $appointment->patient->patient_reference }}</div>
                            <div class="small text-muted">
                                <div><i class="bi bi-envelope me-1"></i>{{ $appointment->patient->user->email }}</div>
                                <div><i class="bi bi-telephone me-1"></i>{{ $appointment->patient->user->phone ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded bg-light h-100">
                            <h6 class="text-teal fw-bold text-uppercase small mb-2"><i class="bi bi-hospital me-1"></i> Consulting Doctor</h6>
                            <div class="fw-bold fs-6">Dr. {{ $appointment->doctor->user->name }}</div>
                            <div class="text-muted small mb-2">{{ $appointment->doctor->qualification }} &bull; {{ $appointment->doctor->specialization }}</div>
                            <div class="small text-muted">
                                <div><strong>Department:</strong> {{ $appointment->doctor->department }}</div>
                                <div><strong>Council Reg No:</strong> {{ $appointment->doctor->medical_registration_number }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Schedule & Reason -->
                <div class="mb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Appointment Date</label>
                            <div class="p-2 border rounded bg-white fw-bold">
                                <i class="bi bi-calendar3 text-primary me-2"></i>{{ $appointment->appointment_date->format('l, F d, Y') }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Scheduled Time Slot</label>
                            <div class="p-2 border rounded bg-white fw-bold">
                                <i class="bi bi-clock text-teal me-2"></i>{{ $appointment->appointment_time }}
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small">Reason for Visit</label>
                            <div class="p-3 border rounded bg-white">
                                {{ $appointment->reason }}
                            </div>
                        </div>
                        @if($appointment->notes)
                            <div class="col-12">
                                <label class="form-label text-muted small">Additional Clinical Notes</label>
                                <div class="p-3 border rounded bg-white text-muted">
                                    {{ $appointment->notes }}
                                </div>
                            </div>
                        @endif
                        @if($appointment->rejection_reason)
                            <div class="col-12">
                                <label class="form-label text-danger small">Cancellation / Decline Reason</label>
                                <div class="p-3 border border-danger-subtle rounded bg-danger-light text-danger">
                                    {{ $appointment->rejection_reason }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Linked Prescription if generated -->
                @if($appointment->prescription)
                    <div class="alert alert-success border d-flex justify-content-between align-items-center mb-0">
                        <div>
                            <i class="bi bi-prescription2 fs-4 me-2"></i>
                            <strong>Prescription Generated:</strong>
                            {{ $appointment->prescription->getPrescriptionCode() }} ({{ $appointment->prescription->prescription_date->format('M d, Y') }})
                        </div>
                        <a href="{{ route('admin.prescriptions.show', $appointment->prescription->id) }}" class="btn btn-sm btn-success">
                            View Prescription
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
