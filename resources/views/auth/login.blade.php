<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sign In - MedPrescribe</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --mp-ink: #0F172A;
            --mp-muted: #64748B;
            --mp-border: #E2E8F0;
            --mp-surface: #F8FAFC;
            --mp-teal: #0F766E;
            --mp-teal-hover: #0D5E58;
            --mp-teal-soft: #ECFDF5;
            --mp-teal-border: #A7F3D0;
            --mp-deep: #071E26;
            --mp-deep-mid: #0C3640;
        }

        * {
            box-sizing: border-box;
        }

        body.unified-login-body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--mp-surface);
            color: var(--mp-ink);
        }

        .login-split-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
        }

        /* Left Brand & Clinical Showcase Panel */
        .login-brand-panel {
            position: relative;
            background:
                radial-gradient(circle at 18% 20%, rgba(20, 184, 166, 0.24) 0%, transparent 45%),
                radial-gradient(circle at 85% 82%, rgba(56, 189, 248, 0.16) 0%, transparent 48%),
                linear-gradient(155deg, var(--mp-deep) 0%, var(--mp-deep-mid) 56%, #0E4D4B 100%);
            color: #F8FAFC;
            padding: 3rem 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .login-brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 26px 26px;
            opacity: 0.45;
            pointer-events: none;
        }

        .brand-panel-inner {
            position: relative;
            z-index: 1;
        }

        .brand-logo-row {
            display: inline-flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
            color: #FFFFFF;
        }

        .brand-emblem {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, #14B8A6, #0284C7);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #FFFFFF;
            box-shadow: 0 10px 24px rgba(20, 184, 166, 0.35);
        }

        .brand-title {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }

        .brand-sub {
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #99F6E4;
            font-weight: 600;
        }

        .hero-copy-block {
            max-width: 500px;
            margin: 3.5rem 0 2.5rem;
        }

        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.76rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #5EEAD4;
            background: rgba(20, 184, 166, 0.14);
            border: 1px solid rgba(94, 234, 212, 0.25);
            border-radius: 999px;
            padding: 0.38rem 0.85rem;
            margin-bottom: 1.35rem;
        }

        .hero-headline {
            font-size: clamp(1.9rem, 2.8vw, 2.65rem);
            font-weight: 800;
            line-height: 1.18;
            letter-spacing: -0.03em;
            margin-bottom: 1rem;
            color: #FFFFFF;
        }

        .hero-lead {
            font-size: 0.98rem;
            line-height: 1.65;
            color: rgba(241, 245, 249, 0.78);
            margin-bottom: 0;
        }

        .clinical-highlights {
            display: grid;
            gap: 0.9rem;
            max-width: 480px;
        }

        .highlight-item {
            display: flex;
            align-items: flex-start;
            gap: 0.95rem;
            padding: 0.95rem 1.1rem;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
        }

        .highlight-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(20, 184, 166, 0.2);
            color: #5EEAD4;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .highlight-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: #FFFFFF;
            margin-bottom: 0.15rem;
        }

        .highlight-desc {
            font-size: 0.8rem;
            color: rgba(226, 232, 240, 0.76);
            margin: 0;
        }

        .brand-panel-footer {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            font-size: 0.78rem;
            color: rgba(226, 232, 240, 0.65);
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Right Form Panel */
        .login-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 2rem;
            background: #FFFFFF;
        }

        .login-form-box {
            width: 100%;
            max-width: 420px;
        }

        .mobile-brand-bar {
            display: none;
        }

        .portal-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--mp-teal);
            background: var(--mp-teal-soft);
            border: 1px solid var(--mp-teal-border);
            border-radius: 999px;
            padding: 0.32rem 0.78rem;
            margin-bottom: 1rem;
        }

        .form-heading {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--mp-ink);
            margin-bottom: 0.4rem;
        }

        .form-subheading {
            font-size: 0.9rem;
            color: var(--mp-muted);
            margin-bottom: 1.5rem;
        }

        .default-accounts-stack {
            display: grid;
            gap: 0.55rem;
            margin-bottom: 1.35rem;
        }

        .default-account-strip {
            background: var(--mp-teal-soft);
            border: 1px solid var(--mp-teal-border);
            border-radius: 11px;
            padding: 0.68rem 0.9rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .default-account-strip.role-doctor {
            background: #F0FDFA;
            border-color: #99F6E4;
        }

        .default-account-strip.role-patient {
            background: #EFF6FF;
            border-color: #BFDBFE;
        }

        .default-account-title {
            font-size: 0.77rem;
            font-weight: 700;
            color: #065F46;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .default-account-strip.role-doctor .default-account-title {
            color: #0F766E;
        }

        .default-account-strip.role-patient .default-account-title {
            color: #1D4ED8;
        }

        .default-account-creds {
            font-size: 0.76rem;
            color: #047857;
            margin-top: 0.1rem;
            word-break: break-word;
        }

        .default-account-strip.role-doctor .default-account-creds {
            color: #115E59;
        }

        .default-account-strip.role-patient .default-account-creds {
            color: #1E40AF;
        }

        .btn-fill-default {
            background: #FFFFFF;
            color: var(--mp-teal);
            border: 1px solid var(--mp-teal-border);
            font-size: 0.76rem;
            font-weight: 700;
            padding: 0.36rem 0.8rem;
            border-radius: 8px;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .btn-fill-default:hover {
            background: var(--mp-teal);
            color: #FFFFFF;
            border-color: var(--mp-teal);
        }

        .default-account-strip.role-patient .btn-fill-default {
            color: #1D4ED8;
            border-color: #BFDBFE;
        }

        .default-account-strip.role-patient .btn-fill-default:hover {
            background: #2563EB;
            color: #FFFFFF;
            border-color: #2563EB;
        }

        .field-label {
            font-size: 0.83rem;
            font-weight: 600;
            color: var(--mp-ink);
            margin-bottom: 0.45rem;
        }

        .input-group-modern {
            display: flex;
            align-items: center;
            border: 1.5px solid var(--mp-border);
            border-radius: 10px;
            background: #FFFFFF;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }

        .input-group-modern:focus-within {
            border-color: var(--mp-teal);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
        }

        .input-group-modern .input-icon {
            padding: 0 0.85rem;
            color: #94A3B8;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
        }

        .input-group-modern .form-control {
            border: none;
            box-shadow: none;
            padding: 0.72rem 0.75rem 0.72rem 0;
            font-size: 0.92rem;
            color: var(--mp-ink);
            background: transparent;
        }

        .input-group-modern .form-control:focus {
            box-shadow: none;
            outline: none;
        }

        .input-group-modern .form-control::placeholder {
            color: #94A3B8;
        }

        .btn-eye-toggle {
            border: none;
            background: transparent;
            color: #64748B;
            padding: 0 0.9rem;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
        }

        .btn-eye-toggle:hover {
            color: var(--mp-ink);
        }

        .forgot-link {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--mp-teal);
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-login-submit {
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 0.8rem 1.25rem;
            font-size: 0.95rem;
            font-weight: 700;
            color: #FFFFFF;
            background: linear-gradient(135deg, #0F766E 0%, #0284C7 100%);
            box-shadow: 0 8px 20px rgba(15, 118, 110, 0.24);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }

        .btn-login-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(15, 118, 110, 0.32);
            color: #FFFFFF;
        }

        .register-divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.65rem 0 1.1rem;
            color: #94A3B8;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .register-divider::before,
        .register-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--mp-border);
        }

        .register-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .btn-register-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.62rem 0.75rem;
            border-radius: 10px;
            border: 1.5px solid var(--mp-border);
            background: #FFFFFF;
            color: var(--mp-ink);
            font-size: 0.83rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-register-link:hover {
            border-color: var(--mp-teal);
            color: var(--mp-teal);
            background: var(--mp-teal-soft);
        }

        @media (max-width: 991.98px) {
            .login-split-shell {
                grid-template-columns: 1fr;
                background:
                    radial-gradient(circle at top right, rgba(20, 184, 166, 0.12), transparent 45%),
                    var(--mp-surface);
            }

            .login-brand-panel {
                display: none;
            }

            .login-form-panel {
                background: transparent;
                padding: 2rem 1.25rem;
            }

            .login-form-box {
                background: #FFFFFF;
                border: 1px solid var(--mp-border);
                border-radius: 18px;
                padding: 2rem 1.5rem;
                box-shadow: 0 18px 36px rgba(15, 23, 42, 0.08);
            }

            .mobile-brand-bar {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                margin-bottom: 1.35rem;
                padding-bottom: 1.15rem;
                border-bottom: 1px solid var(--mp-border);
            }
        }

        @media (max-width: 480px) {
            .register-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="unified-login-body">
    <div class="login-split-shell">
        <!-- Left Clinical Showcase -->
        <aside class="login-brand-panel">
            <div class="brand-panel-inner">
                <a href="{{ route('home') }}" class="brand-logo-row">
                    <div class="brand-emblem">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                    <div>
                        <div class="brand-title">MedPrescribe</div>
                        <div class="brand-sub">Clinical Record Suite</div>
                    </div>
                </a>

                <div class="hero-copy-block">
                    <div class="hero-kicker">
                        <i class="bi bi-activity"></i> Digital Healthcare Platform
                    </div>
                    <h1 class="hero-headline">Medical Prescription Record Management</h1>
                    <p class="hero-lead">
                        Sign in through one unified clinical gateway. Access is automatically tailored to your Administrator, Doctor, or Patient workspace.
                    </p>
                </div>

                <div class="clinical-highlights">
                    <div class="highlight-item">
                        <div class="highlight-icon"><i class="bi bi-file-earmark-medical"></i></div>
                        <div>
                            <div class="highlight-title">Digital Prescriptions &amp; Printing</div>
                            <p class="highlight-desc">Structured multi-medicine prescriptions with dosage instructions and print-ready records.</p>
                        </div>
                    </div>
                    <div class="highlight-item">
                        <div class="highlight-icon"><i class="bi bi-calendar2-check"></i></div>
                        <div>
                            <div class="highlight-title">Appointments &amp; Follow-up Tracking</div>
                            <p class="highlight-desc">Seamless scheduling, doctor consultation reviews, and automated follow-up reminders.</p>
                        </div>
                    </div>
                    <div class="highlight-item">
                        <div class="highlight-icon"><i class="bi bi-shield-lock"></i></div>
                        <div>
                            <div class="highlight-title">Role-Protected Security</div>
                            <p class="highlight-desc">Admin license verification, clinical audit logs, and role-based session protection.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="brand-panel-footer">
                <span>&copy; {{ date('Y') }} MedPrescribe</span>
                <span>Unified Access &bull; Admin &bull; Doctor &bull; Patient</span>
            </div>
        </aside>

        <!-- Right Unified Login Panel -->
        <main class="login-form-panel">
            <div class="login-form-box">
                <div class="mobile-brand-bar">
                    <div class="brand-emblem" style="width: 40px; height: 40px; font-size: 1.15rem; border-radius: 11px;">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-6 lh-sm">MedPrescribe</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Medical Prescription System</div>
                    </div>
                </div>

                <div class="portal-chip">
                    <i class="bi bi-shield-check"></i> Unified Portal Login
                </div>

                <h2 class="form-heading">Sign in to your account</h2>
                <p class="form-subheading">
                    Enter your email and password to open your dashboard.
                </p>

                @include('layouts.partials.alerts')

                <!-- Default Demo Accounts (Admin, Doctor & Patient) -->
                <div class="default-accounts-stack">
                    <div class="default-account-strip">
                        <div>
                            <div class="default-account-title">
                                <i class="bi bi-shield-lock-fill"></i> Default Admin Account
                            </div>
                            <div class="default-account-creds">
                                admin@medprescribe.com &bull; password123
                            </div>
                        </div>
                        <button type="button" class="btn-fill-default" id="fillDefaultAdmin" data-demo-email="admin@medprescribe.com" data-demo-password="password123">
                            Use Default
                        </button>
                    </div>

                    <div class="default-account-strip role-doctor">
                        <div>
                            <div class="default-account-title">
                                <i class="bi bi-hospital-fill"></i> Default Doctor Account
                            </div>
                            <div class="default-account-creds">
                                doctor@medprescribe.com &bull; password123
                            </div>
                        </div>
                        <button type="button" class="btn-fill-default" id="fillDefaultDoctor" data-demo-email="doctor@medprescribe.com" data-demo-password="password123">
                            Use Default
                        </button>
                    </div>

                    <div class="default-account-strip role-patient">
                        <div>
                            <div class="default-account-title">
                                <i class="bi bi-person-fill"></i> Default Patient Account
                            </div>
                            <div class="default-account-creds">
                                patient@medprescribe.com &bull; password123
                            </div>
                        </div>
                        <button type="button" class="btn-fill-default" id="fillDefaultPatient" data-demo-email="patient@medprescribe.com" data-demo-password="password123">
                            Use Default
                        </button>
                    </div>
                </div>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="field-label">Email Address</label>
                        <div class="input-group-modern">
                            <span class="input-icon"><i class="bi bi-envelope"></i></span>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                                placeholder="Enter your email address"
                                value="{{ old('email') }}"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="field-label mb-0">Password</label>
                            <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                        </div>
                        <div class="input-group-modern">
                            <span class="input-icon"><i class="bi bi-lock"></i></span>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Enter your password"
                                required
                            >
                            <button type="button" class="btn-eye-toggle btn-toggle-password" data-target="password" aria-label="Toggle password visibility">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember" class="form-check-label text-muted small">Keep me signed in</label>
                    </div>

                    <button type="submit" class="btn-login-submit">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>Sign In</span>
                    </button>
                </form>

                <div class="register-divider">New to MedPrescribe?</div>

                <div class="register-actions">
                    <a href="{{ route('patient.register') }}" class="btn-register-link">
                        <i class="bi bi-person-plus text-primary"></i>
                        <span>Patient Register</span>
                    </a>
                    <a href="{{ route('doctor.register') }}" class="btn-register-link">
                        <i class="bi bi-hospital text-success"></i>
                        <span>Doctor Register</span>
                    </a>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        document.querySelectorAll('.btn-fill-default[data-demo-email]').forEach(function (button) {
            button.addEventListener('click', function () {
                const emailInput = document.getElementById('email');
                const passwordInput = document.getElementById('password');
                if (emailInput) {
                    emailInput.value = this.getAttribute('data-demo-email') || '';
                }
                if (passwordInput) {
                    passwordInput.value = this.getAttribute('data-demo-password') || '';
                }
            });
        });
    </script>
</body>
</html>
