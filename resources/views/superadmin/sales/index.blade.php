<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Luxury Gems - Super Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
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

        .sidebar-header h5 { color: #fff; }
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
            background-color: #070c17ff;
            border-left: 3px solid var(--accent);
        }

        .sidebar-menu .nav-link i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
            transition: margin 0.3s ease;
        }

        .sidebar-divider { border-top: 2px solid #333; margin: 15px 0; padding: 0px; }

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
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(255, 255, 255, 0.1);
            color: #aaa;
            margin-left: 15px;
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
            padding: 2px 6px;
            border-radius: 4px;
        }

        .custom-table td .status-below-target {
            color: red !important;
            background-color: rgba(255,0,0,0.1) !important;
            padding: 2px 6px;
            border-radius: 4px;
        }

        /* Buttons */
        .btn-yellow { background-color: #fbbf24; color: #000; }
        .text-purple { color: purple !important; }

        /* Pagination */
        .footer-text { color: #333 !important; }
        .pagination-container { display: flex; align-items: center; justify-content: space-between; color: #545454ff; margin: 1rem 0; flex-wrap: wrap; }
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
        

/* Keep card size, reduce internal space */
@media (max-width: 768px) {
  .stat-card {
    padding: 8px; /* slightly smaller padding */
    margin: 6px 0;
  }

  .stat-card .card-body {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2px; /* smaller gap between items */
    padding: 4px 0; /* reduce internal padding */
    text-align: center;
  }

  .stat-card .stat-icon {
    width: 26px;
    height: 26px;
    font-size: 0.95rem;
    margin-bottom: 1px; /* remove extra space below icon */
  }

  .stat-card .stat-value {
    font-size: 1.05rem;
    margin: 0; /* remove default margin */
  }

  .stat-card .stat-label {
    font-size: 0.65rem;
    margin: 0; /* remove default margin */
  }
}

@media (max-width: 576px) {
  .stat-card {
    padding: 6px; /* smaller card padding */
    margin: 4px 0;
  }

  .stat-card .card-body {
    gap: 1px; /* minimal gap */
    padding: 3px 0;
  }

  .stat-card .stat-icon {
    width: 24px;
    height: 24px;
    font-size: 0.85rem;
    margin-bottom: 1px;
  }

  .stat-card .stat-value {
    font-size: 0.95rem;
    margin: 0;
  }

  .stat-card .stat-label {
    font-size: 0.6rem;
    margin: 0;
  }
}

        .mobile-search input { width: 100% !important; }

        .table .order-id,
        .table .customer,
        .table .item {
            color: #ffffff;
        }

        .text-dark-gray { color: #333; }

        /* Customer icon styling */
        .customer-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: purple;
            color: white;
            margin-right: 8px;
        }

        .customer-icon i { font-size: 16px; }

        /* Print icon styling */
        .printer-icon { color: yellow; }

        /* For modern browsers */
        #orderSearch::placeholder,
        #mobileOrderSearch::placeholder {
            color: white;
            opacity: 1;
        }

        /* For Firefox */
        #orderSearch:-moz-placeholder,
        #mobileOrderSearch:-moz-placeholder {
            color: white;
            opacity: 1;
        }

        /* For Internet Explorer */
        #orderSearch:-ms-input-placeholder,
        #mobileOrderSearch:-ms-input-placeholder {
            color: white;
        }

        /* Responsive breakpoints */
        @media (max-width: 1200px) {
            .revenue-alerts-container { flex-direction: column; }
            .alerts-container { width: 100%; }
        }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.mobile-open { transform: translateX(0); }
            .topbar,
            .main-content { left: 0; margin-left: 0; }
            .sidebar-toggle { display: block; }
            .topbar .d-mobile-none { display: none !important; }
            .mobile-search { display: block; }
        }

        @media (max-width: 768px) {
            .stat-card .card-body { flex-direction: column; text-align: center; gap: 10px; }
            .main-content .stat-card:first-of-type { margin-top: 2.5rem; }
            .main-content .stat-card:last-of-type { margin-bottom: 8rem; }
            .stat-icon { margin-bottom: 5px; }
            .admin-info { flex-direction: column; text-align: center; align-items: flex-start !important; }
            .admin-avatar { margin-bottom: 5px; }
            .pagination-container { flex-direction: column; gap: 15px; align-items: center; }
            .table-responsive { overflow-x: auto; width: 100%; }
            .topbar h4 { font-size: 1.1rem; }
        }

        @media (max-width: 576px) {
            .main-content { padding: 90px 15px 15px; }
            .stat-value { font-size: 1.4rem; }
            .time-btn { padding: 4px 8px; font-size: 0.9rem; margin-left: 3px; }
            .topbar { padding: 0 15px; }
            .topbar-icon { width: 35px; height: 35px; margin-left: 10px; }
        }

        #saleDetailsContent p {
            margin-bottom: 10px;
            font-size: 0.95rem;
        }
        #saleDetailsContent strong {
            color: #f1c40f;
            margin-right: 10px;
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
                <a class="nav-link text-secondary fw-semibold" href="{{ route('logout') }}">
                    <i class="bi bi-box-arrow-right me-3"></i><span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Mobile Search -->
<div class="mobile-search">
    <input type="text" id="mobileOrderSearch" class="form-control form-control-sm text-white border-0" 
           placeholder="Search orders..." 
           style="background-color: #070c17ff;">
</div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4" id="topbar">
    <button id="sidebarToggle" class="btn btn-dark d-lg-none">
        <i class="bi bi-list"></i>
    </button>
    <div class="d-flex align-items-center">
        <h4 class="mb-0 text-white">Sales Management (Super Admin)</h4>
    </div>
    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <!-- Search Form -->
<form class="d-flex w-100 w-md-auto d-mobile-none" action="{{ route('superadmin.sales') }}" method="GET">
    <input type="text" 
           name="search"
           class="form-control form-control-sm text-white border-0" 
           placeholder="Search" 
           style="min-width: 150px; background-color: #070c17ff;"
           value="{{ request('search') }}">
   
</form>

   <div style="position: relative;">
    <button id="salesNotificationBell" class="btn btn-link position-relative" style="background:none; border:none; cursor:pointer;">
        <!-- White bell icon -->
        <i class="bi bi-bell fs-4 text-white"></i>
        <!-- Notification badge: red background, yellow text -->
        <span id="salesNotificationCount" class="badge rounded-circle position-absolute top-0 start-100 translate-middle" 
              style="background-color: #ebb912ff; color: #000; width: 18px; height: 18px; font-size: 10px; display: flex; justify-content: center; align-items: center;" hidden>
            0
        </span>
    </button>

    <div id="salesNotificationDropdown" class="dropdown-menu shadow-sm" style="display:none; right:0; position:absolute; min-width:300px; max-height:380px; overflow-y:auto; z-index:1001;">
        <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
            <strong>Sales Notifications</strong>
            <button id="salesMarkAllRead" class="btn btn-sm btn-link">Mark all read</button>
        </div>
        <div id="salesNotifList" class="list-group" style="max-height:300px; overflow:auto;"></div>
        <div class="px-3 py-2 border-top text-center small text-muted">
            Last updated: <span id="salesNotifUpdated">—</span>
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
<main class="main-content">
    <div class="container-fluid">
        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <!-- Stat Cards -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-1 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper bg-success text-white d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                            <i class="bi bi-currency-dollar fs-4"></i>
                        </div>
                        <div>
                            <div class="stat-label">Today's Estimated Sales</div>
                            <div class="stat-value" id="todaySales">$0.00</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-2 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper bg-primary text-white d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                            <i class="bi bi-cart fs-4"></i>
                        </div>
                        <div>
                            <div class="stat-label">Orders</div>
                            <div class="stat-value" id="totalOrders">0</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-3 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px; background-color: #6b3f15ff; color: #c7a40aff;">
                            <i class="bi bi-clock-fill fs-4"></i>
                        </div>
                        <div>
                            <div class="stat-label">Pending</div>
                            <div class="stat-value" id="pendingSales">$0.00</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-4 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px; background-color: purple; color: #fff;">
                            <i class="bi bi-graph-up-arrow fs-4"></i>
                        </div>
                        <div>
                            <div class="stat-label">Growth</div>
                            <div class="stat-value" id="growth">0.0%</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales Orders Table/Card -->
            <div class="card text-white mt-4 mt-md-5" style="background-color: #000;">
                <div class="card-body">
                    <div class="inventory-header rounded" style="background-color: #000; color: #fff;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h1 class="inventory-title text-white">Sales Orders</h1>
                                <p class="inventory-subtitle" style="color: #5a5858ff;">View and manage all sales transactions</p>
                            </div>
                            <div class="inventory-buttons d-flex gap-2">
                                <div class="d-flex gap-2 mb-3">
                                    <button class="btn btn-warning d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addItemModal">
                                        <i class="bi bi-plus-lg me-1"></i> New Sale
                                    </button>
                                    <button class="btn d-flex align-items-center" onclick="exportSales()" 
        style="background-color: #070c17ff; color: #fff; border: none;">
    <i class="bi bi-download me-1" style="color: #fff;"></i> Export
