<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            /* display:flex; */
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
                <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-right me-2"></i>Sign out</a></li>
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
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/admin/dashboard#"><i class="bi bi-house me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/admin/customers#"><i class="bi bi-person me-2"></i>Accounts</a></li>
                <li class="nav-item"><a class="nav-link active" href="http://127.0.0.1:8000/admin/inventory">   <i class="bi bi-box me-2"></i>Inventory</a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/admin/sales?#"> <i class="bi bi-cart me-2"></i>Sales</a></li>
            </ul>
        </div>
    </div>
    <div class="px-0 mb-0.5 mt-auto">
        <div class="sidebar-divider my-2"></div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-secondary fw-semibold" href="http://127.0.0.1:8000/login">
                    <i class="bi bi-box-arrow-right me-3"></i>Logout
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-3 px-lg-4">
    <div class="d-flex align-items-center">
        <!-- Sidebar toggle for mobile -->
        <button class="btn btn-dark d-lg-none me-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <h4 class="mb-0 text-white d-none d-lg-block">Inventory Management</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <!-- Search Box -->
        <form class="d-flex w-100 w-md-auto d-mobile-none">
            <input type="text" class="form-control form-control-sm text-white border-0" 
                   value="Search" 
                   style="min-width: 150px; background-color: #070c17ff;">
        </form>

        <!-- Notification Icon -->
        <div class="topbar-icon position-relative" style="background: none;">
            <i class="bi bi-bell fs-5 text-white"></i>
            <span class="notification-badge d-inline-block rounded-circle" 
                  style="width: 10px; height: 10px; background-color: #ffc107; position: absolute; top: 0; right: 0;"></span>
        </div>

        <!-- User Dropdown -->
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="d-flex justify-content-center align-items-center rounded-circle" 
                     style="width:35px; height:35px; background-color:#070c17ff; color: #ffc107; margin-right:8px;">
                    <i class="bi bi-person-fill" style="font-size:20px;"></i>
                </div>
                <div class="d-flex flex-column">
                    <span class="d-none d-md-inline">Mihin Ariyasingha</span>
                    <small class="text-warning" style="font-size:0.75rem;">admin</small>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="dropdownUser">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-right me-2"></i>Sign out</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Main Content -->
<main class="main-content">
    <div class="container-fluid">
        <!-- Inventory Header -->
        <div class="inventory-header rounded" style="background-color: #000; color: #fff;">

            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h1 class="inventory-title text-white">Inventory Items</h1>
                    <p class="inventory-subtitle">Manage your jewelry stock</p>
                </div>
                <!-- All buttons in one line -->
                <div class="inventory-buttons d-flex gap-2">
                    
<div class="d-flex gap-2 mb-3">
    <!-- Add Item -->
    <button class="btn btn-warning d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addItemModal">
        <i class="bi bi-plus-lg me-1"></i> Add Item
    </button>

    <!-- Import -->
    <button class="btn d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#importModal"
            style="background-color: #070c17ff; color: #fff; border: none;">
        <i class="bi bi-upload me-1" style="color: #fff;"></i> Import
    </button>

    <!-- Export -->
    <button class="btn d-flex align-items-center" onclick="exportItems()"
            style="background-color: #070c17ff; color: #fff; border: none;">
        <i class="bi bi-download me-1" style="color: #fff;"></i> Export
    </button>
</div>
<!-- Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">

      <div class="modal-header border-0">
        <h5 class="modal-title">Add New Item</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="addItemForm">
          <div class="mb-3">
            <label for="sku" style="color:#ccc;">SKU</label>
            <input type="text" class="form-control form-control-sm" id="sku" placeholder="Enter SKU">
          </div>
          <div class="mb-3">
            <label for="item" style="color:#ccc;">Item</label>
            <input type="text" class="form-control form-control-sm" id="item" placeholder="Enter Item Name">
          </div>
          <div class="mb-3">
            <label for="category" style="color:#ccc;">Category</label>
            <select id="category" class="form-select form-select-sm">
              <option selected disabled>Select Category</option>
              <option>Rings</option>
              <option>Necklaces</option>
              <option>Bracelets</option>
              <option>Earrings</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="stock" style="color:#ccc;">Stock</label>
            <input type="number" class="form-control form-control-sm" id="stock" placeholder="Enter Stock Quantity">
          </div>
          <div class="mb-3">
            <label for="price" style="color:#ccc;">Price</label>
            <input type="number" class="form-control form-control-sm" id="price" placeholder="Enter Price">
          </div>
        </form>
      </div>

      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-warning" form="addItemForm">Save</button>
      </div>

    </div>
  </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
      <div class="modal-header border-0">
        <h5 class="modal-title">Import Items</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="importForm">
          <div class="mb-3">
            <label for="importFile" style="color:#ccc;">Select CSV File</label>
            <input type="file" class="form-control form-control-sm" id="importFile" accept=".csv">
          </div>
        </form>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
       <button type="submit" class="btn" form="importForm" style="background-color: #ffc107; color: black;">Import</button>

      </div>
    </div>
  </div>
