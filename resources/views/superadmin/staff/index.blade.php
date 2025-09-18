<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - Staff Accounts Management</title>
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
            .text-light-gray {
                color: #545454ff; 
            }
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
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .sidebar-overlay.active {
            opacity: 1;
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

        .mobile-search {
            display: none;
            background-color: var(--sidebar-bg);
            padding: 10px 15px;
            border-bottom: 1px solid #222;
            position: fixed;
            top: 60px;
            left: 0;
            right: 0;
            z-index: 1000;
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
            color: var(--text-color);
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

        /* Contact Info, Purchases, Last Purchase text color */
        td.contact-info,
        td:nth-child(3),  
        td:nth-child(5)   
        {
            color: #545454ff !important;
        }

        /* Customer info */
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
            color: #888;
            font-size: 0.85rem;
        }

        /* Contact info icons */
        .contact-info i {
            margin-right: 5px;
        }

        td.spent {
            color: green;
            font-weight: 500;
        }

        /* Action buttons */
        .action-btn {
            border: none;
            padding: 5px 8px;
            border-radius: 5px;
            cursor: pointer;
            color: #fff;
        }

        /* Icon-only action buttons */
        .action-btn {
            background: none !important; 
            border: none !important;     
            padding: 0 !important;       
            cursor: pointer;
        }

        /* Edit icon → blue */
        .action-edit i {
            color: #007bff !important;
            font-size: 1.2rem;
        }

        /* Delete icon → red */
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

        .item-with-icon {
           
            align-items: center;
        }

        /* Theme Toggle */
        .theme-toggle {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }
        .theme-toggle input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .theme-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #495057;
            transition: .4s;
            border-radius: 34px;
        }
        .theme-slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .theme-slider {
            background-color: var(--accent);
        }
        input:checked + .theme-slider:before {
            transform: translateX(26px);
        }
        .theme-icons {
            position: absolute;
            top: 2px;
            color: white;
            font-size: 12px;
        }
        .sun-icon {
            left: 6px;
        }
        .moon-icon {
            right: 6px;
        }

        /* Inventory specific styles */
        .inventory-header {
            background-color: #121212;
            border-bottom: 1px solid #2a2a2a;
            padding: 15px;
        }
        .inventory-title {
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        .inventory-subtitle {
            color: #aaa;
            font-size: 0.9rem;
        }
        .search-container {
            position: relative;
        }
        .search-container i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        .search-container input {
            padding-left: 40px;
            background-color: #1a1a1a;
            border: 1px solid #333;
            color: #fff;
        }
        .search-container input:focus {
            background-color: #1a1a1a;
            border-color: var(--accent);
            color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(241, 196, 15, 0.25);
        }
        .categories-header {
            color: var(--accent);
            font-weight: 600;
            margin: 25px 0 15px;
            padding-left: 5px;
        }
  
        .action-btn {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background-color: rgba(255,255,255,0.1);
            color: #aaa;
            transition: all 0.2s;
            margin-right: 5px;
        }
        .action-btn:hover {
            background-color: rgba(255,255,255,0.2);
            color: #fff;
        }
        .items-count {
            color: #aaa;
            font-size: 0.9rem;
            margin-top: 15px;
        }
        input::placeholder {
            color: #ffffff; 
            opacity: 1;     
        }
        input::placeholder {
            color: #ffffff; 
            opacity: 1;     
        }

        .custom-input {
            color: #ccc; 
            background-color: #1a1a1a; 
            border: 1px solid #444; 
        }

        .custom-input::placeholder {
            color: #888; 
            opacity: 1; 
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

        .customer-avatar1 {
            width: 50px;               
            height: 50px;
            background-color: #d4f7d4; 
            color: #28a745;            
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;        
            font-weight: bold;
            font-size: 18px;
            font-family: Arial, sans-serif;
        }

        .customer-avatar2 {
            width: 50px;               
            height: 50px;
            background-color: #ffffff;  
            color: #700139ff;          
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;         
            font-weight: bold;
            font-size: 18px;
            font-family: Arial, sans-serif;
            border: 1px solid #ff69b4; 
        }

        /* Mobile optimizations */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
                transition: all 0.3s ease;
                transform: translateX(-100%);
            }
            .sidebar.active {
                width: var(--sidebar-width);
                overflow: visible;
                transform: translateX(0);
            }
            .topbar {
                left: 0;
                display: none;
            }
            .mobile-topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
            .mobile-search {
                display: block;
            }
            .main-content {
                margin-left: 0;
                padding-top: 120px; 
            }
            .inventory-header {
                padding: 10px;
                margin: 10px;
                border-radius: 8px;
            }
            .inventory-title {
                font-size: 1.3rem;
            }

            /* Mobile header buttons */
            .header-btn {
                font-size: 14px;
                padding: 5px 10px;
            }

            /* Mobile search and controls */
            .mobile-controls {
                flex-direction: column;
                gap: 10px;
            }
            .mobile-controls > div {
                width: 100%;
            }
            .mobile-controls input {
                width: 100%;
                min-width: unset;
            }

            /* Mobile table styles */
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .table>:not(caption)>*>* {
                padding: 0.5rem 0.3rem;
                font-size: 0.85rem;
            }

            /* Hide specific columns on mobile */
            .table th:nth-child(3),
            .table td:nth-child(3) { 
                display: none;
            }
            .table th:nth-child(4),
            .table td:nth-child(4) { 
                display: none;
            }

            /* Make actions column sticky */
            .table th:nth-child(6),
            .table td:nth-child(6) {
                position: sticky;
                right: 0;
                background-color: #000;
                z-index: 2;
                min-width: 80px;
            }

            /* Customer info mobile adjustments */
            .customer-avatar1,
            .customer-avatar2 {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }
            .customer-name {
                font-size: 0.9rem;
            }
            .customer-sub {
                font-size: 0.75rem;
            }

            /* Mobile modal adjustments */
            .modal-dialog {
                margin: 10px;
                max-width: calc(100vw - 20px);
            }
            .modal-body {
                padding: 15px;
            }
            
            /* Mobile badge adjustments */
            .badge {
                font-size: 0.75rem;
                width: 50px !important;
                height: 25px !important;
            }

            /* Mobile pagination */
            .pagination-container {
                flex-direction: column;
                align-items: center;
                gap: 15px;
                text-align: center;
            }
            .pagination {
                justify-content: center;
            }
            .page-link {
                padding: 0.3rem 0.6rem;
                font-size: 0.85rem;
            }

            /* Mobile action buttons */
            .action-edit i,
            .action-delete i {
                font-size: 1rem;
            }

            .d-mobile-none {
                display: none !important;
            }
            .d-mobile-flex {
                display: flex !important;
            }
        }

        /* Tablet styles */
        @media (min-width: 769px) and (max-width: 991px) {
            .sidebar {
                width: 200px;
            }
            .main-content {
                margin-left: 200px;
            }
            .topbar {
                left: 200px;
            }
        }

        /* Desktop styles */
        @media (min-width: 992px) {
            .d-mobile-none {
                display: block !important;
            }
            .d-mobile-flex {
                display: none !important;
            }
            .mobile-topbar {
                display: none !important;
            }
            .mobile-search {
                display: none !important;
            }
        }

        /* Small mobile devices */
        @media (max-width: 576px) {
            .card-body { 
                padding: 1rem; 
            }
            .page-title { 
                font-size: 1.4rem; 
            }
            .inventory-header {
                padding: 8px;
                margin: 5px;
            }
            .header-btn {
                font-size: 12px;
                padding: 4px 8px;
            }
            .customer-avatar1,
            .customer-avatar2 {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }
            .table>:not(caption)>*>* {
                padding: 0.4rem 0.2rem;
                font-size: 0.8rem;
            }
        }

        /* Extra small devices */
        @media (max-width: 375px) {
            .modal-dialog {
                margin: 5px;
                max-width: calc(100vw - 10px);
            }
            .header-btn {
                font-size: 11px;
                padding: 3px 6px;
            }
        }
    </style>
