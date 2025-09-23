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
        
        .table {
            border-collapse: separate !important;
            border-spacing: 0 10px; 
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
        
        #addItemModal input,
        #addItemModal select,
        #importModal input {
            background-color: #1a2332;
            color: white;
            border: 1px solid #444;
        }

        #addItemModal input::placeholder,
        #addItemModal select::placeholder,
        #importModal input::placeholder {
            color: #ccc;
        }
        
        /* Make 'Low' buttons smaller */
        .btn-low {
            font-size: 12px;
            padding: 2px 8px;
            border-radius: 6px;
        }
        #searchInventory::placeholder {
            color: white;
            opacity: 1;
        }
        .btn-yellow { background-color: #fbbf24; color: #000; }
        .text-purple { color: purple !important; }

        /* Pagination */
        .footer-text {
            color: #333 !important;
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
            color: #565656ff; 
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

        /* Responsive adjustments */
        .revenue-alerts-container { 
            display: flex; 
            gap: 20px; 
            margin-bottom: 20px; 
        }
        .revenue-chart-container { 
            flex: 1; 
            min-width: 0; 
        }
        .alerts-container { 
            width: 320px; 
            flex-shrink: 0; 
        }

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
        <h4 class="mb-0 text-white">Inventory Management(Super Admin)</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <!-- Search Box -->
       <form class="d-flex w-100 w-md-auto d-mobile-none mb-3" onsubmit="return false;">
   <input type="text" id="inventorySearch" placeholder="Search items..." class="form-control form-control-sm text-white border-0" style="min-width: 200px; background-color: #070c17ff;">

</form>

       <!-- Inventory Notifications -->
<div class="topbar-icon position-relative me-3" style="cursor:pointer;" id="inventoryBell">
    <i class="bi bi-bell fs-4 text-white"></i>
    @if($inventoryUnreadCount > 0)
        <span class="notification-badge position-absolute top-0 start-100 translate-middle rounded-circle"
              style="background:#FFD700; color:#000; width:14px; height:14px; font-size:10px;">
            {{ $inventoryUnreadCount }}
        </span>
    @endif
</div>

<div class="notification-panel shadow rounded" id="inventoryDropdown" style="display:none; position:absolute; right:20px; top:60px; width:350px; max-height:400px; overflow-y:auto; background:#fff; z-index:1000;">
    <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
        <h6 class="mb-0 fw-bold" style="color:#FFD700;">Inventory Notifications</h6>
        @if($inventoryUnreadCount > 0)
            <button class="btn btn-sm btn-outline-primary" id="markAllInventoryRead">Mark all read</button>
        @endif
    </div>
    <div id="inventoryNotificationItems">
        @forelse($inventoryNotifications as $notification)
            <a href="#" class="dropdown-item {{ $notification->is_read ? '' : 'fw-bold' }}">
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
    </form>
        </div>
    </div>
</div>

<!-- Main Content -->
<main class="main-content mt-5 mt-md-0">
    <div class="container-fluid">
        <!-- Inventory Header -->
        <div class="inventory-header rounded p-3" style="background-color: #000; color: #fff;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center flex-wrap">
                <div class="mb-3 mb-md-0">
                    <h1 class="inventory-title text-white mb-1">Inventory Items</h1>
                    <p class="inventory-subtitle mb-0">Manage your jewelry stock</p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-warning d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addItemModal">
                        <i class="bi bi-plus-lg me-1"></i> Add Item
                    </button>
                    <button class="btn d-flex align-items-center me-2" data-bs-toggle="modal" data-bs-target="#importModal"
                            style="background-color: #070c17ff; color: #fff; border: none;">
                        <i class="bi bi-upload me-1"></i> Import
                    </button>
                    <button class="btn d-flex align-items-center" onclick="exportItems()"
                            style="background-color: #070c17ff; color: #fff; border: none;">
                        <i class="bi bi-download me-1"></i> Export
                    </button>
                    <button class="btn d-flex align-items-center me-2" data-bs-toggle="modal" data-bs-target="#bulkStockOutModal"
        style="background-color: #dc3545; color: #fff; border: none;">
    <i class="bi bi-box-arrow-down me-1"></i> Bulk Stock Out
</button>
<a href="http://127.0.0.1:8000/superadmin/inventory/shop" class="btn btn-sm btn-success ms-2">
    <i class="bi bi-cart"></i> Shop Now
</a>
                </div>
            </div>
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> 
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Stock Out Modal -->
<div class="modal fade" id="stockOutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
            <div class="modal-header border-0">
                <h5 class="modal-title">Record Stock Out</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <form method="POST" action="" id="stockOutForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label style="color:#ccc;">Item</label>
                        <input type="text" class="form-control form-control-sm" id="stockOutItemName" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label style="color:#ccc;">Current Stock</label>
                        <input type="text" class="form-control form-control-sm" id="stockOutCurrentStock" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quantity" style="color:#ccc;">Quantity to Remove</label>
                        <input type="number" class="form-control form-control-sm" name="quantity" id="stockOutQuantity" min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reason" style="color:#ccc;">Reason</label>
                        <select name="reason" class="form-select form-select-sm" required>
                            <option value="">Select Reason</option>
                            <option value="sale">Sale</option>
                            <option value="damage">Damage</option>
                            <option value="theft">Theft</option>
                            <option value="return_to_supplier">Return to Supplier</option>
                            <option value="transfer">Transfer</option>
                            <option value="adjustment">Stock Adjustment</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" style="color:#ccc;">Notes (Optional)</label>
                        <textarea class="form-control form-control-sm" name="notes" rows="3" placeholder="Additional details..."></textarea>
                    </div>
                </div>
                
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Record Stock Out</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Stock Out Modal -->
<div class="modal fade" id="bulkStockOutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
            <div class="modal-header border-0">
                <h5 class="modal-title">Bulk Stock Out</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <form method="POST" action="{{ route('superadmin.inventory.bulk-stock-out') }}">
                @csrf
                <div class="modal-body">
                    <div id="bulkStockOutItems">
                        <!-- Dynamic items will be added here -->
                    </div>
                    
                    <div class="mb-3">
                        <button type="button" class="btn btn-outline-light btn-sm" id="addBulkStockOutItem">
                            <i class="bi bi-plus"></i> Add Item
                        </button>
                    </div>
                    
                    <div class="mb-3">
                        <label for="bulk_reason" style="color:#ccc;">Reason</label>
                        <select name="reason" class="form-select form-select-sm" required>
                            <option value="">Select Reason</option>
                            <option value="bulk_sale">Bulk Sale</option>
                            <option value="bulk_transfer">Bulk Transfer</option>
                            <option value="bulk_damage">Bulk Damage</option>
                            <option value="inventory_adjustment">Inventory Adjustment</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="bulk_notes" style="color:#ccc;">Notes (Optional)</label>
                        <textarea class="form-control form-control-sm" name="notes" rows="3"></textarea>
                    </div>
                </div>
                
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Process Bulk Stock Out</button>
                </div>
            </form>
            
        </div>
    </div>
</div>
            <!-- Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
            <div class="modal-header border-0">
                <h5 class="modal-title">Add New Item</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('superadmin.inventory.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="sku" style="color:#ccc;">SKU</label>
                        <input type="text" class="form-control form-control-sm" name="sku" placeholder="Enter SKU" required>
                    </div>
                    <div class="mb-3">
                        <label for="item_name" style="color:#ccc;">Item</label>
                        <input type="text" class="form-control form-control-sm" name="item_name" placeholder="Enter Item Name" required>
                    </div>
                    <div class="mb-3">
                        <label for="category" style="color:#ccc;">Category</label>
                        <select name="category" class="form-select form-select-sm" required>
                            <option selected disabled>Select Category</option>
                            <option value="Rings">Rings</option>
                            <option value="Necklaces">Necklaces</option>
                            <option value="Bracelets">Bracelets</option>
                            <option value="Earrings">Earrings</option>
                             <option value="Pendant">Pendant</option>
                             <option value=" Chain">Chain</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="stock" style="color:#ccc;">Stock</label>
                        <input type="number" class="form-control form-control-sm" name="stock" placeholder="Enter Stock Quantity" required>
                    </div>
                    <div class="mb-3">
                        <label for="price" style="color:#ccc;">Price</label>
                        <input type="number" class="form-control form-control-sm" name="price" id="price" placeholder="Enter Price" required>
                    </div>
                    <div class="mb-3">
                        <label for="discount" style="color:#ccc;">Discount (%)</label>
                        <input type="number" class="form-control form-control-sm" name="discount" id="discount" placeholder="Enter Discount (%)" min="0" max="100" step="0.01">
                    </div>
                    <div class="mb-3">
                        <label for="discounted_price" style="color:#ccc;">Discounted Price</label>
                     <input type="number" class="form-control form-control-sm" id="discounted_price" name="discounted_price" placeholder="Discounted Price" readonly>

                    </div>
                    <div class="mb-3">
    <label for="cost" style="color:#ccc;">Cost</label>
    <input type="number" class="form-control form-control-sm" name="cost" placeholder="Enter Cost" required>
</div>

<div class="mb-3">
    <label for="supplier" style="color:#ccc;">Supplier</label>
    <input type="text" class="form-control form-control-sm" name="supplier" placeholder="Enter Supplier Name" required>
</div>

                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #ffc107; color: black;">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

            <!-- Import Modal -->
            <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="importModalLabel">Import Items</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="file" class="form-control" id="importFile">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" onclick="importItems()">Import</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Alert Container -->
            <div id="alertContainer" class="mt-3"></div>
        </div>

        <!-- Horizontal Line Divider -->
        <div class="my-3" style="border-top: 1px solid #444;"></div>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-3">
            <div class="d-flex flex-wrap align-items-center gap-2 w-100 w-md-auto">
                <!-- Smaller search bar -->
                <div style="position: relative; width: 180px;">
                    <i class="bi bi-search" 
                       style="position: absolute; top: 50%; left: 8px; transform: translateY(-50%); color: white;"></i>
                    <input type="text" id="searchInventory" class="form-control form-control-sm"
                           placeholder="Search inventory..."
                           style="background-color: #000000ff; color: white; border: 1px solid #444; padding-left: 30px; font-size: 0.85rem; height: 32px; width: 100%;">
                </div>
                <!-- Category button -->
                <button class="btn d-flex align-items-center dropdown-toggle"
                        id="categoryBtn" data-bs-toggle="dropdown"
                        style="background-color: #010101ff; color: #fff; border: 1px solid #444; border-radius: 5px; white-space: nowrap;">
                    All Categories <i class="bi bi-funnel ms-1"></i>
                </button>
                <ul class="dropdown-menu" id="categoryMenu">
                    <!-- Categories will be added dynamically -->
                </ul>
            </div>
            <!-- Item count -->
            <div class="text-secondary flex-shrink-0">
                {{ $items->total() }} items found
            </div>
        </div>

       <!-- Inventory Table -->
<div class="card">
    <div class="card-body p-3">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="inventoryTable">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Item</th>
                        <th class="d-none d-md-table-cell">Category</th>
                        <th>Stock</th>
                        <th>Price</th>
                        <th>Discount</th>
                        <th>Discounted Price</th> 
                        <th>Cost</th>
                        <th class="d-none d-md-table-cell">Suppliers</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td class="text-light-gray">{{ $item->sku }}</td>
                            <td class="item-with-icon" style="color: white;">
                                <span class="item-icon-wrapper">
                                    <i class="bi bi-box"></i>
                                </span>
                                {{ $item->item_name }}
                            </td>
                            <td class="text-light-gray d-none d-md-table-cell">{{ $item->category }}</td>
                            <td>
                                <span class="@if($item->stock <= 2) text-danger fw-bold @elseif($item->stock <=5) text-warning fw-bold @else text-success fw-bold @endif">
                                    {{ $item->stock }}
                                </span>
                                @if($item->stock <= 2)
                                    <button class="btn bg-white text-danger border-danger fw-bold ms-2 d-none d-md-inline-block btn-low">Low</button>
                                @endif
                            </td>
                            <td style="color: white;">LKR.{{ number_format($item->price, 2) }}</td>
                            <td class="text-light-gray">{{ $item->discount }}%</td>

                          
                            <td style="color: #f8fcfdff;">
                                LKR.{{ number_format($item->price - ($item->price * $item->discount / 100), 2) }}
                            </td>

                            <td class="text-cost">LKR.{{ number_format($item->cost ?? 0, 2) }}</td>
                            <td class="text-light-gray d-none d-md-table-cell">{{ $item->supplier ?? '-' }}</td>
                            <td class="text-end">
                                <!-- Stock Out button -->
                                <button class="btn bg-transparent border-0 p-0 me-2" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#stockOutModal"
                                        data-item-id="{{ $item->id }}"
                                        data-item-name="{{ $item->item_name }}"
                                        data-current-stock="{{ $item->stock }}"
                                        title="Record Stock Out">
                                    <i class="bi bi-box-arrow-down text-warning"></i>
                                </button>
                                <a href="{{ route('superadmin.inventory.edit', $item->id) }}" class="btn bg-transparent border-0 p-0 me-2">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </a>
                                <form action="{{ route('superadmin.inventory.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn bg-transparent border-0 p-0" onclick="return confirm('Are you sure you want to delete this item?')">
                                        <i class="bi bi-trash text-danger"></i>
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
        Showing{{ $items->lastItem() }} of {{ $items->total() }} items
    </p>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <li class="page-item {{ $items->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $items->previousPageUrl() }}">Previous</a>
            </li>

            @foreach ($items->getUrlRange(1, $items->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $items->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

            <li class="page-item {{ $items->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $items->nextPageUrl() }}">Next</a>
            </li>
        </ul>
    </nav>
</div>

            </div>
        </div>

        <!-- Admin Users -->
        <div class="card card-dark mt-3 p-3" style="background-color:#000;">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="text-white mb-0">Stock Movement Summary</h6>
            </div>
            <!-- Horizontal line -->
            <hr class="border-light">
            <!-- Your HTML Cards -->
            <div class="row">
               <!-- Stock Movement Summary Cards -->
<div class="row">
  <!-- Stock In Card -->
  <div class="col-xl-4 col-md-6 mb-4">
    <div class="card stat-card h-100 position-relative" style="background-color: #070c17ff;">
      <div class="card-body d-flex align-items-center justify-content-between">
        <div>
          <div class="stat-label text-success">Stock In</div>
          <div class="stat-value text-success fs-4 d-flex align-items-center" id="stockInValue">
            +{{ isset($stockSummary) ? $stockSummary['stock_in'] : 0 }}
          </div>
          <div class="stat-label text-dark-gray">Items This Month</div>
        </div>
      </div>
      <div class="position-absolute" style="top: 10px; right: 10px; width: 20px; height: 20px;">
        <i class="bi bi-arrow-up text-success fs-5"></i>
      </div>
    </div>
  </div>

  <!-- Stock Out Card -->
  <div class="col-xl-4 col-md-6 mb-4">
    <div class="card stat-card h-100 position-relative" style="background-color: #070c17ff;">
      <div class="card-body d-flex align-items-center justify-content-between">
        <div>
          <div class="stat-label text-danger">Stock Out</div>
          <div class="stat-value text-danger fs-4 d-flex align-items-center" id="stockOutValue">
            -{{ isset($stockSummary) ? $stockSummary['stock_out'] : 0 }}
          </div>
          <div class="stat-label text-dark-gray">Items This Month</div>
        </div>
      </div>
      <div class="position-absolute" style="top: 10px; right: 10px; width: 20px; height: 20px;">
        <i class="bi bi-arrow-down text-danger fs-5"></i>
      </div>
    </div>
  </div>

  <!-- Net Change Card -->
  <div class="col-xl-4 col-md-6 mb-4">
    <div class="card stat-card h-100 position-relative" style="background-color: #070c17ff;">
      <div class="card-body d-flex align-items-center justify-content-between">
        <div>
          <div class="stat-label text-primary">Net Change</div>
          <div class="stat-value fs-4 d-flex align-items-center" id="netChangeValue" 
               style="color: {{ isset($stockSummary) && $stockSummary['net_change'] >= 0 ? '#28a745' : '#dc3545' }}">
            {{ isset($stockSummary) ? ($stockSummary['net_change'] >= 0 ? '+' : '') . $stockSummary['net_change'] : 0 }}
          </div>
          <div class="stat-label text-dark-gray">Items This Month</div>
        </div>
      </div>
      <div class="position-absolute" style="top: 10px; right: 10px; width: 0; height: 0; border-left: 6px solid transparent; border-right: 6px solid transparent; border-bottom: 10px solid #0d6efd;">
      </div>
    </div>
  </div>
</div>

           <!-- Low Stock Alerts -->
<h6 class="mb-2" style="color: #fff;">Low Stock Alerts</h6>
<div class="mb-3" id="lowStockAlerts">
    @if($items->where('stock', '<=', 2)->count() > 0)
        @foreach($items->where('stock', '<=', 2) as $item)
            <div class="d-flex p-2 mb-2" role="alert" 
                 style="background-color: #070c17ff; border-left: 4px solid red; font-size: 14px; color: #fff; flex-direction: column;">
                <div style="display: flex; align-items: center; margin-bottom: 2px;">
                    <div style="width: 20px; height: 20px; background-color: #070c17ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 0.5rem; border: 2px solid red;">
                        <i class="bi bi-exclamation" style="color: red; font-size: 12px;"></i>
                    </div>
                    <span style="color: #fff; font-weight: 500;">{{ $item->item_name }} ({{ $item->sku }})</span>
                </div>
                <div style="margin-left: 2.5rem; color: #fff; font-weight: 500; display: flex; align-items: center; gap: 850px;">
                    <span>Current stock: <span style="color: red;">{{ $item->stock }}</span> <span style="color: #333;">units</span></span>
                    <button style="background-color: #fff; color: #ff69b4; border: 2px solid #ff69b4; padding: 4px 12px; border-radius: 4px; font-weight: 500; cursor: pointer;" 
                            onclick="orderMore('{{ $item->id }}')">
                        Order More
                    </button>
                </div>
            </div>
        @endforeach
    @else
        <div class="p-2" style="color: #fff; font-size: 14px;">
            <span>No low stock alerts at the moment.</span>
        </div>
    @endif
</div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Sidebar toggle for mobile
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        sidebar.classList.toggle('mobile-open');
        sidebarOverlay.style.display = sidebar.classList.contains('mobile-open') ? 'block' : 'none';
        document.body.style.overflow = sidebar.classList.contains('mobile-open') ? 'hidden' : '';
    }

    sidebarToggle.addEventListener('click', toggleSidebar);
    sidebarOverlay.addEventListener('click', toggleSidebar);

    document.querySelectorAll('.sidebar-menu .nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) toggleSidebar();
        });
    });

    // Search Inventory Table
    const searchInput = document.getElementById('searchInventory');
    searchInput.addEventListener('input', function() {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('table tbody tr');

        rows.forEach(row => {
            const itemName = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const sku = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
            const category = row.querySelector('td:nth-child(3)') ? row.querySelector('td:nth-child(3)').textContent.toLowerCase() : '';
            
            if (itemName.includes(filter) || sku.includes(filter) || category.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Import Items
    function importItems() {
        const fileInput = document.getElementById('importFile');
        const file = fileInput.files[0];

        if (!file) {
            showAlert('Please select a file to import!', 'danger');
            return;
        }

        showAlert(`File "${file.name}" imported successfully!`, 'success');
        var importModal = bootstrap.Modal.getInstance(document.getElementById('importModal'));
        importModal.hide();
        fileInput.value = '';
    }

    // Export Items
    function exportItems() {
        const rows = document.querySelectorAll('table tbody tr');
        if (rows.length === 0) return showAlert('No data to export', 'error');

        let csvContent = "data:text/csv;charset=utf-8,";
        const headers = [];
        document.querySelectorAll('table thead th').forEach(th => headers.push(th.textContent.trim()));
        csvContent += headers.join(",") + "\r\n";

        rows.forEach(row => {
            if (row.style.display === "none") return;
            const cols = row.querySelectorAll('td');
            const rowData = [];
            cols.forEach(col => rowData.push('"' + col.textContent.trim() + '"'));
            csvContent += rowData.join(",") + "\r\n";
        });

        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "inventory_export.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        showAlert('Items exported successfully!', 'success');
    }

    // Alert Helper
    function showAlert(message, type = 'success') {
        const alertContainer = document.getElementById('alertContainer');
        const alertEl = document.createElement('div');
        alertEl.className = `alert alert-${type} alert-dismissible fade show`;
        alertEl.role = 'alert';
        alertEl.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        alertContainer.appendChild(alertEl);

        setTimeout(() => {
            alertEl.classList.remove('show');
            alertEl.classList.add('hide');
            setTimeout(() => alertEl.remove(), 300);
        }, 3000);
    }

    // Populate category menu dynamically
    function populateCategories() {
        const rows = document.querySelectorAll('table tbody tr');
        const categorySet = new Set();

        rows.forEach(row => {
            const category = row.querySelector('td:nth-child(3)').textContent.trim();
            if(category) categorySet.add(category);
        });

        const menu = document.getElementById('categoryMenu');
        menu.innerHTML = '';

        const allItem = document.createElement('li');
        allItem.innerHTML = `<a class="dropdown-item" href="#" data-category="all">All Categories</a>`;
        menu.appendChild(allItem);

        categorySet.forEach(cat => {
            const li = document.createElement('li');
            li.innerHTML = `<a class="dropdown-item" href="#" data-category="${cat}">${cat}</a>`;
            menu.appendChild(li);
        });
    }

    // Filter table by selected category
    document.getElementById('categoryMenu').addEventListener('click', function(e) {
        e.preventDefault();
        const category = e.target.getAttribute('data-category');
        if(!category) return;

        const rows = document.querySelectorAll('table tbody tr');
        rows.forEach(row => {
            const rowCategory = row.querySelector('td:nth-child(3)').textContent.trim();
            row.style.display = (category === 'all' || rowCategory === category) ? '' : 'none';
        });

        const btn = document.getElementById('categoryBtn');
        btn.innerHTML = (category === 'all' ? 'All Categories' : category) + ' <i class="bi bi-funnel ms-1"></i>';
    });

    populateCategories();
// Function to update stock summary dynamically
function updateStockSummary() {
    fetch('/superadmin/inventory/stock-summary')
        .then(response => response.json())
        .then(data => {
            document.getElementById('stockInValue').textContent = '+' + data.stock_in;
            document.getElementById('stockOutValue').textContent = '-' + data.stock_out;
            
            const netChangeElement = document.getElementById('netChangeValue');
            const netChange = data.net_change;
            netChangeElement.textContent = (netChange >= 0 ? '+' : '') + netChange;
            netChangeElement.style.color = netChange >= 0 ? '#28a745' : '#dc3545';
        })
        .catch(error => console.error('Error updating stock summary:', error));
}

// Update stock summary after form submissions
document.addEventListener('DOMContentLoaded', function() {
    // Listen for successful form submissions (you can customize this based on your needs)
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            // Update summary after a short delay to allow server processing
            setTimeout(updateStockSummary, 1000);
        });
    });
});
// Stock Out Modal functionality
document.addEventListener('DOMContentLoaded', function() {
    const stockOutModal = document.getElementById('stockOutModal');
    const stockOutForm = document.getElementById('stockOutForm');
    
   
    stockOutModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const itemId = button.getAttribute('data-item-id');
        const itemName = button.getAttribute('data-item-name');
        const currentStock = button.getAttribute('data-current-stock');
        
       
        document.getElementById('stockOutItemName').value = itemName;
        document.getElementById('stockOutCurrentStock').value = currentStock + ' units';
        document.getElementById('stockOutQuantity').max = currentStock;
        
       
        stockOutForm.action = `/superadmin/inventory/${itemId}/stock-out`;
    });
    
    // Validate quantity input
    document.getElementById('stockOutQuantity').addEventListener('input', function() {
        const currentStock = parseInt(document.getElementById('stockOutCurrentStock').value);
        const quantity = parseInt(this.value);
        
        if (quantity > currentStock) {
            this.setCustomValidity(`Cannot exceed current stock (${currentStock})`);
        } else {
            this.setCustomValidity('');
        }
    });
    
    // Bulk Stock Out functionality
    let bulkItemCounter = 0;
    
    document.getElementById('addBulkStockOutItem').addEventListener('click', function() {
        const container = document.getElementById('bulkStockOutItems');
        const itemHTML = `
            <div class="row mb-3 bulk-stock-out-item" data-item="${bulkItemCounter}">
                <div class="col-md-6">
                    <select name="items[${bulkItemCounter}][id]" class="form-select form-select-sm" required>
                        <option value="">Select Item</option>
                        @foreach($items as $item)
                        <option value="{{ $item->id }}" data-stock="{{ $item->stock }}">
                            {{ $item->item_name }} (Stock: {{ $item->stock }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="number" name="items[${bulkItemCounter}][quantity]" 
                           class="form-control form-control-sm" placeholder="Quantity" min="1" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger btn-sm remove-bulk-item">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', itemHTML);
        bulkItemCounter++;
    });
    
    // Remove bulk item
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-bulk-item')) {
            e.target.closest('.bulk-stock-out-item').remove();
        }
    });
    
    // Add initial item to bulk stock out
    document.getElementById('addBulkStockOutItem').click();
});

// Update stock summary after stock out operations
function updateStockSummary() {
    fetch('/superadmin/inventory/stock-summary')
        .then(response => response.json())
        .then(data => {
            document.getElementById('stockInValue').textContent = '+' + data.stock_in;
            document.getElementById('stockOutValue').textContent = '-' + data.stock_out;
            
            const netChangeElement = document.getElementById('netChangeValue');
            const netChange = data.net_change;
            netChangeElement.textContent = (netChange >= 0 ? '+' : '') + netChange;
            netChangeElement.style.color = netChange >= 0 ? '#28a745' : '#dc3545';
        })
        .catch(error => console.error('Error updating stock summary:', error));
}

// Update summary after stock out operations
document.getElementById('stockOutForm').addEventListener('submit', function() {
    setTimeout(updateStockSummary, 1000);
});

const inventoryBell = document.getElementById('inventoryBell');
const inventoryDropdown = document.getElementById('inventoryDropdown');
const markAllInventoryReadBtn = document.getElementById('markAllInventoryRead');

// Toggle dropdown
inventoryBell.addEventListener('click', e => {
    e.stopPropagation();
    inventoryDropdown.style.display = inventoryDropdown.style.display === 'block' ? 'none' : 'block';
});

// Mark all as read
if (markAllInventoryReadBtn) {
    markAllInventoryReadBtn.addEventListener('click', e => {
        e.preventDefault();
        fetch("{{ route('superadmin.inventory.notifications.markRead') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const badge = inventoryBell.querySelector('.notification-badge');
                if (badge) badge.remove();

                document.querySelectorAll('#inventoryNotificationItems .fw-bold')
                        .forEach(el => el.classList.remove('fw-bold'));
                markAllInventoryReadBtn.remove();
            }
        });
    });
}

// Close when clicking outside
document.addEventListener('click', e => {
    if (!inventoryBell.contains(e.target) && !inventoryDropdown.contains(e.target)) {
        inventoryDropdown.style.display = 'none';
    }
});

document.getElementById("inventorySearch").addEventListener("input", function () {
    let searchTerm = this.value.toLowerCase();
    let rows = document.querySelectorAll("#inventoryTable tbody tr");

    rows.forEach(row => {
        // Get the text content of relevant columns
        let sku = row.querySelector("td:nth-child(1)").innerText.toLowerCase();
        let itemName = row.querySelector("td:nth-child(2)").innerText.toLowerCase();
        let category = row.querySelector("td:nth-child(3)").innerText.toLowerCase();
        let stock = row.querySelector("td:nth-child(4)").innerText.toLowerCase();
        let price = row.querySelector("td:nth-child(5)").innerText.toLowerCase();
        let cost = row.querySelector("td:nth-child(6)").innerText.toLowerCase();
        let supplier = row.querySelector("td:nth-child(7)").innerText.toLowerCase();

        if (
            sku.includes(searchTerm) ||
            itemName.includes(searchTerm) ||
            category.includes(searchTerm) ||
            stock.includes(searchTerm) ||
            price.includes(searchTerm) ||
            cost.includes(searchTerm) ||
            supplier.includes(searchTerm)
        ) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});


document.addEventListener('DOMContentLoaded', function() {
    const priceInput = document.getElementById('price');
    const discountInput = document.getElementById('discount');
    const discountedPriceInput = document.getElementById('discounted_price');

    function updateDiscountedPrice() {
        const price = parseFloat(priceInput.value) || 0;
        const discount = parseFloat(discountInput.value) || 0;
        const discountedPrice = price - (price * discount / 100);
        discountedPriceInput.value = discountedPrice.toFixed(2);
    }

    priceInput.addEventListener('input', updateDiscountedPrice);
    discountInput.addEventListener('input', updateDiscountedPrice);
});

</script>
</body>
</html>
