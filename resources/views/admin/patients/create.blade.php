@extends('layouts.app')

@section('title', 'Add New Patient')
@section('page_title', 'Register Patient Manually')
@section('breadcrumb', 'Patients / Create')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card card-custom">
            <div class="card-header-custom">
                <h5><i class="bi bi-person-plus-fill text-primary"></i> Patient Registration Form</h5>
                <a href="{{ route('admin.patients.index') }}" class="btn btn-sm btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Back to Patients
                </a>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('admin.patients.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Michael Smith" value="{{ old('name') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="michael@example.com" value="{{ old('email') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="text" name="phone" id="phone" class="form-control" placeholder="+1 555-0182" value="{{ old('phone') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="date_of_birth" class="form-label">Date of Birth</label>
                            <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
                        </div>

                        <div class="col-md-6">
                            <label for="gender" class="form-label">Gender</label>
                            <select name="gender" id="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label">Initial Account Password *</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Minimum 6 characters" value="password123" required>
                            <small class="text-muted">Default demo password: <code>password123</code></small>
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">Address</label>
                            <textarea name="address" id="address" rows="2" class="form-control" placeholder="Residential address">{{ old('address') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-custom">Cancel</a>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-check2-circle me-1"></i> Register Patient
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
