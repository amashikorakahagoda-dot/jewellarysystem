<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Users - Luxury Gems</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #070c17ff;
            color: #e6e6e6;
            min-height: 100vh;
        }
        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: #000;
            z-index: 1000;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            padding: 20px 0;
            transition: transform 0.3s ease;
        }
        .sidebar.collapsed {
            transform: translateX(-100%);
        }
        .sidebar-header {
            padding: 0 10px 10px;
            border-bottom: 1px solid #070c17ff;
            margin-bottom: 15px;
        }
        .sidebar-menu .nav-link {
            color: #545454ff;
            padding: 12px 15px;
            margin: 5px 0;
            border-radius: 6px;
            font-weight: 500;
            display: flex;
            align-items: center;
        }
        .sidebar-menu .nav-link:hover,
        .sidebar-menu .nav-link.active {
            color: #f1c40f;
            background-color: #070c17ff;
            border-left: 3px solid #f1c40f;
        }
        .sidebar-menu .nav-link i {
            margin-right: 12px;
            font-size: 1.1rem;
        }
        .topbar {
            height: 70px;
            position: fixed;
            top: 0;
            right: 0;
            left: 240px;
            background-color: #000000ff;
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            padding: 0 20px;
            transition: left 0.3s ease;
        }
        .topbar.expanded {
            left: 0;
        }
        .main-content {
            margin-left: 240px;
            padding: 90px 20px 20px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        .main-content.expanded {
            margin-left: 0;
        }
        .card {
            background-color: #000;
            border: 1px solid #2a2a2a;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .table {
            color: #fff;
            background-color: #000;
        }
        .table th {
            color: #6f6f6fff;
            background-color: #000;
            border-color: #333;
        }
        .table td {
            background-color: #000;
            border-color: #333;
        }
        .btn-primary {
            background-color: #f1c40f;
            color: #000;
            border: none;
        }
        .btn-primary:hover {
            background-color: #e0b607;
        }
        .pagination .page-link {
            background-color: #000;
            color: #fff;
            border: 1px solid #2a2a2a;
        }
        .pagination .page-link:hover {
            background-color: #f1c40f;
            color: #1a1a1a;
        }
        .admin-info {
            display: flex;
            align-items: center;
        }
        .admin-avatar {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #fff;
            font-weight: bold;
        }
        
        /* Mobile-specific styles */
        @media (max-width: 768px) {
            .sidebar {
                width: 280px;
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .topbar {
                left: 0;
            }
            .main-content {
                margin-left: 0;
                padding: 80px 15px 15px;
            }
            .topbar .d-flex {
                width: 100%;
                justify-content: space-between;
            }
            .topbar h4 {
                font-size: 1.2rem;
            }
            .topbar .dropdown {
                margin-left: auto;
            }
            .mobile-search {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background-color: #121212;
                padding: 10px;
                z-index: 1001;
            }
            .mobile-search.show {
                display: block;
            }
            .mobile-search input {
                width: 100%;
            }
            .mobile-menu-btn {
                display: block !important;
                margin-right: 15px;
                font-size: 1.5rem;
                color: #f1c40f;
                background: transparent;
                border: none;
            }
            .desktop-search {
                display: none;
            }
            .d-mobile-none {
                display: none !important;
            }
            .d-mobile-block {
                display: block !important;
            }
            .sidebar-toggle {
                display: none;
            }
            .btn-sm {
                padding: 0.375rem 0.75rem;
                font-size: 0.875rem;
            }
            .card {
                margin: 0;
            }
            
            /* Mobile table styles */
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .table th, .table td {
                white-space: nowrap;
                padding: 0.75rem 0.5rem;
            }
            .table th:nth-child(2),
            .table td:nth-child(2) {
                min-width: 180px;
            }
            .table th:nth-child(3),
            .table td:nth-child(3) {
                min-width: 100px;
            }
            .table th:nth-child(4),
            .table td:nth-child(4) {
                min-width: 120px;
            }
            
            /* Mobile header adjustments */
            .card .d-flex.justify-content-between {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            .card .d-flex.justify-content-between > div:last-child {
                width: 100%;
                justify-content: space-between;
            }
            .card .d-flex.justify-content-between .btn {
                font-size: 0.8rem;
                padding: 0.4rem 0.7rem;
            }
            
            /* Mobile pagination */
            .pagination {
                flex-wrap: wrap;
                justify-content: center;
            }
            .pagination .page-item {
                margin-bottom: 5px;
            }
            
            /* Improved mobile sidebar styling */
            .sidebar-menu .nav-link {
                padding: 14px 15px;
                font-size: 0.95rem;
            }
            .sidebar-menu .nav-link i {
                font-size: 1.2rem;
                width: 24px;
                text-align: center;
            }
            .sidebar-header {
                padding: 0 15px 15px;
            }
            .sidebar-header h5 {
                font-size: 1.3rem;
            }
            
            /* Mobile admin info */
            .admin-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            .admin-info .admin-avatar {
                width: 35px;
                height: 35px;
                font-size: 0.9rem;
            }
            .admin-info .admin-name {
                font-size: 0.9rem;
            }
            .admin-info small {
                font-size: 0.8rem;
            }
        }
        
        /* Medium mobile devices */
        @media (max-width: 576px) {
            .sidebar {
                width: 260px;
            }
            .sidebar-menu .nav-link {
                padding: 12px 15px;
                font-size: 0.9rem;
            }
            .topbar {
                padding: 0 15px;
            }
            .main-content {
                padding: 80px 10px 10px;
            }
            
            /* Further table adjustments for small screens */
            .table th, .table td {
                font-size: 0.85rem;
                padding: 0.5rem 0.3rem;
            }
            .table th:nth-child(2),
            .table td:nth-child(2) {
                min-width: 150px;
            }
            
            /* Button adjustments */
            .card .d-flex.justify-content-between .btn {
                font-size: 0.75rem;
                padding: 0.3rem 0.5rem;
            }
        }
        
        /* Very small mobile devices */
        @media (max-width: 400px) {
            .sidebar {
                width: 240px;
            }
            .sidebar-menu .nav-link {
                padding: 10px 12px;
            }
            .sidebar-header {
                padding: 0 12px 12px;
            }
            
            /* Stack buttons vertically on very small screens */
            .card .d-flex.justify-content-between > div:last-child {
                flex-direction: column;
                gap: 10px;
            }
            .card .d-flex.justify-content-between .btn {
                width: 100%;
                justify-content: center;
            }
            
            /* Further table adjustments */
            .table th, .table td {
                font-size: 0.8rem;
            }
            .table th:nth-child(2),
            .table td:nth-child(2) {
                min-width: 130px;
            }
        }
        
        @media (min-width: 769px) {
            .mobile-menu-btn {
                display: none !important;
            }
            .mobile-search {
                display: none !important;
            }
        }
        
        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }
        .sidebar-overlay.show {
            display: block;
        }
        
        /* Improved mobile user dropdown */
        .mobile-user-dropdown .dropdown-menu {
            position: fixed !important;
            top: 70px !important;
            right: 10px !important;
            left: auto !important;
            width: 200px !important;
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header px-3 mb-3">
            <div class="d-flex align-items-center">
                <div class="rounded-circle overflow-hidden me-3" style="width: 45px; height: 45px;">
                    <img src="http://127.0.0.1:8000/images/img1.png" alt="Logo" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div>
                    <h5 class="mb-0" style="color:#fff;">Luxury Gems</h5>
                    <small style="color: #f1c40f;">Super Admin Panel</small>
                </div>
            </div>
        </div>
        <div class="sidebar-menu px-2">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}" href="{{ route('superadmin.dashboard') }}">
                        <i class="bi bi-house"></i><span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('superadmin.accounts*') ? 'active' : '' }}" href="{{ route('superadmin.accounts') }}">
                        <i class="bi bi-person"></i><span>Accounts</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('superadmin.inventory*') ? 'active' : '' }}" href="{{ route('superadmin.inventory.index') }}">
                        <i class="bi bi-box"></i><span>Inventory</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('superadmin.sales*') ? 'active' : '' }}" href="{{ route('superadmin.sales') }}">
                        <i class="bi bi-cart"></i><span>Sales</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('superadmin.products*') ? 'active' : '' }}" href="{{ route('superadmin.products.index') }}">
                        <i class="bi bi-bag-plus me-2"></i><span>Products</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('superadmin.users*') ? 'active' : '' }}" href="{{ route('superadmin.users.index') }}">
                        <i class="bi bi-people me-2"></i><span>User Management</span>
                    </a>
                </li>
              
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('superadmin.analytics*') ? 'active' : '' }}" href="{{ route('superadmin.analytics') }}">
                        <i class="bi bi-bar-chart-line me-2"></i><span>Analytics</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('superadmin.settings*') ? 'active' : '' }}" href="{{ route('superadmin.settings.index') }}">
                        <i class="bi bi-gear me-2"></i><span>Settings</span>
                    </a>
                </li>
            </ul>
        </div>
        <div class="px-0 mb-0.5 mt-auto">
            <div class="sidebar-divider my-2" style="border-top: 2px solid #333;"></div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-secondary fw-semibold" href="{{ route('logout') }}">
                        <i class="bi bi-box-arrow-right me-3"></i><span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Topbar -->
    <div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4" id="topbar">
        <button class="mobile-menu-btn d-mobile-block" id="mobileMenuBtn"><i class="bi bi-list"></i></button>
        <button class="sidebar-toggle d-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <div class="d-flex align-items-center">
            <h4 class="mb-0 text-white">Admin Users</h4>
        </div>
        <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
            <button class="btn btn-sm d-mobile-block border-0 bg-transparent" id="mobileSearchBtn" style="color:#f1c40f;">
                <i class="bi bi-search"></i>
            </button>
            <form class="d-flex w-100 w-md-auto d-mobile-none desktop-search">
                <input type="text" id="desktopSearch" class="form-control form-control-sm text-white border-0" placeholder="Search..." style="min-width: 150px; background-color: #070c17ff;">
            </form>
            <div class="dropdown d-mobile-none">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="d-flex justify-content-center align-items-center rounded-circle" style="width:35px; height:35px; background-color:#070c17ff; color: #f1c40f; margin-right:8px;">
                        <i class="bi bi-person-fill" style="font-size:20px;"></i>
                    </div>
                    <div class="d-flex flex-column">
                        <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'User' }}</span>
                        <small class="text-warning" style="font-size:0.75rem;">{{ Auth::user()->role ?? 'role' }}</small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="dropdownUser">
                    <li><a class="dropdown-item" href="{{ route('superadmin.settings.index') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right me-2"></i>Sign out
                        </a>
                    </li>
                </ul>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
            <div class="dropdown d-mobile-block d-none mobile-user-dropdown">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="mobileDropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="d-flex justify-content-center align-items-center rounded-circle" style="width:35px; height:35px; background-color:#070c17ff; color: #f1c40f;">
                        <i class="bi bi-person-fill" style="font-size:20px;"></i>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="mobileDropdownUser">
                    <li><a class="dropdown-item" href="{{ route('superadmin.settings.index') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right me-2"></i>Sign out
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Mobile Search -->
    <div class="mobile-search" id="mobileSearch">
        <div class="d-flex">
            <input type="text" class="form-control form-control-sm text-white border-0" placeholder="Search..." style="background-color: #070c17ff;">
            <button class="btn btn-sm ms-2 border-0 bg-transparent" id="closeMobileSearch" style="color:#f1c40f;">
                <i class="bi bi-x"></i>
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <div class="container-fluid">
            <div class="card card-dark mt-3 p-3" style="background-color:#000;">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="text-white mb-0">Admin Users</h6>
                    <div class="d-flex gap-2">
                        <a href="{{ route('superadmin.dashboard') }}" class="btn btn-sm d-flex align-items-center" style="background-color:#17a2b8; color:#fff;">
                            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
                        </a>
                        <a href="{{ route('superadmin.admins.create') }}" class="btn btn-primary btn-sm d-flex align-items-center">
                            <i class="fas fa-user-plus me-2"></i> Add New Admin
                        </a>
                    </div>
                </div>
                <!-- Horizontal line -->
                <hr class="border-light">
                <!-- Table -->
                <div class="table-responsive mt-3">
                    <table class="table align-middle text-white mb-0" style="border-bottom: none;">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Last Active</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $colors = ['#6f42c1', '#198754', '#0d6efd', '#fd7e14'];
                            @endphp
                            @forelse($admins as $index => $admin)
                                <tr>
                                    <td>
                                        <div class="admin-info">
                                            <div class="admin-avatar me-2" style="background-color: {{ $colors[$index % count($colors)] }};">
                                                {{ strtoupper(substr($admin->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $admin->name)[1] ?? '', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="admin-name">{{ $admin->name }}</div>
                                                <small class="text-secondary">{{ $admin->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $admin->email }}</td>
                                    <td>{{ ucfirst($admin->role) }}</td>
                                    <td>{{ $admin->updated_at->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No admins found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Footer -->
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                    <div class="footer-text" style="color: #333;">
                        Showing {{ $admins->lastItem() ?? 0 }} of {{ $admins->total() ?? 0 }} admins
                    </div>
                    {{ $admins->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const mainContent = document.getElementById('mainContent');
            const topbar = document.getElementById('topbar');
            const mobileSearchBtn = document.getElementById('mobileSearchBtn');
            const mobileSearch = document.getElementById('mobileSearch');
            const closeMobileSearch = document.getElementById('closeMobileSearch');
            const mobileDropdownUser = document.querySelector('.d-mobile-block .dropdown-toggle');
            
            // Toggle sidebar on mobile
            function toggleSidebar() {
                sidebar.classList.toggle('show');
                sidebarOverlay.classList.toggle('show');
                document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
            }
            
            // Toggle mobile search
            function toggleMobileSearch() {
                mobileSearch.classList.toggle('show');
            }
            
            // Close sidebar when clicking on a link
            const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        toggleSidebar();
                    }
                });
            });
            
            // Event listeners
            mobileMenuBtn.addEventListener('click', toggleSidebar);
            sidebarOverlay.addEventListener('click', toggleSidebar);
            mobileSearchBtn.addEventListener('click', toggleMobileSearch);
            closeMobileSearch.addEventListener('click', toggleMobileSearch);
            
            // Initialize Bootstrap dropdowns
            if (mobileDropdownUser) {
                new bootstrap.Dropdown(mobileDropdownUser);
            }
            
            // Handle window resize
            function handleResize() {
                if (window.innerWidth > 768) {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                    mobileSearch.classList.remove('show');
                    document.body.style.overflow = '';
                }
            }
            
            window.addEventListener('resize', handleResize);
        });
    </script>
</body>
</html>