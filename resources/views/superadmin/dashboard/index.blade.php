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

    /* @media (max-width: 768px) {
        .stat-card .card-body {
            flex-direction: column;
            text-align: center;
            gap: 10px;
            margin-top: 10px;
        } */
        @media (max-width: 768px) {
    .stat-card {
        margin-top: 40px; /* Gap between topbar and card */
    }

    .stat-card .card-body {
        flex-direction: column;
        text-align: center;
        gap: 10px;
        margin-top: 10px;
    }
}

.revenue-alerts-container {
    display: flex;
    gap: 20px;
    margin-top: 30px;   /* Add this for top gap */
    margin-bottom: 20px;
}

@media (max-width: 1200px) {
    .revenue-alerts-container {
        flex-direction: column;
    }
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
                <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-house"></i><span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/superadmin/accounts"><i class="bi bi-person"></i><span>Accounts</span></a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/superadmin/inventory"><i class="bi bi-box"></i><span>Inventory</span></a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/superadmin/sales"><i class="bi bi-cart"></i><span>Sales</span></a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/superadmin/products"><i class="bi bi-bag-plus me-2"></i><span>Products</span></a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/superadmin/users"><i class="bi bi-people me-2"></i><span>User Management</span></a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/superadmin/analytics"><i class="bi bi-bar-chart-line me-2"></i><span>Analytics</span></a></li>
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
        <h4 class="mb-0 text-white">Super Admin Dashboard</h4>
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
<main class="main-content" id="mainContent">
    <div class="container-fluid">
        <div class="row">
            <!-- Stat Cards -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-1 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper bg-primary text-white d-flex align-items-center justify-content-center rounded-circle me-3" 
                            style="width: 50px; height: 50px;">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                        <div>
                            <div class="stat-label">Today's estimated customer</div>
                            <div class="stat-value">32</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-2 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper" 
                            style="width: 50px; height: 50px; background-color: purple; color: white; 
                                display: flex; align-items: center; justify-content: center; border-radius: 50%; margin-right: 12px;">
                            <i class="bi bi-box fs-4"></i>
                        </div>
                        <div>
                            <div class="stat-label">Inventory Items</div>
                            <div class="stat-value">3291</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-3 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3" 
                            style="width: 50px; height: 50px; background-color: green; color: white;">
                            <i class="bi bi-cart4 fs-4"></i>
                        </div>
                        <div>
                            <div class="stat-label">Annual Revenue</div>
                            <div class="stat-value" id="monthlySales">$2.4M</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-4 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3" 
                            style="width: 50px; height: 50px; background-color: #8b4513; color: #f1c40f;">
                            <i class="bi bi-graph-up-arrow fs-4"></i>
                        </div>
                        <div>
                            <div class="stat-label">Growth</div>
                            <div class="stat-value">+18.2%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenue & Alerts -->
        <div class="revenue-alerts-container">
            <!-- Revenue Chart -->
            <div class="card card-dark revenue-chart-container p-3">
                <!-- Heading + Buttons inline -->
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 style="color: #fff; margin: 0;">Revenue Overview</h6>
                    <div>
                        <button class="time-btn active" data-period="monthly">Monthly</button>
                        <button class="time-btn" data-period="quarterly">Quarterly</button>
                        <button class="time-btn" data-period="yearly">Yearly</button>
                    </div>
                </div>

                <canvas id="revenueChart" height="200"></canvas>
            </div>

            <!-- System Alerts -->
            <div class="card card-dark alerts-container p-3">
                <h6 style="color: #fff;">System Alerts</h6>
                <!-- System Alerts -->
                <ul class="list-unstyled mt-2" id="alertsList">
                    <li class="mb-2 p-2 d-flex align-items-center" 
                        style="border-left: 5px solid #064e3b; background-color: rgba(6,78,59,0.1); border-radius:5px;">
                        <div class="me-2 d-flex align-items-center justify-content-center rounded-circle" 
                            style="width:20px; height:20px; background-color:#064e3b; color:#fff; font-size:12px;">
                            <i class="bi bi-info-lg"></i>
                        </div>
                        <span class="text-white">Database backup completed successfully</span>
                    </li>

                    <li class="mb-2 p-2 d-flex align-items-center" 
                        style="border-left: 5px solid #1e3a8a; background-color: rgba(30,58,138,0.1); border-radius:5px;">
                        <div class="me-2 d-flex align-items-center justify-content-center rounded-circle" 
                            style="width:20px; height:20px; background-color:#1e3a8a; color:#fff; font-size:12px;">
                            <i class="bi bi-info-lg"></i>
                        </div>
                        <span class="text-white">New admin account created for Sarah Johnson</span>
                    </li>

                    <li class="mb-2 p-2 d-flex align-items-center" 
                        style="border-left: 5px solid #7f1d1d; background-color: rgba(127,29,29,0.1); border-radius:5px;">
                        <div class="me-2 d-flex align-items-center justify-content-center rounded-circle" 
                            style="width:20px; height:20px; background-color:#7f1d1d; color:#fff; font-size:12px;">
                            <i class="bi bi-info-lg"></i>
                        </div>
                        <span class="text-white">Chicago store inventory sync failed</span>
                    </li>

                    <li class="mb-2 p-2 d-flex align-items-center" 
                        style="border-left: 5px solid #78350f; background-color: rgba(120,53,15,0.1); border-radius:5px;">
                        <div class="me-2 d-flex align-items-center justify-content-center rounded-circle" 
                            style="width:20px; height:20px; background-color:#78350f; color:#fff; font-size:12px;">
                            <i class="bi bi-info-lg"></i>
                        </div>
                        <span class="text-white">System update available (v2.4.1)</span>
                    </li>
                </ul>

                <div class="text-center mt-3">
                    <a href="#" class="text-warning fw-semibold" style="text-decoration: none;">
                        View All Alerts
                    </a>
                </div>
            </div>
        </div>

        <!-- Store Performance -->
        <div class="card card-dark mt-3 p-3">
            <!-- Heading + Line -->
            <div class="d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom border-secondary">
                <h6 class="text-white m-0">Store Performance</h6>
                <a href="#" class="text-warning fw-semibold" style="text-decoration: none;">
                    Generate Report
                </a>
            </div>
            <!-- Table -->
            <div class="table-responsive">
                <table class="table mb-0 custom-table" style="background-color:#000;">
                    <thead class="custom-thead">
                        <tr>
                            <th>Store Location</th>
                            <th>Monthly Revenue</th>
                            <th>Growth</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-white"><i class="bi bi-house-fill text-primary me-1"></i>New York Flagship</td>
                            <td class="monthly-revenue">$342,500</td>
                            <td class="growth-positive">+12.5%</td>
                            <td><span class="status-on-target">On Target</span></td>
                            <td><span class="text-warning">View</span> <span class="text-primary">Report</span></td>
                        </tr>

                        <tr>
                            <td class="text-white"><i class="bi bi-house-fill text-primary me-1"></i>Los Angeles</td>
                            <td class="monthly-revenue">$287,300</td>
                            <td class="growth-positive">+8.3%</td>
                            <td><span class="status-on-target">On Target</span></td>
                            <td><span class="text-warning">View</span>  <span class="text-primary">Report</span></td>
                        </tr>

                        <tr>
                            <td class="text-white"><i class="bi bi-house-fill text-primary me-1"></i>Chicago</td>
                            <td class="monthly-revenue">$198,750</td>
                            <td class="growth-positive">+5.1%</td>
                            <td><span class="status-on-target">On Target</span></td>
                            <td><span class="text-warning">View</span>  <span class="text-primary">Report</span></td>
                        </tr>

                        <tr>
                            <td class="text-white"><i class="bi bi-house-fill text-primary me-1"></i>Miami</td>
                            <td class="monthly-revenue">$245,200</td>
                            <td class="growth-negative">-2.4%</td>
                            <td><span class="status-below-target">Below Target</span></td>
                            <td><span class="text-warning">View</span>  <span class="text-primary">Report</span></td>
                        </tr>

                        <tr>
                            <td class="text-white"><i class="bi bi-globe text-purple me-1"></i>Online Store</td>
                            <td class="monthly-revenue">$521,400</td>
                            <td class="growth-positive">+24.7%</td>
                            <td><span class="status-on-target">On Target</span></td>
                            <td><span class="text-warning">View</span>  <span class="text-primary">Report</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

       <!-- Admin Users -->
<div class="card card-dark mt-3 p-3" style="background-color:#000;">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="text-white mb-0">Admin Users</h6>
       <!-- Add New Admin Button -->
<button class="btn d-flex align-items-center btn-sm" data-bs-toggle="modal" data-bs-target="#addAdminModal"
        style="background-color:#ffc107; color:#000;">
    <i class="bi bi-plus ms-1"></i> Add New Admin
</button>

<!-- Add Admin Modal -->
<div class="modal fade" id="addAdminModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">

      <!-- Header -->
      <div class="modal-header" style="border: none;">
        <h5 class="modal-title">Add New Admin</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

<!-- Body -->
<div class="modal-body">
  <form id="addAdminForm">
    <div class="mb-3">
      <label for="adminName" class="form-label" style="color:#ccc;">Name</label>
      <input type="text" class="form-control form-control-sm" id="adminName" 
             placeholder="Enter full name" required 
             style="background-color: #151c29ff; color: #fff; border: 1px solid #333;">
    </div>

    <div class="mb-3">
      <label for="adminEmail" class="form-label" style="color:#ccc;">Email</label>
      <input type="email" class="form-control form-control-sm" id="adminEmail" 
             placeholder="Enter email" required
             style="background-color: #151c29ff; color: #fff; border: 1px solid #333;">
    </div>

    <div class="mb-3">
      <label for="adminRole" class="form-label" style="color:#ccc;">Role</label>
      <select class="form-select form-select-sm" id="adminRole" required
              style="background-color: #151c29ff; color: #fff; border: 1px solid #333;">
        <option value="Admin">Admin</option>
        <option value="Super Admin">Super Admin</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="adminStore" class="form-label" style="color:#ccc;">Store</label>
      <select class="form-select form-select-sm" id="adminStore" required
              style="background-color: #151c29ff; color: #fff; border: 1px solid #333;">
        <option value="New York Flagship">New York Flagship</option>
        <option value="Los Angeles">Los Angeles</option>
        <option value="Chicago">Chicago</option>
        <option value="Miami">Miami</option>
        <option value="Online Store">Online Store</option>
        <option value="All Locations">All Locations</option>
      </select>
    </div>
  </form>
</div>


      <!-- Footer -->
      <div class="modal-footer" style="border: none;">
        <button type="button" class="btn" data-bs-dismiss="modal" 
                style="background-color:#1a2035; color:white; border:1px solid #444;">Cancel</button>
        <button type="button" class="btn" id="saveAdminBtn" style="background-color:#ffc107; color:black;">Save</button>
      </div>

    </div>
  </div>
</div>
</div>

    <!-- Horizontal line -->
    <hr class="border-light">
            <!-- Table -->
            <div class="table-responsive mt-3">
                <table class="table align-middle text-white mb-0" style="border-bottom: none;">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Store</th>
                            <th>Last Active</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Row 1 -->
                        <tr>
                            <td>
                                <div class="admin-info d-flex align-items-center">
                                    <!-- Purple avatar -->
                                    <div class="admin-avatar me-2" style="width:40px; height:40px; background:#6f42c1; color:#fff; display:flex; align-items:center; justify-content:center; border-radius:50%;">JD</div>
                                    <div>
                                        <div class="admin-name text-white">John Doe</div>
                                        <small class="text-secondary">john@luxurygems.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Admin</td>
                            <td>New York Flagship</td>
                            <td>2 hours ago</td>
                            <td>
                                <button class="btn btn-sm" style="color:#0d6efd; background:none; border:none;">Edit</button>
                                <button class="btn btn-sm" style="color:#dc3545; background:none; border:none;">Delete</button>
                            </td>
                        </tr>

                        <!-- Row 2 -->
                        <tr>
                            <td>
                                <div class="admin-info d-flex align-items-center">
                                    <div class="admin-avatar me-2" style="width:40px; height:40px; background:green; color:#fff; display:flex; align-items:center; justify-content:center; border-radius:50%;">AS</div>
                                    <div>
                                        <div class="admin-name text-white">Amanda Smith</div>
                                        <small class="text-secondary">amanda@luxurygems.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Admin</td>
                            <td>Los Angeles</td>
                            <td>1 day ago</td>
                            <td>
                                <button class="btn btn-sm" style="color:#0d6efd; background:none; border:none;">Edit</button>
                                <button class="btn btn-sm" style="color:#dc3545; background:none; border:none;">Delete</button>
                            </td>
                        </tr>

                        <!-- Row 3 -->
                        <tr>
                            <td>
                                <div class="admin-info d-flex align-items-center">
                                    <div class="admin-avatar me-2" style="width:40px; height:40px; background:blue; color:#fff; display:flex; align-items:center; justify-content:center; border-radius:50%;">RW</div>
                                    <div>
                                        <div class="admin-name text-white">Robert Wilson</div>
                                        <small class="text-secondary">robert@luxurygems.com</small>
                                    </div>
                                </div>
                            </td>
                            <td>Super Admin</td>
                            <td>All Locations</td>
                            <td>Just now</td>
                            <td>
                                <button class="btn btn-sm" style="color:#0d6efd; background:none; border:none;">Edit</button>
                                <button class="btn btn-sm" style="color:#dc3545; background:none; border:none;">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                <div class="footer-text" style="color: #333;">Showing 3 of 3 admins</div>
                <nav>
                    <ul class="pagination mb-0">
                        <li class="page-item active"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
        
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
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

    const ctx = document.getElementById('revenueChart').getContext('2d');

    const chartData = {
        monthly: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'], values: [1200, 1500, 1100, 1800, 2000] },
        quarterly: { labels: ['Q1', 'Q2', 'Q3', 'Q4'], values: [3800, 4500, 4000, 5200] },
        yearly: { labels: ['2021', '2022', '2023', '2024'], values: [15000, 18000, 20000, 22000] }
    };

    let currentPeriod = 'monthly';

    const revenueChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData[currentPeriod].labels,
            datasets: [{
                label: 'Revenue ($)',
                data: chartData[currentPeriod].values,
                backgroundColor: 'rgba(107, 41, 109, 0.8)',
                borderColor: 'rgba(107, 41, 109, 0.8)',
                borderWidth: 1,
                borderRadius: 6,
                hoverBackgroundColor: 'rgba(107, 41, 109, 0.8)'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false }, tooltip: { enabled: true } },
            scales: { y: { beginAtZero: true } }
        }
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
</script>
</body>
</html>