@extends('layouts.auth')

@section('title', 'Patient Registration')
@section('card_class', 'wide')

@section('content')
    <div class="text-center mb-4">
        <h3 class="h5 fw-bold mb-1">Create Patient Account</h3>
        <p class="text-muted small">Register to book medical appointments and access your prescriptions online</p>
    </div>

    <form action="{{ route('patient.register.post') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label">Full Name *</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person"></i></span>
                    <input type="text" name="name" id="name" class="form-control border-start-0 ps-0" placeholder="e.g. John Doe" value="{{ old('name') }}" required>
                </div>
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label">Email Address *</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="email" class="form-control border-start-0 ps-0" placeholder="john@example.com" value="{{ old('email') }}" required>
                </div>
            </div>

            <div class="col-md-6">
                <label for="phone" class="form-label">Phone Number *</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-telephone"></i></span>
                    <input type="text" name="phone" id="phone" class="form-control border-start-0 ps-0" placeholder="+1 555-0199" value="{{ old('phone') }}" required>
                </div>
            </div>

            <div class="col-md-6">
                <label for="date_of_birth" class="form-label">Date of Birth (Optional)</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-calendar"></i></span>
                    <input type="date" name="date_of_birth" id="date_of_birth" class="form-control border-start-0 ps-0" value="{{ old('date_of_birth') }}">
                </div>
            </div>

            <div class="col-md-6">
                <label for="gender" class="form-label">Gender (Optional)</label>
                <select name="gender" id="gender" class="form-select">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="address" class="form-label">Address (Optional)</label>
                <input type="text" name="address" id="address" class="form-control" placeholder="123 Street, City" value="{{ old('address') }}">
            </div>

            <div class="col-md-6">
                <label for="password" class="form-label">Password *</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0 px-0" placeholder="Minimum 6 characters" required>
                    <button type="button" class="btn btn-outline-secondary border-start-0 btn-toggle-password" data-target="password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="col-md-6">
                <label for="password_confirmation" class="form-label">Confirm Password *</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-shield-check"></i></span>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control border-start-0 border-end-0 px-0" placeholder="Repeat password" required>
                    <button type="button" class="btn btn-outline-secondary border-start-0 btn-toggle-password" data-target="password_confirmation">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary-custom w-100 justify-content-center py-2 mb-3">
                <i class="bi bi-person-plus me-1"></i> Register as Patient
            </button>
        </div>

        <div class="text-center">
            <span class="text-muted small">Already have an account?</span>
            <a href="{{ route('patient.login') }}" class="fw-semibold text-primary text-decoration-none small ms-1">Log in here</a>
        </div>
    </form>
@endsection
