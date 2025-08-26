<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - Super Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
    .stat-label { font-size:1.6rem; font-weight: 700; color: #ffffffff; margin-bottom: 5px; }
    .stat-value { font-size:  0.85rem; color: var(--text-color, #797979ff); }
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

   .time-btn {
    background-color: #070c17ff; /* default color */
    border: none;
    padding: 8px 16px;
    margin-right: 5px;
    cursor: pointer;
    color: #ffffffff;
    border-radius: 4px;
    transition: background-color 0.3s;
}

.time-btn.active {
    background-color: #007bff; /* blue color when active */
    color: #1e1e2f;
}
    .custom-table td .status-below-target {
        color: red !important;
        background-color: rgba(255,0,0,0.1) !important;
        padding: 2px 6px; border-radius: 4px;
    }

/* Default button style */
.category-btn {
    background-color: #070c17ff; /* Bootstrap blue */
    color: white;              /* White text */
    border: none;              /* Remove outline/border */
    transition: all 0.3s;
    outline: none;
}

/* Active / clicked state */
.category-btn.active {
    background-color: #381b02ff !important; /* dark brown */
    color: yellow !important;               /* text yellow */
    border: none !important;
    box-shadow: none !important;
    outline: none !important;
}

/* Hover effect (optional) */
.category-btn:hover {
    opacity: 0.9; /* Slight fade on hover */
}
 .store-btn {
    background-color: #070c17ff; /* Dark background */
    color: white;                /* White text */
    border: none;                /* Remove any border */
    outline: none !important;    /* Remove focus outline */
    box-shadow: none !important; /* Remove shadow */
    transition: background-color 0.3s, color 0.3s;
}

.store-btn:hover {
    background-color: #381b02ff; /* Dark brown on hover */
    color: yellow;               /* Text yellow */
}

.store-btn.active {
    background-color: #381b02ff !important; /* Dark brown when active */
    color: yellow !important;               /* Text yellow */
    border: none !important;
    box-shadow: none !important;
    outline: none !important;
}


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


    /* Bootstrap-friendly placeholder color */
.placeholder-white::placeholder {
    color: #fff;
    opacity: 1; /* ensures full white in all browsers */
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
                <li class="nav-item"><a class="nav-link " href="#"><i class="bi bi-house"></i><span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/superadmin/accounts"><i class="bi bi-person"></i><span>Accounts</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-box"></i><span>Inventory </span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-cart"></i><span>Sales</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-bag-plus me-2"></i><span>Products</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-people me-2"></i><span>User Management</span></a></li>
                <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-bar-chart-line me-2"></i><span>Analytics</span></a></li>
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
        <h4 class="mb-0 text-white">Analytics Dashboard</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <!-- Search Box -->
       <form class="d-flex w-100 w-md-auto d-mobile-none">
    <input type="text" class="form-control form-control-sm text-white border-0 placeholder-white" 
           placeholder="Search..." 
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
<main class="main-content mt-5 mt-md-4" id="mainContent">
    <div class="container-fluid">
        <div class="row">
            <!-- Dashboard Controls -->
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
    
<!-- Buttons with small gap -->
<div class="d-flex align-items-center gap-3">
   <button type="button" class="btn d-flex align-items-center" 
        style="background-color: #070c17ff; color: #fff; border: 1px solid #ccc;">
  Monthly <i class="bi bi-calendar-month me-1" style="color: #ccc;"></i>
</button>

<button type="button" class="btn d-flex align-items-center" 
        style="background-color: #070c17ff; color: #fff; border: 1px solid #ccc;">
   All Stores <i class="bi bi-funnel me-1" style="color: #ccc;"></i> 
</button>


</div>

    <!-- Action Buttons with small gap -->
<div class="d-flex align-items-center gap-2">
  <button type="button" class="btn d-flex align-items-center" 
        style="background-color: #070c17ff; color: #fff; border: 1px solid #ccc;">
    <i class="bi bi-arrow-clockwise me-1" style="color: #ccc;"></i> Refresh
</button>

<button type="button" class="btn d-flex align-items-center" 
        style="background-color: #070c17ff; color: #fff; border: 1px solid #ccc;">
    <i class="bi bi-download me-1" style="color: #ccc;"></i> Export
</button>

</div>
</div>

<!-- Stat Cards -->
<div class="row g-4 justify-content-start">
  <!-- Card 1 -->
<div class="col-xl-3 col-md-6">
    <div class="card h-100 p-4 position-relative" style="background-color: #000000ff; color: white;">
        <div class="d-flex flex-column align-items-start">
            <div class="icon-wrapper bg-primary text-white d-flex align-items-center justify-content-center rounded-circle mb-3" 
                 style="width: 50px; height: 50px;">
                <i class="bi bi-currency-dollar fs-5"></i>
            </div>
            <div class="stat-label fs-4 fw-bold">$1.2M</div>
            <div class="stat-value mb-1">Total Sales</div>
        </div>
        <!-- Positioned percentage change -->
        <div class="stat-change text-success fs-6 position-absolute" style="top: 40px; right: 20px;">↑ 12.5%</div>

    </div>
</div>

   <!-- Card 2 -->
<div class="col-xl-3 col-md-6">
    <div class="card h-100 p-4 position-relative" style="background-color: #000000ff; color: white;">
        <div class="d-flex flex-column align-items-start">
            <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle mb-3" 
     style="width: 50px; height: 50px; background-color: #381b02ff; color: #ffc107;">
    <i class="bi bi-people fs-5"></i>
</div>

            <div class="stat-label fs-4 fw-bold">8,742</div>
            <div class="stat-value mb-1">Total Customers</div>
        </div>
        <!-- Positioned percentage change -->
        <div class="stat-change text-success fs-6 position-absolute" style="top: 40px; right: 20px;">↑ 8.3%</div>
    </div>
</div>


   <!-- Card 3 -->
<div class="col-xl-3 col-md-6">
    <div class="card h-100 p-4 position-relative" style="background-color: #000000ff; color: white;">
        <div class="d-flex flex-column align-items-start">
          <div class="icon-wrapper text-white d-flex align-items-center justify-content-center rounded-circle mb-3" 
     style="width: 50px; height: 50px; background-color: purple;">
    <i class="bi bi-box fs-5"></i>
            </div>
            <div class="stat-label fs-4 fw-bold">3,291</div>
            <div class="stat-value mb-1">Inventory Items</div>
        </div>
        <!-- Positioned percentage change -->
        <div class="stat-change text-danger fs-6 position-absolute" style="top: 40px; right: 20px;">↓ 2.4%</div>
    </div>
</div>


   <!-- Card 4 -->
<div class="col-xl-3 col-md-6">
    <div class="card h-100 p-4 position-relative" style="background-color: #000000ff; color: white;">
        <div class="d-flex flex-column align-items-start">
            <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle mb-3" 
                 style="width: 50px; height: 50px; background-color: #2ecc71; color: white;">
                <i class="bi bi-graph-up-arrow fs-5"></i>
            </div>
            <div class="stat-label fs-4 fw-bold">$420K</div>
            <div class="stat-value mb-1">Net Profit</div>
        </div>
        <!-- Positioned percentage change -->
        <div class="stat-change text-success fs-6 position-absolute" style="top: 40px; right: 20px;">↑ 15.7%</div>
    </div>
</div>


<!-- Revenue & Alerts -->
<div class="d-flex flex-wrap gap-3 align-items-stretch">

    <!-- Sales Trend -->
    <div class="card p-3 flex-fill" style="background-color: #000; border-radius: 10px; min-width: 300px; max-width: 50%;">
        <!-- Heading + Buttons -->
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h6 style="color: #fff; margin: 0; display: flex; align-items: center;">
                <i class="bi bi-graph-up" style="color: #0d6efd; margin-right: 5px;"></i>
                Sales Trend
            </h6>
            <div>
            <button class="time-btn active" data-type="Revenue">Revenue</button>
            <button class="time-btn" data-type="Orders">Orders</button>
            <button class="time-btn" data-type="Profit">Profit</button>
        </div>
    </div>
        <hr style="border-top: 1px solid #333; margin-bottom: 15px;">

        <!-- Chart -->
        <canvas id="salesTrendChart" style="width: 100%; height: 100%;"></canvas>

       <!-- Stats Row -->
<div class="row text-center mt-3 g-2">
    <div class="col-4">
        <div class="card text-white p-3" style="background-color: #070c17ff; border: none; text-align: left;">
            <h6>Total Revenue</h6>
            <p style="font-size: 1.5rem; font-weight: bold;">$1,254,890</p>
            <p style="font-size: 1rem; display: flex; align-items: center; gap: 5px; justify-content: flex-start;">
                <i class="bi bi-arrow-up text-success"></i> 12.5%
            </p>
        </div>
    </div>
    <div class="col-4">
        <div class="card text-white p-3" style="background-color: #070c17ff; border: none; text-align: left;">
            <h6>Total Orders</h6>
            <p style="font-size: 1.5rem; font-weight: bold;">2,150</p>
            <p style="font-size: 1rem; display: flex; align-items: center; gap: 5px; justify-content: flex-start;">
                <i class="bi bi-arrow-up text-success"></i> 8.2%
            </p>
        </div>
    </div>
    <div class="col-4">
        <div class="card text-white p-3" style="background-color: #070c17ff; border: none; text-align: left;">
            <h6>Avg. Order Value</h6>
            <p style="font-size: 1.5rem; font-weight: bold;">$583</p>
            <p style="font-size: 1rem; display: flex; align-items: center; gap: 2px; justify-content: flex-start;">
                <i class="bi bi-arrow-up text-success"></i> 3.7%
            </p>
        </div>
    </div>
</div>

    </div>

    <!-- Sales Distribution -->
    <div class="card p-3 flex-fill" style="background-color: #000; border-radius: 10px; min-width: 300px; max-width: 50%;">
        <!-- Heading + Buttons -->
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h6 style="color: #fff; display: flex; align-items: center; gap: 8px;">
                <i class="bi bi-pie-chart-fill" style="color: #FFD700;"></i>
                Sales Distribution
            </h6>
            <div>
                <button class="category-btn btn me-2">By Category</button>
                <button class="store-btn btn">By Store</button>
            </div>
        </div>

        <hr style="border-top: 1px solid #333; margin-bottom: 15px;">

        <!-- Pie Chart -->
        <canvas id="salesPieChart" style="height: 200px;"></canvas>

    <!-- Legend -->
<div class="mt-3" style="display: flex; flex-direction: column; gap: 8px;">

    <!-- First Line: Rings & Necklaces -->
    <div style="display: flex; gap: 20px;">
    <div style="color: #fff;">
        <p style="margin: 0; display: flex; align-items: center; gap: 10px; color: #fff;">
    <span style="width:12px; height:12px; background-color: gold; border-radius:50%; display:inline-block;"></span>
    <span style="margin-right: 167px;">Rings</span>
    <span>42%</span>
</p>

        <div style="background-color:#333; width:275px; height:8px; border-radius:4px; overflow:hidden; margin-top:6px;">
            <div style="width:42%; height:100%; background-color: gold;"></div>
        </div>
    </div>

    <div style="color: #fff;">
       <p style="margin: 0; display: flex; align-items: center; gap: 10px; color: #fff;">
    <span style="width:12px; height:12px; background-color: #0d6efd; border-radius:50%; display:inline-block;"></span>
    <span style="margin-right: 130px;">Necklaces</span>
    <span>28%</span>
</p>

        <div style="background-color:#333; width:275px; height:8px; border-radius:4px; overflow:hidden; margin-top:6px;">
            <div style="width:28%; height:100%; background-color: #0d6efd;"></div>
        </div>
    </div>
</div>


    <!-- Second Line: Earrings & Others -->
  <div style="display: flex; gap: 20px;">
    <div style="color: #fff;">
        <p style="margin: 0; display: flex; align-items: center; gap: 10px; color: #fff;">
    <span style="width:12px; height:12px; background-color: #a020f0; border-radius:50%; display:inline-block;"></span>
    <span style="margin-right: 155px;">Earrings</span>
    <span>15%</span>
</p>

        <div style="background-color:#333; width:275px; height:8px; border-radius:4px; overflow:hidden; margin-top:6px;">
            <div style="width:15%; height:100%; background-color: #a020f0;"></div>
        </div>
    </div>

    <div style="color: #fff;">
      <p style="margin: 0; display: flex; align-items: center; gap: 10px; color: #fff;">
    <span style="width:12px; height:12px; background-color: #00c853; border-radius:50%; display:inline-block;"></span>
    <span style="margin-right: 155px;">Others</span>
    <span>15%</span>
</p>

        <div style="background-color:#333; width:275px; height:8px; border-radius:4px; overflow:hidden; margin-top:6px;">
            <div style="width:15%; height:100%; background-color: #00c853;"></div>
        </div>
    </div>
</div>


</div>


    </div>
</div>


        <!-- Store Performance -->
        <div class="card card-dark mt-3 p-3">
            <!-- Heading + Line -->
            <div class="d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom border-secondary">
                <h6 class="text-white m-0">Top Selling Products</h6>
                <a href="#" class="text-warning fw-semibold" style="text-decoration: none;">
                    Veiw all products
                </a>
            </div>
          <!-- Table -->
<div class="table-responsive">
    <table class="table mb-0 custom-table" style="background-color:#000;">
        <thead class="custom-thead">
            <tr>
                <th>Product</th>
                <th>Category</th>
                <th>Units Sold</th>
                <th>Revenue</th>
                <th>Trend</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="background-color:#333; color:white; padding:8px;">
                     <i class="bi bi-box"
   style="color: yellow; background-color: #333; padding: 10px; border-radius: 50%; margin-right: 5px; display: inline-flex; align-items: center; justify-content: center; width: 35px;
          height: 35px;"></i>Diamond Engagement Ring
                </td>
                <td >Rings</td>
                <td style="color:white;">124</td>
                <td style="color: #ddbb00ff;">$310,000</td>
                <td style="color:green;">
                    <i class="bi bi-arrow-up me-1"></i>Up
                </td>
            </tr>

            <tr>
              <td style="background-color:#333; padding:8px;">
  <i class="bi bi-box"
   style="color: yellow; background-color: #333; padding: 10px; border-radius: 50%; margin-right: 5px; display: inline-flex; align-items: center; justify-content: center; width: 35px;
          height: 35px;"></i>
    <span style="color:white;">Gold Chain Necklace</span>
</td>
                <td>Necklace</td>
                <td style="color:white;">98</td>
                <td style="color: #ddbb00ff;">$88,200</td>
                <td style="color:green;">
                    <i class="bi bi-arrow-up me-1"></i>Up
                </td>
            </tr>

            <tr>
                <td style="background-color:#333; color:white; padding:8px;">
                    <i class="bi bi-box"
   style="color: yellow; background-color: #333; padding: 10px; border-radius: 50%; margin-right: 5px; display: inline-flex; align-items: center; justify-content: center; width: 35px;
          height: 35px;"></i>Sapphire Earrings
                </td>
                <td >Earrings</td>
                <td style="color:white;">87</td>
                <td style="color: #ddbb00ff;">$108,750</td>
                <td style="color:red;">
                    <i class="bi bi-arrow-down me-1"></i>Down
                </td>
            </tr>

            <tr>
                <td style="background-color:#333; color:white; padding:8px;">
                <i class="bi bi-box"
   style="color: yellow; background-color: #333; padding: 10px; border-radius: 50%; margin-right: 5px; display: inline-flex; align-items: center; justify-content: center; width: 35px;
          height: 35px;"></i>Pearl Bracelet
                </td>
                <td >Bracelets</td>
                <td style="color:white;">76</td>
                <td style="color: #ddbb00ff;">$49,400</td>
                <td style="color:green;">
                    <i class="bi bi-arrow-up me-1"></i>Up
                </td>
            </tr>

            <tr>
                <td style="background-color:#333; color:white; padding:8px;">
                     <i class="bi bi-box"
   style="color: yellow; background-color: #333; padding: 10px; border-radius: 50%; margin-right: 5px; display: inline-flex; align-items: center; justify-content: center; width: 35px;
          height: 35px;"></i></i>Silver Watch
                </td>
                <td>Watches</td>
                <td style="color:white;">65</td>
                <td style="color: #ddbb00ff;">$71,500</td>
                <td style="color:red;">
                    <i class="bi bi-arrow-down me-1"></i>Down
                </td>
            </tr>
        </tbody>
    </table>


            </div>
        </div>

<!-- Admin Users / Store Performance Card -->
<div class="card card-dark mt-3 p-3" style="background-color:#000;">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="text-white mb-0">Store Performance</h6>
        <a href="#" class="text-warning fw-semibold" style="text-decoration: none;">
            Generate Detailed Report
        </a>
    </div>

    <hr class="border-light">

    <!-- Chart + Right Side Cards -->
    <div class="d-flex mt-3 align-items-start" style="gap: 20px;">

        <!-- Bar Chart -->
      <div class="flex-fill" style="position: relative; height: 770px;">
        <canvas id="storePerformanceChart" style="height:110%; width:100%;"></canvas>
    </div>

        <!-- Right Side Performance Ranking -->
        <div style="width:300px;">

            <!-- Heading -->
            <h6 style="color:white; margin-bottom:15px;">Performance Ranking</h6>
<!-- Card 1 -->
<div class="card text-white mb-2" 
     style="background-color:#070c17; position:relative; padding:20px; width:350px; transform: translateX(-50px);">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- Number Icon + Title (Single Row) -->
        <div class="d-flex align-items-center">
            <div style="background-color:#1a2332; color:#fff; border-radius:50%;
                        width:28px; height:28px; display:flex; align-items:center;
                        justify-content:center; font-size:14px; font-weight:bold; margin-right:10px;">
                1
            </div>
            <span style="white-space:nowrap; font-size:16px; font-weight:500;">New York Flagship</span>
        </div>
        <span style="color:#f1c40f; font-size:16px; font-weight:bold;">$342,500</span>
    </div>

    <div class="d-flex justify-content-between mt-2" style="font-size:14px;">
        <span>Transactions</span>
        <span>Avg. Order</span>
    </div>
    <div class="d-flex justify-content-between" style="font-weight:bold; font-size:15px;">
        <span>420</span>
        <span>$815</span>
    </div>
</div>


            <!-- Card 2 -->
             
<div class="card text-white mb-2" 
     style="background-color:#070c17; position:relative; padding:20px; width:350px; transform: translateX(-50px);">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- Number Icon + Title (Single Row) -->
        <div class="d-flex align-items-center">
            <div style="background-color:#1a2332; color:#fff; border-radius:50%;
                        width:28px; height:28px; display:flex; align-items:center;
                        justify-content:center; font-size:14px; font-weight:bold; margin-right:10px;">
                2
            </div>
            <span style="white-space:nowrap; font-size:16px; font-weight:500;">Los Angeles</span>
        </div>
        <span style="color:#f1c40f; font-size:16px; font-weight:bold;">$287,300</span>
    </div>

    <div class="d-flex justify-content-between mt-2" style="font-size:14px;">
        <span>Transactions</span>
        <span>Avg. Order</span>
    </div>
    <div class="d-flex justify-content-between" style="font-weight:bold; font-size:15px;">
        <span>380</span>
        <span>$756</span>
    </div>
</div>

            <!-- Card 3 -->
             <div class="card text-white mb-2" 
     style="background-color:#070c17; position:relative; padding:20px; width:350px; transform: translateX(-50px);">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- Number Icon + Title (Single Row) -->
        <div class="d-flex align-items-center">
            <div style="background-color:#1a2332; color:#fff; border-radius:50%;
                        width:28px; height:28px; display:flex; align-items:center;
                        justify-content:center; font-size:14px; font-weight:bold; margin-right:10px;">
                3
            </div>
            <span style="white-space:nowrap; font-size:16px; font-weight:500;">Chicago</span>
        </div>
        <span style="color:#f1c40f; font-size:16px; font-weight:bold;">$198,750</span>
    </div>

    <div class="d-flex justify-content-between mt-2" style="font-size:14px;">
        <span>Transactions</span>
        <span>Avg. Order</span>
    </div>
    <div class="d-flex justify-content-between" style="font-weight:bold; font-size:15px;">
        <span>310</span>
        <span>$641</span>
    </div>
</div>
            

            <!-- Card 4 -->
                   <div class="card text-white mb-2" 
     style="background-color:#070c17; position:relative; padding:20px; width:350px; transform: translateX(-50px);">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- Number Icon + Title (Single Row) -->
        <div class="d-flex align-items-center">
            <div style="background-color:#1a2332; color:#fff; border-radius:50%;
                        width:28px; height:28px; display:flex; align-items:center;
                        justify-content:center; font-size:14px; font-weight:bold; margin-right:10px;">
                4
            </div>
            <span style="white-space:nowrap; font-size:16px; font-weight:500;">Miami</span>
        </div>
        <span style="color:#f1c40f; font-size:16px; font-weight:bold;">$245,200</span>
    </div>

    <div class="d-flex justify-content-between mt-2" style="font-size:14px;">
        <span>Transactions</span>
        <span>Avg. Order</span>
    </div>
    <div class="d-flex justify-content-between" style="font-weight:bold; font-size:15px;">
        <span>320</span>
        <span>$700</span>
    </div>
</div>
          
            

            <!-- Card 5 -->
                            <div class="card text-white mb-2" 
     style="background-color:#070c17; position:relative; padding:20px; width:350px; transform: translateX(-50px);">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- Number Icon + Title (Single Row) -->
        <div class="d-flex align-items-center">
            <div style="background-color:#1a2332; color:#fff; border-radius:50%;
                        width:28px; height:28px; display:flex; align-items:center;
                        justify-content:center; font-size:14px; font-weight:bold; margin-right:10px;">
                5
            </div>
            <span style="white-space:nowrap; font-size:16px; font-weight:500;">Online Store</span>
        </div>
        <span style="color:#f1c40f; font-size:16px; font-weight:bold;">$151,400</span>
    </div>

    <div class="d-flex justify-content-between mt-2" style="font-size:14px;">
        <span>Transactions</span>
        <span>Avg. Order</span>
    </div>
    <div class="d-flex justify-content-between" style="font-weight:bold; font-size:15px;">
        <span>680</span>
        <span>$707</span>
    </div>
</div>
          
    

        </div>

    </div>
</div>


</div>
        
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Include Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
    //bar chart start
const ctx = document.getElementById('storePerformanceChart').getContext('2d');
const storePerformanceChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['New York Flagship', 'Los Angeles', 'Chicago', 'Miami', 'Online Store'],
        datasets: [{
            label: 'Sales ($)',
            data: [12000, 9500, 7800, 5000, 15000],
            backgroundColor: [
                '#6f42c1',
                'green',
                'blue',
                '#fd7e14',
                '#ffc107'
            ],
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return `$${context.raw.toLocaleString()}`;
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#ccc'
                },
                grid: {
                    color: '#444'
                }
            },
            x: {
                ticks: {
                    color: '#ccc'
                },
                grid: {
                    display: false
                }
            }
        }
    }
});
   //pie chart start
 const categoryData = {
    labels: ['Rings', 'Necklaces', 'Earrings', 'Other Items'],
    datasets: [{
        label: 'Sales by Category',
        data: [15000, 12000, 8000, 3000],
        backgroundColor: ['#FFD700', '#2637eeff', '#5f12f8ff', '#0cde2fff']
    }]
};

