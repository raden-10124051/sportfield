<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — SportField')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .admin-sidebar {
            min-height: 100vh;
            background-color: #14241b;
        }
        .admin-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 0.5rem;
            padding: 0.65rem 0.9rem;
            margin-bottom: 0.25rem;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: #fff;
            background-color: #198754;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Desktop -->
            <aside class="col-lg-2 col-md-3 d-none d-md-flex flex-column p-3 admin-sidebar text-white">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-4 px-2">
                    <i class="bi bi-trophy-fill fs-4 text-warning"></i>
                    <div>
                        <div class="fw-bold fs-5 lh-1">SportField</div>
                        <small class="text-white-50">Panel Admin</small>
                    </div>
                </a>

                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.fields.index') }}" class="nav-link {{ request()->routeIs('admin.fields.*') ? 'active' : '' }}">
                            <i class="bi bi-grid-3x3-gap me-2"></i>Lapangan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.schedules.index') }}" class="nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history me-2"></i>Jadwal Operasional
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="bi bi-people me-2"></i>Manajemen Pengguna
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.reservations.index') }}" class="nav-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                            <i class="bi bi-calendar2-check me-2"></i>Reservasi
                        </a>
                    </li>
                </ul>

                <hr class="border-secondary">

                <div class="d-grid gap-2">
                    <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-globe me-1"></i>Lihat Halaman Publik
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm w-100">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="col-lg-10 col-md-9 ms-sm-auto px-0">
                <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-outline-success d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileSidebar" aria-controls="adminMobileSidebar">
                            <i class="bi bi-list"></i>
                        </button>
                        <h1 class="h5 mb-0 fw-bold">@yield('page-title', 'Dashboard Admin')</h1>
                    </div>
                    <div class="d-flex align-items-center gap-2 text-muted small">
                        <i class="bi bi-person-badge-fill text-success"></i>
                        <span class="fw-semibold text-dark">{{ auth()->user()->name }}</span>
                        <span class="badge bg-success">Admin</span>
                    </div>
                </header>

                <main class="p-4">
                    @include('partials.alerts')
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start admin-sidebar text-white" tabindex="-1" id="adminMobileSidebar" aria-labelledby="adminMobileSidebarLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title fw-bold" id="adminMobileSidebarLabel">
                <i class="bi bi-trophy-fill text-warning me-2"></i>SportField Admin
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.fields.index') }}" class="nav-link {{ request()->routeIs('admin.fields.*') ? 'active' : '' }}">
                        <i class="bi bi-grid-3x3-gap me-2"></i>Lapangan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.schedules.index') }}" class="nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}">
                        <i class="bi bi-clock-history me-2"></i>Jadwal Operasional
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i>Manajemen Pengguna
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reservations.index') }}" class="nav-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar2-check me-2"></i>Reservasi
                    </a>
                </li>
            </ul>
            <hr class="border-secondary">
            <div class="d-grid gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">Lihat Halaman Publik</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm w-100">Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
