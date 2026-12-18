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
                    <h5><i class="bi bi-file-earmark-medical-fill text-primary"></i> Prescription: {{ $prescription->getPrescriptionCode() }}</h5>
                    <span class="badge bg-light text-dark border">{{ $prescription->prescription_date->format('M d, Y') }}</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('patient.prescriptions.print', $prescription->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-printer me-1"></i> Print / Download
                    </a>
                    <a href="{{ route('patient.prescriptions.index') }}" class="btn btn-sm btn-outline-custom">
                        <i class="bi bi-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body-custom">
                <!-- Doctor & Clinic Information -->
                <div class="p-3 border rounded bg-light mb-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-teal fw-bold text-uppercase small"><i class="bi bi-hospital me-1"></i> Prescribing Physician</span>
                            <h5 class="fw-bold mb-1 mt-1">Dr. {{ $prescription->doctor->user->name }}</h5>
                            <div class="badge bg-light text-dark border">{{ $prescription->doctor->qualification }} &bull; {{ $prescription->doctor->specialization }}</div>
                            <div class="small text-muted mt-2">
                                <div><strong>Department:</strong> {{ $prescription->doctor->department }}</div>
                                <div><strong>Council Reg No:</strong> {{ $prescription->doctor->medical_registration_number }}</div>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-success-light text-success border border-success-subtle">
                                <i class="bi bi-patch-check-fill me-1"></i> Authenticated
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Diagnosis & Doctor's Notes -->
                <div class="mb-4">
                    <h6 class="text-secondary fw-bold text-uppercase small mb-2"><i class="bi bi-clipboard2-pulse me-1"></i> Clinical Diagnosis & Instructions</h6>
                    <div class="p-3 border rounded bg-white">
                        <p class="mb-0">{{ $prescription->diagnosis_notes }}</p>
                    </div>
                </div>

                <!-- Medications Table -->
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
                                        <td class="fw-bold text-primary">{{ $med->medicine_name }}</td>
                                        <td>{{ $med->dosage }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $med->frequency }}</span></td>
                                        <td>{{ $med->duration }}</td>
                                        <td class="small text-muted">{{ $med->instructions ?? 'Take as directed by doctor' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Follow-up Alert -->
                @if($prescription->follow_up_date)
                    <div class="alert alert-info border d-flex justify-content-between align-items-center mb-0">
                        <div>
                            <i class="bi bi-calendar-event fs-4 me-2"></i>
                            <strong>Scheduled Follow-up Date:</strong> {{ $prescription->follow_up_date->format('l, F d, Y') }}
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
