@extends('layouts.app')

@section('title', 'My Appointments')
@section('page_title', 'Confirmed & Past Appointments')
@section('breadcrumb', 'Doctor / My Appointments')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">My Patient Appointments</h4>
        <p class="text-muted small mb-0">Track confirmed clinical consultations, mark completed, and generate prescriptions</p>
    </div>
    <a href="{{ route('doctor.prescriptions.create') }}" class="btn btn-teal-custom">
        <i class="bi bi-plus-circle me-1"></i> Create Prescription
    </a>
</div>

<!-- Filters Card -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('doctor.appointments.my') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by patient name, reference, reason..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted / Scheduled</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date" class="form-control" value="{{ request('date') }}" title="Filter by date">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-teal-custom flex-grow-1 justify-content-center">Filter</button>
                <a href="{{ route('doctor.appointments.my') }}" class="btn btn-outline-custom"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Appointments Table -->
<div class="card card-custom">
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Patient Name & Ref</th>
                        <th>Reason for Visit</th>
                        <th>Notes / Rejection</th>
                        <th>Status</th>
                        <th>Prescription</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appt)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $appt->appointment_date->format('M d, Y') }}</div>
                                <small class="text-primary fw-semibold"><i class="bi bi-clock me-1"></i>{{ $appt->appointment_time }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $appt->patient->full_name }}</div>
                                <span class="badge bg-light text-primary border">{{ $appt->patient->patient_reference }}</span>
                            </td>
                            <td>{{ $appt->reason }}</td>
                            <td>
                                @if($appt->rejection_reason)
                                    <span class="text-danger small">{{ $appt->rejection_reason }}</span>
                                @elseif($appt->notes)
                                    <span class="text-muted small">{{ Str::limit($appt->notes, 30) }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>{!! $appt->status_badge !!}</td>
                            <td>
                                @if($appt->prescription)
                                    <a href="{{ route('doctor.prescriptions.show', $appt->prescription->id) }}" class="badge bg-success-light text-success border border-success-subtle text-decoration-none">
                                        <i class="bi bi-check-circle me-1"></i>{{ $appt->prescription->getPrescriptionCode() }}
                                    </a>
                                @else
                                    <span class="text-muted small">Not Issued</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    @if($appt->status === 'accepted')
                                        <form action="{{ route('doctor.appointments.complete', $appt->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success py-1 px-2" title="Mark Consultation Completed">
                                                <i class="bi bi-check2"></i> Complete
                                            </button>
                                        </form>
                                        <a href="{{ route('doctor.prescriptions.create', ['appointment_id' => $appt->id, 'patient_id' => $appt->patient_id]) }}" class="btn btn-sm btn-teal-custom py-1 px-2" title="Issue Prescription">
                                            <i class="bi bi-prescription2 me-1"></i> Issue Rx
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x fs-1 text-secondary d-block mb-2"></i>
                                <h6>No appointments found</h6>
                                <p class="small mb-0">No appointments match your filter settings.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top text-muted small">
            Showing all {{ $appointments->count() }} {{ Str::plural('appointment', $appointments->count()) }}
        </div>
    </div>
</div>
@endsection
