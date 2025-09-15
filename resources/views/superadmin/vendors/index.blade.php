<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - Vendors Accounts Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 240px;
            --topbar-height: 70px;
            --accent: #f1c40f;
            --bg-dark: #0d1117;
            --text-dark: #e6e6e6;
            --card-bg-dark: #000;
            --card-border-dark: #2a2a2a;
            --sidebar-bg-dark: #000;
            --topbar-bg-dark: #121212;
            --table-header-dark: #f1c40f;
            --alert-bg-dark: #1a1a1a;
            --event-bg-dark: #1a1a1a;
            --table-row-hover-dark: #2a2a2a;
            --body-bg: var(--bg-dark);
            --text-color: var(--text-dark);
            --card-bg: var(--card-bg-dark);
            --card-border: var(--card-border-dark);
            --sidebar-bg: var(--sidebar-bg-dark);
            --topbar-bg: var(--topbar-bg-dark);
            --table-header: var(--table-header-dark);
            --alert-bg: var(--alert-bg-dark);
            --event-bg: var(--event-bg-dark);
            --table-row-hover: var(--table-row-hover-dark);
            .text-light-gray { color: #545454ff; }
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #070c17ff;
            color: var(--text-color);
            overflow-x: hidden;
            min-height: 100vh;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: var(--sidebar-bg);
            z-index: 1000;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 0;
            transition: all 0.3s ease;
        }
        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid #070c17ff;
            margin-bottom: 15px;
        }
        .sidebar-header h5 { color:#fff; }
        .sidebar-header small { color: var(--accent); }
        .sidebar-menu { padding: 0 15px; }
        .sidebar-menu .nav-link {
            color: #545454ff;
            padding: 12px 15px;
            margin: 5px 0;
            border-radius: 6px;
            transition: all 0.3s;
            font-weight: 500;
            display: flex;
            align-items: center;
        }
        .sidebar-menu .nav-link:hover,
        .sidebar-menu .nav-link.active {
            color: var(--accent);
            background-color:#070c17ff;
            border-left: 3px solid var(--accent);
        }
        .sidebar-menu .nav-link i { margin-right: 12px; font-size: 1.1rem; width: 24px; text-align: center; }
        .sidebar-divider { border-top: 2px solid #333; margin: 15px 0; padding:0px; }
        .sidebar-logout .nav-link { color: #070c17ff; transition: all 0.3s; }
        .sidebar-logout .nav-link:hover { color: #adb5bd; background-color: rgba(255, 255, 255, 0.05); }

        /* Sidebar overlay for mobile */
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

        /* Topbar */
        .topbar {
            height: var(--topbar-height);
            position: fixed;
            top: 0;
            right: 0;
            left: calc(var(--sidebar-width) + 0px);
            background-color: var(--sidebar-bg);
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            padding: 0 15px;
            border-bottom: 1px solid #222;
            transition: all 0.3s ease;
        }
        .topbar input { width: 250px; }
        .topbar-icon {
            width: 40px; height: 40px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            background-color: rgba(255, 255, 255, 0.1);
            color: #aaa; margin-left: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .topbar-icon:hover { background-color: rgba(255, 255, 255, 0.2); color: #fff; }

        /* Mobile specific styles */
        .mobile-topbar {
            display: none;
            background-color: var(--sidebar-bg);
            padding: 10px 15px;
            border-bottom: 1px solid #222;
            z-index: 1001;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
        }

        /* Main content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding-top: calc(var(--topbar-height) + 20px);
            min-height: 100vh;
            padding-left: 10px;
            padding-right: 5px;
            padding-bottom: 25px;
            transition: all 0.3s ease;
        }

        /* Normal button style */
        .header-btn {
            background-color: transparent;
            color: #545454ff;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 7px 15px;
            cursor: pointer;
            transition: color 0.3s, border-color 0.3s;
            font-size: 16px;
            width: auto;
        }
        .header-btn.active {
            color: #f1c40f;
            border-bottom: 2px solid yellow;
        }
        .header-btn:hover {
            color: #f1c40f;
            border-bottom: 2px solid yellow;
        }
        .page-title {
            color: var(--text-color);
            font-weight: 600;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }

        /* Cards */
        .card {
            background-color: var(--card-bg);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        /* Custom table styles */
        .table {
            color: #000 !important;
            border-color: #000;
        }
        .table thead th {
            border-bottom: 2px solid var(--card-border);
            color: #545454ff;
            font-weight: 600;
        }
        .table tbody tr {
            transition: background-color 0.2s;
            background-color: var(--card-bg);
        }
        .table tbody tr:hover {
            background-color: var(--table-row-hover);
            cursor: pointer;
        }
        .table>:not(caption)>*>* {
            padding: .6rem .6rem;
            color: var(--bs-table-color-state, var(--bs-table-color-type, var(--bs-table-color)));
            background-color: #000;
            border-bottom-width: var(--bs-border-width);
            box-shadow: inset 0 0 0 9999px var(--bs-table-bg-state, var(--bs-table-bg-type, var(--bs-table-accent-bg)));
        }
        .table tbody tr:not(:last-child) {
            border-bottom: 1px solid #555;
        }
        td.contact-info i {
            color: #424242ff !important;
            margin-right: 5px;
        }
        td.contact-info,
        td:nth-child(3),
        td:nth-child(5) {
            color: #000 !important;
        }
        .customer-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .customer-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #fff;
            color: purple;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }
        .customer-name {
            color: #fff;
            font-weight: 500;
        }
        .customer-sub {
            color: #000 !important;
            font-size: 0.85rem;
        }
        .contact-info i {
            margin-right: 5px;
        }
        td.spent {
            color: green;
            font-weight: 500;
        }
        .action-btn {
            background: none !important;
            border: none !important;
            padding: 0 !important;
            cursor: pointer;
        }
        .action-edit i {
            color: #007bff !important;
            font-size: 1.2rem;
        }
        .action-delete i {
            color: #dc3545 !important;
            font-size: 1.2rem;
        }
        .footer-text {
            color: #545454ff !important;
        }
        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #545454ff;
            margin: 1rem 0;
            flex-wrap: wrap;
        }
        .pagination-container p {
            margin: 0;
            font-weight: 500;
        }
        .pagination .page-link {
            background-color: #000;
            color: #fff;
            border: 1px solid #2a2a2a;
            transition: all 0.2s;
        }
        .pagination .page-link:hover {
            background-color: #ffc107;
            color: #1a1a1a;
        }
        .pagination .page-item + .page-item {
            margin-left: 0.25rem;
        }
        .item-icon-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: white;
            margin-right: 8px;
        }
        .item-icon-wrapper i {
            color: purple;
            font-size: 16px;
        }
        .custom-input {
            background-color: #1a2332;
            color: #ffffff;
            border: 1px solid #888888;
            border-radius: 6px;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .custom-input:focus {
            outline: none;
            border: 1px solid #888888;
            box-shadow: none;
        }
        .custom-input::placeholder {
            color: #888;
            opacity: 1;
        }

      @media (max-width: 768px) {
    .sidebar {
        width: 0;
        overflow-y: auto; /* allow vertical scroll */
        overflow-x: hidden;
        transition: all 0.3s ease;
        transform: translateX(-100%);
        position: fixed;
        top: 60px; /* below topbar */
        left: 0;
        height: calc(100% - 60px); /* fill remaining height */
        z-index: 1001; /* below topbar */
    }

    .sidebar.active {
        width: 240px;
        transform: translateX(0);
    }

    /* Optional: smooth scroll for sidebar content */
    .sidebar::-webkit-scrollbar {
        width: 6px;
    }
    .sidebar::-webkit-scrollbar-thumb {
        background-color: rgba(255,255,255,0.3);
        border-radius: 3px;
    }

    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 60px;
        left: 0;
        width: 100%;
        height: calc(100% - 60px);
        z-index: 1000;
    }

    .sidebar-overlay.active {
        display: block !important;
    }



    /* Topbar */
    .topbar {
        display: none;
    }

    .mobile-topbar {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1002; /* above sidebar */
        height: 60px;
    }

    /* Main content */
    .main-content {
        margin-left: 0;
        padding-top: 70px; /* space for topbar */
        padding-left: 10px;
        padding-right: 10px;
    }


            .inventory-header {
                padding: 10px;
            }
            .inventory-header .header-btn {
                font-size: 0.85rem;
                padding: 5px 8px;
                white-space: nowrap;
                flex: 1 1 auto;
            }
            .mobile-search-bar {
                display: block !important;
                background: #000;
                padding: 8px 15px;
                margin-top: 60px;
            }
            .mobile-search-bar input {
                width: 100%;
                background-color: #1a1a1a;
                border: 1px solid #444;
                color: white;
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 0.9rem;
            }
            .mobile-search-bar input::placeholder {
                color: #888;
            }
            .section-controls {
                flex-direction: column;
                gap: 10px !important;
                align-items: stretch !important;
            }
            .section-controls h5 {
                margin-bottom: 10px;
            }
            .controls-group {
                flex-direction: column;
                gap: 8px !important;
                width: 100%;
            }
            .controls-group > * {
                width: 100% !important;
                max-width: 100% !important;
            }
            .controls-group input {
                min-width: auto !important;
            }
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .table th, .table td {
                font-size: 0.8rem;
                padding: 0.4rem 0.3rem;
                white-space: nowrap;
            }
            .table th:nth-child(3), .table td:nth-child(3),
            .table th:nth-child(4), .table td:nth-child(4) {
                display: none;
            }
            .table th:nth-child(6), .table td:nth-child(6) {
                position: sticky;
                right: 0;
                background-color: #000;
                min-width: 80px;
            }
            .customer-info {
                gap: 6px;
            }
            .customer-avatar {
                width: 35px;
                height: 35px;
            }
            .customer-name {
                font-size: 0.9rem;
            }
            .customer-sub {
                font-size: 0.75rem;
            }
            .action-btn i {
                font-size: 1rem !important;
            }
            .pagination-container {
                flex-direction: column;
                align-items: center;
                gap: 10px;
                text-align: center;
            }
            .pagination-container p {
                order: 2;
                font-size: 0.85rem;
            }
            .pagination {
                order: 1;
                flex-wrap: wrap;
                justify-content: center;
            }
            .pagination .page-link {
                padding: 0.3rem 0.6rem;
                font-size: 0.85rem;
            }
            .modal-dialog {
                max-width: 95%;
                margin: 1rem auto;
            }
            .modal-content {
                border-radius: 8px;
            }
            .modal-body {
                padding: 15px;
            }
            .modal-footer {
                padding: 10px 15px;
                gap: 8px;
            }
            .modal-footer .btn {
                font-size: 0.85rem;
                padding: 8px 16px;
            }
            .custom-input {
                font-size: 0.9rem;
                padding: 8px 10px;
            }
            .footer-text {
                font-size: 0.8rem;
            }
        }

        /* Extra small devices */
        @media (max-width: 575.98px) {
            .mobile-topbar h5 {
                font-size: 1rem;
            }
            .inventory-header .header-btn {
                font-size: 0.75rem;
                padding: 4px 6px;
            }
            .table th, .table td {
                font-size: 0.75rem;
                padding: 0.3rem 0.25rem;
            }
            .customer-avatar {
                width: 30px;
                height: 30px;
            }
            .customer-name {
                font-size: 0.8rem;
            }
            .customer-sub {
                font-size: 0.7rem;
            }
            .pagination .page-link {
                padding: 0.25rem 0.4rem;
                font-size: 0.75rem;
            }
        }

        /* Landscape phone optimization */
        @media (max-width: 768px) and (orientation: landscape) {
            .main-content {
                padding-top: 65px;
            }
            .mobile-search-bar {
                margin-top: 55px;
                padding: 5px 15px;
            }
            
        }
    </style>
</head>
<body>
<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div>
        <div class="sidebar-header px-3 mb-3">
            <div class="d-flex align-items-center">
                <div class="rounded-circle overflow-hidden me-3" style="width: 45px; height: 45px;">
                    <img src="http://127.0.0.1:8000/images/img1.png" alt="Logo" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div>
                    <h5 class="mb-0">Luxury Gems</h5>
                    <small>Super Admin Panel</small>
                </div>
            </div>
        </div>

        <div class="sidebar-menu px-2">
                         <ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}" href="{{ route('superadmin.dashboard') }}">
    <i class="bi bi-house"></i><span>Dashboard</span></a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('superadmin.accounts*') ? 'active' : '' }}"    href="{{ route('superadmin.accounts') }}">
    <i class="bi bi-person"></i><span>Accounts</span></a></li>
    <li class="nav-item"> <a class="nav-link {{ request()->routeIs('superadmin.inventory*') ? 'active' : '' }}"    href="{{ route('superadmin.inventory.index') }}">
    <i class="bi bi-box"></i><span>Inventory</span></a></li>
    <li class="nav-item"> <a class="nav-link {{ request()->routeIs('superadmin.sales*') ? 'active' : '' }}"     href="{{ route('superadmin.sales') }}">
    <i class="bi bi-cart"></i><span>Sales</span></a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('superadmin.products*') ? 'active' : '' }}" href="{{ route('superadmin.products.index') }}">
    <i class="bi bi-bag-plus me-2"></i><span>Products</span></a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('superadmin.users*') ? 'active' : '' }}"  href="{{ route('superadmin.users.index') }}">
    <i class="bi bi-people me-2"></i><span>User Management</span> </a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('superadmin.analytics*') ? 'active' : '' }}" href="{{ route('superadmin.analytics') }}">
    <i class="bi bi-bar-chart-line me-2"></i><span>Analytics</span></a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('superadmin.settings*') ? 'active' : '' }}" href="{{ route('superadmin.settings.index') }}">
    <i class="bi bi-gear me-2"></i><span>Settings</span></a></li>
