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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom Modern Healthcare Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        body.auth-body {
            background:
                radial-gradient(circle at 12% 18%, rgba(20, 184, 166, 0.14) 0%, transparent 40%),
                radial-gradient(circle at 88% 82%, rgba(2, 132, 199, 0.12) 0%, transparent 42%),
                #F8FAFC;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-card {
            background: #FFFFFF;
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 20px 44px rgba(15, 23, 42, 0.08);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
        }

        .auth-card.wide {
            max-width: 720px;
        }

        .auth-header {
            background: linear-gradient(145deg, #071E26 0%, #0C3640 58%, #0F766E 100%);
            padding: 2rem 2rem 1.75rem;
            color: #FFFFFF;
            text-align: center;
            position: relative;
        }

        .auth-brand-logo {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, #14B8A6, #0284C7);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 0.75rem;
            box-shadow: 0 8px 20px rgba(20, 184, 166, 0.35);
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
            <a href="{{ route('login') }}" class="text-decoration-none text-muted me-3"><i class="bi bi-arrow-left me-1"></i>Back to Sign In</a>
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
