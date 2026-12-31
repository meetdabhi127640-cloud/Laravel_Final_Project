@extends('layouts.app')

@section('title', 'Medical Categories')
@section('page_title', 'Hospital Medical Categories')
@section('breadcrumb', 'Doctor Workspace / Medical Categories')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">Clinical Specialties &amp; Categories</h4>
        <p class="text-muted small mb-0">
            Active medical categories managed by Administration. Your assigned category:
            <strong class="text-teal">{{ $doctor->category?->name ?? $doctor->specialization }}</strong>
        </p>
    </div>
    <div class="d-flex gap-2">
        <form method="GET" action="{{ route('doctor.categories.index') }}" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search category or department..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-sm btn-teal-custom">Search</button>
            @if(request('search'))
                <a href="{{ route('doctor.categories.index') }}" class="btn btn-sm btn-outline-custom"><i class="bi bi-arrow-counterclockwise"></i></a>
            @endif
        </form>
        <a href="{{ route('doctor.profile.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil me-1"></i> Update My Category
        </a>
    </div>
</div>

<div class="row g-3">
    @forelse($categories as $category)
        @php
            $isOwnCategory = $doctor->category_id === $category->id || strcasecmp($doctor->specialization, $category->name) === 0;
        @endphp
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card card-custom h-100 {{ $isOwnCategory ? 'border-primary shadow-sm' : '' }}">
                <div class="card-body-custom d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="stat-icon-wrapper stat-icon-teal" style="width: 46px; height: 46px; font-size: 1.35rem;">
                            <i class="bi {{ $category->icon ?: 'bi-heart-pulse' }}"></i>
                        </div>
                        <div class="d-flex flex-column align-items-end gap-1">
                            @if($isOwnCategory)
                                <span class="badge bg-primary"><i class="bi bi-check2-circle me-1"></i>Your Category</span>
                            @endif
                            <span class="badge bg-light text-dark border">{{ $category->approved_doctors_count }} {{ Str::plural('Doctor', $category->approved_doctors_count) }}</span>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $category->name }}</h5>
                    <div class="small text-teal fw-semibold mb-2"><i class="bi bi-building me-1"></i>{{ $category->department }}</div>
                    <p class="text-muted small mb-0 mt-auto">{{ $category->description ?: 'Active clinical specialty category.' }}</p>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-custom text-center py-5 text-muted">
                <i class="bi bi-grid fs-1 text-secondary d-block mb-2"></i>
                <h6>No matching medical categories found</h6>
            </div>
        </div>
    @endforelse
</div>
@endsection
