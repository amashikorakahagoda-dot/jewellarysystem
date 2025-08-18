<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - Sales dashboard</title>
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
            transform: translateX(0);
        }
        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid #070c17ff;
            margin-bottom: 15px;
            position: relative;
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

        /* Main content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding-top: 90px;
            padding-left: 20px;
            padding-right: 20px;
            padding-bottom: 20px;
            min-height: 100vh;
            transition: all 0.3s ease;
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

        /* Stat Cards */
        .stat-card {
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card .card-body {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px;
        }
           
       
        

        /* Labels and values */
        .stat-label {
            font-size: 0.85rem;
            color: #aaa;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--text-color, #fff);
        }

        /* Icon styling */
        .stat-icon {
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }

      
       
        /* Custom table styles */
        .table {
            color: var(--text-color);
            border-color: #000;
            font-size: 0.9rem;
        }
        .table thead th {
            border-bottom: 2px solid var(--card-border);
            color: #545454ff;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .table tbody tr {
            transition: background-color 0.2s;
        }
        .table tbody tr:hover { background-color: #1a1a1a; }

        .table-dark {
            --bs-table-color: #000;
            --bs-table-bg: #000;
            --bs-table-border-color: #373b3e;
            --bs-table-striped-bg: #2c3034;
            --bs-table-striped-color: #fff;
            --bs-table-active-bg: #545454ff;
            --bs-table-active-color: #fff;
            --bs-table-hover-bg: #545454ff;
            --bs-table-hover-color: #fff;
            color: #545454ff;
            border-color: var(--bs-table-border-color);
        }
   

        .table>:not(caption)>*>* {
    padding: .5rem .5rem;
    color: #545454ff;
    background-color: #000;
    border-bottom-width: var(--bs-border-width);
    box-shadow: inset 0 0 0 9999px var(--bs-table-bg-state, var(--bs-table-bg-type, var(--bs-table-accent-bg)));
}

/* Table header colors */
.table thead th.order-id,
.table thead th.customer,
.table thead th.item {
    color: #ffffff;
}

.table thead th.date,
.table thead th.payment {
    color: #545454ff; 
}

/* Table body colors */
.table tbody td.order-id,
.table tbody td.customer,
.table tbody td.item {
    color: #ffffff;
}

.table tbody td.date,
.table tbody td.payment {
    color: #545454ff; 
}

/* Add bottom border between rows */
.table tbody tr {
    border-bottom: 1px solid #545454ff !important;
    border-style: solid !important;
}

/* Remove bottom border for the last row */
.table tbody tr:last-child {
    border-bottom: none !important;
}

/* Optional: Remove borders from table cells if needed */
.table td, .table th {
    border: none !important;
}

/* Add a line below the header row */
.table thead tr {
    border-bottom: 1px solid #555; 
}


      /* Customer Icon */
.customer-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 25px;
    height: 25px;
    background-color: purple; 
    color: #ffffff;          
    border-radius: 50%;      
    font-size: 14px;
    margin-right: 5px;        
}

.printer-icon {
    color: #f1c40f;       
    font-size: 15px;     
}
 
        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: space-between; 
            color: #545454ff ; 
            margin: 1rem 0;
            flex-wrap: wrap;
        }

        .pagination-container p {
            margin: 0;
            font-weight: 500;
        }

        .pagination .page-link {
            background-color: #000;
            color: #545454ff ;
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


        /* View all link */
        .view-all-link {
            display: block;
            text-align: center;
            padding: 8px 0;
            border-radius: 5px;
            font-weight: 600;
            color: #f1c40f;
            text-decoration: none;
            transition: all 0.3s;
            margin-top: 5px;
        }
        .view-all-link:hover {
            background-color: rgba(241, 196, 15, 0.1);
        }
        
       
        /* Mobile sidebar toggle button */
        .sidebar-toggle {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            margin-right: 15px;
            display: none;
        }
        
        /* Mobile-specific styles */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1100;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .topbar {
                left: 0;
                padding-left: 70px;
            }
            
            .topbar.active {
                left: var(--sidebar-width);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .main-content.active {
                margin-left: var(--sidebar-width);
            }
            
            .sidebar-toggle {
                display: block;
                position: absolute;
                left: 15px;
            }
            
            .topbar h4 {
                font-size: 1.2rem;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 180px;
            }
            
            .topbar input {
                width: 150px;
            }
            
            .stat-card .card-body {
                padding: 15px;
            }
            
            .stat-value {
                font-size: 1.4rem;
            }
            
            .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }
            
            .topbar .dropdown .d-flex span {
                display: none;
            }
            
            .table-responsive {
                overflow-x: auto;
            }
        }
        
        @media (max-width: 768px) {
            .topbar input {
                width: 120px;
            }
            
            .stat-card .card-body {
                flex-direction: column;
                text-align: center;
            }
            
            .stat-icon {
                margin-bottom: 10px;
            }
            
            .topbar .dropdown .d-flex small {
                display: none;
            }
        }
        
        @media (max-width: 576px) {
            .topbar {
                padding-left: 60px;
            }
            
            .main-content {
                padding-top: 80px;
                padding-left: 15px;
                padding-right: 15px;
            }
            
            .topbar input {
                display: none;
            }
            
            .stat-value {
                font-size: 1.3rem;
            }
            
            .stat-label {
                font-size: 0.75rem;
            }
            
            .card-header h6 {
                font-size: 0.95rem;
            }
            
            .alert-title, .alert-desc {
                font-size: 0.85rem;
            }
        }
        
        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1050;
            display: none;
        }
        
        @media (max-width: 992px) {
            .sidebar-overlay.active {
                display: block;
            }
        }
        
        /* Mobile sidebar close button */
        .sidebar-close {
            position: absolute;
            top: 15px;
            right: 15px;
            color: white;
            background: none;
            border: none;
            font-size: 1.5rem;
            display: none;
            z-index: 1100;
            cursor: pointer;
        }
        
        @media (max-width: 992px) {
            .sidebar-close {
                display: block;
            }
        }
    </style>