</ul>
        </div>
    </div>
    <div class="px-0 mb-0.5 mt-auto">
        <div class="sidebar-divider my-2"></div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-secondary fw-semibold" href="http://127.0.0.1:8000/login">
                    <i class="bi bi-box-arrow-right me-3"></i><span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Mobile Topbar -->
<div class="mobile-topbar d-flex align-items-center justify-content-between px-3 d-md-none">
    <button id="mobileSidebarToggle" class="btn btn-sm" style="background:none; color:white;">
        <i class="bi bi-list fs-3"></i>
    </button>
    <h5 class="mb-0 text-white">Accounts</h5>
    <div></div>
</div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4 d-none d-md-flex" id="topbar">
    <div class="d-flex align-items-center">
        <h4 class="mb-0 text-white">Accounts Management(Super Admin)</h4>
    </div>
    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <!-- Search Box -->
       <form action="{{ route('superadmin.vendors.index') }}" method="GET">

    <input type="text" 
           name="search" 
           class="form-control form-control-sm text-white border-0"
           placeholder="Search"
           value="{{ request('search') }}" 
           style="min-width: 150px; background-color: #070c17ff;">
    
</form>

      <!-- Notification Bell -->
<div class="topbar-icon position-relative me-3" style="cursor:pointer;" id="notificationBell">
    <!-- Icon color set to white, background removed -->
    <i class="bi bi-bell fs-4 text-white" style="background:none;"></i>
    @if($unreadCount > 0)
        <span class="position-absolute top-0 start-100 translate-middle d-flex justify-content-center align-items-center rounded-circle notification-badge" 
              style="background:#FFD700; color:#000; width:14px; height:14px; font-size:10px; border:none; padding:0;">
            {{ $unreadCount }}
        </span>
    @endif
