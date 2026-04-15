<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/logo-abbr.svg') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #004B99; /* PLN Blue */
            --secondary-color: #78BE20; /* PLN Green */
            --bg-color: #f8fafc;
            --text-dark: #333333;
            --text-muted: #64748b;
            --border-color: #e0e0e0;
            --navbar-height: 70px;
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .user-content {
            flex: 1;
        }

        .main-footer {
            margin-top: auto !important;
            background-color: #ffffff;
            border-top: 1px solid var(--border-color);
            padding: 50px 0 20px 0;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.02);
        }

        /* Bootstrap Overrides */
        .btn-primary { background-color: var(--secondary-color) !important; border-color: var(--secondary-color) !important; color: white !important; box-shadow: 0 4px 10px rgba(255, 87, 34, 0.2); transition: all 0.2s ease; }
        .btn-primary:hover { background-color: #e64a19 !important; border-color: #e64a19 !important; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(255, 87, 34, 0.3); color: white !important;}
        .btn-primary:disabled { background-color: #ffccbc !important; border-color: #ffccbc !important; transform: none; box-shadow: none; color: white !important;}
        .btn-outline-primary { color: var(--primary-color) !important; border-color: var(--primary-color) !important; }
        .btn-outline-primary:hover { background-color: var(--primary-color) !important; color: #fff !important; }
        .text-primary { color: var(--secondary-color) !important; }
        .bg-primary { background-color: var(--primary-color) !important; }
        .border-primary { border-color: var(--primary-color) !important; }

        /* Top Bar */
        .top-bar {
            background-color: var(--bg-color);
            border-bottom: 1px solid var(--border-color);
            padding: 4px 0;
            font-size: 0.75rem;
            color: var(--text-muted);
        }
        .top-bar a {
            color: var(--text-muted);
            text-decoration: none;
            margin-right: 15px;
            transition: color 0.2s;
        }
        .top-bar a:hover {
            color: var(--primary-color);
        }

        /* Main Navbar */
        .user-navbar {
            background: #ffffff;
            height: var(--navbar-height);
            display: flex;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 15px;
        }

        /* Logo */
        .brand-logo img {
            max-width: 220px; 
            max-height: 50px; 
            object-fit: contain; 
            mix-blend-mode: normal;
        }

        /* Search Bar */
        .search-wrapper {
            flex-grow: 1;
            max-width: 600px;
            margin: 0 30px;
            position: relative;
        }
        .search-input {
            width: 100%;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px 40px 10px 15px;
            font-size: 0.9rem;
            transition: border-color 0.3s, box-shadow 0.3s;
            outline: none;
        }
        .search-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(0, 75, 153, 0.1);
        }
        
        /* Global Form Overrides */
        .form-control:focus {
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 0.25rem rgba(0, 75, 153, 0.1) !important;
        }
        .form-check-input:checked {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }
        
        /* Badges & Alerts */
        .badge.bg-primary { background-color: var(--primary-color) !important; }
        .badge.bg-success { background-color: var(--secondary-color) !important; }
        .alert-success {
            background-color: rgba(120, 190, 32, 0.1) !important;
            border-color: rgba(120, 190, 32, 0.2) !important;
            color: #2e7d32 !important;
        }
        .alert-primary {
            background-color: rgba(0, 75, 153, 0.1) !important;
            border-color: rgba(0, 75, 153, 0.2) !important;
            color: var(--primary-color) !important;
        }

        /* Button Overrides */
        .btn-primary {
            background-color: var(--secondary-color) !important;
            border-color: var(--secondary-color) !important;
            color: #fff !important;
        }
        .btn-primary:hover {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #fff !important;
        }
        .btn-outline-primary {
            color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-color) !important;
            color: #fff !important;
        }
        .search-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #a0a0a0;
            font-size: 1.1rem;
            padding: 5px;
            cursor: pointer;
            transition: color 0.2s;
        }
        .search-btn:hover {
            color: var(--primary-color);
        }

        /* Search History feature */
        .clear-search-btn {
            position: absolute;
            right: 40px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #a0a0a0;
            font-size: 1rem;
            padding: 5px;
            cursor: pointer;
            transition: color 0.2s;
        }
        .clear-search-btn:hover { color: var(--primary-color); }
        
        .search-history-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-top: 5px;
            z-index: 1000;
            overflow: hidden;
        }
        .search-history-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .search-history-item:hover {
            background: var(--bg-color);
        }
        .search-history-text {
            flex-grow: 1;
            font-size: 0.9rem;
            color: var(--text-dark);
        }
        .delete-history-btn {
            background: none;
            border: none;
            color: #a0a0a0;
            padding: 0 5px;
            font-size: 0.9rem;
            cursor: pointer;
        }
        .delete-history-btn:hover { color: #dc3545; }

        /* Nav Actions */
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-icon {
            color: var(--text-muted);
            font-size: 1.3rem;
            position: relative;
            text-decoration: none;
            transition: color 0.2s;
        }
        .nav-icon:hover {
            color: var(--primary-color);
        }

        .cart-badge {
            position: absolute;
            top: -6px;
            right: -8px;
            background: var(--secondary-color);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
            min-width: 18px;
            height: 18px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            border: 2px solid #fff;
        }

        .user-dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            background: none;
            border: none;
            padding: 5px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-dark);
            transition: opacity 0.2s;
        }
        .user-dropdown-toggle:hover {
            opacity: 0.8;
        }
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: white;
            font-weight: bold;
        }

        /* Buttons Auth */
        .btn-auth-outline {
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            background: transparent;
            font-weight: 600;
            padding: 6px 16px;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-auth-outline:hover {
            background: var(--primary-color);
            color: #fff;
        }
        .btn-auth-solid {
            border: 1px solid var(--primary-color);
            background: var(--primary-color);
            color: #fff;
            font-weight: 600;
            padding: 6px 16px;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 2px 4px rgba(0, 136, 204, 0.2);
        }
        .btn-auth-solid:hover {
            background: #0077b3;
            color: #fff;
            box-shadow: 0 4px 6px rgba(0, 136, 204, 0.3);
        }

        /* Main Content */
        .user-content {
            padding: 30px 0;
        }

        /* Footer */
        .main-footer {
            background-color: #ffffff;
            border-top: 1px solid var(--border-color);
            padding: 50px 0 20px 0;
            margin-top: auto !important;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.02);
        }
        .footer-container {
            width: 100%;
            padding: 0 15px;
        }
        .footer-title {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 20px;
            color: var(--text-dark);
        }
        .footer-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .footer-list li {
            margin-bottom: 10px;
        }
        .footer-list a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.2s;
        }
        .footer-list a:hover {
            color: var(--primary-color);
        }
        .app-badges img {
            height: 35px;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--secondary-color);
            color: #fff;
            margin-right: 10px;
            text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 2px 5px rgba(120, 190, 32, 0.2);
        }
        .social-icons a:hover {
            background-color: #5ea31a;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(120, 190, 32, 0.3);
        }
        .bottom-footer {
            border-top: 1px solid var(--border-color);
            margin-top: 30px;
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: var(--text-muted);
        }
        
    </style>

    @stack('styles')