const storeData = {
    labels: ['Store A', 'Store B', 'Store C', 'Store D'],
    datasets: [{
        label: 'Sales by Store',
        data: [10000, 14000, 9000, 5000],
        backgroundColor: ['#FF5733', '#33FF57', '#3357FF', '#F3FF33']
    }]
};

let pieChart = new Chart(document.getElementById('salesPieChart'), {
    type: 'pie',
    data: categoryData,
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { color: '#fff' } }
        }
    }
});

document.querySelector('.category-btn').addEventListener('click', () => {
    pieChart.data = categoryData;
    pieChart.update();
});

document.querySelector('.store-btn').addEventListener('click', () => {
    pieChart.data = storeData;
    pieChart.update();
});


    //Line Chart Start

   document.addEventListener('DOMContentLoaded', () => {
    const chartData = {
        Revenue: [12000, 15000, 13000, 17000, 16000, 18000, 20000],
        Orders: [30, 45, 40, 50, 48, 55, 60],
        Profit: [4000, 5000, 4500, 5500, 5300, 6000, 6500]
    };
    const labels = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];

    const ctx = document.getElementById('salesTrendChart').getContext('2d');
    let salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Revenue',
                data: chartData.Revenue,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.2)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // Button click
    document.querySelectorAll('.time-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.time-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const type = btn.getAttribute('data-type');
            salesChart.data.datasets[0].label = type;
            salesChart.data.datasets[0].data = chartData[type];
            salesChart.update();
        });
    });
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

    const categoryBtn = document.querySelector('.category-btn');
    const storeBtn = document.querySelector('.store-btn');

    categoryBtn.addEventListener('click', () => {
        categoryBtn.classList.add('active');
        storeBtn.classList.remove('active');
    });

    storeBtn.addEventListener('click', () => {
        storeBtn.classList.add('active');
        categoryBtn.classList.remove('active');
    });

    
</script>
</script>
</body>
</html>