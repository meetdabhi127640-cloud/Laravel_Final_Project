@extends('layouts.app')

@section('title', 'Doctor Management')
@section('page_title', 'Hospital Doctors Directory')
@section('breadcrumb', 'Clinical Staff / Doctors')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">Medical Practitioners</h4>
        <p class="text-muted small mb-0">Oversee doctor credentials, clinical departments, approvals, and consultation activity</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.doctors.approvals') }}" class="btn btn-warning btn-sm fw-semibold">
            <i class="bi bi-patch-check me-1"></i> Pending Approvals
        </a>
        <a href="{{ route('admin.doctors.create') }}" class="btn btn-teal-custom btn-sm">
            <i class="bi bi-person-badge me-1"></i> Add Doctor
        </a>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('admin.doctors.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by name, email, reg no..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">All Medical Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="approval_status" class="form-select">
                    <option value="">All Approvals</option>
                    <option value="approved" {{ request('approval_status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="pending" {{ request('approval_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="rejected" {{ request('approval_status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-teal-custom flex-grow-1 justify-content-center">Filter</button>
                <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-custom" title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Doctors Table -->
<div class="card card-custom">
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Doctor ID</th>
                        <th>Practitioner Name</th>
                        <th>Qualifications</th>
                        <th>Specialization & Dept</th>
                        <th>Medical Reg No.</th>
                        <th>Experience</th>
                        <th>Approval</th>
                        <th>Account Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($doctors as $doctor)
                        <tr>
                            <td>#{{ $doctor->id }}</td>
                            <td>
                                <div class="fw-bold">Dr. {{ $doctor->user->name }}</div>
                                <small class="text-muted">{{ $doctor->user->email }} &bull; {{ $doctor->user->phone }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $doctor->qualification }}</span></td>
                            <td>
                                <div class="fw-semibold text-primary">{{ $doctor->specialization }}</div>
                                <small class="text-muted">{{ $doctor->department }}</small>
                            </td>
                            <td><code>{{ $doctor->medical_registration_number }}</code></td>
                            <td>{{ $doctor->years_of_experience }} Yrs</td>
                            <td>
                                @if($doctor->approval_status === 'approved')
                                    <span class="badge bg-success-light text-success border border-success-subtle"><i class="bi bi-check2-circle me-1"></i>Approved</span>
                                @elseif($doctor->approval_status === 'pending')
                                    <span class="badge bg-warning-light text-warning border border-warning-subtle"><i class="bi bi-clock me-1"></i>Pending</span>
                                @else
                                    <span class="badge bg-danger-light text-danger border border-danger-subtle"><i class="bi bi-x-circle me-1"></i>Rejected</span>
                                @endif
                            </td>
                            <td>
                                @if($doctor->user->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.doctors.show', $doctor->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Doctor Profile">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.doctors.edit', $doctor->id) }}" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Edit Doctor">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.doctors.toggleStatus', $doctor->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $doctor->user->status === 'active' ? 'btn-outline-warning' : 'btn-outline-success' }} py-1 px-2" title="Toggle Active Status">
                                            <i class="bi {{ $doctor->user->status === 'active' ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.doctors.destroy', $doctor->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete Dr. {{ $doctor->user->name }}?')" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete Doctor">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-hospital fs-1 text-secondary d-block mb-2"></i>
                                <h6>No doctors found</h6>
                                <p class="small mb-0">Try adjusting your filters or register a new practitioner.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top text-muted small">
            Showing all {{ $doctors->count() }} {{ Str::plural('doctor', $doctors->count()) }}
        </div>
    </div>
</div>
@endsection