</head>
<body>
    
<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Mobile Topbar -->
<div class="mobile-topbar d-mobile-flex" id="mobileTopbar">
    <div class="d-flex align-items-center">
        <button class="btn btn-outline-light btn-sm me-2" id="mobileSidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <h6 class="mb-0 text-white">Staff Management</h6>
    </div>
    <div class="d-flex align-items-center">
        <div class="topbar-icon position-relative me-2" style="background: none; width: 30px; height: 30px;">
            <i class="bi bi-bell fs-6 text-white"></i>
            <span class="notification-badge d-inline-block rounded-circle" 
                  style="width: 8px; height: 8px; background-color: #ffc107; position: absolute; top: 2px; right: 2px;"></span>
        </div>
        <div class="d-flex justify-content-center align-items-center rounded-circle" 
             style="width:30px; height:30px; background-color:#070c17ff; color: #ffc107;">
            <i class="bi bi-person-fill" style="font-size:16px;"></i>
        </div>
    </div>
</div>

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
    <form method="GET" action="{{ route('superadmin.staff.index') }}">
        <input type="text" class="form-control form-control-sm text-white border-0 mobile-search-input" 
               name="search"
               placeholder="Search staff..." 
               style="background-color: #070c17ff;"
               value="{{ request('search') }}">
    </form>
