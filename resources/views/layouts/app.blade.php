<!doctype html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../assets/"
    data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>{{ config('app_settings.app_name', 'POS System') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon -->
    @if(config('app_settings.app_logo'))
        <link rel="icon" type="image/jpg" href="{{ asset(config('app_settings.app_logo')) }}">
    @else
        <link rel="icon" type="image/jpg" href="{{ asset('uploads/favicon.jpg') }}">
    @endif
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/iconify-icons.css') }}" />
    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/node-waves/node-waves.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="{{ route('dashboard') }}" class="app-brand-link d-flex align-items-center">
                        @if(config('app_settings.app_logo'))
                            <img src="{{ asset(config('app_settings.app_logo')) }}" alt="Logo" style="height: 32px; width: 32px; object-fit: cover; border-radius: 6px;">
                        @endif
                        <span class="app-brand-text demo menu-text fw-semibold ms-2">{{ config('app_settings.app_name', 'POS System') }}</span>
                    </a>
                </div>

                <div class="menu-inner-shadow"></div>

                <ul class="menu-inner py-1">
                    <!-- Dashboard -->
                    @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'dashboard') || auth()->user()->role === 'superadmin')
                    <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}" class="menu-link">
                            <i class="menu-icon ri-dashboard-line"></i>
                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>
                    @endif
                    
                    @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'gudang_lihat') || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'gudang_kelola') || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'kategori') || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'metode_pembayaran') || auth()->user()->role === 'superadmin')
                    <li class="menu-header">MANAGEMENT</li>
                    
                    @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'gudang_lihat') || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'gudang_kelola') || auth()->user()->role === 'superadmin')
                    <li class="menu-item {{ request()->is('products*') ? 'active' : '' }}">
                        <a href="{{ route('products.index') }}" class="menu-link">
                            <i class="menu-icon ri-price-tag-3-line"></i>
                            <span class="menu-title">Products</span>
                        </a>
                    </li>
                    @endif
                    
                    @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'kategori') || auth()->user()->role === 'superadmin')
                    <li class="menu-item {{ request()->is('categories*') ? 'active' : '' }}">
                        <a href="{{ route('categories.index') }}" class="menu-link">
                            <i class="menu-icon ri-folder-line"></i>
                            <span class="menu-title">Categories</span>
                        </a>
                    </li>
                    @endif
                    
                    @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'stok_masuk') || auth()->user()->role === 'superadmin')
                    <li class="menu-item {{ request()->is('stock-movements*') ? 'active' : '' }}">
                        <a href="{{ route('stock-movements.index') }}" class="menu-link">
                            <i class="menu-icon ri-exchange-line"></i>
                            <span class="menu-title">Stock Management</span>
                        </a>
                    </li>
                    @endif
                    @endif
                    
                    @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'pos') || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'riwayat_transaksi') || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'laporan_keuangan') || auth()->user()->role === 'superadmin')
                    <li class="menu-header">TRANSACTIONS</li>
                    
                    @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'pos') || auth()->user()->role === 'superadmin')
                    <li class="menu-item {{ request()->is('kasir') ? 'active' : '' }}">
                        <a href="{{ route('kasir.index') }}" class="menu-link">
                            <i class="menu-icon ri-cash-line"></i>
                            <span class="menu-title">Kasir</span>
                        </a>
                    </li>
                    @endif
                    
                    @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'riwayat_transaksi') || auth()->user()->role === 'superadmin')
                    <li class="menu-item {{ request()->is('transaction-history*') ? 'active' : '' }}">
                        <a href="{{ route('transaction-history.index') }}" class="menu-link">
                            <i class="menu-icon ri-history-line"></i>
                            <span class="menu-title">Transaction History</span>
                        </a>
                    </li>
                    @endif

                    @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'laporan_keuangan') || auth()->user()->role === 'superadmin')
                    <li class="menu-item {{ request()->is('financial-report*') ? 'active' : '' }}">
                        <a href="{{ route('financial-report.index') }}" class="menu-link">
                            <i class="menu-icon ri-bar-chart-box-line"></i>
                            <span class="menu-title">Laporan Keuangan</span>
                        </a>
                    </li>
                    @endif
                    @endif
                    
                    @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'pengaturan') || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'manajemen_hak_akses') || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'log_activity') || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'backup_restore') || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'manajemen_user') || auth()->user()->role === 'superadmin')
                    <li class="menu-header">SYSTEM</li>
                    
                    <li class="menu-item {{ request()->is('system*') ? 'active' : '' }}">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <i class="menu-icon ri-settings-3-line"></i>
                            <span class="menu-title">Sistem</span>
                        </a>
                        <ul class="menu-sub">
                            @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'pengaturan') || auth()->user()->role === 'superadmin')
                            <li class="menu-item {{ request()->is('system/settings*') ? 'active' : '' }}">
                                <a href="{{ route('system.settings') }}" class="menu-link">
                                    <i class="menu-icon ri-settings-line"></i>
                                    <span class="menu-title">Settings</span>
                                </a>
                            </li>
                            @endif
                            @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'manajemen_hak_akses') || auth()->user()->role === 'superadmin')
                            <li class="menu-item {{ request()->is('system/hak-akses*') ? 'active' : '' }}">
                                <a href="{{ route('system.hak-akses') }}" class="menu-link">
                                    <i class="menu-icon ri-user-settings-line"></i>
                                    <span class="menu-title">Hak Akses</span>
                                </a>
                            </li>
                            @endif
                            @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'log_activity') || auth()->user()->role === 'superadmin')
                            <li class="menu-item {{ request()->is('system/log-activity*') ? 'active' : '' }}">
                                <a href="{{ route('system.log-activity') }}" class="menu-link">
                                    <i class="menu-icon ri-file-list-3-line"></i>
                                    <span class="menu-title">Log Activity</span>
                                </a>
                            </li>
                            @endif
                            @if(\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'backup_restore') || auth()->user()->role === 'superadmin')
                            <li class="menu-item {{ request()->is('system/backup-database*') ? 'active' : '' }}">
                                <a href="{{ route('system.backup-database') }}" class="menu-link">
                                    <i class="menu-icon ri-database-2-line"></i>
                                    <span class="menu-title">Backup Database</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li>
                    @endif
                    
                    @if(auth()->user()->role === 'superadmin' || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'manajemen_user') || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'metode_pembayaran'))
                    <li class="menu-header">ADMINISTRATION</li>
                    
                    @if(auth()->user()->role === 'superadmin' || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'manajemen_user'))
                    <li class="menu-item {{ request()->is('users*') ? 'active' : '' }}">
                        <a href="{{ route('users.index') }}" class="menu-link">
                            <i class="menu-icon ri-user-line"></i>
                            <span class="menu-title">Users</span>
                        </a>
                    </li>
                    @endif
                    
                    @if(auth()->user()->role === 'superadmin' || \App\Models\MenuAccess::hasAccess(auth()->user()->role, 'metode_pembayaran'))
                    <li class="menu-item {{ request()->is('payment-methods*') ? 'active' : '' }}">
                        <a href="{{ route('payment-methods.index') }}" class="menu-link">
                            <i class="menu-icon ri-bank-card-line"></i>
                            <span class="menu-title">Payment Methods</span>
                        </a>
                    </li>
                    @endif
                    @endif
                </ul>
            </aside>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
                    id="layout-navbar">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="ri-menu-line ri-24px"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <!-- Search -->
                        <div class="navbar-nav align-items-center">
                            <div class="nav-item d-flex align-items-center">
                                <i class="ri-search-line ri-22px me-2"></i>
                                <input type="text" class="form-control border-0 shadow-none" placeholder="Scan/Search Product..." aria-label="Search..." id="global-product-search">
                            </div>
                        </div>
                        <!-- /Search -->

                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- User -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                                    data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="{{ auth()->user()->photo ? asset(auth()->user()->photo) : asset('assets/img/avatars/1.png') }}" alt class="w-px-40 h-auto rounded-circle" />
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="{{ auth()->user()->photo ? asset(auth()->user()->photo) : asset('assets/img/avatars/1.png') }}" alt class="w-px-40 h-auto rounded-circle" />
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <span class="fw-semibold d-block">{{ auth()->user()->name }}</span>
                                                    <small class="text-muted">{{ ucfirst(auth()->user()->role) }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button class="dropdown-item" type="submit">
                                                <i class="ri-logout-box-r-line me-2"></i>
                                                <span class="align-middle">Log Out</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                            <!--/ User -->
                        </ul>
                    </div>
                </nav>
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                         @if(session('error'))
                            <div class="alert alert-danger alert-dismissible" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                    <!-- / Content -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <!-- Core JS -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/node-waves/node-waves.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Global Product Search/Scan
            $('#global-product-search').on('keypress', function(e) {
                if(e.which == 13) {
                    var query = $(this).val();
                    // Basic logic: if query matches a barcode pattern (e.g. numeric), redirect
                    // For now, redirect to create with barcode param if not found, or edit if found.
                    // Ideally we'd do an ajax check first.
                    
                    // Let's just redirect to products index with search for now, 
                    // OR if creating, fill the input.
                    // The user asked: "otomatis bisa diarahkan ke form tambah"
                    
                    window.location.href = "{{ route('products.create') }}?barcode=" + query;
                }
            });
        });
    </script>
    
    <style>
        /* Fix menu icon alignment */
        .menu-icon {
            vertical-align: middle !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 20px !important;
            height: 20px !important;
            line-height: 1 !important;
        }
        
        .menu-link {
            display: flex !important;
            align-items: center !important;
            gap: 0.75rem !important;
            padding: 0.75rem 1rem !important;
        }
        
        .menu-title {
            margin: 0 !important;
            line-height: 1.2 !important;
        }
        
        /* Ensure consistent menu item height */
        .menu-item {
            line-height: 1 !important;
        }
        
        .menu-item .menu-link {
            min-height: 44px !important;
        }
        
        /* Override any conflicting styles */
        .layout-menu .menu-icon {
            font-size: 1.25rem !important;
        }
        
        /* Fix quantity input alignment */
        .form-control {
            height: auto;
        }
    </style>
    @stack('scripts')
</body>
</html>
