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
            .sidebar {
                width: 0;
                overflow: hidden;
                transition: all 0.3s ease;
            }
            .sidebar.active {
                width: var(--sidebar-width);
                overflow: visible;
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
            .main-content {
                margin-left: 0;
                padding-top: 60px;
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
            }
            .table>:not(caption)>*>* {
                padding: 0.4rem 0.4rem;
                font-size: 0.85rem;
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
            .table th:nth-child(6),
            .table td:nth-child(6) {
                display: none;
            }
            .table th:nth-child(7),
            .table td:nth-child(7) {
                position: sticky;
                right: 0;
                background-color: #000;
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
        }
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
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right me-2"></i>Sign out</a></li>
            </ul>
        </div>
    </div>
</div>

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
                    <small>Admin Panel</small>
                </div>
            </div>
        </div>
        <div class="sidebar-menu px-2">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-house me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.customers.index') }}"><i class="bi bi-person me-2"></i>Accounts</a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ route('admin.inventory.index') }}"><i class="bi bi-box me-2"></i>Inventory</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.sales.index') }}"><i class="bi bi-cart me-2"></i>Sales</a></li>
            </ul>
        </div>
    </div>
    <div class="px-0 mb-0.5 mt-auto">
        <div class="sidebar-divider my-2"></div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-secondary fw-semibold" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right me-3"></i>Logout
                </a>
                <form id="logout-form" action="#" method="POST" class="d-none">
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
        <h4 class="mb-0 text-white d-none d-lg-block">Inventory Management</h4>
    </div>
    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <form class="d-flex w-100 w-md-auto d-mobile-none">
            <div class="search-container">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control form-control-sm" id="searchInput" placeholder="Search inventory..." value="{{ request()->query('search') }}" style="background-color: #070c17ff; color: #fff; border: 1px solid #333; padding: 5px; border-radius: 5px; min-width: 150px;">
            </div>
        </form>
        <div class="topbar-icon position-relative" style="background: none;">
            <i class="bi bi-bell fs-5 text-white"></i>
            <span class="notification-badge d-inline-block rounded-circle" 
                  style="width: 10px; height: 10px; background-color: #ffc107; position: absolute; top: 0; right: 0;"></span>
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
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right me-2"></i>Sign out</a></li>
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
                    </div>
                </div>
            </div>
            <div style="border-top: 1px solid #444; padding: 3px 10px;"></div>
            <div class="d-flex align-items-center justify-content-between gap-2 mt-4 search-categories-container" style="max-width: 800px; width: 100%;">
                <div class="d-flex align-items-center gap-2">
                    <form id="searchForm" action="{{ route('admin.inventory.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        <div class="search-container">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" class="form-control form-control-sm" id="searchInput" placeholder="Search inventory..." value="{{ request()->query('search') }}" style="background-color: #070c17ff; color: #fff; border: 1px solid #333; padding: 5px; border-radius: 5px; width: 200px;">
                        </div>
                        <div class="dropdown">
                            <button class="btn dropdown-toggle d-flex align-items-center" type="button" id="categoryDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #070c17ff; color: #fff; border: none; padding: 7px 12px; border-radius: 7px;">
                                <span id="categoryText">{{ request()->query('category', 'All Categories') }}</span> <i class="bi bi-funnel ms-1"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="categoryDropdown">
                                <li><a class="dropdown-item" href="#" data-category="">All Categories</a></li>
                                <li><a class="dropdown-item" href="#" data-category="Rings">Rings</a></li>
                                <li><a class="dropdown-item" href="#" data-category="Necklaces">Necklaces</a></li>
                                <li><a class="dropdown-item" href="#" data-category="Bracelets">Bracelets</a></li>
                                <li><a class="dropdown-item" href="#" data-category="Earrings">Earrings</a></li>
                            </ul>
                        </div>
                        <button type="submit" class="btn" style="background-color: #070c17ff; color: #fff; border: none; padding: 7px 12px; border-radius: 7px;">
                            <i class="bi bi-search"></i>
                        </button>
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
                                    <td style="color: white;">${{ number_format($item->price, 2) }}</td>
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
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        No inventory items found
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="container my-3 pagination-container">
                    <p id="paginationInfo">Showing {{ $items->count() }} of {{ $items->total() }} items</p>
                    <div id="paginationLinks">{!! $items->appends(request()->query())->links('pagination::bootstrap-5') !!}</div>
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
    const toast = new bootstrap.Toast(document.getElementById('successToast'));
    toast.show();
}
function showErrorToast(message) {
    document.getElementById('errorToastMessage').textContent = message;
    const toast = new bootstrap.Toast(document.getElementById('errorToast'));
    toast.show();
}

// Clear form validation errors
function clearFormErrors(formId) {
    const form = document.getElementById(formId);
    const errorContainer = form.querySelector('.alert-danger');
    const errorList = form.querySelector('.alert-danger ul');
    errorContainer.classList.add('d-none');
    errorList.innerHTML = '';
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
    const errorContainer = form.querySelector('.alert-danger');
    const errorList = form.querySelector('.alert-danger ul');
    errorContainer.classList.remove('d-none');
    errorList.innerHTML = '';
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
            errorList.appendChild(li);
        });
    });
}

// Search and filter functionality
let searchTimeout;
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(fetchInventory, 300);
});
document.querySelectorAll('#categoryDropdown + .dropdown-menu .dropdown-item').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        const category = this.getAttribute('data-category');
        document.getElementById('categoryText').textContent = category || 'All Categories';
        fetchInventory();
    });
});