</div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4" id="topbar">
    <div class="d-flex align-items-center">
        <h4 class="mb-0 text-white">Accounts Management(Super Admin)</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <!-- Search Box -->
        <form class="d-flex w-100 w-md-auto d-mobile-none" method="GET" action="{{ route('superadmin.staff.index') }}">
            <input type="text" class="form-control form-control-sm text-white border-0 topbar-search" 
                   name="search"
                   placeholder="Search staff..." 
                   style="min-width: 150px; background-color: #070c17ff;"
                   value="{{ request('search') }}">
        </form>

       <!-- Notification Bell -->
<div class="topbar-icon position-relative me-3" style="cursor:pointer;" id="notificationBell">
    <!-- White bell, no background -->
    <i class="bi bi-bell fs-4 text-white" style="background:none;"></i>
    @if($unreadCount > 0)
        <span class="position-absolute top-0 start-100 translate-middle d-flex justify-content-center align-items-center rounded-circle notification-badge" 
              style="background:#FFD700; color:#000; width:14px; height:14px; font-size:10px; border:none; padding:0;">
            {{ $unreadCount }}
        </span>
    @endif
</div>

<!-- Notification Dropdown -->
<div class="notification-panel shadow rounded" id="notificationDropdown" 
     style="display:none; position:absolute; right:20px; top:60px; width:350px; max-height:400px; overflow-y:auto; background:#fff; z-index:1000;">
    <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
        <!-- Title -->
        <h6 class="mb-0 fw-bold" style="color:#FFD700;">Staff Notifications</h6>
        @if($unreadCount > 0)
            <button class="btn btn-sm btn-outline-primary" id="markAllRead">Mark all read</button>
        @endif
    </div>
    <div id="notificationItems">
        @forelse($staffNotifications as $notification)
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
    </form>
        </div>
    </div>
</div>

<!-- Main Content -->
<main class="main-content">
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success" style="background-color: #1a1a1a; color: #fff; border: 1px solid #28a745; border-radius: 8px; padding: 10px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif
       
