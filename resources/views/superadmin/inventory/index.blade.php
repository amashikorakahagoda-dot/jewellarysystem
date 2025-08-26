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
    border-spacing: 0 10px; /* vertical gap 10px */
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
    color: white; /* ensures text is visible */
    border: 1px solid #444; /* optional: gives a subtle border */
  }

  #addItemModal input::placeholder,
  #addItemModal select::placeholder,
  #importModal input::placeholder {
    color: #ccc; /* keep placeholder color light */
  }
    /* Make 'Low' buttons smaller */
    .btn-low {
        font-size: 12px;
        padding: 2px 8px;
        border-radius: 6px;
    }
 #searchInventory::placeholder {
    color: white;
    opacity: 1; /* ensures full opacity in all browsers */
  }
    Buttons
    .btn-yellow { background-color: #fbbf24; color: #000; }
    .text-purple { color: purple !important; }

    /* Pagination */
    .footer-text {
    color: #333 !important;}
    .pagination-container { display: flex; align-items: center; justify-content: space-between; color: #545454ff; margin: 1rem 0; flex-wrap: wrap; }
    .pagination-container p { margin: 0; font-weight: 500; }
    .pagination .page-link { background-color: #000; color: #565656ff; border: 1px solid #2a2a2a; transition: all 0.2s; }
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
                <li class="nav-item"><a class="nav-link " href="#"><i class="bi bi-house"></i><span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/superadmin/accounts"><i class="bi bi-person"></i><span>Accounts</span></a></li>
                <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-box"></i><span>Inventory</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-cart"></i><span>Sales</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-bag-plus me-2"></i><span>Products</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-people me-2"></i><span>User Management</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-bar-chart-line me-2"></i><span>Analytics</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-gear me-2"></i><span>Settings</span></a></li>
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
<main class="main-content mt-5 mt-md-0">
    <div class="container-fluid">
        <!-- Inventory Header -->
        <div class="inventory-header rounded p-3" style="background-color: #000; color: #fff;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center flex-wrap">
                <div class="mb-3 mb-md-0">
                    <h1 class="inventory-title text-white mb-1">Inventory Items</h1>
                    <p class="inventory-subtitle mb-0">Manage your jewelry stock</p>
                </div>

                <!-- Buttons -->
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-warning d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addItemModal">
                        <i class="bi bi-plus-lg me-1"></i> Add Item
                    </button>

                    <button class="btn d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#importModal"
                        style="background-color: #070c17ff; color: #fff; border: none;">
                        <i class="bi bi-upload me-1" style="color: #fff;"></i> Import
                    </button>

                    <button class="btn d-flex align-items-center" onclick="exportItems()"
                        style="background-color: #070c17ff; color: #fff; border: none;">
                        <i class="bi bi-download me-1" style="color: #fff;"></i> Export
                    </button>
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
           style="background-color: #000000ff; color: white; border: 1px solid #444; 
                  padding-left: 30px; font-size: 0.85rem; height: 32px; width: 100%;">
</div>


 <!-- Category button -->
        <button class="btn d-flex align-items-center"
                style="background-color: #010101ff; color: #fff; border: 1px solid #444; border-radius: 5px; white-space: nowrap;">
            All Categories <i class="bi bi-funnel ms-1"></i>
        </button>
    </div>

    <!-- Item count -->
    <div class="text-secondary flex-shrink-0">
        7 items found
    </div>
</div>



    <!-- Inventory Table -->
<div class="card">
    <div class="card-body p-3">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Item</th>
                        <th class="d-none d-md-table-cell">Category</th>
                        <th>Stock</th>
                        <th>Price</th>
                        <th>Cost</th>
                        <th class="d-none d-md-table-cell">Suppliers</th>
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
                        <td class="text-cost">$1250</td> 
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
                        <td class="text-cost">$450</td>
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
                        <td class="text-cost">$625</td>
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
                        <td class="text-cost">$325</td> 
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
                        <td class="text-cost">$550</td> 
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
                        <td>
                            <span class="text-danger fw-bold">2</span>
                            <button class="btn bg-white text-danger border-danger fw-bold ms-2 d-none d-md-inline-block btn-low">Low</button>
                        </td>
                        <td style="color: white;">$1,800</td>
                        <td class="text-cost">$900</td> 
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
                        <td>
                            <span class="text-danger fw-bold">1</span>
                            <button class="btn bg-white text-danger border-danger fw-bold ms-2 d-none d-md-inline-block btn-low">Low</button>
                        </td>
                        <td style="color: white;">$2,200</td>
                        <td class="text-cost">$1100</td>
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

<!-- Admin Users -->
<div class="card card-dark mt-3 p-3" style="background-color:#000;">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h6 class="text-white mb-0">Stock Movement Summary</h6>
  </div>

  <!-- Horizontal line -->
  <hr class="border-light">

  <!-- Custom Stat Cards -->
<div class="row">

  <!-- Custom Stat Cards -->
<div class="row">

<!-- Stock In Card -->
<div class="col-xl-4 col-md-6 mb-4">
  <div class="card stat-card h-100 position-relative" style="background-color: #070c17ff;">
    <div class="card-body d-flex align-items-center justify-content-between">
      <div>
        <div class="stat-label text-success">Stock In</div>
        <div class="stat-value text-success fs-4 d-flex align-items-center">
          +124
        </div>
        <div class="stat-label text-dark-gray">Items This Month</div>
      </div>
      <div style="width: 20px;"></div>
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
        <div class="stat-value text-danger fs-4 d-flex align-items-center">
          -87
        </div>
         <div class="stat-label text-dark-gray">Items This Month</div>
      </div>
      <div style="width: 20px;"></div>
    </div>
    <div class="position-absolute" style="top: 10px; right: 10px; width: 20px; height: 20px;">
      <i class="bi bi-arrow-down text-danger fs-5"></i>
    </div>
  </div>
</div>



<!-- Blue Stat Card -->
<div class="col-xl-4 col-md-6 mb-4">
  <div class="card stat-card h-100 position-relative" style="background-color: #070c17ff;">
    <div class="card-body d-flex align-items-center justify-content-between">
      <div>
        <div class="stat-label text-primary">Net Change</div>
        <div class="stat-value text-primary fs-4 d-flex align-items-center">
          +37
        </div>
         <div class="stat-label text-dark-gray">Items This Month</div>
      </div>
      <div style="width: 20px;"></div>
    </div>
    <div class="position-absolute" style="top: 10px; right: 10px; width: 0; height: 0; border-left: 6px solid transparent; border-right: 6px solid transparent; border-bottom: 10px solid #0d6efd;">
    </div>
  </div>
</div>





<!-- Low Stock Alerts -->
<h6 class="mb-2" style="color: #fff;">Low Stock Alerts</h6>
<div class="mb-3">
<!-- First Alert -->
<div class="d-flex p-2 mb-2" role="alert" 
     style="background-color: #070c17ff; border-left: 4px solid red; font-size: 14px; color: #fff; flex-direction: column;">
  <div style="display: flex; align-items: center; margin-bottom: 2px;">
    <div style="width: 20px; height: 20px; background-color: #070c17ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 0.5rem; border: 2px solid red;">
      <i class="bi bi-exclamation" style="color: red; font-size: 12px;"></i>
    </div>
    <span style="color: #fff; font-weight: 500;">Ruby Pendant (RP-0678)</span>
  </div>
  <div style="margin-left: 2.5rem; color: #fff; font-weight: 500; display: flex; align-items: center; gap: 850px;">
    <span>Current stock: <span style="color: red;">2</span> <span style="color: #333;">units</span></span>
    <button style="background-color: #fff; color: #ff69b4; border: 2px solid #ff69b4; padding: 4px 12px; border-radius: 4px; font-weight: 500; cursor: pointer;">
      Order More
    </button>
  </div>
</div>


  <!-- Second Alert -->
  <div class="d-flex p-2" role="alert" 
       style="background-color: #070c17ff; border-left: 4px solid red; font-size: 14px; color: #fff; flex-direction: column;">
    <div style="display: flex; align-items: center; margin-bottom: 2px;">
      <div style="width: 20px; height: 20px; background-color: #070c17ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 0.5rem; border: 2px solid red;">
        <i class="bi bi-exclamation" style="color: red; font-size: 12px;"></i>
      </div>
      <span style="color: #fff; font-weight: 500;">Emerald Bracelet (EB-0789)</span>
    </div>
     <div style="margin-left: 2.5rem; color: #fff; font-weight: 500; display: flex; align-items: center; gap: 850px;">
    <span>Current stock: <span style="color: red;">1</span> <span style="color: #333;">units</span></span>
    <button style="background-color: #fff; color: #ff69b4; border: 2px solid #ff69b4; padding: 4px 12px; border-radius: 4px; font-weight: 500; cursor: pointer;">
      Order More
    </button>
  </div>
</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
      // Optional: handle form submit
    document.getElementById('addItemForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const name = document.getElementById('itemName').value;
        const price = document.getElementById('itemPrice').value;
        const quantity = document.getElementById('itemQuantity').value;

        console.log("Item Added:", {name, price, quantity});
        // Here you can add AJAX request or any logic to save the item

        // Close the modal
        var modalEl = document.getElementById('addItemModal');
        var modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();

        // Reset the form
        this.reset();
    });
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
</script>

</body>
</html>