@extends('layouts.app')

@section('title', 'Edit Patient')
@section('page_title', 'Modify Patient Details')
@section('breadcrumb', 'Patients / Edit')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card card-custom">
            <div class="card-header-custom">
                <h5><i class="bi bi-pencil-square text-primary"></i> Edit Patient: {{ $patient->full_name }} ({{ $patient->patient_reference }})</h5>
                <a href="{{ route('admin.patients.show', $patient->id) }}" class="btn btn-sm btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Back to Profile
                </a>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('admin.patients.update', $patient->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="full_name" class="form-label">Full Name *</label>
                            <input type="text" name="full_name" id="full_name" class="form-control" value="{{ old('full_name', $patient->full_name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $patient->user->email ?? '') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $patient->user->phone ?? '') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="date_of_birth" class="form-label">Date of Birth</label>
                            <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" value="{{ old('date_of_birth', $patient->date_of_birth ? $patient->date_of_birth->format('Y-m-d') : '') }}">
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
                            <label for="status" class="form-label">Account Status *</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="active" {{ old('status', $patient->user->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $patient->user->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive / Suspended</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label for="password" class="form-label">Reset Password (leave empty to keep current)</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Enter new password if changing">
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">Address</label>
                            <textarea name="address" id="address" rows="2" class="form-control">{{ old('address', $patient->address) }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.patients.show', $patient->id) }}" class="btn btn-outline-custom">Cancel</a>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-save me-1"></i> Update Patient Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
