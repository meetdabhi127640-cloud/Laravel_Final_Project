@extends('layouts.app')

@section('title', 'Patient Management')
@section('page_title', 'Patients Directory')
@section('breadcrumb', 'Clinical Records / Patients')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">Registered Patients</h4>
        <p class="text-muted small mb-0">Manage patient demographics, references, appointments and prescriptions</p>
    </div>
    <a href="{{ route('admin.patients.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-person-plus me-1"></i> Add New Patient
    </a>
</div>

<!-- Search & Filters Card -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('admin.patients.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by name, reference (PAT-...), email, phone..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="gender" class="form-select">
                    <option value="">All Genders</option>
                    <option value="Male" {{ request('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ request('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ request('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1 justify-content-center">Filter</button>
                <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-custom" title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Patients Table -->
<div class="card card-custom">
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Patient ID</th>
                        <th>Reference</th>
                        <th>Full Name</th>
                        <th>Contact Info</th>
                        <th>Gender / Age</th>
                        <th>Status</th>
                        <th>Appointments</th>
                        <th>Prescriptions</th>
                        <th>Registration Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $patient)
                        <tr>
                            <td>#{{ $patient->id }}</td>
                            <td><span class="badge bg-light text-primary border fw-bold">{{ $patient->patient_reference }}</span></td>
                            <td>
                                <div class="fw-bold">{{ $patient->full_name }}</div>
                                @if($patient->address)
                                    <small class="text-muted text-truncate d-block" style="max-width: 180px;">{{ $patient->address }}</small>
                                @endif
                            </td>
                            <td>
                                <div><i class="bi bi-envelope me-1 text-muted small"></i>{{ $patient->user->email ?? 'N/A' }}</div>
                                <small class="text-muted"><i class="bi bi-telephone me-1"></i>{{ $patient->user->phone ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <div>{{ $patient->gender ?? 'Not Specified' }}</div>
                                <small class="text-muted">
                                    {{ $patient->date_of_birth ? $patient->date_of_birth->age . ' yrs (' . $patient->date_of_birth->format('Y') . ')' : 'DOB N/A' }}
                                </small>
                            </td>
                            <td>
                                @if($patient->user && $patient->user->status === 'active')
                                    <span class="badge bg-success-light text-success border border-success-subtle"><i class="bi bi-check-circle me-1"></i>Active</span>
                                @else
                                    <span class="badge bg-danger-light text-danger border border-danger-subtle"><i class="bi bi-x-circle me-1"></i>Inactive</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $patient->appointments->count() }} visits</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-primary border">{{ $patient->prescriptions->count() }} Rx</span>
                            </td>
                            <td>{{ $patient->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.patients.show', $patient->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Patient Profile">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.patients.edit', $patient->id) }}" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Edit Patient Details">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.patients.destroy', $patient->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete patient {{ $patient->full_name }}? All related appointments and prescriptions will also be removed.')" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete Patient">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 text-secondary d-block mb-2"></i>
                                <h6>No patients found</h6>
                                <p class="small mb-0">Try adjusting your search criteria or register a new patient.</p>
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
