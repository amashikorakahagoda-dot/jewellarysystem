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
    
    /* Light Mode Variables */
    --bg-light: #f8f9fa;
    --text-light: #212529;
    --card-bg-light: #ffffff;
    --card-border-light: #dee2e6;
    --sidebar-bg-light: #343a40;
    --topbar-bg-light: #495057;
    --table-header-light: #6c757d;
    --alert-bg-light: #f8f9fa;
    --event-bg-light: #e9ecef;
    
    /* Dark Mode Variables */
    --bg-dark: #0d1117;
    --text-dark: #e6e6e6;
    --card-bg-dark: #000;
    --card-border-dark: #2a2a2a;
    --sidebar-bg-dark: #000;
    --topbar-bg-dark: #121212;
    --table-header-dark: #f1c40f;
    --alert-bg-dark: #1a1a1a;
    --event-bg-dark: #1a1a1a;
    
    /* Current Theme Variables - Default to Dark */
    --body-bg: var(--bg-dark);
    --text-color: var(--text-dark);
    --card-bg: var(--card-bg-dark);
    --card-border: var(--card-border-dark);
    --sidebar-bg: var(--sidebar-bg-dark);
    --topbar-bg: var(--topbar-bg-dark);
    --table-header: var(--table-header-dark);
    --alert-bg: var(--alert-bg-dark);
    --event-bg: var(--event-bg-dark);
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: var(--body-bg);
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
.sidebar-header {
    padding: 0 20px 20px;
    border-bottom: 1px solid #333;
    margin-bottom: 15px;
}
.sidebar-header h5 { color:#fff; }
.sidebar-header small { color: var(--accent); }
.sidebar-menu { padding: 0 15px; }
.sidebar-menu .nav-link {
    color: #fff;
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
    background-color: rgba(255, 255, 255, 0.1);
    border-left: 3px solid var(--accent);
}
.sidebar-menu .nav-link i { margin-right: 12px; font-size: 1.1rem; width: 24px; text-align: center; }
.sidebar-divider { border-top: 2px solid #333; margin: 15px 0; padding:0px; }
.sidebar-logout .nav-link { color: #6c757d; transition: all 0.3s; }
.sidebar-logout .nav-link:hover { color: #adb5bd; background-color: rgba(255, 255, 255, 0.05); }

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
    padding-top: var(--topbar-height);
    min-height: 100vh;
    padding: 20px;
    transition: all 0.3s ease;
}
.page-title { 
    color: var(--text-color);
    font-weight: 600; 
    margin-bottom: 20px; 
    padding-bottom: 12px; 
    border-bottom: 1px solid rgba(0,0,0,0.1);
}

/* Cards */
.card {
    background-color: var(--card-bg);
    border: 1px solid var(--card-border);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    border-radius: 10px;
    overflow: hidden;
    transition: all 0.3s ease;
}

/* Stat Cards */
.stat-card { transition: transform 0.3s; }
.stat-card:hover { transform: translateY(-5px); }
.stat-card .card-body {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 18px;
}
.stat-label { font-size: 0.85rem; color: #aaa; margin-bottom: 5px; }
.stat-value { font-size: 1.6rem; font-weight: 700; color: var(--text-color); }
.stat-icon {
    font-size: 1.4rem;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px; height: 45px;
    border-radius: 50%;
}
.stat-card-1 .stat-icon { background-color: #007bff; color: #fff; }
.stat-card-2 .stat-icon { background-color: #6f42c1; color: #fff; }
.stat-card-3 .stat-icon { background-color: #28a745; color: #fff; }
.stat-card-4 .stat-icon { background-color: #8b4513; color: #f1c40f; }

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

/* Modal styles */
.modal-content {
    background-color: var(--card-bg);
    border: 1px solid var(--card-border);
    color: var(--text-color);
}
.modal-header {
    border-bottom: 1px solid var(--card-border);
}
.modal-footer {
    border-top: 1px solid var(--card-border);
}
.form-control, .form-select {
    background-color: var(--alert-bg);
    border: 1px solid var(--card-border);
    color: var(--text-color);
}
.form-control:focus, .form-select:focus {
    background-color: var(--alert-bg);
    border-color: var(--accent);
    color: var(--text-color);
    box-shadow: 0 0 0 0.25rem rgba(241, 196, 15, 0.25);
}
.btn-warning {
    background-color: var(--accent);
    border-color: var(--accent);
    color: #000;
    font-weight: 600;
}
.btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
}

/* Alert Items */
.alert-item {
    margin-bottom: 10px;
    padding: 10px;
    border-radius: 8px;
    display: flex;
    gap: 10px;
    align-items: center;
    background-color: var(--alert-bg);
}
.alert-icon {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.alert-title {
    font-weight: 600;
    color: var(--text-color);
    font-size: 0.95rem;
}
.alert-desc {
    font-size: 0.85rem;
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

/* Responsive adjustments */
@media (max-width: 768px) {
    :root {
        --sidebar-width: 80%;
    }
    
    .sidebar {
        transform: translateX(-100%);
    }
    .sidebar.active {
        transform: translateX(0);
    }
    .topbar, .main-content {
        left: 0;
    }
    .topbar.active, .main-content.active {
        left: var(--sidebar-width);
    }
    .topbar {
        padding: 0 12px;
    }
    .topbar input {
        width: 150px;
    }
    .d-mobile-none {
        display: none !important;
    }
    .d-mobile-flex {
        display: flex !important;
    }
    
    /* Mobile-specific adjustments */
    .main-content {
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
    .page-title {
        font-size: 1.4rem;
        margin-bottom: 15px;
    }
    .card-header h6 {
        font-size: 0.95rem;
    }
    .alert-title, .alert-desc {
        font-size: 0.85rem;
    }
    .event-date, .event-title {
        font-size: 0.9rem;
    }
    .table {
        font-size: 0.85rem;
    }
    .table thead th {
        font-size: 0.9rem;
    }
}

@media (min-width: 769px) {
    .d-mobile-none {
        display: block !important;
    }
    .d-mobile-flex {
        display: none !important;
    }
}

/* Mobile overlay for sidebar */
.sidebar-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0,0,0,0.5);
    z-index: 999;
}

@media (max-width: 768px) {
    .sidebar-overlay.active {
        display: block;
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
                    <small>Admin Panel</small>
                </div>
            </div>
        </div>

        <div class="sidebar-menu px-2">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-people me-2"></i>Accounts</a></li>
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/admin/inventory#"><i class="bi bi-boxes me-2"></i>Inventory</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-graph-up me-2"></i>Sales</a></li>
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

<!-- Mobile overlay for sidebar -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-3 px-lg-4">
    <div class="d-flex align-items-center">
        <!-- Sidebar toggle for mobile -->
        <button class="btn btn-dark d-lg-none me-2" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <h4 class="mb-0 text-white d-none d-lg-block">Admin Dashboard</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
       
<!-- Search Box with pre-filled text -->
<form class="d-flex w-100 w-md-auto d-mobile-none">
   <input type="text" class="form-control form-control-sm bg-dark border-0 text-white" 
          value="Search" style="min-width: 150px;">
</form>




        <!-- Notification Icon -->
        <div class="topbar-icon position-relative"><i class="bi bi-bell fs-5 text-white"></i></div>

        <!-- User Dropdown -->
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                <!-- Icon with colored circle background -->
                <div class="d-flex justify-content-center align-items-center rounded-circle" 
                     style="width:35px; height:35px; background-color:#0d1117; color: #ffc107; margin-right:8px;">
                    <i class="bi bi-person-fill" style="font-size:20px;"></i>
                </div>
                <!-- Name and role stacked vertically -->
                <div class="d-none d-md-flex flex-column">
                    <span>Mihin Ariyasingha</span>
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="page-title">Dashboard</h2>
            <button class="btn btn-warning d-mobile-flex align-items-center">
                <i class="bi bi-plus-lg me-1"></i> New Sale
            </button>
        </div>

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
                    <!-- Card Header -->
                    <div class="card-header d-flex justify-content-between align-items-center" style="border-bottom:1px solid #2a2a2a;">
                        <h6 class="card-title m-0 text-white">Recent Sales</h6>
                        <a href="#" class="text-warning small text-decoration-none">View All</a>
                    </div>

                    <!-- Table Body -->
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                       <th style="background-color:#000; color:#6c757d;">Item</th>
                                     <th style="background-color:#000; color:#6c757d;">Customer</th>
                                     <th style="background-color:#000; color:#6c757d;">Date</th>
                                     <th class="text-end" style="background-color:#000; color:#6c757d;">Amount</th>
                                    </tr>
                                </thead>
                               <tbody>
                                    <tr class="table-dark">
                                        <td>Diamond Engagement Ring</td>
                                        <td>Emma Johnson</td>
                                        <td>2023-05-01</td>
                                        <td class="text-end text-success">$2,499</td>
                                    </tr>
                                    <tr class="table-dark">
                                        <td>Gold Chain Necklace</td>
                                        <td>Michael Smith</td>
                                        <td>2023-04-30</td>
                                        <td class="text-end text-success">$899</td>
                                    </tr>
                                    <tr class="table-dark">
                                        <td>Sapphire Earrings</td>
                                        <td>Sophia Williams</td>
                                        <td>2023-04-29</td>
                                        <td class="text-end text-success">$1,250</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerts & Events -->
            <div class="col-lg-4">
                <!-- Low Stock Alerts -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="card-title m-0 text-white">Low Stock Alerts</h6>
                    </div>
                        <hr class="my-0 border-secondary padding:5px;">
                    <div class="card-body p-3">
                        <!-- Alert Items -->
                        <div class="alert-item">
                            <div class="alert-icon bg-danger text-white">
                                <i class="bi bi-exclamation-lg"></i>
                            </div>
                            <div class="alert-info">
                                <div class="alert-title">Diamond Studs 1ct</div>
                                <div class="alert-desc text-danger">Quantity: 2 / 5</div>
                            </div>
                        </div>
                        <div class="alert-item">
                            <div class="alert-icon bg-warning text-dark">
                                <i class="bi bi-exclamation-lg"></i>
                            </div>
                            <div class="alert-info">
                                <div class="alert-title">18K Gold Chain 20"</div>
                                <div class="alert-desc text-warning">Quantity: 3 / 5</div>
                            </div>
                        </div>
                        <div class="alert-item">
                            <div class="alert-icon bg-danger text-white">
                                <i class="bi bi-exclamation-lg"></i>
                            </div>
                            <div class="alert-info">
                                <div class="alert-title">Emerald Pendant</div>
                                <div class="alert-desc text-danger">Quantity: 1 / 3</div>
                            </div>
                        </div>
                        <a href="#" class="d-block text-center text-warning fw-bold mt-3">
                            View All Inventory
                        </a>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="card-title m-0 text-white">Upcoming Events</h6>
                        <i class="bi bi-calendar-event fs-5 text-white"></i>
                    </div>
                      <hr class="my-0 border-secondary padding:5px;">
                    <div class="card-body p-3">
                        <div class="mb-3 event-item bg-primary text-white">
                            <div class="event-date fw-bold">May 15, 2023 - 9:00 AM</div>
                            <div class="event-title fw-semibold">Inventory Audit</div>
                        </div>
                        <div class="mb-3 event-item bg-info text-white">
                            <div class="event-date fw-bold">May 20, 2023 - 10:00 AM</div>
                            <div class="event-title fw-semibold">New Collection Launch</div>
                        </div>
                        <div class="mb-3 event-item bg-secondary text-white">
                            <div class="event-date fw-bold">May 22, 2023 - 2:00 PM</div>
                            <div class="event-title fw-semibold">Staff Meeting</div>
                        </div>

                        <!-- View Calendar Button -->
                        <a href="#" class="view-calendar-btn">
                            View Calendar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
<script>
// Theme toggle functionality
const themeSwitch = document.getElementById('themeSwitch');
const themeLabel = document.getElementById('themeLabel');

// Check for saved theme preference or respect OS setting
const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
const currentTheme = localStorage.getItem('theme');

if (currentTheme === 'light') {
    document.body.classList.add('light-theme');
    themeSwitch.checked = false;
    themeLabel.textContent = 'Light Mode';
} else if (currentTheme === 'dark') {
    themeSwitch.checked = true;
    themeLabel.textContent = 'Dark Mode';
}

// Listen for toggle switch
themeSwitch.addEventListener('change', function() {
    if (this.checked) {
        // Switch to dark mode
        document.body.classList.remove('light-theme');
        localStorage.setItem('theme', 'dark');
        themeLabel.textContent = 'Dark Mode';
        applyTheme('dark');
    } else {
        // Switch to light mode
        document.body.classList.add('light-theme');
        localStorage.setItem('theme', 'light');
        themeLabel.textContent = 'Light Mode';
        applyTheme('light');
    }
});

// Apply theme variables
function applyTheme(theme) {
    if (theme === 'light') {
        document.documentElement.style.setProperty('--body-bg', 'var(--bg-light)');
        document.documentElement.style.setProperty('--text-color', 'var(--text-light)');
        document.documentElement.style.setProperty('--card-bg', 'var(--card-bg-light)');
        document.documentElement.style.setProperty('--card-border', 'var(--card-border-light)');
        document.documentElement.style.setProperty('--sidebar-bg', 'var(--sidebar-bg-light)');
        document.documentElement.style.setProperty('--topbar-bg', 'var(--topbar-bg-light)');
        document.documentElement.style.setProperty('--table-header', 'var(--table-header-light)');
        document.documentElement.style.setProperty('--alert-bg', 'var(--alert-bg-light)');
        document.documentElement.style.setProperty('--event-bg', 'var(--event-bg-light)');
    } else {
        document.documentElement.style.setProperty('--body-bg', 'var(--bg-dark)');
        document.documentElement.style.setProperty('--text-color', 'var(--text-dark)');
        document.documentElement.style.setProperty('--card-bg', 'var(--card-bg-dark)');
        document.documentElement.style.setProperty('--card-border', 'var(--card-border-dark)');
        document.documentElement.style.setProperty('--sidebar-bg', 'var(--sidebar-bg-dark)');
        document.documentElement.style.setProperty('--topbar-bg', 'var(--topbar-bg-dark)');
        document.documentElement.style.setProperty('--table-header', 'var(--table-header-dark)');
        document.documentElement.style.setProperty('--alert-bg', 'var(--alert-bg-dark)');
        document.documentElement.style.setProperty('--event-bg', 'var(--event-bg-dark)');
    }
}

// Toggle sidebar on mobile
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar = document.querySelector('.sidebar');
const mainContent = document.querySelector('.main-content');
const topbar = document.querySelector('.topbar');
const sidebarOverlay = document.getElementById('sidebarOverlay');

sidebarToggle.addEventListener('click', function() {
    sidebar.classList.toggle('active');
    mainContent.classList.toggle('active');
    topbar.classList.toggle('active');
    sidebarOverlay.classList.toggle('active');
});

// Close sidebar when clicking outside on mobile
sidebarOverlay.addEventListener('click', function() {
    sidebar.classList.remove('active');
    mainContent.classList.remove('active');
    topbar.classList.remove('active');
    this.classList.remove('active');
});

// Add spin animation to refresh icon
const style = document.createElement('style');
style.textContent = `
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
.spin {
    animation: spin 1s linear;
}
`;
document.head.appendChild(style);
</script>
</body>
</html>