<aside class="app-sidebar" id="appSidebar">
    <!-- Header / Brand -->
    <div class="sidebar-header">
        <a href="{{ route('patient.dashboard') }}" class="sidebar-brand">
            <div class="sidebar-brand-icon" style="background: linear-gradient(135deg, #2563EB, #60A5FA);">
                <i class="bi bi-capsule"></i>
            </div>
            <div>
                <span class="d-block lh-1">MedPrescribe</span>
                <span class="sidebar-role-badge badge-role-patient">Patient Portal</span>
            </div>
        </a>
    </div>

    <!-- Navigation Items -->
    <div class="sidebar-nav-container">
        <div class="sidebar-heading">My Health Portal</div>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <a href="{{ route('patient.dashboard') }}" class="nav-link-custom {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Patient Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('patient.categories.index') }}" class="nav-link-custom {{ request()->routeIs('patient.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Medical Categories</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('patient.doctors.index') }}" class="nav-link-custom {{ request()->routeIs('patient.doctors.*') ? 'active' : '' }}">
                    <i class="bi bi-search"></i>
                    <span>Find Doctors</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('patient.appointments.create') }}" class="nav-link-custom {{ request()->routeIs('patient.appointments.create') ? 'active' : '' }}">
                    <i class="bi bi-calendar-plus text-primary"></i>
                    <span>Book Appointment</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('patient.appointments.index') }}" class="nav-link-custom {{ request()->routeIs('patient.appointments.index') ? 'active' : '' }}">
                    <i class="bi bi-calendar-week"></i>
                    <span>My Appointments</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-heading">Prescriptions & Care</div>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <a href="{{ route('patient.prescriptions.index') }}" class="nav-link-custom {{ request()->routeIs('patient.prescriptions.index') || request()->routeIs('patient.prescriptions.show') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-medical"></i>
                    <span>My Prescriptions</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('patient.prescriptions.history') }}" class="nav-link-custom {{ request()->routeIs('patient.prescriptions.history') ? 'active' : '' }}">
                    <i class="bi bi-journal-medical"></i>
                    <span>Prescription History</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('patient.follow-ups.index') }}" class="nav-link-custom {{ request()->routeIs('patient.follow-ups.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>My Follow-ups</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-heading">Settings & Security</div>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <a href="{{ route('patient.profile.index') }}" class="nav-link-custom {{ request()->routeIs('patient.profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i>
                    <span>My Profile</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('patient.profile.index') }}#passwordSection" class="nav-link-custom">
                    <i class="bi bi-shield-lock"></i>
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