<!-- Inventory Header -->
<div class="inventory-header rounded" style="background-color: #000; color: #fff;">
    <div class="d-flex justify-content-start align-items-center flex-wrap gap-3">
        <!-- Customers Button -->
        <a href="http://127.0.0.1:8000/superadmin/accounts">
            <button class="header-btn">
                <i class="bi bi-person-fill"></i> Customers
            </button>
        </a>
        <!-- Vendors Button -->
        <a href="http://127.0.0.1:8000/superadmin/vendors">
            <button class="header-btn">
                <i class="bi bi-building me-1"></i> Vendors
            </button>
        </a>
        <a href="#">
            <button class="header-btn active">
                <i class="bi bi-people me-1"></i> Staff
            </button>
        </a>
    </div>
    <!-- Horizontal Line Divider -->
    <div style="border-top: 1px solid #444; padding: 3px 10px;"></div>
    <!-- Staff Accounts Section -->
    <div class="d-flex justify-content-between align-items-center gap-3 mobile-controls" style="max-width: 100%;">
        <!-- Section Title -->
        <h5 class="text-white mb-0">Staff Accounts</h5>
        <div class="d-flex align-items-center" style="gap: 5px;">
            <!-- Filter Form -->
            <form method="GET" action="{{ route('superadmin.staff.index') }}" class="d-flex align-items-center" style="gap: 5px;">
                <!-- Search Bar -->
                <div style="position: relative; width: 200px; padding: 2px; border-radius: 2px;">
                    <i class="bi bi-search" 
                       style="position: absolute; left: 8px; top: 50%; transform: translateY(-50%); color: white; pointer-events: none;"></i>
                    <input type="text" class="form-control form-control-sm text-white search-input" 
                           name="search" 
                           placeholder="Search staff..." 
                           value="{{ request('search') }}"
                           style="min-width: 150px; padding-left: 28px; background-color:#000; border: 1px solid #444;">
                </div>
                <!-- Role Filter Dropdown -->
                <div class="dropdown">
                    <button class="btn d-flex align-items-center justify-content-center" 
                            type="button" 
                            data-bs-toggle="dropdown" 
                            aria-expanded="false"
                            style="background-color: #000; color: #fff; border: 1px solid #444; padding: 7px; border-radius: 7px;"> 
                        <i class="bi bi-funnel"></i> 
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark" style="background-color: #000; border: 1px solid #444;">
                        <li><button type="submit" name="role" value="" class="dropdown-item filter-option {{ request('role') == '' ? 'active' : '' }}">All Roles</button></li>
                        <li><button type="submit" name="role" value="store_manager" class="dropdown-item filter-option {{ request('role') == 'store_manager' ? 'active' : '' }}">Store Manager</button></li>
                        <li><button type="submit" name="role" value="sales_associate" class="dropdown-item filter-option {{ request('role') == 'sales_associate' ? 'active' : '' }}">Sales Associate</button></li>
                    </ul>
                </div>
                <!-- Hidden submit button for form submission -->
                <button type="submit" style="display: none;"></button>
            </form>
            <!-- Add Staff Button -->
            <button class="btn d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addStaffModal"
                    style="background-color: #ffc107; color: #000; border: none; padding: 7px 12px; border-radius: 7px; white-space: nowrap;">
                <i class="bi bi-plus ms-1"></i> Add Staff
            </button>
            <!-- Add Staff Modal -->
            <div class="modal fade" id="addStaffModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
                        <!-- Header -->
                        <div class="modal-header" style="border: none;">
                            <h5 class="modal-title">Add New Staff Member</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <!-- Body -->
                        <div class="modal-body">
                            <form action="{{ route('superadmin.staff.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="add-fullname" class="form-label" style="color:#ccc;">Full Name</label>
                                    <input type="text" class="form-control form-control-sm custom-input" id="add-fullname" name="name" placeholder="" value="{{ old('name') }}">
                                    @error('name')
                                        <div class="text-danger" style="font-size: 0.85rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="add-email" class="form-label" style="color:#ccc;">Email Address</label>
                                    <input type="email" class="form-control form-control-sm custom-input" id="add-email" name="email" placeholder="" value="{{ old('email') }}">
                                    @error('email')
                                        <div class="text-danger" style="font-size: 0.85rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="add-phone" class="form-label" style="color:#ccc;">Phone Number</label>
                                    <input type="text" class="form-control form-control-sm custom-input" id="add-phone" name="phone" placeholder="" value="{{ old('phone') }}">
                                    @error('phone')
                                        <div class="text-danger" style="font-size: 0.85rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="add-role" class="form-label" style="color:#ccc;">Role</label>
                                    <select class="form-select form-select-sm" id="add-role" name="role" style="background-color: #1a2332; color: #fff; border: 1px solid #333;">
                                        <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select Role</option>
                                        <option value="store_manager" {{ old('role') == 'store_manager' ? 'selected' : '' }}>Store Manager</option>
                                        <option value="sales_associate" {{ old('role') == 'sales_associate' ? 'selected' : '' }}>Sales Associate</option>
                                    </select>
                                    @error('role')
                                        <div class="text-danger" style="font-size: 0.85rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
    <label for="add-store" class="form-label" style="color:#ccc;">Store</label>
    <select class="form-select form-select-sm" id="add-store" name="store" style="background-color: #1a2332; color: #fff; border: 1px solid #333;">
        <option value="" disabled {{ old('store') ? '' : 'selected' }}>Select Store</option>
        <option value="Colombo" {{ old('store') == 'Colombo' ? 'selected' : '' }}>Colombo</option>
        <option value="Kandy" {{ old('store') == 'Kandy' ? 'selected' : '' }}>Kandy</option>
        <option value="Galle" {{ old('store') == 'Galle' ? 'selected' : '' }}>Galle</option>
        <option value="Jaffna" {{ old('store') == 'Jaffna' ? 'selected' : '' }}>Jaffna</option>
      
    </select>
    @error('store')
        <div class="text-danger" style="font-size: 0.85rem;">{{ $message }}</div>
    @enderror