</div>

<!-- Notification Dropdown -->
<div class="notification-panel shadow rounded" id="notificationDropdown" style="display:none; position:absolute; right:20px; top:60px; width:350px; max-height:400px; overflow-y:auto; background:#fff; z-index:1000;">
    <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
        <!-- Topic in Yellow Bold -->
        <h6 class="mb-0 fw-bold" style="color:#FFD700;">Vendor Notifications</h6>
        @if($unreadCount > 0)
            <button class="btn btn-sm btn-outline-primary" id="markAllRead">Mark all read</button>
        @endif
    </div>
    <div id="notificationItems">
        @forelse($vendorNotifications as $notification)
            <a href="#" class="dropdown-item {{ $notification->is_read ? '' : 'fw-bold' }}" style="color:#000;">
                {{ $notification->message }}
                <small class="text-muted d-block">{{ $notification->created_at->diffForHumans() }}</small>
            </a>
        @empty
            <span class="dropdown-item text-muted">No notifications</span>
        @endforelse
    </div>
</div>

 <!-- User Dropdown -->
<div class="dropdown d-mobile-none">
    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
        <div class="d-flex justify-content-center align-items-center rounded-circle" 
             style="width:35px; height:35px; background-color:#070c17ff; color: #ffc107; margin-right:8px;">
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
    </form>        </div>
    </div>
