@extends('layouts.app')

@section('title', 'Medical Categories')
@section('page_title', 'Browse Medical Categories')
@section('breadcrumb', 'Health Portal / Medical Categories')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">Specialist Medical Categories</h4>
        <p class="text-muted small mb-0">Select a specialty category to browse verified doctors or book an appointment directly</p>
    </div>
    <form method="GET" action="{{ route('patient.categories.index') }}" class="d-flex gap-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search specialty or department..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-sm btn-primary-custom">Search</button>
        @if(request('search'))
            <a href="{{ route('patient.categories.index') }}" class="btn btn-sm btn-outline-custom"><i class="bi bi-arrow-counterclockwise"></i></a>
        @endif
    </form>
</div>

<div class="row g-4">
    @forelse($categories as $category)
        <div class="col-xl-4 col-md-6">
            <div class="card card-custom h-100">
                <div class="card-body-custom d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="stat-icon-wrapper stat-icon-primary" style="width: 52px; height: 52px; font-size: 1.5rem;">
                            <i class="bi {{ $category->icon ?: 'bi-heart-pulse' }}"></i>
                        </div>
                        <span class="badge bg-success-light text-success border border-success-subtle">
                            {{ $category->approved_doctors_count }} {{ Str::plural('Doctor', $category->approved_doctors_count) }} Available
                        </span>
                    </div>

                    <h5 class="fw-bold mb-1">{{ $category->name }}</h5>
                    <div class="small text-teal fw-semibold mb-2"><i class="bi bi-building me-1"></i>{{ $category->department }}</div>
                    <p class="text-muted small mb-4">{{ $category->description ?: 'Consult verified specialists in this clinical department.' }}</p>

                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('patient.doctors.index', ['category_id' => $category->id]) }}" class="btn btn-outline-custom btn-sm flex-grow-1 justify-content-center">
                            <i class="bi bi-search me-1"></i> Find Doctors
                        </a>
                        <a href="{{ route('patient.appointments.create', ['category_id' => $category->id]) }}" class="btn btn-primary-custom btn-sm flex-grow-1 justify-content-center">
                            <i class="bi bi-calendar-plus me-1"></i> Book Visit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-custom text-center py-5 text-muted">
                <i class="bi bi-grid fs-1 text-secondary d-block mb-2"></i>
                <h6>No medical categories found</h6>
                <p class="small mb-0">Try clearing your search query.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection
