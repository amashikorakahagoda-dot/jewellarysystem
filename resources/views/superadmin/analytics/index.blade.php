<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 90px 20px 20px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .main-content.expanded {
            margin-left: 0;
        }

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
        .stat-label { font-size: 1.6rem; font-weight: 700; color: #ffffffff; margin-bottom: 5px; }
        .stat-value { font-size: 0.85rem; color: var(--text-color, #797979ff); }
        .stat-icon { font-size: 1.4rem; display: flex; align-items: center; justify-content: center; width: 50px; height: 50px; border-radius: 50%; }

        .sidebar-toggle { background: none; border: none; color: white; font-size: 1.5rem; margin-right: 15px; display: none; }
        .time-btn { padding: 5px 12px; margin-left: 5px; border: none; border-radius: 5px; background-color: #333; color: #fff; cursor: pointer; }
        .time-btn.active { background-color: #007bff; color: #fff; }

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

        .custom-table td .status-below-target {
            color: red !important;
            background-color: rgba(255,0,0,0.1) !important;
            padding: 2px 6px; border-radius: 4px;
        }

        .category-btn, .store-btn {
            background-color: #070c17ff;
            color: white;
            border: none;
            padding: 8px 16px;
            margin-right: 5px;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s, color 0.3s;
            outline: none;
        }

        .category-btn:hover, .store-btn:hover {
            background-color: #381b02ff;
            color: yellow;
        }

        .category-btn.active, .store-btn.active {
            background-color: #381b02ff !important;
            color: yellow !important;
            border: none !important;
            box-shadow: none !important;
            outline: none !important;
        }

        .pagination-container { display: flex; align-items: center; justify-content: space-between; color: #545454ff; margin: 1rem 0; flex-wrap: wrap; }
        .pagination .page-link { background-color: #000; color: #fff; border: 1px solid #2a2a2a; transition: all 0.2s; }
        .pagination .page-link:hover { background-color: #ffc107; color: #1a1a1a; }
        .pagination .page-item + .page-item { margin-left: 0.25rem; }

        .revenue-alerts-container { display: flex; gap: 20px; margin-bottom: 20px; }
        .revenue-chart-container { flex: 1; min-width: 0; }
        .alerts-container { width: 320px; flex-shrink: 0; }

        .placeholder-white::placeholder {
            color: #fff;
            opacity: 1;
        }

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
                <li class="nav-item"><a class="nav-link" href="{{ url('/superadmin/dashboard') }}"><i class="bi bi-house"></i><span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/superadmin/accounts') }}"><i class="bi bi-person"></i><span>Accounts</span></a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/superadmin/inventory') }}"><i class="bi bi-box"></i><span>Inventory</span></a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/superadmin/sales') }}"><i class="bi bi-cart"></i><span>Sales</span></a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/superadmin/products') }}"><i class="bi bi-bag-plus me-2"></i><span>Products</span></a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/superadmin/users') }}"><i class="bi bi-people me-2"></i><span>User Management</span></a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ url('/superadmin/analytics') }}"><i class="bi bi-bar-chart-line me-2"></i><span>Analytics</span></a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/superadmin/settings') }}"><i class="bi bi-gear me-2"></i><span>Settings</span></a></li>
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
    <form role="search" onsubmit="handleMobileSearch(event)" class="d-flex">
        <input type="search" name="q" class="form-control form-control-sm text-white border-0 placeholder-white flex-grow-1"
               placeholder="Search..." style="background-color: #070c17ff; min-width: 0;"
               aria-label="Mobile Search" autocomplete="off">
        <button type="submit" class="btn btn-sm ms-1" style="background-color: #070c17ff; color: #fff; border: 1px solid #ccc;">
            <i class="bi bi-search"></i>
        </button>
    </form>
</div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4" id="topbar">
    <button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
    <div class="d-flex align-items-center">
        <h4 class="mb-0 text-white">Analytics Dashboard</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <form class="d-flex w-100 w-md-auto d-mobile-none">
            <input type="text" class="form-control form-control-sm text-white border-0 placeholder-white"
                   placeholder="Search..."
                   style="min-width: 150px; background-color: #070c17ff;">
        </form>

        
     <!-- Notifications Dropdown -->
<div class="dropdown">
    <div class="topbar-icon position-relative" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="cursor:pointer;">
        <i class="bi bi-bell fs-5 text-white"></i>
        @if($notifications->where('is_read', false)->count() > 0)
            <span class="notification-badge d-inline-block rounded-circle" 
                  style="width: 10px; height: 10px; background-color: #ffc107; position: absolute; top: 0; right: 0;"></span>
        @endif
    </div>

    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow" 
        aria-labelledby="notificationDropdown" 
        style="width: 300px; max-height: 400px; overflow-y: auto;">
        
        @forelse($notifications as $notification)
            <li>
                <a class="dropdown-item mark-as-read {{ $notification->is_read ? '' : 'bg-dark' }}" 
                   href="#" 
                   data-notification-id="{{ $notification->id }}">
                    <strong>{{ ucfirst($notification->type) }} Notification</strong><br>
                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                    <p style="margin: 0; font-size: 0.9rem;">{{ $notification->message }}</p>
                </a>
            </li>
        @empty
            <li class="dropdown-item text-center">No notifications</li>
        @endforelse

        @if($notifications->count() > 0)
            <li><hr class="dropdown-divider"></li>
            <li>
                <a class="dropdown-item text-center text-warning mark-all-read" href="#">
                    Mark all as read
                </a>
            </li>
        @endif
    </ul>
</div>


        <!-- User Dropdown -->
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="d-flex justify-content-center align-items-center rounded-circle"
                     style="width:35px; height:35px; background-color:#070c17ff; color: #ffc107; margin-right:8px;">
                    <i class="bi bi-person-fill" style="font-size:20px;"></i>
                </div>
                <div class="d-flex flex-column">
                    <span class="d-none d-md-inline">Yashy Silva</span>
                    <small class="text-warning" style="font-size:0.75rem;">superadmin</small>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="dropdownUser">
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-right me-2"></i>Sign out</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Main Content -->
<main class="main-content mt-5 mt-md-4" id="mainContent">
    <div class="container-fluid">
        <div class="row">
            <!-- Dashboard Controls -->
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <form action="{{ url('superadmin/analytics') }}" method="GET">
                        <input type="hidden" name="filter" value="monthly">
                        <button type="submit" class="btn d-flex align-items-center {{ $filter === 'monthly' ? 'active' : '' }}"
                                style="background-color: #070c17ff; color: #fff; border: 1px solid #ccc;">
                            Monthly <i class="bi bi-calendar-month me-1" style="color: #ccc;"></i>
                        </button>
                    </form>
                    <button type="button" class="btn d-flex align-items-center"
                            style="background-color: #070c17ff; color: #fff; border: 1px solid #ccc;">
                        All Stores <i class="bi bi-funnel me-1" style="color: #ccc;"></i>
                    </button>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn d-flex align-items-center"
            style="background-color: #070c17ff; color: #fff; border: 1px solid #ccc;"
            onclick="window.location.reload()">
        <i class="bi bi-arrow-clockwise me-1" style="color: #ccc;"></i> Refresh
    </button>
                    <button type="button" class="btn d-flex align-items-center"
                            style="background-color: #070c17ff; color: #fff; border: 1px solid #ccc;"
                            onclick="generateReport();">
                        <i class="bi bi-download me-1" style="color: #ccc;"></i> Export
                    </button>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="row g-4 justify-content-start">
                <!-- Card 1 - Total Sales -->
                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card h-100 p-4 position-relative" style="background-color: #000000ff; color: white;">
                        <div class="d-flex flex-column align-items-start">
                            <div class="icon-wrapper bg-primary text-white d-flex align-items-center justify-content-center rounded-circle mb-3"
                                 style="width: 50px; height: 50px;">
                                <i class="bi bi-currency-dollar fs-5"></i>
                            </div>
                            <div class="stat-label fs-4 fw-bold">${{ number_format($totalSales, 1) }}{{ $totalSales >= 1000000 ? 'M' : ($totalSales >= 1000 ? 'K' : '') }}</div>
                            <div class="stat-value mb-1">Total Sales</div>
                        </div>
                        <div class="stat-change {{ $growthPercentage >= 0 ? 'text-success' : 'text-danger' }} fs-6 position-absolute" style="top: 40px; right: 20px;">
                            {{ $growthPercentage >= 0 ? '↑' : '↓' }} {{ number_format(abs($growthPercentage), 1) }}%
                        </div>
                    </div>
                </div>

                <!-- Card 2 - Total Customers -->
                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card h-100 p-4 position-relative" style="background-color: #000000ff; color: white;">
                        <div class="d-flex flex-column align-items-start">
                            <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle mb-3"
                                 style="width: 50px; height: 50px; background-color: #381b02ff; color: #ffc107;">
                                <i class="bi bi-people fs-5"></i>
                            </div>
                            <div class="stat-label fs-4 fw-bold">{{ number_format($totalCustomers) }}</div>
                            <div class="stat-value mb-1">Total Customers</div>
                        </div>
                        <div class="stat-change text-success fs-6 position-absolute" style="top: 40px; right: 20px;">↑ 8.3%</div>
                    </div>
                </div>

                <!-- Card 3 - Inventory Items -->
                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card h-100 p-4 position-relative" style="background-color: #000000ff; color: white;">
                        <div class="d-flex flex-column align-items-start">
                            <div class="icon-wrapper text-white d-flex align-items-center justify-content-center rounded-circle mb-3"
                                 style="width: 50px; height: 50px; background-color: purple;">
                                <i class="bi bi-box fs-5"></i>
                            </div>
                            <div class="stat-label fs-4 fw-bold">{{ number_format($totalInventoryItems) }}</div>
                            <div class="stat-value mb-1">Inventory Items</div>
                        </div>
                        <div class="stat-change {{ $stockSummary['net_change'] >= 0 ? 'text-success' : 'text-danger' }} fs-6 position-absolute" style="top: 40px; right: 20px;">
                            {{ $stockSummary['net_change'] >= 0 ? '↑' : '↓' }} {{ number_format(abs($stockSummary['net_change'] / ($stockSummary['stock_in'] + $stockSummary['stock_out'] ?: 1) * 100), 1) }}%
                        </div>
                    </div>
                </div>

                <!-- Card 4 - Net Profit -->
                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card h-100 p-4 position-relative" style="background-color: #000000ff; color: white;">
                        <div class="d-flex flex-column align-items-start">
                            <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle mb-3"
                                 style="width: 50px; height: 50px; background-color: #2ecc71; color: white;">
                                <i class="bi bi-graph-up-arrow fs-5"></i>
                            </div>
                            <div class="stat-label fs-4 fw-bold">${{ number_format($netProfit/1000, 0) }}K</div>
                            <div class="stat-value mb-1">Net Profit</div>
                        </div>
                        <div class="stat-change text-success fs-6 position-absolute" style="top: 40px; right: 20px;">↑ 15.7%</div>
                    </div>
                </div>
            </div>

            <!-- Revenue & Sales Distribution -->
            <div class="d-flex flex-wrap gap-3 align-items-stretch">
                <!-- Sales Trend -->
                <div class="card p-3 flex-fill" style="background-color: #000; border-radius: 10px; min-width: 300px; max-width: 50%;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 style="color: #fff; margin: 0; display: flex; align-items: center;">
                            <i class="bi bi-graph-up" style="color: #0d6efd; margin-right: 5px;"></i>
                            Sales Trend
                        </h6>
                        <div>
                            <button class="time-btn active" data-type="Revenue">Revenue</button>
                            <button class="time-btn" data-type="Orders">Orders</button>
                            <button class="time-btn" data-type="Profit">Profit</button>
                        </div>
                    </div>
                    <hr style="border-top: 1px solid #333; margin-bottom: 15px;">
                    <canvas id="salesTrendChart" style="width: 100%; height: 100%;"></canvas>
                    <div class="row text-center mt-3 g-2">
                        <div class="col-4">
                            <div class="card text-white p-3" style="background-color: #070c17ff; border: none; text-align: left;">
                                <h6>Total Revenue</h6>
                                <p style="font-size: 1.5rem; font-weight: bold;">${{ number_format($totalSales, 0) }}</p>
                                <p style="font-size: 1rem; display: flex; align-items: center; gap: 5px; justify-content: flex-start;">
                                    <i class="bi bi-arrow-up text-success"></i> {{ number_format($growthPercentage, 1) }}%
                                </p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card text-white p-3" style="background-color: #070c17ff; border: none; text-align: left;">
                                <h6>Total Orders</h6>
                                <p style="font-size: 1.5rem; font-weight: bold;">{{ number_format($totalCustomers) }}</p>
                                <p style="font-size: 1rem; display: flex; align-items: center; gap: 5px; justify-content: flex-start;">
                                    <i class="bi bi-arrow-up text-success"></i> 8.2%
                                </p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card text-white p-3" style="background-color: #070c17ff; border: none; text-align: left;">
                                <h6>Avg. Order Value</h6>
                                <p style="font-size: 1.5rem; font-weight: bold;">${{ number_format($totalSales / ($totalCustomers ?: 1), 0) }}</p>
                                <p style="font-size: 1rem; display: flex; align-items: center; gap: 2px; justify-content: flex-start;">
                                    <i class="bi bi-arrow-up text-success"></i> 3.7%
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sales Distribution -->
                <div class="card p-3 flex-fill" style="background-color: #000; border-radius: 10px; min-width: 300px; max-width: 50%;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 style="color: #fff; display: flex; align-items: center; gap: 8px;">
                            <i class="bi bi-pie-chart-fill" style="color: #FFD700;"></i>
                            Sales Distribution
                        </h6>
                        <div>
                            <button class="category-btn btn me-2 active">By Category</button>
                            <button class="store-btn btn">By Store</button>
                        </div>
                    </div>
                    <hr style="border-top: 1px solid #333; margin-bottom: 15px;">
                    <canvas id="salesPieChart" style="height: 200px;"></canvas>
                    <div class="mt-3" style="display: flex; flex-direction: column; gap: 8px;" id="salesLegend">
                        @if ($topSellingProducts->isEmpty())
                            <div style="color: #fff; text-align: center;">No product sales data available</div>
                        @else
                            @foreach ($topSellingProducts as $index => $product)
                                <div style="display: flex; gap: 20px;">
                                    <div style="color: #fff;">
                                        <p style="margin: 0; display: flex; align-items: center; gap: 10px; color: #fff;">
                                            <span style="width:12px; height:12px; background-color: {{ ['#FFD700', '#0d6efd', '#a020f0', '#00c853', '#FF5733', '#33FF57', '#3357FF', '#F3FF33'][$index % 8] }}; border-radius:50%; display:inline-block;"></span>
                                            <span style="margin-right: {{ 167 - (strlen($product->items) * 5) }}px;">{{ $product->items }}</span>
                                            <span>{{ number_format(($product->revenue / ($topSellingProducts->sum('revenue') ?: 1)) * 100, 1) }}%</span>
                                        </p>
                                        <div style="background-color:#333; width:275px; height:8px; border-radius:4px; overflow:hidden; margin-top:6px;">
                                            <div style="width:{{ ($product->revenue / ($topSellingProducts->sum('revenue') ?: 1)) * 100 }}%; height:100%; background-color: {{ ['#FFD700', '#0d6efd', '#a020f0', '#00c853', '#FF5733', '#33FF57', '#3357FF', '#F3FF33'][$index % 8] }};"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <!-- Top Selling Products -->
            <div class="card card-dark mt-3 p-3">
                <div class="d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom border-secondary">
                    <h6 class="text-white m-0">Top Selling Products</h6>
                    <a href="{{ url('/superadmin/products') }}" class="text-warning fw-semibold" style="text-decoration: none;">
                        View all products
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0 custom-table" style="background-color:#000;">
                        <thead class="custom-thead">
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Units Sold</th>
                                <th>Revenue</th>
                                <th>Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($topSellingProducts as $index => $product)
                                <tr>
                                    <td style="background-color:#333; color:white; padding:8px;">
                                        <i class="bi bi-box"
                                           style="color: yellow; background-color: #333; padding: 10px; border-radius: 50%; margin-right: 5px; display: inline-flex; align-items: center; justify-content: center; width: 35px; height: 35px;"></i>
                                        {{ $product->items}}
                                    </td>
                                    <td>{{ $product->category }}</td>
                                    <td style="color:white;">{{ number_format($product->total_sold) }}</td>
                                    <td style="color: #ddbb00ff;">${{ number_format($product->revenue) }}</td>
                                    <td style="color:{{ $index % 2 == 0 ? 'green' : 'red' }};">
                                        <i class="bi bi-arrow-{{ $index % 2 == 0 ? 'up' : 'down' }} me-1"></i>{{ $index % 2 == 0 ? 'Up' : 'Down' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Store Performance -->
            <div class="card card-dark mt-3 p-3" style="background-color:#000;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="text-white mb-0">Store Performance</h6>
                    <a href="#" class="text-warning fw-semibold" style="text-decoration: none; cursor: pointer;" onclick="generateReport();">
                        Generate Detailed Report
                    </a>
                </div>
                <hr class="border-light">
                <div class="d-flex mt-3 align-items-start" style="gap: 20px;">
                    <div class="flex-fill" style="position: relative; height: 770px;">
                        <canvas id="storePerformanceChart" style="height:110%; width:100%;"></canvas>
                    </div>
                    <div style="width:300px;">
                        <h6 style="color:white; margin-bottom:15px;">Performance Ranking</h6>
                        @foreach ($salesByStore as $index => $store)
                            <div class="card text-white mb-2"
                                 style="background-color:#070c17; position:relative; padding:20px; width:350px; transform: translateX(-50px);">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="d-flex align-items-center">
                                        <div style="background-color:#1a2332; color:#fff; border-radius:50%; width:28px; height:28px; display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:bold; margin-right:10px;">
                                            {{ $index + 1 }}
                                        </div>
                                        <span style="white-space:nowrap; font-size:16px; font-weight:500;">{{ $store['store'] }}</span>
                                    </div>
                                    <span style="color:#f1c40f; font-size:16px; font-weight:bold;">${{ number_format($store['amount']) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mt-2" style="font-size:14px;">
                                    <span>Transactions</span>
                                    <span>Avg. Order</span>
                                </div>
                                <div class="d-flex justify-content-between" style="font-weight:bold; font-size:15px;">
                                    <span>{{ number_format($store['amount'] / ($store['amount'] / 1000)) }}</span>
                                    <span>${{ number_format($store['amount'] / ($store['amount'] / 1000)) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- If not already included -->
<script>
    // Sidebar toggle functionality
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

    document.querySelectorAll('.sidebar-menu .nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) {
                toggleSidebar();
            }
        });
    });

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

    // Store Performance Chart
    const storePerformanceChart = new Chart(document.getElementById('storePerformanceChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: @json($salesByStore->pluck('store')),
            datasets: [{
                label: 'Sales ($)',
                data: @json($salesByStore->pluck('amount')),
                backgroundColor: ['#6f42c1', 'green', 'blue', '#fd7e14', '#ffc107'],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `$${context.raw.toLocaleString()}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: '#ccc' },
                    grid: { color: '#444' }
                },
                x: {
                    ticks: { color: '#ccc' },
                    grid: { display: false }
                }
            }
        }
    });

    // Sales Distribution Pie Chart
    const productData = {
        labels: @json($topSellingProducts->pluck('items')),
        datasets: [{
            label: 'Sales by Product',
            data: @json($topSellingProducts->pluck('revenue')),
            backgroundColor: ['#FFD700', '#0d6efd', '#a020f0', '#00c853', '#FF5733', '#33FF57', '#3357FF', '#F3FF33'],
            borderColor: ['#FFD700', '#0d6efd', '#a020f0', '#00c853', '#FF5733', '#33FF57', '#3357FF', '#F3FF33'],
            borderWidth: 1
        }]
    };

    const storeData = {
        labels: @json($salesByStore->pluck('store')),
        datasets: [{
            label: 'Sales by Store',
            data: @json($salesByStore->pluck('amount')),
            backgroundColor: ['#FF5733', '#33FF57', '#3357FF', '#F3FF33', '#FFD700', '#0d6efd', '#a020f0', '#00c853'],
            borderColor: ['#FF5733', '#33FF57', '#3357FF', '#F3FF33', '#FFD700', '#0d6efd', '#a020f0', '#00c853'],
            borderWidth: 1
        }]
    };

    let pieChart = new Chart(document.getElementById('salesPieChart'), {
        type: 'pie',
        data: productData,
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { color: '#fff' } },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let total = context.dataset.data.reduce((a, b) => a + b, 0);
                            let percentage = ((context.raw / total) * 100).toFixed(1);
                            return `${context.label}: $${context.raw.toLocaleString()} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });

    const categoryBtn = document.querySelector('.category-btn');
    const storeBtn = document.querySelector('.store-btn');
    const salesLegend = document.getElementById('salesLegend');

    categoryBtn.addEventListener('click', () => {
        categoryBtn.classList.add('active');
        storeBtn.classList.remove('active');
        pieChart.data = productData;
        pieChart.update();
        salesLegend.innerHTML = @json($topSellingProducts).length === 0 ? '<div style="color: #fff; text-align: center;">No product sales data available</div>' :
            @json($topSellingProducts).map((item, index) => `
                <div style="display: flex; gap: 20px;">
                    <div style="color: #fff;">
                        <p style="margin: 0; display: flex; align-items: center; gap: 10px; color: #fff;">
                            <span style="width:12px; height:12px; background-color: ${['#FFD700', '#0d6efd', '#a020f0', '#00c853', '#FF5733', '#33FF57', '#3357FF', '#F3FF33'][index % 8]}; border-radius:50%; display:inline-block;"></span>
                            <span style="margin-right: ${167 - (item.items.length * 5)}px;">${item.items}</span>
                            <span>${((item.revenue / @json($topSellingProducts->sum('revenue')) * 100) || 0).toFixed(1)}%</span>
                        </p>
                        <div style="background-color:#333; width:275px; height:8px; border-radius:4px; overflow:hidden; margin-top:6px;">
                            <div style="width:${(item.revenue / @json($topSellingProducts->sum('revenue')) * 100) || 0}%; height:100%; background-color: ${['#FFD700', '#0d6efd', '#a020f0', '#00c853', '#FF5733', '#33FF57', '#3357FF', '#F3FF33'][index % 8]};"></div>
                        </div>
                    </div>
                </div>
            `).join('');
    });

    storeBtn.addEventListener('click', () => {
        storeBtn.classList.add('active');
        categoryBtn.classList.remove('active');
        pieChart.data = storeData;
        pieChart.update();
        salesLegend.innerHTML = @json($salesByStore).length === 0 ? '<div style="color: #fff; text-align: center;">No store sales data available</div>' :
            @json($salesByStore).map((item, index) => `
                <div style="display: flex; gap: 20px;">
                    <div style="color: #fff;">
                        <p style="margin: 0; display: flex; align-items: center; gap: 10px; color: #fff;">
                            <span style="width:12px; height:12px; background-color: ${['#FF5733', '#33FF57', '#3357FF', '#F3FF33', '#FFD700', '#0d6efd', '#a020f0', '#00c853'][index % 8]}; border-radius:50%; display:inline-block;"></span>
                            <span style="margin-right: ${167 - (item.store.length * 5)}px;">${item.store}</span>
                            <span>${parseFloat(item.percentage).toFixed(1)}%</span>
                        </p>
                        <div style="background-color:#333; width:275px; height:8px; border-radius:4px; overflow:hidden; margin-top:6px;">
                            <div style="width:${item.percentage}%; height:100%; background-color: ${['#FF5733', '#33FF57', '#3357FF', '#F3FF33', '#FFD700', '#0d6efd', '#a020f0', '#00c853'][index % 8]};"></div>
                        </div>
                    </div>
                </div>
            `).join('');
    });

    // Sales Trend Chart
    document.addEventListener('DOMContentLoaded', () => {
        const monthlyRevenueData = @json($monthlyRevenue);
        const chartData = {
            Revenue: monthlyRevenueData.map(item => item.revenue),
            Orders: monthlyRevenueData.map(item => item.revenue / 1000), // Placeholder: Adjust with actual order count
            Profit: monthlyRevenueData.map(item => item.revenue * 0.35)
        };
        const labels = monthlyRevenueData.map(item => item.month);

        const salesTrendChart = new Chart(document.getElementById('salesTrendChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Revenue',
                    data: chartData.Revenue,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13,110,253,0.2)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#ccc',
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        },
                        grid: { color: '#444' }
                    },
                    x: {
                        ticks: { color: '#ccc' },
                        grid: { display: false }
                    }
                }
            }
        });

        document.querySelectorAll('.time-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.time-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const type = btn.getAttribute('data-type');
                salesTrendChart.data.datasets[0].label = type;
                salesTrendChart.data.datasets[0].data = chartData[type];
                salesTrendChart.update();
            });
        });
    });

    // Inventory Card Update
    function updateInventoryCard() {
        fetch('/superadmin/inventory/stock-summary')
            .then(response => response.json())
            .then(data => {
                const totalItems = data.total_items;
                const netChange = data.net_change;
                const percentageChange = data.percentage_change;
                document.querySelector('.stat-label.fs-4.fw-bold').textContent = totalItems.toLocaleString();
                const changeElement = document.querySelector('.stat-change');
                changeElement.textContent = `${percentageChange >= 0 ? '↑' : '↓'} ${Math.abs(percentageChange).toFixed(1)}%`;
                changeElement.className = `stat-change ${percentageChange >= 0 ? 'text-success' : 'text-danger'} fs-6 position-absolute`;
            })
            .catch(error => console.error('Error updating inventory card:', error));
    }

    document.addEventListener('DOMContentLoaded', updateInventoryCard);

    // Generate PDF Report
    function generateReport() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({
            orientation: 'portrait',
            unit: 'mm',
            format: 'a4'
        });

        // Colors and fonts
        const accentColor = '#f1c40f';
        const textColor = '#e6e6e6';
        const bgColor = '#070c17';
        doc.setFont('helvetica');

        // Header
        doc.setFillColor(bgColor);
        doc.rect(0, 0, 210, 40, 'F'); // Background for header
        doc.setTextColor(accentColor);
        doc.setFontSize(20);
        doc.text('Luxury Gems - Store Performance Report', 105, 20, { align: 'center' });
        doc.setFontSize(12);
        doc.setTextColor(textColor);
        doc.text(`Generated on: ${new Date().toISOString().split('T')[0]}`, 105, 30, { align: 'center' });

        // Summary Stats
        const salesByStore = @json($salesByStore);
        const totalRevenue = salesByStore.reduce((sum, store) => sum + store.amount, 0);
        const totalOrders = salesByStore.reduce((sum, store) => sum + (store.amount / 1250), 0); // Placeholder
        const totalTransactions = salesByStore.length * 30; // Placeholder
        const avgOrderValue = totalRevenue / totalOrders;

        doc.setFillColor('#000');
        doc.rect(10, 50, 190, 30, 'F'); // Stats background
        doc.setTextColor(textColor);
        doc.setFontSize(10);
        const stats = [
            { label: 'Total Revenue', value: `$${totalRevenue.toLocaleString()}` },
            { label: 'Total Orders', value: Math.round(totalOrders).toLocaleString() },
            { label: 'Total Transactions', value: Math.round(totalTransactions).toLocaleString() },
            { label: 'Avg Order Value', value: `$${Math.round(avgOrderValue).toLocaleString()}` }
        ];
        let x = 20;
        stats.forEach(stat => {
            doc.setFontSize(12);
            doc.setFont('helvetica', 'bold');
            doc.text(stat.value, x, 60);
            doc.setFontSize(10);
            doc.setFont('helvetica', 'normal');
            doc.text(stat.label, x, 67);
            x += 47;
        });

        // Table Header
        doc.setFontSize(14);
        doc.setTextColor(accentColor);
        doc.text('Store Performance Details', 10, 90);
        doc.setLineWidth(0.5);
        doc.setDrawColor('#333');
        doc.line(10, 95, 200, 95); // Underline

        // Table
        const headers = ['Store', 'Revenue', 'Orders', 'Transactions', 'Avg Order', 'Growth %'];
        const columnWidths = [50, 30, 25, 30, 30, 25];
        let y = 100;
        doc.setFillColor('#000');
        doc.rect(10, y, 190, 8, 'F'); // Table header background
        doc.setTextColor(textColor);
        doc.setFontSize(10);
        doc.setFont('helvetica', 'bold');
        headers.forEach((header, i) => {
            doc.text(header, 10 + columnWidths.slice(0, i).reduce((a, b) => a + b, 0), y + 6);
        });

        // Table Rows
        y += 8;
        salesByStore.forEach(store => {
            const orders = store.amount / 1250; // Placeholder
            const transactions = orders / 8.33; // Placeholder
            const avgOrder = store.amount / orders;
            const growth = Math.random() > 0.5 ? `+${(Math.random() * 15).toFixed(1)}%` : `-${(Math.random() * 5).toFixed(1)}%`;
            const row = [
                store.store,
                `$${store.amount.toLocaleString()}`,
                Math.round(orders).toLocaleString(),
                Math.round(transactions).toLocaleString(),
                `$${Math.round(avgOrder).toLocaleString()}`,
                growth
            ];
            doc.setFillColor('#000');
            doc.rect(10, y, 190, 8, 'F');
            doc.setTextColor(growth.startsWith('+') ? '#00ff00' : '#ff0000');
            row.forEach((cell, i) => {
                if (i < row.length - 1) doc.setTextColor(textColor);
                doc.text(cell, 10 + columnWidths.slice(0, i).reduce((a, b) => a + b, 0), y + 6);
            });
            y += 8;
        });

        // Footer
        doc.setFillColor(bgColor);
        doc.rect(0, 270, 210, 27, 'F');
        doc.setTextColor(textColor);
        doc.setFontSize(10);
        doc.text('This report was generated automatically. For inquiries, contact superadmin@luxurygems.com', 105, 285, { align: 'center' });

        // Save PDF
        doc.save(`luxury-gems-store-report-${new Date().toISOString().split('T')[0]}.pdf`);
    }

    function refreshPage() {
    window.location.reload();
}