</div>

<!-- Mobile Search Bar -->
<div class="mobile-search-bar d-block d-md-none" style="background:#000;">
    <form action="{{ route('superadmin.vendors.index') }}" method="GET">
        <input type="text" class="form-control form-control-sm" name="search" value="{{ $search ?? '' }}" placeholder="Search vendors..." style="background-color:#1a1a1a; border:1px solid #444; color: white;">
    </form>
</div>

<!-- Main Content -->
<main class="main-content">
    <div class="container-fluid">
        <!-- Inventory Header -->
        <div class="inventory-header rounded" style="background-color: #000; color: #fff;">
            <div class="d-flex justify-content-start align-items-center flex-wrap gap-3">
                <!-- Customers Button -->
                <a href="{{ route('superadmin.accounts') }}">
                    <button class="header-btn">
                        <i class="bi bi-person-fill"></i> Customers
                    </button>
                </a>

                <!-- Vendors Button -->
                <a href="{{ route('superadmin.vendors.index') }}">
                    <button class="header-btn active">
                        <i class="bi bi-building me-1"></i> Vendors
                    </button>
                </a>

                <!-- Staff Button -->
                <a href="{{ route('superadmin.staff.index') }}">
                    <button class="header-btn">
                        <i class="bi bi-people me-1"></i> Staff
                    </button>
                </a>
            </div>

            <!-- Horizontal Line Divider -->
            <div style="border-top: 1px solid #444; padding: 3px 10px;"></div>

            <!-- Vendor Accounts Section -->
            <div class="section-controls d-flex justify-content-between align-items-center gap-3 mt-4" style="max-width: 100%;">
                <!-- Section Title -->
                <h5 class="text-white mb-0">Vendor Accounts</h5>

                <div class="controls-group d-flex align-items-center" style="gap: 5px;">
                    <!-- Search Bar -->
                    <div style="position: relative; width: 200px; padding: 2px; border-radius: 2px;">
                        <i class="bi bi-search" style="position: absolute; left: 8px; top: 50%; transform: translateY(-50%); color: white; pointer-events: none;"></i>
                        <form action="{{ route('superadmin.vendors.index') }}" method="GET">
                            <input type="text" class="form-control form-control-sm text-white d-none d-md-block" name="search" value="{{ $search ?? '' }}" placeholder="Search vendors..." style="min-width: 150px; padding-left: 28px; background-color:#000; border: 1px solid #444;">
                        </form>
                    </div>

                   <!-- Filter Button -->
