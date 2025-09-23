<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Luxury Gems - Inventory Management</title>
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
        /* Topbar */
        .topbar {
            height: var(--topbar-height);
            position: fixed;
            top: 0;
            right: 0;
            left: calc(var(--sidebar-width) + 2px);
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

         /* Make placeholder text white */
        #searchInput::placeholder {
            color: #fff;
            opacity: 1; 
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
            padding-left: 10px;
            padding-right: 5px;
            padding-bottom: 25px;
            transition: all 0.3s ease;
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
        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: space-between; 
            color: #5a5959ff; 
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
        /* Mobile optimizations */
        @media (max-width: 768px) {
            body {
                overflow-x: hidden;
            }
            .sidebar {
                width: 260px;
                transform: translateX(-100%);
                top: 0;
                height: 100vh;
                z-index: 1100;
                transition: transform 0.3s ease;
                overflow-y: auto;
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .topbar {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                height: 50px; 
                display: flex; 
                align-items: center;
                justify-content: space-between;
                z-index: 1000;
            }
            .mobile-topbar {
                display: flex;
                height: 60px;
                padding: 0 15px;
                z-index: 1001;
                align-items: center;
                justify-content: space-between;
                background-color: var(--sidebar-bg);
                border-bottom: 1px solid #222;
            }
            .mobile-topbar h5 {
                font-size: 1.1rem;
                margin: 0;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            #mobileSidebarToggle {
                font-size: 1.4rem;
                padding: 10px;
                background: none;
                border: none;
                color: #fff;
            }
            .topbar {
                display: none;
            }
            .main-content {
                margin-left: 0;
                padding-top: 80px;
                padding-left: 15px;
                padding-right: 15px;
                padding-bottom: 20px;
            }
            .inventory-header {
                padding: 12px;
            }
            .inventory-title {
                font-size: 1.2rem;
            }
            .inventory-subtitle {
                font-size: 0.85rem;
            }
            .inventory-buttons {
                flex-direction: column;
                gap: 10px;
                margin-top: 12px;
            }
            .inventory-buttons .btn {
                width: 100%;
                padding: 10px;
                font-size: 0.9rem;
                border-radius: 6px;
            }
            .search-categories-container {
                flex-direction: column;
                gap: 10px;
                max-width: 100%;
            }
            .search-categories-container .search-container {
                width: 100%;
            }
            .search-categories-container input {
                width: 100%;
                padding: 8px 8px 8px 35px;
                font-size: 0.9rem;
                border-radius: 6px;
                background-color: #1a1a1a;
                border: 1px solid #333;
                color: #fff;
            }
            .search-categories-container .dropdown {
                width: 100%;
            }
            .search-categories-container .btn {
                width: 100%;
                padding: 10px;
                font-size: 0.9rem;
                border-radius: 6px;
            }
            .items-count {
                font-size: 0.85rem;
                text-align: center;
            }
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .table>:not(caption)>*>* {
                padding: 0.6rem 0.5rem;
                font-size: 0.9rem;
                white-space: nowrap;
            }
            .table th:nth-child(3),
            .table td:nth-child(3),
            .table th:nth-child(6), 
            .table td:nth-child(6) {
                display: none;
            }
            .table th:nth-child(7), 
            .table td:nth-child(7) {
                position: sticky;
                right: 0;
                background-color: var(--card-bg);
                z-index: 1;
                min-width: 80px;
            }
            .action-btn {
                width: 36px;
                height: 36px;
                font-size: 1.1rem;
                margin-right: 4px;
            }
            .item-icon-wrapper {
                width: 26px;
                height: 26px;
                font-size: 0.9rem;
            }
            .pagination-container {
                flex-direction: column;
                align-items: center;
                gap: 12px;
                margin: 1.5rem 0;
            }
            .pagination-container p {
                order: 2;
                font-size: 0.85rem;
            }
            .pagination {
                order: 1;
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 5px;
            }
            .pagination .page-link {
                padding: 6px 12px;
                font-size: 0.9rem;
                border-radius: 6px;
            }
            .modal-dialog {
                margin: 12px;
                max-width: 95%;
            }
            .modal-content {
                border-radius: 8px;
            }
            .modal-body {
                padding: 1.2rem;
            }
            .modal-footer .btn {
                padding: 8px 12px;
                font-size: 0.9rem;
            }
            .form-control-sm, .form-select-sm {
                padding: 8px 12px;
                font-size: 0.9rem;
                border-radius: 6px;
            }
            .notification-dropdown {
                right: 0;
                min-width: 280px;
                max-height: 350px;
                border-radius: 8px;
            }
            .notif-item {
                padding: 8px 10px;
                font-size: 0.85rem;
            }
            .notif-title {
                font-size: 0.9rem;
            }
            .notif-time {
                font-size: 0.75rem;
            }
            .notification-badge {
                min-width: 18px;
                height: 18px;
                font-size: 0.75rem;
                top: -4px;
                right: -4px;
            }
            #notifHeader {
                padding: 8px 10px;
            }
            #notifFooter {
                padding: 8px 10px;
                font-size: 0.8rem;
            }
        }
        @media (max-width: 576px) {
            .mobile-topbar {
                height: 56px;
                padding: 0 12px;
            }
            .mobile-topbar h5 {
                font-size: 1rem;
            }
            #mobileSidebarToggle {
                font-size: 1.3rem;
                padding: 8px;
            }
            .inventory-title {
                font-size: 1.1rem;
            }
            .inventory-subtitle {
                font-size: 0.8rem;
            }
            .inventory-buttons .btn {
                padding: 8px;
                font-size: 0.85rem;
            }
            .search-categories-container input {
                padding: 7px 7px 7px 30px;
                font-size: 0.85rem;
            }
            .search-categories-container .btn {
                padding: 8px;
                font-size: 0.85rem;
            }
            .items-count {
                font-size: 0.8rem;
            }
            .table>:not(caption)>*>* {
                padding: 0.5rem 0.4rem;
                font-size: 0.85rem;
            }
            .table th:nth-child(2), 
            .table td:nth-child(2) {
                display: none;
            }
            .table th:nth-child(7), 
            .table td:nth-child(7) {
                min-width: 70px;
            }
            .action-btn {
                width: 32px;
                height: 32px;
                font-size: 1rem;
            }
            .item-icon-wrapper {
                width: 24px;
                height: 24px;
                font-size: 0.85rem;
            }
            .pagination .page-link {
                padding: 5px 10px;
                font-size: 0.85rem;
            }
            .card-body {
                padding: 1rem;
            }
            .page-title {
                font-size: 1.4rem;
            }
            .modal-body {
                padding: 1rem;
            }
            .modal-footer .btn {
                padding: 7px 10px;
                font-size: 0.85rem;
            }
            .form-control-sm, .form-select-sm {
                padding: 7px 10px;
                font-size: 0.85rem;
            }
            .notification-dropdown {
                min-width: 260px;
                max-height: 320px;
            }
            .notif-item {
                padding: 7px 8px;
                font-size: 0.8rem;
            }
            .notif-title {
                font-size: 0.85rem;
            }
            .notif-time {
                font-size: 0.7rem;
            }
            .notification-badge {
                min-width: 16px;
                height: 16px;
                font-size: 0.7rem;
            }
        }
        /* Ensure desktop styles don't interfere */
        @media (min-width: 769px) {
            .sidebar {
                transform: translateX(0);
                width: var(--sidebar-width);
                top: 0;
                height: 100vh;
            }
            .mobile-topbar {
                display: none !important;
            }
            .topbar {
                display: flex;
                left: var(--sidebar-width);
                right: 0;
                height: var(--topbar-height);
            }
            .main-content {
                margin-left: var(--sidebar-width);
                padding-top: calc(var(--topbar-height) + 20px);
            }
            #mobileSidebarToggle {
                display: none !important;
            }
        }
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 1050;
            transition: opacity 0.3s ease;
            opacity: 0;
        }
        .sidebar-overlay.active {
            display: block;
            opacity: 1;
        }
        .notification-badge {
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            background: linear-gradient(180deg,#ff6f00,#ff8f00); 
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: -6px;
            right: -6px;
            border-radius: 999px;
            box-shadow: 0 0 0 3px rgba(0,0,0,0.15);
            transform-origin: center;
            transition: transform .18s ease;
        }
        .notification-badge.pulse {
            animation: pulse 1s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.18); }
            100% { transform: scale(1); }
        }
        /* notification item */
        .list-group .notif-item {
            cursor: pointer;
            border: none;
            padding: .6rem .75rem;
            display:flex;
            gap:.6rem;
            align-items:flex-start;
        }
        .notif-title { font-weight:600; font-size:0.95rem; }
        .notif-time { font-size:0.78rem; color: #6c757d; }
        .notif-unread { background: linear-gradient(90deg, rgba(255,245,224,0.8), rgba(255,255,255,0)); }
        .dropdown-menu { width: 360px; border-radius:8px; padding:0; overflow:hidden; }
    </style>
</head>
<body>
<!-- Mobile Topbar -->
<div class="mobile-topbar">
    <div class="d-flex align-items-center">
        <button class="btn btn-dark me-2" id="mobileSidebarToggle"><i class="bi bi-list"></i></button>
        <h5 class="mb-0 text-white">Inventory</h5>
    </div>
    <div class="d-flex align-items-center">
        <div class="topbar-icon me-2" style="background: none;">
            <i class="bi bi-bell fs-5 text-white"></i>
            <span class="notification-badge d-inline-block rounded-circle" 
                style="width: 10px; height: 10px; background-color: #ffc107; position: absolute; top: 0; right: 0;"></span>
        </div>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUserMobile" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="d-flex justify-content-center align-items-center rounded-circle" 
                    style="width:35px; height:35px; background-color:#070c17ff; color: #ffc107;">
                    <i class="bi bi-person-fill" style="font-size:20px;"></i>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="dropdownUserMobile">
                <li>
                    <a class="dropdown-item logout-link" href="#">
                        <i class="bi bi-box-arrow-right me-2"></i>Sign out
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-overlay"></div>
    <div>
        <div class="sidebar-header px-3 mb-3">
            <div class="d-flex align-items-center">
                <div class="rounded-circle overflow-hidden me-3" style="width: 45px; height: 45px;">
                    <img src="{{ asset('images/img1.png') }}" alt="Logo" style="width:100%; height:100%; object-fit:cover;">
                </div>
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
    <div class="px-0 mb-0.5 mt-auto">
        <div class="sidebar-divider my-2"></div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link sidebar-logout logout-link" href="#">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-3 px-lg-4">
    <div class="d-flex align-items-center">
        <button class="btn btn-dark d-lg-none me-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <h4 class="mb-0 text-white d-none d-lg-block">Inventory Management</h4>
    </div>
    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <form class="d-flex w-100 w-md-auto d-mobile-none">
            <div class="search-container" style="position: relative; display: inline-block;">
                <input type="text" name="search" class="form-control form-control-sm" id="searchInput"
                    placeholder="Search inventory..."
                    value="{{ request()->query('search') }}"
                    style="background-color: #070c17ff; color: #fff; border: 1px solid #333; padding: 5px 5px 5px 10px; border-radius: 5px; width: 200px;">
            </div>
        </form>

        <!-- Notification Dropdown -->
        <div style="position: relative;">
            <button id="notificationBell" class="topbar-icon position-relative" aria-haspopup="true" aria-expanded="false"
                aria-controls="notificationDropdown" title="Notifications" style="background:none; border:none; cursor:pointer; z-index:1000;">
                <i class="bi bi-bell fs-5 text-white" aria-hidden="true"></i>
                <span id="notificationCount" class="notification-badge rounded-circle" aria-live="polite" aria-atomic="true" hidden>0</span>
            </button>
            <div id="notificationDropdown" class="dropdown-menu shadow-sm" role="region" aria-label="Notifications"
                style="display:none; right:0; position:absolute; min-width:300px; max-height:380px; overflow-y:auto; z-index:1001;">
                <div id="notifHeader" class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                    <strong>Notifications</strong>
                    <button id="markAllReadBtn" class="btn btn-sm btn-link">Mark all read</button>
                </div>
                <div id="notifList" class="list-group" style="max-height:300px; overflow:auto;"></div>
                <div id="notifFooter" class="px-3 py-2 border-top text-center small text-muted">Last updated: <span id="notifUpdated">—</span></div>
            </div>
        </div>

        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="d-flex justify-content-center align-items-center rounded-circle" 
                    style="width:35px; height:35px; background-color:#070c17ff; color: #ffc107; margin-right:8px;">
                    <i class="bi bi-person-fill" style="font-size:20px;"></i>
                </div>
                <div class="d-flex flex-column">
                    <span class="d-none d-md-inline">{{ auth()->user()->name ?? 'Admin User' }}</span>
                    <small class="text-warning" style="font-size:0.75rem;">admin</small>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="dropdownUser">
                <li>
                    <a class="dropdown-item logout-link" href="#">
                        <i class="bi bi-box-arrow-right me-2"></i>Sign out
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Main Content -->
<main class="main-content">
    <div class="container-fluid">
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

        <!-- Inventory Header -->
        <div class="inventory-header rounded" style="background-color: #000; color: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h1 class="inventory-title text-white">Inventory Items</h1>
                    <p class="inventory-subtitle">Manage your jewelry stock</p>
                </div>
                <div class="inventory-buttons d-flex gap-2">
                    <div class="d-flex gap-2 mb-3">
                        <button class="btn btn-warning d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addItemModal">
                            <i class="bi bi-plus-lg me-1"></i> Add Item
                        </button>
                        <button class="btn d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#importModal" style="background-color: #070c17ff; color: #fff; border: none;">
                            <i class="bi bi-upload me-1" style="color: #fff;"></i> Import
                        </button>
                        <button class="btn d-flex align-items-center" onclick="exportItems()" style="background-color: #070c17ff; color: #fff; border: none;">
                            <i class="bi bi-download me-1" style="color: #fff;"></i> Export
                        </button>
                        <a href="http://127.0.0.1:8000/admin/inventory/shop" class="btn btn-sm btn-success ms-2">
    <i class="bi bi-cart"></i> Shop Now
</a>
                    </div>
                </div>
            </div>
            <div style="border-top: 1px solid #444; padding: 3px 10px;"></div>
            <div class="d-flex align-items-center justify-content-between gap-2 mt-4 search-categories-container" style="max-width: 800px; width: 100%;">
                <div class="d-flex align-items-center gap-2">
                    <form id="searchForm" action="{{ route('admin.inventory.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        <div class="search-container" style="position: relative; display: inline-block;">
                            <input type="text" name="search" class="form-control form-control-sm" id="searchInput"
                                placeholder="Search inventory..."
                                value="{{ request()->query('search') }}"
                                style="background-color: #070c17ff; color: #505050ff; border: 1px solid #333; padding: 5px; border-radius: 5px; width: 200px;">
                        </div>
                        <div class="dropdown">
                            <button class="btn dropdown-toggle d-flex align-items-center" type="button" id="categoryDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #070c17ff; color: #fff; border: none; padding: 7px 12px; border-radius: 7px;">
                                <span id="categoryText">{{ request()->query('category', 'All Categories') }}</span>
                                <i class="bi bi-funnel ms-1"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="categoryDropdown">
                                <li><a class="dropdown-item" href="#" data-category="">All Categories</a></li>
                                <li><a class="dropdown-item" href="#" data-category="Rings">Rings</a></li>
                                <li><a class="dropdown-item" href="#" data-category="Necklaces">Necklaces</a></li>
                                <li><a class="dropdown-item" href="#" data-category="Bracelets">Bracelets</a></li>
                                <li><a class="dropdown-item" href="#" data-category="Earrings">Earrings</a></li>
                                <li><a class="dropdown-item" href="#" data-category="Pendents">Pendents</a></li>
                                <li><a class="dropdown-item" href="#" data-category="Chains">Chains</a></li>
                            </ul>
                        </div>
                    </form>
                </div>
                <div class="mb-3 text-end items-count">
                    <span id="itemsCount">{{ $items->total() }} items found</span>
                </div>
            </div>
        </div>

        <!-- Inventory Table -->
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Item</th>
                                <th class="d-none d-md-table-cell">Category</th>
                                <th>Stock</th>
                                <th>Price</th>
                                <th>Discount (%)</th>
                                <th>Discounted Price</th>
                                <th class="d-none d-md-table-cell">Supplier</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="inventoryTableBody">
                            @foreach ($items as $item)
                                <tr data-id="{{ $item->id }}">
                                    <td class="text-light-gray">{{ $item->sku }}</td>
                                    <td class="item-with-icon" style="color: white;">
                                        <span class="item-icon-wrapper">
                                            <i class="bi bi-box"></i>
                                        </span>
                                        {{ $item->item_name }}
                                    </td>
                                    <td class="text-light-gray d-none d-md-table-cell">{{ $item->category }}</td>
                                    <td>
                                        <span class="@if($item->stock <= 2) text-danger fw-bold @elseif($item->stock <= 5) text-warning fw-bold @else text-success fw-bold @endif">
                                            {{ $item->stock }}
                                        </span>
                                        @if($item->stock <= 2)
                                            <button class="btn bg-white text-danger border-danger fw-bold px-3 py-1 ms-2 d-none d-md-inline-block">Low</button>
                                        @endif
                                    </td>
                                    <td style="color: white;">LKR {{ number_format($item->price, 2) }}</td>
                                    <td style="color: white;">
                                        {{ $item->discount ?? 0 }}%
                                    </td>
                                    <td style="color: white;">
                                        LKR {{ number_format($item->discounted_price ?? $item->price, 2) }}
                                    </td>
                                    <td class="text-light-gray d-none d-md-table-cell">{{ $item->supplier ?? 'N/A' }}</td>
                                    <td class="text-end">
                                        <button class="action-btn" onclick="deleteItem({{ $item->id }})">
                                            <i class="bi bi-trash text-danger"></i>
                                        </button>
                                        <button class="action-btn" data-bs-toggle="modal" data-bs-target="#editItemModal{{ $item->id }}">
                                            <i class="bi bi-pencil-square text-primary"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                            @if ($items->isEmpty())
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        No inventory items found
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="container my-3 pagination-container">
                    <p id="paginationInfo">
                        Showing {{ $items->lastItem() }} of {{ $items->total() }} items
                    </p>
                    <div id="paginationLinks">
                        @if ($items->hasPages())
                            <nav>
                                <ul class="pagination justify-content-center">
                                    @if ($items->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $items->previousPageUrl() }}" rel="prev">Previous</a>
                                        </li>
                                    @endif
                                    <li class="page-item active">
                                        <span class="page-link">{{ $items->currentPage() }}</span>
                                    </li>
                                    @if ($items->currentPage() < $items->lastPage())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $items->url($items->currentPage() + 1) }}">
                                                {{ $items->currentPage() + 1 }}
                                            </a>
                                        </li>
                                    @endif
                                    @if ($items->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $items->nextPageUrl() }}" rel="next">Next</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">Next</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
            <div class="modal-header border-0">
                <h5 class="modal-title">Add New Item</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="errorContainer" class="alert alert-danger d-none" role="alert">
                    <ul id="errorList" class="mb-0"></ul>
                </div>
                <form id="addItemForm" method="POST" action="{{ route('admin.inventory.add') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="item">Item</label>
                        <input type="text" class="form-control form-control-sm @error('item_name') is-invalid @enderror" id="item" name="item_name" value="{{ old('item_name') }}" placeholder="Enter Item Name">
                        @error('item_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="category">Category</label>
                        <select id="category" class="form-select form-select-sm @error('category') is-invalid @enderror" name="category">
                            <option selected disabled>Select Category</option>
                            <option value="Rings" {{ old('category') == 'Rings' ? 'selected' : '' }}>Rings</option>
                            <option value="Necklaces" {{ old('category') == 'Necklaces' ? 'selected' : '' }}>Necklaces</option>
                            <option value="Bracelets" {{ old('category') == 'Bracelets' ? 'selected' : '' }}>Bracelets</option>
                            <option value="Earrings" {{ old('category') == 'Earrings' ? 'selected' : '' }}>Earrings</option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="stock">Stock</label>
                        <input type="number" class="form-control form-control-sm @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock') }}" placeholder="Enter Stock Quantity">
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="price">Price</label>
                        <input type="number" class="form-control form-control-sm @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" placeholder="Enter Price">
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="discount">Discount (%)</label>
                        <input type="number" class="form-control form-control-sm @error('discount') is-invalid @enderror" 
                            id="discount" name="discount" value="{{ old('discount', 0) }}" placeholder="Enter Discount %">
                        @error('discount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="discounted_price">Discounted Price</label>
                        <input type="number" class="form-control form-control-sm" id="discounted_price" 
                            name="discounted_price" value="{{ old('discounted_price', 0) }}" placeholder="Calculated automatically" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="supplier">Supplier (Optional)</label>
                        <input type="text" class="form-control form-control-sm @error('supplier') is-invalid @enderror" id="supplier" name="supplier" value="{{ old('supplier') }}" placeholder="Enter Supplier">
                        @error('supplier')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning" id="addItemSubmitBtn">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Item Modals -->
@foreach ($items as $item)
    <div class="modal fade" id="editItemModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Edit Item: {{ $item->item_name }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="editErrorContainer{{ $item->id }}" class="alert alert-danger d-none" role="alert">
                        <ul id="editErrorList{{ $item->id }}" class="mb-0"></ul>
                    </div>
                    <form id="editItemForm{{ $item->id }}" method="POST" action="{{ route('admin.inventory.update', $item->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="sku_{{ $item->id }}">SKU</label>
                            <input type="text" class="form-control form-control-sm" id="sku_{{ $item->id }}" name="sku" value="{{ $item->sku }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="item_{{ $item->id }}">Item</label>
                            <input type="text" class="form-control form-control-sm @error('item_name') is-invalid @enderror" id="item_{{ $item->id }}" name="item_name" value="{{ old('item_name', $item->item_name) }}" placeholder="Enter Item Name">
                            @error('item_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="category_{{ $item->id }}">Category</label>
                            <select id="category_{{ $item->id }}" class="form-select form-select-sm @error('category') is-invalid @enderror" name="category">
                                <option selected disabled>Select Category</option>
                                <option value="Rings" {{ old('category', $item->category) == 'Rings' ? 'selected' : '' }}>Rings</option>
                                <option value="Necklaces" {{ old('category', $item->category) == 'Necklaces' ? 'selected' : '' }}>Necklaces</option>
                                <option value="Bracelets" {{ old('category', $item->category) == 'Bracelets' ? 'selected' : '' }}>Bracelets</option>
                                <option value="Earrings" {{ old('category', $item->category) == 'Earrings' ? 'selected' : '' }}>Earrings</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="stock_{{ $item->id }}">Stock</label>
                            <input type="number" class="form-control form-control-sm @error('stock') is-invalid @enderror" id="stock_{{ $item->id }}" name="stock" value="{{ old('stock', $item->stock) }}" placeholder="Enter Stock Quantity">
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="price_{{ $item->id }}">Price</label>
                            <input type="number" class="form-control form-control-sm @error('price') is-invalid @enderror" id="price_{{ $item->id }}" name="price" value="{{ old('price', $item->price) }}" placeholder="Enter Price">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="supplier_{{ $item->id }}">Supplier (Optional)</label>
                            <input type="text" class="form-control form-control-sm @error('supplier') is-invalid @enderror" id="supplier_{{ $item->id }}" name="supplier" value="{{ old('supplier', $item->supplier) }}" placeholder="Enter Supplier">
                            @error('supplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-warning" id="editItemSubmitBtn{{ $item->id }}">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

<!-- Import Modal (Placeholder) -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
            <div class="modal-header border-0">
                <h5 class="modal-title">Import Inventory</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="importForm" method="POST" action="{{ route('admin.inventory.import') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="import_file">Upload CSV File</label>
                        <input type="file" class="form-control form-control-sm" id="import_file" name="import_file" accept=".csv" required>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Import</button>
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
                <span id="toastMessage">Action completed successfully!</span>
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

<!-- Hidden Logout Form (Fallback) -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<!-- Bootstrap 5 JS and jQuery -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// Set up CSRF token for AJAX requests
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Sidebar toggle
document.getElementById('mobileSidebarToggle').addEventListener('click', function() {
    document.querySelector('.sidebar').classList.toggle('active');
});
document.getElementById('sidebarToggle').addEventListener('click', function() {
    document.querySelector('.sidebar').classList.toggle('active');
});

// Toast functions
function showSuccessToast(message) {
    document.getElementById('toastMessage').textContent = message;
    new bootstrap.Toast(document.getElementById('successToast')).show();
}
function showErrorToast(message) {
    document.getElementById('errorToastMessage').textContent = message;
    new bootstrap.Toast(document.getElementById('errorToast')).show();
}

// Clear form validation errors
function clearFormErrors(formId) {
    const form = document.getElementById(formId);
    if (!form) return;
    const errorContainer = form.querySelector('.alert-danger');
    const errorList = form.querySelector('.alert-danger ul');
    if (errorContainer) errorContainer.classList.add('d-none');
    if (errorList) errorList.innerHTML = '';
    form.querySelectorAll('.form-control, .form-select').forEach(field => {
        field.classList.remove('is-invalid');
        const feedback = field.nextElementSibling;
        if (feedback && feedback.classList.contains('invalid-feedback')) {
            feedback.textContent = '';
        }
    });
}

// Display form validation errors
function displayFormErrors(formId, errors) {
    const form = document.getElementById(formId);
    if (!form) return;
    const errorContainer = form.querySelector('.alert-danger');
    const errorList = form.querySelector('.alert-danger ul');
    if (errorContainer) errorContainer.classList.remove('d-none');
    if (errorList) errorList.innerHTML = '';
    Object.keys(errors).forEach(field => {
        const fieldElement = form.querySelector(`[name="${field}"]`);
        if (fieldElement) {
            fieldElement.classList.add('is-invalid');
            const feedback = fieldElement.nextElementSibling;
            if (feedback && feedback.classList.contains('invalid-feedback')) {
                feedback.textContent = errors[field][0];
            }
        }
        errors[field].forEach(error => {
            const li = document.createElement('li');
            li.textContent = error;
            if (errorList) errorList.appendChild(li);
        });
    });
}

// Logout Handler
document.querySelectorAll('.logout-link').forEach(link => {
    link.addEventListener('click', async function(e) {
        e.preventDefault();
        console.log('Logout link clicked'); // Debug: Confirm click event

        try {
            console.log('Attempting logout via Fetch to {{ route("logout") }}');
            const response = await fetch('{{ route("logout") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json'
                },
                body: '_token=' + encodeURIComponent(document.querySelector('meta[name="csrf-token"]').getAttribute('content')),
                credentials: 'same-origin' // Include session cookies
            });

            console.log(`Logout response status: ${response.status}`); // Debug: Log status
            const responseData = await response.json().catch(() => ({})); // Attempt to parse JSON

            if (response.ok) {
                showSuccessToast('Logged out successfully');
                setTimeout(() => {
                    window.location.href = '{{ route("login") }}';
                }, 1000);
            } else {
                const errorMessage = responseData.message || `Logout failed with status ${response.status}`;
                console.error('Logout failed:', errorMessage, responseData); // Debug: Log error details
                throw new Error(errorMessage);
            }
        } catch (error) {
           
            console.log('Falling back to form submission');
            document.getElementById('logout-form').submit(); // Fallback to form submission
        }
    });
});

// --------------------
// Update inventory table
// --------------------
window.updateInventoryTable = function(data) {
    const tbody = document.getElementById('inventoryTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';
    if (!data.data || data.data.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" class="text-center text-muted py-4">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    No inventory items found
                </td>
            </tr>
        `;
    } else {
        data.data.forEach(item => {
            const stockClass = item.stock <= 2 ? 'text-danger fw-bold' : item.stock <= 5 ? 'text-warning fw-bold' : 'text-success fw-bold';
            const lowStockButton = item.stock <= 2 ? '<button class="btn bg-white text-danger border-danger fw-bold px-3 py-1 ms-2 d-none d-md-inline-block">Low</button>' : '';
            tbody.innerHTML += `
                <tr data-id="${item.id}">
                    <td class="text-light-gray">${item.sku}</td>
                    <td class="item-with-icon" style="color: white;">
                        <span class="item-icon-wrapper"><i class="bi bi-box"></i></span>
                        ${item.item_name}
                    </td>
                    <td class="text-light-gray d-none d-md-table-cell">${item.category}</td>
                    <td><span class="${stockClass}">${item.stock}</span> ${lowStockButton}</td>
                    <td style="color: white;">LKR ${parseFloat(item.price).toFixed(2)}</td>
                    <td style="color: white;">${item.discount || 0}%</td>
                    <td style="color: white;">LKR ${parseFloat(item.discounted_price || item.price).toFixed(2)}</td>
                    <td class="text-light-gray d-none d-md-table-cell">${item.supplier || 'N/A'}</td>
                    <td class="text-end">
                        <button class="action-btn" onclick="deleteItem(${item.id})">
                            <i class="bi bi-trash text-danger"></i>
                        </button>
                        <button class="action-btn" data-bs-toggle="modal" data-bs-target="#editItemModal${item.id}">
                            <i class="bi bi-pencil-square text-primary"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
    }

    // Pagination info
    document.getElementById('paginationInfo').textContent = `Showing ${data.data.length} of ${data.total} items`;
    document.getElementById('itemsCount').textContent = `${data.total} items found`;
    document.getElementById('paginationLinks').innerHTML = data.links || '';
};

// --------------------
// Fetch inventory table
// --------------------
window.fetchInventory = function(page = 1) {
    const search = document.getElementById('searchInput')?.value || '';
    const category = document.getElementById('categoryText')?.textContent === 'All Categories' ? '' : document.getElementById('categoryText')?.textContent || '';
    const url = new URL('{{ route("admin.inventory.index") }}', window.location.origin);
    url.searchParams.append('search', search);
    url.searchParams.append('category', category);
    url.searchParams.append('page', page);

    fetch(url, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        window.updateInventoryTable(data); // call global function
    })
    .catch(error => {
        console.error('Error fetching inventory:', error);
        showErrorToast('Failed to load inventory: ' + error.message);
    });
};

// --------------------
// Add/Save item AJAX
// --------------------
document.getElementById('addItemForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const submitBtn = form.querySelector('#addItemSubmitBtn');
    const originalText = submitBtn.textContent;
    clearFormErrors('addItemForm');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Saving...';
    submitBtn.classList.add('btn-loading');

    const formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: { 'Accept': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('addItemModal')).hide();
            form.reset();
            clearFormErrors('addItemForm');
            showSuccessToast(data.message || 'Item added successfully');
            window.fetchInventory(); // refresh table
        } else {
            showErrorToast(data.message || 'Failed to add item');
            if (data.errors) displayFormErrors('addItemForm', data.errors);
        }
    })
    .catch(error => {
        console.error('Error adding item:', error);
        showErrorToast('Failed to add item: ' + error.message);
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
        submitBtn.classList.remove('btn-loading');
    });
});

