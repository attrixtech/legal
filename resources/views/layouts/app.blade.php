<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ \App\Models\Setting::get('firm_name', config('branding.name')) }}</title>

    <!-- Bootstrap 5 & Icons -->
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">

    <style>
        :root {
            --sidebar-width: 240px;
            --topbar-height: 54px;
            --primary-navy: #0f172a;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --sidebar-active: #3b82f6;
            --body-bg: #f8fafc;
            --card-border: #e2e8f0;
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 13px;
            color: var(--text-dark);
            background-color: var(--body-bg);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Typography & elements */
        h1, h2, h3, h4, h5, h6 {
            color: #0f172a;
            font-weight: 600;
        }
        .page-title {
            font-size: 1.15rem;
            font-weight: 600;
            margin-bottom: 0;
        }

        /* Sidebar */
        #sidebar-wrapper {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            z-index: 1040;
            overflow-y: auto;
            transition: all 0.2s ease-in-out;
            border-right: 1px solid #1e293b;
        }
        .sidebar-brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            padding: 0 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.5px;
        }
        .sidebar-brand i {
            font-size: 18px;
            color: #60a5fa;
            margin-right: 8px;
        }
        .nav-heading {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            padding: 12px 16px 4px;
            font-weight: 700;
        }
        .sidebar-nav {
            list-style: none;
            padding: 8px 0;
            margin: 0;
        }
        .sidebar-nav .nav-item {
            margin: 1px 8px;
        }
        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #94a3b8;
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }
        .sidebar-nav .nav-link:hover {
            color: #f8fafc;
            background: var(--sidebar-hover);
        }
        .sidebar-nav .nav-link.active {
            color: #ffffff;
            background: #2563eb;
            font-weight: 600;
        }
        .sidebar-nav .nav-link i.nav-icon {
            font-size: 15px;
            margin-right: 10px;
            width: 18px;
            text-align: center;
        }

        /* Main Layout */
        #content-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.2s ease-in-out;
        }

        /* Topbar */
        .topbar {
            height: var(--topbar-height);
            background: #ffffff;
            border-bottom: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        /* Main Container */
        .main-content {
            padding: 20px;
            flex: 1;
        }

        /* Cards */
        .card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 8px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid var(--card-border);
            padding: 12px 16px;
            font-weight: 600;
            font-size: 13px;
        }
        .card-body {
            padding: 16px;
        }

        /* Tables */
        .table {
            font-size: 12.5px;
            margin-bottom: 0;
            vertical-align: middle;
        }
        .table th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            font-weight: 600;
            background-color: #f8fafc;
            border-top: none;
            padding: 10px 14px;
        }
        .table td {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .table-hover tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Buttons & Badges */
        .btn-sm {
            padding: 4px 10px;
            font-size: 12px;
            border-radius: 5px;
        }
        .badge {
            font-weight: 500;
            font-size: 11px;
            padding: 4px 7px;
            border-radius: 4px;
        }

        /* Forms */
        .form-control, .form-select {
            font-size: 12.5px;
            padding: 6px 10px;
            border-color: #cbd5e1;
            border-radius: 6px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.15);
        }
        .form-label {
            font-size: 12px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 4px;
        }

        /* Metric Stats Card */
        .stat-card {
            display: flex;
            align-items: center;
            padding: 14px 16px;
        }
        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-right: 14px;
        }
        .stat-value {
            font-size: 1.35rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
        }
        .stat-label {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-bottom: 2px;
        }

        /* Responsive Mobile Behavior */
        @media (max-width: 991.98px) {
            #sidebar-wrapper {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            #sidebar-wrapper.show {
                margin-left: 0;
            }
            #content-wrapper {
                margin-left: 0;
            }
            .sidebar-backdrop {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(15, 23, 42, 0.5);
                z-index: 1030;
            }
            .sidebar-backdrop.show {
                display: block;
            }
        }

        .app-footer {
            background: #ffffff;
            border-top: 1px solid var(--card-border);
            padding: 12px 20px;
            font-size: 11.5px;
            color: var(--text-muted);
        }
        .app-footer a {
            color: var(--text-dark);
            font-weight: 500;
            text-decoration: none;
        }
        .app-footer a:hover {
            color: #2563eb;
            text-decoration: underline;
        }

        /* Print Style */
        @media print {
            #sidebar-wrapper, .topbar, .app-footer, .btn-print, .no-print, .alert {
                display: none !important;
            }
            #content-wrapper {
                margin-left: 0 !important;
            }
            .main-content {
                padding: 0 !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
            body {
                background: #fff !important;
                color: #000 !important;
                font-size: 12pt;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <nav id="sidebar-wrapper">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <i class="bi bi-briefcase-fill"></i>
            <span>{{ \App\Models\Setting::get('firm_name', config('branding.name')) }}</span>
        </a>

        <ul class="sidebar-nav">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span><i class="bi bi-grid-1x2 nav-icon"></i> Dashboard</span>
                </a>
            </li>

            <div class="nav-heading">PRACTICE</div>

            <li class="nav-item">
                <a href="{{ route('cases.index') }}" class="nav-link {{ request()->routeIs('cases.*') ? 'active' : '' }}">
                    <span><i class="bi bi-folder2-open nav-icon"></i> Case Management</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('hearings.index') }}" class="nav-link {{ request()->routeIs('hearings.*') ? 'active' : '' }}">
                    <span><i class="bi bi-bank nav-icon"></i> Court Hearings</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('clients.index') }}" class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                    <span><i class="bi bi-people nav-icon"></i> Clients</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                    <span><i class="bi bi-check2-square nav-icon"></i> Tasks & Reminders</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('documents.index') }}" class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                    <span><i class="bi bi-file-earmark-text nav-icon"></i> Documents</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('calendar.index') }}" class="nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
                    <span><i class="bi bi-calendar3 nav-icon"></i> Calendar</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('precedents.index') }}" class="nav-link {{ request()->routeIs('precedents.*') ? 'active' : '' }}">
                    <span><i class="bi bi-journal-bookmark nav-icon"></i> Case Precedents</span>
                </a>
            </li>

            <div class="nav-heading">FINANCE & BILLING</div>

            <li class="nav-item">
                <a href="{{ route('invoices.index') }}" class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                    <span><i class="bi bi-receipt nav-icon"></i> Invoices & Fees</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('payments.index') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                    <span><i class="bi bi-cash-stack nav-icon"></i> Payment Receipts</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('expenses.index') }}" class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                    <span><i class="bi bi-wallet2 nav-icon"></i> Expenses</span>
                </a>
            </li>

            <div class="nav-heading">SYSTEM</div>

            <li class="nav-item">
                <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <span><i class="bi bi-graph-up-arrow nav-icon"></i> Reports</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <span><i class="bi bi-gear nav-icon"></i> Settings</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Content Wrapper -->
    <div id="content-wrapper">
        <!-- Top Navbar -->
        <header class="topbar">
            <div class="d-flex align-items-center">
                <button class="btn btn-sm btn-light border me-2 d-lg-none" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <span class="text-secondary small d-none d-md-inline">
                    <i class="bi bi-shield-check text-primary me-1"></i> Advocate Practice Manager
                </span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <!-- Quick Add Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-primary dropdown-toggle d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-plus-lg"></i> <span class="d-none d-sm-inline">Quick Action</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size: 12.5px;">
                        <li><a class="dropdown-item py-2" href="{{ route('cases.create') }}"><i class="bi bi-folder-plus text-primary me-2"></i> New Case File</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('clients.create') }}"><i class="bi bi-person-plus text-success me-2"></i> Register Client</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('hearings.create') }}"><i class="bi bi-calendar-plus text-danger me-2"></i> Schedule Hearing</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2" href="{{ route('payments.create') }}"><i class="bi bi-currency-rupee text-warning me-2"></i> Record Payment</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('invoices.create') }}"><i class="bi bi-receipt-cutoff text-info me-2"></i> Create Fee Invoice</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('expenses.create') }}"><i class="bi bi-cash me-2"></i> Log Expense</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('tasks.create') }}"><i class="bi bi-check2-circle text-secondary me-2"></i> Add Task</a></li>
                    </ul>
                </div>

                <!-- User Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 11px; font-weight: 600;">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <span class="d-none d-sm-inline fw-medium text-dark">{{ auth()->user()->name ?? 'Advocate' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size: 12.5px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-semibold text-dark">{{ auth()->user()->name }}</div>
                            <div class="text-muted small">{{ auth()->user()->email }}</div>
                        </li>
                        <li><a class="dropdown-item py-2" href="{{ route('settings.index') }}"><i class="bi bi-person-gear me-2"></i> Profile & Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center py-2 px-3 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-6"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center py-2 px-3 mb-3" role="alert">
                    <i class="bi bi-exclamation-octagon-fill me-2 fs-6"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show d-flex align-items-center py-2 px-3 mb-3" role="alert">
                    <i class="bi bi-info-circle-fill me-2 fs-6"></i>
                    <div>{{ session('info') }}</div>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-3" role="alert">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Please check the form errors:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="app-footer no-print d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>{{ config('branding.footer.copyright') ?: ('© ' . date('Y') . ' ' . config('branding.name')) }}</div>
            @if(config('branding.footer.show_credits') && (filled(config('branding.footer.credit_text')) || filled(config('branding.footer.secondary_credit_text'))))
                <div>
                    @if(filled(config('branding.footer.credit_text')))
                        @if(filled(config('branding.footer.credit_url')))
                            <a href="{{ config('branding.footer.credit_url') }}" target="_blank" rel="noopener noreferrer">{{ config('branding.footer.credit_text') }}</a>
                        @else
                            <span>{{ config('branding.footer.credit_text') }}</span>
                        @endif
                    @endif
                    @if(filled(config('branding.footer.credit_text')) && filled(config('branding.footer.secondary_credit_text')))
                        &middot;
                    @endif
                    @if(filled(config('branding.footer.secondary_credit_text')))
                        @if(filled(config('branding.footer.secondary_credit_url')))
                            <a href="{{ config('branding.footer.secondary_credit_url') }}" target="_blank" rel="noopener noreferrer">{{ config('branding.footer.secondary_credit_text') }}</a>
                        @else
                            <span>{{ config('branding.footer.secondary_credit_text') }}</span>
                        @endif
                    @endif
                </div>
            @endif
        </footer>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar-wrapper');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        }
    </script>
    @yield('scripts')
</body>
</html>