<div class="dropdown mb-3">
    <button class="btn d-flex align-items-center justify-content-center dropdown-toggle" 
            type="button" id="filterDropdown" 
            data-bs-toggle="dropdown" aria-expanded="false"
            style="background-color:#000; color:#fff; border:1px solid #444; padding:7px; border-radius:7px;">
        <i class="bi bi-funnel"></i> Filter
    </button>

    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="filterDropdown">
        <li>
            <a class="dropdown-item {{ $filter === 'recent_orders' ? 'active' : '' }}" 
               href="{{ route('superadmin.vendors.index', ['filter' => 'recent_orders', 'search' => $search]) }}">
                Recent Orders
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ $filter === 'items_supplied' ? 'active' : '' }}" 
               href="{{ route('superadmin.vendors.index', ['filter' => 'items_supplied', 'search' => $search]) }}">
                Items Supplied
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ !$filter ? 'active' : '' }}" 
               href="{{ route('superadmin.vendors.index', ['search' => $search]) }}">
                All Vendors
            </a>
        </li>
    </ul>
</div>


                    <!-- Add Vendor Button -->
                    <button class="btn d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addvendorModal" style="background-color: #ffc107; color: #000; border: none; padding: 7px 12px; border-radius: 7px; white-space: nowrap;">
                        <i class="bi bi-plus ms-1"></i>
                        <span class="d-none d-sm-inline">Add Vendor</span>
                        <span class="d-inline d-sm-none">Add</span>
                    </button>
                </div>
            </div>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="alert alert-success mt-3" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger mt-3" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Table -->
            <div class="table-responsive mt-3">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Vendor</th>
                            <th>Contact Person</th>
                            <th class="d-none d-md-table-cell">Contact Info</th>
                            <th class="d-none d-md-table-cell">Items Supplied</th>
                            <th>Last Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendors as $vendor)
                            <tr>
                                <td>
                                    <div class="customer-info">
                                        <div class="customer-avatar" style="background-color: white; color: #0d6efd; display: flex; align-items: center; justify-content: center; border-radius: 50%; width: 40px; height: 40px;">
                                            <i class="bi bi-building"></i>
                                        </div>
                                        <div style="margin-left: 10px;">
                                            <div class="customer-name">{{ $vendor->name }}</div>
                                            <div class="customer-sub">Vendor # {{ $vendor->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $vendor->contact_person }}</td>
                                <td class="contact-info">
                                    <div><i class="bi bi-envelope"></i> {{ $vendor->email }}</div>
                                    <div><i class="bi bi-telephone"></i> {{ $vendor->phone ?? 'N/A' }}</div>
                                </td>
                                <td class="d-none d-md-table-cell">{{ $vendor->items_supplied ?? 0 }}</td>
                                <td>{{ $vendor->last_order ? \Carbon\Carbon::parse($vendor->last_order)->format('Y-m-d') : 'N/A' }}</td>
                                <td>
                                    <button class="action-btn action-edit" data-bs-toggle="modal" data-bs-target="#editVendorModal"
                                            data-id="{{ $vendor->id }}"
                                            data-name="{{ $vendor->name }}"
                                            data-contact_person="{{ $vendor->contact_person }}"
                                            data-email="{{ $vendor->email }}"
                                            data-phone="{{ $vendor->phone ?? '' }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('superadmin.vendors.destroy', $vendor->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this vendor?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No vendors found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

          <!-- Footer -->
