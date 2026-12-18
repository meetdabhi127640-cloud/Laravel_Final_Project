<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - MedPrescribe Medical System</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom Modern Healthcare Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <div class="app-wrapper">
        <!-- Role-based Sidebar Navigation -->
        @if(auth()->check())
            @if(auth()->user()->role === 'admin')
                @include('layouts.partials.sidebar-admin')
            @elseif(auth()->user()->role === 'doctor')
                @include('layouts.partials.sidebar-doctor')
            @elseif(auth()->user()->role === 'patient')
                @include('layouts.partials.sidebar-patient')
            @endif
        @endif

        <!-- Main Wrapper -->
        <div class="main-wrapper">
            <!-- Navbar -->
            <nav class="app-navbar">
                <div class="navbar-left">
                    <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn" title="Toggle Sidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div class="page-title-box">
                        <h1 class="h5">@yield('page_title', 'Overview')</h1>
                        <p class="page-breadcrumb">@yield('breadcrumb', 'Healthcare Record System')</p>
                    </div>
                </div>

                <div class="navbar-right">
                    <!-- Notifications Dropdown / Link -->
                    @php
                        $unreadCount = auth()->check() ? auth()->user()->unreadNotificationsCount() : 0;
                    @endphp
                    <a href="{{ route('notifications.index') }}" class="notification-bell-btn" title="Notifications">
                        <i class="bi bi-bell"></i>
                        @if($unreadCount > 0)
                            <span class="notification-count-badge">{{ $unreadCount }}</span>
                        @endif
                    </a>

                    <!-- User Profile Dropdown -->
                    @if(auth()->check())
                        <div class="dropdown">
                            <div class="user-profile-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-avatar">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="user-info-text d-none d-sm-block">
                                    <p class="user-name">{{ auth()->user()->name }}</p>
                                    <p class="user-role">{{ ucfirst(auth()->user()->role) }}</p>
                                </div>
                                <i class="bi bi-chevron-down text-muted small ms-1"></i>
                            </div>

                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 py-2 mt-2">
                                <li class="px-3 py-2 border-bottom">
                                    <div class="fw-semibold">{{ auth()->user()->name }}</div>
                                    <div class="text-muted small">{{ auth()->user()->email }}</div>
                                </li>
                                @if(auth()->user()->role === 'admin')
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.settings.index') }}"><i class="bi bi-gear me-2 text-primary"></i>Settings</a></li>
                                @elseif(auth()->user()->role === 'doctor')
                                    <li><a class="dropdown-item py-2" href="{{ route('doctor.profile.index') }}"><i class="bi bi-person me-2 text-primary"></i>My Profile</a></li>
                                @elseif(auth()->user()->role === 'patient')
                                    <li><a class="dropdown-item py-2" href="{{ route('patient.profile.index') }}"><i class="bi bi-person me-2 text-primary"></i>My Profile</a></li>
                                @endif
                                <li><a class="dropdown-item py-2" href="{{ route('notifications.index') }}"><i class="bi bi-bell me-2 text-teal"></i>Notifications @if($unreadCount > 0) <span class="badge bg-danger ms-1">{{ $unreadCount }}</span> @endif</a></li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger">
                                            <i class="bi bi-box-arrow-right me-2 text-danger"></i>Log Out
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endif
                </div>
            </nav>

            <!-- Page Content -->
            <main class="page-content animate-fade-in">
                @include('layouts.partials.alerts')
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="py-3 px-4 bg-white border-top text-center text-muted small no-print">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <span>&copy; {{ date('Y') }} <strong>MedPrescribe</strong> &mdash; Medical Prescription Record Management System</span>
                </div>
            </footer>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js 4.4.2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <!-- Custom Application JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
