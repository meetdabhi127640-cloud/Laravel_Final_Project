@extends('layouts.app')

@section('title', 'Medical Categories')
@section('page_title', 'Medical Categories Management')
@section('breadcrumb', 'Core Management / Medical Categories')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-1">Medical Categories &amp; Specialties</h4>
        <p class="text-muted small mb-0">Manage hospital categories shared across Admin, Doctor, and Patient portals</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary-custom btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Add New Category
    </a>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card primary">
            <div class="stat-icon-wrapper stat-icon-primary">
                <i class="bi bi-grid-fill"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Categories</div>
                <h3 class="stat-number">{{ number_format($totalCategories) }}</h3>
                <span class="stat-badge text-primary"><i class="bi bi-layers"></i> Configured Specialties</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card success">
            <div class="stat-icon-wrapper stat-icon-success">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Active Categories</div>
                <h3 class="stat-number text-success">{{ number_format($activeCategories) }}</h3>
                <span class="stat-badge text-success"><i class="bi bi-eye"></i> Visible in Booking</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card teal">
            <div class="stat-icon-wrapper stat-icon-teal">
                <i class="bi bi-person-badge"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Assigned Doctors</div>
                <h3 class="stat-number">{{ number_format($totalAssignedDoctors) }}</h3>
                <span class="stat-badge text-teal"><i class="bi bi-hospital"></i> Across Categories</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card primary">
            <div class="stat-icon-wrapper stat-icon-primary">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Categorized Visits</div>
                <h3 class="stat-number">{{ number_format($totalCategoryAppointments) }}</h3>
                <span class="stat-badge text-muted"><i class="bi bi-activity"></i> Tracked Bookings</span>
            </div>
        </div>
    </div>
</div>

<!-- Search & Filters -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by category name, department, description..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1 justify-content-center">Filter</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-custom" title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Categories Table -->
<div class="card card-custom">
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Clinical Department</th>
                        <th>Description</th>
                        <th>Doctors</th>
                        <th>Appointments</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="stat-icon-wrapper stat-icon-teal" style="width: 38px; height: 38px; font-size: 1.05rem;">
                                        <i class="bi {{ $category->icon ?: 'bi-heart-pulse' }}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $category->name }}</div>
                                        <small class="text-muted font-monospace">{{ $category->slug }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-primary border">{{ $category->department }}</span>
                            </td>
                            <td>
                                <span class="text-muted small">{{ Str::limit($category->description ?: 'No description added.', 55) }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $category->approved_doctors_count }} approved / {{ $category->doctors_count }} total
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $category->appointments_count }} bookings</span>
                            </td>
                            <td>
                                @if($category->is_active)
                                    <span class="badge bg-success-light text-success border border-success-subtle"><i class="bi bi-check-circle me-1"></i>Active</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border"><i class="bi bi-pause-circle me-1"></i>Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.categories.show', $category->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Category Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Edit Category">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.categories.toggleStatus', $category->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $category->is_active ? 'btn-outline-warning' : 'btn-outline-success' }} py-1 px-2" title="{{ $category->is_active ? 'Deactivate Category' : 'Activate Category' }}">
                                            <i class="bi {{ $category->is_active ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete medical category {{ $category->name }}?')" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete Category" {{ $category->doctors_count > 0 ? 'disabled' : '' }}>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-grid fs-1 text-secondary d-block mb-2"></i>
                                <h6>No medical categories found</h6>
                                <p class="small mb-0">Try clearing filters or click "Add New Category" to create one.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top text-muted small">
            Showing all {{ $categories->count() }} {{ Str::plural('category', $categories->count()) }}
        </div>
    </div>
</div>
@endsection