// --------------------
// Delete item
// --------------------
window.deleteItem = function(id) {
    if (!id || isNaN(id) || id <= 0) {
        showErrorToast('Invalid item ID');
        return;
    }

    if (!confirm('Are you sure you want to delete this item?')) return;

    const url = `{{ route('admin.inventory.destroy', ':id') }}`.replace(':id', id);

    fetch(url, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelector(`tr[data-id="${id}"]`)?.remove();
            showSuccessToast(data.message || 'Item deleted successfully');
            window.fetchInventory(); // Refresh table
        } else {
            showErrorToast(data.message || 'Failed to delete item');
        }
    })
    .catch(error => {
        console.error('Error deleting item:', error);
        showErrorToast('Failed to delete item: ' + error.message);
    });
};

// --------------------
// Export items
// --------------------
window.exportItems = function() {
    const url = '{{ route("admin.inventory.export") }}';

    fetch(url)
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.blob();
    })
    .then(blob => {
        const link = document.createElement('a');
        const fileUrl = window.URL.createObjectURL(blob);
        link.href = fileUrl;
        link.download = 'jewellery_inventory.csv';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        window.URL.revokeObjectURL(fileUrl);
        showSuccessToast('Inventory exported successfully');
    })
    .catch(error => {
        console.error('Export error:', error);
        showErrorToast('Failed to export inventory: ' + error.message);
    });
};

