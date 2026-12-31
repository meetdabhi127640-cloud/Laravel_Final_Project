@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page_title', 'Hospital Executive Dashboard')
@section('breadcrumb', 'Administrator Control Center')

@section('content')
<!-- Quick Action Buttons -->
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Clinical Operations Overview</h4>
        <p class="text-muted small mb-0">Real-time statistics queried directly from MySQL medical database</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.doctors.approvals') }}" class="btn btn-warning btn-sm fw-semibold shadow-sm">
            <i class="bi bi-patch-check me-1"></i> Doctor Approvals @if($pendingDoctorApprovals > 0) <span class="badge bg-danger ms-1">{{ $pendingDoctorApprovals }}</span> @endif
        </a>
        <a href="{{ route('admin.patients.create') }}" class="btn btn-primary-custom btn-sm">
            <i class="bi bi-person-plus me-1"></i> Add Patient
        </a>
        <a href="{{ route('admin.doctors.create') }}" class="btn btn-teal-custom btn-sm">
            <i class="bi bi-person-badge me-1"></i> Add Doctor
        </a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-grid me-1"></i> Categories ({{ $totalCategories }})
        </a>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-custom btn-sm">
            <i class="bi bi-file-earmark-bar-graph me-1"></i> Reports
        </a>
    </div>
</div>

<!-- 8 Metric Cards Grid -->
<div class="row g-3 mb-4">
    <!-- Total Patients -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card primary">
            <div class="stat-icon-wrapper stat-icon-primary">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Patients</div>
                <h3 class="stat-number">{{ number_format($totalPatients) }}</h3>
                <span class="stat-badge text-primary"><i class="bi bi-arrow-up-right"></i> Registered Records</span>
            </div>
        </div>
    </div>

    <!-- Total Doctors -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card teal">
            <div class="stat-icon-wrapper stat-icon-teal">
                <i class="bi bi-hospital"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Active Doctors</div>
                <h3 class="stat-number">{{ number_format($totalDoctors) }}</h3>
                <span class="stat-badge text-teal"><i class="bi bi-shield-check"></i> Approved & Active</span>
            </div>
        </div>
    </div>

    <!-- Pending Doctor Approvals -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card warning">
            <div class="stat-icon-wrapper stat-icon-warning">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Doctor Approvals</div>
                <h3 class="stat-number text-warning">{{ number_format($pendingDoctorApprovals) }}</h3>
                <span class="stat-badge text-warning"><i class="bi bi-exclamation-circle"></i> Awaiting Verification</span>
            </div>
        </div>
    </div>

    <!-- Total Appointments -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card primary">
            <div class="stat-icon-wrapper stat-icon-primary">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Appointments</div>
                <h3 class="stat-number">{{ number_format($totalAppointments) }}</h3>
                <span class="stat-badge text-muted"><i class="bi bi-clock"></i> All Historical</span>
            </div>
        </div>
    </div>

    <!-- Pending Appointments -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card warning">
            <div class="stat-icon-wrapper stat-icon-warning">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Pending Bookings</div>
                <h3 class="stat-number text-warning">{{ number_format($pendingAppointments) }}</h3>
                <span class="stat-badge text-warning"><i class="bi bi-arrow-clockwise"></i> In Queue</span>
            </div>
        </div>
    </div>

    <!-- Total Prescriptions -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card success">
            <div class="stat-icon-wrapper stat-icon-success">
                <i class="bi bi-prescription2"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Prescriptions Issued</div>
                <h3 class="stat-number text-success">{{ number_format($totalPrescriptions) }}</h3>
                <span class="stat-badge text-success"><i class="bi bi-check-all"></i> Documented Rx</span>
            </div>
        </div>
    </div>

    <!-- Today's Appointments -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card teal">
            <div class="stat-icon-wrapper stat-icon-teal">
                <i class="bi bi-calendar2-day"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Today's Appointments</div>
                <h3 class="stat-number">{{ number_format($todayAppointments) }}</h3>
                <span class="stat-badge text-teal"><i class="bi bi-sun"></i> Scheduled Today</span>
            </div>
        </div>
    </div>

    <!-- Upcoming Follow-ups -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card primary">
            <div class="stat-icon-wrapper stat-icon-primary">
                <i class="bi bi-arrow-repeat"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Upcoming Follow-ups</div>
                <h3 class="stat-number">{{ number_format($upcomingFollowUps) }}</h3>
                <span class="stat-badge text-primary"><i class="bi bi-calendar-event"></i> Active Reminders</span>
            </div>
        </div>
    </div>
