@extends('layouts.app')

@section('title', 'Add Doctor')
@section('page_title', 'Register Doctor Manually')
@section('breadcrumb', 'Doctors / Create')

@section('content')
<div class="row">
    <div class="col-lg-9 mx-auto">
        <div class="card card-custom">
            <div class="card-header-custom">
                <h5><i class="bi bi-person-badge-fill text-teal"></i> Add New Medical Practitioner</h5>
                <a href="{{ route('admin.doctors.index') }}" class="btn btn-sm btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Back to Doctors
                </a>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('admin.doctors.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Doctor Full Name (with Dr. prefix) *</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Sarah Jenkins" value="{{ old('name') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="dr.sarah@hospital.com" value="{{ old('email') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="text" name="phone" id="phone" class="form-control" placeholder="+1 555-0144" value="{{ old('phone') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="medical_registration_number" class="form-label">Medical Registration / License No. *</label>
                            <input type="text" name="medical_registration_number" id="medical_registration_number" class="form-control" placeholder="e.g. MED-REG-77412" value="{{ old('medical_registration_number') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="qualification" class="form-label">Qualifications *</label>
                            <input type="text" name="qualification" id="qualification" class="form-control" placeholder="e.g. MBBS, MD, FRCP" value="{{ old('qualification') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="category_id" class="form-label">Medical Category / Specialization *</label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">-- Select Medical Category --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" data-department="{{ $cat->department }}" {{ (string) old('category_id', $selectedCategoryId) === (string) $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }} ({{ $cat->department }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="department" class="form-label">Department *</label>
                            <input type="text" name="department" id="department" class="form-control" placeholder="Auto-filled from selected category" value="{{ old('department') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="years_of_experience" class="form-label">Years of Experience *</label>
                            <input type="number" name="years_of_experience" id="years_of_experience" class="form-control" min="0" max="60" value="{{ old('years_of_experience', 5) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="approval_status" class="form-label">Initial Approval Status *</label>
                            <select name="approval_status" id="approval_status" class="form-select" required>
                                <option value="approved" {{ old('approval_status') === 'approved' ? 'selected' : '' }}>Approved (Immediate Full Access)</option>
                                <option value="pending" {{ old('approval_status') === 'pending' ? 'selected' : '' }}>Pending (Needs Further Verification)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label">Default Password *</label>
                            <input type="password" name="password" id="password" class="form-control" value="password123" required>
                            <small class="text-muted">Default demo password: <code>password123</code></small>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-custom">Cancel</a>
                        <button type="submit" class="btn btn-teal-custom">
                            <i class="bi bi-check2-circle me-1"></i> Register Doctor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.getElementById('category_id');
    const departmentInput = document.getElementById('department');
    if (categorySelect && departmentInput) {
        const syncDepartment = function () {
            const opt = categorySelect.options[categorySelect.selectedIndex];
            if (opt && opt.dataset.department) {
                departmentInput.value = opt.dataset.department;
            }
        };
        categorySelect.addEventListener('change', syncDepartment);
        if (!departmentInput.value) {
            syncDepartment();
        }
    }
});
</script>
@endpush