<div class="pagination-container d-flex justify-content-between align-items-center flex-wrap mt-3">
    <div class="footer-text">
        Showing {{ $vendors->lastItem() }} of {{ $vendors->total() }} vendors
    </div>
    <nav>
        <ul class="pagination">
            <!-- Previous button -->
            <li class="page-item {{ $vendors->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $vendors->previousPageUrl() }}&search={{ request('search') }}&filter={{ request('filter') }}" tabindex="-1">Previous</a>
            </li>

            <!-- Page numbers -->
            @for ($i = 1; $i <= $vendors->lastPage(); $i++)
                <li class="page-item {{ $vendors->currentPage() == $i ? 'active' : '' }}">
                    <a class="page-link" href="{{ $vendors->url($i) }}&search={{ request('search') }}&filter={{ request('filter') }}">
                        {{ $i }}
                    </a>
                </li>
            @endfor

            <!-- Next button -->
            <li class="page-item {{ $vendors->currentPage() == $vendors->lastPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $vendors->nextPageUrl() }}&search={{ request('search') }}&filter={{ request('filter') }}">Next</a>
            </li>
        </ul>
    </nav>
</div>

        </div>
    </div>
</main>

<!-- Add Vendor Modal -->
<div class="modal fade" id="addvendorModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
            <!-- Header -->
            <div class="modal-header" style="border: none;">
                <h5 class="modal-title">Add New Vendor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <form id="vendorForm" method="POST" action="{{ route('superadmin.vendors.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label" style="color:#ccc;">Vendor Name</label>
                        <input type="text" class="form-control form-control-sm custom-input" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="contact_person" class="form-label" style="color:#ccc;">Contact Person</label>
                        <input type="text" class="form-control form-control-sm custom-input" id="contact_person" name="contact_person" value="{{ old('contact_person') }}" required>
                        @error('contact_person')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label" style="color:#ccc;">Email Address</label>
                        <input type="email" class="form-control form-control-sm custom-input" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label" style="color:#ccc;">Phone Number</label>
                        <input type="text" class="form-control form-control-sm custom-input" id="phone" name="phone" value="{{ old('phone') }}">
                        @error('phone')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="modal-footer" style="border: none;">
                <button type="button" class="btn" data-bs-dismiss="modal" style="background-color:#1a2035; color:white; border:1px solid #444;">Cancel</button>
                <button type="submit" form="vendorForm" class="btn" style="background-color:#ffc107; color:black;">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Vendor Modal -->
