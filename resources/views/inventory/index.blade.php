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
            padding: 0 25px;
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
            padding: 25px;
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
            border: 1px solid var(--card-border);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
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
            color: var(--table-header);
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
            padding: 20px;
        }
        .inventory-title {
            font-weight: 700;
            font-size: 1.75rem;
            margin-bottom: 5px;
        }
        .inventory-subtitle {
            color: #aaa;
            font-size: 1rem;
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
        .stock-low {
            color: #ff6b6b;
            font-weight: 600;
        }
        .stock-medium {
            color: #ffd166;
            font-weight: 600;
        }
        .stock-high {
            color: #06d6a0;
            font-weight: 600;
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

        /* Responsive adjustments */
        @media (max-width: 768px) {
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
                padding: 0 15px;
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
        }

        @media (min-width: 769px) {
            .d-mobile-none {
                display: block !important;
            }
            .d-mobile-flex {
                display: none !important;
            }
        }

        @media (max-width: 576px) {
            .card-body { padding: 1rem; }
            .page-title { font-size: 1.4rem; }
        }

        /* Notification Badge */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Gem Icons */
        .gem-icon {
            color: #f1c40f;
            text-shadow: 0 0 5px rgba(241, 196, 15, 0.5);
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
                <li class="nav-item"><a class="nav-link" href="http://127.0.0.1:8000/admin/dashboard#"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-people me-2"></i>Accounts</a></li>
                <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-boxes me-2"></i>Inventory</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-graph-up me-2"></i>Sales</a></li>
            </ul>
        </div>
    </div>
    <div class="px-0 mb-0.5 mt-auto">
        <div class="sidebar-divider my-2"></div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-secondary fw-semibold" href="#">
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
   <input type="text" class="form-control form-control-sm bg-dark border-0 text-white" 
          value="Search" style="min-width: 150px;">
</form>
        
     

        <!-- Notification Icon -->
        <div class="topbar-icon position-relative">
            <i class="bi bi-bell fs-5 text-white"></i>
            <span class="notification-badge">3</span>
        </div>

        <!-- User Dropdown -->
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="d-flex justify-content-center align-items-center rounded-circle" 
                     style="width:35px; height:35px; background-color:#0d1117; color: #ffc107; margin-right:8px;">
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
        <div class="inventory-header rounded">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="inventory-title text-white">Inventory Items</h1>
                    <p class="inventory-subtitle">Manage your jewelry stock</p>
                </div>
                <button class="btn btn-warning d-flex align-items-center">
                    <i class="bi bi-plus-lg me-1"></i> New Item
                </button>
            </div>
            
            <!-- Search Bar -->
            <div class="search-container mt-4">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control form-control-lg" placeholder="Search inventory...">
            </div>
        </div>
        
        <!-- Categories Header -->
        <h5 class="categories-header">All Categories</h5>
        
        <!-- Inventory Table -->
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Item</th>
                                <th>Category</th>
                                <th>Stock</th>
                                <th>Price</th>
                                <th>Register</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>DR-0015</td>
                                <td>Diamond Ring 1ct</td>
                                <td>Rings</td>
                                <td class="stock-high">8</td>
                                <td>$2,499</td>
                                <td>Diamond Suppliers Inc.</td>
                                <td class="text-end">
                                    <button class="action-btn"><i class="bi bi-pencil"></i></button>
                                    <button class="action-btn"><i class="bi bi-trash"></i></button>
                                    <button class="action-btn"><i class="bi bi-three-dots-vertical"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>GN-0034</td>
                                <td>Gold Necklace 18"</td>
                                <td>Necklaces</td>
                                <td class="stock-high">12</td>
                                <td>$869</td>
                                <td>Gold & Silver Co.</td>
                                <td class="text-end">
                                    <button class="action-btn"><i class="bi bi-pencil"></i></button>
                                    <button class="action-btn"><i class="bi bi-trash"></i></button>
                                    <button class="action-btn"><i class="bi bi-three-dots-vertical"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>SE-0342</td>
                                <td>Sapphire Earrings</td>
                                <td>Earrings</td>
                                <td class="stock-medium">5</td>
                                <td>$1,250</td>
                                <td>Gem Traders Ltd.</td>
                                <td class="text-end">
                                    <button class="action-btn"><i class="bi bi-pencil"></i></button>
                                    <button class="action-btn"><i class="bi bi-trash"></i></button>
                                    <button class="action-btn"><i class="bi bi-three-dots-vertical"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>PB-0456</td>
                                <td>Pearl Bracelet</td>
                                <td>Bracelets</td>
                                <td class="stock-low">3</td>
                                <td>$860</td>
                                <td>Ocean Gems Inc.</td>
                                <td class="text-end">
                                    <button class="action-btn"><i class="bi bi-pencil"></i></button>
                                    <button class="action-btn"><i class="bi bi-trash"></i></button>
                                    <button class="action-btn"><i class="bi bi-three-dots-vertical"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>SW-0507</td>
                                <td>Silver Watch</td>
                                <td>Watches</td>
                                <td class="stock-high">7</td>
                                <td>$1,000</td>
                                <td>Timepiece Masters</td>
                                <td class="text-end">
                                    <button class="action-btn"><i class="bi bi-pencil"></i></button>
                                    <button class="action-btn"><i class="bi bi-trash"></i></button>
                                    <button class="action-btn"><i class="bi bi-three-dots-vertical"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>RP-0670</td>
                                <td>Ruby Pendant</td>
                                <td>Pendants</td>
                                <td class="stock-low">2</td>
                                <td>$1,800</td>
                                <td>Gem Traders Ltd.</td>
                                <td class="text-end">
                                    <button class="action-btn"><i class="bi bi-pencil"></i></button>
                                    <button class="action-btn"><i class="bi bi-trash"></i></button>
                                    <button class="action-btn"><i class="bi bi-three-dots-vertical"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>EB-0799</td>
                                <td>Emerald Bracelet</td>
                                <td>Bracelets</td>
                                <td class="stock-low">1</td>
                                <td>$2,200</td>
                                <td>Gem Traders Ltd.</td>
                                <td class="text-end">
                                    <button class="action-btn"><i class="bi bi-pencil"></i></button>
                                    <button class="action-btn"><i class="bi bi-trash"></i></button>
                                    <button class="action-btn"><i class="bi bi-three-dots-vertical"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="items-count">Showing 7 of 7 items</p>
            </div>
        </div>
    </div>
</main>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
<script>
// Theme toggle functionality
const themeSwitch = document.getElementById('themeSwitch');

// Check for saved theme preference or respect OS setting
const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
const currentTheme = localStorage.getItem('theme');

if (currentTheme === 'light') {
    document.body.classList.add('light-theme');
    themeSwitch.checked = false;
} else if (currentTheme === 'dark') {
    themeSwitch.checked = true;
}

// Listen for toggle switch
themeSwitch.addEventListener('change', function() {
    if (this.checked) {
        // Switch to dark mode
        document.body.classList.remove('light-theme');
        localStorage.setItem('theme', 'dark');
    } else {
        // Switch to light mode
        document.body.classList.add('light-theme');
        localStorage.setItem('theme', 'light');
    }
});

// Toggle sidebar on mobile
document.getElementById('sidebarToggle').addEventListener('click', function() {
    document.querySelector('.sidebar').classList.toggle('active');
    document.querySelector('.main-content').classList.toggle('active');
    document.querySelector('.topbar').classList.toggle('active');
});

// Stock indicators
document.querySelectorAll('.table tbody tr').forEach(row => {
    const stockCell = row.querySelector('td:nth-child(4)');
    const stockValue = parseInt(stockCell.textContent);
    
    if (stockValue <= 2) {
        stockCell.classList.add('stock-low');
    } else if (stockValue <= 5) {
        stockCell.classList.add('stock-medium');
    } else {
        stockCell.classList.add('stock-high');
    }
});
</script>
</body>
</html>