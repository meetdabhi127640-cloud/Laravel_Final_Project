@extends('layouts.auth')

@section('title', 'Admin Portal Login')

@section('content')
    <!-- Portal Switcher Tabs -->
    <div class="auth-nav-pills">
        <a href="{{ route('patient.login') }}" class="auth-nav-pill"><i class="bi bi-person me-1"></i>Patient</a>
        <a href="{{ route('doctor.login') }}" class="auth-nav-pill"><i class="bi bi-hospital me-1"></i>Doctor</a>
        <a href="{{ route('admin.login') }}" class="auth-nav-pill active"><i class="bi bi-shield-lock me-1"></i>Admin</a>
    </div>

    <!-- Demo Pre-fill Box -->
    <div class="demo-credentials-box d-flex justify-content-between align-items-center">
        <div>
            <div class="fw-bold text-danger"><i class="bi bi-shield-lock-fill me-1"></i>Seeded Admin Account</div>
            <div class="text-muted small">admin@medprescribe.com &bull; password123</div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-danger" id="fillAdminDemo">Fill</button>
    </div>

    <form action="{{ route('admin.login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Administrator Email *</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-shield-check"></i></span>
                <input type="email" name="email" id="email" class="form-control border-start-0 ps-0" placeholder="admin@medprescribe.com" value="{{ old('email') }}" required autofocus>
            </div>
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="form-label">Admin Security Key / Password *</label>
                <a href="{{ route('password.request') }}" class="small text-decoration-none">Forgot password?</a>
            </div>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-key-fill"></i></span>
                <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0 px-0" placeholder="Enter administrator password" required>
                <button type="button" class="btn btn-outline-secondary border-start-0 btn-toggle-password" data-target="password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <div class="mb-4 form-check">
            <input type="checkbox" name="remember" id="remember" class="form-check-input">
            <label for="remember" class="form-check-label text-muted small">Keep administrator session active</label>
        </div>

        <button type="submit" class="btn btn-danger w-100 justify-content-center py-2 mb-3 fw-semibold">
            <i class="bi bi-shield-lock me-1"></i> Access Admin Control Center
        </button>

        <div class="text-center">
            <span class="badge bg-light text-muted border py-2 px-3 small">
                <i class="bi bi-lock me-1"></i> Public registration for administrative accounts is restricted.
            </span>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.getElementById('fillAdminDemo')?.addEventListener('click', function () {
        document.getElementById('email').value = 'admin@medprescribe.com';
        document.getElementById('password').value = 'password123';
    });
</script>
@endpush