</head>
<body>
<!-- Sidebar Overlay -->
<div class="sidebar-overlay"></div>

<!-- Sidebar -->
<div class="sidebar">
    <!-- Added the close button here -->
    <button class="sidebar-close"><i class="bi bi-x-lg"></i></button>
    
    <div>
        <div class="sidebar-header px-3 mb-3">
            <div class="d-flex align-items-center">
                <div class="rounded-circle overflow-hidden me-3" style="width: 45px; height: 45px;">
                    <img src="http://127.0.0.1:8000/images/img1.png" alt="Logo" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <div>
                    <h5 class="mb-0">Luxury Gems</h5>
                    <small>Admin Panel</small>
                </div>
            </div>
        </div>

        <div class="sidebar-menu px-2">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link " href="http://127.0.0.1:8000/admin/dashboard#"><i class="bi bi-house me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/admin/customers#"><i class="bi bi-person me-2"></i>Accounts</a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/admin/inventory"><i class="bi bi-box me-2"></i>Inventory</a></li>
                <li class="nav-item"><a class="nav-link active" href="http://127.0.0.1:8000/admin/sales?#"><i class="bi bi-cart me-2"></i>Sales</a></li>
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
<div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4">
    <button class="sidebar-toggle"><i class="bi bi-list"></i></button>
    <div class="d-flex align-items-center">
        <h4 class="mb-0 text-white">Sales Management</h4>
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
        <div class="row">
            <!-- Stat Cards -->
           <div class="col-xl-3 col-md-6 mb-4">
    <div class="card stat-card stat-card-1 h-100">
        <div class="card-body d-flex align-items-center">
            <div class="icon-wrapper bg-success text-white d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                <i class="bi bi-currency-dollar fs-4"></i>
            </div> 
            <div>
                <div class="stat-label">Total Sales</div>
                <div class="stat-value">$5,298</div>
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

      <!-- Sales Orders -->
<div class="card text-white mt-10"style="background-color: #000;">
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
    <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">

      <div class="modal-header border-0">
        <h5 class="modal-title">Add New Sales</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
