@extends('layouts.auth')

@section('title', 'Doctor Registration')
@section('card_class', 'wide')

@section('content')
    <div class="text-center mb-3">
        <h3 class="h5 fw-bold mb-1">Doctor Practitioner Registration</h3>
        <p class="text-muted small">Submit your professional medical details to join the MedPrescribe clinical platform</p>
    </div>

    <div class="alert alert-warning border small text-dark mb-4 d-flex align-items-center shadow-sm">
        <i class="bi bi-shield-exclamation fs-4 text-warning me-2"></i>
        <div>
            <strong>Administrative Approval Required:</strong> In accordance with medical record regulations, newly registered doctors will be marked with <code>status = pending</code>. You cannot access the Doctor Dashboard or create prescriptions until verified and approved by the hospital Administrator.
        </div>
    </div>

    <form action="{{ route('doctor.register.post') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label">Full Name (with Dr. prefix) *</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person"></i></span>
                    <input type="text" name="name" id="name" class="form-control border-start-0 ps-0" placeholder="e.g. Sarah Jenkins" value="{{ old('name') }}" required>
                </div>
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label">Professional Email Address *</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="email" class="form-control border-start-0 ps-0" placeholder="dr.sarah@hospital.com" value="{{ old('email') }}" required>
                </div>
            </div>

            <div class="col-md-6">
                <label for="phone" class="form-label">Contact Phone *</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-telephone"></i></span>
                    <input type="text" name="phone" id="phone" class="form-control border-start-0 ps-0" placeholder="+1 555-0144" value="{{ old('phone') }}" required>
                </div>
            </div>

            <div class="col-md-6">
                <label for="qualification" class="form-label">Qualifications *</label>
                <input type="text" name="qualification" id="qualification" class="form-control" placeholder="e.g. MBBS, MD (Cardiology)" value="{{ old('qualification') }}" required>
            </div>

            <div class="col-md-6">
                <label for="category_id" class="form-label">Medical Category / Specialization *</label>
                <select name="category_id" id="category_id" class="form-select" required>
                    <option value="">-- Select Medical Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" data-department="{{ $category->department }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }} ({{ $category->department }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label for="department" class="form-label">Clinical Department *</label>
                <input type="text" name="department" id="department" class="form-control" placeholder="Auto-filled from category" value="{{ old('department') }}" required>
            </div>

            <div class="col-md-6">
                <label for="medical_registration_number" class="form-label">Medical Registration No. (Council ID) *</label>
                <input type="text" name="medical_registration_number" id="medical_registration_number" class="form-control" placeholder="e.g. MED-REG-98214" value="{{ old('medical_registration_number') }}" required>
            </div>

            <div class="col-md-6">
                <label for="years_of_experience" class="form-label">Years of Experience *</label>
                <input type="number" name="years_of_experience" id="years_of_experience" class="form-control" min="0" max="60" placeholder="e.g. 8" value="{{ old('years_of_experience') }}" required>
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
            <button type="submit" class="btn btn-teal-custom w-100 justify-content-center py-2 mb-3">
                <i class="bi bi-file-earmark-check me-1"></i> Submit Doctor Registration for Approval
            </button>
        </div>

        <div class="text-center">
            <span class="text-muted small">Already approved?</span>
            <a href="{{ route('login') }}" class="fw-semibold text-teal text-decoration-none small ms-1">Sign In</a>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const categorySelect = document.getElementById('category_id');
            const departmentInput = document.getElementById('department');
            if (categorySelect && departmentInput) {
                categorySelect.addEventListener('change', function () {
                    const selected = categorySelect.options[categorySelect.selectedIndex];
                    if (selected && selected.dataset.department) {
                        departmentInput.value = selected.dataset.department;
                    }
                });
            }
        });
    </script>
@endsection
