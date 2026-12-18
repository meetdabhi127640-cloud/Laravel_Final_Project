@extends('layouts.auth')

@section('title', 'Patient Login')

@section('content')
    <!-- Portal Switcher Tabs -->
    <div class="auth-nav-pills">
        <a href="{{ route('patient.login') }}" class="auth-nav-pill active"><i class="bi bi-person me-1"></i>Patient</a>
        <a href="{{ route('doctor.login') }}" class="auth-nav-pill"><i class="bi bi-hospital me-1"></i>Doctor</a>
        <a href="{{ route('admin.login') }}" class="auth-nav-pill"><i class="bi bi-shield-lock me-1"></i>Admin</a>
    </div>

    <!-- Demo Pre-fill Box -->
    <div class="demo-credentials-box d-flex justify-content-between align-items-center">
        <div>
            <div class="fw-bold text-primary"><i class="bi bi-info-circle me-1"></i>Demo Patient Account</div>
            <div class="text-muted small">patient@medprescribe.com &bull; password123</div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary" id="fillPatientDemo">Fill</button>
    </div>

    <form action="{{ route('patient.login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email Address *</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" id="email" class="form-control border-start-0 ps-0" placeholder="patient@example.com" value="{{ old('email') }}" required autofocus>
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
            <label for="remember" class="form-check-label text-muted small">Remember me on this browser</label>
        </div>

        <button type="submit" class="btn btn-primary-custom w-100 justify-content-center py-2 mb-3">
            <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Patient Portal
        </button>

        <div class="text-center">
            <span class="text-muted small">Don't have a patient account?</span>
            <a href="{{ route('patient.register') }}" class="fw-semibold text-primary text-decoration-none small ms-1">Register as Patient</a>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.getElementById('fillPatientDemo')?.addEventListener('click', function () {
        document.getElementById('email').value = 'patient@medprescribe.com';
        document.getElementById('password').value = 'password123';
    });
</script>
@endpush