<div class="modal fade" id="editVendorModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
            <!-- Header -->
            <div class="modal-header" style="border: none;">
                <h5 class="modal-title">Edit Vendor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <form id="editVendorForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="edit_vendor_id">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label" style="color:#ccc;">Vendor Name</label>
                        <input type="text" class="form-control form-control-sm custom-input" id="edit_name" name="name" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_contact_person" class="form-label" style="color:#ccc;">Contact Person</label>
                        <input type="text" class="form-control form-control-sm custom-input" id="edit_contact_person" name="contact_person" required>
                        @error('contact_person')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_email" class="form-label" style="color:#ccc;">Email Address</label>
                        <input type="email" class="form-control form-control-sm custom-input" id="edit_email" name="email" required>
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edit_phone" class="form-label" style="color:#ccc;">Phone Number</label>
                        <input type="text" class="form-control form-control-sm custom-input" id="edit_phone" name="phone">
                        @error('phone')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="modal-footer" style="border: none;">
                <button type="button" class="btn" data-bs-dismiss="modal" style="background-color:#1a2035; color:white; border:1px solid #444;">Cancel</button>
                <button type="submit" form="editVendorForm" class="btn" style="background-color:#ffc107; color:black;">Update</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Mobile sidebar toggle functionality
    document.getElementById('mobileSidebarToggle').addEventListener('click', function() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        sidebar.classList.toggle('active');

        if (sidebar.classList.contains('active')) {
            overlay.style.display = 'block';
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        } else {
            overlay.style.display = 'none';
            overlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });

    // Close sidebar when overlay is clicked
    document.getElementById('sidebarOverlay').addEventListener('click', function() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.remove('active');
        this.style.display = 'none';
        this.classList.remove('active');
        document.body.style.overflow = 'auto';
    });

    // Header button toggle functionality
    document.querySelectorAll('.header-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            document.querySelectorAll('.header-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });

    // Close sidebar on window resize if desktop view
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768) {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.remove('active');
            overlay.style.display = 'none';
            overlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });

    // Handle modal on mobile devices
    document.getElementById('addvendorModal').addEventListener('show.bs.modal', function() {
        document.body.style.paddingRight = '0px';
    });

    document.getElementById('editVendorModal').addEventListener('show.bs.modal', function(event) {
        document.body.style.paddingRight = '0px';
        const button = event.relatedTarget; // Button that triggered the modal
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const contact_person = button.getAttribute('data-contact_person');
        const email = button.getAttribute('data-email');
        const phone = button.getAttribute('data-phone');

        // Update the form action and input values
        const form = document.getElementById('editVendorForm');
        form.action = `{{ route('superadmin.vendors.update', ':id') }}`.replace(':id', id);
        document.getElementById('edit_vendor_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_contact_person').value = contact_person;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_phone').value = phone;
    });

    // Prevent dropdown from closing the sidebar on mobile
    document.querySelectorAll('.dropdown-toggle').forEach(dropdown => {
        dropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });

    // Optional: Initialize Bootstrap tooltips
    if (window.bootstrap) {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Initial state on page load
    document.addEventListener('DOMContentLoaded', function() {
        if (window.innerWidth < 768) {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.remove('active');
            overlay.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });

    const bell = document.getElementById('notificationBell');
const dropdown = document.getElementById('notificationDropdown');
const markAllReadBtn = document.getElementById('markAllRead');

// Toggle the floating panel
bell.addEventListener('click', function(e) {
    e.stopPropagation();
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
});

// Mark all notifications as read
if (markAllReadBtn) {
    markAllReadBtn.addEventListener('click', function(e) {
        e.preventDefault();
        fetch("{{ route('superadmin.superadmin.notifications.markRead') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const badge = bell.querySelector('.notification-badge');
                if (badge) badge.remove();

                document.querySelectorAll('#notificationItems .fw-bold').forEach(el => el.classList.remove('fw-bold'));
                markAllReadBtn.remove();
            }
        });
    });
}

// Close panel when clicking outside
document.addEventListener('click', function(e) {
    if (!bell.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.style.display = 'none';
    }
});
</script>
</body>
</html>