</head>
<body>

    <!-- Top Bar -->
    <div class="top-bar d-none d-md-block">
        <div class="container-fluid" style="max-width: 1200px; padding: 0 15px;">
            <div class="d-flex justify-content-between">
                <div>
                    <a href="#"><i class="fas fa-mobile-alt me-1"></i> Download Aplikasi</a>
                    <a href="#"><i class="fas fa-tags me-1"></i> Promo Spesial</a>
                </div>
                <div>
                    <a href="#">Bantuan</a>
                    <a href="#">Ikuti Kami 
                        <i class="fab fa-facebook ms-1"></i>
                        <i class="fab fa-instagram ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <nav class="user-navbar">
        <div class="container d-flex align-items-center justify-content-between px-3 px-md-0">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="brand-logo">
                <img src="{{ asset('assets/images/logo-full.svg') }}" alt="Food Court PLN Logo">
                <span class="d-none">{{ config('app.name') }}</span>
            </a>

            <!-- Search Bar -->
            <div class="search-wrapper d-none d-md-block">
                <form action="{{ url('/') }}" method="GET" id="search-form">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <div class="position-relative">
                        <input type="text" name="q" id="search-input" class="search-input" placeholder="Cari makanan, minuman, atau nama toko..." value="{{ request('q') }}" autocomplete="off">
                        <button type="button" class="clear-search-btn" id="clear-search-btn" style="display: none;"><i class="fas fa-times"></i></button>
                        <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
                        
                        <!-- Search History Dropdown -->
                        <div id="search-history-dropdown" class="search-history-dropdown d-none">
                            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                                <span class="fw-bold" style="font-size: 0.8rem; color: var(--text-muted);">Pencarian Terakhir</span>
                                <button type="button" id="clear-all-history" class="btn btn-link text-danger p-0 text-decoration-none" style="font-size: 0.75rem;">Hapus Semua</button>
                            </div>
                            <ul id="search-history-list" class="list-unstyled mb-0">
                                <!-- History items populated by JS -->
                            </ul>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Nav Actions -->
            <div class="nav-actions">
                @auth
                    <!-- Notifications (Dummy) -->
                    <a href="#" class="nav-icon" title="Notifikasi">
                        <i class="far fa-bell"></i>
                    </a>

                    <!-- Cart -->
                    <a href="{{ route('keranjang.index') }}" class="nav-icon" title="Keranjang">
                        <i class="fas fa-shopping-cart"></i>
                        @if(session('keranjang_baru'))
                            <span class="cart-badge">!</span>
                        @endif
                    </a>

                    <!-- Profile Dropdown -->
                    <div class="dropdown">
                        <button class="user-dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            @php
                                $nama = Auth::user()->nama_lengkap ?? Auth::user()->username;
                                $inisial = strtoupper(substr($nama, 0, 1));
                            @endphp
                            <div class="user-avatar bg-primary">{{ $inisial }}</div>
                            <span class="d-none d-lg-inline">{{ $nama }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-bold">{{ $nama }}</div>
                                <small class="text-muted">{{ Auth::user()->email }}</small>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('profile') }}">
                                    <i class="far fa-user-circle me-2 text-muted"></i> Edit Profil
                                </a>
                            </li>
                            @if(Auth::user()->role === 'user')
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('apply-pedagang.index') }}">
                                    <i class="fas fa-store me-2 text-muted"></i> Daftar Jadi Pedagang
                                </a>
                            </li>
                            @endif
                            @if(Auth::user()->role === 'pedagang')
                            <li>
                                <a class="dropdown-item py-2 fw-bold text-primary" href="{{ route('pedagang.dashboard') }}">
                                    <i class="fas fa-chart-line me-2"></i> Dashboard Toko
                                </a>
                            </li>
                            @endif
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('transaksi.riwayat') }}">
                                    <i class="fas fa-clipboard-list me-2 text-muted"></i> Pesanan Saya
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-auth-outline">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-auth-solid d-none d-sm-inline-block">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="user-content">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container pt-4 pt-md-0">
            <div class="row">
                <!-- Kolom 1: Tentang -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <img src="{{ asset('assets/images/logo-full.svg') }}" alt="Logo" style="width: 180px; height: 60px; object-fit: contain; margin-bottom: 20px;">
                    <p class="text-muted" style="font-size: 0.85rem; line-height: 1.6;">
                        Food Court PLN adalah platform food court online terbaik yang menghubungkan Anda dengan berbagai merchant pilihan di sekeliling wilayah Anda. Pesan mudah, makanan cepat sampai!
                    </p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Kolom 2: Bantuan & Layanan -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-title">Bantuan</h5>
                    <ul class="footer-list">
                        <li><a href="#">Cara Belanja</a></li>
                        <li><a href="#">Pengiriman</a></li>
                        <li><a href="#">Cara Retur</a></li>
                        <li><a href="#">Hubungi Kami</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Kategori (Dummy) -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">Jelajahi</h5>
                    <ul class="footer-list">
                        <li><a href="#">Semua Kategori</a></li>
                        <li><a href="#">Kantin Sekolah</a></li>
                        <li><a href="#">Minuman Dingin</a></li>
                        <li><a href="#">Promo Hari Ini</a></li>
                        <li><a href="{{ route('apply-pedagang.index') }}">Mitra Pedagang</a></li>
                    </ul>
                </div>

                <!-- Kolom 4: Pembayaran -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">Metode Pembayaran</h5>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="badge bg-white border p-2 fw-bolder" style="color: var(--primary-color); font-style: italic; font-size: 14px;">QRIS</span>
                    </div>

                    <h5 class="footer-title">Keamanan Belanja</h5>
                    <div class="d-flex">
                        <i class="fas fa-shield-alt fa-2x text-primary me-2"></i>
                        <small class="text-muted">Transaksi Anda dijamin aman dengan proteksi pengembalian dana 100%.</small>
                    </div>
                </div>
            </div>

            <!-- Bottom Content -->
            <div class="bottom-footer">
                <div>
                    &copy; {{ date('Y') }} <strong>{{ config('app.name') }}</strong>. All rights reserved.
                </div>
                <div>
                    <span class="me-3">ID | <strong>English</strong></span>
                    <a href="#" class="text-muted me-3 text-decoration-none">Privacy Policy</a>
                    <a href="#" class="text-muted text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JS -->
    <script src="{{ asset('assets/vendors/js/vendors.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/bootstrap.min.js') }}"></script>
    @stack('scripts')
    
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const dropdownToggle = document.querySelector('.user-dropdown-toggle');
        const dropdownMenu = document.querySelector('.nav-actions .dropdown-menu');
        
        if(dropdownToggle && dropdownMenu) {
            dropdownToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropdownMenu.classList.toggle('show');
            });
            
            document.addEventListener('click', function(e) {
                if(!dropdownToggle.contains(e.target) && !dropdownMenu.contains(e.target)) {
                    dropdownMenu.classList.remove('show');
                }
            });
        }

        // Search History Logic
        const searchInput = document.getElementById('search-input');
        const searchForm = document.getElementById('search-form');
        const historyDropdown = document.getElementById('search-history-dropdown');
        const historyList = document.getElementById('search-history-list');
        const clearSearchBtn = document.getElementById('clear-search-btn');
        const clearAllHistoryBtn = document.getElementById('clear-all-history');
        
        const HISTORY_KEY = 'foodcourt_search_history';
        const MAX_HISTORY = 6;

        function getHistory() {
            const hist = localStorage.getItem(HISTORY_KEY);
            return hist ? JSON.parse(hist) : [];
        }

        function saveHistory(query) {
            query = query.trim();
            if(!query) return;
            let hist = getHistory();
            hist = hist.filter(item => item.toLowerCase() !== query.toLowerCase());
            hist.unshift(query);
            if(hist.length > MAX_HISTORY) hist.pop();
            localStorage.setItem(HISTORY_KEY, JSON.stringify(hist));
        }

        function renderHistory() {
            const hist = getHistory();
            historyList.innerHTML = '';
            
            if(hist.length === 0) {
                historyDropdown.classList.add('d-none');
                return;
            }

            hist.forEach(item => {
                const li = document.createElement('li');
                li.className = 'search-history-item px-3 py-2 border-bottom';
                li.innerHTML = `
                    <div class="search-history-text d-flex align-items-center"><i class="fas fa-history me-2 text-muted"></i> <span>${item}</span></div>
                    <button type="button" class="delete-history-btn" data-query="${item}"><i class="fas fa-times"></i></button>
                `;
                
                li.querySelector('.search-history-text').addEventListener('click', () => {
                    searchInput.value = item;
                    searchForm.submit();
                });
                
                li.querySelector('.delete-history-btn').addEventListener('click', (e) => {
                    e.stopPropagation();
                    const query = e.currentTarget.getAttribute('data-query');
                    let newHist = getHistory().filter(h => h !== query);
                    localStorage.setItem(HISTORY_KEY, JSON.stringify(newHist));
                    renderHistory();
                    searchInput.focus();
                });
                
                historyList.appendChild(li);
            });
            
            historyDropdown.classList.remove('d-none');
        }

        function toggleClearBtn() {
            clearSearchBtn.style.display = searchInput.value ? 'block' : 'none';
        }

        if(searchInput) {
            toggleClearBtn();
            
            searchInput.addEventListener('input', toggleClearBtn);
            
            searchInput.addEventListener('focus', () => {
                if(getHistory().length > 0) renderHistory();
            });
            
            clearSearchBtn.addEventListener('click', () => {
                searchInput.value = '';
                toggleClearBtn();
                searchInput.focus();
                if(getHistory().length > 0) renderHistory();
            });
            
            clearAllHistoryBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                localStorage.removeItem(HISTORY_KEY);
                renderHistory();
                searchInput.focus();
            });
            
            searchForm.addEventListener('submit', () => {
                saveHistory(searchInput.value);
            });
            
            document.addEventListener('click', function(e) {
                if(!searchInput.contains(e.target) && !historyDropdown.contains(e.target)) {
                    historyDropdown.classList.add('d-none');
                }
            });
        }
    });
    </script>
</body>
</html>