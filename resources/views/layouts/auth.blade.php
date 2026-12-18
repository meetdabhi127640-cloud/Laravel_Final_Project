<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Authentication') - MedPrescribe Medical System</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom Modern Healthcare Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        body.auth-body {
            background: linear-gradient(135deg, #F0F4F8 0%, #E2E8F0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-card {
            background: #FFFFFF;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            box-shadow: 0 20px 40px rgba(16, 29, 53, 0.08);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
        }

        .auth-card.wide {
            max-width: 720px;
        }

        .auth-header {
            background: linear-gradient(135deg, #101D35 0%, #1E2D4A 100%);
            padding: 2.25rem 2rem 1.75rem;
            color: #FFFFFF;
            text-align: center;
            position: relative;
        }

        .auth-brand-logo {
            width: 56px;
            height: 56px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, var(--primary), var(--teal));
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 0.85rem;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }

        .auth-nav-pills {
            display: flex;
            background: #F1F5F9;
            padding: 0.35rem;
            border-radius: var(--radius-sm);
            margin-bottom: 1.5rem;
        }

        .auth-nav-pill {
            flex: 1;
            text-align: center;
            padding: 0.5rem 0.75rem;
            border-radius: calc(var(--radius-sm) - 2px);
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            transition: var(--transition);
        }

        .auth-nav-pill.active {
            background: #FFFFFF;
            color: var(--primary);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .demo-credentials-box {
            background: #F8FAFC;
            border: 1px dashed #CBD5E1;
            border-radius: var(--radius-sm);
            padding: 0.75rem 1rem;
            margin-bottom: 1.25rem;
            font-size: 0.8rem;
        }
    </style>
</head>
<body class="auth-body">
    <div class="auth-card @yield('card_class')">
        <!-- Auth Header -->
        <div class="auth-header">
            <div class="auth-brand-logo">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>
            <h2 class="h4 fw-bold mb-1">MedPrescribe</h2>
            <p class="text-white small mb-0" style="opacity: 0.85;">Medical Prescription Record Management System</p>
        </div>

        <!-- Auth Body Content -->
        <div class="p-4 p-md-4">
            @include('layouts.partials.alerts')
            @yield('content')
        </div>

        <!-- Auth Footer -->
        <div class="bg-light px-4 py-3 border-top text-center text-muted small">
            <a href="{{ route('home') }}" class="text-decoration-none text-muted me-3"><i class="bi bi-arrow-left me-1"></i>Back to Home</a>
            <span>&bull;</span>
            <span class="ms-3">Medical Prescription Record Management System</span>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
