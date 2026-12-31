@extends('layouts.app')

@section('title', 'Doctor Approvals')
@section('page_title', 'Doctor Verification & Approval Queue')
@section('breadcrumb', 'Clinical Staff / Approvals')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Pending Medical License Approvals</h4>
    <p class="text-muted small mb-0">Review submitted practitioner qualifications, medical council registration numbers, and grant prescription authority</p>
</div>

<!-- Pending Approvals Queue -->
<div class="card card-custom mb-4">
    <div class="card-header-custom bg-warning bg-opacity-10">
        <h5 class="text-warning-emphasis"><i class="bi bi-shield-exclamation text-warning"></i> Verification Queue ({{ $pendingDoctors->count() }} Pending)</h5>
        <span class="badge bg-warning text-dark">Action Required</span>
    </div>
    <div class="card-body-custom p-0">
        @if($pendingDoctors->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-check-circle-fill text-success fs-1 d-block mb-3"></i>
                <h5>All Doctor Applications Processed!</h5>
                <p class="small mb-0">There are no pending doctor registration requests in the review queue.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>Medical Reg. No</th>
                            <th>Qualifications</th>
                            <th>Specialization & Dept</th>
                            <th>Experience</th>
                            <th>Submission Date</th>
                            <th class="text-end">Verification Decision</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingDoctors as $doc)
                            <tr>
                                <td>
                                    <div class="fw-bold fs-6">Dr. {{ $doc->user->name }}</div>
                                    <div class="small text-muted"><i class="bi bi-envelope me-1"></i>{{ $doc->user->email }}</div>
                                    <div class="small text-muted"><i class="bi bi-telephone me-1"></i>{{ $doc->user->phone }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace fs-6 px-2 py-1">
                                        {{ $doc->medical_registration_number }}
                                    </span>
                                </td>
                                <td><span class="badge bg-info-subtle text-info-emphasis border">{{ $doc->qualification }}</span></td>
                                <td>
                                    <div class="fw-semibold text-primary">{{ $doc->specialization }}</div>
                                    <small class="text-muted">{{ $doc->department }}</small>
                                </td>
                                <td>{{ $doc->years_of_experience }} Years</td>
                                <td>{{ $doc->created_at->format('M d, Y H:i') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <!-- Approve Button Form -->
                                        <form action="{{ route('admin.doctors.approve', $doc->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success px-3 fw-semibold shadow-sm" onclick="return confirm('Verify and grant prescription issuing permissions to Dr. {{ $doc->user->name }}?')">
                                                <i class="bi bi-check-lg me-1"></i> Approve Doctor
                                            </button>
                                        </form>

                                        <!-- Reject Modal Trigger -->
                                        <button type="button" class="btn btn-sm btn-outline-danger px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $doc->id }}">
                                            <i class="bi bi-x-lg me-1"></i> Reject
                                        </button>
                                    </div>

                                    <!-- Reject Reason Modal -->
                                    <div class="modal fade text-start" id="rejectModal{{ $doc->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.doctors.reject', $doc->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title h6 fw-bold text-danger"><i class="bi bi-exclamation-triangle me-1"></i> Reject Application - Dr. {{ $doc->user->name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p class="small text-muted mb-3">Provide a clear clinical reason why this practitioner's registration is being declined:</p>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold">Reason for Rejection *</label>
                                                            <textarea name="reason" class="form-control" rows="3" placeholder="e.g. Medical registration number could not be validated with state medical council." required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-sm btn-danger">Confirm Rejection</button>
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
                Showing all {{ $pendingDoctors->count() }} pending {{ Str::plural('application', $pendingDoctors->count()) }}
            </div>
        @endif
    </div>
</div>

<!-- Recent Approval History -->
<div class="card card-custom">
    <div class="card-header-custom">
        <h5><i class="bi bi-clock-history text-primary"></i> Recently Processed Applications</h5>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Practitioner</th>
                        <th>Medical Reg No.</th>
                        <th>Specialization</th>
                        <th>Status</th>
                        <th>Account Access</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentDecisions as $item)
                        <tr>
                            <td>
                                <div class="fw-bold">Dr. {{ $item->user->name }}</div>
                                <small class="text-muted">{{ $item->user->email }}</small>
                            </td>
                            <td><code>{{ $item->medical_registration_number }}</code></td>
                            <td>{{ $item->specialization }} &bull; {{ $item->department }}</td>
                            <td>
                                @if($item->approval_status === 'approved')
                                    <span class="badge bg-success-light text-success border border-success-subtle"><i class="bi bi-check2-circle me-1"></i>Approved</span>
                                @else
                                    <span class="badge bg-danger-light text-danger border border-danger-subtle"><i class="bi bi-x-circle me-1"></i>Rejected</span>
                                @endif
                            </td>
                            <td>
                                @if($item->user->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <form action="{{ route('admin.doctors.toggleStatus', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $item->user->status === 'active' ? 'btn-outline-warning' : 'btn-outline-success' }} py-1 px-2" title="Toggle Access">
                                        <i class="bi {{ $item->user->status === 'active' ? 'bi-pause-circle me-1' : 'bi-play-circle me-1' }}"></i>
                                        {{ $item->user->status === 'active' ? 'Suspend' : 'Activate' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted small">No recent approval decisions.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
