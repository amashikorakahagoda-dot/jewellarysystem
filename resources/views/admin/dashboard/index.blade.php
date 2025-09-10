<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Luxury Gems - Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">


<style>
:root {
    --sidebar-width: 240px;
    --topbar-height: 70px;
    --accent: #f1c40f;
}
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #070c17ff;
    color: #e6e6e6;
    overflow-x: hidden;
    min-height: 100vh;
}
/* Sidebar */
.sidebar {
    width: var(--sidebar-width);
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background-color: #000;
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
    border-bottom: 1px solid #333;
    margin-bottom: 15px;
}
.sidebar-header h5 { color:#fff; }
.sidebar-header small { color: #e6b800; }
.sidebar-menu { padding: 0 15px; }
.sidebar-menu .nav-link {
    color: #494949ff;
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
    color: #e6b800;
    background-color: #070c17ff;
    border-left: 3px solid #e6b800;
}
.sidebar-menu .nav-link i { margin-right: 12px; font-size: 1.1rem; width: 24px; text-align: center; }
.sidebar-divider { border-top: 2px solid #333; margin: 15px 0; padding:0px; }
.sidebar-logout .nav-link { color: #fff; transition: all 0.3s; }
.nav-link.sidebar-logout {
    color: #ffffffff;
    transition: all 0.3s;
}

.nav-link.sidebar-logout:hover {
    color: #e6b800;
    background-color: #1a1a1a;
    border-left: 3px solid #e6b800;
}

/* Mobile Overlay for Sidebar */
.sidebar-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 999;
}

/* Notification styles */
.notification-dropdown {
    width: 320px;
    max-height: 400px;
    overflow-y: auto;
}

.notification-item {
    padding: 12px 15px;
    border-bottom: 1px solid #2a2a2a;
    transition: background-color 0.2s;
    cursor: pointer;
}

.notification-item:hover {
    background-color: #1a1a1a;
}

.notification-item.unread {
    background-color: rgba(241, 196, 15, 0.1);
}

.notification-title {
    font-weight: 600;
    color: #fff;
    margin-bottom: 5px;
    display: flex;
    justify-content: space-between;
}

.notification-time {
    font-size: 0.75rem;
    color: #aaa;
}

.notification-content {
    font-size: 0.9rem;
    color: #ccc;
}

.notification-badge {
    width: 8px;
    height: 8px;
    background-color: #ffc107;
    border-radius: 50%;
    display: inline-block;
    margin-left: 5px;
}

.empty-notifications {
    padding: 20px;
    text-align: center;
    color: #666;
}

.mark-all-read {
    padding: 10px 15px;
    text-align: center;
    border-top: 1px solid #2a2a2a;
    cursor: pointer;
    color: #ffc107;
    font-weight: 500;
}

.mark-all-read:hover {
    background-color: #1a1a1a;
}
/* Topbar */
.topbar {
    height: var(--topbar-height);
    position: fixed;
    top: 0;
    right: 0;
    left: calc(var(--sidebar-width) + 1px);
    background-color: #121212;
    z-index: 999;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    display: flex;
    align-items: center;
    padding: 0 25px;
    border-bottom: 1px solid #222;
    transition: all 0.3s ease;
}
.topbar input { width: 250px; }
.topbar-icon {
    width: 40px; height: 40px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    background-color: #1a1a1a;
    color: #aaa; margin-left: 15px;
    cursor: pointer;
}
.topbar-icon:hover { background-color: #222; color: #fff; }
/* Main content */
.main-content {
    margin-left: var(--sidebar-width);
    padding-top: calc(var(--topbar-height) + 20px); /* Added 20px gap below topbar */
    min-height: 100vh;
    padding-left: 25px;
    padding-right: 25px;
    transition: all 0.3s ease;
}


.btn-filter {
    color: #ffc107;        
    background-color: transparent;
    border: none;           
    padding: 0.25rem 0.5rem; 
    transition: color 0.3s;
}

.btn-filter:hover {
    color: #e6b800;        
    background-color: transparent;
}

.page-title { color: #fff; font-weight: 600; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #2a2a2a; }
/* Cards */
.card {
    background-color: #000;
    border: 1px solid #2a2a2a;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    margin-bottom: 25px;
    border-radius: 10px;
    overflow: hidden;
}
/* Stat Cards */
.stat-card { transition: transform 0.3s; }
.stat-card:hover { transform: translateY(-5px); }
.stat-card .card-body {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
}
.stat-label { font-size: 0.9rem; color: #aaa; margin-bottom: 5px; }
.stat-value { font-size: 1.8rem; font-weight: 700; color: #fff; }
.stat-icon {
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 50px; height: 50px;
    border-radius: 50%;
}
.stat-card-1 .stat-icon { background-color: #007bff; color: #fff; }
.stat-card-2 .stat-icon { background-color: #6f42c1; color: #fff; }
.stat-card-3 .stat-icon { background-color: #28a745; color: #fff; }
.stat-card-4 .stat-icon { background-color: #8b4513; color: #f1c40f; }
/* Event Items */
.event-item { border-radius:10px; padding:15px; color:#fff; margin-bottom:10px; }
.view-calendar-btn { text-decoration:none; display:block; text-align:center; padding:10px 0; border-radius:8px; font-weight:600; }

/* Custom table styles */
.table {
    color: #e6e6e6;
    border-color: #2a2a2a;
}
.table thead th {
    border-bottom: 2px solid #2a2a2a;
    color: #494949ff;
    font-weight: 600;
}
.table tbody tr {
    transition: background-color 0.2s;
}
.table tbody tr:hover {
    background-color: rgba(255, 255, 255, 0.05);
}
.table>:not(caption)>*>* {
    padding: .5rem .5rem;
    color: var(--bs-table-color-state, var(--bs-table-color-type, var(--bs-table-color)));
    background-color: #000; /* table background black */
    border-bottom-width: var(--bs-border-width);
    box-shadow: inset 0 0 0 9999px var(--bs-table-bg-state, var(--bs-table-bg-type, var(--bs-table-accent-bg)));
}
/* Item column (1st column) text white */
#salesTableBody td:nth-child(1) {
    color: white;
}

/* Customer (2nd) and Date (3rd) columns text dark gray */
#salesTableBody td:nth-child(2),
#salesTableBody td:nth-child(3) {
    color: #333;
}

/* Amount column (4th) text green */
#salesTableBody td:nth-child(4) {
    color: #28a745;
}

/* Remove bottom border from last row */
#salesTableBody tr:last-child td {
    border-bottom: none;
}

/* Modal styles */
.modal-content {
    background-color: #121212;
    border: 1px solid #2a2a2a;
    color: #e6e6e6;
}
.modal-header {
    border-bottom: 1px solid #2a2a2a;
}
.modal-footer {
    border-top: 1px solid #2a2a2a;
}
.form-control, .form-select {
    background-color: #1a1a1a;
    border: 1px solid #2a2a2a;
    color: #e6e6e6;
}
.form-control:focus, .form-select:focus {
    background-color: #1a1a1a;
    border-color: #f1c40f;
    color: #e6e6e6;
    box-shadow: 0 0 0 0.25rem rgba(241, 196, 15, 0.25);
}
.btn-warning {
    background-color: #f1c40f;
    border-color: #f1c40f;
    color: #000;
    font-weight: 600;
}
.btn-secondary {
    background-color: #2a2a2a;
    border-color: #2a2a2a;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    :root {
        --sidebar-width: 280px;
    }
    
    /* Sidebar mobile behavior */
    .sidebar {
        transform: translateX(-100%);
        width: var(--sidebar-width);
    }
    .sidebar.active {
        transform: translateX(0);
    }
    
    /* Show overlay when sidebar is active on mobile */
    .sidebar-overlay.active {
        display: block;
    }
    
    /* Topbar adjustments */
    .topbar {
        left: 0;
        padding: 0 15px;
    }
    .topbar.active {
        left: 0; /* Keep at 0 for mobile */
    }
    
    /* Main content adjustments */
    .main-content {
        margin-left: 0;
        padding: 15px;
        padding-top: calc(var(--topbar-height) + 15px);
    }
    .main-content.active {
        margin-left: 0; /* Keep at 0 for mobile */
    }
    
    /* Hide search on smaller screens */
    .topbar input {
        display: none;
    }
    

    
    /* Stat cards mobile layout */
    .stat-card .card-body {
        padding: 15px;
        gap: 10px;
    }
    .stat-value {
        font-size: 1.5rem;
    }
    .stat-icon {
        width: 40px;
        height: 40px;
        font-size: 1.2rem;
    }
    
    /* Table responsive improvements */
    .table-responsive {
        border: none;
    }
    
    .table thead th {
        font-size: 0.85rem;
        padding: 0.4rem 0.3rem;
    }
    
    .table tbody td {
        font-size: 0.85rem;
        padding: 0.4rem 0.3rem;
        vertical-align: middle;
    }
    
    /* Hide some table columns on mobile */
    .table th:nth-child(3),
    .table td:nth-child(3) {
        display: none; /* Hide date column */
    }
    
    /* Action buttons mobile */
    .table .btn {
        padding: 0.25rem 0.4rem;
        font-size: 0.75rem;
    }
    
    /* Alert items mobile */
    .alert-item {
        padding: 8px !important;
        margin-bottom: 8px !important;
    }
    
    .alert-icon {
        width: 30px !important;
        height: 30px !important;
    }
    
    .alert-title {
        font-size: 0.9rem;
    }
    
    .alert-desc {
        font-size: 0.8rem;
    }
    
    /* Event items mobile */
    .event-item {
        padding: 10px !important;
        margin-bottom: 8px !important;
    }
    
    .event-date {
        font-size: 0.85rem;
    }
    
    .event-title {
        font-size: 0.9rem;
    }
    
    /* Page title mobile */
    .page-title {
        font-size: 1.5rem;
        margin-bottom: 20px;
    }
    
    /* Card headers mobile */
    .card-header h6 {
        font-size: 1rem;
    }
    
    /* Dropdown user mobile */
    .dropdown-toggle span {
        display: none !important;
    }
    
    /* Modal mobile adjustments */
    .modal-dialog {
        margin: 1rem;
    }
}

/* Extra small devices */
@media (max-width: 576px) {
    :root {
        --sidebar-width: 260px;
    }
    
    .main-content {
        padding: 10px;
        padding-top: calc(var(--topbar-height) + 20px);
    }
    
    /* Stack stat cards vertically */
    .stat-card .card-body {
        flex-direction: column;
        text-align: center;
        padding: 12px;
    }
    
    .stat-icon {
        margin-bottom: 8px;
    }
    
    /* Further reduce table text */
    .table thead th,
    .table tbody td {
        font-size: 0.8rem;
        padding: 0.3rem 0.2rem;
    }
    
    /* Hide customer column on extra small screens */
    .table th:nth-child(2),
    .table td:nth-child(2) {
        display: none;
    }
    
    /* Adjust action column */
    .table th:nth-child(5),
    .table td:nth-child(5) {
        width: 80px;
    }
    
    .table .btn {
        padding: 0.2rem 0.3rem;
        margin: 0 1px;
    }
    
    /* Alert and event items extra small */
    .alert-item,
    .event-item {
        padding: 6px !important;
    }
    
    .alert-title,
    .event-title {
        font-size: 0.85rem;
    }
    
    .alert-desc,
    .event-date {
        font-size: 0.75rem;
    }
    
    /* Page title extra small */
    .page-title {
        font-size: 1.3rem;
        margin-bottom: 15px;
    }
    
    /* Topbar user area */
    .topbar .dropdown-toggle {
        font-size: 0.9rem;
    }
    
    /* Notification badge positioning */
    .topbar-icon {
        width: 35px;
        height: 35px;
        margin-left: 10px;
    }
}

/* Landscape phone adjustments */
@media (max-width: 768px) and (orientation: landscape) {
    .stat-card .card-body {
        flex-direction: row;
        text-align: left;
    }
    
    .stat-icon {
        margin-bottom: 0;
    }
}

/* iPad and tablet adjustments */
@media (min-width: 769px) and (max-width: 1024px) {
    .topbar input {
        width: 180px;
    }
    
    .main-content {
        padding: 20px;
    }
    
    .stat-value {
        font-size: 1.6rem;
    }
}

/* Touch device improvements */
@media (hover: none) and (pointer: coarse) {
    .btn, .nav-link {
        min-height: 44px;
        min-width: 44px;
    }
    
    .table .btn {
        min-height: 36px;
        min-width: 36px;
    }
    
    .topbar-icon {
        min-height: 44px;
        min-width: 44px;
    }
}
</style>
</head>
<body>
<!-- Mobile Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div>
        <div class="sidebar-header px-3 mb-3">
            <div class="d-flex align-items-center">
                <img src="{{ asset('images/img1.png') }}" alt="Image" width="45" height="45" class="rounded-circle me-3">
                <div>
                    <h5 class="mb-0">Luxury Gems</h5>
                    <small>Admin Panel</small>
                </div>
            </div>
        </div>

        <div class="sidebar-menu px-2">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-house me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                <i class="bi bi-person me-2"></i>Accounts</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}" href="{{ route('admin.inventory.index') }}">
                <i class="bi bi-box me-2"></i>Inventory</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.sales.*') ? 'active' : '' }}" href="{{ route('admin.sales.index') }}">
                <i class="bi bi-cart me-2"></i>Sales</a></li>
            </ul>
        </div>
    </div>
    <div class="px-3 mb-3">
        <div class="sidebar-divider my-2"></div>
        <ul class="nav flex-column">
           <li class="nav-item">
    <a class="nav-link sidebar-logout" href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       <i class="bi bi-box-arrow-right me-2"></i>Logout
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</li>

        </ul>
    </div>
</div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-4" style="height: 70px; background-color: #000; color: #fff;">
    <div class="d-flex align-items-center">
        <button class="btn btn-dark d-lg-none me-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <h4 class="mb-0 text-white d-none d-lg-block">Admin Dashboard</h4>
        <h5 class="mb-0 text-white d-lg-none">Dashboard</h5>
    </div>
     <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
          <!-- Search Box -->
   <form class="d-flex w-100 w-md-auto d-mobile-none align-items-center gap-2" role="search">
    <div class="search-container" style="position: relative; display: inline-block;">
        <input type="text" name="search" class="search-input form-control form-control-sm" 
               placeholder="Search ..." 
               aria-label="Search"
               value="{{ request()->query('search') }}"
               style="background-color: #070c17ff; color: #fff; border: 1px solid #333; padding: 5px 5px 5px 28px; border-radius: 5px; width: 200px;">
    </div>
</form>
  <!-- Replace the notification icon in the topbar with this code -->
<div class="dropdown">
    <div class="topbar-icon position-relative" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background: none; cursor: pointer;">
        <i class="bi bi-bell fs-5 text-white"></i>
        <span id="notificationBadge" class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle" style="display: none;">
            <span class="visually-hidden">New notifications</span>
        </span>
    </div>
    <ul class="dropdown-menu dropdown-menu-dark notification-dropdown" aria-labelledby="notificationDropdown">
        <li class="dropdown-item-text fw-bold px-3 py-2">Notifications</li>
        <div id="notificationList">
            <!-- Notifications will be populated here by JavaScript -->
            <div class="empty-notifications">No notifications</div>
        </div>
        <div class="mark-all-read" id="markAllRead">Mark all as read</div>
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
            <span class="d-none d-md-inline">{{ $user->name }}</span>
            <small class="text-warning" style="font-size:0.75rem;">{{ $user->role }}</small>
        </div>
    </a>
    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="dropdownUser">
        <li>
            <a class="dropdown-item" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               <i class="bi bi-box-arrow-right me-2"></i>Sign out
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</div>

    </div>
</div>

<!-- Main Content -->
<main class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <!-- <h2 class="page-title">Dashboard</h2> -->
        </div>

        <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-1 h-100">
                    <div class="card-body">
                        <i class="bi bi-people-fill stat-icon"></i>
                        <div>
                            <div class="stat-label">Total Customers</div>
                            <div class="stat-value">1,247</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-2 h-100">
                    <div class="card-body">
                        <i class="bi bi-box-seam stat-icon"></i>
                        <div>
                            <div class="stat-label">Inventory Items</div>
                            <div class="stat-value">842</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-3 h-100">
                    <div class="card-body">
                         <i class="bi bi-cart-fill stat-icon"></i>
                        <div>
                            <div class="stat-label">Monthly Sales</div>
                            <div class="stat-value" id="monthlySales">$58,492</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-4 h-100">
                    <div class="card-body">
                        <i class="bi bi-graph-up-arrow stat-icon"></i>
                        <div>
                            <div class="stat-label">Growth</div>
                            <div class="stat-value">+12.5%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- Lower Row -->
<div class="row">
<!-- Recent Sales -->
<div class="col-lg-8">
    <div class="card h-100">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="card-title m-0 text-white">Recent Sales</h6>
                <div class="d-flex gap-2">
                 <button class="btn btn-sm btn-filter" id="filterSalesBtn">View All</button>

                </div>
            </div>
            <!-- Horizontal line under the button -->
            <hr class="m-0" style="border-top: 2px solid rgba(255,255,255,0.3);">
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-white mb-0">
                            <thead>
                                <tr>
                                    <th>Items</th>
                                    <th>Customer</th>
                                     <th>Date</th>
                                    <th>Amount</th>
                                   
                                </tr>
                            </thead>
                            <tbody id="salesTableBody">
                                @forelse($sales as $sale)
                                    <tr data-id="{{ $sale->id }}">
                                        <td class="item">{{ $sale->items }}</td>
                                        <td class="customer">{{ $sale->customer }}</td>
                                        <td class="date">{{ $sale->date ? $sale->date->format('Y-m-d') : 'N/A' }}</td>
                                        <td class="text-success">${{ number_format($sale->total, 2) }}</td>
                              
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
                    </div>
                     </div>
                   </div>

   <!-- Alerts & Events -->
<div class="col-lg-4">
    <!-- Low Stock Alerts -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="card-title m-0" style="color:#fff; border-bottom: 1px solid #444; padding-bottom: 10px;">
                Low Stock Alerts
            </h6>
        </div>
        <div class="card-body p-3">
            @forelse($lowStockItems->take(3) as $item) <!-- only top 3 -->
                @php
                    $bgColor = $item->stock <= 2 ? '#330000' : '#332600';
                    $iconBg = $item->stock <= 2 ? '#dc3545' : '#ffc107';
                    $iconColor = $item->stock <= 2 ? '#fff' : '#000';
                    $maxStock = 5;
                @endphp
                <div class="alert-item mb-3 p-2 rounded" style="background-color: {{ $bgColor }}; display:flex; gap:10px; align-items:center;">
                    <div class="alert-icon rounded-circle d-flex align-items-center justify-content-center" style="width:35px; height:35px; background-color: {{ $iconBg }}; color: {{ $iconColor }};">
                        <i class="bi bi-exclamation-lg"></i>
                    </div>
                    <div class="alert-info">
                        <div class="alert-title" style="font-weight:600; color:#fff;">{{ $item->item_name }}</div>
                        <div class="alert-desc" style="color:#fff;">Quantity: {{ $item->stock }} / {{ $maxStock }}</div>
                    </div>
                </div>
            @empty
                <div class="text-center text-success">No low stock items!</div>
            @endforelse

            @if($lowStockItems->count() > 3)
                <div class="text-center text-warning fw-bold mt-2" style="cursor:pointer;" onclick="showMoreAlerts()">
                    +{{ $lowStockItems->count() - 3 }} more...
                </div>
            @endif

            <a href="{{ route('admin.inventory.index') }}" class="d-block text-center text-warning fw-bold mt-2" style="text-decoration: none; padding: 10px 0;">
                View All Inventory
            </a>
        </div>
    </div>



                <!-- Upcoming Events -->
<div class="card">
    <div class="card-header" style="background-color:#000; color:#fff; display:flex; align-items:center; justify-content:space-between;">
        <h6 class="card-title m-0">Upcoming Events</h6>
         <!-- Add Event Button with Icon -->
  <div class="d-flex align-items-center">
    <!-- Add Event Icon -->
    <a href="{{ route('admin.dashboard.events.create') }}" 
       class="add-event-btn d-flex align-items-center justify-content-center me-1"
       style="color:#ffc107; font-size:24px; text-decoration:none; padding:8px;">
        <i class="bi bi-plus-circle"></i>
    </a>

    <!-- Calendar Icon -->
    <i class="bi bi-calendar-event fs-5" style="color: #ffc107;"></i>
</div>
</div>
    <div class="card-body p-3">
        <!-- Line under title -->
        <div style="height:0.5px; background-color:#444; margin-bottom:15px;"></div>

        <!-- Event Items -->
        @forelse($upcomingEvents as $index => $event)
            @php
                // Different color schemes for variety
                $colors = [
                    ['bg' => 'rgba(90, 50, 163, 0.3)', 'border' => '#5a32a3'],
                    ['bg' => 'rgba(0, 98, 204, 0.3)', 'border' => '#0062cc'],
                    ['bg' => 'rgba(107, 62, 31, 0.3)', 'border' => '#6b3e1f'],
                ];
                $color = $colors[$index % count($colors)];
            @endphp

            <div class="event-item mb-3 p-3 rounded"
                 style="background-color: {{ $color['bg'] }}; color:#fff; border: 2px solid {{ $color['border'] }};">
                <div class="event-date fw-bold">
                    {{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}
                    @if($event->time)
                        - {{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}
                    @endif
                </div>
                <div class="event-title fw-semibold">{{ $event->title }}</div>
            </div>
        @empty
            <p class="text-center text-muted">No upcoming events</p>
        @endforelse

      <!-- View Calendar Button -->
<a href="{{ route('admin.dashboard.events') }}" 
   id="viewCalendarBtn"
   class="view-calendar-btn d-block text-center fw-bold mt-2"
   style="text-decoration:none; color:#ffc107; padding:10px 0;">
    View Calendar
</a>

    </div>
</div>

                </div>
            </div>
        </div>
    </div>
</main>

<!-- Add Sale Modal -->
<div class="modal fade" id="addSaleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Sale</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addSaleForm">
                    <div class="mb-3">
                        <label for="saleItem" class="form-label">Item Name</label>
                        <input type="text" class="form-control" id="saleItem" required>
                    </div>
                    <div class="mb-3">
                        <label for="saleCustomer" class="form-label">Customer Name</label>
                        <input type="text" class="form-control" id="saleCustomer" required>
                    </div>
                    <div class="mb-3">
                        <label for="saleDate" class="form-label">Date</label>
                        <input type="date" class="form-control" id="saleDate" required>
                    </div>
                    <div class="mb-3">
                        <label for="saleAmount" class="form-label">Amount ($)</label>
                        <input type="number" class="form-control" id="saleAmount" min="0" step="0.01" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="saveSaleBtn">Save Sale</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
<script>

    document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const sidebarToggle = document.getElementById("sidebarToggle");
    const sidebarOverlay = document.getElementById("sidebarOverlay");
    const mainContent = document.querySelector(".main-content");

    // Open sidebar
    sidebarToggle.addEventListener("click", function () {
        sidebar.classList.add("active");
        sidebarOverlay.classList.add("active");
    });

    // Close sidebar when clicking overlay
    sidebarOverlay.addEventListener("click", function () {
        sidebar.classList.remove("active");
        sidebarOverlay.classList.remove("active");
    });

    // Optional: close sidebar on link click (mobile)
    const sidebarLinks = sidebar.querySelectorAll(".nav-link");
    sidebarLinks.forEach(link => {
        link.addEventListener("click", function () {
            if (window.innerWidth <= 768) { // only on mobile
                sidebar.classList.remove("active");
                sidebarOverlay.classList.remove("active");
            }
        });
    });
});

// Notification system
document.addEventListener("DOMContentLoaded", function() {
    const notificationBadge = document.getElementById('notificationBadge');
    const notificationList = document.getElementById('notificationList');
    const markAllReadBtn = document.getElementById('markAllRead');
    
    // Real notification data connected to dashboard components
    let notifications = [];
    
    // Function to update notification badge
    function updateNotificationBadge() {
        const unreadCount = notifications.filter(n => !n.read).length;
        if (unreadCount > 0) {
            notificationBadge.style.display = "block";
            notificationBadge.setAttribute('data-count', unreadCount);
        } else {
            notificationBadge.style.display = "none";
        }
    }
    
    // Function to render notifications
    function renderNotifications() {
        if (notifications.length === 0) {
            notificationList.innerHTML = '<div class="empty-notifications">No notifications</div>';
            return;
        }
        
        notificationList.innerHTML = '';
        notifications.forEach(notification => {
            const notificationItem = document.createElement('div');
            notificationItem.className = `notification-item ${notification.read ? '' : 'unread'}`;
            notificationItem.dataset.id = notification.id;
            
            notificationItem.innerHTML = `
                <div class="notification-title">
                    <span>${notification.title}</span>
                    ${!notification.read ? '<span class="notification-badge"></span>' : ''}
                </div>
                <div class="notification-content">${notification.content}</div>
                <div class="notification-time">${notification.time}</div>
            `;
            
            notificationItem.addEventListener('click', () => {
                markAsRead(notification.id);
                // Navigate to relevant page based on notification type
                if (notification.type === 'order') {
                    window.location.href = "{{ route('admin.sales.index') }}";
                } else if (notification.type === 'inventory') {
                    window.location.href = "{{ route('admin.inventory.index') }}";
                } else if (notification.type === 'customer') {
                    window.location.href = "{{ route('admin.customers.index') }}";
                }
            });
            
            notificationList.appendChild(notificationItem);
        });
    }
    
    // Function to mark a notification as read
    function markAsRead(id) {
        const notification = notifications.find(n => n.id === id);
        if (notification && !notification.read) {
            notification.read = true;
            updateNotificationBadge();
            renderNotifications();
            // In a real app, you would send an API request to update the notification status
        }
    }
    
    // Function to mark all notifications as read
    function markAllAsRead() {
        let updated = false;
        notifications.forEach(notification => {
            if (!notification.read) {
                notification.read = true;
                updated = true;
            }
        });
        
        if (updated) {
            updateNotificationBadge();
            renderNotifications();
            // In a real app, you would send an API request to update all notifications
        }
    }
    
    // Event listener for mark all as read button
    markAllReadBtn.addEventListener('click', markAllAsRead);
    
    // Function to generate notifications from real dashboard data
    function generateRealNotifications() {
        // Clear existing notifications
        notifications = [];
        
        // Generate notifications from recent sales
        const salesRows = document.querySelectorAll('#salesTableBody tr');
        if (salesRows.length > 0) {
            salesRows.forEach((row, index) => {
                if (index < 3) { // Only show notifications for the first 3 sales
                    const items = row.querySelector('.item').textContent;
                    const customer = row.querySelector('.customer').textContent;
                    const amount = row.querySelector('.text-success').textContent;
                    
                    notifications.push({
                        id: Date.now() + index,
                        title: "New Sale Completed",
                        content: `${customer} purchased ${items} for ${amount}`,
                        time: "Recently",
                        read: false,
                        type: "order"
                    });
                }
            });
        }
        
        // Generate notifications from low stock alerts
        const lowStockItems = document.querySelectorAll('.alert-item');
        if (lowStockItems.length > 0) {
            lowStockItems.forEach((item, index) => {
                const title = item.querySelector('.alert-title').textContent;
                const desc = item.querySelector('.alert-desc').textContent;
                
                notifications.push({
                    id: Date.now() + 100 + index,
                    title: "Low Stock Alert",
                    content: `${title} - ${desc}`,
                    time: "Recently",
                    read: false,
                    type: "inventory"
                });
            });
        }
        
        // Generate notifications from upcoming events
        const upcomingEvents = document.querySelectorAll('.event-item');
        if (upcomingEvents.length > 0) {
            upcomingEvents.forEach((event, index) => {
                const date = event.querySelector('.event-date').textContent;
                const title = event.querySelector('.event-title').textContent;
                
                notifications.push({
                    id: Date.now() + 200 + index,
                    title: "Upcoming Event",
                    content: `${title} on ${date}`,
                    time: "Recently",
                    read: false,
                    type: "event"
                });
            });
        }
        
        // Update UI
        updateNotificationBadge();
        renderNotifications();
    }
    
    // Initialize with real notifications
    generateRealNotifications();
    
    // Function to check for new data and create notifications
    function checkForNewData() {
        // Check for new sales
        const salesRows = document.querySelectorAll('#salesTableBody tr');
        if (salesRows.length > 0) {
            salesRows.forEach((row, index) => {
                // Check if this sale already has a notification
                const items = row.querySelector('.item').textContent;
                const customer = row.querySelector('.customer').textContent;
                const amount = row.querySelector('.text-success').textContent;
                
                const saleExists = notifications.some(n => 
                    n.type === 'order' && 
                    n.content.includes(items) && 
                    n.content.includes(customer)
                );
                
                if (!saleExists && index < 3) {
                    notifications.unshift({
                        id: Date.now() + index,
                        title: "New Sale Completed",
                        content: `${customer} purchased ${items} for ${amount}`,
                        time: "Just now",
                        read: false,
                        type: "order"
                    });
                    
                    showToast(`New sale: ${customer} purchased ${items}`, 'success');
                }
            });
        }
        
        // Check for new low stock items
        const lowStockItems = document.querySelectorAll('.alert-item');
        if (lowStockItems.length > 0) {
            lowStockItems.forEach((item, index) => {
                const title = item.querySelector('.alert-title').textContent;
                const desc = item.querySelector('.alert-desc').textContent;
                
                const alertExists = notifications.some(n => 
                    n.type === 'inventory' && 
                    n.content.includes(title)
                );
                
                if (!alertExists) {
                    notifications.unshift({
                        id: Date.now() + 100 + index,
                        title: "Low Stock Alert",
                        content: `${title} - ${desc}`,
                        time: "Just now",
                        read: false,
                        type: "inventory"
                    });
                    
                    showToast(`Low stock alert: ${title}`, 'warning');
                }
            });
        }
        
        // Check for new upcoming events
        const upcomingEvents = document.querySelectorAll('.event-item');
        if (upcomingEvents.length > 0) {
            upcomingEvents.forEach((event, index) => {
                const date = event.querySelector('.event-date').textContent;
                const title = event.querySelector('.event-title').textContent;
                
                const eventExists = notifications.some(n => 
                    n.type === 'event' && 
                    n.content.includes(title) && 
                    n.content.includes(date)
                );
                
                if (!eventExists) {
                    notifications.unshift({
                        id: Date.now() + 200 + index,
                        title: "Upcoming Event",
                        content: `${title} on ${date}`,
                        time: "Just now",
                        read: false,
                        type: "event"
                    });
                    
                    showToast(`New event: ${title}`, 'info');
                }
            });
        }
        
        // Update UI
        updateNotificationBadge();
        renderNotifications();
    }
    
    // Function to show toast notifications
    function showToast(message, type) {
        // Create toast container if it doesn't exist
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            toastContainer.style.position = 'fixed';
            toastContainer.style.bottom = '20px';
            toastContainer.style.right = '20px';
            toastContainer.style.zIndex = '2000';
            document.body.appendChild(toastContainer);
        }
        
        const toast = document.createElement('div');
        toast.className = `toast show align-items-center text-white bg-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : type === 'error' ? 'danger' : 'info'} border-0`;
        toast.style.marginBottom = '10px';
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        `;
        
        toastContainer.appendChild(toast);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            toast.remove();
        }, 5000);
    }
    
    // Set up a MutationObserver to watch for changes in dashboard sections
    function setupObservers() {
        // Watch for changes in sales table
        const salesTable = document.getElementById('salesTableBody');
        if (salesTable) {
            const salesObserver = new MutationObserver(checkForNewData);
            salesObserver.observe(salesTable, { childList: true, subtree: true });
        }
        
        // Watch for changes in low stock alerts
        const alertsContainer = document.querySelector('.alerts-container');
        if (alertsContainer) {
            const alertsObserver = new MutationObserver(checkForNewData);
            alertsObserver.observe(alertsContainer, { childList: true, subtree: true });
        }
        
        // Watch for changes in upcoming events
        const eventsContainer = document.querySelector('.events-container');
        if (eventsContainer) {
            const eventsObserver = new MutationObserver(checkForNewData);
            eventsObserver.observe(eventsContainer, { childList: true, subtree: true });
        }
    }
    
    // Initialize observers
    setTimeout(setupObservers, 1000);
    
    // Also check for new data periodically
    setInterval(checkForNewData, 10000);
});
document.addEventListener('DOMContentLoaded', function() {
    const salesTableBody = document.getElementById('salesTableBody');
    const filterSalesBtn = document.getElementById('filterSalesBtn');
    const MAX_VISIBLE_ROWS = 5;
    let showAllSales = false;

    // Keep all sales in JS array
    let salesData = [];

    // Load initial sales from Blade (if using Laravel)
    @foreach($sales as $sale)
        salesData.push({
            id: {{ $sale->id }},
            items: "{{ $sale->items }}",
            customer: "{{ $sale->customer }}",
            date: "{{ $sale->date ? $sale->date->format('Y-m-d') : 'N/A' }}",
            amount: "{{ $sale->total }}"
        });
    @endforeach

    // Function to render all sales
    function renderSalesTable() {
        salesTableBody.innerHTML = '';
        let rowsToShow = showAllSales ? salesData.length : MAX_VISIBLE_ROWS;
        for (let i = 0; i < salesData.length; i++) {
            const sale = salesData[i];
            const row = document.createElement('tr');
            row.setAttribute('data-id', sale.id);
            row.innerHTML = `
                <td class="item">${sale.items}</td>
                <td class="customer">${sale.customer}</td>
                <td class="date">${sale.date}</td>
                <td class="text-success">$${Number(sale.amount).toFixed(2)}</td>
            `;
            salesTableBody.appendChild(row);
        }

        updateVisibleRows();
    }

    // Limit visible rows to MAX_VISIBLE_ROWS when showAllSales is false
    function updateVisibleRows() {
        const rows = Array.from(salesTableBody.querySelectorAll('tr'));
        rows.forEach((row, index) => {
            if (!showAllSales && index >= MAX_VISIBLE_ROWS) {
                row.style.display = 'none';
            } else {
                row.style.display = '';
            }
        });
    }

    // Toggle View All / Show Less
    filterSalesBtn.addEventListener('click', function() {
        showAllSales = !showAllSales;
        filterSalesBtn.textContent = showAllSales ? 'Show Less' : 'View All';
        updateVisibleRows();
    });

    // Save new sale
    document.getElementById('saveSaleBtn').addEventListener('click', function() {
        const items = document.getElementById('saleItem').value;
        const customer = document.getElementById('saleCustomer').value;
        const date = document.getElementById('saleDate').value;
        const amount = document.getElementById('saleAmount').value;

        if (!items || !customer || !date || !amount) {
            alert('Please fill all fields!');
            return;
        }

        const sale = {
            id: Date.now(), // temporary ID
            items,
            customer,
            date,
            amount
        };

        // Add to top of sales array
        salesData.unshift(sale);

        // Re-render table
        renderSalesTable();

        // Clear form
        document.getElementById('addSaleForm').reset();

        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('addSaleModal'));
        if (modal) modal.hide();

        showToast('Sale added successfully!', 'success');
    });

    // Toast notifications
    function showToast(message, type) {
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            toastContainer.style.position = 'fixed';
            toastContainer.style.bottom = '20px';
            toastContainer.style.right = '20px';
            toastContainer.style.zIndex = '2000';
            document.body.appendChild(toastContainer);
        }

        const toast = document.createElement('div');
        toast.className = `toast show align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0`;
        toast.style.marginBottom = '10px';
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');

        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        `;

        toastContainer.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    // Initialize table on page load
    renderSalesTable();
});



//STATE CARD
document.addEventListener('DOMContentLoaded', function() {
    const salesTableBody = document.getElementById('salesTableBody');

    const statElements = {
        totalCustomers: document.querySelector('.stat-card-1 .stat-value'),
        inventoryItems: document.querySelector('.stat-card-2 .stat-value'),
        monthlySales: document.querySelector('.stat-card-3 .stat-value'),
        growth: document.querySelector('.stat-card-4 .stat-value'),
    };

    function updateStatsFromTable() {
        const rows = Array.from(salesTableBody.querySelectorAll('tr'))
            .filter(r => !r.classList.contains('no-data'));

        const totalRows = rows.length;

        // Make Total Customers and Inventory Items the same
        statElements.totalCustomers.textContent = totalRows.toLocaleString();
        statElements.inventoryItems.textContent = totalRows.toLocaleString();

        // Monthly Sales
        let totalSales = 0;
        rows.forEach(r => {
            const amountText = r.querySelector('td.text-success').textContent.replace('$','').replace(/,/g,'');
            totalSales += parseFloat(amountText) || 0;
        });
        statElements.monthlySales.textContent = `$${totalSales.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;

        // Growth (compare first row to last row)
        if(rows.length >= 2) {
            const firstAmount = parseFloat(rows[0].querySelector('td.text-success').textContent.replace('$','').replace(/,/g,''));
            const lastAmount = parseFloat(rows[rows.length-1].querySelector('td.text-success').textContent.replace('$','').replace(/,/g,''));
            const growth = ((firstAmount - lastAmount) / (lastAmount || 1) * 100).toFixed(2);
            statElements.growth.textContent = `${growth >=0 ? '+' : ''}${growth}%`;
        } else {
            statElements.growth.textContent = '+0%';
        }
    }

    // Initial update
    updateStatsFromTable();

    // Observe table changes
    const observer = new MutationObserver(updateStatsFromTable);
    observer.observe(salesTableBody, { childList: true });
});


 function showMoreAlerts() {
        // Simple page reload or modal approach
        window.location.href = "{{ route('admin.inventory.index') }}";
    }

//VIEW CALANDER
    document.addEventListener("DOMContentLoaded", function () {
    const viewCalendarBtn = document.getElementById("viewCalendarBtn");

    viewCalendarBtn.addEventListener("click", function (event) {
        event.preventDefault(); // stop direct redirect
        let confirmAction = confirm("Are you sure? Saved events will be marked in the calendar.");

        if (confirmAction) {
            // user clicked OK → go to calendar
            window.location.href = this.href;
        } else {
            // user clicked Cancel → stay in page
            return false;
        }
    });
});


</script>

</body>
</html>