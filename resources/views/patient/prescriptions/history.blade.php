@extends('layouts.app')

@section('title', 'Prescription History')
@section('page_title', 'My Medical Prescription History')
@section('breadcrumb', 'Care / History')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Prescription Timeline History</h4>
    <p class="text-secondary small mb-0">Chronological history of all medical prescriptions issued for your health records</p>
</div>

<div class="row">
    <div class="col-lg-10 mx-auto">
        @if($prescriptions->isEmpty())
            <div class="card card-custom text-center py-5">
                <i class="bi bi-journal-medical fs-1 text-secondary mb-3"></i>
                <h5>No Prescription History</h5>
                <p class="text-muted small mb-0">When your doctors issue medical prescriptions, they will be cataloged here in chronological order.</p>
            </div>
        @else
            <div class="position-relative ps-4 border-start border-3 border-primary ms-3">
                @foreach($prescriptions as $rx)
                    <div class="card card-custom mb-4 position-relative">
                        <!-- Dot on timeline -->
                        <div class="position-absolute rounded-circle bg-primary" style="width: 16px; height: 16px; left: -33px; top: 24px; border: 3px solid #FFFFFF;"></div>

                        <div class="card-header-custom bg-light">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-primary fs-6">{{ $rx->getPrescriptionCode() }}</span>
                                <span class="fw-bold text-dark">{{ $rx->prescription_date->format('l, F d, Y') }}</span>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('patient.prescriptions.show', $rx->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                                    <i class="bi bi-eye me-1"></i> View Details
                                </a>
                                <a href="{{ route('patient.prescriptions.print', $rx->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2">
                                    <i class="bi bi-printer me-1"></i> Print Rx
                                </a>
                            </div>
                        </div>
                        <div class="card-body-custom">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="small text-muted">Consulting Physician</div>
                                    <div class="fw-bold fs-6">Dr. {{ $rx->doctor->user->name }}</div>
                                    <div class="badge bg-light text-dark border">{{ $rx->doctor->qualification }} &bull; {{ $rx->doctor->specialization }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="small text-muted">Clinical Diagnosis</div>
                                    <p class="mb-0 text-dark">{{ $rx->diagnosis_notes }}</p>
                                </div>
                            </div>

                            <h6 class="fw-bold small text-muted text-uppercase mb-2">Prescribed Medicines:</h6>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($rx->medicines as $med)
                                    <div class="p-2 border rounded bg-light small">
                                        <strong class="text-primary">{{ $med->medicine_name }}</strong>
                                        <span class="text-muted">({{ $med->dosage }} &bull; {{ $med->frequency }} &bull; {{ $med->duration }})</span>
                                    </div>
                                @endforeach
                            </div>

                            @if($rx->follow_up_date)
                                <div class="mt-3 pt-2 border-top small text-muted d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="bi bi-calendar-event text-teal me-1"></i>
                                        Follow-up Scheduled: <strong>{{ $rx->follow_up_date->format('M d, Y') }}</strong>
                                    </div>
                                    @if($rx->followUp)
                                        {!! $rx->followUp->status_badge !!}
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
