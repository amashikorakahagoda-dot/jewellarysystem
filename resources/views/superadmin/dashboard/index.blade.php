<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - Super Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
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
        border: 1px solid var(--card-border, #2e2e3e);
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
        padding: .5rem .5rem;
        color: var(--bs-table-color-state, var(--bs-table-color-type, var(--bs-table-color)));
        background-color: #000;
        border-bottom-width: var(--bs-border-width);
        box-shadow: inset 0 0 0 9999px var(--bs-table-bg-state, var(--bs-table-bg-type, var(--bs-table-accent-bg)));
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

    .custom-table tbody tr:last-child td { border-bottom: none !important; }

    /* Monthly Revenue Column */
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
    

    /* Buttons */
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

    /* @media (max-width: 768px) {
        .stat-card .card-body {
            flex-direction: column;
            text-align: center;
            gap: 10px;
            margin-top: 10px;
        } */
        @media (max-width: 768px) {
    .stat-card {
        margin-top: 40px; /* Gap between topbar and card */
    }

    .stat-card .card-body {
        flex-direction: column;
        text-align: center;
        gap: 10px;
        margin-top: 10px;
    }
}

.revenue-alerts-container {
    display: flex;
    gap: 20px;
    margin-top: 30px;   /* Add this for top gap */
    margin-bottom: 20px;
}

@media (max-width: 1200px) {
    .revenue-alerts-container {
        flex-direction: column;
    }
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
         /* Hover effect for each notification item */
    .notification-item:hover {
        background: #3b3b3b;
    }

    /* Scrollbar styling */
    #notificationDropdown::-webkit-scrollbar {
        width: 6px;
    }
    #notificationDropdown::-webkit-scrollbar-thumb {
        background-color: #ffc107;
        border-radius: 3px;
    }
    #notificationDropdown::-webkit-scrollbar-track {
        background: #1c1c1c;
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
    <input type="text" class="form-control form-control-sm text-white border-0" 
           placeholder="Search..." 
           style="background-color: #070c17ff;">
</div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4" id="topbar">
    <button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
    <div class="d-flex align-items-center">
        <h4 class="mb-0 text-white">Super Admin Dashboard</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <!-- Search Box -->
         <form class="d-flex w-100 w-md-auto d-mobile-none">
           <!-- Desktop search -->
<input type="text" id="desktopSearch" class="form-control form-control-sm text-white border-0" 
       placeholder="Search..." style="min-width: 150px; background-color: #070c17ff;">
        </form>

    <!-- Notification Icon -->
<div class="topbar-icon position-relative" style="background: none; cursor:pointer;" id="notificationIcon">
    <i class="bi bi-bell fs-5 text-white"></i>
    @if($unreadCount > 0)
        <span class="notification-badge d-inline-block rounded-circle text-dark fw-bold" 
              style="min-width: 18px; height: 18px; background-color: #ffc107; position: absolute; 
                     top: -5px; right: -5px; font-size: 12px; line-height: 18px; text-align:center;">
            {{ $unreadCount }}
        </span>
    @endif
</div>

<!-- Notification Dropdown -->
<div id="notificationDropdown"
     class="shadow-lg"
     style="display:none; position:absolute; top:40px; right:0; background:#1c1c1c; color:#fff; width:280px;
            z-index:1000; border-radius:10px; max-height:350px; overflow-y:auto; font-family:Arial, sans-serif;">

    <div class="p-3 border-bottom" style="border-color:#333; font-weight:600; font-size:16px;">
        Notifications
    </div>

    <div id="notificationList">
        @forelse($notifications as $notification)
            <div class="px-3 py-2 mb-1 rounded notification-item" 
                 style="background:#2a2a2a; transition: background 0.3s; cursor:pointer;">
                {{ $notification->message }}
                <span class="text-muted d-block" style="font-size:12px; margin-top:3px;">
                    {{ $notification->created_at->diffForHumans() }}
                </span>
            </div>
        @empty
            <div class="px-3 py-2 text-center text-muted" style="font-size:14px;">
                No notifications found.
            </div>
        @endforelse
    </div>

    <div class="text-center p-2 border-top" style="border-color:#333;">
        <a href="javascript:void(0);" id="readMoreBtn" 
           class="text-warning fw-semibold" 
           style="text-decoration:none; display:inline-block; padding:6px 12px; border:1px solid #ffc107; 
                  border-radius:5px; transition: all 0.3s;">
            Read More
        </a>
    </div>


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
    </form>
        </div>
    </div>