// --------------------
// Category filter
// --------------------
document.querySelectorAll('.dropdown-item').forEach(item => {
    item.addEventListener('click', function (e) {
        e.preventDefault();
        let category = this.getAttribute('data-category');
        let url = new URL(window.location.href);
        if (category) {
            url.searchParams.set('category', category);
        } else {
            url.searchParams.delete('category');
        }
        url.searchParams.delete('page');
        window.location.href = url.toString();
    });
});

// --------------------
// Notification system
// --------------------
document.addEventListener('DOMContentLoaded', function() {
    const bell = document.getElementById('notificationBell');
    const dropdown = document.getElementById('notificationDropdown');
    const list = document.getElementById('notifList');
    const countEl = document.getElementById('notificationCount');
    const updatedEl = document.getElementById('notifUpdated');
    const markAllBtn = document.getElementById('markAllReadBtn');

    const endpoints = {
        fetch: '{{ route("admin.admin.notifications") }}',
        markRead: '{{ route("admin.admin.notifications.mark_read") }}'
    };

    let notifications = [];
    let pollingInterval = 20000; // start with 20s
    let pollTimer = null;
    let lastFetched = null;
    let isDropdownOpen = false;

    function timeAgo(iso) {
        try {
            const diff = Math.floor((Date.now() - new Date(iso).getTime()) / 1000);
            if (diff < 60) return `${diff}s`;
            if (diff < 3600) return `${Math.floor(diff/60)}m`;
            if (diff < 86400) return `${Math.floor(diff/3600)}h`;
            return `${Math.floor(diff/86400)}d`;
        } catch { return ''; }
    }

    function render() {
        list.innerHTML = '';
        if (!notifications.length) {
            const empty = document.createElement('div');
            empty.className = 'list-group-item text-center text-muted';
            empty.textContent = 'No new notifications';
            list.appendChild(empty);
        } else {
            notifications.forEach(n => {
                const item = document.createElement('button');
                item.className = 'list-group-item list-group-item-action notif-item ' + (n.read ? '' : 'notif-unread');
                item.dataset.id = n.id;
                item.innerHTML = `
                    <div style="flex:1">
                        <div class="notif-title">${escapeHtml(n.message)}</div>
                        <div class="notif-time">${timeAgo(n.created_at)} • ${new Date(n.created_at).toLocaleString()}</div>
                    </div>
                `;
                item.addEventListener('click', () => onClickNotification(n));
                list.appendChild(item);
            });
        }

        const unreadCount = notifications.filter(x => !x.read).length;
        if (unreadCount > 0) {
            countEl.hidden = false;
            countEl.textContent = unreadCount > 99 ? '99+' : unreadCount;
            countEl.classList.add('pulse');
            setTimeout(() => countEl.classList.remove('pulse'), 1600);
        } else {
            countEl.hidden = true;
        }
        updatedEl.textContent = lastFetched ? new Date(lastFetched).toLocaleTimeString() : '—';
    }

    function escapeHtml(str) {
        return str?.replace?.(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;') || '';
    }

    async function loadNotifications() {
        try {
            const res = await fetch(endpoints.fetch, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) throw new Error('Network response was not ok');
            const data = await res.json();
            notifications = (data.notifications || []).sort((a,b) => new Date(b.created_at) - new Date(a.created_at));
            lastFetched = new Date().toISOString();
            render();
            adjustPolling(notifications.some(n => !n.read));
        } catch (err) {
            console.error('Failed to load notifications', err);
            adjustPolling(false, true);
        }
    }

    function adjustPolling(hasUnread, onError=false) {
        clearInterval(pollTimer);
        if (onError) {
            pollingInterval = Math.min(120000, pollingInterval * 1.5);
        } else {
            pollingInterval = hasUnread ? 10000 : 30000;
        }
        pollTimer = setInterval(loadNotifications, pollingInterval);
    }

    bell.addEventListener('click', async () => {
        isDropdownOpen = !isDropdownOpen;
        dropdown.style.display = isDropdownOpen ? 'block' : 'none';
        bell.setAttribute('aria-expanded', String(isDropdownOpen));
        if (isDropdownOpen) {
            await loadNotifications();
            const unreadIds = notifications.filter(n=>!n.read).map(n=>n.id);
            if (unreadIds.length) {
                notifications = notifications.map(n => ({...n, read: true}));
                render();
                try {
                    await fetch(endpoints.markRead, {
                        method: 'POST',
                        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
                        body: JSON.stringify({ ids: unreadIds })
                    });
                } catch (err) {
                    console.warn('Failed to mark read', err);
                }
            }
        }
    });

    async function onClickNotification(n) {
        if (!n.read) {
            n.read = true;
            render();
            try {
                await fetch(endpoints.markRead, {
                    method: 'POST',
                    headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
                    body: JSON.stringify({ ids: [n.id] })
                });
            } catch (err) {
                console.warn('Failed to mark single read', err);
            }
        }
    }

    markAllBtn.addEventListener('click', async (e) => {
        e.stopPropagation();
        const unreadIds = notifications.filter(n=>!n.read).map(n=>n.id);
        if (!unreadIds.length) return;
        notifications = notifications.map(n => ({...n, read:true}));
        render();
        try {
            await fetch(endpoints.markRead, {
                method: 'POST',
                headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
                body: JSON.stringify({ ids: unreadIds })
            });
        } catch (err) {
            console.warn('Mark all read failed', err);
        }
    });

    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            clearInterval(pollTimer);
        } else {
            loadNotifications();
            pollTimer = setInterval(loadNotifications, pollingInterval);
        }
    });

    loadNotifications();
});

// Auto calculate discount price
document.getElementById('price').addEventListener('input', calculateDiscountedPrice);
document.getElementById('discount').addEventListener('input', calculateDiscountedPrice);

function calculateDiscountedPrice() {
    let price = parseFloat(document.getElementById('price').value) || 0;
    let discount = parseFloat(document.getElementById('discount').value) || 0;
    let discounted = price - (price * discount / 100);
    document.getElementById('discounted_price').value = discounted.toFixed(2);
}
</script>

</body>
</html>