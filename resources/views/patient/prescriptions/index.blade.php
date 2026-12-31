@extends('layouts.app')

@section('title', 'My Prescriptions')
@section('page_title', 'My Digital Prescriptions')
@section('breadcrumb', 'Care / Prescriptions')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">My Medical Prescriptions</h4>
    <p class="text-secondary small mb-0">Access official verified digital prescriptions issued by your consulting doctors</p>
</div>

<!-- Search & Date Filter -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('patient.prescriptions.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by doctor name, diagnosis, medicine..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <input type="date" name="date" class="form-control" value="{{ request('date') }}" title="Filter by prescription date">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1 justify-content-center">Filter</button>
                <a href="{{ route('patient.prescriptions.index') }}" class="btn btn-outline-custom"><i class="bi bi-arrow-counterclockwise"></i></a>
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
                        <th>Consulting Physician</th>
                        <th>Diagnosis / Notes</th>
                        <th>Prescribed Medicines</th>
                        <th>Follow-up Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($prescriptions as $rx)
                        <tr>
                            <td>
                                <span class="badge bg-primary fs-6">{{ $rx->getPrescriptionCode() }}</span>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $rx->prescription_date->format('M d, Y') }}</div>
                                <small class="text-muted">{{ $rx->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">Dr. {{ $rx->doctor->user->name }}</div>
                                <small class="text-muted">{{ $rx->doctor->specialization }} &bull; {{ $rx->doctor->department }}</small>
                            </td>
                            <td>{{ Str::limit($rx->diagnosis_notes, 40) }}</td>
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
                                    <span class="text-muted small">None</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('patient.prescriptions.show', $rx->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Prescription">
                                        <i class="bi bi-eye me-1"></i> View
                                    </a>
                                    <a href="{{ route('patient.prescriptions.print', $rx->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Print Prescription">
                                        <i class="bi bi-printer me-1"></i> Print
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-prescription2 fs-1 text-secondary d-block mb-2"></i>
                                <h6>No prescription records found</h6>
                                <p class="small mb-0">You do not have any prescriptions matching these search filters.</p>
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
