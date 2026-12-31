@extends('layouts.app')

@section('title', 'Find Doctors')
@section('page_title', 'Hospital Doctors Directory')
@section('breadcrumb', 'Care Network / Find Doctors')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Consult With Specialist Doctors</h4>
    <p class="text-muted small mb-0">Browse verified clinical specialists across multiple healthcare departments and schedule consultations</p>
</div>

<!-- Quick Category Filter Pills -->
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('patient.doctors.index') }}" class="btn btn-sm {{ !request('category_id') ? 'btn-primary-custom' : 'btn-outline-custom' }}">
        All Categories
    </a>
    @foreach($categories as $category)
        <a href="{{ route('patient.doctors.index', ['category_id' => $category->id]) }}" class="btn btn-sm {{ (string) request('category_id') === (string) $category->id ? 'btn-primary-custom' : 'btn-outline-custom' }}">
            <i class="bi {{ $category->icon ?: 'bi-heart-pulse' }} me-1"></i>{{ $category->name }} ({{ $category->approved_doctors_count }})
        </a>
    @endforeach
</div>

<!-- Search & Department Filters -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('patient.doctors.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search doctor by name, specialty, department..." value="{{ request('search') }}">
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
                <select name="department" class="form-select">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1 justify-content-center">Search</button>
                <a href="{{ route('patient.doctors.index') }}" class="btn btn-outline-custom"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Doctors Grid Cards -->
<div class="row g-4 mb-4">
    @forelse($doctors as $doc)
        <div class="col-lg-4 col-md-6">
            <div class="card card-custom h-100">
                <div class="card-body-custom d-flex flex-column">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="stat-icon-wrapper stat-icon-teal" style="width: 58px; height: 58px; font-size: 1.7rem;">
                            <i class="bi bi-hospital"></i>
                        </div>
                        <div>
                            <span class="badge bg-success-light text-success border border-success-subtle mb-1">
                                <i class="bi bi-check2-circle me-1"></i>Verified Doctor
                            </span>
                            <h5 class="fw-bold mb-0">Dr. {{ $doc->user->name }}</h5>
                            <small class="text-muted">{{ $doc->qualification }}</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="badge bg-light text-primary border mb-1 fs-6 fw-semibold">{{ $doc->specialization }}</div>
                        <div class="small text-muted"><i class="bi bi-building me-1"></i>{{ $doc->department }}</div>
                    </div>

                    <div class="row g-2 small text-muted border-top border-bottom py-2 my-2">
                        <div class="col-6">
                            <strong>Experience:</strong> {{ $doc->years_of_experience }} Years
                        </div>
                        <div class="col-6 text-end">
                            <strong>Reg No:</strong> <code>{{ $doc->medical_registration_number }}</code>
                        </div>
                    </div>

                    <div class="mt-auto pt-3 d-flex gap-2">
                        <a href="{{ route('patient.doctors.show', $doc->id) }}" class="btn btn-outline-custom flex-grow-1 justify-content-center btn-sm">
                            View Profile
                        </a>
                        <a href="{{ route('patient.appointments.create', ['doctor_id' => $doc->id]) }}" class="btn btn-primary-custom flex-grow-1 justify-content-center btn-sm">
                            <i class="bi bi-calendar-plus me-1"></i> Book Visit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-custom text-center py-5">
                <i class="bi bi-hospital fs-1 text-secondary mb-3"></i>
                <h5>No Verified Doctors Found</h5>
                <p class="text-muted small mb-0">Try clearing your search query or selecting a different clinical department.</p>
            </div>
        </div>
    @endforelse
</div>

<div class="text-center text-muted small">
    Showing all {{ $doctors->count() }} verified {{ Str::plural('doctor', $doctors->count()) }}
</div>
@endsection
