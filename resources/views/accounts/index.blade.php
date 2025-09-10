<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Luxury Gems - Accounts Management</title>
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
        }

        .text-light-gray {
            color: #545454ff; 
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
        }
        .sidebar-menu .nav-link:hover,
        .sidebar-menu .nav-link.active {
            color: var(--accent);
            background-color: #070c17ff;
            border-left: 3px solid var(--accent);
        }
        .sidebar-menu .nav-link i { margin-right: 12px; font-size: 1.1rem; width: 24px; text-align: center; }
        .sidebar-divider { border-top: 2px solid #333; margin: 15px 0; padding: 0px; }
        .sidebar-logout .nav-link { color: #070c17ff; transition: all 0.3s; }
        .sidebar-logout .nav-link:hover { color: #adb5bd; background-color: rgba(255, 255, 255, 0.05); }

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
         

        /* Placeholder text color white */
        .search-input::placeholder {
         color: #fff;
        opacity: 1; /* Ensure full visibility in all browsers */
        }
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
            padding-left: 20px;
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

        td.contact-info,
        td:nth-child(3),
        td:nth-child(5) {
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

        .contact-info i {
            margin-right: 5px;
        }

        td.spent {
            color: green;
            font-weight: 500;
        }

        .action-btn {
            border: none;
            padding: 5px 8px;
            border-radius: 5px;
            cursor: pointer;
            color: #fff;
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

       .custom-input {
    background-color: #1a2035;
    color: #fff; 
    border: 1px solid #444; 
}


        .custom-input::placeholder {
            color: #fff7f7ff;
            opacity: 1;
        }

        .custom-input {
           background-color: #191f36ff;  
             color: #fff;              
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

        /* UI Updates to match the image */
        .customer-table-container {
            background-color: #000;
            border-radius: 8px;
            overflow: hidden;
            margin-top: 20px;
        }
        
        .customer-table-header {
            background-color: #121212;
            padding: 15px;
            border-bottom: 1px solid #2a2a2a;
        }
        
        .customer-table-title {
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: 0;
            color: #fff;
        }
        
        .table-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .search-input {
            background-color: #1a1a1a;
            border: 1px solid #333;
            color: #fff;
            padding: 7px 12px;
            border-radius: 6px;
            width: 200px;
        }
        
        .filter-btn {
            background-color: #000;
            color: #fff;
            border: 1px solid #444;
            padding: 7px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .add-customer-btn {
            background-color: #ffc107;
            color: #000;
            border: none;
            padding: 7px 12px;
            border-radius: 7px;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .customer-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .customer-table th {
            text-align: left;
            padding: 12px 15px;
            color: #545454ff;
            font-weight: 600;
            border-bottom: 2px solid #2a2a2a;
        }
        
        .customer-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #2a2a2a;
        }
        
        .customer-table tr:last-child td {
            border-bottom: none;
        }
        
        .customer-email, .customer-phone {
            color: #545454ff;
        }
        
        .customer-purchases, .customer-last-purchase {
            color: #545454ff;
        }
        
        .customer-total-spent {
            color: green;
            font-weight: 500;
        }
        
        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background-color: #121212;
            border-top: 1px solid #2a2a2a;
        }
        
        .footer-text {
            color: #545454ff;
            margin: 0;
        }

        /* Mobile optimizations */
        @media (max-width: 768px) {
          .sidebar {
    width: 0;                /* hidden by default */
    overflow: hidden;
    transition: width 0.3s ease; /* smooth slide */
    z-index: 1002;
}

.sidebar.active {
    width: 250px;            /* smaller width instead of 100% */
    overflow: visible;
}

            .topbar {
    left: 0;
    display: none; /* keep hidden on mobile if needed */
    height: 60px; /* make sure height is defined */
    background-color: #000000ff;
    z-index: 1000; /* stay above content */
}

.mobile-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 60px;
}

.main-content {
    margin-left: 0; /* adjust if sidebar is open */
    padding-top: 70px; /* gap from topbar (topbar height + 10px spacing) */
    padding-left: 10px;
    padding-right: 10px;
}

            .inventory-header {
                padding: 10px;
            }
            .inventory-title {
                font-size: 1.3rem;
            }
            .d-mobile-none {
                display: none !important;
            }
            .d-mobile-flex {
                display: flex !important;
            }
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .table>:not(caption)>*>* {
                padding: 0.5rem 0.4rem;
                font-size: 0.85rem;
                white-space: nowrap;
            }
            .inventory-buttons {
                flex-direction: column;
                gap: 8px;
                margin-top: 10px;
            }
            .inventory-buttons .btn {
                width: 100%;
                justify-content: center;
            }
            .search-categories-container {
                flex-direction: column;
            }
            .search-categories-container .btn {
                width: 100%;
                margin-top: 10px;
            }
            .pagination-container {
                flex-direction: column;
                align-items: center;
                gap: 10px;
            }
            .pagination-container p {
                order: 2;
            }
            .pagination {
                order: 1;
            }
            .card {
                margin-bottom: 15px;
            }
            .table th:nth-child(3),
            .table td:nth-child(3),
            .table th:nth-child(4),
            .table td:nth-child(4),
            .table th:nth-child(5),
            .table td:nth-child(5) {
                display: none;
            }
            .table th:nth-child(6),
            .table td:nth-child(6) {
                position: sticky;
                right: 0;
                background-color: #000;
                z-index: 1;
            }
            .header-btn {
                padding: 5px 8px;
                font-size: 14px;
            }
            .vendor-accounts-section {
                flex-direction: column;
                gap: 10px;
            }
            .vendor-controls {
                flex-direction: column;
                gap: 10px;
                width: 100%;
            }
            .vendor-controls .search-container {
                width: 100%;
            }
            .vendor-controls .btn {
                width: 100%;
            }
            .modal-dialog {
                margin: 10px;
            }
            .footer-text {
                font-size: 0.8rem;
                text-align: center;
                width: 100%;
            }
            .pagination {
                flex-wrap: wrap;
                justify-content: center;
            }
            .pagination .page-item {
                margin: 2px;
            }
            
            /* Mobile specific for new UI */
            .customer-table-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .table-controls {
                width: 100%;
                justify-content: space-between;
            }
            
            .search-input {
                width: 65%;
            }
            
            .customer-table th:nth-child(3),
            .customer-table td:nth-child(3),
            .customer-table th:nth-child(4),
            .customer-table td:nth-child(4),
            .customer-table th:nth-child(5),
            .customer-table td:nth-child(5) {
                display: none;
            }
        }

        @media (min-width: 769px) {
            .d-mobile-none {
                display: block !important;
            }
            .d-mobile-flex {
                display: none !important;
            }
            .mobile-topbar {
                display: none !important;
            }
        }

        @media (max-width: 576px) {
            .card-body { padding: 1rem; }
            .page-title { font-size: 1.4rem; }
            .table>:not(caption)>*>* {
                padding: 0.4rem 0.3rem;
            }
            .table th:nth-child(2),
            .table td:nth-child(2) {
                display: none;
            }
            .customer-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 2px;
            }
            .customer-avatar {
                width: 30px;
                height: 30px;
                font-size: 0.8rem;
            }
            .customer-name {
                font-size: 0.9rem;
            }
            .customer-sub {
                font-size: 0.7rem;
            }
            .action-btn i {
                font-size: 1rem;
            }
            
            /* Mobile specific for new UI */
            .customer-table th:nth-child(2),
            .customer-table td:nth-child(2) {
                display: none;
            }

            .search-input:focus {
                outline: none;
                border-color: #ffc107;
                box-shadow: 0 0 5px rgba(255, 193, 7, 0.5);
            }
            .search-input::placeholder {
                color: #888;
            }
        }
    </style>
</head>
<body>


<!-- Sidebar -->
<div class="sidebar">
    <div>
        <div class="sidebar-header px-3 mb-3">
            <div class="d-flex align-items-center">
                <div class="rounded-circle overflow-hidden me-3" style="width: 45px; height: 45px;">
                    <img src="{{ asset('images/img1.png') }}" alt="Logo" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div>
                    <h5 class="mb-0">Luxury Gems</h5>
                    <small>Super Admin Panel</small>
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
    <div class="px-0 mb-0.5 mt-auto">
        <div class="sidebar-divider my-2"></div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-secondary fw-semibold" href="{{ route('logout') }}"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    <i class="bi bi-box-arrow-right me-3"></i>Logout
</a>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>

            </li>
        </ul>
    </div>
</div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-3 px-lg-4">
    <div class="d-flex align-items-center">
        <button class="btn btn-dark d-lg-none me-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <h4 class="mb-0 text-white d-none d-lg-block">Accounts Management (Super Admin)</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
       <form class="d-flex w-100 w-md-auto d-mobile-none align-items-center gap-2" role="search">
    <div class="search-container" style="position: relative; display: inline-block;">
        <input type="text" name="search" class="search-input form-control form-control-sm" 
               placeholder="Search ..." 
               aria-label="Search customers"
               value="{{ request()->query('search') }}"
               style="background-color: #070c17ff; color: #fff; border: 1px solid #333; padding: 5px 5px 5px 28px; border-radius: 5px; width: 200px;">
    </div>
</form>

        <div class="topbar-icon position-relative" style="background: none;">
            <i class="bi bi-bell fs-5 text-white"></i>
            <span class="notification-badge d-inline-block rounded-circle" 
                  style="width: 10px; height: 10px; background-color: #ffc107; position: absolute; top: 0; right: 0;"></span>
        </div>

        <!--user dropdown-->
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="d-flex justify-content-center align-items-center rounded-circle" 
                     style="width:35px; height:35px; background-color:#070c17ff; color: #ffc107; margin-right:8px;">
                    <i class="bi bi-person-fill" style="font-size:20px;"></i>
                </div>
        @php
    use App\Models\User;

    // Get the latest registered superadmin
    $superAdmin = User::where('role', 'super_admin')
                      ->orderBy('created_at', 'desc')
                      ->first();
@endphp

<div class="d-flex flex-column">
    @if($superAdmin)
        <span class="d-none d-md-inline">{{ $superAdmin->name }}</span>
        <small class="text-warning" style="font-size:0.75rem;">superadmin</small>
    @else
        <span class="d-none d-md-inline">Super Admin</span>
        <small class="text-warning" style="font-size:0.75rem;">superadmin</small>
    @endif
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
        <!-- Inventory Header -->
        <div class="inventory-header rounded" style="background-color: #000; color: #fff;">
            <div class="d-flex justify-content-start align-items-center flex-wrap gap-3">
                <button class="header-btn active">
                    <i class="bi bi-person-fill"></i> Customers
                </button>
                <a href="{{ url('/admin/vendors') }}">
                    <button class="header-btn">
                        <i class="bi bi-building me-1"></i> Vendors
                    </button>
                </a>
            </div>
            <!-- Horizontal Line Divider -->
            <div style="border-top: 1px solid #444; padding: 3px 10px;"></div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Add Customer Modal -->
        <div class="modal fade" id="addCustomerModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
                    <!-- Header -->
                    <div class="modal-header" style="border: none;">
                        <h5 class="modal-title">Add New Customer</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <!-- Body -->
                    <div class="modal-body">
                        <form action="{{ route('admin.customers.store') }}" method="POST" id="addCustomerForm">
                            @csrf
                            <div class="mb-3">
                                <label for="fullname" class="form-label" style="color:#ccc;">Full Name</label>
                                <input type="text" class="form-control form-control-sm custom-input" id="fullname" name="name" placeholder="">
                                @error('name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label" style="color:#ccc;">Email Address</label>
                                <input type="email" class="form-control form-control-sm custom-input" id="email" name="email" placeholder="">
                                @error('email')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label" style="color:#ccc;">Phone Number</label>
                                <input type="text" class="form-control form-control-sm custom-input" id="phone" name="phone" placeholder="">
                                @error('phone')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Footer -->
                            <div class="modal-footer" style="border: none;">
                                <button type="button" class="btn" data-bs-dismiss="modal" style="background-color:#1a2035; color:white; border:1px solid #444;">Cancel</button>
                                <button type="submit" class="btn" style="background-color:#ffc107; color:black;">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Customer Modal -->
        <div class="modal fade" id="editCustomerModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="background-color: #1a2035; color:white; border-radius:12px;">
                    <!-- Header -->
                    <div class="modal-header" style="border: none;">
                        <h5 class="modal-title">Edit Customer</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <!-- Body -->
                    <div class="modal-body">
                        <form id="editCustomerForm" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" id="edit_customer_id" name="id">
                            <div class="mb-3">
                                <label for="edit_fullname" class="form-label" style="color: #ffffffff;">Full Name</label>
                                <input type="text" class="form-control form-control-sm custom-input" id="edit_fullname" name="name" placeholder="">
                                @error('name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="edit_email" class="form-label" style="color: #ffffffff;">Email Address</label>
                                <input type="email" class="form-control form-control-sm custom-input" id="edit_email" name="email" placeholder="">
                                @error('email')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="edit_phone" class="form-label" style="color: #fffbfbff;">Phone Number</label>
                                <input type="text" class="form-control form-control-sm custom-input" id="edit_phone" name="phone" placeholder="">
                                @error('phone')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <!-- Footer -->
                            <div class="modal-footer" style="border: none;">
                                <button type="button" class="btn" data-bs-dismiss="modal" style="background-color:#1a2035; color:white; border:1px solid #444;">Cancel</button>
                                <button type="submit" class="btn" style="background-color:#ffc107; color:black;">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="deleteCustomerModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
                    <!-- Header -->
                    <div class="modal-header" style="border: none;">
                        <h5 class="modal-title">Delete Customer</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <!-- Body -->
                    <div class="modal-body">
                        <p>Are you sure you want to delete this customer? This action cannot be undone.</p>
                        <form id="deleteCustomerForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" id="delete_customer_id" name="id">
                        </form>
                    </div>
                    <!-- Footer -->
                    <div class="modal-footer" style="border: none;">
                        <button type="button" class="btn" data-bs-dismiss="modal" style="background-color:#1a2035; color:white; border:1px solid #444;">Cancel</button>
                        <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Accounts Section -->
        <div class="d-flex justify-content-between align-items-center gap-3 mt-4" style="max-width: 100%;">
            <h5 class="text-white mb-0">Customer Accounts</h5>
            <div class="d-flex align-items-center" style="gap: 5px;">
                <div style="width: 200px; padding: 2px; border-radius: 2px;">
                    <input type="text" class="search-input form-control form-control-sm text-white" 
                           placeholder="Search customer..." 
                           aria-label="Search customers"
                           style="min-width: 150px; background-color:#000; border: 1px solid #444; color: #fff;">
                </div>

                 <!-- Filter Button -->
<div class="dropdown">
    <button class="btn d-flex align-items-center justify-content-center dropdown-toggle" 
            type="button" 
            data-bs-toggle="dropdown" 
            style="background-color: #000; color: #fff; border: 1px solid #444; padding: 7px; border-radius: 7px;">
        <i class="bi bi-funnel"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-dark" id="filterMenu">
    <li><a class="dropdown-item" href="#" data-filter="recent_orders">Recent Orders</a></li>
    <li><a class="dropdown-item" href="#" data-filter="items_supplied">Items Supplied</a></li>
    <li><a class="dropdown-item" href="#" data-filter="">Clear Filter</a></li>
</ul>

</div>

                <!-- Add Customer Button -->
                <button class="btn d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addCustomerModal"
                        style="background-color: #ffc107; color: #000; border: none; padding: 7px 12px; border-radius: 7px; white-space: nowrap;">
                    <i class="bi bi-plus ms-1"></i> Add Customer
                </button>
            </div>
        </div>
        <div id="noResults" class="text-center text-secondary mt-3" style="display: none;">
            No customers found matching your criteria.
        </div>
        <!-- Table -->
        <div class="table-responsive">
            <table class="customer-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Contact Info</th>
                        <th>Purchases</th>
                        <th>Total Spent</th>
                        <th>Last Purchase</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                        <tr>
                            <td>
                                <div class="customer-info">
                                    <div class="customer-avatar">{{ strtoupper(substr($customer->name, 0, 2)) }}</div>
                                    <div>
                                        <div class="customer-name">{{ $customer->name }}</div>
                                        <div class="customer-sub">{{ $customer->customer_number }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="contact-info">
                                <div class="customer-email"><i class="bi bi-envelope"></i> {{ $customer->email }}</div>
                                <div class="customer-phone"><i class="bi bi-telephone"></i> {{ $customer->phone ?? 'N/A' }}</div>
                            </td>
                            <td class="customer-purchases">{{ $customer->purchases }}</td>
                            <td class="customer-total-spent">${{ number_format($customer->total_spent, 2) }}</td>
                            <td class="customer-last-purchase">{{ $customer->last_purchase ?? 'N/A' }}</td>
                            <td>
                                <button class="action-btn action-edit" data-id="{{ $customer->id }}" data-name="{{ $customer->name }}" data-email="{{ $customer->email }}" data-phone="{{ $customer->phone }}" aria-label="Edit customer"><i class="bi bi-pencil-square"></i></button>
                                <button class="action-btn action-delete" data-id="{{ $customer->id }}" aria-label="Delete customer"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Table Footer -->
      <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
    <p class="footer-text">
        Showing {{ $customers->firstItem() }} to {{ $customers->lastItem() }} of {{ $customers->total() }} customers
    </p>

    <nav>
        <ul class="pagination mb-0">

            {{-- Previous Button --}}
            @if ($customers->onFirstPage())
                <li class="page-item disabled"><span class="page-link">Previous</span></li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $customers->previousPageUrl() }}">Previous</a>
                </li>
            @endif

            {{-- Page Numbers --}}
            @foreach ($customers->getUrlRange(1, $customers->lastPage()) as $page => $url)
                @if ($page == $customers->currentPage())
                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Next Button --}}
            @if ($customers->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $customers->nextPageUrl() }}">Next</a>
                </li>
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
    // Mobile sidebar toggle
    document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');

    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('collapsed'); // adds/removes 'collapsed' class
    });
});

    // Desktop sidebar toggle
    document.getElementById('sidebarToggle').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('active');
    });

    // Toggle active class on header buttons
    const buttons = document.querySelectorAll('.header-btn');
    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });

    // AJAX form submission for adding customer
    document.querySelector('#addCustomerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const formData = new FormData(form);
        
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
        submitBtn.disabled = true;

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            // Check if response is JSON
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                return response.json();
            } else {
                return response.text().then(text => {
                    throw new Error('Server returned non-JSON response: ' + text);
                });
            }
        })
        .then(data => {
            if (data.success) {
                // Show success message
                const successAlert = document.createElement('div');
                successAlert.className = 'alert alert-success alert-dismissible fade show mt-3';
                successAlert.innerHTML = `
                    ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                `;
                document.querySelector('.container-fluid').insertBefore(successAlert, document.querySelector('.inventory-header'));
                
                // Close modal and reset form
                bootstrap.Modal.getInstance(document.getElementById('addCustomerModal')).hide();
                form.reset();
                
                // Reload page after a short delay to see the new customer
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                // Show validation errors
                let errorHtml = '<ul>';
                for (const field in data.errors) {
                    data.errors[field].forEach(error => {
                        errorHtml += `<li>${error}</li>`;
                    });
                }
                errorHtml += '</ul>';
                
                alert('Error: ' + errorHtml);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Even if there's an error, if the customer was added, we can just reload
            alert('Customer may have been added successfully. Page will refresh.');
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        })
        .finally(() => {
            // Restore button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });

    // Edit customer functionality
    document.querySelectorAll('.action-edit').forEach(button => {
        button.addEventListener('click', function() {
            const customerId = this.getAttribute('data-id');
            const customerName = this.getAttribute('data-name');
            const customerEmail = this.getAttribute('data-email');
            const customerPhone = this.getAttribute('data-phone');
            
            // Populate the edit form
            document.getElementById('edit_customer_id').value = customerId;
            document.getElementById('edit_fullname').value = customerName;
            document.getElementById('edit_email').value = customerEmail;
            document.getElementById('edit_phone').value = customerPhone || '';
            
            // Set the form action
            document.getElementById('editCustomerForm').action = `/admin/customers/${customerId}`;
            
            // Show the modal
            const editModal = new bootstrap.Modal(document.getElementById('editCustomerModal'));
            editModal.show();
        });
    });

    // AJAX form submission for editing customer
    document.querySelector('#editCustomerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const formData = new FormData(form);
        const customerId = document.getElementById('edit_customer_id').value;
        
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Updating...';
        submitBtn.disabled = true;

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
                'X-HTTP-Method-Override': 'PUT'
            }
        })
        .then(response => {
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                return response.json();
            } else {
                return response.text().then(text => {
                    throw new Error('Server returned non-JSON response: ' + text);
                });
            }
        })
        .then(data => {
            if (data.success) {
                // Show success message
                const successAlert = document.createElement('div');
                successAlert.className = 'alert alert-success alert-dismissible fade show mt-3';
                successAlert.innerHTML = `
                    ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                `;
                document.querySelector('.container-fluid').insertBefore(successAlert, document.querySelector('.inventory-header'));
                
                // Close modal
                bootstrap.Modal.getInstance(document.getElementById('editCustomerModal')).hide();
                
                // Reload page after a short delay to see the updated customer
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                // Show validation errors
                let errorHtml = '<ul>';
                for (const field in data.errors) {
                    data.errors[field].forEach(error => {
                        errorHtml += `<li>${error}</li>`;
                    });
                }
                errorHtml += '</ul>';
                
                alert('Error: ' + errorHtml);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the customer.');
        })
        .finally(() => {
            // Restore button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });

    // Delete customer functionality
    document.querySelectorAll('.action-delete').forEach(button => {
        button.addEventListener('click', function() {
            const customerId = this.getAttribute('data-id');
            
            // Set the customer ID in the delete form
            document.getElementById('delete_customer_id').value = customerId;
            
            // Set the form action
            document.getElementById('deleteCustomerForm').action = `/admin/customers/${customerId}`;
            
            // Show the modal
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteCustomerModal'));
            deleteModal.show();
        });
    });

    // Confirm delete action
    document.getElementById('confirmDelete').addEventListener('click', function() {
        const form = document.getElementById('deleteCustomerForm');
        const customerId = document.getElementById('delete_customer_id').value;
        
        // Show loading state
        const deleteBtn = this;
        const originalText = deleteBtn.innerHTML;
        deleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Deleting...';
        deleteBtn.disabled = true;

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
                'X-HTTP-Method-Override': 'DELETE'
            }
        })
        .then(response => {
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                return response.json();
            } else {
                return response.text().then(text => {
                    throw new Error('Server returned non-JSON response: ' + text);
                });
            }
        })
        .then(data => {
            if (data.success) {
                // Show success message
                const successAlert = document.createElement('div');
                successAlert.className = 'alert alert-success alert-dismissible fade show mt-3';
                successAlert.innerHTML = `
                    ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                `;
                document.querySelector('.container-fluid').insertBefore(successAlert, document.querySelector('.inventory-header'));
                
                // Close modal
                bootstrap.Modal.getInstance(document.getElementById('deleteCustomerModal')).hide();
                
                // Reload page after a short delay to see the updated list
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the customer.');
        })
        .finally(() => {
            // Restore button state
            deleteBtn.innerHTML = originalText;
            deleteBtn.disabled = false;
        });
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
        const tableBody = document.querySelector(".customer-table tbody");
        const footerText = document.querySelector(".footer-text");
        const noResults = document.getElementById("noResults");
        const paginationContainer = document.querySelector(".pagination-container");
        const loadingSpinner = document.createElement("div");
        loadingSpinner.id = "loadingSpinner";
        loadingSpinner.className = "text-center text-secondary mt-3";
        loadingSpinner.style.display = "none";
        loadingSpinner.innerHTML = '<i class="bi bi-arrow-repeat spin"></i> Loading...';
        document.querySelector(".table-responsive").before(loadingSpinner);

        // 🔍 Debounced Search Function
        const debouncedSearch = debounce(performSearch, 300);

        // Sync search inputs and trigger search
        searchInputs.forEach(input => {
            input.addEventListener("keyup", function() {
                // Sync all search inputs
                searchInputs.forEach(otherInput => {
                    if (otherInput !== input) otherInput.value = input.value;
                });
                debouncedSearch();
            });
        });

        // Handle form submission for topbar search
        document.querySelectorAll("form").forEach(form => {
            form.addEventListener("submit", function(e) {
                e.preventDefault();
                debouncedSearch();
            });
        });

        // Mobile search toggle
        const mobileSearchToggle = document.getElementById("mobileSearchToggle");
        const mobileSearch = document.querySelector(".mobile-search");
        if (mobileSearchToggle && mobileSearch) {
            mobileSearchToggle.addEventListener("click", function() {
                mobileSearch.classList.toggle("active");
            });
        }

        function performSearch(page = 1) {
            const searchValue = searchInputs[0].value;
            const url = `{{ route('admin.customers.index') }}?search=${encodeURIComponent(searchValue)}&page=${page}`;

            loadingSpinner.style.display = "block";
            noResults.style.display = "none";

            fetch(url, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                loadingSpinner.style.display = "none";

                // Update table
                tableBody.innerHTML = data.customers.map(customer => {
                    const initials = customer.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
                    return `
                        <tr>
                            <td>
                                <div class="customer-info">
                                    <div class="customer-avatar">${initials}</div>
                                    <div>
                                        <div class="customer-name">${customer.name}</div>
                                        <div class="customer-sub">${customer.customer_number}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="contact-info">
                                <div class="customer-email"><i class="bi bi-envelope"></i> ${customer.email}</div>
                                <div class="customer-phone"><i class="bi bi-telephone"></i> ${customer.phone || 'N/A'}</div>
                            </td>
                            <td class="customer-purchases">${customer.purchases}</td>
                            <td class="customer-total-spent">$${Number(customer.total_spent).toFixed(2)}</td>
                            <td class="customer-last-purchase">${customer.last_purchase || 'N/A'}</td>
                            <td>
                                <button class="action-btn action-edit" data-id="${customer.id}" data-name="${customer.name}" data-email="${customer.email}" data-phone="${customer.phone}" aria-label="Edit customer"><i class="bi bi-pencil-square"></i></button>
                                <button class="action-btn action-delete" data-id="${customer.id}" aria-label="Delete customer"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    `;
                }).join('');

                // Show/hide no results message
                noResults.style.display = data.customers.length === 0 ? "block" : "none";

                // Update footer text
                if (footerText) {
                    footerText.textContent = `Showing ${data.showingCount} of ${data.totalCustomers} customers`;
                }

                // Update pagination
                if (paginationContainer) {
                    paginationContainer.innerHTML = `
                        <p class="footer-text">Showing ${data.from} to ${data.to} of ${data.total} customers</p>
                        <nav>
                            <ul class="pagination mb-0">
                                ${data.current_page > 1 ? 
                                    `<li class="page-item"><a class="page-link" href="#" data-page="${data.current_page - 1}">Previous</a></li>` : 
                                    '<li class="page-item disabled"><span class="page-link">Previous</span></li>'
                                }
                                ${Array.from({ length: data.last_page }, (_, i) => i + 1).map(page => `
                                    <li class="page-item ${page === data.current_page ? 'active' : ''}">
                                        <a class="page-link" href="#" data-page="${page}">${page}</a>
                                    </li>
                                `).join('')}
                                ${data.current_page < data.last_page ? 
                                    `<li class="page-item"><a class="page-link" href="#" data-page="${data.current_page + 1}">Next</a></li>` : 
                                    '<li class="page-item disabled"><span class="page-link">Next</span></li>'
                                }
                            </ul>
                        </nav>
                    `;

                    // Add event listeners for pagination links
                    paginationContainer.querySelectorAll('.page-link').forEach(link => {
                        link.addEventListener('click', function(e) {
                            e.preventDefault();
                            const page = this.getAttribute('data-page');
                            if (page) performSearch(page);
                        });
                    });
                }

                // Re-attach edit and delete event listeners
                document.querySelectorAll('.action-edit').forEach(button => {
                    button.addEventListener('click', function() {
                        const customerId = this.getAttribute('data-id');
                        const customerName = this.getAttribute('data-name');
                        const customerEmail = this.getAttribute('data-email');
                        const customerPhone = this.getAttribute('data-phone');
                        
                        document.getElementById('edit_customer_id').value = customerId;
                        document.getElementById('edit_fullname').value = customerName;
                        document.getElementById('edit_email').value = customerEmail;
                        document.getElementById('edit_phone').value = customerPhone || '';
                        document.getElementById('editCustomerForm').action = `/admin/customers/${customerId}`;
                        
                        const editModal = new bootstrap.Modal(document.getElementById('editCustomerModal'));
                        editModal.show();
                    });
                });

                document.querySelectorAll('.action-delete').forEach(button => {
                    button.addEventListener('click', function() {
                        const customerId = this.getAttribute('data-id');
                        document.getElementById('delete_customer_id').value = customerId;
                        document.getElementById('deleteCustomerForm').action = `/admin/customers/${customerId}`;
                        const deleteModal = new bootstrap.Modal(document.getElementById('deleteCustomerModal'));
                        deleteModal.show();
                    });
                });
            })
            .catch(error => {
                loadingSpinner.style.display = "none";
                console.error('Error fetching customers:', error);
                noResults.style.display = "block";
                noResults.textContent = "Error loading customers";
            });
        }

        // Clear search
        window.clearSearch = function() {
            searchInputs.forEach(input => input.value = "");
            if (mobileSearch) mobileSearch.classList.remove("active");
            performSearch();
        };
    });
    document.addEventListener("DOMContentLoaded", function() {
    const filterLinks = document.querySelectorAll("#filterMenu .dropdown-item");
    const tableBody = document.querySelector(".customer-table tbody");

    filterLinks.forEach(link => {
        link.addEventListener("click", function(e) {
            e.preventDefault();

            const filter = this.getAttribute("data-filter");

            // AJAX request to fetch filtered data
            fetch(`{{ route('admin.admin.customers.filter') }}?filter=${filter}`)
                .then(response => response.json())
                .then(data => {
                    tableBody.innerHTML = ''; // clear table

                    data.forEach(customer => {
                        const lastPurchase = customer.last_purchase ?? 'N/A';
                        const phone = customer.phone ?? 'N/A';
                        const row = `
                            <tr>
                                <td>
                                    <div class="customer-info">
                                        <div class="customer-avatar">${customer.name.substring(0,2).toUpperCase()}</div>
                                        <div>
                                            <div class="customer-name">${customer.name}</div>
                                            <div class="customer-sub">${customer.customer_number}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="contact-info">
                                    <div class="customer-email"><i class="bi bi-envelope"></i> ${customer.email}</div>
                                    <div class="customer-phone"><i class="bi bi-telephone"></i> ${phone}</div>
                                </td>
                                <td class="customer-purchases">${customer.purchases}</td>
                                <td class="customer-total-spent">$${Number(customer.total_spent).toFixed(2)}</td>
                                <td class="customer-last-purchase">${lastPurchase}</td>
                                <td>
                                    <button class="action-btn action-edit" data-id="${customer.id}" data-name="${customer.name}" data-email="${customer.email}" data-phone="${customer.phone}" aria-label="Edit customer"><i class="bi bi-pencil-square"></i></button>
                                    <button class="action-btn action-delete" data-id="${customer.id}" aria-label="Delete customer"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        `;
                        tableBody.insertAdjacentHTML('beforeend', row);
                    });
                })
                .catch(error => console.error('Error fetching data:', error));
        });
    });
});

</script>
</body>
</html>