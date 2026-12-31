@extends('layouts.app')

@section('title', 'Prescription Management')
@section('page_title', 'All Medical Prescriptions')
@section('breadcrumb', 'Clinical Records / Prescriptions')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Prescription Records Repository</h4>
    <p class="text-secondary small mb-0">Search, review, audit, and print medical prescriptions issued across all clinical departments</p>
</div>

<!-- Search & Filters Card -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('admin.prescriptions.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Search by patient, doctor, diagnosis, medicine..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="doctor_id" class="form-select">
                    <option value="">All Prescribing Doctors</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}" {{ request('doctor_id') == $doc->id ? 'selected' : '' }}>Dr. {{ $doc->user->name }} ({{ $doc->specialization }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="patient_id" class="form-select">
                    <option value="">All Patients</option>
                    @foreach($patients as $pt)
                        <option value="{{ $pt->id }}" {{ request('patient_id') == $pt->id ? 'selected' : '' }}>{{ $pt->full_name }} ({{ $pt->patient_reference }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date" class="form-control" value="{{ request('date') }}" title="Filter by Prescription Date">
            </div>
            <div class="col-md-1 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1 justify-content-center" title="Filter"><i class="bi bi-funnel"></i></button>
                <a href="{{ route('admin.prescriptions.index') }}" class="btn btn-outline-custom" title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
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
                        <th>Patient</th>
                        <th>Attending Doctor</th>
                        <th>Diagnosis / Notes</th>
                        <th>Medications</th>
                        <th>Follow-up Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($prescriptions as $rx)
                        <tr>
                            <td>
                                <span class="badge bg-primary fs-6 px-2 py-1">{{ $rx->getPrescriptionCode() }}</span>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $rx->prescription_date->format('M d, Y') }}</div>
                                <small class="text-muted">{{ $rx->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $rx->patient->full_name }}</div>
                                <small class="text-muted">{{ $rx->patient->patient_reference }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">Dr. {{ $rx->doctor->user->name }}</div>
                                <small class="text-muted">{{ $rx->doctor->specialization }} &bull; {{ $rx->doctor->department }}</small>
                            </td>
                            <td>
                                <span title="{{ $rx->diagnosis_notes }}">{{ Str::limit($rx->diagnosis_notes, 35) }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-capsule me-1 text-primary"></i>{{ $rx->medicines->count() }} items
                                </span>
                            </td>
                            <td>
                                @if($rx->follow_up_date)
                                    <span class="badge bg-info text-dark">
                                        <i class="bi bi-calendar-event me-1"></i>{{ $rx->follow_up_date->format('M d, Y') }}
                                    </span>
                                @else
                                    <span class="text-muted small">None scheduled</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.prescriptions.show', $rx->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Prescription Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.prescriptions.print', $rx->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Print Prescription">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    <form action="{{ route('admin.prescriptions.destroy', $rx->id) }}" method="POST" onsubmit="return confirm('Audit Warning: Deleting prescription {{ $rx->getPrescriptionCode() }} cannot be undone. Are you sure?')" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete Record">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-prescription2 fs-1 text-secondary d-block mb-2"></i>
                                <h6>No prescription records found</h6>
                                <p class="small mb-0">Try adjusting your filters or date range.</p>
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
