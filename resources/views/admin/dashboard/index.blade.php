<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - Admin Dashboard</title>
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

        /* Stat Cards row spacing */
        .row {
            margin: 0 -10px;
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

        /* Table text color for tbody */
        .table-dark tbody tr td {
            color: #545454ff;
        }

        /* Keep price in green if needed */
        .table-dark tbody tr td.text-success {
            color: #28a745;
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

        /* Different card colors */
        .stat-card-1 .stat-icon {
            background-color: #007bff;
            color: #fff;
        }
        .stat-card-2 .stat-icon {
            background-color: #6f42c1;
            color: #fff;
        }
        .stat-card-3 .stat-icon {
            background-color: #28a745;
            color: #fff;
        }
        .stat-card-4 .stat-icon {
            background-color: #8b4513;
            color: #f1c40f;
        }

        /* Event Items */
        .event-item { 
            border-radius:8px; 
            padding:12px; 
            color:#fff; 
            margin-bottom:10px; 
            background-color: var(--event-bg);
        }
        .view-calendar-btn { 
            text-decoration:none; 
            display:block; 
            text-align:center; 
            padding:8px 0; 
            border-radius:8px; 
            font-weight:600; 
            color: var(--accent);
        }

        /* Custom table styles */
        .table {
            color: var(--text-color);
            border-color: #000;
            font-size: 0.9rem;
        }
        .table thead th {
            border-bottom: 2px solid var(--card-border);
            color: var(--table-header);
            font-weight: 600;
            font-size: 0.95rem;
        }
        .table tbody tr {
            transition: background-color 0.2s;
        }
        .table tbody tr:hover { background-color: #1a1a1a; }

        .table-dark {
            --bs-table-color: #fff;
            --bs-table-bg: #000;
            --bs-table-border-color: #373b3e;
            --bs-table-striped-bg: #2c3034;
            --bs-table-striped-color: #fff;
            --bs-table-active-bg: #373b3e;
            --bs-table-active-color: #fff;
            --bs-table-hover-bg: #323539;
            --bs-table-hover-color: #fff;
            color: var(--bs-table-color);
            border-color: var(--bs-table-border-color);
        }
        
        /* Alert Items - Updated for low stock alerts */
        .alert-item {
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 8px;
            display: flex;
            gap: 10px;
            align-items: center;
            background-color: #121212;
            border-left: 3px solid #d57979ff;
            transition: all 0.3s ease;
        }
        .alert-item:hover {
            background-color: #1a1a1a;
        }
        .alert-icon {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background-color: rgba(213, 121, 121, 0.15);
        }
        .alert-icon i {
            color: #971616ff;
            font-size: 1.2rem;
        }
        .alert-title {
            font-weight: 600;
            color: #fff;
            font-size: 0.95rem;
            margin-bottom: 2px;
        }
        .alert-desc {
            font-size: 0.85rem;
            color: #aaa;
        }
        
        /* Low stock alerts header */
        .low-stock-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #2a2a2a;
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
        
        /* Card header styling */
        .card-header {
            padding: 15px;
            border-bottom: 1px solid #2a2a2a;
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
                <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-house me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/admin/customers#"><i class="bi bi-person me-2"></i>Accounts</a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/admin/inventory"><i class="bi bi-box me-2"></i>Inventory</a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/admin/sales?#"><i class="bi bi-cart me-2"></i>Sales</a></li>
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
        <h4 class="mb-0 text-white">Admin Dashboard</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <!-- Search Box -->
        <form class="d-flex w-100 w-md-auto">
            <input type="text" class="form-control form-control-sm text-white border-0" 
                   placeholder="Search" 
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
                    <div class="card-body">
                        <i class="bi bi-people-fill stat-icon"></i>
                        <div>
                            <div class="stat-label">Total Customers</div>
                            <div class="stat-value">1,247</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-2 h-100">
                    <div class="card-body">
                        <i class="bi bi-box-seam stat-icon"></i>
                        <div>
                            <div class="stat-label">Inventory Items</div>
                            <div class="stat-value">842</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-3 h-100">
                    <div class="card-body">
                        <i class="bi bi-cart-fill stat-icon"></i>
                        <div>
                            <div class="stat-label">Monthly Sales</div>
                            <div class="stat-value" id="monthlySales">$58,492</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-4 h-100">
                    <div class="card-body">
                        <i class="bi bi-graph-up-arrow stat-icon"></i>
                        <div>
                            <div class="stat-label">Growth</div>
                            <div class="stat-value">+12.5%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lower Row -->
        <div class="row">
            <!-- Recent Sales Card -->
            <div class="col-lg-8">
                <div class="card h-100" style="background-color:#000; border:1px solid #2a2a2a;">
                    <div class="card-header d-flex justify-content-between align-items-center" 
                         style="border-bottom:1px solid #2a2a2a; padding: 20px 15px;">
                        <h6 class="card-title m-0 text-white">Recent Sales</h6>
                        <a href="#" class="text-warning small text-decoration-none">View All</a>
                    </div>

                    <div class="card-body pt-3">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th style="background-color:#000; color:#545454ff;">Item</th>
                                        <th style="background-color:#000; color:#545454ff;">Customer</th>
                                        <th style="background-color:#000; color:#545454ff;">Date</th>
                                        <th class="text-end" style="background-color:#000; color:#545454ff;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="table-dark">
                                        <td>Diamond Engagement Ring</td>
                                        <td style="color: #545454ff;">Emma Johnson</td>
                                        <td style="color: #545454ff;">2023-05-01</td>
                                        <td class="text-end text-success">$2,499</td>
                                    </tr>
                                    <tr class="table-dark">
                                        <td>Gold Chain Necklace</td>
                                        <td style="color: #545454ff;">Michael Smith</td>
                                        <td style="color: #545454ff;">2023-04-30</td>
                                        <td class="text-end text-success">$899</td>
                                    </tr>
                                    <tr class="table-dark">
                                        <td>Sapphire Earrings</td>
                                        <td style="color: #545454ff;">Sophia Williams</td>
                                        <td style="color: #545454ff;">2023-04-29</td>
                                        <td class="text-end text-success">$1,250</td>
                                    </tr>
                                    <tr class="table-dark">
                                        <td>Pearl Bracelet</td>
                                        <td style="color: #545454ff;">James Brown</td>
                                        <td style="color: #545454ff;">2023-04-28</td>
                                        <td class="text-end text-success">$650</td>
                                    </tr>
                                    <tr class="table-dark">
                                        <td>Silver Watch</td>
                                        <td style="color: #545454ff;">Olivia Davis</td>
                                        <td style="color: #545454ff;">2023-04-27</td>
                                        <td class="text-end text-success">$1,100</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Alerts & Events -->
            <div class="col-lg-4">
                <!-- Low Stock Alerts -->
                <div class="card mb-4" style="background-color:#000; border:1px solid #2a2a2a;">
                    <div class="card-header">
                        <h6 class="card-title m-0 text-white">Low Stock Alerts</h6>
                    </div>
                    <div class="card-body p-3">
                        <!-- Alert Item 1 -->
                        <div class="alert-item">
                            <div class="alert-icon">
                                <i class="bi bi-exclamation-lg"></i>
                            </div>
                            <div class="alert-info">
                                <div class="alert-title">Diamond Studs 1ct</div>
                                <div class="alert-desc">Quantity: 2 / 5</div>
                            </div>
                        </div>

                        <!-- Alert Item 2 -->
                        <div class="alert-item">
                            <div class="alert-icon">
                                <i class="bi bi-exclamation-lg"></i>
                            </div>
                            <div class="alert-info">
                                <div class="alert-title">18K Gold Chain 20"</div>
                                <div class="alert-desc">Quantity: 3 / 5</div>
                            </div>
                        </div>

                        <!-- Alert Item 3 -->
                        <div class="alert-item">
                            <div class="alert-icon">
                                <i class="bi bi-exclamation-lg"></i>
                            </div>
                            <div class="alert-info">
                                <div class="alert-title">Emerald Pendant</div>
                                <div class="alert-desc">Quantity: 1 / 3</div>
                            </div>
                        </div>

                        <a href="#" class="view-all-link">View All Inventory</a>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="card" style="background-color:#000; border:1px solid #2a2a2a;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="card-title m-0 text-white">Upcoming Events</h6>
                        <i class="bi bi-calendar-event fs-5 text-white"></i>
                    </div>
                    <div class="card-body p-3">
                        <div class="mb-3 event-item bg-primary text-white p-2 rounded">
                            <div class="event-date fw-bold">May 15, 2023 - 9:00 AM</div>
                            <div class="event-title fw-semibold">Inventory Audit</div>
                        </div>
                        <div class="mb-3 event-item bg-info text-white p-2 rounded">
                            <div class="event-date fw-bold">May 20, 2023 - 10:00 AM</div>
                            <div class="event-title fw-semibold">New Collection Launch</div>
                        </div>
                        <div class="mb-3 event-item bg-secondary text-white p-2 rounded">
                            <div class="event-date fw-bold">May 22, 2023 - 2:00 PM</div>
                            <div class="event-title fw-semibold">Staff Meeting</div>
                        </div>
                        <a href="#" class="view-all-link">View Calendar</a>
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
</script>
</body>
</html>