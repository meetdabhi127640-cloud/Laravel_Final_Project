<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedPrescribe - Medical Prescription Record Management System</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        .hero-section {
            background: linear-gradient(135deg, #101D35 0%, #1A2E56 60%, #0EA5A4 120%);
            color: #FFFFFF;
            padding: 5rem 0 6rem;
            position: relative;
            overflow: hidden;
        }

        .portal-card {
            background: #FFFFFF;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            padding: 2.25rem 1.75rem;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            height: 100%;
            text-align: center;
        }

        .portal-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary);
        }

        .portal-icon {
            width: 72px;
            height: 72px;
            border-radius: var(--radius-lg);
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
        }

        .workflow-step {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 1.25rem 1rem;
            text-align: center;
            position: relative;
            height: 100%;
        }

        .step-number {
            width: 32px;
            height: 32px;
            border-radius: var(--radius-full);
            background: var(--primary);
            color: #FFFFFF;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.75rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3" style="background-color: var(--bg-sidebar) !important;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold fs-4" href="{{ route('home') }}">
                <div class="sidebar-brand-icon" style="width:36px; height:36px; font-size:1.1rem;">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>
                <span>MedPrescribe</span>
            </a>
            <div class="ms-auto d-flex gap-2">
                <a href="{{ route('patient.login') }}" class="btn btn-outline-light btn-sm px-3">Patient Portal</a>
                <a href="{{ route('doctor.login') }}" class="btn btn-outline-info btn-sm px-3">Doctor Portal</a>
                <a href="{{ route('admin.login') }}" class="btn btn-primary-custom btn-sm px-3">Admin Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-extrabold mb-3">Medical Prescription Record Management System</h1>
            <p class="lead text-white-50 mx-auto mb-5" style="max-width: 780px;">
                An advanced full-stack healthcare platform connecting Patients, Doctors, and Administrators with digital prescription issuance, dynamic appointment scheduling, and automated follow-up tracking.
            </p>

            <!-- Portals Grid -->
            <div class="row g-4 text-start justify-content-center">
                <!-- Patient Portal -->
                <div class="col-md-4">
                    <div class="portal-card">
                        <div class="portal-icon" style="background: var(--primary-light); color: var(--primary);">
                            <i class="bi bi-person-heart"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Patient Portal</h3>
                        <p class="text-muted small mb-4">
                            Register, browse doctors, book appointments, view digital prescriptions, and check follow-up dates.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('patient.login') }}" class="btn btn-primary-custom justify-content-center">Patient Login</a>
                            <a href="{{ route('patient.register') }}" class="btn btn-outline-custom justify-content-center">Create Patient Account</a>
                        </div>
                    </div>
                </div>

                <!-- Doctor Portal -->
                <div class="col-md-4">
                    <div class="portal-card">
                        <div class="portal-icon" style="background: var(--teal-light); color: var(--teal);">
                            <i class="bi bi-hospital"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Doctor Portal</h3>
                        <p class="text-muted small mb-4">
                            Accept/reject appointment requests, consult patients, issue multi-medicine prescriptions, and track follow-ups.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('doctor.login') }}" class="btn btn-teal-custom justify-content-center">Doctor Login</a>
                            <a href="{{ route('doctor.register') }}" class="btn btn-outline-custom justify-content-center">Doctor Registration</a>
                        </div>
                    </div>
                </div>

                <!-- Admin Portal -->
                <div class="col-md-4">
                    <div class="portal-card">
                        <div class="portal-icon" style="background: var(--danger-light); color: var(--danger);">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Administrator Portal</h3>
                        <p class="text-muted small mb-4">
                            Full system control: approve doctor licenses, manage patients, oversee appointments, view analytics, and audit logs.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.login') }}" class="btn btn-danger justify-content-center fw-semibold py-2">
                                <i class="bi bi-lock me-1"></i> Admin Secure Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Workflow Section -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="text-primary fw-bold text-uppercase small letter-spacing-1">System Architecture</span>
                <h2 class="h3 fw-bold mt-1">End-to-End Clinical Workflow</h2>
                <p class="text-muted small">Seamless flow from patient appointment to prescription generation and administration</p>
            </div>

            <div class="row g-3">
                <div class="col-md">
                    <div class="workflow-step">
                        <div class="step-number">1</div>
                        <h4 class="h6 fw-bold">Patient Registration</h4>
                        <p class="text-muted small mb-0">Patient signs up with personal details and auto-receives a unique Patient Reference ID.</p>
                    </div>
                </div>
                <div class="col-md">
                    <div class="workflow-step">
                        <div class="step-number">2</div>
                        <h4 class="h6 fw-bold">Doctor Booking</h4>
                        <p class="text-muted small mb-0">Patient filters doctors by specialization, picks date & slot, and sends request.</p>
                    </div>
                </div>
                <div class="col-md">
                    <div class="workflow-step">
                        <div class="step-number">3</div>
                        <h4 class="h6 fw-bold">Doctor Review</h4>
                        <p class="text-muted small mb-0">Doctor reviews request and accepts or declines with a designated clinical reason.</p>
                    </div>
                </div>
                <div class="col-md">
                    <div class="workflow-step">
                        <div class="step-number">4</div>
                        <h4 class="h6 fw-bold">Issue Prescription</h4>
                        <p class="text-muted small mb-0">Doctor consults patient and creates dynamic multi-medicine Rx with follow-up date.</p>
                    </div>
                </div>
                <div class="col-md">
                    <div class="workflow-step">
                        <div class="step-number">5</div>
                        <h4 class="h6 fw-bold">Care & Audit</h4>
                        <p class="text-muted small mb-0">Patient views & prints prescription; Admin monitors analytics and security logs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 bg-dark text-white text-center">
        <div class="container">
            <p class="mb-1">&copy; {{ date('Y') }} MedPrescribe &mdash; Medical Prescription Record Management System</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>