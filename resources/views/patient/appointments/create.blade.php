@extends('layouts.app')

@section('title', 'Book Appointment')
@section('page_title', 'Book Clinical Consultation')
@section('breadcrumb', 'Appointments / Book')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card card-custom">
            <div class="card-header-custom">
                <h5><i class="bi bi-calendar-plus-fill text-primary"></i> Consultation Booking Form</h5>
                <a href="{{ route('patient.appointments.index') }}" class="btn btn-sm btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> My Appointments
                </a>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('patient.appointments.store') }}" method="POST" id="appointmentBookingForm">
                    @csrf
                    <div class="row g-3">
                        <!-- Medical Category Filter -->
                        <div class="col-12">
                            <label for="category_id" class="form-label">Select Medical Category</label>
                            <select name="category_id" id="category_id" class="form-select">
                                <option value="">-- All Medical Categories ({{ $categories->count() }}) --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ (string) old('category_id', $selectedCategoryId) === (string) $category->id ? 'selected' : '' }}>
                                        {{ $category->name }} &mdash; {{ $category->department }} ({{ $category->approved_doctors_count }} {{ Str::plural('Doctor', $category->approved_doctors_count) }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Filter consulting physicians by specialty, or leave on All Categories.</small>
                        </div>

                        <!-- Doctor Selection -->
                        <div class="col-12">
                            <label for="doctor_id" class="form-label">Select Consulting Physician *</label>
                            <select name="doctor_id" id="doctor_id" class="form-select" required>
                                <option value="">-- Choose Specialist Physician --</option>
                                @foreach($doctors as $doc)
                                    <option value="{{ $doc->id }}" data-category-id="{{ $doc->category_id }}" {{ (string) old('doctor_id', $selectedDoctorId) === (string) $doc->id ? 'selected' : '' }}>
                                        Dr. {{ $doc->user->name }} &mdash; {{ $doc->specialization }} ({{ $doc->department }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" id="doctorFilterStatus">Showing all {{ $doctors->count() }} approved specialist physicians.</small>
                        </div>

                        <!-- Date -->
                        <div class="col-md-6">
                            <label for="appointment_date" class="form-label">Preferred Appointment Date *</label>
                            <input type="date" name="appointment_date" id="appointment_date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('appointment_date', date('Y-m-d')) }}" required>
                            <small class="text-muted">Past dates are automatically disabled.</small>
                        </div>

                        <!-- Time Slot -->
                        <div class="col-md-6">
                            <label for="appointment_time" class="form-label">Preferred Time Slot *</label>
                            <select name="appointment_time" id="appointment_time" class="form-select" required>
                                <option value="">-- Select Time Slot --</option>
                                <option value="09:00 AM" {{ old('appointment_time') === '09:00 AM' ? 'selected' : '' }}>09:00 AM - Morning Slot</option>
                                <option value="09:30 AM" {{ old('appointment_time') === '09:30 AM' ? 'selected' : '' }}>09:30 AM - Morning Slot</option>
                                <option value="10:00 AM" {{ old('appointment_time') === '10:00 AM' ? 'selected' : '' }}>10:00 AM - Morning Slot</option>
                                <option value="10:30 AM" {{ old('appointment_time') === '10:30 AM' ? 'selected' : '' }}>10:30 AM - Morning Slot</option>
                                <option value="11:00 AM" {{ old('appointment_time') === '11:00 AM' ? 'selected' : '' }}>11:00 AM - Morning Slot</option>
                                <option value="11:30 AM" {{ old('appointment_time') === '11:30 AM' ? 'selected' : '' }}>11:30 AM - Morning Slot</option>
                                <option value="02:00 PM" {{ old('appointment_time') === '02:00 PM' ? 'selected' : '' }}>02:00 PM - Afternoon Slot</option>
                                <option value="02:30 PM" {{ old('appointment_time') === '02:30 PM' ? 'selected' : '' }}>02:30 PM - Afternoon Slot</option>
                                <option value="03:00 PM" {{ old('appointment_time') === '03:00 PM' ? 'selected' : '' }}>03:00 PM - Afternoon Slot</option>
                                <option value="03:30 PM" {{ old('appointment_time') === '03:30 PM' ? 'selected' : '' }}>03:30 PM - Afternoon Slot</option>
                                <option value="04:00 PM" {{ old('appointment_time') === '04:00 PM' ? 'selected' : '' }}>04:00 PM - Evening Slot</option>
                                <option value="04:30 PM" {{ old('appointment_time') === '04:30 PM' ? 'selected' : '' }}>04:30 PM - Evening Slot</option>
                            </select>
                        </div>

                        <!-- Reason -->
                        <div class="col-12">
                            <label for="reason" class="form-label">Primary Reason for Visit *</label>
                            <input type="text" name="reason" id="reason" class="form-control" placeholder="e.g. Chest pain follow-up, routine diabetic checkup, persistent fever" value="{{ old('reason') }}" required>
                        </div>

                        <!-- Notes -->
                        <div class="col-12">
                            <label for="notes" class="form-label">Additional Symptoms / Clinical Notes (Optional)</label>
                            <textarea name="notes" id="notes" rows="3" class="form-control" placeholder="Provide any additional details or current medications for the doctor's preview...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="{{ route('patient.appointments.index') }}" class="btn btn-outline-custom">Cancel</a>
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="bi bi-send me-1"></i> Send Appointment Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
    $doctorsPayload = $doctors->map(fn ($doc) => [
        'id' => (string) $doc->id,
        'category_id' => $doc->category_id ? (string) $doc->category_id : '',
        'label' => 'Dr. ' . $doc->user->name . ' — ' . $doc->specialization . ' (' . $doc->department . ')',
    ])->values();
@endphp
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.getElementById('category_id');
    const doctorSelect = document.getElementById('doctor_id');
    const statusText = document.getElementById('doctorFilterStatus');
    const allDoctors = @json($doctorsPayload);

    if (!categorySelect || !doctorSelect) {
        return;
    }

    function renderDoctorOptions(keepSelection) {
        const selectedCategory = categorySelect.value;
        const previousDoctor = keepSelection ? doctorSelect.value : '';

        const filtered = selectedCategory
            ? allDoctors.filter(doc => doc.category_id === selectedCategory)
            : allDoctors;

        doctorSelect.innerHTML = '';

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = filtered.length
            ? '-- Choose Specialist Physician --'
            : '-- No Approved Physicians in This Category Yet --';
        doctorSelect.appendChild(placeholder);

        filtered.forEach(doc => {
            const option = document.createElement('option');
            option.value = doc.id;
            option.textContent = doc.label;
            option.dataset.categoryId = doc.category_id;
            if (previousDoctor && doc.id === previousDoctor) {
                option.selected = true;
            }
            doctorSelect.appendChild(option);
        });

        if (selectedCategory && filtered.length === 1 && !doctorSelect.value) {
            doctorSelect.value = filtered[0].id;
        }

        if (statusText) {
            if (!selectedCategory) {
                statusText.textContent = `Showing all ${filtered.length} approved specialist physicians.`;
            } else if (filtered.length === 0) {
                statusText.textContent = 'No approved physicians are currently assigned to this category.';
            } else {
                const catName = categorySelect.options[categorySelect.selectedIndex].text.split('—')[0].trim();
                statusText.textContent = `Showing ${filtered.length} specialist ${filtered.length === 1 ? 'physician' : 'physicians'} in ${catName}.`;
            }
        }
    }

    categorySelect.addEventListener('change', function () {
        renderDoctorOptions(true);
    });

    doctorSelect.addEventListener('change', function () {
        const selectedId = doctorSelect.value;
        if (!selectedId || categorySelect.value) {
            return;
        }
        const doc = allDoctors.find(d => d.id === selectedId);
        if (doc && doc.category_id) {
            categorySelect.value = doc.category_id;
        }
    });

    if (categorySelect.value) {
        renderDoctorOptions(true);
    }
});
</script>
@endpush