</div>

                                <div class="modal-footer" style="border: none;">
                                    <button type="button" class="btn" data-bs-dismiss="modal" 
                                            style="background-color:#1a2035; color:white; border:1px solid #444;">Cancel</button>
                                    <button type="submit" class="btn" style="background-color:#ffc107; color:black;">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Edit Staff Modal -->
            <div class="modal fade" id="editStaffModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
                        <!-- Header -->
                        <div class="modal-header" style="border: none;">
                            <h5 class="modal-title">Edit Staff Member</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <!-- Body -->
                        <div class="modal-body">
                            <form id="edit-staff-form" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="id" id="edit-id">
                                <div class="mb-3">
                                    <label for="edit-fullname" class="form-label" style="color:#ccc;">Full Name</label>
                                    <input type="text" class="form-control form-control-sm custom-input" id="edit-fullname" name="name" placeholder="">
                                    @error('name')
                                        <div class="text-danger" style="font-size: 0.85rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="edit-email" class="form-label" style="color:#ccc;">Email Address</label>
                                    <input type="email" class="form-control form-control-sm custom-input" id="edit-email" name="email" placeholder="">
                                    @error('email')
                                        <div class="text-danger" style="font-size: 0.85rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="edit-phone" class="form-label" style="color:#ccc;">Phone Number</label>
                                    <input type="text" class="form-control form-control-sm custom-input" id="edit-phone" name="phone" placeholder="">
                                    @error('phone')
                                        <div class="text-danger" style="font-size: 0.85rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="edit-role" class="form-label" style="color:#ccc;">Role</label>
                                    <select class="form-select form-select-sm" id="edit-role" name="role" style="background-color: #1a2332; color: #fff; border: 1px solid #333;">
                                        <option value="" disabled>Select Role</option>
                                        <option value="store_manager">Store Manager</option>
                                        <option value="sales_associate">Sales Associate</option>
                                        
                                    </select>
                                    @error('role')
                                        <div class="text-danger" style="font-size: 0.85rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
    <label for="edit-store" class="form-label" style="color:#ccc;">Store</label>
    <select class="form-select form-select-sm" id="edit-store" name="store" 
            style="background-color: #1a2332; color: #fff; border: 1px solid #333;">
        <option value="" disabled>Select Store</option>
        <option value="Colombo">Colombo</option>
        <option value="Kandy">Kandy</option>
        <option value="Galle">Galle</option>
        <option value="Jaffna">Jaffna</option>
        <!-- Add more stores as needed -->
    </select>
    @error('store')
        <div class="text-danger" style="font-size: 0.85rem;">{{ $message }}</div>
    @enderror
