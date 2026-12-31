<aside class="app-sidebar" id="appSidebar">
    <!-- Header / Brand -->
    <div class="sidebar-header">
        <a href="{{ route('doctor.dashboard') }}" class="sidebar-brand">
            <div class="sidebar-brand-icon" style="background: linear-gradient(135deg, #0EA5A4, #2563EB);">
                <i class="bi bi-hospital"></i>
            </div>
            <div>
                <span class="d-block lh-1">MedPrescribe</span>
                <span class="sidebar-role-badge badge-role-doctor">Doctor Desk</span>
            </div>
        </a>
    </div>

    <!-- Navigation Items -->
    <div class="sidebar-nav-container">
        <div class="sidebar-heading">Clinical Workspace</div>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <a href="{{ route('doctor.dashboard') }}" class="nav-link-custom {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('doctor.appointments.requests') }}" class="nav-link-custom {{ request()->routeIs('doctor.appointments.requests') ? 'active' : '' }}">
                    <i class="bi bi-inbox"></i>
                    <span>Appointment Requests</span>
                    @php
                        $pendingReqCount = \App\Models\Appointment::where('doctor_id', auth()->user()->doctor?->id)->where('status', 'pending')->count();
                    @endphp
                    @if($pendingReqCount > 0)
                        <span class="badge bg-warning text-dark nav-link-badge">{{ $pendingReqCount }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('doctor.appointments.my') }}" class="nav-link-custom {{ request()->routeIs('doctor.appointments.my') ? 'active' : '' }}">
                    <i class="bi bi-calendar-week"></i>
                    <span>My Appointments</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('doctor.patients.index') }}" class="nav-link-custom {{ request()->routeIs('doctor.patients.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>My Patients</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('doctor.categories.index') }}" class="nav-link-custom {{ request()->routeIs('doctor.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Medical Categories</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-heading">Prescriptions & Care</div>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <a href="{{ route('doctor.prescriptions.create') }}" class="nav-link-custom {{ request()->routeIs('doctor.prescriptions.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle-fill text-info"></i>
                    <span>Create Prescription</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('doctor.prescriptions.index') }}" class="nav-link-custom {{ request()->routeIs('doctor.prescriptions.index') || request()->routeIs('doctor.prescriptions.show') || request()->routeIs('doctor.prescriptions.edit') ? 'active' : '' }}">
                    <i class="bi bi-prescription2"></i>
                    <span>My Prescriptions</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('doctor.follow-ups.index') }}" class="nav-link-custom {{ request()->routeIs('doctor.follow-ups.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    <span>Follow-up Schedule</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-heading">Doctor Account</div>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <a href="{{ route('doctor.profile.index') }}" class="nav-link-custom {{ request()->routeIs('doctor.profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i>
                    <span>My Profile</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('doctor.profile.index') }}#passwordSection" class="nav-link-custom">
                    <i class="bi bi-key"></i>
                    <span>Change Password</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Sidebar Footer / Logout -->
    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="nav-link-custom text-danger w-100 bg-transparent border-0 text-start p-2">
                <i class="bi bi-box-arrow-right text-danger"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