</div>

<!-- Main Content -->
<main class="main-content" id="mainContent">
    <div class="container-fluid">
        <div class="row">
            <!-- Stat Cards -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-1 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper bg-primary text-white d-flex align-items-center justify-content-center rounded-circle me-3" 
                            style="width: 50px; height: 50px;">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                        <div>
                            <div class="stat-label">Today's estimated customer</div>
                            <div class="stat-value">{{ $todayCustomers }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-2 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper" 
                            style="width: 50px; height: 50px; background-color: purple; color: white; 
                                display: flex; align-items: center; justify-content: center; border-radius: 50%; margin-right: 12px;">
                            <i class="bi bi-box fs-4"></i>
                        </div>
                        <div>
                            <div class="stat-label">Inventory Items</div>
                            <div class="stat-value">{{ $totalInventoryItems }}</div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-3 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3" 
                            style="width: 50px; height: 50px; background-color: green; color: white;">
                            <i class="bi bi-cart4 fs-4"></i>
                        </div>
                        <div>
                            <div class="stat-label">Annual Revenue</div>
                            <div class="stat-value">${{ number_format($annualRevenue, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-4 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3" 
                            style="width: 50px; height: 50px; background-color: #8b4513; color: #f1c40f;">
                            <i class="bi bi-graph-up-arrow fs-4"></i>
                        </div>
                        <div>
                            <div class="stat-label">Growth</div>
                      <h4 class="mb-0" style="color: white;">{{ number_format($avgGrowth, 2) }}%</h4>

                        </div>
                    </div>
                </div>
            </div>
        </div>

       <div class="revenue-alerts-container">
    <div class="card card-dark revenue-chart-container p-3">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h6 style="color: #fff; margin: 0;">Revenue Overview</h6>
            <div>
                <button class="time-btn active" data-period="monthly">Monthly</button>
                <button class="time-btn" data-period="quarterly">Quarterly</button>
                <button class="time-btn" data-period="yearly">Yearly</button>
            </div>
        </div>
        <canvas id="revenueChart" height="200"></canvas>
    </div>
<!-- System Alerts -->
<div class="card card-dark alerts-container p-3">
    <h6 style="color: #fff;">System Alerts</h6>

    <ul class="list-unstyled mt-2" id="alertsList">
        @php
            $colors = ['#dc3545', '#0d6efd', '#ffc107', '#198754']; // red, blue, yellow, green
        @endphp

        @forelse($notifications as $key => $notification)
            @php
                $color = $colors[$key % count($colors)];
            @endphp
            <li class="mb-2 p-2 d-flex align-items-center {{ $key >= 3 ? 'd-none extra-alert' : '' }}"
                style="border-left: 5px solid {{ $color }};
                       background-color: {{ $color }}33;
                       border-radius:5px;">
                <div class="me-2 d-flex align-items-center justify-content-center rounded-circle"
                    style="width:20px; height:20px; background-color: {{ $color }};
                           color:#fff; font-size:12px;">
                    <i class="bi bi-info-lg"></i>
                </div>
                <span class="text-white">{{ $notification->message }}</span>
            </li>
        @empty
            <li class="text-white">No system alerts at the moment.</li>
        @endforelse
    </ul>

    <div class="text-center mt-3">
        @if($notifications->count() > 3)
            <a href="javascript:void(0)" id="viewAllAlerts" class="text-warning fw-semibold" style="text-decoration: none;">
                View All Alerts
            </a>
            <a href="javascript:void(0)" id="hideAlerts" class="text-danger fw-semibold d-none" style="text-decoration: none;">
                Hide Alerts
            </a>
        @endif
    </div>
</div>

</div>

        <!-- Store Performance -->
        <div class="card card-dark mt-3 p-3">
            <!-- Heading + Line -->
            <div class="d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom border-secondary">
                <h6 class="text-white m-0">Store Performance</h6>
       <div class="d-flex align-items-center gap-2">
    <!-- Plus Button -->
 <!-- Plus Button linking to dashboard -->
<button type="button" class="btn btn-warning btn-sm" onclick="window.location.href='http://127.0.0.1:8000/superadmin/store/dashboard'">
    +
</button>


    <!-- Generate Report Link -->
    <a href="javascript:void(0)" onclick="generateReportJS()" class="text-warning fw-semibold" style="text-decoration: none;">
        Generate Report
    </a>
</div>


            </div>
            <!-- Table -->
            <div class="table-responsive">
                       <table class="table table-dark table-hover">
                        <thead>
                           <tr>
    <th style="color: #333;"> Store Location</th>
    <th style="color: #333;"> Monthly Revenue</th>
    <th style="color: #333;"> Growth</th>
    <th style="color: #333;"> Status</th>
    <th style="color: #333;"> Action</th>
</tr>

                            </tr>
                        </thead>
                        <tbody id="storePerformanceTable">
                            @foreach($stores as $store)
<td class="text-white">
    @if(strtolower($store->name) == 'online store')
        <i class="bi bi-globe text-purple me-1"></i>
    @else
        <i class="bi bi-house-fill text-primary me-1"></i>
    @endif
    {{ $store->name }}
</td>


   <td style="color: #333;">
    ${{ number_format($store->monthly_revenue, 2) }}
</td>

    <td>
        <span class="growth-indicator {{ $store->growth >= 0 ? 'text-success' : 'text-danger' }}">
            @if($store->growth >= 0)
                <i class="fas fa-arrow-up"></i>
            @else
                <i class="fas fa-arrow-down"></i>
            @endif
            {{ $store->growth >= 0 ? '+' : '' }}{{ $store->growth }}%
        </span>
    </td>
  <td>
    @if($store->status == 'On Target')
        <span class="px-2 py-1 rounded-pill" style="background: rgba(25, 135, 84, 0.15); color: #198754;">
            {{ $store->status }}
        </span>
    @else
        <span class="px-2 py-1 rounded-pill" style="background: rgba(220, 53, 69, 0.15); color: #dc3545;">
            {{ $store->status }}
        </span>
    @endif
</td>

 <td>
    <button class="btn btn-link text-warning p-0 me-2" onclick="viewStore(1)">View</button>
    <button class="btn btn-link text-primary p-0" onclick="generateReport(1)">Report</button>
</td>

<!-- Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header">
        <h5 class="modal-title">Store Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="storeDetails">
        <!-- Store data will load here -->
      </div>
    </div>
  </div>
</div>
</tr>

                            @endforeach
                        </tbody>
                    </table>

            </div>
        </div>

       <!-- Admin Users -->
<div class="card card-dark mt-3 p-3" style="background-color:#000;">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="text-white mb-0">Admin Users</h6>
       <!-- Add New Admin Button -->
<button class="btn d-flex align-items-center btn-sm" data-bs-toggle="modal" data-bs-target="#addAdminModal"
        style="background-color:#ffc107; color:#000;">
    <i class="bi bi-plus ms-1"></i> Add New Admin
</button>

<!-- Add Admin Modal -->
<div class="modal fade" id="addAdminModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">

      <!-- Header -->
      <div class="modal-header" style="border: none;">
        <h5 class="modal-title">Add New Admin</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

<!-- Body -->
<div class="modal-body">
  <form id="addAdminForm">
    <div class="mb-3">
      <label for="adminName" class="form-label" style="color:#ccc;">Name</label>
      <input type="text" class="form-control form-control-sm" id="adminName" 
             placeholder="Enter full name" required 
             style="background-color: #151c29ff; color: #fff; border: 1px solid #333;">
    </div>

    <div class="mb-3">
      <label for="adminEmail" class="form-label" style="color:#ccc;">Email</label>
      <input type="email" class="form-control form-control-sm" id="adminEmail" 
             placeholder="Enter email" required
             style="background-color: #151c29ff; color: #fff; border: 1px solid #333;">
    </div>

    <div class="mb-3">
      <label for="adminRole" class="form-label" style="color:#ccc;">Role</label>
      <select class="form-select form-select-sm" id="adminRole" required
              style="background-color: #151c29ff; color: #fff; border: 1px solid #333;">
        <option value="Admin">Admin</option>
        <option value="Super Admin">Super Admin</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="adminStore" class="form-label" style="color:#ccc;">Store</label>
      <select class="form-select form-select-sm" id="adminStore" required
              style="background-color: #151c29ff; color: #fff; border: 1px solid #333;">
        <option value="New York Flagship">New York Flagship</option>
        <option value="Los Angeles">Los Angeles</option>
        <option value="Chicago">Chicago</option>
        <option value="Miami">Miami</option>
        <option value="Online Store">Online Store</option>
        <option value="All Locations">All Locations</option>
      </select>
    </div>
  </form>
</div>


      <!-- Footer -->
      <div class="modal-footer" style="border: none;">
        <button type="button" class="btn" data-bs-dismiss="modal" 
                style="background-color:#1a2035; color:white; border:1px solid #444;">Cancel</button>
        <button type="button" class="btn" id="saveAdminBtn" style="background-color:#ffc107; color:black;">Save</button>
      </div>

    </div>
  </div>
</div>
</div>

    <!-- Horizontal line -->
    <hr class="border-light">
            <!-- Table -->
            <div class="table-responsive mt-3">
                <table class="table align-middle text-white mb-0" style="border-bottom: none;">
                   <table class="table table-dark table-sm">
  <thead>
    <tr>
      <th>Name</th>
      <th>Role</th>
      <th>Store</th>
      <th>Last Active</th>
       <th>Actions</th>
    </tr>
  </thead>

                 <tbody>
@php
    $colors = ['#6f42c1', '#198754', '#0d6efd', '#fd7e14']; // Purple, Green, Blue, Orange
@endphp

@foreach($admins as $index => $admin)
<tr>
    <td>
        <div class="admin-info d-flex align-items-center">
            <div class="admin-avatar me-2" 
                 style="width:40px; height:40px; display:flex; align-items:center; justify-content:center; border-radius:50%; 
                        color:#fff; background-color: {{ $colors[$index % count($colors)] }};">
                {{ strtoupper(substr($admin->name,0,1)) }}{{ strtoupper(substr(explode(' ', $admin->name)[1] ?? '',0,1)) }}
            </div>
            <div>
                <div class="admin-name text-white">{{ $admin->name }}</div>
                <small class="text-secondary">{{ $admin->email }}</small>
            </div>
        </div>
    </td>
    <td>{{ ucfirst($admin->role) }}</td>
    <td>{{ $admin->store ?? 'N/A' }}</td>
    <td>{{ $admin->updated_at->diffForHumans() }}</td>
     <td>
                    <button class="btn btn-sm text-primary editBtn" 
                            data-id="{{ $admin->id }}" 
                            data-name="{{ $admin->name }}"
                            data-email="{{ $admin->email }}"
                            data-role="{{ $admin->role }}"
                            data-store="{{ $admin->store }}"
                            style="background:none; border:none;">Edit</button>
                    <button class="btn btn-sm text-danger deleteBtn" data-id="{{ $admin->id }}" style="background:none; border:none;">Delete</button>
                </td>
</tr>
@endforeach
</tbody>


                </table>
            </div>
<!-- Edit Modal -->
<div class="modal fade" id="editAdminModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="background-color: #151c29; color: #fff;">
      <div class="modal-header">
        <h5 class="modal-title">Edit Admin</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="editAdminId">
        <input type="text" id="editAdminName" class="form-control mb-2" placeholder="Name">
        <input type="email" id="editAdminEmail" class="form-control mb-2" placeholder="Email">
        <select id="editAdminRole" class="form-control mb-2">
            <option value="Admin">Admin</option>
            <option value="Super Admin">Super Admin</option>
        </select>
        <input type="text" id="editAdminStore" class="form-control mb-2" placeholder="Store">
      </div>
      <div class="modal-footer">
        <button type="button" id="updateAdminBtn" class="btn btn-primary">Update</button>
      </div>
    </div>
  </div>
</div>


            <!-- Footer -->
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
    <div class="footer-text" style="color: #333;">
        Showing {{ $admins->lastItem() }} of {{ $admins->total() }} admins
    </div>
    <ul class="pagination">
    {{-- Previous Page Link --}}
    @if ($admins->onFirstPage())
        <li class="page-item disabled"><span class="page-link">&laquo; Previous</span></li>
    @else
        <li class="page-item"><a class="page-link" href="{{ $admins->previousPageUrl() }}" rel="prev">&laquo; Previous</a></li>
    @endif

    {{-- Page Number Links --}}
    @for ($i = $start; $i <= $end; $i++)
        <li class="page-item {{ $admins->currentPage() == $i ? 'active' : '' }}">
            <a class="page-link" href="{{ $admins->url($i) }}">{{ $i }}</a>
        </li>
    @endfor

    {{-- Next Page Link --}}
    @if ($admins->hasMorePages())
        <li class="page-item"><a class="page-link" href="{{ $admins->nextPageUrl() }}" rel="next">Next &raquo;</a></li>
    @else
        <li class="page-item disabled"><span class="page-link">Next &raquo;</span></li>
    @endif
</ul>

</div>

        </div>
        
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>


<script>
     // Mobile sidebar toggle functionality
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const topbar = document.getElementById('topbar');
    const mainContent = document.getElementById('mainContent');
    
    function toggleSidebar() {
        sidebar.classList.toggle('mobile-open');
        sidebarOverlay.style.display = sidebar.classList.contains('mobile-open') ? 'block' : 'none';
        document.body.style.overflow = sidebar.classList.contains('mobile-open') ? 'hidden' : '';
    }

    sidebarToggle.addEventListener('click', toggleSidebar);
    sidebarOverlay.addEventListener('click', toggleSidebar);

    // Close sidebar when clicking on a link (for mobile)
    document.querySelectorAll('.sidebar-menu .nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) {
                toggleSidebar();
            }
        });
    });

    //REVENUE

 const ctx = document.getElementById('revenueChart').getContext('2d');

