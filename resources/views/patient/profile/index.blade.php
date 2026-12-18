@extends('layouts.app')

@section('title', 'My Profile')
@section('page_title', 'Patient Profile & Account Settings')
@section('breadcrumb', 'Patient / Profile')

@section('content')
<div class="row g-4">
    <!-- Patient Profile Form -->
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <div class="d-flex align-items-center gap-2">
                    <h5><i class="bi bi-person-circle text-primary"></i> Personal Demographics</h5>
                    <span class="badge bg-primary">{{ $patient->patient_reference }}</span>
                </div>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('patient.profile.update') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="gender" class="form-label">Gender</label>
                            <select name="gender" id="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender', $patient->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $patient->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender', $patient->gender) === 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="date_of_birth" class="form-label">Date of Birth</label>
                            <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" value="{{ old('date_of_birth', $patient->date_of_birth ? $patient->date_of_birth->format('Y-m-d') : '') }}">
                        </div>

                        <div class="col-md-6">
                            <label for="reference" class="form-label">Medical Reference Code</label>
                            <input type="text" id="reference" class="form-control bg-light font-monospace" value="{{ $patient->patient_reference }}" readonly>
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">Residential Address</label>
                            <textarea name="address" id="address" rows="2" class="form-control" placeholder="Your residential address">{{ old('address', $patient->address) }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-save me-1"></i> Update Profile Details
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password Form -->
    <div class="col-lg-5" id="passwordSection">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-shield-lock-fill text-danger"></i> Change Security Password</h5>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('patient.profile.password') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password *</label>
                        <div class="input-group">
                            <input type="password" name="current_password" id="current_password" class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary btn-toggle-password" data-target="current_password"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">New Password *</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" placeholder="Min 6 characters" required>
                            <button type="button" class="btn btn-outline-secondary btn-toggle-password" data-target="password"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm New Password *</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary btn-toggle-password" data-target="password_confirmation"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-danger mt-2 fw-semibold">
                        <i class="bi bi-key me-1"></i> Change Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
