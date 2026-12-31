@extends('layouts.app')

@section('title', 'Follow-up Schedule')
@section('page_title', 'Follow-up Consultation Schedule')
@section('breadcrumb', 'Clinical Care / Follow-up Schedule')

@section('content')
<!-- Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="stat-icon-wrapper stat-icon-primary"><i class="bi bi-calendar-event"></i></div>
            <div class="stat-content">
                <div class="stat-label">Upcoming</div>
                <h3 class="stat-number">{{ $upcomingCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="stat-icon-wrapper stat-icon-warning"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-content">
                <div class="stat-label">Due Today</div>
                <h3 class="stat-number text-warning">{{ $dueTodayCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card danger">
            <div class="stat-icon-wrapper stat-icon-danger"><i class="bi bi-clock-history"></i></div>
            <div class="stat-content">
                <div class="stat-label">Overdue</div>
                <h3 class="stat-number text-danger">{{ $overdueCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="stat-icon-wrapper stat-icon-success"><i class="bi bi-check2-circle"></i></div>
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
        <form method="GET" action="{{ route('admin.follow-ups.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Search patient, doctor, medicine..." value="{{ request('search') }}">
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
            <div class="col-md-3">
                <select name="doctor_id" class="form-select">
                    <option value="">All Doctors</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}" {{ request('doctor_id') == $doc->id ? 'selected' : '' }}>Dr. {{ $doc->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date" class="form-control" value="{{ request('date') }}" title="Follow-up Date">
            </div>
            <div class="col-md-1 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom flex-grow-1 justify-content-center"><i class="bi bi-funnel"></i></button>
                <a href="{{ route('admin.follow-ups.index') }}" class="btn btn-outline-custom"><i class="bi bi-arrow-counterclockwise"></i></a>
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
                        <th>Patient Name & Ref</th>
                        <th>Attending Doctor</th>
                        <th>Prescribed Medicine(s)</th>
                        <th>Prescription Date</th>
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
                                <div class="fw-bold">{{ $item->patient->full_name }}</div>
                                <span class="badge bg-light text-primary border">{{ $item->patient->patient_reference }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold">Dr. {{ $item->doctor->user->name }}</div>
                                <small class="text-muted">{{ $item->doctor->specialization }}</small>
                            </td>
                            <td>
                                @if($item->prescription && $item->prescription->medicines->isNotEmpty())
                                    <div class="fw-semibold text-primary">
                                        {{ $item->prescription->medicines->first()->medicine_name }}
                                        @if($item->prescription->medicines->count() > 1)
                                            <span class="badge bg-light text-muted border">+{{ $item->prescription->medicines->count() - 1 }} more</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted small">None</span>
                                @endif
                            </td>
                            <td>
                                {{ $item->prescription ? $item->prescription->prescription_date->format('M d, Y') : '-' }}
                            </td>
                            <td>
                                {!! $item->status_badge !!}
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.prescriptions.show', $item->prescription_id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Prescription">
                                        <i class="bi bi-prescription2"></i>
                                    </a>
                                    @if($item->status !== 'completed')
                                        <form action="{{ route('admin.follow-ups.complete', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success py-1 px-2" title="Mark Completed">
                                                <i class="bi bi-check2"></i> Complete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-check fs-1 text-secondary d-block mb-2"></i>
                                <h6>No follow-up consultations found</h6>
                                <p class="small mb-0">No follow-ups match the selected filters.</p>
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
