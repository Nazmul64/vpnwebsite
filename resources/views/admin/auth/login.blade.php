<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - XJ Multi-Protocol VPN Management</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at 50% 20%, #1e293b 0%, #090e17 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: rgba(19, 29, 46, 0.85);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2.25rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .brand-logo {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: linear-gradient(135deg, #10b981, #047857);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.6rem;
            margin: 0 auto 1.25rem;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35);
        }

        .form-control {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #fff;
        }

        .form-control:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
            color: #fff;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            padding: 0.8rem;
            border-radius: 10px;
            font-weight: 600;
            color: #fff;
            transition: all 0.2s;
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.4);
        }

        .theme-switcher {
            position: absolute;
            top: 20px;
            right: 20px;
        }
    </style>
</head>
<body>

    <!-- Theme Switcher -->
    <button class="btn btn-sm btn-outline-secondary theme-switcher" id="loginThemeBtn" title="Toggle Theme">
        <i class="fa-solid fa-sun" id="loginThemeIcon"></i>
    </button>

    <div class="login-card">
        <div class="text-center mb-4">
            <div class="brand-logo">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <h4 class="fw-bold mb-1 text-white">MR Tunnel VPN</h4>
            <p class="text-secondary small mb-0">Central Admin Panel & VPS Automation</p>
        </div>

        @if(session('info'))
            <div class="alert alert-info py-2 small mb-3">
                <i class="fa-solid fa-circle-info me-1"></i> {{ session('info') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger py-2 small mb-3">
                <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <!-- Username or Email -->
            <div class="mb-3">
                <label for="login" class="form-label small text-secondary fw-semibold">Username or Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-secondary-subtle text-secondary">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" class="form-control @error('login') is-invalid @enderror" id="login" name="login" value="{{ old('login', 'admin') }}" required autofocus placeholder="admin or email">
                </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label small text-secondary fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-secondary-subtle text-secondary">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" value="password" required placeholder="Enter password">
                    <button class="btn btn-outline-secondary border-secondary-subtle" type="button" id="togglePassword">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Remember me -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                    <label class="form-check-label small text-secondary" for="remember">
                        Remember me
                    </label>
                </div>
                <span class="badge bg-secondary-subtle text-secondary small">Session 120m</span>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary-custom w-100">
                <i class="fa-solid fa-arrow-right-to-bracket me-2"></i> Access Administration Panel
            </button>
        </form>

        <div class="mt-4 pt-3 border-top border-secondary-subtle text-center">
            <span class="text-secondary small">Demo Access: <code>admin</code> / <code>password</code></span>
        </div>
    </div>

    <script>
        // Toggle password visibility
        const toggleBtn = document.getElementById('togglePassword');
        const passInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        toggleBtn.addEventListener('click', () => {
            const isPassword = passInput.getAttribute('type') === 'password';
            passInput.setAttribute('type', isPassword ? 'text' : 'password');
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });

        // Theme toggle
        const themeBtn = document.getElementById('loginThemeBtn');
        const themeIcon = document.getElementById('loginThemeIcon');
        const htmlTag = document.documentElement;

        const savedTheme = localStorage.getItem('vpn_theme') || 'dark';
        htmlTag.setAttribute('data-bs-theme', savedTheme);
        if (savedTheme === 'light') {
            themeIcon.classList.replace('fa-sun', 'fa-moon');
        }

        themeBtn?.addEventListener('click', () => {
            const curr = htmlTag.getAttribute('data-bs-theme');
            const next = curr === 'dark' ? 'light' : 'dark';
            htmlTag.setAttribute('data-bs-theme', next);
            localStorage.setItem('vpn_theme', next);
            themeIcon.classList.toggle('fa-sun');
            themeIcon.classList.toggle('fa-moon');
        });
    </script>
</body>
</html>