<div class="modal-body">
  <form id="newSaleForm">
    <div class="mb-3">
      <label for="orderId" style="color:#ccc;">Order ID</label>
      <input type="text" class="form-control form-control-sm" id="orderId" placeholder="Enter Order ID">
    </div>
    <div class="mb-3">
      <label for="customer" style="color:#ccc;">Customer</label>
      <input type="text" class="form-control form-control-sm" id="customer" placeholder="Enter Customer Name">
    </div>
    <div class="mb-3">
      <label for="date" style="color:#ccc;">Date</label>
      <input type="date" class="form-control form-control-sm" id="date">
    </div>
    <div class="mb-3">
      <label for="items" style="color:#ccc;">Items</label>
      <input type="text" class="form-control form-control-sm" id="items" placeholder="Enter Items">
    </div>
    <div class="mb-3">
      <label for="total" style="color:#ccc;">Total</label>
      <input type="number" class="form-control form-control-sm" id="total" placeholder="Enter Total">
    </div>
    <div class="mb-3">
      <label for="payment" style="color:#ccc;">Payment</label>
      <select class="form-select form-select-sm" id="payment">
        <option selected disabled>Select Payment</option>
        <option>PayPal</option>
        <option>Credit Card</option>
        <option>Cash</option>
      </select>
    </div>
    <div class="mb-3">
      <label for="status" style="color:#ccc;">Status</label>
      <select class="form-select form-select-sm" id="status">
        <option selected disabled>Select Status</option>
        <option>Completed</option>
        <option>Pending</option>
        <option>Cancelled</option>
      </select>
    </div>
  </form>
</div>

<div class="modal-footer border-0">
  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
  <button type="submit" class="btn btn-warning" form="newSaleForm">Save</button>
</div>
    </div></div></div>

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
        <input type="text" class="form-control form-control-sm text-white" 
           value="Search orders..." 
           style="min-width: 150px; background-color:#070c17ff; border: 1px solid #444;">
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


    <!-- Table -->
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
          <tr>
            <td class="order-id">ORD-2023-1001</td>
            <td class="customer"><span class="customer-icon"><i class="bi bi-person-fill"></i></span>Emma Johnson</td>
            <td class="date">2023-05-01</td>
            <td class="item">Diamond Engagement Ring x1</td>
            <td class="text-success">$2,499</td>
            <td class="payment">Credit Card</td>
            <td> <span class="badge bg-success bg-opacity-25 text-success">
    <i class="bi bi-check-circle me-1"></i> Completed
  </span></td>
            <td class="text-end">
              <i class="bi bi-eye text-info me-2"></i>
               <i class="bi bi-printer-fill printer-icon"></i>
            </td>
          </tr>
          <tr>
            <td class="order-id">ORD-2023-1002</td>
            <td class="customer"><span class="customer-icon"><i class="bi bi-person-fill"></i></span>Michael Smith</td>
            <td class="date">2023-04-30</td>
            <td class="item">Gold chain Necklace x1</td>
            <td class="text-success">$899</td>
            <td class="payment">PayPal</td>
            <td> <span class="badge bg-success bg-opacity-25 text-success">
    <i class="bi bi-check-circle me-1"></i> Completed
  </span></td>
            <td class="text-end">
              <i class="bi bi-eye text-info me-2"></i>
               <i class="bi bi-printer-fill printer-icon"></i>
            </td>
          </tr>
          <tr>
            <td class="order-id">ORD-2023-1003</td>
            <td class="customer"><span class="customer-icon"><i class="bi bi-person-fill"></i></span>Sophia Williams</td>
            <td class="date">2023-04-29</td>
            <td class="item">Sapphire Earrings x1</td>
            <td class="text-success">$1,250</td>
            <td class="payment">Credit Card</td>
            <td> <span class="badge bg-success bg-opacity-25 text-success">
    <i class="bi bi-check-circle me-1"></i> Completed
  </span></td>
            <td class="text-end">
              <i class="bi bi-eye text-info me-2"></i>
               <i class="bi bi-printer-fill printer-icon"></i>
            </td>
          </tr>
           <tr>
            <td class="order-id">ORD-2023-1004</td>
            <td class="customer"><span class="customer-icon"><i class="bi bi-person-fill"></i></span>James Brown</td>
            <td class="date">2023-04-28</td>
            <td class="item">Pearl Bracelet x1</td>
            <td class="text-success">$650</td>
            <td class="payment">Cash</td>
            <td> <span class="badge bg-success bg-opacity-25 text-success">
    <i class="bi bi-check-circle me-1"></i> Completed
  </span></td>
            <td class="text-end">
              <i class="bi bi-eye text-info me-2"></i>
               <i class="bi bi-printer-fill printer-icon"></i>
            </td>
          </tr>
          <tr>
            <td class="order-id">ORD-2023-1005</td>
            <td class="customer"><span class="customer-icon"><i class="bi bi-person-fill"></i></span>Olivia Davis</td>
            <td class="date">2023-04-27</td>
            <td class="item">Silver Watch x1</td>
            <td class="text-success">$1,100</td>
            <td class="payment">Credit Card</td>
            <td> <span class="badge bg-warning bg-opacity-25 text-warning">Pending</span></td>
            <td class="text-end">
              <i class="bi bi-eye text-info me-2"></i>
               <i class="bi bi-printer-fill printer-icon"></i>
            </td>
          </tr>
          <tr>
            <td class="order-id">ORD-2023-1006</td>
            <td class="customer"><span class="customer-icon"><i class="bi bi-person-fill"></i></span>William Wilson</td>
            <td class="date">2023-04-26</td>
            <td class="item">Gold Bracelet x1</td>
            <td class="text-success">$1,450</td>
            <td class="payment">Credit Card</td>
            <td>  <span class="badge bg-danger bg-opacity-25 text-danger">
    <i class="bi bi-x-circle me-1"></i> Cancelled
  </span></td>
            <td class="text-end">
              <i class="bi bi-eye text-info me-2"></i>
               <i class="bi bi-printer-fill printer-icon"></i>
            </td>
          </tr>
        </tbody>
      </table>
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
</main>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
<script>
// Mobile sidebar toggle functionality
const sidebarToggle = document.querySelector('.sidebar-toggle');
const sidebarClose = document.querySelector('.sidebar-close');
const sidebar = document.querySelector('.sidebar');
const topbar = document.querySelector('.topbar');
const mainContent = document.querySelector('.main-content');
const sidebarOverlay = document.querySelector('.sidebar-overlay');