let revenueChart = new Chart(ctx, {
    type: 'bar',
    data: { labels: [], datasets: [{ label: 'Revenue ($)', data: [], backgroundColor: 'rgba(107,41,109,0.8)' }] },
    options: { responsive: true, plugins:{ legend:{display:false} }, scales:{ y:{ beginAtZero:true } } }
});

// Function to load chart data
function loadChart(period) {
    $.get("{{ route('superadmin.dashboard.revenue') }}", { period: period }, function(res){
        revenueChart.data.labels = res.labels;
        revenueChart.data.datasets[0].data = res.values;
        revenueChart.update();
    });
}

// Initial load
loadChart('monthly');

// Toggle buttons
$('.time-btn').click(function(){
    $('.time-btn').removeClass('active');
    $(this).addClass('active');
    const period = $(this).data('period');
    loadChart(period);
});

   document.querySelectorAll('.time-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.time-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const period = btn.dataset.period;
            revenueChart.data.labels = chartData[period].labels;
            revenueChart.data.datasets[0].data = chartData[period].values;
            revenueChart.update();
        });
    });

    // Handle window resize for responsive behavior
    function handleResize() {
        if (window.innerWidth >= 992) {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    window.addEventListener('resize', handleResize);
    
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    document.getElementById('saveAdminBtn').addEventListener('click', function () {
    let formData = new FormData();
    formData.append('name', document.getElementById('adminName').value);
    formData.append('email', document.getElementById('adminEmail').value);
    formData.append('role', document.getElementById('adminRole').value);
    formData.append('store', document.getElementById('adminStore').value);
    formData.append('_token', '{{ csrf_token() }}');

    fetch("{{ route('superadmin.superadmin.storeAdmin') }}", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success){
            alert(data.message);
            location.reload(); // refresh to show in table
        } else {
            alert("Something went wrong");
        }
    })
    .catch(error => console.error("Error:", error));
});

