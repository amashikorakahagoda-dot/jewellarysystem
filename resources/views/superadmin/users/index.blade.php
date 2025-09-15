<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - Super Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">  
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <meta name="csrf-token" content="{{ csrf_token() }}">

   <style>
    :root {
        --sidebar-width: 240px;
        --sidebar-width-collapsed: 70px;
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
        overflow-y: auto;
    }

    .sidebar.collapsed {
        width: var(--sidebar-width-collapsed);
    }

    .sidebar.collapsed .sidebar-header h5,
    .sidebar.collapsed .sidebar-header small,
    .sidebar.collapsed .nav-link span {
        display: none;
    }

    .sidebar.collapsed .sidebar-header {
        padding: 0;
        display: flex;
        justify-content: center;
    }

    .sidebar.collapsed .nav-link {
        text-align: center;
        padding: 12px 5px;
    }

    .sidebar.collapsed .nav-link i {
        margin-right: 0;
    }

    .sidebar-header {
        padding: 0 10px 10px;
        border-bottom: 1px solid #070c17ff;
        margin-bottom: 15px;
        position: relative;
        transition: all 0.3s ease;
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
        white-space: nowrap;
    }

    .sidebar-menu .nav-link:hover,
    .sidebar-menu .nav-link.active {
        color: var(--accent);
        background-color:#070c17ff;
        border-left: 3px solid var(--accent);
    }

    .sidebar-menu .nav-link i { 
        margin-right: 12px; 
        font-size: 1.1rem; 
        width: 24px; 
        text-align: center; 
        transition: margin 0.3s ease;
    }

    .sidebar-divider { border-top: 2px solid #333; margin: 15px 0; padding:0px; }

    .sidebar-logout .nav-link { color: #070c17ff; transition: all 0.3s; }
    .sidebar-logout .nav-link:hover { color: #adb5bd; background-color: rgba(255, 255, 255, 0.05); }

    /* Mobile sidebar overlay */
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.7);
        z-index: 999;
    }

    /* Topbar */
    .topbar {
        height: var(--topbar-height);
        position: fixed;
        top: 0;
        right: 0;
        left: var(--sidebar-width);
        background-color: var(--sidebar-bg);
        z-index: 999;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        padding: 0 20px;
        border-bottom: 1px solid #222;
        transition: all 0.3s ease;
    }

    .topbar.expanded {
        left: 0;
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

    /* Main content */
    .main-content {
        margin-left: var(--sidebar-width);
        padding: 90px 20px 20px;
        min-height: 100vh;
        transition: all 0.3s ease;
    }

    .main-content.expanded {
        margin-left: 0;
    }

    /* Card */
    .card {
        background-color: var(--card-bg, #1e1e2f);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .stat-card { transition: transform 0.3s; }
    .stat-card:hover { transform: translateY(-5px); }

    .stat-card .card-body { display: flex; align-items: center; gap: 15px; padding: 18px; }
    .stat-label { font-size: 0.85rem; color: #aaa; margin-bottom: 5px; }
    .stat-value { font-size: 1.6rem; font-weight: 700; color: var(--text-color, #fff); }
    .stat-icon { font-size: 1.4rem; display: flex; align-items: center; justify-content: center; width: 50px; height: 50px; border-radius: 50%; }

    .sidebar-toggle { background: none; border: none; color: white; font-size: 1.5rem; margin-right: 15px; display: none; }
    .time-btn { padding: 5px 12px; margin-left: 5px; border: none; border-radius: 5px; background-color: #333; color: #fff; cursor: pointer; }
    .time-btn.active { background-color: purple; }

    /* Table */
    .table>:not(caption)>*>* {
        padding: .10rem .5rem;
        color: var(--bs-table-color-state, var(--bs-table-color-type, var(--bs-table-color)));
        background-color: #000;
        border-bottom-width: var(--bs-border-width);
        box-shadow: inset 0 0 0 9999px var(--bs-table-bg-state, var(--bs-table-bg-type, var(--bs-table-accent-bg)));
    }
      
        /* Remove border for the last row */
    .table tbody tr:last-child td {
        border-bottom: none !important;
    }
    .custom-table {
        background-color: #000 !important;
        color: #fff !important;
    }

    .custom-table th,
    .custom-table td {
        background-color: #000 !important;
        border-color: #333 !important;
    }

    .custom-table th { color: #6f6f6fff !important; }

    .custom-table td.monthly-revenue { color: gray !important; }

    /* Growth */
    .custom-table td.growth-positive { color: #28a745 !important; font-weight: 500; }
    .custom-table td.growth-negative { color: #dc3545 !important; font-weight: 500; }

    /* Status */
    .custom-table td .status-on-target {
        color: green !important;
        background-color: rgba(0,128,0,0.1) !important;
        padding: 2px 6px; border-radius: 4px;
    }

    .custom-table td .status-below-target {
        color: red !important;
        background-color: rgba(255,0,0,0.1) !important;
        padding: 2px 6px; border-radius: 4px;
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
  background-color: #333333ff; /* white background */
  color: #fbbf24;          /* purple letters */
  display: flex;
  justify-content: center;
  align-items: center;
  font-weight: bold;
}

.customer-name {
  color: #fff; /* white text */
  font-weight: 500;
}

.customer-sub {
  color: #888; /* gray text */
  font-size: 0.85rem;
}
    .table {
    border-collapse: separate !important;
    border-spacing: 0 10px; /* vertical gap 10px */
    }

    .user-icon {
    display: inline-block;
    width: 28px;
    height: 28px;
    line-height: 28px;
    text-align: center;
    border-radius: 50%;
    font-weight: bold;
    margin-right: 8px;
    font-size: 0.85rem;
    }

   .table tbody tr {
    border-radius: 8px;
    }
    .item-icon-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: #fff; 
        margin-right: 8px;
    }

    .item-icon-wrapper i {
        color: purple; 
        font-size: 16px;
    }
    
    .status-active {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background-color: #198754;   /* Bootstrap Green */
    color: #d1e7dd;              /* Light Green text */
    padding: 3px 8px;
    border-radius: 5px;
    font-weight: 500;
}

/* Inactive (Light Red text + Red background) */
.status-inactive {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background-color: #dc3545;   /* Bootstrap Red */
    color: #f8d7da;              /* Light Red text */
    padding: 3px 8px;
    border-radius: 5px;
    font-weight: 500;
}
    /* Make 'Low' buttons smaller */
    .btn-low {
        font-size: 12px;
        padding: 2px 8px;
        border-radius: 6px;
    }

    Buttons
    .btn-yellow { background-color: #fbbf24; color: #000; }
    .text-purple { color: purple !important; }

    /* Pagination */
    .footer-text {
    color: #333 !important;}
    .pagination-container { display: flex; align-items: center; justify-content: space-between; color: #545454ff; margin: 1rem 0; flex-wrap: wrap; }
    .pagination-container p { margin: 0; font-weight: 500; }
    .pagination .page-link { background-color: #000; color: #fff; border: 1px solid #2a2a2a; transition: all 0.2s; }
    .pagination .page-link:hover { background-color: #ffc107; color: #1a1a1a; }
    .pagination .page-item + .page-item { margin-left: 0.25rem; }

    /* Responsive adjustments */
    .revenue-alerts-container { display: flex; gap: 20px; margin-bottom: 20px; }
    .revenue-chart-container { flex: 1; min-width: 0; }
    .alerts-container { width: 320px; flex-shrink: 0; }

    /* Mobile specific styles */
    .mobile-search {
        display: none;
        width: 100%;
        padding: 10px 15px;
        background-color: var(--topbar-bg);
        position: fixed;
        top: var(--topbar-height);
        left: 0;
        z-index: 998;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    .mobile-search input {
        width: 100% !important;
    }
  
        .card-dark {
            background-color: #000000ff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .role-section h6 {
            margin-bottom: 10px;
        }
        .role-permission {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .role-permission button {
            background-color: #1c2233;
            color: #fff;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .role-permission button.disabled {
            opacity: 0.5;
        }
        .recent-activity li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 8px;
            /* background-color: #000000ff; */
        }
        .recent-activity li i {
            font-size: 1.2rem;
        }
        .recent-activity li span.name {
            color: #fbbf24;
        }
        .view-all {
            background-color: #1c2233;
            border: none;
            color: #fff;
            padding: 8px 16px;
            border-radius: 6px;
            width: 100%;
            margin-top: 10px;
        }
        .flex-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        @media(max-width: 768px) {
            .flex-container {
                flex-direction: column;
            }
        }

        
    /* Responsive breakpoints */
    @media (max-width: 1200px) {
        .revenue-alerts-container { flex-direction: column; }
        .alerts-container { width: 100%; }
    }

    @media (max-width: 992px) {
        .sidebar {
            transform: translateX(-100%);
        }
        
        .sidebar.mobile-open {
            transform: translateX(0);
        }
        
        .topbar,
        .main-content {
            left: 0;
            margin-left: 0;
        }
        
        .sidebar-toggle {
            display: block;
        }
        
        .topbar .d-mobile-none {
            display: none !important;
        }
        
        .mobile-search {
            display: block;
        }
    }

    @media (max-width: 768px) {
        .stat-card .card-body {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }
        
        .stat-icon {
            margin-bottom: 5px;
        }
        
        .admin-info {
            flex-direction: column;
            text-align: center;
            align-items: flex-start !important;
        }
        
        .admin-avatar {
            margin-bottom: 5px;
        }
        
        .pagination-container {
            flex-direction: column;
            gap: 15px;
            align-items: center;
        }
        
        .table-responsive {
            overflow-x: auto;
            width: 100%;
        }
        
        .topbar h4 {
            font-size: 1.1rem;
        }
    }

    @media (max-width: 576px) {
        .main-content {
            padding: 90px 15px 15px;
        }
        
        .stat-value {
            font-size: 1.4rem;
        }
        
        .time-btn {
            padding: 4px 8px;
            font-size: 0.9rem;
            margin-left: 3px;
        }
        
        .topbar {
            padding: 0 15px;
        }
        
        .topbar-icon {
            width: 35px;
            height: 35px;
            margin-left: 10px;
        }
    }

     .role-permission button {
        display: flex;
        align-items: center;
        gap: 8px; 
        padding: 8px 12px;
        margin-bottom: 6px;
        font-size: 0.95rem;
        border: none;
        border-radius: 5px;
        background-color: #1f2937; /* dark button background */
        color: #fff;
        width: 50%; /* buttons full width */
        text-align: left;
        cursor: pointer;
    }

    .role-permission button i {
        font-size: 1.1rem;
    }

    .role-permission button.disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .role-section {
        padding: 20px;
        background-color: #010101ff;
        border-radius: 10px;
    }
    .form-control::placeholder {
    color: #ffffff;
    opacity: 1; /* Ensures full opacity in all browsers */
}
/* Mobile adjustments */
@media (max-width: 992px) {
    /* Sidebar hidden by default */
    .sidebar {
        transform: translateX(-100%);
        position: fixed;
        z-index: 1001;
    }

    .sidebar.mobile-open {
        transform: translateX(0);
        transition: transform 0.3s ease;
    }

    .sidebar-toggle {
        display: block;
        cursor: pointer;
    }

    .topbar {
        left: 0 !important;
        width: 100%;
        padding: 0 15px;
    }

    .main-content {
        margin-left: 0 !important;
        transition: margin-left 0.3s ease;
    }

    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0,0,0,0.6);
        z-index: 1000;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .sidebar-overlay.active {
        display: block;
        opacity: 1;
    }
}

@media (max-width: 768px) {
    .stat-card .card-body {
        flex-direction: column;
        text-align: center;
    }

    .stat-icon {
        margin-bottom: 5px;
    }

    .admin-info {
        flex-direction: column;
        text-align: center;
        align-items: flex-start !important;
    }

    .pagination-container {
        flex-direction: column;
        gap: 10px;
        align-items: center;
    }

    .table-responsive {
        overflow-x: auto;
        width: 100%;
    }

    .topbar h4 {
        font-size: 1.1rem;
    }
}

@media (max-width: 576px) {
    .main-content {
        padding: 90px 10px 10px;
    }

    .topbar {
        height: 60px;
    }

    .topbar-icon {
        width: 35px;
        height: 35px;
        margin-left: 10px;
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

<!-- Mobile Search -->
<div class="mobile-search">
    <input type="text" class="search-input form-control form-control-sm text-white border-0" 
           placeholder="Search users..." 
           aria-label="Search users"
           style="background-color: #070c17ff;">
</div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4" id="topbar">
    <button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
    <div class="d-flex align-items-center">
        <h4 class="mb-0 text-white">User Management</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
      <!-- Search Box -->
<form class="d-flex w-100 w-md-auto d-mobile-none">
    <input type="text" class="search-input form-control form-control-sm ms-4" 
           placeholder="Search users..." 
           aria-label="Search users"
           style="background-color: #070c17ff; color: #fff; border: 1px solid #333; padding: 5px; border-radius: 5px; width: 200px;">
</form>
<!-- Notification Icon -->
<div class="topbar-icon position-relative" id="notificationBell" style="cursor: pointer;">
    <i class="bi bi-bell fs-5 text-white"></i>
    <span class="notification-badge d-inline-block rounded-circle text-white bg-warning"
          style="min-width: 18px; height: 18px; font-size: 12px; line-height: 18px; text-align: center; position: absolute; top: -5px; right: -5px; display: none;">
        0
    </span>
</div>

<!-- Notification Dropdown -->
<div class="notification-dropdown position-absolute bg-white rounded shadow" 
     id="notificationDropdown" 
     style="right: 0; top: 30px; width: 300px; display: none; max-height: 400px; overflow-y: auto; z-index: 999;">
    <ul class="list-group list-group-flush" id="notificationList">
        <!-- Notifications will be injected here -->
    </ul>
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
    </form>
</div>
    </div>
</div>

<!-- Main Content -->
<main class="main-content mt-5 mt-md-0">
    <div class="container-fluid">
        <!-- Inventory Header -->
        <div class="inventory-header rounded" style="background-color: #000; color: #fff;">

            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h1 class="inventory-title text-white ps-4">System Users</h1>
                    <p class="inventory-subtitle ps-4">Manage user accounts and permissions</p>

                </div>
                <!-- All buttons in one line -->
                <div class="inventory-buttons d-flex gap-2">
                <div class="d-flex gap-2 mb-3">
                
                <!-- Add users-->
                <button class="btn btn-warning d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addItemModal">
                <i class="bi bi-person-plus me-1"></i> Add New Users
                </button>          
              </div>
              <!--Add usersModal-->
               <div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
               <div class="modal-dialog modal-dialog-centered">
               <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
               <div class="modal-header border-0">
               <h5 class="modal-title">Add New Users</h5>
               <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
               </div>
    <!-- Modal Body -->
<div class="modal-body">
  <form id="addUserForm">
    <!-- Full Name -->
    <div class="mb-3">
      <label for="userName" class="form-label">Full Name</label>
      <input type="text" class="form-control" id="userName" placeholder="" required
             style="background-color: #151c29ff; color: #fff; border: 1px solid #333;">
    </div>

   <!-- Email -->
    <div class="mb-3">
      <label for="userEmail" class="form-label">Email Address</label>
      <input type="email" class="form-control" id="userEmail" placeholder="" required
             style="background-color: #151c29ff; color: #fff; border: 1px solid #333;">
    </div>

    <div class="row">
      <!-- Role -->
      <div class="col-md-6 mb-3">
        <label for="userRole" class="form-label">Role</label>
        <select class="form-select" id="userRole" required
                style="background-color: #151c29ff; color: #fff; border: 1px solid #333;">
          <option value="">Select Role</option>
          <option value="Admin">Admin</option>
          <option value="Inventory Manager">Inventory Manager</option>
          <option value="Super Admin">Super Admin</option>
          <option value="Sales Associate">Sales Associate</option>
        </select>
      </div>


     <!-- Store -->
      <div class="col-md-6 mb-3">
        <label for="userStore" class="form-label">Store</label>
        <select class="form-select" id="userStore" required
                style="background-color: #151c29ff; color: #fff; border: 1px solid #333;">
          <option value="">Select Store</option>
          <option value="Colombo">Colombo</option>
          <option value="Kandy">Kandy</option>
          <option value="Galle">Galle</option>
          <option value="Kurunagala">Kurunagala</option>
           <option value="Online Store">Online Store</option>
            <option value="All Locations">All Locations</option>
        </select>
      </div>
    </div>


   <!-- Temporary Password -->
    <div class="mb-3">
      <label for="tempPassword" class="form-label">Temporary Password</label>
      <input type="text" class="form-control" id="tempPassword" placeholder="" required
             style="background-color: #151c29ff; color: #fff; border: 1px solid #333;">
      <small class="form-text text-muted">User will be prompted to change password on first login.</small>
    </div>

     <!-- Permissions -->
    <div class="mb-3">
      <label class="form-label">Permissions</label>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="Inventory Management" id="permInventory">
        <label class="form-check-label" for="permInventory">Inventory Management</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="Sales Processing" id="permSales">
        <label class="form-check-label" for="permSales">Sales Processing</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="Customer Management" id="permCustomer">
        <label class="form-check-label" for="permCustomer">Customer Management</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="Financial Report" id="permFinancial">
        <label class="form-check-label" for="permFinancial">Financial Report</label>
      </div>
    </div>
  </form>
</div>

<!-- Modal Footer -->
<div class="modal-footer border-0">
  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
  <button type="submit" class="btn btn-warning" form="addUserForm">Add User</button>
</div>


    </div>
  </div>
</div>

    </div>
</div>
<!-- Horizontal Line Divider -->
<div style="border-top: 1px solid #444; padding: 3px 10px;"></div>

<div class="d-flex align-items-center justify-content-between gap-2 mt-4" style="max-width: 800px; width: 100%;">
    <!-- Left: Search Bar + Categories -->
    <div class="d-flex align-items-center gap-2">
        <input type="text" class="search-input form-control form-control-sm ms-4" 
               placeholder="Search users..." 
               aria-label="Search users"
               style="background-color: #070c17ff; color: #fff; border: 1px solid #333; padding: 5px; border-radius: 5px; width: 200px;">
        
        <div class="dropdown d-inline-block ms-2">
            <button class="btn d-flex align-items-center dropdown-toggle" 
                    id="roleFilterBtn"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="Filter by role"
                    style="background-color: #070c17ff; color: #fff; border: 2px solid #fbbf24; padding: 7px 12px; border-radius: 7px;">
                All Roles <i class="bi bi-funnel ms-1"></i>
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item role-option" href="#" data-role="All">All Roles</a></li>
                <li><a class="dropdown-item role-option" href="#" data-role="Super Admin">Super Admin</a></li>
                <li><a class="dropdown-item role-option" href="#" data-role="Admin">Admin</a></li>
                <li><a class="dropdown-item role-option" href="#" data-role="Inventory Manager">Inventory Manager</a></li>
                <li><a class="dropdown-item role-option" href="#" data-role="Sales Associate">Sales Associate</a></li>
            </ul>
        </div>
    </div>
    <!-- Right: Item Count -->
    <div class="mb-3 text-end">
        <span class="text-secondary">6 users found</span>
    </div>
</div>
<div id="noResults" class="text-center text-secondary mt-3" style="display: none;">
    No users found matching your criteria.
</div>



<!-- Inventory Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-borderless text-white mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Store</th>
                        <th>Status</th>
                        <th>Last Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
@foreach($users as $user)
<tr>
    <td>
        <div class="customer-info">
            <div class="customer-avatar">
                @php
                    $initials = '';
                    if(!empty($user->name)) {
                        $nameParts = explode(' ', $user->name);
                        $initials = count($nameParts) >= 2 
                            ? strtoupper(($nameParts[0][0] ?? '') . ($nameParts[count($nameParts)-1][0] ?? ''))
                            : strtoupper(substr($user->name, 0, 2));
                    }
                @endphp
                {{ $initials }}
            </div>
            <div>
                <div class="customer-name">{{ $user->name ?? '' }}</div>
                <div class="customer-sub">
                    <i class="bi bi-envelope-fill me-1" style="color:#fff;"></i>
                    {{ $user->email ?? '' }}
                </div>
                </div>
        </div>
    </td>
    
    <td>
        @if($user->role == 'Super Admin')
            <i class="bi bi-shield-lock-fill me-1" style="color:#fbbf24;"></i>
            <span style="color:#fbbf24;">{{ $user->role }}</span>
        @elseif($user->role == 'Admin')
            <i class="bi bi-person-fill me-1" style="color:#0d6efd;"></i>
            <span style="color:#fff;">{{ $user->role }}</span>
        @else
            <i class="bi bi-person-fill me-1" style="color:#adb5bd;"></i>
            <span style="color:#fff;">{{ $user->role }}</span>
        @endif
    </td>
    
    <td>
        <i class="bi bi-building me-1" style="color:#2e2d2dff;"></i>
        <span style="color:#fff;">{{ $user->store }}</span>
    </td>
    
    <td>
        @if($user->status == 1)
            <span class="status-active">
                <i class="bi bi-check-lg me-1"></i> Active
            </span>
        @else
            <span class="status-inactive">
                <i class="bi bi-x-lg me-1"></i> Inactive
            </span>
        @endif
    </td>
    
    <td>{{ $user->created_at->diffForHumans() }}</td>
    
    <td class="action-icons">
    <a href="{{ route('superadmin.users.edit', $user->id) }}">
        <i class="bi bi-pencil-square text-primary" style="cursor: pointer; margin-right: 10px;"></i>
    </a>
    <i class="bi bi-key-fill text-warning" style="cursor: pointer; margin-right: 10px;"></i>
    <form action="{{ route('superadmin.users.destroy', $user->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" style="border:none; background:none; padding:0;">
        <i class="bi bi-trash-fill text-danger" style="cursor:pointer;"></i>
    </button>
</form>
</td>
</tr>
@endforeach
</tbody>
            </table>
        </div>

      <div class="container my-3 pagination-container">
    <p>
        Showing {{ $users->lastItem() }} of {{ $users->total() }} users
    </p>

    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            {{-- Previous Page Link --}}
            @if ($users->onFirstPage())
                <li class="page-item disabled"><span class="page-link">Previous</span></li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $users->previousPageUrl() }}">Previous</a>
                </li>
            @endif

            {{-- Page Numbers --}}
            @foreach ($users->links()->elements[0] as $page => $url)
                @if ($page == $users->currentPage())
                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($users->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $users->nextPageUrl() }}">Next</a>
                </li>
            @else
                <li class="page-item disabled"><span class="page-link">Next</span></li>
            @endif
        </ul>
    </nav>
</div>

    </div>
</div>
</div>

           
<div class="container py-4 ">
   <div class="row" style="display: flex; gap: 20px;">
    <!-- Role Permissions -->
    <div class="card-dark col-md-6 role-section" style="flex: 1; display: flex; flex-direction: column;">
            <h5>Role Permissions</h5>
            <hr style="border: 0; height: 2px; background-color: #444; margin: 10px 0;">

            <!-- Super Admin -->
            <h6 style="color: #fbbf24;">Super Admin</h6>
<div class="role-permission mb-3" style="display: flex; flex-wrap: wrap; gap: 10px;">
    <button style="flex: 1 1 calc(50% - 10px); display: flex; align-items: center; gap: 5px; padding: 8px;">
        <i class="bi bi-check2" style="color: #4ade80;"></i> Full System Access
    </button>
    <button style="flex: 1 1 calc(50% - 10px); display: flex; align-items: center; gap: 5px; padding: 8px;">
        <i class="bi bi-check2" style="color: #4ade80;"></i> User Management
    </button>
    <button style="flex: 1 1 calc(50% - 10px); display: flex; align-items: center; gap: 5px; padding: 8px;">
        <i class="bi bi-check2" style="color: #4ade80;"></i> Analytics
    </button>
    <button style="flex: 1 1 calc(50% - 10px); display: flex; align-items: center; gap: 5px; padding: 8px;">
        <i class="bi bi-check2" style="color: #4ade80;"></i> System Settings
    </button> 
</div>


          <!-- Admin -->
<h6 style="color: #60a5fa;">Admin</h6>
<div class="role-permission mb-3" style="display: flex; flex-wrap: wrap; gap: 10px;">
    <button style="flex: 1 1 calc(50% - 10px); display: flex; align-items: center; gap: 5px; padding: 8px;">
        <i class="bi bi-check2" style="color: #4ade80;"></i> Store Management
    </button>
    <button style="flex: 1 1 calc(50% - 10px); display: flex; align-items: center; gap: 5px; padding: 8px;">
        <i class="bi bi-check2" style="color: #4ade80;"></i> Inventory Control
    </button>
    <button style="flex: 1 1 calc(50% - 10px); display: flex; align-items: center; gap: 5px; padding: 8px;">
        <i class="bi bi-check2" style="color: #4ade80;"></i> Sales Data
    </button>
    <button class="disabled" style="flex: 1 1 calc(50% - 10px); display: flex; align-items: center; gap: 5px; padding: 8px;">
        <i class="bi bi-x-lg" style="color: #f87171;"></i> System Settings
    </button>
</div>

<!-- Sales Associate -->
<h6 style="color: #383939ff; margin-top: 20px;">Sales Associate</h6>
<div class="role-permission" style="display: flex; flex-wrap: wrap; gap: 10px;">
    <button style="flex: 1 1 calc(50% - 10px); display: flex; align-items: center; gap: 5px; padding: 8px;">
        <i class="bi bi-check2" style="color: #4ade80;"></i> Sales Processing
    </button>
    <button style="flex: 1 1 calc(50% - 10px); display: flex; align-items: center; gap: 5px; padding: 8px;">
        <i class="bi bi-check2" style="color: #4ade80;"></i> Customer Data
    </button>
    <button class="disabled" style="flex: 1 1 calc(50% - 10px); display: flex; align-items: center; gap: 5px; padding: 8px;">
        <i class="bi bi-x-lg" style="color: #f87171;"></i> Inventory Control
    </button>
    <button class="disabled" style="flex: 1 1 calc(50% - 10px); display: flex; align-items: center; gap: 5px; padding: 8px;">
        <i class="bi bi-x-lg" style="color: #f87171;"></i> Financial Reports
    </button>
</div>
</div>
<div class="card-dark col-md-5">
    <h5>Recent Activities</h5>
    <!-- Horizontal Line -->
    <hr style="border: 0; height: 2px; background-color: #444; margin: 15px 0;">

    <ul class="list-unstyled recent-activity mt-3" style="padding: 0;">
        @forelse($recentActivities as $activity)
            <li style="margin-bottom: 15px; display: flex; align-items: flex-start; gap: 10px;">
                <!-- Icon circle -->
                <span style="background-color: {{ $activity->color ?? '#3b82f6' }};
                             width: 36px; height: 36px;
                             display: inline-flex; align-items: center; justify-content: center;
                             border-radius: 50%;">
                    <i class="bi {{ $activity->icon ?? 'bi-info-circle' }}" style="font-size: 1.3rem; color: #fff;"></i>
                </span>

                <!-- Activity details -->
                <div>
                    <span style="color: #3b82f6; font-weight: 500;">
                        {{ $activity->user ? $activity->user->name : 'System' }}
                    </span>
                    <span style="color: #fff;">{{ $activity->action }}</span>

                    @if($activity->target)
                        <span style="color: #f59e0b; font-weight: 500;">{{ $activity->target }}</span>
                    @endif

                    <br>
                    <small style="color:#aaa;">
                        {{ $activity->created_at->diffForHumans() }}
                    </small>
                </div>
            </li>
        @empty
            <li style="color:#aaa; padding: 10px;">No recent activities</li>
        @endforelse
    </ul>

    <!-- View All button -->
    <a href="{{ route('superadmin.activities.all') }}"
       class="view-all"
       style="width: 100%; background-color: #1f2937; color: #fff;
              border: none; padding: 10px; border-radius: 6px;
              cursor: pointer; margin-top: 20px; font-weight: 500;
              text-align: center; text-decoration: none;">
        View All Activity
    </a>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>

    document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleBtn = document.querySelector('.sidebar-toggle');

    // Open sidebar
    toggleBtn.addEventListener('click', () => {
        sidebar.classList.add('mobile-open');
        overlay.classList.add('active');
    });

    // Close sidebar when clicking overlay
    overlay.addEventListener('click', () => {
        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('active');
    });

    // Optional: Close sidebar on window resize above breakpoint
    window.addEventListener('resize', () => {
        if (window.innerWidth > 992) {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const addUserForm = document.getElementById('addUserForm');
    const addItemModal = document.getElementById('addItemModal');

   if (addUserForm) {
        addUserForm.addEventListener('submit', function(e) {
            e.preventDefault();

           const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            // Collect form data
            const userData = {
                name: document.getElementById('userName').value.trim(),
                email: document.getElementById('userEmail').value.trim(),
                role: document.getElementById('userRole').value,
                store: document.getElementById('userStore').value,
                temp_password: document.getElementById('tempPassword').value,
                permissions: []
            };

           // Collect selected permissions
            const permissionCheckboxes = addUserForm.querySelectorAll('input[type="checkbox"]:checked');
            permissionCheckboxes.forEach(checkbox => userData.permissions.push(checkbox.value));

            // Validate required fields
            if (!userData.name || !userData.email || !userData.role || !userData.store || !userData.temp_password) {
                alert('Please fill in all required fields.');
                return;
            }

            // Prepare FormData for AJAX
            const formData = new FormData();
            formData.append('name', userData.name);
            formData.append('email', userData.email);
            formData.append('role', userData.role);
            formData.append('store', userData.store);
            formData.append('temp_password', userData.temp_password);
            userData.permissions.forEach((permission, i) => formData.append(`permissions[${i}]`, permission));
            if (csrfToken) formData.append('_token', csrfToken);

            // Send AJAX request
            fetch('{{ route('superadmin.users.store') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken || '',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
           
           .then(async response => {
                if (response.ok) return response.json().catch(() => ({ success: true }));
                const errorData = await response.json();
                throw new Error(errorData.message || 'Failed to add user');
            })
           .then(data => {
                if (data.success) {
                    addUserToTable(userData);
                    addUserForm.reset();
                    const modal = bootstrap.Modal.getInstance(addItemModal);
                    if (modal) modal.hide();
                    updateUserCount();
                    fetchRecentActivities(); // Refresh activities
                    showSuccessMessage('User added successfully!');
                } else {
                    alert('Error: ' + (data.message || 'Failed to add user'));
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error adding user: ' + err.message);
            });
        });
    }
});

// Function to dynamically add user row to table
function addUserToTable(userData) {
    const tableBody = document.querySelector('table tbody');
    const initials = userData.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();

    const roleMap = {
        'Super Admin': { icon: 'bi-shield-lock-fill', iconColor: '#fbbf24', textColor: '#fbbf24' },
        'Admin': { icon: 'bi-person-fill', iconColor: '#0d6efd', textColor: '#ffffff' },
        'Sales Associate': { icon: 'bi-person-fill', iconColor: '#6c757d', textColor: '#ffffff' },
        'Inventory Manager': { icon: 'bi-person-fill', iconColor: '#6c757d', textColor: '#ffffff' }
    };
    const roleData = roleMap[userData.role] || { icon: 'bi-person-fill', iconColor: '#adb5bd', textColor: '#ffffff' };

    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td>
            <div class="customer-info">
                <div class="customer-avatar">${initials}</div>
                <div>
                    <div class="customer-name">${userData.name}</div>
                    <div class="customer-sub">
                        <i class="bi bi-envelope-fill me-1" style="color:#fff;"></i>
                        ${userData.email}
                    </div>
                </div>
            </div>
        </td>
        <td>
            <i class="bi ${roleData.icon} me-1" style="color:${roleData.iconColor};"></i>
            <span style="color:${roleData.textColor};">${userData.role}</span>
        </td>
        <td>
            <i class="bi bi-building me-1" style="color:#2e2d2dff;"></i>
            <span style="color:#fff;">${userData.store}</span>
        </td>
        <td>
            <span class="status-active">
                <i class="bi bi-check-lg me-1"></i> Active
            </span>
        </td>
        <td>Just now</td>
        <td class="action-icons">
            <i class="bi bi-pencil-square text-primary" style="cursor: pointer; margin-right: 10px;"></i>
            <i class="bi bi-key-fill text-warning" style="cursor: pointer; margin-right: 10px;"></i>
            <i class="bi bi-trash-fill text-danger" style="cursor: pointer;"></i>
        </td>
    `;
    tableBody.appendChild(newRow);
}

// Update user count display
    function updateUserCount() {
        const userCountElement = document.querySelector('.text-secondary');
        const rows = document.querySelectorAll('table tbody tr').length;
        if (userCountElement) userCountElement.textContent = `${rows} users found`;

        const paginationInfo = document.querySelector('.pagination-container p');
        if (paginationInfo) paginationInfo.textContent = `Showing ${rows} of ${rows} users`;
    }

// Show temporary success message
function showSuccessMessage(msg) {
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alertDiv.innerHTML = `${msg}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
    document.body.appendChild(alertDiv);
    setTimeout(() => alertDiv.remove(), 3000);
}



// Handle action icons for edit, reset password, and delete
document.addEventListener('click', function(e) {
    const target = e.target;
// Edit user
        if (target.closest('.bi-pencil-square')) {
            const editUrl = target.closest('.bi-pencil-square').parentElement.href;
            window.location.href = editUrl; // Redirect to edit page (/users/edit/{id})
        }

  // Reset password
        if (target.closest('.bi-key-fill')) {
            const row = target.closest('tr');
            const email = row.querySelector('.customer-sub').textContent.trim();
            const newPassword = prompt(`Enter new temporary password for ${email}:`);
            if (newPassword) {
                fetch('{{ route('superadmin.users.reset-password') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ email: email, password: newPassword })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        fetchRecentActivities(); // Refresh activities
                    } else {
                        alert('Error: ' + (data.message || 'Failed to reset password'));
                    }
                })
                .catch(err => alert('Error: ' + err.message));
            }
        }

// Delete user
        if (target.closest('.bi-trash-fill')) {
            const row = target.closest('tr');
            const name = row.querySelector('.customer-name').textContent;
            const userId = row.querySelector('.action-icons .bi-pencil-square').parentElement.href.match(/\/edit\/(\d+)$/)[1];
            if (confirm(`Are you sure you want to delete ${name}?`)) {
                fetch(`{{ route('superadmin.users.destroy', '') }}/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        row.remove();
                        updateUserCount();
                        fetchRecentActivities(); // Refresh activities
                        alert(data.message);
                    } else {
                        alert('Error: ' + (data.message || 'Failed to delete user'));
                    }
                })
                .catch(err => alert('Error: ' + err.message));
            }
        }
    });

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

document.addEventListener("DOMContentLoaded", function() {
    const searchInputs = document.querySelectorAll(".search-input");
    const roleOptions = document.querySelectorAll(".role-option");
    const roleFilterBtn = document.getElementById("roleFilterBtn");
    const rows = document.querySelectorAll("tbody tr");
    const noResults = document.getElementById("noResults");

    let selectedRole = "All";

    // 🔍 Debounced Search Function
    const debouncedFilterUsers = debounce(filterUsers, 300);

    // Sync search inputs and trigger search
    searchInputs.forEach(input => {
        input.addEventListener("keyup", function() {
            // Sync all search inputs
            searchInputs.forEach(otherInput => {
                if (otherInput !== input) otherInput.value = input.value;
            });
            debouncedFilterUsers();
        });
    });

    // 🎭 Role Filter Function
    roleOptions.forEach(option => {
        option.addEventListener("click", function(e) {
            e.preventDefault();
            selectedRole = this.getAttribute("data-role");
            roleFilterBtn.innerHTML = `${selectedRole} <i class="bi bi-funnel ms-1"></i>`;
            filterUsers();
        });
    });

    function filterUsers() {
        const searchValue = searchInputs[0].value.toLowerCase();
        let visibleRows = 0;

        rows.forEach(row => {
            const name = row.querySelector(".customer-name").innerText.toLowerCase();
            const email = row.querySelector(".customer-sub").innerText.toLowerCase();
            const role = row.querySelector("td:nth-child(2)").innerText.trim();
            const store = row.querySelector("td:nth-child(3)").innerText.trim();
            const status = row.querySelector("td:nth-child(4)").innerText.toLowerCase();

            const matchesSearch = name.includes(searchValue) || 
                                email.includes(searchValue) || 
                                store.includes(searchValue) || 
                                status.includes(searchValue);
            const matchesRole = (selectedRole === "All" || role.includes(selectedRole));

            if (matchesSearch && matchesRole) {
                row.style.display = "";
                visibleRows++;
            } else {
                row.style.display = "none";
            }
        });

        // Show/hide no results message
        noResults.style.display = visibleRows === 0 ? "block" : "none";

        // Update user count
        updateUserCount();
    }

    // Clear search
    window.clearSearch = function() {
        searchInputs.forEach(input => input.value = '');
        selectedRole = "All";
        roleFilterBtn.innerHTML = `All Roles <i class="bi bi-funnel ms-1"></i>`;
        filterUsers();
    };

    // Update user count (existing function from your code)
    function updateUserCount() {
        const userCountElement = document.querySelector('.text-secondary');
        const rows = document.querySelectorAll('table tbody tr').length;
        if (userCountElement) userCountElement.textContent = `${rows} users found`;

        const paginationInfo = document.querySelector('.pagination-container p');
        if (paginationInfo) paginationInfo.textContent = `Showing ${rows} of ${rows} users`;
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const recentActivityList = document.getElementById("recentActivityList");

    function fetchRecentActivities() {
        fetch("{{ route('superadmin.recent.activities') }}", {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch activities');
            return response.json();
        })
        .then(data => {
            recentActivityList.innerHTML = "";

            if (data.length === 0) {
                recentActivityList.innerHTML = `<li style="color:#aaa; padding: 10px;">No recent activity</li>`;
                return;
            }

            data.forEach(activity => {
                const createdAt = new Date(activity.created_at).toLocaleString('en-US', {
                    dateStyle: 'short',
                    timeStyle: 'short'
                });
                const target = activity.target ? `<span style="color: #f59e0b; font-weight: 500;">${activity.target}</span>` : '';

                recentActivityList.innerHTML += `
                    <li style="display: flex; align-items: center; margin-bottom: 12px; gap: 10px; background-color: #1a1a1a; padding: 10px; border-radius: 8px;">
                        <span style="background-color: ${activity.color || '#3b82f6'}; width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%;">
                            <i class="bi ${activity.icon || 'bi-info-circle'}" style="font-size: 1.3rem; color: #fff;"></i>
                        </span>
                        <div>
                            <span style="color: #3b82f6; font-weight: 500;">${activity.actor}</span> 
                            <span style="color: #fff;">${activity.action}</span>
                            ${target} <br>
                            <small style="color: #6b7280;">${createdAt}</small>
                        </div>
                    </li>
                `;
            });
        })
        .catch(err => {
            console.error("Error fetching activities:", err);
            recentActivityList.innerHTML = `<li style="color:#f87171; padding: 10px;">Error loading activities</li>`;
        });
    }});
    // Initial load
    fetchRecentActivities();

// Refresh every 30 seconds
    setInterval(fetchRecentActivities, 30000);

    // Handle action icons (edit, reset password, delete)
    document.addEventListener('click', function(e) {
        const target = e.target;

     

});

function fetchRecentActivities() {
    fetch('/recent-activities/fetch') // make sure this route exists in Laravel
        .then(response => response.json())
        .then(data => {
            const list = document.getElementById('recentActivityList');
            list.innerHTML = '';
            data.forEach(activity => {
                const li = document.createElement('li');
                li.innerHTML = `
                    <span style="background-color:${activity.color || '#3b82f6'};width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:50%;">
                        <i class="bi ${activity.icon || 'bi-info-circle'}" style="color:#fff"></i>
                    </span>
                    <div>
                        <span style="color:#3b82f6;font-weight:500;">${activity.user ? activity.user.name : 'System'}</span>
                        <span style="color:#fff;">${activity.action}</span>
                        ${activity.target ? `<span style="color:#f59e0b;font-weight:500;">${activity.target}</span>` : ''}
                        <br>
                        <small style="color:#aaa;">${new Date(activity.created_at).toLocaleString()}</small>
                    </div>
                `;
                list.appendChild(li);
            });
        });
}

document.addEventListener("DOMContentLoaded", function() {

    const bell = document.getElementById('notificationBell');
    const dropdown = document.getElementById('notificationDropdown');
    const list = document.getElementById('notificationList');
    const badge = bell.querySelector('.notification-badge');

    // Toggle dropdown visibility
    bell.addEventListener('click', () => {
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    });

    // Fetch notifications from server
    async function loadNotifications() {
        try {
            const res = await fetch("{{ route('superadmin.notifications.recent') }}");
            const notifications = await res.json();

            list.innerHTML = '';
            let unreadCount = 0;

            notifications.forEach(n => {
                const li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between align-items-start';
                li.dataset.id = n.id;

                li.innerHTML = `
                    <div>
                        <div>${n.message}</div>
                        <small class="text-muted">${new Date(n.created_at).toLocaleString()}</small>
                    </div>
                    ${!n.is_read ? `<button class="btn btn-sm btn-primary mark-read-btn">Read</button>` : ''}
                `;

                list.appendChild(li);

                if (!n.is_read) unreadCount++;
            });

            updateBadge(unreadCount);

        } catch (error) {
            console.error("Failed to load notifications:", error);
        }
    }

    function updateBadge(count) {
        if (count > 0) {
            badge.style.display = 'inline-block';
            badge.textContent = count;
        } else {
            badge.style.display = 'none';
        }
    }

    // Delegate "Read" button clicks
    list.addEventListener('click', async function(e) {
        if (!e.target.classList.contains('mark-read-btn')) return;

        const li = e.target.closest('li');
        const id = li.dataset.id;

        try {
            await fetch("{{ route('superadmin.notifications.markRead') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ ids: [id] })
            });

            e.target.remove(); // Remove button
            const currentCount = parseInt(badge.textContent) || 0;
            updateBadge(currentCount - 1);

        } catch (error) {
            console.error("Failed to mark notification as read:", error);
        }
    });

    // Initial load + auto-refresh every 30 seconds
    loadNotifications();
    setInterval(loadNotifications, 30000);

});

</script>


</body>
</html>