// Toggle sidebar with hamburger menu
sidebarToggle.addEventListener('click', function() {
    toggleSidebar();
});

// Close sidebar with X button
sidebarClose.addEventListener('click', function() {
    closeSidebar();
});

// Close sidebar with overlay
sidebarOverlay.addEventListener('click', function() {
    closeSidebar();
});

// Function to toggle sidebar
function toggleSidebar() {
    sidebar.classList.toggle('active');
    topbar.classList.toggle('active');
    mainContent.classList.toggle('active');
    sidebarOverlay.classList.toggle('active');
}

// Function to close sidebar
function closeSidebar() {
    sidebar.classList.remove('active');
    topbar.classList.remove('active');
    mainContent.classList.remove('active');
    sidebarOverlay.classList.remove('active');
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(event) {
    const isClickInsideSidebar = sidebar.contains(event.target);
    const isClickInsideToggle = sidebarToggle.contains(event.target);
    
    if (!isClickInsideSidebar && !isClickInsideToggle && sidebar.classList.contains('active')) {
        closeSidebar();
    }
});

// Simulate live data updates
setInterval(() => {
    const growthValue = document.querySelector('.stat-card-4 .stat-value');
    const currentGrowth = parseFloat(growthValue.textContent.replace('+', '').replace('%', ''));
    const newGrowth = (currentGrowth + Math.random() * 0.2).toFixed(1);
    growthValue.textContent = `+${newGrowth}%`;
    
    const salesValue = document.getElementById('monthlySales');
    const currentSales = parseFloat(salesValue.textContent.replace('$', '').replace(',', ''));
    const newSales = currentSales + Math.floor(Math.random() * 100);
    salesValue.textContent = `$${newSales.toLocaleString()}`;
}, 5000);

// Close sidebar when window is resized above 992px
window.addEventListener('resize', function() {
    if (window.innerWidth > 992 && sidebar.classList.contains('active')) {
        closeSidebar();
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