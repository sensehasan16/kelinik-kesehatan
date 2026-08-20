<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klinik Kesehatan | @yield('title')</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        * { font-family: 'Poppins', sans-serif; }

        /* Fix background — taruh di html agar tidak di-override AdminLTE */
        html {
            background-image: url('/images/12345.png') !important;
            background-size: cover !important;
            background-position: center !important;
            background-attachment: fixed !important;
            background-repeat: no-repeat !important;
        }

        /* Semua lapisan harus transparan */
        body,
        body.hold-transition,
        .wrapper,
        .content-wrapper {
            background: transparent !important;
            background-color: transparent !important;
        }

        /* Overlay gelap tipis di content-wrapper saja */
        .content-wrapper {
            background-color: rgba(10, 15, 40, 0.38) !important;
            min-height: 100vh !important;
        }

        /* Sidebar */
        .main-sidebar {
            background: linear-gradient(180deg, #1a1f3a 0%, #2d3561 100%) !important;
            z-index: 1038 !important;
        }

        .brand-link {
            background: rgba(255,255,255,0.05) !important;
            border-bottom: 1px solid rgba(255,255,255,0.1) !important;
        }

        .brand-text {
            color: #fff !important;
            font-weight: 700 !important;
        }

        .nav-sidebar .nav-item .nav-link {
            color: rgba(255,255,255,0.75) !important;
            border-radius: 8px !important;
            margin: 2px 8px !important;
            transition: all 0.3s ease !important;
        }

        .nav-sidebar .nav-item .nav-link:hover {
            background: rgba(255,255,255,0.12) !important;
            color: #fff !important;
            transform: translateX(4px);
        }

        .nav-sidebar .nav-item .nav-link.active {
            background: linear-gradient(90deg, #4e73df, #667eea) !important;
            color: #fff !important;
            box-shadow: 0 4px 15px rgba(78,115,223,0.4) !important;
        }

        .nav-sidebar .nav-item .nav-link .nav-icon {
            color: rgba(255,255,255,0.6) !important;
        }

        .nav-sidebar .nav-item .nav-link.active .nav-icon {
            color: #fff !important;
        }

        .nav-header {
            color: rgba(255,255,255,0.35) !important;
            font-size: 0.7rem !important;
            font-weight: 600 !important;
            letter-spacing: 1px !important;
        }

        /* Navbar atas */
        .main-header {
            background: rgba(255,255,255,0.95) !important;
            box-shadow: 0 2px 15px rgba(0,0,0,0.12) !important;
            border-bottom: none !important;
            z-index: 1037 !important;
        }

        /* Judul halaman */
        .content-header h1 {
            color: #fff !important;
            font-weight: 700 !important;
            text-shadow: 0 2px 8px rgba(0,0,0,0.5) !important;
        }

        /* Breadcrumb */
        .breadcrumb {
            background: rgba(255,255,255,0.15) !important;
            border-radius: 8px !important;
            padding: 4px 12px !important;
        }

        .breadcrumb-item a { color: rgba(255,255,255,0.85) !important; }
        .breadcrumb-item.active { color: #fff !important; }
        .breadcrumb-item + .breadcrumb-item::before {
            color: rgba(255,255,255,0.5) !important;
        }

        /* Card */
        .card {
            border: none !important;
            border-radius: 14px !important;
            background: rgba(255,255,255,0.96) !important;
            box-shadow: 0 4px 25px rgba(0,0,0,0.18) !important;
        }

        .card-header {
            border-radius: 14px 14px 0 0 !important;
            border-bottom: 1px solid rgba(0,0,0,0.05) !important;
        }

        /* Info box */
        .info-box {
            border-radius: 12px !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15) !important;
            border: none !important;
        }

        /* Tabel */
        .table thead th {
            background: linear-gradient(90deg, #4e73df, #667eea) !important;
            color: #fff !important;
            font-weight: 600 !important;
            border: none !important;
        }

        .table tbody tr:hover { background: #f0f4ff !important; }

        /* Form */
        .form-control {
            border-radius: 8px !important;
            border: 1px solid #e0e6ed !important;
        }

        .form-control:focus {
            border-color: #4e73df !important;
            box-shadow: 0 0 0 0.2rem rgba(78,115,223,0.15) !important;
        }

        /* Badge */
        .badge {
            border-radius: 6px !important;
            padding: 5px 10px !important;
            font-weight: 500 !important;
        }

        /* Tombol */
        .btn { border-radius: 8px !important; font-weight: 500 !important; }

        /* Alert */
        .alert-success {
            border-radius: 10px !important;
            border: none !important;
            background: linear-gradient(90deg,#1cc88a,#17a673) !important;
            color: #fff !important;
        }

        /* Footer */
        .main-footer {
            background: rgba(255,255,255,0.90) !important;
            border-top: 1px solid rgba(255,255,255,0.2) !important;
            font-size: 0.85rem !important;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- Navbar --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('dashboard') }}" class="nav-link text-muted">
                    <i class="fas fa-home me-1"></i> Dashboard
                </a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                    <i class="fas fa-user-circle me-1 text-primary"></i>
                    <span>{{ Auth::check() ? Auth::user()->name : 'Admin' }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="border-radius:10px">
                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    {{-- Sidebar --}}
    <aside class="main-sidebar elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link text-center">
            <i class="fas fa-clinic-medical fa-lg" style="color:#4e73df"></i>
            <span class="brand-text ml-2">Klinik Sehat</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="https://ui-avatars.com/api/?name={{ Auth::check() ? urlencode(Auth::user()->name) : 'Admin' }}&background=4e73df&color=fff"
                         class="img-circle elevation-2" alt="User Image">
                </div>
                <div class="info">
                    <a href="#" class="d-block text-white">
                        {{ Auth::check() ? Auth::user()->name : 'Admin' }}
                    </a>
                    <small class="text-white-50">Administrator</small>
                </div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-header">MENU UTAMA</li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-header">MANAJEMEN DATA</li>
                    <li class="nav-item">
                        <a href="{{ route('dokter.index') }}"
                           class="nav-link {{ request()->routeIs('dokter.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-md"></i>
                            <p>Data Dokter</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pasien.index') }}"
                           class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-procedures"></i>
                            <p>Data Pasien</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pemeriksaan.index') }}"
                           class="nav-link {{ request()->routeIs('pemeriksaan.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-stethoscope"></i>
                            <p>Data Pemeriksaan</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    {{-- Content Wrapper --}}
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('title')</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active">@yield('title')</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="close text-white" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>

    <footer class="main-footer text-center">
        <strong>© {{ date('Y') }} Klinik Kesehatan.</strong> All rights reserved.
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
@stack('scripts')
</body>
</html>