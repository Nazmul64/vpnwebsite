<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - {{ $appName }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0f172a;
            color: #e2e8f0;
            min-height: 100vh;
        }
        .policy-card {
            background-color: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .policy-content {
            white-space: pre-line;
            line-height: 1.8;
            font-size: 1.05rem;
            color: #cbd5e1;
        }
    </style>
</head>
<body>
    <div class="container py-5" style="max-width: 820px;">
        <div class="text-center mb-5">
            <div class="d-inline-flex p-3 rounded-circle mb-3" style="background: rgba(59, 130, 246, 0.15); color: #3b82f6;">
                <i class="fa-solid fa-file-contract fa-3x"></i>
            </div>
            <h2 class="fw-bold text-white">{{ $appName }}</h2>
            <p class="text-secondary mb-0">Terms and Conditions of Service</p>
        </div>

        <div class="policy-card">
            <div class="policy-content">{!! nl2br(e($termsText)) !!}</div>

            <hr class="my-4 border-secondary">

            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ url('/privacy-policy') }}" class="text-decoration-none text-success small">
                    <i class="fa-solid fa-shield-halved me-1"></i> Privacy Policy
                </a>
                <span class="text-secondary small">© {{ date('Y') }} {{ $appName }}. All rights reserved.</span>
            </div>
        </div>
    </div>
</body>
</html>
