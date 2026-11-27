<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - MK Tunnel VPN</title>
    <link rel="icon" type="image/png" href="/images/app_logo.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        :root {
            --app-primary: #10b981;
            --app-primary-hover: #059669;
            --app-bg-dark: #0f172a;
            --app-card-dark: #1e293b;
            --app-border-dark: #334155;
            --app-sidebar-w: 260px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bs-body-bg);
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--app-sidebar-w);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1030;
            background: #090e17;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #10b981, #047857);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.2rem;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .sidebar-brand-text {
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: -0.3px;
        }

        .sidebar-brand-badge {
            font-size: 0.65rem;
            padding: 2px 6px;
            border-radius: 6px;
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            font-weight: 700;
            text-transform: uppercase;
        }

        .sidebar-menu {
            padding: 1rem 0.75rem;
            flex-grow: 1;
            overflow-y: auto;
        }

        .nav-section-title {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 0.75rem 0.75rem 0.35rem 0.75rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.65rem 0.9rem;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 3px;
        }

        .sidebar-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar-link.active {
            color: #fff;
            background: #10b981;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
        }

        .sidebar-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        /* Topbar & Content Area */
        .main-wrapper {
            margin-left: var(--app-sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        .topbar {
            height: 65px;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: sticky;
            top: 0;
            z-index: 1020;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
        }

        .content-body {
            padding: 1.5rem;
            flex-grow: 1;
        }

        .stat-card {
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            padding: 1.25rem;
            background: #131d2e;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .badge-status {
            padding: 0.35em 0.65em;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-status.online { background: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.3); }
        .badge-status.offline { background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); }
        .badge-status.installing { background: rgba(59, 130, 246, 0.15); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.3); }
        .badge-status.error { background: rgba(245, 158, 11, 0.15); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.3); }

        .terminal-box {
            background: #020617;
            border-radius: 10px;
            padding: 1rem;
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 0.82rem;
            color: #10b981;
            max-height: 280px;
            overflow-y: auto;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar (Section 21 Navigation) -->
    <aside class="sidebar" id="appSidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <img src="/images/app_logo.png" alt="Logo" style="width: 36px; height: 36px; border-radius: 8px; object-fit: cover;">
            </div>
            <div>
                <div class="sidebar-brand-text">MK Tunnel VPN</div>
                <div class="d-flex align-items-center gap-2 mt-1">
                    <span class="sidebar-brand-badge">Enterprise</span>
                    <span class="text-secondary" style="font-size: 0.7rem;">v2.0.4</span>
                </div>
            </div>
        </a>

        <div class="sidebar-menu">
            <div class="nav-section-title">Core Management</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.servers.index') }}" class="sidebar-link {{ request()->routeIs('admin.servers*') ? 'active' : '' }}">
                <i class="fa-solid fa-server"></i>
                <span>Servers</span>
            </a>
            <a href="{{ route('admin.dns.index') }}" class="sidebar-link {{ request()->routeIs('admin.dns*') ? 'active' : '' }}">
                <i class="fa-solid fa-cloud"></i>
                <span>DNS Management</span>
            </a>
            <a href="{{ route('admin.credentials.index') }}" class="sidebar-link {{ request()->routeIs('admin.credentials*') ? 'active' : '' }}">
                <i class="fa-solid fa-key"></i>
                <span>Free Access Accounts</span>
            </a>

            <div class="nav-section-title mt-2">Mobile Client</div>
            <a href="{{ route('admin.ads.index') }}" class="sidebar-link {{ request()->routeIs('admin.ads*') ? 'active' : '' }}">
                <i class="fa-solid fa-rectangle-ad text-warning"></i>
                <span>Ads & Monetization</span>
            </a>
            <a href="{{ route('admin.support.index') }}" class="sidebar-link {{ request()->routeIs('admin.support*') ? 'active' : '' }}">
                <i class="fa-solid fa-address-card text-info"></i>
                <span>Developer & Support</span>
            </a>
            <a href="{{ route('admin.vouchers.index') }}" class="sidebar-link {{ request()->routeIs('admin.vouchers*') ? 'active' : '' }}">
                <i class="fa-solid fa-ticket text-info"></i>
                <span>Redeem Vouchers</span>
            </a>
            <a href="{{ route('admin.devices.index') }}" class="sidebar-link {{ request()->routeIs('admin.devices*') ? 'active' : '' }}">
                <i class="fa-solid fa-fingerprint text-success"></i>
                <span>Devices & HWID</span>
            </a>
            <a href="{{ route('admin.tutorials.index') }}" class="sidebar-link {{ request()->routeIs('admin.tutorials*') ? 'active' : '' }}">
                <i class="fa-solid fa-graduation-cap text-primary"></i>
                <span>Tutorials</span>
            </a>
            <a href="{{ route('admin.dns-resolvers.index') }}" class="sidebar-link {{ request()->routeIs('admin.dns-resolvers*') ? 'active' : '' }}">
                <i class="fa-solid fa-satellite-dish text-info"></i>
                <span>SlowDNS Resolvers</span>
            </a>
            <a href="{{ route('admin.legal.index') }}" class="sidebar-link {{ request()->routeIs('admin.legal*') ? 'active' : '' }}">
                <i class="fa-solid fa-shield-halved text-success"></i>
                <span>Privacy & App Theme</span>
            </a>
            <a href="{{ route('admin.config.index') }}" class="sidebar-link {{ request()->routeIs('admin.config*') ? 'active' : '' }}">
                <i class="fa-solid fa-code"></i>
                <span>JSON Configuration</span>
            </a>

            <div class="nav-section-title mt-2">Intelligence & System</div>
            <a href="{{ route('admin.analytics.index') }}" class="sidebar-link {{ request()->routeIs('admin.analytics*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i>
                <span>Analytics</span>
            </a>
            <a href="{{ route('admin.logs.index') }}" class="sidebar-link {{ request()->routeIs('admin.logs*') ? 'active' : '' }}">
                <i class="fa-solid fa-list-check"></i>
                <span>Logs & Monitoring</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                <i class="fa-solid fa-gear"></i>
                <span>Settings</span>
            </a>
        </div>

        <div class="p-3 border-top border-secondary-subtle">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="stat-icon bg-success-subtle text-success" style="width:34px; height:34px; font-size:0.9rem;">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div>
                        <div class="fw-semibold text-white text-truncate" style="font-size: 0.8rem; max-width: 120px;">
                            {{ Auth::guard('admin')->user()->name ?? 'Administrator' }}
                        </div>
                        <div class="text-secondary" style="font-size: 0.7rem;">Superadmin</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Topbar -->
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggleBtn">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="d-none d-md-flex align-items-center gap-2 text-secondary" style="font-size: 0.85rem;">
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                        <i class="fa-solid fa-circle me-1" style="font-size: 0.5rem;"></i> System Live
                    </span>
                    <span class="text-white-50">API v1.0.0</span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <!-- Theme Toggle -->
                <button class="btn btn-sm btn-outline-secondary" id="themeToggleBtn" title="Toggle Theme">
                    <i class="fa-solid fa-sun" id="themeIcon"></i>
                </button>

                <!-- Quick Server Add -->
                <a href="{{ route('admin.servers.create') }}" class="btn btn-sm btn-success">
                    <i class="fa-solid fa-plus me-1"></i> Add VPS
                </a>

                <!-- User Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-user me-1"></i> {{ Auth::guard('admin')->user()->username ?? 'admin' }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><a class="dropdown-item" href="{{ route('admin.settings.index') }}"><i class="fa-solid fa-gear me-2"></i> Settings</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.logs.index') }}"><i class="fa-solid fa-clock-rotate-left me-2"></i> Activity Logs</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Content Body -->
        <main class="content-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-circle-info me-2"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Sidebar Toggle for Mobile
        document.getElementById('sidebarToggleBtn')?.addEventListener('click', function() {
            document.getElementById('appSidebar').classList.toggle('show');
        });

        // Theme Toggle (Dark / Light mode)
        const themeBtn = document.getElementById('themeToggleBtn');
        const themeIcon = document.getElementById('themeIcon');
        const htmlTag = document.documentElement;

        const savedTheme = localStorage.getItem('vpn_theme') || 'dark';
        htmlTag.setAttribute('data-bs-theme', savedTheme);
        updateThemeIcon(savedTheme);

        themeBtn?.addEventListener('click', () => {
            const currentTheme = htmlTag.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            htmlTag.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('vpn_theme', newTheme);
            updateThemeIcon(newTheme);
        });

        function updateThemeIcon(theme) {
            if (theme === 'light') {
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
            } else {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            }
        }
    </script>
    @yield('scripts')
</body>
</html>
