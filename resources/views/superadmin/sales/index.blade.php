<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - Super Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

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
        padding: 2px 6px; border-radius: 4px;
    }

    .custom-table td .status-below-target {
        color: red !important;
        background-color: rgba(255,0,0,0.1) !important;
        padding: 2px 6px; border-radius: 4px;
    }

    /* Buttons */
    .btn-yellow { background-color: #fbbf24; color: #000; }
    .text-purple { color: purple !important; }

    /* Pagination */
    .footer-text {
    color: #333 !important;}
    .pagination-container { display: flex; align-items: center; justify-content: space-between; color: #545454ff; margin: 1rem 0; flex-wrap: wrap; }
    .pagination-container p { margin: 0; font-weight: 500; }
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

    .mobile-search input {
        width: 100% !important;
    }
   
     .table .order-id,
  .table .customer,
  .table .item {
    color: #ffffff; /* white color */
  }

    /* Text color for Order ID, Customer name, Item */
  .table .order-id,
  .table .customer,
  .table .item {
    color: #ffffff;
  }
  
   .text-dark-gray {
    color: #333;
}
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

  .customer-icon i {
    font-size: 16px;
  }

  /* Print icon styling */
  .printer-icon {
    color: yellow; /* makes the printer icon yellow */
  }

  /* For modern browsers */
#orderSearch::placeholder {
    color: white;
    opacity: 1; /* Makes sure it's fully visible */
}

/* For Firefox */
#orderSearch:-moz-placeholder {
    color: white;
    opacity: 1;
}

/* For Internet Explorer */
#orderSearch:-ms-input-placeholder {
    color: white;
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
        /* Gap between Topbar and first stat-card */
.main-content .stat-card:first-of-type {
    margin-top: 2.5rem; /* adjust as needed */
}
/* Gap between last stat-card and table */
.main-content .stat-card:last-of-type {
    margin-bottom: 8rem; /* adjust gap size as needed */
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
        {{-- Dashboard --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}" 
               href="{{ route('superadmin.dashboard') }}">
                <i class="bi bi-house"></i><span>Dashboard</span>
            </a>
        </li>

        {{-- Accounts --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('superadmin.accounts.*') ? 'active' : '' }}" 
               href="{{ route('superadmin.accounts') }}">
                <i class="bi bi-person"></i><span>Accounts</span>
            </a>
        </li>

        {{-- Inventory --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('superadmin.inventory.*') ? 'active' : '' }}" 
               href="{{ route('superadmin.inventory.index') }}">
                <i class="bi bi-box"></i><span>Inventory</span>
            </a>
        </li>

        {{-- Sales --}}
      <a class="nav-link active" href="{{ route('superadmin.sales') }}"><i class="bi bi-box me-2"></i>Sales</a>

        </li>

        {{-- Products --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('superadmin.products.*') ? 'active' : '' }}" 
               href="{{ route('superadmin.products.index') }}">
                <i class="bi bi-bag-plus me-2"></i><span>Products</span>
            </a>
        </li>

        {{-- User Management --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('superadmin.users.*') ? 'active' : '' }}" 
               href="{{ route('superadmin.users.index') }}">
                <i class="bi bi-people me-2"></i><span>User Management</span>
            </a>
        </li>

        {{-- Analytics --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('superadmin.analytics.*') ? 'active' : '' }}" 
               href="{{ route('superadmin.analytics') }}">
                <i class="bi bi-bar-chart-line me-2"></i><span>Analytics</span>
            </a>
        </li>

        {{-- Settings --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('superadmin.settings.*') ? 'active' : '' }}" 
               href="{{ route('superadmin.settings.index') }}">
                <i class="bi bi-gear me-2"></i><span>Settings</span>
            </a>
        </li>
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
    <!-- Topbar Button -->
    <button id="sidebarToggle" class="btn btn-dark d-lg-none">
        <i class="bi bi-list"></i>
    </button>

    <div class="d-flex align-items-center">
        <h4 class="mb-0 text-white">Sales Management (Super Admin)</h4>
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
<main class="main-content">
    <div class="container-fluid">
        <div class="row">
            <!-- Stat Cards -->
           <div class="col-xl-3 col-md-6 mb-4">
    <div class="card stat-card stat-card-1 h-100">
        <div class="card-body d-flex align-items-center">
            <div class="icon-wrapper bg-success text-white d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                <i class="bi bi-currency-dollar fs-4"></i>
            </div> 
            <div>
                <div class="stat-label">Today's estimated sales</div>
                <div class="stat-value">$1,458</div>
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
                <div class="stat-value">6</div>
            </div>
        </div>
    </div>
</div>

           <div class="col-xl-3 col-md-6 mb-4">
    <div class="card stat-card stat-card-3 h-100">
        <div class="card-body d-flex align-items-center">
             <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3" 
                 style="width: 50px; height: 50px; background-color: #6b3f15ff; color: #c7a40aff;">
                <i class="bi bi-person-fill fs-4"></i>
            </div>
            <div>
                <div class="stat-label">Pending</div>
                <div class="stat-value" id="monthlySales">$1,100</div>
            </div>
        </div>
    </div>
</div>

       <!-- Last Stat Card -->
<div class="col-xl-3 col-md-6 mb-4">
    <div class="card stat-card stat-card-4 h-100">
        <div class="card-body d-flex align-items-center">
            <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3" 
                 style="width: 50px; height: 50px; background-color: purple; color: #fff;">
                <i class="bi bi-graph-up-arrow fs-4"></i>
            </div>
            <div>
                <div class="stat-label">Growth</div>
                <div class="stat-value">+12.5%</div>
            </div>
        </div>
    </div>
</div>
   <!-- Sales Orders Table/Card -->
<div class="card text-white mt-4 mt-md-5" style="background-color: #000;">
  <div class="card-body">
    <!-- Inventory Header -->
<div class="inventory-header rounded" style="background-color: #000; color: #fff;">

    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="inventory-title text-white">Sales Orders</h1>
            <p class="inventory-subtitle" style="color: #5a5858ff;">View and manage all sales transactions</p>
        </div>

         <!-- All buttons in one line -->
                <div class="inventory-buttons d-flex gap-2">
                    
<div class="d-flex gap-2 mb-3">
    <!-- Add Item -->
    <button class="btn btn-warning d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addItemModal">
        <i class="bi bi-plus-lg me-1"></i> New Sales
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
    <div class="modal-content" style="background-color: #1a2035; color:white; border-radius:12px;">

      <div class="modal-header border-0">
        <h5 class="modal-title">Add New Sales</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
<div class="modal-body">
<form id="newSaleForm">
  @csrf
  <div class="mb-3">
    <label for="orderId">Order ID</label>
    <input type="text" class="form-control form-control-sm" id="orderId" name="order_id">
  </div>
  <div class="mb-3">
    <label for="customer">Customer</label>
    <input type="text" class="form-control form-control-sm" id="customer" name="customer">
  </div>
  <div class="mb-3">
    <label for="date">Date</label>
    <input type="date" class="form-control form-control-sm" id="date" name="date" value="{{ now()->format('Y-m-d') }}">
  </div>
  <div class="mb-3">
    <label for="items">Items</label>
    <input type="text" class="form-control form-control-sm" id="items" name="items">
  </div>
  <div class="mb-3">
    <label for="amount">Amount</label>
    <input type="number" class="form-control form-control-sm" id="amount" name="amount" step="0.01" min="0">
  </div>
  <div class="mb-3">
    <label for="total">Total</label>
    <input type="number" class="form-control form-control-sm" id="total" name="total" step="0.01" min="0">
  </div>
  <div class="mb-3">
    <label for="payment">Payment</label>
    <select class="form-select form-select-sm" id="payment" name="payment">
      <option selected disabled>Select Payment</option>
      <option value="PayPal">PayPal</option>
      <option value="Credit Card">Credit Card</option>
      <option value="Cash">Cash</option>
    </select>
  </div>
  <div class="mb-3">
    <label for="status">Status</label>
    <select class="form-select form-select-sm" id="status" name="status">
      <option selected disabled>Select Status</option>
      <option value="Completed">Completed</option>
      <option value="Pending">Pending</option>
      <option value="Cancelled">Cancelled</option>
    </select>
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

        </div>
    </div>


 <!-- Horizontal Line Divider -->
            <div style="border-top: 1px solid #444; padding: 3px 10px;"></div>



    <!-- Add Sales Order Form -->
    <form class="mb-4">
      <div class="row g-3">
           <!-- Search Bar + Categories Button + Last 30 Days Button in one line -->
<div class="search-categories-container d-flex align-items-center gap-2 mt-4" style="max-width: 500px;">
    
    <!-- Search Bar -->
    <div class="search-container flex-grow-1" style="padding: 5px; border-radius: 5px;">
    <input type="text" id="orderSearch" class="form-control form-control-sm text-white" 
       placeholder="Search orders..." 
       style="min-width: 150px; background-color:#070c17ff; border: 1px solid #444; color: white;">
</div>


    <!-- Categories Button -->
    <button class="btn btn-outline-light d-flex align-items-center" 
            style="background-color: #070c17ff; color: #fff; border: none; padding: 5px; border-radius: 7px;">
       All Statuses <i class="bi bi-funnel ms-2"></i>

    </button>

    <!-- Last 30 Days Button -->
    <button class="btn btn-outline-light d-flex align-items-center" 
            style="background-color: #070c17ff; color: #fff; border: none; padding: 5px; border-radius: 7px;">
        Last 30 Days <i class="bi bi-calendar3 me-1 px-2"></i>
    </button>

</div>


   <!-- resources/views/orders/index.blade.php -->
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
    <tbody>
   @foreach($sales as $sale)
<tr>
    <td class="order-id">{{ $sale->order_id }}</td>
    <td class="customer">
        <span class="customer-icon"><i class="bi bi-person-fill"></i></span>
        {{ $sale->customer }}
    </td>
    <td class="date">{{ \Carbon\Carbon::parse($sale->date)->format('Y-m-d') }}</td>
    <td class="item">{{ $sale->items }} x{{ $sale->amount }}</td>
    <td class="text-success">${{ number_format($sale->total, 2) }}</td>
    <td class="payment">{{ $sale->payment }}</td>
    <td>
        @if($sale->status == 'Completed')
            <span class="badge bg-success bg-opacity-25 text-success">
                <i class="bi bi-check-circle me-1"></i> Completed
            </span>
        @elseif($sale->status == 'Pending')
            <span class="badge bg-warning bg-opacity-25 text-warning">Pending</span>
        @elseif($sale->status == 'Cancelled')
            <span class="badge bg-danger bg-opacity-25 text-danger">
                <i class="bi bi-x-circle me-1"></i> Cancelled
            </span>
        @endif
    </td>
    <td class="text-end">
        <i class="bi bi-eye text-info me-2"></i>
        <i class="bi bi-printer-fill printer-icon"></i>
    </td>
</tr>
@endforeach

    </tbody>
  </table>
</div>

    </div>

    <!-- Pagination -->
   <div class="container my-3 pagination-container">
                    <p>Showing 6 of 6 orders</p>
                    <nav aria-label="Page navigation">
                        <ul class="pagination mb-0">
                            <li class="page-item">
                                <a class="page-link" href="#">Previous</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#">1</a>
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
</div>


<!-- Admin Users Card -->
<div class="card card-dark mt-3 p-3" style="background-color:#000; color:#fff;">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="mb-0">Sales Analysis</h6>
    </div>

    <!-- Horizontal line -->
    <hr class="border-light">

<!-- Status Cards -->
<!-- Status Cards in a Single Row -->
<div class="row text-center mb-3">
    <!-- Top Selling Items Card -->
    <div class="col-md-4 mb-2">
        <div class="card p-2" style="background-color: #070c17ff; color: white;">
            <h6 class="text-start">Top Selling Items</h6>
            <div class="mb-0 text-start">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #333;">Diamond Engagement Ring</span>
                    <strong>24 units</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #333;">Gold Chain Necklace</span>
                    <strong>18 units</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #333;">Sapphire Earrings</span>
                    <strong>15 units</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales by Category Card 1 -->
    <div class="col-md-4 mb-2">
        <div class="card p-2" style="background-color: #070c17ff; color: white;">
            <h6 class="text-start">Sales by Category</h6>
            <div class="mb-0 text-start">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #333;">Rings</span>
                    <strong>$45,280</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #333;">Necklaces</span>
                    <strong>$32,150</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #333;">Earrings</span>
                    <strong>$28,750</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales by Category Card 2 -->
    <div class="col-md-4 mb-2">
        <div class="card p-2" style="background-color: #070c17ff; color: white;">
            <h6 class="text-start">Sales by Location</h6>
            <div class="mb-0 text-start">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #333;">New York Flagship</span>
                    <strong>$78,450</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #333;">Los Angeles</span>
                    <strong>$65,280</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #333;">Online Store</span>
                    <strong>$52,900</strong>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Monthly Revenue Trend Card -->
<div class="row">
    <div class="col-md-8 mb-3 d-flex">
        <div class="card p-3 position-relative flex-fill" style="background-color: #070c17ff; color: white;">
            
            <!-- Small yellow circle with 2023 label -->
            <div class="d-flex align-items-center mb-3" style="position: absolute; top: 15px; right: 15px;">
                <div style="
                    width: 20px; 
                    height: 20px; 
                    background-color: #fbbf24; 
                    border-radius: 50%; 
                    box-shadow: 0 0 5px rgba(255,255,0,0.6);
                "></div>
                <span style="margin-left: 5px; font-weight: bold; color: #333;">2023</span>
            </div>

            <h6 class="mb-3">Monthly Revenue Trend</h6>

            <!-- Chart canvas -->
            <canvas id="monthlyRevenueChart" height="150"></canvas>

        </div>
    </div>

    <!-- Performance Indicator Box -->
    <div class="col-md-4 mb-3 d-flex">
        <div class="card p-3 text-white flex-fill" style="background-color: #070c17ff;">
            <!-- Card Title -->
            <h6 class="mb-3 text-white">Performance Indicators</h6>

            <!-- Monthly Target -->
            <div class="d-flex justify-content-between align-items-center mb-1">
                 <small class="text-dark-gray mb-0">Monthly Target</small>
                <p class="mb-0 fs-5" style="color: #ffffffff;">85%</p>
            </div>
            <div class="progress mb-3" style="height: 8px; background-color: rgba(255,255,255,0.2); border-radius: 4px;">
                <div class="progress-bar" role="progressbar" style="width: 85%; background-color: #28a745;" 
                     aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            
            <!-- Quarterly Target -->
            <div class="d-flex justify-content-between align-items-center mb-1">
                 <small class="text-dark-gray mb-0">Quarterly Target</small>
                  <p class="mb-0 fs-5" style="color: #ffffffff;">62%</p>
            </div>
            <div class="progress mb-3" style="height: 8px; background-color: rgba(255,255,255,0.2); border-radius: 4px;">
                <div class="progress-bar" role="progressbar" style="width: 62%; background-color: yellow;" 
                     aria-valuenow="62" aria-valuemin="0" aria-valuemax="100"></div>
            </div>

            <!-- Annual Target -->
            <div class="d-flex justify-content-between align-items-center mb-1">
             <small class="mb-0" style="color: #333;">Annual Target</small>
                 <p class="mb-0 fs-5" style="color: #ffffffff;">48%</p>
            </div>
            <div class="progress" style="height: 8px; background-color: rgba(255,255,255,0.2); border-radius: 4px;">
                <div class="progress-bar" role="progressbar" style="width: 48%; background-color: #007bff;" 
                     aria-valuenow="48" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
    </div>
</div>




    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // SIDEBAR TOGGLE
    const sidebar = document.getElementById("sidebar");
    const sidebarToggle = document.getElementById("sidebarToggle");
    const sidebarOverlay = document.getElementById("sidebarOverlay");

    function toggleSidebar() {
        sidebar.classList.toggle("mobile-open");
        sidebarOverlay.style.display = sidebar.classList.contains("mobile-open") ? "block" : "none";
        document.body.style.overflow = sidebar.classList.contains("mobile-open") ? "hidden" : "";
    }

    sidebarToggle.addEventListener("click", toggleSidebar);
    sidebarOverlay.addEventListener("click", toggleSidebar);

    // Close sidebar when clicking a link (mobile only)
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

    // TOOLTIP INIT
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(el => new bootstrap.Tooltip(el));

    // CHART 1: Monthly Revenue (Line Chart)
    const monthlyRevenueCtx = document.getElementById('monthlyRevenueChart').getContext('2d');
    new Chart(monthlyRevenueCtx, {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            datasets: [{
                label: 'Revenue',
                data: [1200,1500,1100,1700,1800,1500,2000,2200,2100,2300,2500,2700],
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
            plugins: { legend: { display: false } },
            scales: {
                x: { ticks: { color: 'white' }, grid: { color: '#333' } },
                y: { ticks: { color: 'white' }, grid: { color: '#333' } }
            }
        }
    });

    // Wait until DOM is fully loaded
document.addEventListener('DOMContentLoaded', () => {
    const revenueCanvas = document.getElementById('revenueChart');
    if (revenueCanvas) {
        const revenueCtx = revenueCanvas.getContext('2d');

        const chartData = {
            monthly: { labels: ['Jan','Feb','Mar','Apr','May'], values: [1200,1500,1100,1800,2000] },
            quarterly: { labels: ['Q1','Q2','Q3','Q4'], values: [3800,4500,4000,5200] },
            yearly: { labels: ['2021','2022','2023','2024'], values: [15000,18000,20000,22000] }
        };

        let currentPeriod = 'monthly';
        const revenueChart = new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: chartData[currentPeriod].labels,
                datasets: [{
                    label: 'Revenue ($)',
                    data: chartData[currentPeriod].values,
                    backgroundColor: 'rgba(107, 41, 109, 0.8)',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        // Filter buttons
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
    }
});

   document.addEventListener('DOMContentLoaded', () => {
    const reviewCanvas = document.getElementById('monthlyReviewChart');
    if (reviewCanvas) {
        const monthlyReviewCtx = reviewCanvas.getContext('2d');

        new Chart(monthlyReviewCtx, {
            type: 'bar',
            data: {
                labels: ['Jan','Feb','Mar','Apr','May','Jun'],
                datasets: [{
                    label: 'Active Users',
                    data: [12, 19, 14, 20, 18, 25],
                    backgroundColor: '#ffc107'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }
});


$(document).ready(function() {
    $('#newSaleForm').on('submit', function(e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.ajax({
            url: "{{ route('superadmin.sales.store') }}",
            type: 'POST',
            data: formData,
            success: function(response) {
                if(response.success) {
                    alert(response.message);
                    $('#addItemModal').modal('hide');
                    $('#newSaleForm')[0].reset();
                    location.reload();
                }
            },
            error: function(xhr) {
                console.log(xhr); // Add this for debugging
                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = '';
                    $.each(errors, function(key, value) {
                        errorMessage += key + ': ' + value[0] + '\n';
                    });
                    alert('Validation Error:\n' + errorMessage);
                } else {
                    alert('Something went wrong. Please try again. Status: ' + xhr.status);
                }
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function() {

    // Function to generate professional HTML for printing
    function generatePrintHTML({ orderId, customer, date, item, total, payment, status }) {
        return `
            <html>
            <head>
                <title>Sale Details - ${orderId}</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        margin: 40px;
                        color: #333;
                    }
                    h2 {
                        text-align: center;
                        color: #1a2035;
                    }
                    .details {
                        width: 100%;
                        border-collapse: collapse;
                        margin-top: 20px;
                    }
                    .details th, .details td {
                        border: 1px solid #ddd;
                        padding: 12px 15px;
                        text-align: left;
                    }
                    .details th {
                        background-color: #1a2035;
                        color: white;
                    }
                    .details tr:nth-child(even) {
                        background-color: #f9f9f9;
                    }
                    .total {
                        font-weight: bold;
                        color: #28a745;
                    }
                    .footer {
                        margin-top: 30px;
                        text-align: center;
                        font-size: 0.9em;
                        color: #777;
                    }
                </style>
            </head>
            <body>
                <h2>Sale Details</h2>
                <table class="details">
                    <tr>
                        <th>Order ID</th>
                        <td>${orderId}</td>
                    </tr>
                    <tr>
                        <th>Customer</th>
                        <td>${customer}</td>
                    </tr>
                    <tr>
                        <th>Date</th>
                        <td>${date}</td>
                    </tr>
                    <tr>
                        <th>Items</th>
                        <td>${item}</td>
                    </tr>
                    <tr>
                        <th>Total</th>
                        <td class="total">${total}</td>
                    </tr>
                    <tr>
                        <th>Payment</th>
                        <td>${payment}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>${status}</td>
                    </tr>
                </table>
                <div class="footer">Generated by Luxury Gems Sales System</div>
            </body>
            </html>
        `;
    }

    // SHOW (eye icon)
    document.querySelectorAll('.bi-eye').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');

            const saleData = {
                orderId: row.querySelector('.order-id').textContent.trim(),
                customer: row.querySelector('.customer').textContent.trim(),
                date: row.querySelector('.date').textContent.trim(),
                item: row.querySelector('.item').textContent.trim(),
                total: row.querySelector('.text-success').textContent.trim(),
                payment: row.querySelector('.payment').textContent.trim(),
                status: row.querySelector('td:nth-child(7)').textContent.trim()
            };

            alert(
                `Order ID: ${saleData.orderId}\n` +
                `Customer: ${saleData.customer}\n` +
                `Date: ${saleData.date}\n` +
                `Items: ${saleData.item}\n` +
                `Total: ${saleData.total}\n` +
                `Payment: ${saleData.payment}\n` +
                `Status: ${saleData.status}`
            );
        });
    });

    // PRINT (printer icon)
    document.querySelectorAll('.printer-icon').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');

            const saleData = {
                orderId: row.querySelector('.order-id').textContent.trim(),
                customer: row.querySelector('.customer').textContent.trim(),
                date: row.querySelector('.date').textContent.trim(),
                item: row.querySelector('.item').textContent.trim(),
                total: row.querySelector('.text-success').textContent.trim(),
                payment: row.querySelector('.payment').textContent.trim(),
                status: row.querySelector('td:nth-child(7)').textContent.trim()
            };

            let printWindow = window.open('', '', 'height=700,width=900');
            printWindow.document.write(generatePrintHTML(saleData));
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
        });
    });

});

function exportItems() {
    // Example data - replace with your real data
    const data = [
        { id: 1, name: "Item 1", price: 100 },
        { id: 2, name: "Item 2", price: 200 },
        { id: 3, name: "Item 3", price: 300 },
    ];

    // Convert JSON to CSV
    const csvRows = [];
    const headers = Object.keys(data[0]);
    csvRows.push(headers.join(','));

    for (const row of data) {
        const values = headers.map(header => `"${row[header]}"`);
        csvRows.push(values.join(','));
    }

    const csvString = csvRows.join('\n');
    const blob = new Blob([csvString], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);

    const a = document.createElement('a');
    a.setAttribute('hidden', '');
    a.setAttribute('href', url);
    a.setAttribute('download', 'items.csv');
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('orderSearch');
    const table = document.querySelector('.table tbody');
    const rows = table.querySelectorAll('tr');

    searchInput.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();

        rows.forEach(row => {
            const orderId = row.querySelector('.order-id').textContent.toLowerCase();
            const customer = row.querySelector('.customer').textContent.toLowerCase();
            const date = row.querySelector('.date').textContent.toLowerCase();
            const item = row.querySelector('.item').textContent.toLowerCase();
            const total = row.querySelector('td:nth-child(5)').textContent.toLowerCase();
            const payment = row.querySelector('.payment').textContent.toLowerCase();
            const status = row.querySelector('td:nth-child(7)').textContent.toLowerCase();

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
});
</script>

</body>
</html>