@extends('layouts.app')

@section('title', 'Appointment Management')
@section('page_title', 'All Hospital Appointments')
@section('breadcrumb', 'Clinical Records / Appointments')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Appointment Schedule & Records</h4>
    <p class="text-muted small mb-0">Monitor patient booking requests, consultation statuses, and physician assignments</p>
</div>

<!-- Search & Filters Card -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('admin.appointments.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Search by patient, doctor, reason..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="doctor_id" class="form-select">
                    <option value="">All Doctors</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}" {{ request('doctor_id') == $doc->id ? 'selected' : '' }}>Dr. {{ $doc->user->name }} ({{ $doc->specialization }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date" class="form-control" value="{{ request('date') }}" title="Filter by Date">
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-primary-custom flex-grow-1 justify-content-center px-2">Filter</button>
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-custom px-2" title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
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
                        <th>ID</th>
                        <th>Appointment Date & Time</th>
                        <th>Patient</th>
                        <th>Assigned Doctor</th>
                        <th>Department</th>
                        <th>Reason for Visit</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appt)
                        <tr>
                            <td>#{{ $appt->id }}</td>
                            <td>
                                <div class="fw-bold">{{ $appt->appointment_date->format('M d, Y') }}</div>
                                <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $appt->appointment_time }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $appt->patient->full_name }}</div>
                                <small class="text-muted">{{ $appt->patient->patient_reference }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">Dr. {{ $appt->doctor->user->name }}</div>
                                <small class="text-muted">{{ $appt->doctor->specialization }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $appt->doctor->department }}</span></td>
                            <td>
                                <span>{{ Str::limit($appt->reason, 35) }}</span>
                                @if($appt->notes)
                                    <i class="bi bi-info-circle text-muted ms-1" title="{{ $appt->notes }}"></i>
                                @endif
                            </td>
                            <td>{!! $appt->status_badge !!}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.appointments.show', $appt->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(in_array($appt->status, ['pending', 'accepted']))
                                        <button type="button" class="btn btn-sm btn-outline-warning py-1 px-2" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $appt->id }}" title="Cancel Appointment">
                                            <i class="bi bi-slash-circle"></i>
                                        </button>

                                        <!-- Cancel Modal -->
                                        <div class="modal fade text-start" id="cancelModal{{ $appt->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('admin.appointments.cancel', $appt->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header">
                                                            <h5 class="modal-title h6 fw-bold text-danger">Cancel Appointment #{{ $appt->id }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p class="small text-muted mb-2">Are you sure you want to cancel this appointment between <strong>{{ $appt->patient->full_name }}</strong> and <strong>Dr. {{ $appt->doctor->user->name }}</strong>?</p>
                                                            <div class="mb-3">
                                                                <label class="form-label small fw-semibold">Reason for Cancellation</label>
                                                                <input type="text" name="reason" class="form-control" placeholder="e.g. Doctor emergency leave" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-sm btn-warning">Confirm Cancellation</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <form action="{{ route('admin.appointments.destroy', $appt->id) }}" method="POST" onsubmit="return confirm('Delete appointment record #{{ $appt->id }}?')" class="d-inline">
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
                                <i class="bi bi-calendar-x fs-1 text-secondary d-block mb-2"></i>
                                <h6>No appointments found</h6>
                                <p class="small mb-0">Try clearing filters or search queries.</p>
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