</div>
    </div>
</div>
            <!-- Horizontal Line Divider -->
            <div style="border-top: 1px solid #444; padding: 3px 10px;"></div>

  <!-- Search Bar + Categories Button + Item Count in one line -->
<div class="d-flex align-items-center justify-content-between gap-2 mt-4" style="max-width: 800px; width: 100%;">

    <!-- Left: Search Bar + Categories -->
    <div class="d-flex align-items-center gap-2">
        <!-- Search Bar -->
        <input type="text" class="form-control form-control-sm" 
               placeholder="Search inventory..." 
               style="background-color: #070c17ff; color: #fff; border: 1px solid #333; padding: 5px; border-radius: 5px; width: 200px;">

        <!-- Categories Button -->
        <button class="btn d-flex align-items-center" 
                style="background-color: #070c17ff; color: #fff; border: none; padding: 7px 12px; border-radius: 7px;">
            All Categories <i class="bi bi-funnel ms-1"></i>
        </button>
    </div>
    </div>
    <!-- Right: Item Count -->
  <div class="mb-3 text-end">
    <span class="text-secondary">7 items found</span>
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
                                <th class="d-none d-md-table-cell">Register</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-light-gray">GN-0034</td>
                                <td class="item-with-icon" style="color: white;">
                                    <span class="item-icon-wrapper">
                                        <i class="bi bi-box"></i>
                                    </span>
                                    Diamond Ring 1ct
                                </td>
                                <td class="text-light-gray d-none d-md-table-cell">Rings</td>
                                <td><span class="text-success fw-bold">8</span></td>
                                <td style="color: white;">$2,499</td>
                                <td class="text-light-gray d-none d-md-table-cell">Diamond Suppliers Inc.</td>
                                <td class="text-end">
                                    <button class="btn bg-transparent border-0 p-0 me-2">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </button>
                                    <button class="btn bg-transparent border-0 p-0">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-light-gray">GN-0034</td>
                                <td class="item-with-icon" style="color: white;">
                                    <span class="item-icon-wrapper">
                                        <i class="bi bi-box"></i>
                                    </span>
                                    Gold Necklace 18
                                </td>
                                <td class="text-light-gray d-none d-md-table-cell">Necklaces</td>
                                <td><span class="text-success fw-bold">12</span></td>
                                <td style="color: white;">$869</td>
                                <td class="text-light-gray d-none d-md-table-cell">Gold & Silver Co.</td>
                                <td class="text-end">
                                    <button class="btn bg-transparent border-0 p-0 me-2">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </button>
                                    <button class="btn bg-transparent border-0 p-0">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-light-gray">SE-0342</td>
                                <td class="item-with-icon" style="color: white;">
                                    <span class="item-icon-wrapper">
                                        <i class="bi bi-box"></i>
                                    </span> 
                                    Sapphire Earrings
                                </td>
                                <td class="text-light-gray d-none d-md-table-cell">Earrings</td>
                                <td><span class="text-warning fw-bold">5</span></td>
                                <td style="color: white;">$1,250</td>
                                <td class="text-light-gray d-none d-md-table-cell">Gem Traders Ltd.</td>
                                <td class="text-end">
                                    <button class="btn bg-transparent border-0 p-0 me-2">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </button>
                                    <button class="btn bg-transparent border-0 p-0">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-light-gray">PB-0456</td>
                                <td class="item-with-icon" style="color: white;">
                                    <span class="item-icon-wrapper">
                                        <i class="bi bi-box"></i>
                                    </span> 
                                    Pearl Bracelet
                                </td>
                                <td class="text-light-gray d-none d-md-table-cell">Bracelets</td>
                                <td><span class="text-warning fw-bold">3</span></td>
                                <td style="color: white;">$860</td>
                                <td class="text-light-gray d-none d-md-table-cell">Ocean Gems Inc.</td>
                                <td class="text-end">
                                    <button class="btn bg-transparent border-0 p-0 me-2">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </button>
                                    <button class="btn bg-transparent border-0 p-0">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </td>
                            </tr> 
                            <tr>
                                <td class="text-light-gray">SW-0507</td>
                               <td class="item-with-icon" style="color: white;">
                                    <span class="item-icon-wrapper">
                                        <i class="bi bi-box"></i>
                                    </span> 
                                   Silver Watch
                                </td>
                                <td class="text-light-gray d-none d-md-table-cell">Watches</td>
                                <td><span class="text-success fw-bold">7</span></td>
                                <td style="color: white;">$1,000</td>
                                <td class="text-light-gray d-none d-md-table-cell">Timepiece Masters</td>
                                <td class="text-end">
                                    <button class="btn bg-transparent border-0 p-0 me-2">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </button>
                                    <button class="btn bg-transparent border-0 p-0">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </td> 
                            </tr>
                            <tr>
                                <td class="text-light-gray">RP-0670</td>
                               <td class="item-with-icon" style="color: white;">
                                    <span class="item-icon-wrapper">
                                        <i class="bi bi-box"></i>
                                    </span> Ruby Pendant</td>
                                <td class="text-light-gray d-none d-md-table-cell">Pendants</td>
                                <td><span class="text-danger fw-bold">2</span>
                                <button class="btn bg-white text-danger border-danger fw-bold px-3 py-1 ms-2 d-none d-md-inline-block">Low</button></td>
                                <td style="color: white;">$1,800</td>
                                <td class="text-light-gray d-none d-md-table-cell">Gem Traders Ltd.</td>
                                <td class="text-end">
                                    <button class="btn bg-transparent border-0 p-0 me-2">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </button>
                                    <button class="btn bg-transparent border-0 p-0">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-light-gray">EB-0799</td>
                                <td class="item-with-icon" style="color: white;">
                                    <span class="item-icon-wrapper">
                                        <i class="bi bi-box"></i>
                                    </span> 
                                    Emerald Bracelet
                                </td>
                                <td class="text-light-gray d-none d-md-table-cell">Bracelets</td>
                                <td><span class="text-danger fw-bold">1</span>
                                <button class="btn bg-white text-danger border-danger fw-bold px-3 py-1 ms-2 d-none d-md-inline-block">Low</button></td>
                                <td style="color: white;">$2,200</td>
                                <td class="text-light-gray d-none d-md-table-cell">Gem Traders Ltd.</td>
                                <td class="text-end">
                                    <button class="btn bg-transparent border-0 p-0 me-2">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </button>
                                    <button class="btn bg-transparent border-0 p-0">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="container my-3 pagination-container">
                    <p>Showing 7 of 7 items</p>
                    <nav aria-label="Page navigation">
                        <ul class="pagination mb-0">
                            <li class="page-item">
                                <a class="page-link" href="#">Previous</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">1</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">2</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">Next</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
