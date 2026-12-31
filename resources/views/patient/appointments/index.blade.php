@extends('layouts.app')

@section('title', 'My Appointments')
@section('page_title', 'My Appointment Records')
@section('breadcrumb', 'Care / Appointments')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">My Medical Consultations</h4>
        <p class="text-muted small mb-0">View scheduled appointments, booking request statuses, and linked digital prescriptions</p>
    </div>
    <a href="{{ route('patient.appointments.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-calendar-plus me-1"></i> Book New Appointment
    </a>
</div>

<!-- Filters -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('patient.appointments.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Confirmation</option>
                    <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted / Scheduled</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Declined</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-md-4">
                <input type="date" name="date" class="form-control" value="{{ request('date') }}" title="Filter by date">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1 justify-content-center">Filter</button>
                <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-custom"><i class="bi bi-arrow-counterclockwise"></i></a>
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
                        <th>Consulting Physician</th>
                        <th>Department</th>
                        <th>Reason for Visit</th>
                        <th>Status</th>
                        <th>Digital Rx</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $item)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $item->appointment_date->format('M d, Y') }}</div>
                                <small class="text-primary fw-semibold"><i class="bi bi-clock me-1"></i>{{ $item->appointment_time }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">Dr. {{ $item->doctor->user->name }}</div>
                                <small class="text-muted">{{ $item->doctor->qualification }} &bull; {{ $item->doctor->specialization }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $item->doctor->department }}</span></td>
                            <td>
                                <div>{{ $item->reason }}</div>
                                @if($item->rejection_reason)
                                    <small class="text-danger d-block mt-1">Declined: {{ $item->rejection_reason }}</small>
                                @endif
                            </td>
                            <td>{!! $item->status_badge !!}</td>
                            <td>
                                @if($item->prescription)
                                    <a href="{{ route('patient.prescriptions.show', $item->prescription->id) }}" class="badge bg-success-light text-success border border-success-subtle text-decoration-none">
                                        <i class="bi bi-file-medical me-1"></i>{{ $item->prescription->getPrescriptionCode() }}
                                    </a>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if(in_array($item->status, ['pending', 'accepted']))
                                    <form action="{{ route('patient.appointments.cancel', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this appointment request?')" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Cancel Appointment">
                                            <i class="bi bi-x-circle me-1"></i> Cancel
                                        </button>
                                    </form>
                                @elseif($item->status === 'completed' && $item->prescription)
                                    <a href="{{ route('patient.prescriptions.show', $item->prescription->id) }}" class="btn btn-sm btn-primary-custom py-1 px-2">
                                        <i class="bi bi-eye me-1"></i> View Rx
                                    </a>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x fs-1 text-secondary d-block mb-2"></i>
                                <h6>No appointment records found</h6>
                                <p class="small mb-0">You have not booked any appointments matching the selected filters.</p>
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
