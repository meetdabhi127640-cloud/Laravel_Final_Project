@extends('layouts.app')

@section('title', 'Category - ' . $category->name)
@section('page_title', $category->name)
@section('breadcrumb', 'Medical Categories / Details')

@section('content')
<div class="card card-custom mb-4">
    <div class="card-body-custom">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper stat-icon-teal" style="width: 60px; height: 60px; font-size: 1.8rem;">
                    <i class="bi {{ $category->icon ?: 'bi-heart-pulse' }}"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="fw-bold mb-0">{{ $category->name }}</h4>
                        @if($category->is_active)
                            <span class="badge bg-success-light text-success border border-success-subtle">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-0 mt-1">
                        <strong>Department:</strong> {{ $category->department }} &bull;
                        <strong>Slug:</strong> <code>{{ $category->slug }}</code>
                    </p>
                    @if($category->description)
                        <p class="text-muted small mb-0 mt-1">{{ $category->description }}</p>
                    @endif
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.doctors.create', ['category_id' => $category->id]) }}" class="btn btn-teal-custom btn-sm">
                    <i class="bi bi-person-plus me-1"></i> Add Doctor to Category
                </a>
                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-outline-custom btn-sm">
                    <i class="bi bi-pencil me-1"></i> Edit Category
                </a>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-custom btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Assigned Doctors -->
<div class="card card-custom mb-4">
    <div class="card-header-custom">
        <h5><i class="bi bi-hospital text-teal"></i> Assigned Doctors ({{ $category->doctors_count }})</h5>
        <span class="badge bg-light text-primary border">{{ $category->approved_doctors_count }} Approved &amp; Active</span>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Practitioner</th>
                        <th>Qualifications</th>
                        <th>Reg No.</th>
                        <th>Experience</th>
                        <th>Approval</th>
                        <th>Account</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($category->doctors as $doc)
                        <tr>
                            <td>
                                <div class="fw-bold">Dr. {{ $doc->user->name }}</div>
                                <small class="text-muted">{{ $doc->user->email }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $doc->qualification }}</span></td>
                            <td><code>{{ $doc->medical_registration_number }}</code></td>
                            <td>{{ $doc->years_of_experience }} Years</td>
                            <td>
                                @if($doc->approval_status === 'approved')
                                    <span class="badge bg-success-light text-success border border-success-subtle">Approved</span>
                                @elseif($doc->approval_status === 'pending')
                                    <span class="badge bg-warning-light text-warning border border-warning-subtle">Pending</span>
                                @else
                                    <span class="badge bg-danger-light text-danger border border-danger-subtle">Rejected</span>
                                @endif
                            </td>
                            <td>
                                @if($doc->user->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.doctors.show', $doc->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.doctors.edit', $doc->id) }}" class="btn btn-sm btn-outline-secondary py-1 px-2">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted small">
                                No doctors assigned to this category yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Recent Appointments in Category -->
<div class="card card-custom">
    <div class="card-header-custom">
        <h5><i class="bi bi-calendar-check text-primary"></i> Recent Appointments in {{ $category->name }} ({{ $category->appointments_count }})</h5>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date &amp; Time</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($category->appointments as $appt)
                        <tr>
                            <td>#{{ $appt->id }}</td>
                            <td>{{ $appt->appointment_date->format('M d, Y') }} at {{ $appt->appointment_time }}</td>
                            <td>{{ $appt->patient->full_name }}</td>
                            <td>Dr. {{ $appt->doctor->user->name }}</td>
                            <td>{{ Str::limit($appt->reason, 35) }}</td>
                            <td>{!! $appt->status_badge !!}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.appointments.show', $appt->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted small">
                                No appointments recorded under this category yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