</div>

                                <div class="modal-footer" style="border: none;">
                                    <button type="button" class="btn" data-bs-dismiss="modal" 
                                            style="background-color:#1a2035; color:white; border:1px solid #444;">Cancel</button>
                                    <button type="submit" class="btn" style="background-color:#ffc107; color:black;">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Delete Confirmation Modal -->
            <div class="modal fade" id="deleteStaffModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
                        <div class="modal-header" style="border: none;">
                            <h5 class="modal-title">Confirm Deletion</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Are you sure you want to delete this staff member?</p>
                            <form id="delete-staff-form" method="POST">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="id" id="delete-id">
                                <div class="modal-footer" style="border: none;">
                                    <button type="button" class="btn" data-bs-dismiss="modal" 
                                            style="background-color:#1a2035; color:white; border:1px solid #444;">Cancel</button>
                                    <button type="submit" class="btn" style="background-color:#dc3545; color:white;">Delete</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Table -->
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Role</th>
                    <th>Contact Info</th>
                    <th>Store</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($allStaff ?? $staff as $employee)
                    <tr data-name="{{ $employee->name }}" data-role="{{ $employee->role }}">
                        <td>
                            <div class="customer-info">
                                <div class="customer-avatar{{ $employee->id % 2 == 0 ? '2' : '1' }}">
                                    {{ strtoupper(substr($employee->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="customer-name">{{ $employee->name }}</div>
                                    <div class="customer-sub">Employee # {{ $employee->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $employee->role == 'store_manager' ? 'Store Manager' : 'Sales Associate' }}</td>
                        <td class="contact-info">
                            <div><i class="bi bi-envelope"></i> {{ $employee->email }}</div>
                            <div><i class="bi bi-telephone"></i> {{ $employee->phone ?? 'N/A' }}</div>
                        </td>
                        <td>{{ $employee->store }}</td>
                        <td>
                            <span class="badge rounded-circle text-success bg-light" style="width:55px; height:30px; display:inline-flex; align-items:center; justify-content:center; font-size:14px;">
                                Active
                            </span>
                        </td>
                        <td>
                            <button class="action-btn action-edit" data-bs-toggle="modal" data-bs-target="#editStaffModal"
                                    data-id="{{ $employee->id }}"
                                    data-name="{{ $employee->name }}"
                                    data-email="{{ $employee->email }}"
                                    data-phone="{{ $employee->phone ?? '' }}"
                                    data-role="{{ $employee->role }}">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="action-btn action-delete" data-bs-toggle="modal" data-bs-target="#deleteStaffModal"
                                    data-id="{{ $employee->id }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
   <!-- Footer -->
<div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
    <div class="footer-text">
        Showing{{ $staff->lastItem() }} of {{ $staff->total() }} staff
    </div>

    <nav>
        <ul class="pagination mb-0">
            {{-- Previous Page --}}
            @if ($staff->onFirstPage())
                <li class="page-item disabled"><span class="page-link">Previous</span></li>
            @else
                <li class="page-item"><a class="page-link" href="{{ $staff->previousPageUrl() }}">Previous</a></li>
            @endif

            {{-- Page Numbers --}}
            @foreach ($staff->getUrlRange(1, $staff->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $staff->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach

            {{-- Next Page --}}
            @if ($staff->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $staff->nextPageUrl() }}">Next</a></li>
            @else
                <li class="page-item disabled"><span class="page-link">Next</span></li>
            @endif
        </ul>
    </nav>
</div>


    </div>
</main>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>  
// Search and filter functionality
const searchInput = document.querySelector('.search-input');
const topbarSearch = document.querySelector('.topbar-search');
const mobileSearch = document.querySelector('.mobile-search-input');
const filterForm = document.querySelector('form[action="{{ route('superadmin.staff.index') }}"]');
let selectedRole = '{{ request("role") }}';

// Search functionality for topbar search box
if (topbarSearch) {
    topbarSearch.addEventListener('input', function() {
        searchInput.value = this.value; 
        mobileSearch.value = this.value; 
        filterForm.submit(); 
    });
}

// Search functionality for inventory header search box
if (searchInput) {
    searchInput.addEventListener('input', function() {
        topbarSearch.value = this.value; 
        mobileSearch.value = this.value; 
        filterForm.submit(); 
    });
}

// Search functionality for mobile search box
if (mobileSearch) {
    mobileSearch.addEventListener('input', function() {
        searchInput.value = this.value; 
        topbarSearch.value = this.value; 
        mobileSearch.form.submit(); 
    });
}

// Filter option click handler
document.querySelectorAll('.filter-option').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault(); 
        selectedRole = this.getAttribute('value');
        filterForm.querySelector('input[name="role"]').value = selectedRole; 
        filterForm.submit(); 

        // Update active class for visual feedback
        document.querySelectorAll('.filter-option').forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');
    });
});

// Ensure the correct role is marked as active on page load
document.querySelectorAll('.filter-option').forEach(button => {
    if (button.getAttribute('value') === selectedRole) {
        button.classList.add('active');
    }
});

// Add hidden input for role to the form
const roleInput = document.createElement('input');
roleInput.type = 'hidden';
roleInput.name = 'role';
roleInput.value = selectedRole;
filterForm.appendChild(roleInput);

// Edit button click handler
document.querySelectorAll('.action-edit').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const name = this.getAttribute('data-name');
        const email = this.getAttribute('data-email');
        const phone = this.getAttribute('data-phone');
        const role = this.getAttribute('data-role');

        
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-fullname').value = name;
        document.getElementById('edit-email').value = email;
        document.getElementById('edit-phone').value = phone;
        document.getElementById('edit-role').value = role;

       
        document.getElementById('edit-staff-form').action = `/superadmin/staff/${id}`;
    });
});

// Delete button click handler
document.querySelectorAll('.action-delete').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');

        document.getElementById('delete-id').value = id;
        document.getElementById('delete-staff-form').action = `/superadmin/staff/${id}`;
    });
});

const bell = document.getElementById('notificationBell');
const dropdown = document.getElementById('notificationDropdown');
const markAllReadBtn = document.getElementById('markAllRead');

// Toggle dropdown
bell.addEventListener('click', function(e) {
    e.stopPropagation();
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
});

// Mark all as read
if (markAllReadBtn) {
    markAllReadBtn.addEventListener('click', function(e) {
        e.preventDefault();
        fetch("{{ route('superadmin.superadmin.staff.notifications.markRead') }}", {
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

// Close when clicking outside
document.addEventListener('click', function(e) {
    if (!bell.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.style.display = 'none';
    }
});
</script>
</body>
</html>