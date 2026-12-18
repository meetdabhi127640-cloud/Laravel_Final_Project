@extends('layouts.app')

@section('title', 'Edit Prescription - ' . $prescription->getPrescriptionCode())
@section('page_title', 'Modify Prescription: ' . $prescription->getPrescriptionCode())
@section('breadcrumb', 'Prescriptions / Edit')

@section('content')
<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card card-custom">
            <div class="card-header-custom">
                <div class="d-flex align-items-center gap-2">
                    <h5><i class="bi bi-pencil-square text-teal"></i> Edit Prescription {{ $prescription->getPrescriptionCode() }}</h5>
                </div>
                <a href="{{ route('doctor.prescriptions.show', $prescription->id) }}" class="btn btn-sm btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Back to Details
                </a>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('doctor.prescriptions.update', $prescription->id) }}" method="POST" id="prescriptionEditForm">
                    @csrf
                    @method('PUT')

                    <!-- Patient Info Read-Only -->
                    <div class="p-3 border rounded bg-light mb-4 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small">Patient:</span>
                            <span class="fw-bold fs-6 ms-1">{{ $prescription->patient->full_name }}</span>
                            <span class="badge bg-primary ms-2">{{ $prescription->patient->patient_reference }}</span>
                        </div>
                        <div class="small text-muted">
                            Prescription ID: <code>#{{ $prescription->id }}</code>
                        </div>
                    </div>

                    <!-- Row 1: Date -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="prescription_date" class="form-label">Prescription Date *</label>
                            <input type="date" name="prescription_date" id="prescription_date" class="form-control" value="{{ old('prescription_date', $prescription->prescription_date->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="follow_up_date" class="form-label">Next Follow-up Consultation Date</label>
                            <input type="date" name="follow_up_date" id="follow_up_date" class="form-control" value="{{ old('follow_up_date', $prescription->follow_up_date ? $prescription->follow_up_date->format('Y-m-d') : '') }}">
                            <div id="followUpError" class="text-danger small mt-1 d-none">
                                <i class="bi bi-exclamation-circle me-1"></i> The follow-up date must not be earlier than the prescription date.
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Diagnosis -->
                    <div class="mb-4">
                        <label for="diagnosis_notes" class="form-label">Clinical Diagnosis & Medical Observations *</label>
                        <textarea name="diagnosis_notes" id="diagnosis_notes" rows="3" class="form-control" required>{{ old('diagnosis_notes', $prescription->diagnosis_notes) }}</textarea>
                    </div>

                    <!-- Row 3: Prescribed Medicines (Dynamic Repeater) -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-primary mb-0"><i class="bi bi-capsule me-1"></i> Prescribed Medications</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="addMedicineBtn">
                                <i class="bi bi-plus-lg me-1"></i> Add Another Medicine
                            </button>
                        </div>

                        <div id="medicineRepeaterContainer">
                            @foreach($prescription->medicines as $index => $med)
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
                                            <input type="text" name="medicines[{{ $index }}][medicine_name]" class="form-control" value="{{ $med->medicine_name }}" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small">Dosage *</label>
                                            <input type="text" name="medicines[{{ $index }}][dosage]" class="form-control" value="{{ $med->dosage }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">Frequency *</label>
                                            <input type="text" name="medicines[{{ $index }}][frequency]" class="form-control" value="{{ $med->frequency }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">Duration *</label>
                                            <input type="text" name="medicines[{{ $index }}][duration]" class="form-control" value="{{ $med->duration }}" required>
                                        </div>
                                        <div class="col-12 mt-2">
                                            <label class="form-label small">Instructions</label>
                                            <input type="text" name="medicines[{{ $index }}][instructions]" class="form-control" value="{{ $med->instructions }}">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Submission -->
                    <div class="pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="{{ route('doctor.prescriptions.show', $prescription->id) }}" class="btn btn-outline-custom">Cancel</a>
                        <button type="submit" class="btn btn-teal-custom px-4 py-2" id="submitPrescriptionBtn">
                            <i class="bi bi-save me-1"></i> Update Prescription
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

    document.getElementById('prescriptionEditForm').addEventListener('submit', function (e) {
        if (!validateDates()) {
            e.preventDefault();
        }
    });
});
</script>
@endpush