</button>

                                </div>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #444; padding: 3px 10px;"></div>
                        <form action="{{ route('superadmin.sales') }}" method="GET" class="search-categories-container d-flex align-items-center gap-2 mt-4" style="max-width: 600px;">
                            <div class="search-container flex-grow-1" style="position: relative;">
                                <i class="bi bi-search" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #fff;"></i>
                                <input type="text" id="orderSearch" name="search" class="form-control form-control-sm text-white" 
                                       placeholder="Search orders..." 
                                       value="{{ request()->query('search') }}"
                                       style="background-color: #070c17ff; border: 1px solid #444; color: white; padding-left: 30px;">
                            </div>
                            <div class="dropdown">
                                <button class="btn dropdown-toggle d-flex align-items-center" type="button" id="statusDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #070c17ff; color: #fff; border: none; padding: 7px 12px; border-radius: 7px;">
                                    {{ request()->query('status', 'All Statuses') }} <i class="bi bi-funnel ms-1"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="statusDropdown">
                                    <li><a class="dropdown-item" href="{{ route('superadmin.sales', ['search' => request()->query('search'), 'date_filter' => request()->query('date_filter')]) }}">All Statuses</a></li>
                                    <li><a class="dropdown-item" href="{{ route('superadmin.sales', ['status' => 'Completed', 'search' => request()->query('search'), 'date_filter' => request()->query('date_filter')]) }}">Completed</a></li>
                                    <li><a class="dropdown-item" href="{{ route('superadmin.sales', ['status' => 'Pending', 'search' => request()->query('search'), 'date_filter' => request()->query('date_filter')]) }}">Pending</a></li>
                                    <li><a class="dropdown-item" href="{{ route('superadmin.sales', ['status' => 'Cancelled', 'search' => request()->query('search'), 'date_filter' => request()->query('date_filter')]) }}">Cancelled</a></li>
                                </ul>
                            </div>
                            <div class="dropdown">
                                <button class="btn dropdown-toggle d-flex align-items-center" type="button" id="dateFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #070c17ff; color: #fff; border: none; padding: 7px 12px; border-radius: 7px;">
                                    {{ request()->query('date_filter', 'Last 30 Days') }} <i class="bi bi-calendar3 ms-1"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dateFilterDropdown">
                                    <li><a class="dropdown-item" href="{{ route('superadmin.sales', ['search' => request()->query('search'), 'status' => request()->query('status')]) }}">All Time</a></li>
                                    <li><a class="dropdown-item" href="{{ route('superadmin.sales', ['date_filter' => 'Last 30 Days', 'search' => request()->query('search'), 'status' => request()->query('status')]) }}">Last 30 Days</a></li>
                                    <li><a class="dropdown-item" href="{{ route('superadmin.sales', ['date_filter' => 'Last 7 Days', 'search' => request()->query('search'), 'status' => request()->query('status')]) }}">Last 7 Days</a></li>
                                    <li><a class="dropdown-item" href="{{ route('superadmin.sales', ['date_filter' => 'Today', 'search' => request()->query('search'), 'status' => request()->query('status')]) }}">Today</a></li>
                                </ul>
                            </div>
                          
                        </form>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-white mb-0">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="salesTableBody">
                                @forelse($sales as $sale)
                                    <tr data-id="{{ $sale->id }}">
                                        <td class="order-id">{{ $sale->order_id }}</td>
                                        <td class="customer"><span class="customer-icon"><i class="bi bi-person-fill"></i></span>{{ $sale->customer }}</td>
                                        <td class="date">{{ \Carbon\Carbon::parse($sale->date)->format('Y-m-d') }}</td>
                                        <td class="item">{{ $sale->items }} x{{ $sale->amount }}</td>
                                        <td class="text-success">${{ number_format($sale->total, 2) }}</td>
                                        <td class="payment">{{ $sale->payment }}</td>
                                        <td>
                                            @if($sale->status == 'Completed')
                                                <span class="badge bg-success bg-opacity-25 text-success"><i class="bi bi-check-circle me-1"></i> {{ $sale->status }}</span>
                                            @elseif($sale->status == 'Pending')
                                                <span class="badge bg-warning bg-opacity-25 text-warning"><i class="bi bi-clock me-1"></i> {{ $sale->status }}</span>
                                            @elseif($sale->status == 'Cancelled')
                                                <span class="badge bg-danger bg-opacity-25 text-danger"><i class="bi bi-x-circle me-1"></i> {{ $sale->status }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <i class="bi bi-eye text-info me-2" style="cursor: pointer;" title="View Details"></i>

                                            <i class="bi bi-printer-fill printer-icon" style="cursor: pointer;" title="Print"></i>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                            No sales records found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="container my-3 pagination-container">
                        <p>Showing {{ $sales->count() }} of {{ $sales->total() }} orders</p>
                       @php
    $start = max($sales->currentPage() - 5, 1);
    $end = min($sales->currentPage() + 6, $sales->lastPage());
@endphp

<ul class="pagination">
    {{-- Previous Page Link --}}
    @if ($sales->onFirstPage())
        <li class="page-item disabled"><span class="page-link">&laquo; Previous</span></li>
    @else
        <li class="page-item"><a class="page-link" href="{{ $sales->previousPageUrl() }}" rel="prev">&laquo; Previous</a></li>
    @endif

    {{-- Page Links --}}
    @for ($i = $start; $i <= $end; $i++)
        <li class="page-item {{ $sales->currentPage() == $i ? 'active' : '' }}">
            <a class="page-link" href="{{ $sales->url($i) }}">{{ $i }}</a>
        </li>
    @endfor

    {{-- Next Page Link --}}
    @if ($sales->hasMorePages())
        <li class="page-item"><a class="page-link" href="{{ $sales->nextPageUrl() }}" rel="next">Next &raquo;</a></li>
    @else
        <li class="page-item disabled"><span class="page-link">Next &raquo;</span></li>
    @endif
</ul>

                </div>
            </div>
        </div>

        <!-- View Details Modal -->
        <div class="modal fade" id="viewDetailsModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">Sale Details</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div id="viewErrorContainer" class="alert alert-danger d-none" role="alert">
                            <span id="viewErrorMessage"></span>
                        </div>
                        <div id="saleDetailsContent">
                            <p><strong>Order ID:</strong> <span id="viewOrderId"></span></p>
                            <p><strong>Customer:</strong> <span id="viewCustomer"></span></p>
                            <p><strong>Date:</strong> <span id="viewDate"></span></p>
                            <p><strong>Items:</strong> <span id="viewItems"></span></p>
                            <p><strong>Amount:</strong> <span id="viewAmount"></span></p>
                            <p><strong>Total:</strong> <span id="viewTotal"></span></p>
                            <p><strong>Payment:</strong> <span id="viewPayment"></span></p>
                            <p><strong>Status:</strong> <span id="viewStatus"></span></p>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Item Modal -->
        <div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="background-color: #1a2035; color:white; border-radius:12px;">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">Add New Sale</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div id="errorContainer" class="alert alert-danger d-none" role="alert">
                            <ul id="errorList" class="mb-0"></ul>
                        </div>
                        <form id="newSaleForm" method="POST" action="{{ route('superadmin.sales.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="orderId" style="color:#ccc;">Order ID</label>
                                <input type="text" class="form-control form-control-sm @error('order_id') is-invalid @enderror" id="orderId" name="order_id" placeholder="Enter Order ID" value="{{ old('order_id') }}" required>
                                @error('order_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="customer" style="color:#ccc;">Customer</label>
                                <input type="text" class="form-control form-control-sm @error('customer') is-invalid @enderror" id="customer" name="customer" placeholder="Enter Customer Name" value="{{ old('customer') }}" required>
                                @error('customer')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="date" style="color:#ccc;">Date</label>
                                <input type="date" class="form-control form-control-sm @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="items" style="color:#ccc;">Items</label>
                                <input type="text" class="form-control form-control-sm @error('items') is-invalid @enderror" id="items" name="items" placeholder="Enter Items" value="{{ old('items') }}" required>
                                @error('items')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="amount" style="color:#ccc;">Amount</label>
                                <input type="number" class="form-control form-control-sm @error('amount') is-invalid @enderror" id="amount" name="amount" placeholder="Enter Amount" step="0.01" min="0" value="{{ old('amount') }}" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="total" style="color:#ccc;">Total</label>
                                <input type="number" class="form-control form-control-sm @error('total') is-invalid @enderror" id="total" name="total" placeholder="Enter Total" step="0.01" min="0" value="{{ old('total') }}" required>
                                @error('total')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="payment" style="color:#ccc;">Payment</label>
                                <select class="form-select form-select-sm @error('payment') is-invalid @enderror" id="payment" name="payment" required>
                                    <option selected disabled>Select Payment</option>
                                    <option value="PayPal" {{ old('payment') == 'PayPal' ? 'selected' : '' }}>PayPal</option>
                                    <option value="Credit Card" {{ old('payment') == 'Credit Card' ? 'selected' : '' }}>Credit Card</option>
                                    <option value="Cash" {{ old('payment') == 'Cash' ? 'selected' : '' }}>Cash</option>
                                </select>
                                @error('payment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="status" style="color:#ccc;">Status</label>
                                <select class="form-select form-select-sm @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option selected disabled>Select Status</option>
                                    <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Cancelled" {{ old('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-warning" id="submitBtn">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Toast -->
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
            <div id="successToast" class="toast text-white bg-success" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <span id="toastMessage">Sale added successfully!</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>

        <!-- Error Toast -->
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
            <div id="errorToast" class="toast text-white bg-danger" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <span id="errorToastMessage">An error occurred!</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>

        <!-- Admin Users Card -->
        <div class="card card-dark mt-3 p-3" style="background-color:#000; color:#fff;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Sales Analysis</h6>
            </div>
            <hr class="border-light">
            <div class="row text-center mb-3">
                <div class="col-md-4 mb-2">
    <div class="card p-2" style="background-color: #070c17ff; color: white;">
        <h6 class="text-start">Top Selling Items</h6>
        <div class="mb-0 text-start">
            @forelse($topSellingItems as $item)
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #ccc;">{{ $item->items }}</span>
                    <strong>{{ $item->total_units }} units</strong>
                </div>
            @empty
                <p class="text-center text-muted">No sales data</p>
            @endforelse
        </div>
    </div>
</div>

                <div class="col-md-4 mb-2">
    <div class="card p-2" style="background-color: #070c17ff; color: white;">
        <h6 class="text-start">Sales by Category</h6>
        <div class="mb-0 text-start">
            @forelse($salesByCategory as $category)
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #ccc;">{{ $category->category }}</span>
                    <strong>${{ number_format($category->total_sales, 2) }}</strong>
                </div>
            @empty
                <p class="text-center text-muted">No sales data</p>
            @endforelse
        </div>
    </div>
</div>

               <div class="col-md-4 mb-2">
    <div class="card p-2" style="background-color: #070c17ff; color: white;">
        <h6 class="text-start">Sales by Location</h6>
        <div class="mb-0 text-start">
            @forelse($salesByLocation as $location)
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #ccc;">{{ $location->location }}</span>
                    <strong>${{ number_format($location->total_sales, 2) }}</strong>
                </div>
            @empty
                <p class="text-center text-muted">No sales data</p>
            @endforelse
        </div>
    </div>
</div>

            </div>
       

       <!-- Monthly Revenue Trend Card -->
         <div class="row">
             <div class="col-md-8 mb-3 d-flex"> 
                <div class="card p-3 position-relative flex-fill" style="background-color: #070c17ff; color: white;"> 
                    <div class="d-flex align-items-center mb-3" style="position: absolute; top: 15px; right: 15px;"> 
                        <div style="width: 20px; height: 20px; background-color: #fbbf24; border-radius: 50%; box-shadow: 0 0 5px rgba(255,255,0,0.6);">

                        </div> 
                        <span style="margin-left: 5px; font-weight: bold; color: #333;">{{ date('Y') }}</span>

                    </div> 
                    <h6 class="mb-3">Monthly Revenue Trend</h6>
                     <canvas id="monthlyRevenueChart" height="150"></canvas> 
    </div> </div>
            <div class="col-md-4 mb-3 d-flex">
                <div class="card p-3 text-white flex-fill" style="background-color: #070c17ff;">
                    <h6 class="mb-3 text-white">Performance Indicators</h6>
                  <div class="d-flex justify-content-between align-items-center mb-1">
    <small class="text-dark-gray mb-0">Monthly Target</small>
    <p id="monthlyTarget" class="mb-0 fs-5" style="color: #fff;">0%</p>
</div>
<div class="progress mb-3" style="height: 8px; background-color: rgba(255,255,255,0.2); border-radius: 4px;">
    <div id="monthlyTargetBar" class="progress-bar" role="progressbar" style="width: 0%; background-color: #28a745;" 
         aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
</div>

<div class="d-flex justify-content-between align-items-center mb-1">
    <small class="text-dark-gray mb-0">Quarterly Target</small>
    <p id="quarterlyTarget" class="mb-0 fs-5" style="color: #fff;">0%</p>
</div>
<div class="progress mb-3" style="height: 8px; background-color: rgba(255,255,255,0.2); border-radius: 4px;">
    <div id="quarterlyTargetBar" class="progress-bar" role="progressbar" style="width: 0%; background-color: yellow;" 
         aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
</div>

<div class="d-flex justify-content-between align-items-center mb-1">
    <small class="mb-0" style="color: #333;">Annual Target</small>
    <p id="annualTarget" class="mb-0 fs-5" style="color: #fff;">0%</p>
</div>
<div class="progress" style="height: 8px; background-color: rgba(255,255,255,0.2); border-radius: 4px;">
    <div id="annualTargetBar" class="progress-bar" role="progressbar" style="width: 0%; background-color: #007bff;" 
         aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
</div>
    </div>
    </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// Set up CSRF token for AJAX requests
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Sidebar toggle functionality
const sidebar = document.getElementById("sidebar");
const sidebarToggle = document.getElementById("sidebarToggle");
const sidebarOverlay = document.getElementById("sidebarOverlay");

function toggleSidebar() {
    sidebar.classList.toggle("mobile-open");
    sidebarOverlay.style.display = sidebar.classList.contains("mobile-open") ? "block" : "none";
    document.body.style.overflow = sidebar.classList.contains("mobile-open") ? "hidden" : "";
}

if (sidebarToggle) {
    sidebarToggle.addEventListener("click", toggleSidebar);
}

if (sidebarOverlay) {
    sidebarOverlay.addEventListener("click", toggleSidebar);
}

document.querySelectorAll('.sidebar-menu .nav-link').forEach(link => {
    link.addEventListener('click', () => {
        if (window.innerWidth < 992) toggleSidebar();
    });
});

window.addEventListener('resize', () => {
    if (window.innerWidth >= 992) {
        sidebar.classList.remove('mobile-open');
        sidebarOverlay.style.display = 'none';
        document.body.style.overflow = '';
    }
});

// Toast functions
function showSuccessToast(message) {
    const toastMessage = document.getElementById('toastMessage');
    if (toastMessage) {
        toastMessage.textContent = message;
        const toast = new bootstrap.Toast(document.getElementById('successToast'));
        toast.show();
    }
}

function showErrorToast(message) {
    const errorToastMessage = document.getElementById('errorToastMessage');
    if (errorToastMessage) {
        errorToastMessage.textContent = message;
        const toast = new bootstrap.Toast(document.getElementById('errorToast'));
        toast.show();
    }
}

// Clear form validation errors
function clearFormErrors() {
    const errorContainer = document.getElementById('errorContainer');
    const errorList = document.getElementById('errorList');
    
    if (errorContainer) errorContainer.classList.add('d-none');
    if (errorList) errorList.innerHTML = '';
    
    document.querySelectorAll('.form-control, .form-select').forEach(field => {
        field.classList.remove('is-invalid');
        const feedback = field.nextElementSibling;
        if (feedback && feedback.classList.contains('invalid-feedback')) {
            feedback.textContent = '';
        }
    });
}

// Display form validation errors
function displayFormErrors(errors) {
    const errorContainer = document.getElementById('errorContainer');
    const errorList = document.getElementById('errorList');
    
    if (errorContainer) errorContainer.classList.remove('d-none');
    if (errorList) errorList.innerHTML = '';
    
    Object.keys(errors).forEach(field => {
        const fieldElement = document.getElementById(field);
        if (fieldElement) {
            fieldElement.classList.add('is-invalid');
            const feedback = fieldElement.nextElementSibling;
            if (feedback && feedback.classList.contains('invalid-feedback')) {
                feedback.textContent = errors[field][0];
            }
        }
        
        if (errorList) {
            errors[field].forEach(error => {
                const li = document.createElement('li');
                li.textContent = error;
                errorList.appendChild(li);
            });
        }
    });
}

// Generate status badge HTML
function getStatusBadgeHtml(status) {
    if (status === 'Completed') {
        return '<span class="badge bg-success bg-opacity-25 text-success"><i class="bi bi-check-circle me-1"></i> ' + status + '</span>';
    } else if (status === 'Pending') {
        return '<span class="badge bg-warning bg-opacity-25 text-warning"><i class="bi bi-clock me-1"></i> ' + status + '</span>';
    } else {
        return '<span class="badge bg-danger bg-opacity-25 text-danger"><i class="bi bi-x-circle me-1"></i> ' + status + '</span>';
    }
}

// Update stat cards
function updateStatCards() {
    fetch('{{ route("superadmin.sales.stats") }}', {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const todaySales = document.getElementById('todaySales');
            const totalOrders = document.getElementById('totalOrders');
            const pendingSales = document.getElementById('pendingSales');
            const growth = document.getElementById('growth');
            
            if (todaySales) todaySales.textContent = `$${data.stats.today_sales}`;
            if (totalOrders) totalOrders.textContent = data.stats.total_orders;
            if (pendingSales) pendingSales.textContent = `$${data.stats.pending_sales}`;
            if (growth) growth.textContent = `${data.stats.growth}%`;
        } else {
            showErrorToast(data.message || 'Failed to load stats');
        }
    })
    .catch(error => {
        console.error('Error fetching stats:', error);
        showErrorToast('Failed to load stats: ' + error.message);
    });
}

// View sale details
function viewSaleDetails(id) {
    fetch(`{{ route('superadmin.sales.show', '') }}/${id}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
        return response.json();
    })
    .then(data => {
        if (data.success) {
            document.getElementById('viewOrderId').textContent = data.sale.order_id;
            document.getElementById('viewCustomer').textContent = data.sale.customer;
            document.getElementById('viewDate').textContent = data.sale.date;
            document.getElementById('viewItems').textContent = data.sale.items;
            document.getElementById('viewAmount').textContent = data.sale.amount;
            document.getElementById('viewTotal').textContent = `$${data.sale.total}`;
            document.getElementById('viewPayment').textContent = data.sale.payment;
            
            const viewStatus = document.getElementById('viewStatus');
            if (viewStatus) viewStatus.innerHTML = getStatusBadgeHtml(data.sale.status);

            document.getElementById('viewErrorContainer').classList.add('d-none');

            const viewModal = new bootstrap.Modal(document.getElementById('viewDetailsModal'));
            viewModal.show();
        } else {
            document.getElementById('viewErrorMessage').textContent = data.message || 'Failed to load sale details';
            document.getElementById('viewErrorContainer').classList.remove('d-none');
            const viewModal = new bootstrap.Modal(document.getElementById('viewDetailsModal'));
            viewModal.show();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('viewErrorMessage').textContent = 'An error occurred while loading the sale details';
        document.getElementById('viewErrorContainer').classList.remove('d-none');
        const viewModal = new bootstrap.Modal(document.getElementById('viewDetailsModal'));
        viewModal.show();
    });
}

// Delete sale function (was missing from original code)
function deleteSale(id) {
    if (!confirm('Are you sure you want to delete this sale?')) return;
    
    fetch(`{{ route('superadmin.sales.destroy', '') }}/${id}`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
    .then(response => {
        if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const row = document.querySelector(`tr[data-id="${id}"]`);
            if (row) row.remove();
            
            // Check if table is empty and show no records message
            const tbody = document.getElementById('salesTableBody');
            if (tbody && tbody.children.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4">No sales records found</td></tr>';
            }
            
            updateStatCards();
            showSuccessToast(data.message);
        } else {
            showErrorToast(data.message || 'Failed to delete sale');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showErrorToast('An error occurred while deleting the sale: ' + error.message);
    });
}

// Add new sale submission
const newSaleForm = document.getElementById('newSaleForm');
if (newSaleForm) {
    newSaleForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.textContent;
        clearFormErrors();
        submitBtn.disabled = true;
        submitBtn.textContent = 'Saving...';
        submitBtn.classList.add('btn-loading');

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
            return response.json();
        })
        .then(data => {
            if (data.success) {
                const tbody = document.getElementById('salesTableBody');
                const noRecordsRow = tbody.querySelector('td[colspan="8"]');
                if (noRecordsRow) {
                    noRecordsRow.parentElement.remove();
                }
                const newRow = document.createElement('tr');
                newRow.setAttribute('data-id', data.sale.id);
                newRow.innerHTML = `
                    <td class="order-id">${data.sale.order_id}</td>
                    <td class="customer"><span class="customer-icon"><i class="bi bi-person-fill"></i></span>${data.sale.customer}</td>
                    <td class="date">${data.sale.date}</td>
                    <td class="item">${data.sale.items} x${data.sale.amount}</td>
                    <td class="text-success">$${parseFloat(data.sale.total).toFixed(2)}</td>
                    <td class="payment">${data.sale.payment}</td>
                    <td>${getStatusBadgeHtml(data.sale.status)}</td>
                    <td class="text-end">
                        <i class="bi bi-eye text-info me-2" style="cursor: pointer;" title="View Details"></i>
                        <i class="bi bi-trash text-danger me-2" style="cursor: pointer;" title="Delete" onclick="deleteSale(${data.sale.id})"></i>
                        <i class="bi bi-printer-fill printer-icon" style="cursor: pointer;" title="Print"></i>
                    </td>
                `;
                tbody.insertBefore(newRow, tbody.firstChild);

                // Add event listeners to new row
                newRow.querySelector('.bi-eye').addEventListener('click', function() {
                    viewSaleDetails(data.sale.id);
                });
                
                newRow.querySelector('.printer-icon').addEventListener('click', function() {
                    printSale(data.sale.id);
                });

                updateStatCards();
                bootstrap.Modal.getInstance(document.getElementById('addItemModal')).hide();
                form.reset();
                showSuccessToast(data.message);
            } else {
                showErrorToast(data.message || 'Failed to save sale');
                if (data.errors) {
                    displayFormErrors(data.errors);
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showErrorToast(error.message || 'An error occurred while saving the sale');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
            submitBtn.classList.remove('btn-loading');
        });
    });
}

// Print sale function
function printSale(id) {
    fetch(`{{ route('superadmin.sales.show', '') }}/${id}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const sale = data.sale;
            const printWindow = window.open('', '', 'height=700,width=900');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Sale Details - ${sale.order_id}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 40px; color: #333; }
                        h2 { text-align: center; color: #1a2035; }
                        .details { width: 100%; border-collapse: collapse; margin-top: 20px; }
                        .details th, .details td { border: 1px solid #ddd; padding: 12px 15px; text-align: left; }
                        .details th { background-color: #1a2035; color: white; }
                        .details tr:nth-child(even) { background-color: #f9f9f9; }
                        .total { font-weight: bold; color: #28a745; }
                        .footer { margin-top: 30px; text-align: center; font-size: 0.9em; color: #777; }
                    </style>
                </head>
                <body>
                    <h2>Sale Details</h2>
                    <table class="details">
                        <tr><th>Order ID</th><td>${sale.order_id}</td></tr>
                        <tr><th>Customer</th><td>${sale.customer}</td></tr>
                        <tr><th>Date</th><td>${sale.date}</td></tr>
                        <tr><th>Items</th><td>${sale.items} x${sale.amount}</td></tr>
                        <tr><th>Amount</th><td>${sale.amount}</td></tr>
                        <tr><th>Total</th><td class="total">$${sale.total}</td></tr>
                        <tr><th>Payment</th><td>${sale.payment}</td></tr>
                        <tr><th>Status</th><td>${sale.status}</td></tr>
                    </table>
                    <div class="footer">Generated by Luxury Gems Sales System</div>
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
        } else {
            showErrorToast(data.message || 'Failed to load sale details for printing');
        }
    })
    .catch(error => {
        console.error('Print error:', error);
        showErrorToast('Failed to load sale details for printing: ' + error.message);
    });
}

// Export sales
function exportSales() {
    window.location.href = "{{ route('superadmin.superadmin.sales.export') }}";
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateStatCards();
    const dateInput = document.getElementById('date');
    if (dateInput && !dateInput.value) {
        dateInput.value = new Date().toISOString().split('T')[0];
    }

    // View details click handler
    document.querySelectorAll('.bi-eye').forEach(icon => {
        icon.addEventListener('click', function() {
            const saleId = this.closest('tr').getAttribute('data-id');
            viewSaleDetails(saleId);
        });
    });

    // Print handler
    document.querySelectorAll('.printer-icon').forEach(icon => {
        icon.addEventListener('click', function() {
            const saleId = this.closest('tr').getAttribute('data-id');
            printSale(saleId);
        });
    });

    // Client-side search for mobile
    const searchInput = document.getElementById('orderSearch');
    const mobileSearchInput = document.getElementById('mobileOrderSearch');
    const table = document.querySelector('.table tbody');
    
    if (table) {
        const rows = table.querySelectorAll('tr');

        [searchInput, mobileSearchInput].forEach(input => {
            if (input) {
                input.addEventListener('keyup', function() {
                    const query = this.value.toLowerCase();
                    rows.forEach(row => {
                        const orderId = row.querySelector('.order-id')?.textContent.toLowerCase() || '';
                        const customer = row.querySelector('.customer')?.textContent.toLowerCase() || '';
                        const date = row.querySelector('.date')?.textContent.toLowerCase() || '';
                        const item = row.querySelector('.item')?.textContent.toLowerCase() || '';
                        const total = row.querySelector('.text-success')?.textContent.toLowerCase() || '';
                        const payment = row.querySelector('.payment')?.textContent.toLowerCase() || '';
                        const status = row.querySelector('td:nth-child(7)')?.textContent.toLowerCase() || '';

                        if (
                            orderId.includes(query) ||
                            customer.includes(query) ||
                            date.includes(query) ||
                            item.includes(query) ||
                            total.includes(query) ||
                            payment.includes(query) ||
                            status.includes(query)
                        ) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
        });
    }
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('currentYear').textContent = new Date().getFullYear();
});
    // Monthly Revenue Chart - Fixed with sample data
    const monthlyRevenueCtx = document.getElementById('monthlyRevenueChart');
    if (monthlyRevenueCtx) {
        new Chart(monthlyRevenueCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Revenue',
                    data: [12000, 19000, 15000, 25000, 22000, 30000, 28000, 35000, 32000, 40000, 38000, 45000],
                    backgroundColor: 'rgba(255, 255, 0, 0.2)',
                    borderColor: 'yellow',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: 'yellow',
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                plugins: { 
                    legend: { 
                        display: false 
                    } 
                },
                scales: {
                    x: { 
                        ticks: { color: 'white' }, 
                        grid: { color: '#333' } 
                    },
                    y: { 
                        ticks: { color: 'white' }, 
                        grid: { color: '#333' } 
                    }
                }
            }
        });
    }

    // Reset form when modal is closed
    const addItemModal = document.getElementById('addItemModal');
    if (addItemModal) {
        addItemModal.addEventListener('hidden.bs.modal', function() {
            const form = document.getElementById('newSaleForm');
            if (form) {
                form.reset();
                form.action = '{{ route("superadmin.sales.store") }}';
                form.method = 'POST';
                form.querySelector('input[name="_method"]')?.remove();
                clearFormErrors();
                
                const dateInput = document.getElementById('date');
                if (dateInput) {
                    dateInput.value = new Date().toISOString().split('T')[0];
                }
            }
            
            const modalTitle = document.querySelector('#addItemModal .modal-title');
            if (modalTitle) {
                modalTitle.textContent = 'Add New Sale';
            }
        });
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const bell = document.getElementById('salesNotificationBell');
    const dropdown = document.getElementById('salesNotificationDropdown');
    const list = document.getElementById('salesNotifList');
    const countEl = document.getElementById('salesNotificationCount');
    const markAllBtn = document.getElementById('salesMarkAllRead');

    const fetchUrl = '{{ route("superadmin.superadmin.notifications.sales") }}';
    const markReadUrl = '{{ route("superadmin.superadmin.notifications.sales.markAsRead", 0) }}'.replace('/0','');

    let notifications = [];
    let dropdownOpen = false;

    function timeAgo(iso) {
        const diff = Math.floor((Date.now() - new Date(iso).getTime()) / 1000);
        if(diff < 60) return `${diff}s`;
        if(diff < 3600) return `${Math.floor(diff/60)}m`;
        if(diff < 86400) return `${Math.floor(diff/3600)}h`;
        return `${Math.floor(diff/86400)}d`;
    }

    function render() {
        list.innerHTML = '';
        if (!notifications.length) {
            list.innerHTML = '<div class="list-group-item text-center text-muted">No notifications</div>';
        } else {
            notifications.forEach(n => {
                const item = document.createElement('button');
                item.className = 'list-group-item list-group-item-action ' + (n.is_read ? '' : 'notif-unread');
                item.innerHTML = `
                    <div>${n.message}</div>
                    <div class="text-muted small">${timeAgo(n.created_at)} • ${new Date(n.created_at).toLocaleString()}</div>
                `;
                item.addEventListener('click', () => markSingleRead(n));
                list.appendChild(item);
            });
        }

        // Update badge
        const unread = notifications.filter(n => !n.is_read).length;
        countEl.hidden = unread === 0;
        countEl.textContent = unread > 99 ? '99+' : unread;

        document.getElementById('salesNotifUpdated').textContent = new Date().toLocaleTimeString();
    }

    async function loadNotifications() {
        try {
            const res = await fetch(fetchUrl, { headers: { 'Accept':'application/json' } });
            const data = await res.json();

            // Merge existing read status with new notifications
            const existing = {};
            notifications.forEach(n => existing[n.id] = n.is_read);

            notifications = data.notifications.sort((a,b) => new Date(b.created_at) - new Date(a.created_at))
                                              .map(n => ({ ...n, is_read: existing[n.id] ?? n.is_read }));

            render();
        } catch(err) { console.error('Failed to load notifications', err); }
    }

    async function markSingleRead(noti) {
        if(noti.is_read) return;
        noti.is_read = true;
        render();
        try {
            await fetch(`${markReadUrl}/${noti.id}`, {
                method: 'POST',
                headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' }
            });
        } catch(err) { console.warn('Mark single read failed', err); }
    }

    async function markAllRead() {
        const unreadIds = notifications.filter(n => !n.is_read).map(n => n.id);
        if(!unreadIds.length) return;
        notifications = notifications.map(n => ({...n, is_read:true}));
        render();
        try {
            await Promise.all(unreadIds.map(id =>
                fetch(`${markReadUrl}/${id}`, {
                    method:'POST',
                    headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'}
                })
            ));
        } catch(err){ console.warn('Mark all failed', err); }
    }

    bell.addEventListener('click', async () => {
        dropdownOpen = !dropdownOpen;
        dropdown.style.display = dropdownOpen ? 'block' : 'none';
        if(dropdownOpen) await loadNotifications();
    });

    markAllBtn.addEventListener('click', markAllRead);

    // Auto-refresh every 20 seconds
    setInterval(loadNotifications, 20000);

    loadNotifications();
});
document.addEventListener('DOMContentLoaded', () => {
    // Example: dynamically fetch from backend using AJAX
    // For demo, let's generate random percentages
    const monthly = Math.floor(Math.random() * 101);   // 0 - 100%
    const quarterly = Math.floor(Math.random() * 101);
    const annual = Math.floor(Math.random() * 101);

    // Update text
    document.getElementById('monthlyTarget').textContent = monthly + '%';
    document.getElementById('quarterlyTarget').textContent = quarterly + '%';
    document.getElementById('annualTarget').textContent = annual + '%';

    // Update progress bars
    const updateBar = (barId, value) => {
        const bar = document.getElementById(barId);
        bar.style.width = value + '%';
        bar.setAttribute('aria-valuenow', value);
    }

    updateBar('monthlyTargetBar', monthly);
    updateBar('quarterlyTargetBar', quarterly);
    updateBar('annualTargetBar', annual);
});
</script>
</body>
</html>