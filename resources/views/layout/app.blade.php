<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
    <meta name="keyword" content="" />
    <meta name="author" content="flexilecode" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Food Court PLN || Dashboard')</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/logo-abbr.svg') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/vendors.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/daterangepicker.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/theme.min.css') }}" />
    @stack('styles')
    <style>
        .nxl-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f8fafc;
        }
        .nxl-content {
            flex: 1;
            padding: 1.5rem !important;
        }
        .footer {
            margin-top: auto;
            background: #fff;
            border-top: 1px solid #e2e8f0;
            padding: 20px 0;
            text-align: center;
        }

        /* Modern Blue-Green Theme Customization */
        .nxl-navigation {
            background: #ffffff !important;
            border-right: 1px solid #e2e8f0 !important;
            box-shadow: 4px 0 15px rgba(0,0,0,0.02);
        }
        .nxl-navigation .m-header {
            background: #ffffff !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .nxl-navigation .nxl-navbar > li > a {
            color: #475569 !important;
            border-radius: 8px;
            margin: 4px 15px;
            padding: 12px 15px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .nxl-navigation .nxl-navbar > li > a:hover {
            color: #0ea5e9 !important;
            background: #f8fafc !important;
            transform: translateX(3px);
        }
        .nxl-navigation .nxl-navbar > li.active > a {
            background: linear-gradient(135deg, #0ea5e9, #10b981) !important;
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
        }
        .nxl-navigation .nxl-micon i {
            color: inherit !important;
        }
        .nxl-navigation .nxl-caption label {
            color: #94a3b8 !important;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-left: 15px;
            font-size: 0.75rem;
            text-transform: uppercase;
            margin-top: 10px;
        }

        /* Global Header */
        .nxl-header {
            background: #ffffff !important;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03) !important;
            border-bottom: none !important;
        }

        /* Global Button Override - Primary */
        .btn-primary {
            background: linear-gradient(135deg, #0ea5e9, #10b981) !important;
            border: none !important;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25) !important;
            color: white !important;
            transition: all 0.3s ease !important;
        }
        .btn-primary:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 15px rgba(16, 185, 129, 0.4) !important;
        }

        /* Global Reusable Global Adjustments */
        .card {
            border: none !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03) !important;
            border-radius: 12px !important;
        }
        .card-header {
            background: transparent !important;
            border-bottom: 1px solid #f1f5f9 !important;
        }
        
        .page-header .page-header-title h5 {
            font-weight: 700;
            color: #1e293b;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <nav class="nxl-navigation">
        <div class="navbar-wrapper">
            <div class="m-header">
                <a href="{{ url('/') }}" class="b-brand">
                    <img src="{{ asset('assets/images/logo-full.svg') }}" alt="" class="logo logo-lg" style="width: 200px; height: 50px; object-fit: contain;" />
                    <img src="{{ asset('assets/images/logo-abbr.svg') }}" alt="" class="logo logo-sm" style="width: 50px; height: 50px; object-fit: contain;" />
                </a>
            </div>

            <div class="navbar-content">
                <ul class="nxl-navbar">
                    <li class="nxl-item nxl-caption">
                        <label>Navigation</label>
                    </li>

                    <li class="nxl-item {{ request()->routeIs('pedagang.dashboard') || request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->check() ? route('pedagang.dashboard') : url('/')) }}" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-airplay"></i></span>
                            <span class="nxl-mtext">Dashboard</span>
                        </a>
                    </li>

                    <!-- Profil Toko -->
                    <li class="nxl-item {{ request()->routeIs('toko.*') ? 'active' : '' }}">
                        <a href="{{ route('toko.index') }}" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-home"></i></span>
                            <span class="nxl-mtext">Profil Toko</span>
                        </a>
                    </li>

                    <!-- Kategori Produk -->
                    <li class="nxl-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <a href="{{ route('kategori.index') }}" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-list"></i></span>
                            <span class="nxl-mtext">Kategori Produk</span>
                        </a>
                    </li>

                    <!-- Daftar Produk -->
                    <li class="nxl-item {{ request()->routeIs('produk.*') ? 'active' : '' }}">
                        <a href="{{ route('produk.index') }}" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-box"></i></span>
                            <span class="nxl-mtext">Daftar Produk</span>
                        </a>
                    </li>

                    <!-- Kelola Pesanan -->
                    <li class="nxl-item {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.transaksi.index') }}" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-package"></i></span>
                            <span class="nxl-mtext">Kelola Pesanan</span>
                        </a>
                    </li>

                    <!-- Kelola Rating -->
                    <li class="nxl-item {{ request()->routeIs('admin.rating.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.rating.index') }}" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-star"></i></span>
                            <span class="nxl-mtext">Kelola Rating</span>
                        </a>
                    </li>

                    <!-- Logout Menu -->
                    <li class="nxl-item">
                        <a href="{{ route('logout') }}"
                           class="nxl-link"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <span class="nxl-micon"><i class="feather-log-out"></i></span>
                            <span class="nxl-mtext">Logout</span>
                        </a>

                        <form id="logout-form"
                              action="{{ route('logout') }}"
                              method="POST"
                              style="display: none;">
                            @csrf
                        </form>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header class="nxl-header">
    </header>

    <!-- Content -->
    <main class="nxl-container">
        <div class="nxl-content">
            @yield('content')
        </div>

        <footer class="footer">
            <p class="fs-11 text-muted fw-medium text-uppercase mb-0 copyright">
                <span>Copyright &copy; {{ date('Y') }}</span>
            </p>
        </footer>
    </main>

    <!-- JS -->
    <script src="{{ asset('assets/vendors/js/vendors.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/circle-progress.min.js') }}"></script>
    <script src="{{ asset('assets/js/common-init.min.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard-init.min.js') }}"></script>

    <script>
    window.addEventListener('unhandledrejection', function (e) {
        if (e.reason && (
            (e.reason.message && e.reason.message.includes('Element not found')) ||
            (e.reason.stack && e.reason.stack.includes('apexcharts'))
        )) {
            e.preventDefault();
        }
    });
    </script>

    @stack('modals')

    @stack('scripts')
</body>
</html>