function handleMobileSearch(event) {
    event.preventDefault(); // Prevent default form submission
    const query = document.querySelector('input[name="q"]').value.trim();
    if (query) {
        // Redirect to search results page with query param
        window.location.href = `search.html?q=${encodeURIComponent(query)}`;
        // Alternative: For dynamic/AJAX search without reload, uncomment below and implement updateResults()
        // fetch(`/api/search?q=${encodeURIComponent(query)}`).then(response => response.json()).then(updateResults);
    }
}

$(document).ready(function() {
    // Global CSRF setup for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Function to update notifications and badge + full dropdown
    function updateNotifications() {
        $.ajax({
            url: '{{ route("superadmin.analytics.notifications") }}',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                console.log('Notifications fetched:', data);  // Debug: Check console

                // Update badge
                var unreadCount = data.filter(function(n) { return !n.is_read; }).length;
                var bellIcon = $('#notificationDropdown i.bi-bell');
                var badge = $('.notification-badge');
                if (unreadCount > 0) {
                    if (badge.length === 0) {
                        bellIcon.after('<span class="notification-badge d-inline-block rounded-circle" style="width: 10px; height: 10px; background-color: #ffc107; position: absolute; top: 0; right: 0;"></span>');
                    }
                } else {
                    badge.remove();
                }

                // Rebuild the full dropdown list
                var dropdownUl = $('#notificationDropdown + .dropdown-menu');
                if (data.length === 0) {
                    dropdownUl.html('<li class="dropdown-item text-center">No notifications</li>');
                } else {
                    var listHtml = '';
                    data.forEach(function(notification) {
                        var readClass = notification.is_read ? '' : 'bg-dark';
                        listHtml += `
                            <li>
                                <a class="dropdown-item mark-as-read ${readClass}" href="#" data-notification-id="${notification.id}">
                                    <strong>${notification.type.charAt(0).toUpperCase() + notification.type.slice(1)} Notification</strong><br>
                                    <small class="text-muted">${new Date(notification.created_at).toLocaleString()}</small>  <!-- Or use a diffForHumans lib if needed -->
                                    <p style="margin: 0; font-size: 0.9rem;">${notification.message}</p>
                                </a>
                            </li>
                        `;
                    });
                    listHtml += '<li><hr class="dropdown-divider"></li>';
                    listHtml += '<li><a class="dropdown-item text-center text-warning mark-all-read" href="#">Mark all as read</a></li>';
                    dropdownUl.html(listHtml);
                }

                // Re-bind click events after dynamic update (event delegation)
                bindNotificationEvents();
            },
            error: function(xhr, status, error) {
                console.error('Error fetching notifications:', error, xhr.responseText);  // Better logging
            }
        });
    }

    // Bind notification click events (use delegation for dynamic content)
    function bindNotificationEvents() {
        $(document).off('click', '.mark-as-read').on('click', '.mark-as-read', function(e) {
            e.preventDefault();
            var id = $(this).data('notification-id');
            var $this = $(this);
            $.ajax({
                url: '{{ route("superadmin.analytics.mark-read") }}',
                type: 'POST',
                data: { ids: [id] },
                success: function() {
                    $this.removeClass('bg-dark');
                    updateNotifications();  // Refresh everything
                },
                error: function(xhr, status, error) {
                    console.error('Error marking as read:', error);
                }
            });
        });

        $(document).off('click', '.mark-all-read').on('click', '.mark-all-read', function(e) {
            e.preventDefault();
            $.ajax({
                url: '{{ route("superadmin.analytics.mark-all-read") }}',
                type: 'POST',
                data: {},
                success: function() {
                    updateNotifications();  // Refresh everything
                },
                error: function(xhr, status, error) {
                    console.error('Error marking all as read:', error);
                }
            });
        });
    }

    // Initial bind
    bindNotificationEvents();

    // Poll every 30 seconds
    setInterval(updateNotifications, 30000);

    // Initial load
    updateNotifications();

    // ... your existing mobile search, etc. ...
});
</script>
</body>
</html>