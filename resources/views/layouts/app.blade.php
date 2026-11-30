<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Inventaris UPA TIK</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Source+Sans+3:ital,wght@0,300;0,400;0,600;0,700;1,400&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
    @stack('styles')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <!-- Navbar Atas -->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list fs-5"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <span class="nav-link text-secondary">@yield('header', 'Dashboard')</span>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <span class="badge {{ auth()->user()->role === 'superadmin' ? 'text-bg-danger' : 'text-bg-primary' }}">
                            {{ auth()->user()->role === 'superadmin' ? 'Superadmin' : 'Admin' }}
                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Sidebar Kiri -->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="{{ route('dashboard') }}" class="brand-link">
                    <i class="bi bi-qr-code-scan brand-image opacity-75 fs-4 text-primary"></i>
                    <span class="brand-text fw-semibold">Inventaris UPA TIK</span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <!-- Profil User Login -->
                <div class="d-flex align-items-center px-3 py-3 border-bottom border-secondary border-opacity-25">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;">
                        <i class="bi bi-person-fill fs-5"></i>
                    </div>
                    <div class="ms-2 overflow-hidden lh-sm">
                        <div class="text-white fw-semibold text-truncate">{{ auth()->user()->nama_lengkap }}</div>
                        <small class="text-secondary text-truncate d-block">{{ '@' . auth()->user()->username }}</small>
                    </div>
                </div>

                <!-- Menu Navigasi Role -->
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                        <li class="nav-header">NAVIGASI UTAMA</li>

                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.index', 'barang.create', 'barang.edit', 'barang.show') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-box-seam-fill"></i>
                                <p>Data Barang & QR</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('barang.scan') }}" class="nav-link {{ request()->routeIs('barang.scan') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-qr-code-scan"></i>
                                <p>Scan QR Code</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('riwayat-perawatan.index') }}" class="nav-link {{ request()->routeIs('riwayat-perawatan.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-tools"></i>
                                <p>Riwayat Perawatan</p>
                            </a>
                        </li>

                        <li class="nav-header">DATA MASTER</li>

                        <li class="nav-item">
                            <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-tags-fill"></i>
                                <p>Kategori Barang</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('supplier.index') }}" class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-truck"></i>
                                <p>Data Supplier</p>
                            </a>
                        </li>

                        @if(auth()->user()->role === 'superadmin')
                            <li class="nav-header">PENGATURAN SISTEM</li>
                            <li class="nav-item">
                                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-people-fill"></i>
                                    <p>Manajemen User Admin</p>
                                </a>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Konten Utama -->
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <h3 class="mb-0">@yield('header')</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">@yield('header')</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline text-secondary small">Laravel 12 &bull; AdminLTE v4</div>
            <strong>Inventaris UPA TIK</strong> &copy; {{ date('Y') }}.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
    @stack('scripts')
</body>
</html>