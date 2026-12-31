<aside class="app-sidebar" id="appSidebar">
    <!-- Header / Brand -->
    <div class="sidebar-header">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>
            <div>
                <span class="d-block lh-1">MedPrescribe</span>
                <span class="sidebar-role-badge badge-role-admin">Admin Portal</span>
            </div>
        </a>
    </div>

    <!-- Navigation Items -->
    <div class="sidebar-nav-container">
        <div class="sidebar-heading">Core Management</div>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.patients.index') }}" class="nav-link-custom {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Patients</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.categories.index') }}" class="nav-link-custom {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Medical Categories</span>
                    @php
                        $activeCategoriesCount = \App\Models\Category::where('is_active', true)->count();
                    @endphp
                    <span class="badge bg-info text-dark nav-link-badge">{{ $activeCategoriesCount }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.doctors.index') }}" class="nav-link-custom {{ request()->routeIs('admin.doctors.index') || request()->routeIs('admin.doctors.show') || request()->routeIs('admin.doctors.create') || request()->routeIs('admin.doctors.edit') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i>
                    <span>Doctors</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.doctors.approvals') }}" class="nav-link-custom {{ request()->routeIs('admin.doctors.approvals') ? 'active' : '' }}">
                    <i class="bi bi-patch-check"></i>
                    <span>Doctor Approvals</span>
                    @php
                        $pendingDocsCount = \App\Models\Doctor::where('approval_status', 'pending')->count();
                    @endphp
                    @if($pendingDocsCount > 0)
                        <span class="badge bg-warning text-dark nav-link-badge">{{ $pendingDocsCount }}</span>
                    @endif
                </a>
            </li>
        </ul>

        <div class="sidebar-heading">Clinical Records</div>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <a href="{{ route('admin.appointments.index') }}" class="nav-link-custom {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i>
                    <span>Appointments</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.prescriptions.index') }}" class="nav-link-custom {{ request()->routeIs('admin.prescriptions.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-medical"></i>
                    <span>Prescriptions</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.follow-ups.index') }}" class="nav-link-custom {{ request()->routeIs('admin.follow-ups.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>Follow-up Schedule</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.reports.index') }}" class="nav-link-custom {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Reports & Analytics</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-heading">System</div>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <a href="{{ route('admin.users.index') }}" class="nav-link-custom {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock"></i>
                    <span>User Accounts</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.settings.index') }}" class="nav-link-custom {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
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
