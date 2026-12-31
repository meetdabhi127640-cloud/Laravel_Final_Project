@extends('layouts.app')

@section('title', 'Edit Doctor')
@section('page_title', 'Modify Doctor Record')
@section('breadcrumb', 'Doctors / Edit')

@section('content')
<div class="row">
    <div class="col-lg-9 mx-auto">
        <div class="card card-custom">
            <div class="card-header-custom">
                <h5><i class="bi bi-pencil-square text-teal"></i> Edit Doctor: Dr. {{ $doctor->user->name }}</h5>
                <a href="{{ route('admin.doctors.show', $doctor->id) }}" class="btn btn-sm btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Back to Profile
                </a>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('admin.doctors.update', $doctor->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Doctor Name *</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $doctor->user->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $doctor->user->email) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $doctor->user->phone) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="medical_registration_number" class="form-label">Medical Registration No. *</label>
                            <input type="text" name="medical_registration_number" id="medical_registration_number" class="form-control" value="{{ old('medical_registration_number', $doctor->medical_registration_number) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="qualification" class="form-label">Qualification *</label>
                            <input type="text" name="qualification" id="qualification" class="form-control" value="{{ old('qualification', $doctor->qualification) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="category_id" class="form-label">Medical Category / Specialization *</label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">-- Select Medical Category --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" data-department="{{ $cat->department }}" {{ (string) old('category_id', $doctor->category_id) === (string) $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }} ({{ $cat->department }})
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

                        <div class="col-md-6">
                            <label for="approval_status" class="form-label">Approval Status *</label>
                            <select name="approval_status" id="approval_status" class="form-select" required>
                                <option value="approved" {{ old('approval_status', $doctor->approval_status) === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="pending" {{ old('approval_status', $doctor->approval_status) === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="rejected" {{ old('approval_status', $doctor->approval_status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label">Account Status *</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="active" {{ old('status', $doctor->user->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $doctor->user->status) === 'inactive' ? 'selected' : '' }}>Inactive / Suspended</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label for="password" class="form-label">Reset Password (leave empty to retain current)</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="New password">
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.doctors.show', $doctor->id) }}" class="btn btn-outline-custom">Cancel</a>
                        <button type="submit" class="btn btn-teal-custom">
                            <i class="bi bi-save me-1"></i> Update Doctor Information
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
document.getElementById('category_id')?.addEventListener('change', function () {
    const departmentInput = document.getElementById('department');
    const opt = this.options[this.selectedIndex];
    if (departmentInput && opt && opt.dataset.department) {
        departmentInput.value = opt.dataset.department;
    }
});
</script>
@endpush
