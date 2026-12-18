@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
    <div class="text-center mb-4">
        <div class="mb-2 text-primary fs-2"><i class="bi bi-shield-lock"></i></div>
        <h3 class="h5 fw-bold mb-1">Recover Your Password</h3>
        <p class="text-muted small">Enter the email associated with your account to receive password recovery assistance.</p>
    </div>

    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="email" class="form-label">Email Address *</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" id="email" class="form-control border-start-0 ps-0" placeholder="your.email@example.com" value="{{ old('email') }}" required autofocus>
            </div>
        </div>

        <button type="submit" class="btn btn-primary-custom w-100 justify-content-center py-2 mb-3">
            <i class="bi bi-send me-1"></i> Send Recovery Link
        </button>

        <div class="text-center">
            <a href="{{ route('patient.login') }}" class="small text-decoration-none text-muted">
                <i class="bi bi-arrow-left me-1"></i> Return to login
            </a>
        </div>
    </form>
@endsection
