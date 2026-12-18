<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $prescription->getPrescriptionCode() }} - Medical Prescription</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #F1F5F9;
            font-family: 'Inter', sans-serif;
            color: #172033;
            padding: 2rem 0;
        }

        .prescription-container {
            max-width: 820px;
            margin: 0 auto;
            background: #FFFFFF;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
            padding: 2.5rem;
            position: relative;
        }

        .clinic-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .clinic-logo-icon {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563EB, #0EA5A4);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .rx-symbol {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #2563EB;
            line-height: 1;
        }

        .patient-info-box {
            background: #F8FAFC;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
            padding: 1.25rem;
        }

        .med-table th {
            background: #F8FAFC;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748B;
        }

        .doctor-signature-line {
            width: 200px;
            border-top: 2px solid #1E293B;
            margin-top: 3.5rem;
            text-align: center;
            padding-top: 0.5rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        @media print {
            body {
                background: #FFFFFF !important;
                padding: 0 !important;
            }
            .prescription-container {
                box-shadow: none !important;
                border: none !important;
                padding: 1rem !important;
                max-width: 100% !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="container text-center mb-4 no-print">
        <button onclick="window.print()" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm me-2">
            <i class="bi bi-printer me-2"></i> Print Prescription
        </button>
        <button onclick="window.history.back()" class="btn btn-outline-secondary px-4 py-2 fw-semibold">
            <i class="bi bi-arrow-left me-2"></i> Back
        </button>
    </div>

    <div class="prescription-container">
        <!-- Clinic Header -->
        <div class="d-flex justify-content-between align-items-center border-bottom pb-4 mb-4">
            <div class="clinic-brand">
                <div class="clinic-logo-icon">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>
                <div>
                    <h2 class="h4 fw-bold mb-0">MedPrescribe Healthcare Clinic</h2>
                    <p class="text-muted small mb-0">Advanced Outpatient & Multi-Specialty Consultation Center</p>
                    <small class="text-muted">License: HP-88294-CL &bull; Contact: +1 (800) 555-MEDP</small>
                </div>
            </div>
            <div class="text-end">
                <span class="badge bg-primary fs-6 px-3 py-2 mb-1">{{ $prescription->getPrescriptionCode() }}</span>
                <div class="small text-muted"><strong>Prescription Date:</strong> {{ $prescription->prescription_date->format('M d, Y') }}</div>
            </div>
        </div>

        <!-- Doctor & Patient Details -->
        <div class="row g-4 mb-4">
            <!-- Doctor Details -->
            <div class="col-md-6">
                <div class="p-3 border rounded h-100 bg-white">
                    <div class="text-primary small fw-bold text-uppercase mb-1"><i class="bi bi-person-badge me-1"></i> Consulting Doctor</div>
                    <h5 class="fw-bold mb-1">Dr. {{ $prescription->doctor->user->name }}</h5>
                    <div class="text-muted small mb-1">{{ $prescription->doctor->qualification }}</div>
                    <div class="badge bg-light text-dark border mb-2">{{ $prescription->doctor->specialization }} &bull; {{ $prescription->doctor->department }}</div>
                    <div class="small text-muted">
                        <div><strong>Reg No:</strong> {{ $prescription->doctor->medical_registration_number }}</div>
                        <div><strong>Experience:</strong> {{ $prescription->doctor->years_of_experience }} Years</div>
                    </div>
                </div>
            </div>

            <!-- Patient Details -->
            <div class="col-md-6">
                <div class="patient-info-box h-100">
                    <div class="text-primary small fw-bold text-uppercase mb-1"><i class="bi bi-person me-1"></i> Patient Information</div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h5 class="fw-bold mb-0">{{ $prescription->patient->full_name }}</h5>
                        <span class="badge bg-secondary">{{ $prescription->patient->patient_reference }}</span>
                    </div>
                    <div class="row g-1 small text-muted mt-2">
                        <div class="col-6"><strong>Gender:</strong> {{ $prescription->patient->gender ?? 'Not Specified' }}</div>
                        <div class="col-6"><strong>DOB:</strong> {{ $prescription->patient->date_of_birth ? $prescription->patient->date_of_birth->format('M d, Y') : 'N/A' }}</div>
                        <div class="col-6"><strong>Phone:</strong> {{ $prescription->patient->user->phone ?? 'N/A' }}</div>
                        <div class="col-6"><strong>Email:</strong> {{ $prescription->patient->user->email }}</div>
                        @if($prescription->patient->address)
                            <div class="col-12 mt-1"><strong>Address:</strong> {{ $prescription->patient->address }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Diagnosis / Notes -->
        <div class="mb-4">
            <h6 class="fw-bold text-secondary text-uppercase small mb-2"><i class="bi bi-clipboard2-pulse me-1"></i> Clinical Diagnosis & Observations:</h6>
            <div class="p-3 border rounded bg-light">
                <p class="mb-0">{{ $prescription->diagnosis_notes }}</p>
            </div>
        </div>

        <!-- Prescribed Medications -->
        <div class="mb-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="rx-symbol">&#8478;</div>
                <h5 class="fw-bold mb-0">Medications & Dosage Regimen</h5>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle med-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 5%">#</th>
                            <th style="width: 30%">Medicine Name</th>
                            <th style="width: 15%">Dosage</th>
                            <th style="width: 20%">Frequency</th>
                            <th style="width: 15%">Duration</th>
                            <th style="width: 20%">Instructions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($prescription->medicines as $idx => $med)
                            <tr>
                                <td class="text-center fw-bold">{{ $idx + 1 }}</td>
                                <td class="fw-bold text-primary">{{ $med->medicine_name }}</td>
                                <td>{{ $med->dosage }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $med->frequency }}</span></td>
                                <td>{{ $med->duration }}</td>
                                <td class="small text-muted">{{ $med->instructions ?? 'As directed' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Follow-up Consultation & Footer Sign-off -->
        <div class="row align-items-end pt-3 mt-4 border-top">
            <div class="col-md-7">
                @if($prescription->follow_up_date)
                    <div class="alert alert-info border mb-0 py-2 px-3 small d-inline-flex align-items-center gap-2">
                        <i class="bi bi-calendar-event fs-5 text-primary"></i>
                        <div>
                            <strong>Next Follow-up Consultation:</strong>
                            <span class="fw-bold text-dark">{{ $prescription->follow_up_date->format('l, F d, Y') }}</span>
                            <div class="text-muted" style="font-size: 0.75rem;">Please present this prescription during the follow-up visit.</div>
                        </div>
                    </div>
                @else
                    <div class="text-muted small">No immediate follow-up required unless symptoms persist.</div>
                @endif
            </div>
            <div class="col-md-5 text-end">
                <div class="d-inline-block text-center">
                    <div class="text-muted small mb-1"><i class="bi bi-check2-circle text-success me-1"></i> Digitally Signed & Authenticated</div>
                    <div class="doctor-signature-line">
                        Dr. {{ $prescription->doctor->user->name }}
                        <div class="text-muted small fw-normal">Authorized Medical Officer</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Disclaimer -->
        <div class="mt-4 pt-3 border-top text-center text-muted" style="font-size: 0.72rem;">
            This electronic medical record is valid for dispensing at registered pharmacies. Fictional sample demonstration record for college academic project purposes.
        </div>
    </div>
</body>
</html>
