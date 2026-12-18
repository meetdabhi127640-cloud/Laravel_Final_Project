@extends('layouts.app')

@section('title', 'Dr. ' . $doctor->user->name)
@section('page_title', 'Dr. ' . $doctor->user->name)
@section('breadcrumb', 'Doctors / ' . $doctor->specialization)

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card card-custom">
            <div class="card-header-custom">
                <div class="d-flex align-items-center gap-2">
                    <h5><i class="bi bi-hospital text-teal"></i> Physician Profile</h5>
                    <span class="badge bg-success-light text-success border border-success-subtle">Licensed & Verified</span>
                </div>
                <a href="{{ route('patient.doctors.index') }}" class="btn btn-sm btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Back to Directory
                </a>
            </div>
            <div class="card-body-custom">
                <div class="d-flex align-items-center gap-4 mb-4">
                    <div class="stat-icon-wrapper stat-icon-teal" style="width: 72px; height: 72px; font-size: 2.2rem;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1">Dr. {{ $doctor->user->name }}</h4>
                        <div class="badge bg-primary fs-6 mb-1">{{ $doctor->specialization }}</div>
                        <div class="text-muted">{{ $doctor->qualification }} &bull; {{ $doctor->department }}</div>
                    </div>
                </div>

                <div class="row g-3 p-3 border rounded bg-light mb-4">
                    <div class="col-sm-6">
                        <div class="text-muted small">Medical Registration / Council Number</div>
                        <div class="fw-bold font-monospace">{{ $doctor->medical_registration_number }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Clinical Experience</div>
                        <div class="fw-bold">{{ $doctor->years_of_experience }} Years in Practice</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Total Patient Consultations</div>
                        <div class="fw-bold text-teal">{{ $totalConsultations }} Consultations Documented</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Hospital Department</div>
                        <div class="fw-bold">{{ $doctor->department }}</div>
                    </div>
                </div>

                <div class="text-center pt-3">
                    <a href="{{ route('patient.appointments.create', ['doctor_id' => $doctor->id]) }}" class="btn btn-primary-custom px-4 py-2 fs-6">
                        <i class="bi bi-calendar-plus me-2"></i> Book Appointment with Dr. {{ $doctor->user->name }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
