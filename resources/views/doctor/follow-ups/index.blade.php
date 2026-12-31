@extends('layouts.app')

@section('title', 'Follow-up Schedule')
@section('page_title', 'Patient Follow-up Schedule')
@section('breadcrumb', 'Doctor / Follow-up Schedule')

@section('content')
<!-- Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="stat-content">
                <div class="stat-label">Total Scheduled</div>
                <h3 class="stat-number">{{ $totalCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="stat-content">
                <div class="stat-label">Due Today</div>
                <h3 class="stat-number text-warning">{{ $dueTodayCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card danger">
            <div class="stat-content">
                <div class="stat-label">Overdue</div>
                <h3 class="stat-number text-danger">{{ $overdueCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="stat-content">
                <div class="stat-label">Completed</div>
                <h3 class="stat-number text-success">{{ $completedCount }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('doctor.follow-ups.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search patient name, reference..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="upcoming" {{ request('status') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                    <option value="due_today" {{ request('status') === 'due_today' ? 'selected' : '' }}>Due Today</option>
                    <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>Overdue</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date" class="form-control" value="{{ request('date') }}" title="Follow-up Date">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-teal-custom flex-grow-1 justify-content-center">Filter</button>
                <a href="{{ route('doctor.follow-ups.index') }}" class="btn btn-outline-custom"><i class="bi bi-arrow-counterclockwise"></i></a>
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
                        <th>Patient Name & Reference</th>
                        <th>Prescribed Medicine</th>
                        <th>Prescription Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($followUps as $item)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $item->follow_up_date->format('M d, Y') }}</div>
                                <small class="text-muted">{{ $item->follow_up_date->diffForHumans() }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $item->patient->full_name }}</div>
                                <span class="badge bg-light text-primary border">{{ $item->patient->patient_reference }}</span>
                            </td>
                            <td>
                                @if($item->prescription && $item->prescription->medicines->isNotEmpty())
                                    <span class="text-teal fw-semibold">{{ $item->prescription->medicines->first()->medicine_name }}</span>
                                    @if($item->prescription->medicines->count() > 1)
                                        <small class="text-muted">+{{ $item->prescription->medicines->count() - 1 }} more</small>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $item->prescription->prescription_date->format('M d, Y') }}</td>
                            <td>{!! $item->status_badge !!}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('doctor.prescriptions.show', $item->prescription_id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Prescription">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($item->status !== 'completed')
                                        <form action="{{ route('doctor.follow-ups.complete', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success py-1 px-2">
                                                <i class="bi bi-check2 me-1"></i> Mark Consulted
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-event fs-1 text-secondary d-block mb-2"></i>
                                <h6>No patient follow-ups found</h6>
                                <p class="small mb-0">Follow-up reminders created when issuing prescriptions will show here.</p>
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
