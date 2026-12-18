@extends('layouts.auth')

@section('title', 'Doctor Login')

@section('content')
    <!-- Portal Switcher Tabs -->
    <div class="auth-nav-pills">
        <a href="{{ route('patient.login') }}" class="auth-nav-pill"><i class="bi bi-person me-1"></i>Patient</a>
        <a href="{{ route('doctor.login') }}" class="auth-nav-pill active"><i class="bi bi-hospital me-1"></i>Doctor</a>
        <a href="{{ route('admin.login') }}" class="auth-nav-pill"><i class="bi bi-shield-lock me-1"></i>Admin</a>
    </div>

    <!-- Demo Pre-fill Box -->
    <div class="demo-credentials-box d-flex justify-content-between align-items-center">
        <div>
            <div class="fw-bold text-teal"><i class="bi bi-patch-check-fill me-1"></i>Approved Doctor Demo</div>
            <div class="text-muted small">doctor@medprescribe.com &bull; password123</div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-info" id="fillDoctorDemo">Fill</button>
    </div>

    <form action="{{ route('doctor.login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Doctor Email Address *</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" id="email" class="form-control border-start-0 ps-0" placeholder="doctor@medprescribe.com" value="{{ old('email') }}" required autofocus>
            </div>
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="form-label">Password *</label>
                <a href="{{ route('password.request') }}" class="small text-decoration-none">Forgot password?</a>
            </div>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0 px-0" placeholder="Enter password" required>
                <button type="button" class="btn btn-outline-secondary border-start-0 btn-toggle-password" data-target="password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <div class="mb-4 form-check">
            <input type="checkbox" name="remember" id="remember" class="form-check-input">
            <label for="remember" class="form-check-label text-muted small">Remember me</label>
        </div>

        <button type="submit" class="btn btn-teal-custom w-100 justify-content-center py-2 mb-3">
            <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Doctor Portal
        </button>

        <div class="alert alert-light border small text-muted mb-3 d-flex align-items-center">
            <i class="bi bi-info-circle text-primary me-2 fs-5"></i>
            <div>
                <strong>Verification Policy:</strong> New doctor registrations must be verified and approved by the hospital administrator before dashboard access is permitted.
            </div>
        </div>

        <div class="text-center">
            <span class="text-muted small">New medical practitioner?</span>
            <a href="{{ route('doctor.register') }}" class="fw-semibold text-teal text-decoration-none small ms-1">Apply for Doctor Account</a>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.getElementById('fillDoctorDemo')?.addEventListener('click', function () {
        document.getElementById('email').value = 'doctor@medprescribe.com';
        document.getElementById('password').value = 'password123';
    });
</script>
@endpush
