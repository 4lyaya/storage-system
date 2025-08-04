<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartTrack - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --secondary: #64748b;
            --success: #22c55e;
            --warning: #eab308;
            --danger: #ef4444;
            --light: #f8fafc;
            --dark: #0f172a;
            --sidebar-width: 280px;
        }

        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
            background-color: #f1f5f9;
        }

        /* Sidebar Styles */
        .admin-sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid #e2e8f0;
            z-index: 1000;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .sidebar-nav .nav-link {
            color: var(--secondary);
            padding: 0.75rem 1.5rem;
            margin: 0.25rem 1rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s;
        }

        .sidebar-nav .nav-link:hover {
            background-color: #f1f5f9;
            color: var(--primary);
        }

        .sidebar-nav .nav-link.active {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Main Content Styles */
        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Navbar Styles */
        .admin-navbar {
            position: sticky;
            top: 0;
            height: 70px;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #e2e8f0;
            padding: 0 1.5rem;
            z-index: 999;
            display: flex;
            align-items: center;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
        }

        /* Responsive Styles */
        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.active {
                transform: translateX(0);
                box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
            }

            .admin-main {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h3 class="text-primary mb-1 fw-bold">
                    <i class="bi bi-pc-display-horizontal me-2"></i>SmartTrack
                </h3>
                <small class="text-muted">Inventory Management System</small>
            </div>

            <nav class="sidebar-nav mt-3">
                <ul class="nav flex-column">
                    {{-- <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i>
                            Dashboard
                        </a>
                    </li> --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                            {{-- <i class="bi bi-clipboard-data"></i> --}}
                            Penyimpanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.items.index') }}"
                            class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                            {{-- <i class="bi bi-clipboard-data"></i> --}}
                            Barang
                        </a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('locations.*', 'categories.*', 'items.*') ? 'active' : '' }}"
                            data-bs-toggle="collapse" href="#managementMenu">
                            <i class="bi bi-gear"></i>
                            Management
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <div class="collapse {{ request()->routeIs('locations.*', 'categories.*', 'items.*') ? 'show' : '' }}"
                            id="managementMenu">
                            <div class="nav flex-column ps-4">
                                <a href="{{ route('locations.index') }}"
                                    class="nav-link small {{ request()->routeIs('locations.*') ? 'active' : '' }}">
                                    <i class="bi bi-building"></i>
                                    Ruangan
                                </a>
                                <a href="{{ route('categories.index') }}"
                                    class="nav-link small {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                                    <i class="bi bi-tags"></i>
                                    Kategori
                                </a>
                                <a href="{{ route('items.index') }}"
                                    class="nav-link small {{ request()->routeIs('items.*') ? 'active' : '' }}">
                                    <i class="bi bi-box-seam"></i>
                                    Item
                                </a>
                            </div>
                        </div>
                    </li> --}}
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Navbar -->
            <nav class="admin-navbar navbar navbar-expand-lg sticky-top">
                <div class="container-fluid gap-3">
                    <!-- Sidebar Toggle -->
                    <button class="btn btn-outline-secondary d-lg-none" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>

                    <!-- User Menu -->
                    <div class="ms-auto d-flex align-items-center gap-3">
                        <div class="dropdown">
                            <button
                                class="btn btn-link text-dark text-decoration-none dropdown-toggle d-flex align-items-center gap-2"
                                data-bs-toggle="dropdown">
                                <div class="user-avatar">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="d-none d-md-block text-start">
                                    <div class="fw-medium text-dark">{{ Auth::user()->name }}</div>
                                    <div class="mt-1">
                                        <small class="text-muted fw-medium" title="Role">
                                            <i class="fa-solid fa-user-tie"></i>
                                            {{ Auth::user()->role ?? 'Admin' }}
                                        </small>
                                    </div>
                                </div>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border shadow-lg py-2">
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="bi bi-person-circle me-2"></i>Profil Pengguna
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="bi bi-gear me-2"></i>Pengaturan
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Content Area -->
            <div class="content-area p-4">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle
        document.getElementById('sidebarToggle').addEventListener('click', () => {
            document.querySelector('.admin-sidebar').classList.toggle('active');
        });

        // Initialize dropdowns
        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            new bootstrap.Dropdown(toggle);
        });
    </script>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</body>

</html>