// Fetch inventory data with search and filter
function fetchInventory(page = 1) {
    const search = document.getElementById('searchInput').value;
    const category = document.getElementById('categoryText').textContent === 'All Categories' ? '' : document.getElementById('categoryText').textContent;
    const url = new URL('{{ route("admin.inventory.index") }}');
    url.searchParams.append('search', search);
    url.searchParams.append('category', category);
    url.searchParams.append('page', page);

    fetch(url, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => {
                throw new Error(err.message || `HTTP error! Status: ${response.status}`);
            });
        }
        return response.json();
    })
    .then(data => {
        updateInventoryTable(data);
    })
    .catch(error => {
        console.error('Error fetching inventory:', error);
        showErrorToast('Failed to load inventory: ' + error.message);
    });
}

// Update inventory table
function updateInventoryTable(data) {
    const tbody = document.getElementById('inventoryTableBody');
    tbody.innerHTML = '';
    if (data.data.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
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
                        <span class="item-icon-wrapper">
                            <i class="bi bi-box"></i>
                        </span>
                        ${item.item_name}
                    </td>
                    <td class="text-light-gray d-none d-md-table-cell">${item.category}</td>
                    <td>
                        <span class="${stockClass}">${item.stock}</span>
                        ${lowStockButton}
                    </td>
                    <td style="color: white;">$${parseFloat(item.price).toFixed(2)}</td>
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
    document.getElementById('paginationInfo').textContent = `Showing ${data.data.length} of ${data.total} items`;
    document.getElementById('itemsCount').textContent = `${data.total} items found`;
    document.getElementById('paginationLinks').innerHTML = data.links;
}

// Delete item
function deleteItem(id) {
    if (!id || isNaN(id) || id <= 0) {
        console.error('Invalid item ID:', id);
        showErrorToast('Invalid item ID');
        return;
    }
    if (confirm('Are you sure you want to delete this item?')) {
        const url = `{{ route('admin.inventory.destroy', ':id') }}`.replace(':id', id);
        fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(err.message || `HTTP error! Status: ${response.status}`);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                document.querySelector(`tr[data-id="${id}"]`)?.remove();
                showSuccessToast(data.message || 'Item deleted successfully');
                fetchInventory(); // Refresh table
            } else {
                showErrorToast(data.message || 'Failed to delete item');
            }
        })
        .catch(error => {
            console.error('Error deleting item:', error);
            showErrorToast('Failed to delete item: ' + error.message);
        });
    }
}

// Export items
function exportItems() {
    fetch('{{ route("admin.inventory.export") }}')
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => {
                throw new Error(err.message || `HTTP error! Status: ${response.status}`);
            });
        }
        return response.blob();
    })
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'jewellery_inventory.csv';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        window.URL.revokeObjectURL(url);
        showSuccessToast('Inventory exported successfully');
    })
    .catch(error => {
        console.error('Export error:', error);
        showErrorToast('Failed to export inventory: ' + error.message);
    });
}

// Handle form submissions (Add and Edit)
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
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => {
                throw new Error(err.message || `HTTP error! Status: ${response.status}`);
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('addItemModal')).hide();
            form.reset();
            clearFormErrors('addItemForm');
            showSuccessToast(data.message || 'Item added successfully');
            fetchInventory();
        } else {
            showErrorToast(data.message || 'Failed to add item');
            if (data.errors) {
                displayFormErrors('addItemForm', data.errors);
            }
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

// Handle edit form submissions
document.querySelectorAll('[id^="editItemForm"]').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const formId = this.id;
        const submitBtn = this.querySelector(`#${formId.replace('Form', 'SubmitBtn')}`);
        const originalText = submitBtn.textContent;
        clearFormErrors(formId);
        submitBtn.disabled = true;
        submitBtn.textContent = 'Updating...';
        submitBtn.classList.add('btn-loading');

        const formData = new FormData(this);
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(err.message || `HTTP error! Status: ${response.status}`);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.querySelector(`#${formId.replace('Form', '')}`)).hide();
                clearFormErrors(formId);
                showSuccessToast(data.message || 'Item updated successfully');
                fetchInventory();
            } else {
                showErrorToast(data.message || 'Failed to update item');
                if (data.errors) {
                    displayFormErrors(formId, data.errors);
                }
            }
        })
        .catch(error => {
            console.error('Error updating item:', error);
            showErrorToast('Failed to update item: ' + error.message);
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
            submitBtn.classList.remove('btn-loading');
        });
    });
});

// Stock indicators
document.addEventListener('DOMContentLoaded', function() {
    fetchInventory();
    document.querySelectorAll('.table tbody tr').forEach(row => {
        updateStockIndicators(row);
    });
});

// Update stock indicators
function updateStockIndicators(row) {
    const stockCell = row.querySelector('td:nth-child(4)');
    if (!stockCell) return;
    const stockValue = parseInt(stockCell.textContent);
    if (isNaN(stockValue)) return;
    stockCell.querySelector('span').classList.remove('text-danger', 'text-warning', 'text-success', 'fw-bold');
    if (stockValue <= 2) {
        stockCell.querySelector('span').classList.add('text-danger', 'fw-bold');
    } else if (stockValue <= 5) {
        stockCell.querySelector('span').classList.add('text-warning', 'fw-bold');
    } else {
        stockCell.querySelector('span').classList.add('text-success', 'fw-bold');
    }
}
</script>
</body>
</html>