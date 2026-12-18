@extends('layouts.app')

@section('title', 'Create Medical Prescription')
@section('page_title', 'Issue Medical Prescription')
@section('breadcrumb', 'Prescriptions / Create')

@section('content')
<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card card-custom">
            <div class="card-header-custom">
                <div class="d-flex align-items-center gap-2">
                    <h5><i class="bi bi-prescription2 text-teal"></i> New Clinical Prescription Form</h5>
                </div>
                <a href="{{ route('doctor.prescriptions.index') }}" class="btn btn-sm btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Back to Prescriptions
                </a>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('doctor.prescriptions.store') }}" method="POST" id="prescriptionForm">
                    @csrf

                    <!-- Doctor Header Read-only Info -->
                    <div class="alert alert-light border small text-muted mb-4 d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Prescribing Physician:</strong> Dr. {{ $doctor->user->name }} ({{ $doctor->specialization }}) &bull; Council Reg: <code>{{ $doctor->medical_registration_number }}</code>
                        </div>
                        <span class="badge bg-success-light text-success border border-success-subtle"><i class="bi bi-shield-check me-1"></i>Authorized Practitioner</span>
                    </div>

                    <!-- Row 1: Patient Selection & Date -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label for="patient_id" class="form-label">Select Patient *</label>
                            <select name="patient_id" id="patient_id" class="form-select" required>
                                <option value="">-- Choose Patient --</option>
                                @foreach($patients as $pt)
                                    <option value="{{ $pt->id }}" {{ (old('patient_id', $selectedPatient?->id) == $pt->id) ? 'selected' : '' }}>
                                        {{ $pt->full_name }} ({{ $pt->patient_reference }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="appointment_id" class="form-label">Linked Consultation Appointment (Optional)</label>
                            <select name="appointment_id" id="appointment_id" class="form-select">
                                <option value="">-- Direct Consultation (No Appointment) --</option>
                                @foreach($appointments as $app)
                                    <option value="{{ $app->id }}" {{ (old('appointment_id', $selectedAppointment?->id) == $app->id) ? 'selected' : '' }}>
                                        #{{ $app->id }} - {{ $app->patient->full_name }} ({{ $app->appointment_date->format('M d') }} - {{ $app->appointment_time }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="prescription_date" class="form-label">Prescription Date *</label>
                            <input type="date" name="prescription_date" id="prescription_date" class="form-control" value="{{ old('prescription_date', date('Y-m-d')) }}" required>
                        </div>
                    </div>

                    <!-- Row 2: Diagnosis / Notes -->
                    <div class="mb-4">
                        <label for="diagnosis_notes" class="form-label">Clinical Diagnosis & Medical Observations *</label>
                        <textarea name="diagnosis_notes" id="diagnosis_notes" rows="3" class="form-control" placeholder="Enter patient diagnosis, presenting symptoms, blood pressure/vitals, and clinical recommendations..." required>{{ old('diagnosis_notes') }}</textarea>
                    </div>

                    <!-- Row 3: Prescribed Medicines (Dynamic Repeater) -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-primary mb-0"><i class="bi bi-capsule me-1"></i> Prescribed Medications Regimen</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="addMedicineBtn">
                                <i class="bi bi-plus-lg me-1"></i> Add Another Medicine
                            </button>
                        </div>

                        <div id="medicineRepeaterContainer">
                            @if(old('medicines'))
                                @foreach(old('medicines') as $index => $oldMed)
                                    <div class="medicine-item-row p-3 mb-3 border rounded bg-light position-relative">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-secondary">Medication #{{ $index + 1 }}</span>
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-medicine">
                                                <i class="bi bi-trash me-1"></i>Remove
                                            </button>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-md-4">
                                                <label class="form-label small">Medicine Name *</label>
                                                <input type="text" name="medicines[{{ $index }}][medicine_name]" class="form-control" placeholder="e.g. Amoxicillin, Paracetamol" value="{{ $oldMed['medicine_name'] ?? '' }}" required>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label small">Dosage *</label>
                                                <input type="text" name="medicines[{{ $index }}][dosage]" class="form-control" placeholder="e.g. 500mg, 1 tab" value="{{ $oldMed['dosage'] ?? '' }}" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small">Frequency *</label>
                                                <input type="text" name="medicines[{{ $index }}][frequency]" class="form-control" placeholder="e.g. 1-0-1, Twice daily" value="{{ $oldMed['frequency'] ?? '' }}" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small">Duration *</label>
                                                <input type="text" name="medicines[{{ $index }}][duration]" class="form-control" placeholder="e.g. 5 days, 2 weeks" value="{{ $oldMed['duration'] ?? '' }}" required>
                                            </div>
                                            <div class="col-12 mt-2">
                                                <label class="form-label small">Instructions</label>
                                                <input type="text" name="medicines[{{ $index }}][instructions]" class="form-control" placeholder="e.g. Take after meals with plenty of water" value="{{ $oldMed['instructions'] ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <!-- Default initial medicine row -->
                                <div class="medicine-item-row p-3 mb-3 border rounded bg-light position-relative">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-secondary">Medication #1</span>
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-medicine">
                                            <i class="bi bi-trash me-1"></i>Remove
                                        </button>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <label class="form-label small">Medicine Name *</label>
                                            <input type="text" name="medicines[0][medicine_name]" class="form-control" placeholder="e.g. Amoxicillin, Paracetamol" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small">Dosage *</label>
                                            <input type="text" name="medicines[0][dosage]" class="form-control" placeholder="e.g. 500mg, 1 tablet" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">Frequency *</label>
                                            <input type="text" name="medicines[0][frequency]" class="form-control" placeholder="e.g. 1-0-1, Twice daily" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">Duration *</label>
                                            <input type="text" name="medicines[0][duration]" class="form-control" placeholder="e.g. 5 days, 2 weeks" required>
                                        </div>
                                        <div class="col-12 mt-2">
                                            <label class="form-label small">Instructions</label>
                                            <input type="text" name="medicines[0][instructions]" class="form-control" placeholder="e.g. Take after meals with a full glass of water">
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Row 4: Follow-up Date Validation -->
                    <div class="p-3 border rounded bg-light mb-4">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-6">
                                <label for="follow_up_date" class="form-label fw-bold mb-1">
                                    <i class="bi bi-calendar-event text-teal me-1"></i> Next Follow-up Consultation Date
                                </label>
                                <input type="date" name="follow_up_date" id="follow_up_date" class="form-control" value="{{ old('follow_up_date') }}">
                                <div id="followUpError" class="text-danger small mt-1 d-none">
                                    <i class="bi bi-exclamation-circle me-1"></i> The follow-up date must not be earlier than the prescription date.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">
                                    <strong>Automated Tracking:</strong> Entering a follow-up date automatically generates a reminder in both your clinical calendar and the patient's schedule. The status will dynamically calculate as Upcoming, Due Today, or Overdue.
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Submission -->
                    <div class="pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="{{ route('doctor.prescriptions.index') }}" class="btn btn-outline-custom">Cancel</a>
                        <button type="submit" class="btn btn-teal-custom px-4 py-2" id="submitPrescriptionBtn">
                            <i class="bi bi-check2-circle me-1"></i> Save & Issue Prescription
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
    const rxDateInput = document.getElementById('prescription_date');
    const fuDateInput = document.getElementById('follow_up_date');
    const errorDiv = document.getElementById('followUpError');
    const submitBtn = document.getElementById('submitPrescriptionBtn');

    function validateDates() {
        if (fuDateInput.value && rxDateInput.value) {
            if (new Date(fuDateInput.value) < new Date(rxDateInput.value)) {
                errorDiv.classList.remove('d-none');
                submitBtn.disabled = true;
                return false;
            } else {
                errorDiv.classList.add('d-none');
                submitBtn.disabled = false;
                return true;
            }
        }
        errorDiv.classList.add('d-none');
        submitBtn.disabled = false;
        return true;
    }

    rxDateInput.addEventListener('change', validateDates);
    fuDateInput.addEventListener('change', validateDates);

    document.getElementById('prescriptionForm').addEventListener('submit', function (e) {
        if (!validateDates()) {
            e.preventDefault();
        }
    });
});
</script>
@endpush