document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.deleteBtn');

    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const adminId = this.dataset.id;

            if(confirm('Are you sure you want to delete this admin?')) {
                fetch(`/superadmin/admin/${adminId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json().then(data => ({status: res.status, body: data})))
                .then(({status, body}) => {
                    if(status === 200 && body.success){
                        alert(`Success: ${body.message}`);
                        this.closest('tr').remove();
                    } else {
                        alert(`Error: ${body.message || 'Something went wrong!'}`);
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Error: Unable to delete admin.');
                });
            }
        });
    });
});


document.addEventListener('DOMContentLoaded', function() {

    // 1️⃣ Open modal and populate fields
    const editButtons = document.querySelectorAll('.editBtn');
    editButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            document.getElementById('editAdminId').value = id;
            document.getElementById('editAdminName').value = this.dataset.name;
            document.getElementById('editAdminEmail').value = this.dataset.email;
            document.getElementById('editAdminRole').value = this.dataset.role;
            document.getElementById('editAdminStore').value = this.dataset.store;

            // Show modal
            const modalEl = document.getElementById('editAdminModal');
            new bootstrap.Modal(modalEl).show();
        });
    });

    // 2️⃣ Update admin via fetch PUT request
    const updateBtn = document.getElementById('updateAdminBtn');
    updateBtn.addEventListener('click', function() {
        const id = document.getElementById('editAdminId').value;
        const data = {
            name: document.getElementById('editAdminName').value,
            email: document.getElementById('editAdminEmail').value,
            role: document.getElementById('editAdminRole').value,
            store: document.getElementById('editAdminStore').value,
            _token: '{{ csrf_token() }}'
        };

        // Use Laravel route helper with placeholder
        const url = "{{ route('superadmin.admins.update', ':id') }}".replace(':id', id);

        fetch(url, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': data._token,
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(res => res.json().then(body => ({status: res.status, body})))
        .then(({status, body}) => {
            if(status === 200 && body.success){
                alert(body.message);

                // Update table row without reload
                const row = document.getElementById(`adminRow${id}`);
                if(row){
                    row.querySelector('.adminName').textContent = body.admin.name;
                    row.querySelector('.adminEmail').textContent = body.admin.email;
                    row.querySelector('.adminRole').textContent = body.admin.role;
                    row.querySelector('.adminStore').textContent = body.admin.store;
                }

                // Hide modal
                bootstrap.Modal.getInstance(document.getElementById('editAdminModal')).hide();
            } else {
                let msg = body.message || 'Something went wrong!';
                if(body.errors){
                    msg = Object.values(body.errors).flat().join("\n");
                }
                alert(msg);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Error: Unable to update admin.');
        });
    });

});
//store


function fetchStorePerformance() {
    $.ajax({
        url: "{{ route('superadmin.superadmin.store.fetch') }}",
        method: "GET",
        success: function(data) {
            let table = '';
            data.forEach(store => {
                table += `
                    <tr id="store-${store.id}">
                        <td>${store.name}</td>
                        <td>$${Number(store.monthly_revenue).toLocaleString()}</td>
                        <td class="${store.growth >= 0 ? 'text-success' : 'text-danger'}">
                            ${store.growth >= 0 ? '+' : ''}${store.growth}%
                        </td>
                        <td class="${store.status == 'On Target' ? 'text-success' : 'text-danger'}">
                            ${store.status}
                        </td>
                        <td><a href="#" class="text-warning">View Report</a></td>
                    </tr>
                `;
            });
            $('#storePerformanceTable').html(table);
        }
    });
}

// Fetch every 10 seconds
setInterval(fetchStorePerformance, 10000);


//pdf
 async function generateReportJS() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('l', 'pt', 'a4'); // Landscape, A4

        // 🎨 Colors
        const black = [0, 0, 0];
        const yellow = [255, 193, 7]; // Bootstrap yellow
        const gray = [230, 230, 230];

        const pageWidth = doc.internal.pageSize.getWidth();
        const pageHeight = doc.internal.pageSize.getHeight();

        // 🟦 Full Background
        doc.setFillColor(black[0], black[1], black[2]);
        doc.rect(0, 0, pageWidth, pageHeight, "F");

        // 🏷️ Header Bar
        doc.setFillColor(yellow[0], yellow[1], yellow[2]);
        doc.rect(0, 0, pageWidth, 70, "F");

        // 📝 Title
        doc.setTextColor(0, 0, 0);
        doc.setFont("helvetica", "bold");
        doc.setFontSize(22);
        doc.text("🏪 Store Performance Report", 40, 45);

        // 🕒 Date
        const date = new Date().toLocaleString();
        doc.setFontSize(10);
        doc.setFont("helvetica", "normal");
        doc.text(`Generated on: ${date}`, pageWidth - 160, 45);

        // 📊 Table Section
        doc.autoTable({
            html: '#storePerformanceTable',
            startY: 90,
            theme: 'grid',
            headStyles: { 
                fillColor: yellow,
                textColor: [0, 0, 0],
                fontSize: 12,
                fontStyle: 'bold',
                halign: 'center'
            },
            bodyStyles: { 
                fontSize: 10,
                halign: 'center',
                textColor: [255, 255, 255], // White text
                fillColor: [20, 20, 20] // Dark row bg
            },
            alternateRowStyles: { fillColor: [40, 40, 40] },
            margin: { left: 40, right: 40 }
        });

        // 📌 Summary Section
        let finalY = doc.lastAutoTable.finalY + 30;
        doc.setFont("helvetica", "bold");
        doc.setFontSize(14);
        doc.setTextColor(yellow[0], yellow[1], yellow[2]);
        doc.text("📌 Summary", 40, finalY);

        doc.setFont("helvetica", "normal");
        doc.setFontSize(11);
        doc.setTextColor(255, 255, 255);
        doc.text("✔ Top performing stores are highlighted above.", 60, finalY + 20);
        doc.text("✔ This report is auto-generated for management review.", 60, finalY + 40);
        doc.text("✔ Data accuracy depends on the last sync time.", 60, finalY + 60);

        // ⬛ Footer Bar
        doc.setFillColor(yellow[0], yellow[1], yellow[2]);
        doc.rect(0, pageHeight - 40, pageWidth, 40, "F");

        doc.setFontSize(10);
        doc.setTextColor(0, 0, 0);
        doc.text("⚠ Confidential - Store Performance System", 40, pageHeight - 15);

        // 💾 Save File
        doc.save("store_performance_report.pdf");
    }

        // View Function
    function viewStore(id) {
        // Ajax call / Dummy data
        let storeData = {
            id: id,
            name: "SuperMart",
            status: "Active",
            sales: "LKR 150,000"
        };

        document.getElementById("storeDetails").innerHTML = `
            <p><b>ID:</b> ${storeData.id}</p>
            <p><b>Name:</b> ${storeData.name}</p>
            <p><b>Status:</b> ${storeData.status}</p>
            <p><b>Sales:</b> ${storeData.sales}</p>
        `;

        // Show Modal
        var myModal = new bootstrap.Modal(document.getElementById('viewModal'));
        myModal.show();
    }

    // Report Function
    async function generateReport(id) {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        doc.setFontSize(18);
        doc.text("Store Report", 20, 20);

        // Dummy Data
        doc.setFontSize(12);
        doc.text("Store ID: " + id, 20, 40);
        doc.text("Name: SuperMart", 20, 60);
        doc.text("Status: Active", 20, 80);
        doc.text("Sales: LKR 150,000", 20, 100);

        doc.save("store_report_" + id + ".pdf");
    }

document.addEventListener('DOMContentLoaded', function() {
    const icon = document.getElementById('notificationIcon');
    const dropdown = document.getElementById('notificationDropdown');
    let page = 1; // for “Read More” pagination

    if(icon) {
        icon.addEventListener('click', function(e) {
            e.stopPropagation(); 
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';

            // Mark notifications as read
            fetch('{{ route("superadmin.superadmin.notifications.markRead") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    const badge = icon.querySelector('.notification-badge');
                    if(badge) badge.remove();
                }
            });
        });

        // Close dropdown if clicked outside
        document.addEventListener('click', function() {
            dropdown.style.display = 'none';
        });

        // 🔄 Auto refresh notifications every 20s
        function refreshNotifications(reset = false) {
            if(reset) page = 1; // reset pagination when auto-refresh
            fetch('{{ route("superadmin.notifications.unreadCount") }}')
                .then(res => res.json())
                .then(data => {
                    // update badge
                    let badge = icon.querySelector('.notification-badge');
                    if(data.unread > 0) {
                        if(!badge) {
                            badge = document.createElement('span');
                            badge.className = 'notification-badge d-inline-block rounded-circle text-dark fw-bold';
                            badge.style = "min-width:18px;height:18px;background-color:#ffc107;position:absolute;top:-5px;right:-5px;font-size:12px;line-height:18px;text-align:center;";
                            icon.appendChild(badge);
                        }
                        badge.textContent = data.unread;
                    } else if(badge) {
                        badge.remove();
                    }

                    // update dropdown content
                    const dropdown = document.getElementById('notificationDropdown');
                    if(dropdown) {
                        let html = '';
                        data.latest.forEach(n => {
                            html += `<div class="p-2 mb-1 border-bottom" style="border-color:#444;">${n.message}</div>`;
                        });
                        html += `
                            <div class="text-center mt-2">
                                <a href="javascript:void(0);" id="readMoreBtn" class="text-warning fw-semibold" style="text-decoration:none;">
                                    Read More
                                </a>
                            </div>
                        `;
                        dropdown.innerHTML = html;

                        // Add event listener for Read More
                        const readMoreBtn = document.getElementById('readMoreBtn');
                        if(readMoreBtn) {
                            readMoreBtn.addEventListener('click', function() {
                                page++;
                                fetch(`/superadmin/notifications/load?page=${page}`)
                                    .then(res => res.json())
                                    .then(data => {
                                        if(data.notifications.length > 0) {
                                            data.notifications.forEach(n => {
                                                const div = document.createElement('div');
                                                div.className = "p-2 mb-1 border-bottom";
                                                div.style.borderColor = "#444";
                                                div.textContent = n.message;
                                                dropdown.insertBefore(div, readMoreBtn.parentElement);
                                            });
                                        } else {
                                            readMoreBtn.remove(); // no more notifications
                                        }
                                    });
                            });
                        }
                    }
                });
        }

        // refreshNotifications();
        // setInterval(() => refreshNotifications(true), 20000);
    }
});


//view report
 // View Function
    function viewStore(id) {
        let storeData = {
            id: id,
            name: "SuperMart",
            status: "Active",
            sales: "LKR 150,000"
        };

        document.getElementById("storeDetails").innerHTML = `
            <div class="p-3 rounded" style="background: rgba(241,196,15,0.1); border: 1px solid #f1c40f;">
                <p><b>ID:</b> ${storeData.id}</p>
                <p><b>Name:</b> ${storeData.name}</p>
                <p><b>Status:</b> <span class="badge bg-warning text-dark">${storeData.status}</span></p>
                <p><b>Sales:</b> ${storeData.sales}</p>
            </div>
        `;

        var myModal = new bootstrap.Modal(document.getElementById('viewModal'));
        myModal.show();
    }

    // Report Function
    async function generateReport(id) {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('p','pt','a4');

        // Background
        doc.setFillColor(0,0,0);
        doc.rect(0,0,600,842,'F');

        // Title
        doc.setTextColor(241,196,15);
        doc.setFontSize(22);
        doc.text("📊 Store Performance Report", 40, 60);

        // Dummy Data
        doc.setFontSize(14);
        doc.text("Store ID: " + id, 40, 120);
        doc.text("Name: SuperMart", 40, 150);
        doc.text("Status: Active", 40, 180);
        doc.text("Sales: LKR 150,000", 40, 210);

        doc.save("store_report_" + id + ".pdf");
    }
    //view 
document.addEventListener('DOMContentLoaded', function() {
    const viewAllBtn = document.getElementById('viewAllAlerts');
    const hideBtn = document.getElementById('hideAlerts');
    
    if(viewAllBtn && hideBtn){
        viewAllBtn.addEventListener('click', function() {
            document.querySelectorAll('.extra-alert').forEach(el => el.classList.remove('d-none'));
            this.classList.add('d-none'); // hide "View All Alerts"
            hideBtn.classList.remove('d-none'); // show "Hide Alerts"
        });

        hideBtn.addEventListener('click', function() {
            document.querySelectorAll('.extra-alert').forEach(el => el.classList.add('d-none'));
            this.classList.add('d-none'); // hide "Hide Alerts"
            viewAllBtn.classList.remove('d-none'); // show "View All Alerts"
        });
    }
});
    //search
    function setupSearch(inputId, tableId) {
    const searchInput = document.getElementById(inputId);
    const table = document.getElementById(tableId);

    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();
        const rows = table.getElementsByTagName('tr');

        for (let i = 0; i < rows.length; i++) {
            let rowText = rows[i].innerText.toLowerCase();
            if (rowText.indexOf(filter) > -1) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }
        }
    });
}

// Initialize search for both tables
setupSearch('desktopSearch', 'storePerformanceTable');
setupSearch('mobileSearch', 'storePerformanceTable');  // If you want mobile search too




</script>
</body>
</html>