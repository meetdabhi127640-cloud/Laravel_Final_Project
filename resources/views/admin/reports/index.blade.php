@extends('layouts.app')

@section('title', 'Reports & Analytics')
@section('page_title', 'Clinical Analytics & Statistical Reports')
@section('breadcrumb', 'Executive / Reports')

@section('content')
<!-- Header with Date Filters & Export Buttons -->
<div class="card card-custom mb-4">
    <div class="card-body-custom py-3">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-0">From Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate->format('Y-m-d') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-0">To Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate->format('Y-m-d') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary-custom w-100 justify-content-center">
                    <i class="bi bi-filter me-1"></i> Apply Filter
                </button>
            </div>
            <div class="col-md-4 d-flex align-items-end justify-content-md-end gap-2">
                <a href="{{ route('admin.reports.export', ['type' => 'prescriptions']) }}" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export Prescriptions CSV
                </a>
                <a href="{{ route('admin.reports.export', ['type' => 'appointments']) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-file-earmark-text me-1"></i> Export Appointments CSV
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Summary Metrics for Selected Period -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="stat-icon-wrapper stat-icon-primary"><i class="bi bi-people-fill"></i></div>
            <div class="stat-content">
                <div class="stat-label">Patients in Period</div>
                <h3 class="stat-number">{{ number_format($totalPatients) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card teal">
            <div class="stat-icon-wrapper stat-icon-teal"><i class="bi bi-hospital"></i></div>
            <div class="stat-content">
                <div class="stat-label">Approved Doctors</div>
                <h3 class="stat-number">{{ number_format($totalDoctors) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="stat-icon-wrapper stat-icon-primary"><i class="bi bi-calendar-check"></i></div>
            <div class="stat-content">
                <div class="stat-label">Appointments</div>
                <h3 class="stat-number">{{ number_format($totalAppointments) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="stat-icon-wrapper stat-icon-success"><i class="bi bi-prescription2"></i></div>
            <div class="stat-content">
                <div class="stat-label">Prescriptions</div>
                <h3 class="stat-number text-success">{{ number_format($totalPrescriptions) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 1: Monthly Trends (Bar & Line) -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-bar-chart-fill text-primary"></i> Monthly Consultations (Bar Chart)</h5>
            </div>
            <div class="card-body-custom">
                <canvas id="monthlyAppointmentsBarChart" height="240"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-graph-up text-success"></i> Prescription Issuance (Line Chart)</h5>
            </div>
            <div class="card-body-custom">
                <canvas id="monthlyPrescriptionsLineChart" height="240"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 2: Appointments by Doctor & Follow-up Doughnut -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-person-lines-fill text-teal"></i> Patient Appointments by Physician</h5>
            </div>
            <div class="card-body-custom">
                <canvas id="doctorAppointmentsChart" height="240"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-pie-chart-fill text-warning"></i> Follow-up Status Distribution (Doughnut)</h5>
            </div>
            <div class="card-body-custom d-flex justify-content-center align-items-center">
                <div style="width: 100%; max-height: 240px; position: relative;">
                    <canvas id="followUpStatusDoughnut"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Frequently Recorded Medicines Table -->
<div class="card card-custom">
    <div class="card-header-custom">
        <h5><i class="bi bi-capsule-pill text-primary"></i> Frequently Recorded Medications</h5>
        <span class="badge bg-light text-muted border">Clinical Frequency</span>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th style="width: 10%">Rank</th>
                        <th style="width: 50%">Medicine Name</th>
                        <th style="width: 25%">Times Prescribed</th>
                        <th style="width: 15%">Usage Ratio</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topMedicines as $idx => $med)
                        @php
                            $totalRxCount = max(1, $totalPrescriptions);
                            $percentage = min(100, round(($med->count / $totalRxCount) * 100));
                        @endphp
                        <tr>
                            <td><span class="badge {{ $idx === 0 ? 'bg-primary' : 'bg-light text-dark border' }}">#{{ $idx + 1 }}</span></td>
                            <td class="fw-bold">{{ $med->medicine_name }}</td>
                            <td><span class="badge bg-light text-primary border fs-6">{{ $med->count }} times</span></td>
                            <td>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-teal" role="progressbar" style="width: {{ $percentage }}%"></div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No medications recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const months = {!! json_encode($months) !!};

    // 1. Bar Chart - Appointments
    const ctxApptBar = document.getElementById('monthlyAppointmentsBarChart');
    if (ctxApptBar) {
        new Chart(ctxApptBar, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Appointments',
                    data: {!! json_encode($monthlyAppointments) !!},
                    backgroundColor: '#2563EB',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    // 2. Line Chart - Prescriptions
    const ctxRxLine = document.getElementById('monthlyPrescriptionsLineChart');
    if (ctxRxLine) {
        new Chart(ctxRxLine, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Prescriptions Issued',
                    data: {!! json_encode($monthlyPrescriptions) !!},
                    borderColor: '#16A34A',
                    backgroundColor: 'rgba(22, 163, 74, 0.1)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    // 3. Horizontal Bar - Doctors
    const ctxDocAppt = document.getElementById('doctorAppointmentsChart');
    if (ctxDocAppt) {
        new Chart(ctxDocAppt, {
            type: 'bar',
            data: {
                labels: {!! json_encode($doctorNames) !!},
                datasets: [{
                    label: 'Consultations',
                    data: {!! json_encode($doctorApptCounts) !!},
                    backgroundColor: '#0EA5A4',
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: { x: { beginAtZero: true } }
            }
        });
    }

    // 4. Doughnut - Follow-up Status
    const ctxFollowUp = document.getElementById('followUpStatusDoughnut');
    if (ctxFollowUp) {
        const stats = {!! json_encode($followUpStats) !!};
        new Chart(ctxFollowUp, {
            type: 'doughnut',
            data: {
                labels: Object.keys(stats),
                datasets: [{
                    data: Object.values(stats),
                    backgroundColor: ['#2563EB', '#F59E0B', '#DC2626', '#16A34A']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
</script>
@endpush
