@extends('layouts.app')

@section('title', 'My Profile')
@section('page_title', 'Doctor Profile & Credentials')
@section('breadcrumb', 'Doctor / Profile')

@section('content')
<div class="row g-4">
    <!-- Doctor Profile Information Form -->
    <div class="col-lg-7">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-person-badge-fill text-teal"></i> Professional Practitioner Profile</h5>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('doctor.profile.update') }}" method="POST">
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
                            <label for="medical_registration_number" class="form-label">Medical Registration / Council ID</label>
                            <input type="text" id="medical_registration_number" class="form-control bg-light" value="{{ $doctor->medical_registration_number }}" readonly title="Council ID can only be changed by Administrator">
                        </div>

                        <div class="col-md-6">
                            <label for="qualification" class="form-label">Qualifications *</label>
                            <input type="text" name="qualification" id="qualification" class="form-control" value="{{ old('qualification', $doctor->qualification) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="category_id" class="form-label">Medical Category / Specialization *</label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">-- Select Medical Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" data-department="{{ $category->department }}" {{ (string) old('category_id', $doctor->category_id) === (string) $category->id ? 'selected' : '' }}>
                                        {{ $category->name }} ({{ $category->department }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="department" class="form-label">Department *</label>
                            <input type="text" name="department" id="department" class="form-control" value="{{ old('department', $doctor->department) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="years_of_experience" class="form-label">Years of Experience *</label>
                            <input type="number" name="years_of_experience" id="years_of_experience" class="form-control" min="0" max="60" value="{{ old('years_of_experience', $doctor->years_of_experience) }}" required>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-teal-custom">
                            <i class="bi bi-save me-1"></i> Update Professional Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Password Change Form -->
    <div class="col-lg-5" id="passwordSection">
        <div class="card card-custom h-100">
            <div class="card-header-custom">
                <h5><i class="bi bi-shield-lock-fill text-primary"></i> Change Password</h5>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('doctor.profile.password') }}" method="POST">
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

                    <button type="submit" class="btn btn-primary-custom mt-2">
                        <i class="bi bi-key me-1"></i> Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('category_id')?.addEventListener('change', function () {
    const departmentInput = document.getElementById('department');
    const opt = this.options[this.selectedIndex];
    if (departmentInput && opt && opt.dataset.department) {
        departmentInput.value = opt.dataset.department;
    }
});
</script>
@endpush
