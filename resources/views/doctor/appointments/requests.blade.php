@extends('layouts.app')

@section('title', 'Appointment Requests')
@section('page_title', 'Patient Appointment Requests')
@section('breadcrumb', 'Doctor / Appointment Requests')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Incoming Consultation Requests</h4>
    <p class="text-muted small mb-0">Review booking requests from patients and accept or decline with clinical rationale</p>
</div>

<div class="card card-custom">
    <div class="card-header-custom">
        <h5><i class="bi bi-inbox-fill text-warning"></i> Pending Requests ({{ $requests->count() }})</h5>
    </div>
    <div class="card-body-custom p-0">
        @if($requests->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-check-circle-fill text-success fs-1 d-block mb-3"></i>
                <h5>No Pending Requests</h5>
                <p class="small mb-0">You have no new appointment requests awaiting decision.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Patient Name & Ref</th>
                            <th>Requested Date</th>
                            <th>Time Slot</th>
                            <th>Reason for Visit</th>
                            <th>Additional Notes</th>
                            <th>Requested On</th>
                            <th class="text-end">Decision</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $item)
                            <tr>
                                <td>
                                    <div class="fw-bold fs-6">{{ $item->patient->full_name }}</div>
                                    <span class="badge bg-light text-primary border">{{ $item->patient->patient_reference }}</span>
                                    <div class="small text-muted mt-1">{{ $item->patient->gender ?? 'N/A' }} &bull; {{ $item->patient->date_of_birth ? $item->patient->date_of_birth->age . ' yrs' : '' }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->appointment_date->format('l') }}</div>
                                    <div class="text-primary">{{ $item->appointment_date->format('M d, Y') }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fs-6"><i class="bi bi-clock me-1"></i>{{ $item->appointment_time }}</span>
                                </td>
                                <td>{{ $item->reason }}</td>
                                <td>
                                    <span class="text-muted small">{{ $item->notes ?? 'None provided' }}</span>
                                </td>
                                <td><small class="text-muted">{{ $item->created_at->diffForHumans() }}</small></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <form action="{{ route('doctor.appointments.accept', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success px-3 fw-semibold">
                                                <i class="bi bi-check-lg me-1"></i> Accept
                                            </button>
                                        </form>

                                        <button type="button" class="btn btn-sm btn-outline-danger px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#declineModal{{ $item->id }}">
                                            <i class="bi bi-x-lg me-1"></i> Decline
                                        </button>
                                    </div>

                                    <!-- Decline Modal -->
                                    <div class="modal fade text-start" id="declineModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('doctor.appointments.reject', $item->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title h6 fw-bold text-danger">Decline Request for {{ $item->patient->full_name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold">Reason for Declining *</label>
                                                            <textarea name="reason" class="form-control" rows="3" placeholder="e.g. Schedule fully committed. Please re-book on Thursday." required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-sm btn-danger">Confirm Decline</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top text-muted small">
                Showing all {{ $requests->count() }} pending {{ Str::plural('request', $requests->count()) }}
            </div>
        @endif
    </div>
</div>
@endsection
