@extends('layouts.app')

@section('title', 'My Patients')
@section('page_title', 'Assigned Patient Records')
@section('breadcrumb', 'Doctor / My Patients')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">My Clinical Patients</h4>
        <p class="text-muted small mb-0">Patients who have consulted with you or booked appointments under your specialty</p>
    </div>
    <form method="GET" action="{{ route('doctor.patients.index') }}" class="d-flex gap-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search patient name, reference..." value="{{ request('search') }}" style="min-width: 250px;">
        <button type="submit" class="btn btn-sm btn-teal-custom">Search</button>
    </form>
</div>

<div class="card card-custom">
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Patient Full Name</th>
                        <th>Contact Email & Phone</th>
                        <th>Gender / Age</th>
                        <th>Consultations with You</th>
                        <th>Prescriptions Issued</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $pt)
                        <tr>
                            <td><span class="badge bg-light text-primary border fw-bold">{{ $pt->patient_reference }}</span></td>
                            <td>
                                <div class="fw-bold">{{ $pt->full_name }}</div>
                                @if($pt->address)
                                    <small class="text-muted">{{ Str::limit($pt->address, 30) }}</small>
                                @endif
                            </td>
                            <td>
                                <div>{{ $pt->user->email }}</div>
                                <small class="text-muted">{{ $pt->user->phone ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <div>{{ $pt->gender ?? 'Not Specified' }}</div>
                                <small class="text-muted">{{ $pt->date_of_birth ? $pt->date_of_birth->age . ' yrs' : 'DOB N/A' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $pt->appointments->count() }} visits</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border"><i class="bi bi-capsule me-1 text-teal"></i>{{ $pt->prescriptions->count() }} Rx</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('doctor.patients.show', $pt->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Patient Clinical Record">
                                    <i class="bi bi-folder2-open me-1"></i> Medical Record
                                </a>
                                <a href="{{ route('doctor.prescriptions.create', ['patient_id' => $pt->id]) }}" class="btn btn-sm btn-teal-custom py-1 px-2" title="Create Prescription">
                                    <i class="bi bi-plus-circle me-1"></i> New Rx
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 text-secondary d-block mb-2"></i>
                                <h6>No assigned patients found</h6>
                                <p class="small mb-0">Patients who book appointments with you will automatically appear in this registry.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top text-muted small">
            Showing all {{ $patients->count() }} {{ Str::plural('patient', $patients->count()) }}
        </div>
    </div>
</div>
@endsection
