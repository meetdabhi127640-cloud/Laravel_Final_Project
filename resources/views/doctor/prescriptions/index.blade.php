@extends('layouts.app')

@section('title', 'My Prescriptions')
@section('page_title', 'Prescriptions Issued by You')
@section('breadcrumb', 'Doctor / My Prescriptions')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">My Issued Prescriptions</h4>
        <p class="text-muted small mb-0">Review clinical diagnoses, medicines, and scheduled follow-ups for your patients</p>
    </div>
    <a href="{{ route('doctor.prescriptions.create') }}" class="btn btn-teal-custom">
        <i class="bi bi-plus-circle me-1"></i> Issue New Prescription
    </a>
</div>

<!-- Search & Date Filter -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('doctor.prescriptions.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search patient name, reference, medicine, diagnosis..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <input type="date" name="date" class="form-control" value="{{ request('date') }}" title="Filter by prescription date">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-teal-custom flex-grow-1 justify-content-center">Filter</button>
                <a href="{{ route('doctor.prescriptions.index') }}" class="btn btn-outline-custom"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Prescriptions Table -->
<div class="card card-custom">
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Rx Code</th>
                        <th>Prescription Date</th>
                        <th>Patient Name & Ref</th>
                        <th>Diagnosis / Symptoms</th>
                        <th>Medications Count</th>
                        <th>Follow-up Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($prescriptions as $rx)
                        <tr>
                            <td><span class="badge bg-primary fs-6">{{ $rx->getPrescriptionCode() }}</span></td>
                            <td>
                                <div class="fw-bold">{{ $rx->prescription_date->format('M d, Y') }}</div>
                                <small class="text-muted">{{ $rx->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $rx->patient->full_name }}</div>
                                <span class="badge bg-light text-primary border">{{ $rx->patient->patient_reference }}</span>
                            </td>
                            <td>{{ Str::limit($rx->diagnosis_notes, 40) }}</td>
                            <td><span class="badge bg-light text-dark border"><i class="bi bi-capsule me-1 text-teal"></i>{{ $rx->medicines->count() }} items</span></td>
                            <td>
                                @if($rx->follow_up_date)
                                    <span class="badge bg-info text-dark">{{ $rx->follow_up_date->format('M d, Y') }}</span>
                                @else
                                    <span class="text-muted small">None</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('doctor.prescriptions.show', $rx->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Prescription">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('doctor.prescriptions.print', $rx->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Print Prescription">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    <a href="{{ route('doctor.prescriptions.edit', $rx->id) }}" class="btn btn-sm btn-outline-teal py-1 px-2 border" title="Edit Prescription">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-prescription2 fs-1 text-secondary d-block mb-2"></i>
                                <h6>No prescriptions found</h6>
                                <p class="small mb-0">You have not issued any prescriptions matching these criteria.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top text-muted small">
            Showing all {{ $prescriptions->count() }} {{ Str::plural('prescription', $prescriptions->count()) }}
        </div>
    </div>
</div>
@endsection
