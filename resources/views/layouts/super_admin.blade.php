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

        /* Base Styles */
        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            min-height: 100vh;
            background-color: #f8fafc;
        }

        /* Layout Structure */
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

        /* Main Content Area */
        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content-area {
            flex: 1;
            padding: 1.5rem;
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

        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* User Avatar */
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

        /* Dropdown Styles */
        .dropdown-menu {
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .dropdown-item {
            transition: all 0.2s;
        }

        .dropdown-item:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        /* Footer Styles */
        .admin-footer {
            background: rgba(255, 255, 255, 0.97);
            border-top: 1px solid #e2e8f0;
            padding: 1.5rem;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Utility Classes */
        .glass-filter-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .stat-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .category-header {
            background: linear-gradient(15deg, #f8f9fa, #e9ecef);
            border-left: 4px solid var(--primary);
        }

        .hover-lift {
            transition: transform 0.2s ease;
        }

        .hover-lift:hover {
            transform: translateY(-3px);
        }

        .empty-state {
            opacity: 0.7;
            transition: opacity 0.3s ease;
        }

        .empty-state:hover {
            opacity: 1;
        }

        /* Gradient Backgrounds */
        .bg-gradient-primary {
            background: linear-gradient(135deg, #3B82F6 0%, #6366F1 100%);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, #16B85D 0%, #4CAF50 100%);
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, #3B82F6 0%, #3B82F6 100%);
        }

        .bg-gradient-warning {
            background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%);
        }

        /* Responsive Design */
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

            .footer-content {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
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
                    <i class="fas fa-boxes me-2"></i>SmartTrack
                </h3>
                <small class="text-muted">Inventory Management System</small>
            </div>

            <nav class="sidebar-nav mt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('super-admin.dashboard') }}"
                            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="fas fa-home"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('super-admin.items.index') }}"
                            class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                            <i class="fas fa-box-open"></i>
                            Manajemen Barang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('super-admin.categories.index') }}"
                            class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                            <i class="fas fa-tags"></i>
                            Kategori Barang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('super-admin.locations.index') }}"
                            class="nav-link {{ request()->routeIs('locations.*') ? 'active' : '' }}">
                            <i class="fas fa-building"></i>
                            Lokasi Penyimpanan
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Navbar -->
            <nav class="admin-navbar navbar navbar-expand-lg">
                <div class="container-fluid gap-3">
                    <!-- Sidebar Toggle -->
                    <button class="btn btn-outline-secondary d-lg-none" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>

                    <!-- User Menu -->
                    <div class="ms-auto d-flex align-items-center gap-3">
                        <div class="dropdown">
                            <!-- Dropdown Toggle -->
                            <button class="btn btn-transparent p-0 dropdown-toggle d-flex align-items-center gap-2"
                                type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-avatar bg-primary text-white">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="d-none d-md-block text-start">
                                    <div class="fw-medium text-dark">{{ Auth::user()->name }}</div>
                                    <div class="mt-1">
                                        <small class="text-muted fw-medium" title="Role">
                                            <i class="fas fa-user-shield me-1"></i>
                                            {{ Auth::user()->role ?? 'Super Admin' }}
                                        </small>
                                    </div>
                                </div>
                            </button>

                            <!-- Dropdown Menu -->
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg py-2"
                                aria-labelledby="userMenu">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center py-2" href="#">
                                        <i class="fas fa-user-circle me-3 text-muted"></i>
                                        <span>Profil Pengguna</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center py-2" href="#">
                                        <i class="fas fa-cog me-3 text-muted"></i>
                                        <span>Pengaturan</span>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-2">
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center py-2 text-danger"
                                        href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-3"></i>
                                        <span>Keluar</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Content Area -->
            <div class="content-area">
                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="admin-footer bg-white border-top">
                <div class="container-fluid px-4 py-3">
                    <div class="row align-items-center">
                        <!-- Left Section - Copyright -->
                        <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                            <div class="text-muted small">
                                © {{ date('Y') }} SmartTrack Inventory. All rights reserved.
                                <div class="mt-1">
                                    Created by <strong class="text-primary">Akmal Raditya Wijaya</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Right Section - Links -->
                        <div class="col-md-6 text-center text-md-end">
                            <nav class="d-inline-flex gap-3">
                                <a href="#" class="text-decoration-none text-primary hover-primary">
                                    <i class="fas fa-lock me-1"></i>Privacy Policy
                                </a>
                                <a href="#" class="text-decoration-none text-primary hover-primary">
                                    <i class="fas fa-file-contract me-1"></i>Terms of Service
                                </a>
                            </nav>
                        </div>
                    </div>
                </div>
            </footer>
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