</div>

<!-- Interactive Chart.js Graphs Row -->
<div class="row g-4 mb-4">
    <!-- Monthly Appointments & Prescriptions Trend -->
    <div class="col-lg-8">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-bar-chart-line-fill text-primary"></i> Monthly Clinical Volume Trend</h5>
                <span class="badge bg-light text-muted border">Last 6 Months</span>
            </div>
            <div class="card-body-custom">
                <canvas id="monthlyVolumeChart" height="240"></canvas>
            </div>
        </div>
    </div>

    <!-- Doctor Department Distribution -->
    <div class="col-lg-4">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-pie-chart-fill text-teal"></i> Doctors by Department</h5>
            </div>
            <div class="card-body-custom d-flex flex-column justify-content-center align-items-center">
                <div style="width: 100%; max-height: 220px; position: relative;">
                    <canvas id="departmentChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Records & Pending Approvals Row -->
<div class="row g-4 mb-4">
    <!-- Pending Doctor Registrations Alert Table -->
    <div class="col-lg-6">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-person-fill-exclamation text-warning"></i> Pending Doctor Approvals</h5>
                <a href="{{ route('admin.doctors.approvals') }}" class="btn btn-sm btn-outline-warning">View All</a>
            </div>
            <div class="card-body-custom p-0">
                @if($pendingDoctors->isEmpty())
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-check2-circle text-success fs-3 d-block mb-1"></i>
                        No doctor applications currently pending approval.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Doctor</th>
                                    <th>Specialization</th>
                                    <th>Reg No.</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingDoctors as $doc)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">Dr. {{ $doc->user->name }}</div>
                                            <small class="text-muted">{{ $doc->user->email }}</small>
                                        </td>
                                        <td><span class="badge bg-light text-dark border">{{ $doc->specialization }}</span></td>
                                        <td><code>{{ $doc->medical_registration_number }}</code></td>
                                        <td>
                                            <form action="{{ route('admin.doctors.approve', $doc->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success py-1 px-2">Approve</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Appointments -->
    <div class="col-lg-6">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-calendar-check text-primary"></i> Recent Appointments</h5>
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-sm btn-outline-custom">View All</a>
            </div>
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAppointments as $appt)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $appt->patient->full_name }}</div>
                                        <small class="text-muted">{{ $appt->patient->patient_reference }}</small>
                                    </td>
                                    <td>Dr. {{ $appt->doctor->user->name }}</td>
                                    <td>
                                        <div>{{ $appt->appointment_date->format('M d, Y') }}</div>
                                        <small class="text-muted">{{ $appt->appointment_time }}</small>
                                    </td>
                                    <td>{!! $appt->status_badge !!}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted small">No recent appointments.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Recent Prescriptions & Activity Logs Row -->
