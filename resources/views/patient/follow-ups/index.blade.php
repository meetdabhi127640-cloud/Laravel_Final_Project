@extends('layouts.app')

@section('title', 'My Follow-up Schedule')
@section('page_title', 'My Follow-up Consultations')
@section('breadcrumb', 'Care / Follow-up Schedule')

@section('content')
<!-- Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card primary">
            <div class="stat-icon-wrapper stat-icon-primary"><i class="bi bi-calendar-event"></i></div>
            <div class="stat-content">
                <div class="stat-label">Total Follow-ups</div>
                <h3 class="stat-number">{{ $totalFollowUps }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card teal">
            <div class="stat-icon-wrapper stat-icon-teal"><i class="bi bi-clock-history"></i></div>
            <div class="stat-content">
                <div class="stat-label">Active Reminders</div>
                <h3 class="stat-number text-teal">{{ $upcomingCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card success">
            <div class="stat-icon-wrapper stat-icon-success"><i class="bi bi-check2-circle"></i></div>
            <div class="stat-content">
                <div class="stat-label">Completed Consultations</div>
                <h3 class="stat-number text-success">{{ $completedCount }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('patient.follow-ups.index') }}" class="row g-2 align-items-center">
            <div class="col-md-9">
                <select name="status" class="form-select">
                    <option value="">All Follow-up Statuses</option>
                    <option value="upcoming" {{ request('status') === 'upcoming' ? 'selected' : '' }}>Upcoming Schedule</option>
                    <option value="due_today" {{ request('status') === 'due_today' ? 'selected' : '' }}>Due Today</option>
                    <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>Overdue</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed Consultations</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1 justify-content-center">Filter</button>
                <a href="{{ route('patient.follow-ups.index') }}" class="btn btn-outline-custom"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Follow-ups Table -->
<div class="card card-custom">
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Follow-up Date</th>
                        <th>Consulting Physician</th>
                        <th>Department</th>
                        <th>Prescribed Medicine</th>
                        <th>Prescription Link</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($followUps as $item)
                        <tr>
                            <td>
                                <div class="fw-bold fs-6">{{ $item->follow_up_date->format('M d, Y') }}</div>
                                <small class="text-muted">{{ $item->follow_up_date->diffForHumans() }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">Dr. {{ $item->doctor->user->name }}</div>
                                <small class="text-muted">{{ $item->doctor->qualification }} &bull; {{ $item->doctor->specialization }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $item->doctor->department }}</span></td>
                            <td>
                                @if($item->prescription && $item->prescription->medicines->isNotEmpty())
                                    <span class="text-primary fw-semibold">{{ $item->prescription->medicines->first()->medicine_name }}</span>
                                    @if($item->prescription->medicines->count() > 1)
                                        <small class="text-muted">+{{ $item->prescription->medicines->count() - 1 }} more</small>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('patient.prescriptions.show', $item->prescription_id) }}" class="text-decoration-none fw-semibold">
                                    {{ $item->prescription->getPrescriptionCode() }}
                                </a>
                            </td>
                            <td>{!! $item->status_badge !!}</td>
                            <td class="text-end">
                                <a href="{{ route('patient.prescriptions.show', $item->prescription_id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Prescription">
                                    <i class="bi bi-eye me-1"></i> View Rx
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-event fs-1 text-secondary d-block mb-2"></i>
                                <h6>No follow-up dates scheduled</h6>
                                <p class="small mb-0">Follow-up reminders set by your doctors will appear here automatically.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top text-muted small">
            Showing all {{ $followUps->count() }} {{ Str::plural('follow-up', $followUps->count()) }}
        </div>
    </div>
</div>
@endsection
