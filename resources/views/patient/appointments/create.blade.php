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
                        <!-- Doctor Selection -->
                        <div class="col-12">
                            <label for="doctor_id" class="form-label">Select Consulting Physician *</label>
                            <select name="doctor_id" id="doctor_id" class="form-select" required>
                                <option value="">-- Choose Specialist Physician --</option>
                                @foreach($doctors as $doc)
                                    <option value="{{ $doc->id }}" {{ (old('doctor_id', $selectedDoctorId) == $doc->id) ? 'selected' : '' }}>
                                        Dr. {{ $doc->user->name }} &mdash; {{ $doc->specialization }} ({{ $doc->department }})
                                    </option>
                                @endforeach
                            </select>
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