<script>
// Mobile sidebar toggle
document.getElementById('mobileSidebarToggle').addEventListener('click', function() {
    document.querySelector('.sidebar').classList.toggle('active');
});

// Desktop sidebar toggle
document.getElementById('sidebarToggle').addEventListener('click', function() {
    document.querySelector('.sidebar').classList.toggle('active');
});

// Stock indicators - removed theme toggle code since no theme switch exists
document.querySelectorAll('.table tbody tr').forEach(row => {
    const stockCell = row.querySelector('td:nth-child(4)');
    if (!stockCell) return;
    
    const stockValue = parseInt(stockCell.textContent);
    if (isNaN(stockValue)) return;
    
    if (stockValue <= 2) {
        stockCell.classList.add('stock-low');
    } else if (stockValue <= 5) {
        stockCell.classList.add('stock-medium');
    } else {
        stockCell.classList.add('stock-high');
    }
});

function exportItems() {
    // Example front-end CSV export (static example)
    const data = [
        ["SKU","Item","Category","Stock","Price"],
        ["001","Gold Ring","Rings","10","1500"],
        ["002","Diamond Necklace","Necklaces","5","5000"]
    ];

    let csvContent = "data:text/csv;charset=utf-8," 
        + data.map(e => e.join(",")).join("\n");

    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "jewellery_inventory.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>
</body>
</html>