<div class="row g-4 mb-4">
    <!-- Recent Prescriptions -->
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-file-earmark-medical-fill text-success"></i> Recently Issued Prescriptions</h5>
                <a href="{{ route('admin.prescriptions.index') }}" class="btn btn-sm btn-outline-custom">View All</a>
            </div>
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th>Rx Code</th>
                                <th>Patient</th>
                                <th>Prescribing Doctor</th>
                                <th>Date</th>
                                <th>Meds</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPrescriptions as $rx)
                                <tr>
                                    <td><span class="badge bg-primary">{{ $rx->getPrescriptionCode() }}</span></td>
                                    <td>{{ $rx->patient->full_name }}</td>
                                    <td>Dr. {{ $rx->doctor->user->name }}</td>
                                    <td>{{ $rx->prescription_date->format('M d, Y') }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $rx->medicines->count() }} items</span></td>
                                    <td>
                                        <a href="{{ route('admin.prescriptions.show', $rx->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.prescriptions.print', $rx->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Print">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-secondary small">No prescriptions issued yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent System Activity Logs -->
    <div class="col-lg-5">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-clock-history text-secondary"></i> System Audit Activity</h5>
                <span class="badge bg-light text-muted border">Live Logs</span>
            </div>
            <div class="card-body-custom p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentActivities as $act)
                        <div class="list-group-item px-3 py-2 small d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-light text-dark border me-1">{{ $act->action }}</span>
                                <span class="text-muted">{{ Str::limit($act->description, 45) }}</span>
                            </div>
                            <small class="text-muted text-nowrap ms-2">{{ $act->created_at->diffForHumans() }}</small>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">No activity logs recorded.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Medical Categories Overview -->
<div class="card card-custom">
    <div class="card-header-custom">
        <h5><i class="bi bi-grid-fill text-primary"></i> Medical Categories Directory</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-primary-custom">
                <i class="bi bi-plus-circle me-1"></i> Add Category
            </a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-custom">Manage All</a>
        </div>
    </div>
    <div class="card-body-custom">
        <div class="row g-3">
            @forelse($categoriesOverview as $cat)
                <div class="col-xl-2 col-md-4 col-sm-6" style="min-width: 190px;">
                    <a href="{{ route('admin.categories.show', $cat->id) }}" class="text-decoration-none">
                        <div class="p-3 border rounded h-100 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-white text-teal border"><i class="bi {{ $cat->icon ?: 'bi-heart-pulse' }}"></i></span>
                                <span class="badge {{ $cat->is_active ? 'bg-success-light text-success' : 'bg-secondary' }}">{{ $cat->approved_doctors_count }} Docs</span>
                            </div>
                            <div class="fw-bold text-dark">{{ $cat->name }}</div>
                            <small class="text-muted">{{ $cat->department }}</small>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-3 text-muted small">No categories configured yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Monthly Volume Bar Chart
    const ctxVolume = document.getElementById('monthlyVolumeChart');
    if (ctxVolume) {
        new Chart(ctxVolume, {
            type: 'bar',
            data: {
                labels: {!! json_encode($months) !!},
                datasets: [
                    {
                        label: 'Appointments',
                        data: {!! json_encode($appointmentMonthlyData) !!},
                        backgroundColor: '#2563EB',
                        borderRadius: 6,
                    },
                    {
                        label: 'Prescriptions',
                        data: {!! json_encode($prescriptionMonthlyData) !!},
                        backgroundColor: '#0EA5A4',
                        borderRadius: 6,
                    },
                    {
                        label: 'New Patients',
                        data: {!! json_encode($patientMonthlyData) !!},
                        backgroundColor: '#94A3B8',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }

    // 2. Department Doughnut Chart
    const ctxDept = document.getElementById('departmentChart');
    if (ctxDept) {
        const deptLabels = {!! json_encode($doctorDepartments->pluck('department')) !!};
        const deptData = {!! json_encode($doctorDepartments->pluck('total')) !!};

        new Chart(ctxDept, {
            type: 'doughnut',
            data: {
                labels: deptLabels.length ? deptLabels : ['Cardiology', 'Pediatrics', 'General'],
                datasets: [{
                    data: deptData.length ? deptData : [1, 1, 1],
                    backgroundColor: ['#2563EB', '#0EA5A4', '#F59E0B', '#16A34A', '#8B5CF6'],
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
