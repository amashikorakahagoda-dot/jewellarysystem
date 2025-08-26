<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - vendors Accounts management</title>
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

        /* Sidebar overlay for mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        /* Topbar */
        .topbar {
            height: var(--topbar-height);
            position: fixed;
            top: 0;
            right: 0;
             left: calc(var(--sidebar-width) + 0px);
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
         
        /* Normal button style */
.header-btn {
    background-color: transparent; /* no background */
    color: #545454ff; /* normal text color */
    border: none;
    border-bottom: 2px solid transparent; /* bottom line initially hidden */
    padding: 7px 15px;
    cursor: pointer;
    transition: color 0.3s, border-color 0.3s;
    font-size: 16px;
    width: auto; /* normal width */
}

.header-btn.active {
    color: #f1c40f; /* text turns yellow */
    border-bottom: 2px solid yellow; /* small line under text */
}

.header-btn:hover {
    color: #f1c40f;
    border-bottom: 2px solid yellow;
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
        
td.contact-info i {
  color: #424242ff !important; /* bright highlight color */
  margin-right: 5px;
}

/* Contact Info, Purchases, Last Purchase text color */
td.contact-info,
td:nth-child(3),  /* Purchases column */
td:nth-child(5)   /* Last Purchase column */
{
  color: #545454ff !important;
}

        /* Customer info */
.customer-info {
  display: flex;
  align-items: center;
  gap: 10px;
}

.customer-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background-color: #fff; /* white background */
  color: purple;          /* purple letters */
  display: flex;
  justify-content: center;
  align-items: center;
  font-weight: bold;
}

.customer-name {
  color: #fff; /* white text */
  font-weight: 500;
}

.customer-sub {
  color: #888; /* gray text */
  font-size: 0.85rem;
}

/* Contact info icons */
.contact-info i {
  margin-right: 5px;
}

td.spent {
  color: green;
  font-weight: 500;
}

/* Action buttons */
.action-btn {
  border: none;
  padding: 5px 8px;
  border-radius: 5px;
  cursor: pointer;
  color: #fff;
}

/* Icon-only action buttons */
.action-btn {
  background: none !important; /* remove background */
  border: none !important;     /* remove border */
  padding: 0 !important;       /* remove extra padding */
  cursor: pointer;
}

/* Edit icon → blue */
.action-edit i {
  color: #007bff !important; /* blue */
  font-size: 1.2rem;
}

/* Delete icon → red */
.action-delete i {
  color: #dc3545 !important; /* red */
  font-size: 1.2rem;
}


        
.footer-text {
  color: #545454ff !important;
}

        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: space-between; 
            color: #545454ff; 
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
     input::placeholder {
    color: #ffffff; /* really light / bright placeholder */
    opacity: 1;     /* make fully visible */
  }
 input::placeholder {
    color: #ffffff; 
    opacity: 1;     
  }

    .custom-input {
    color: #ccc; /* Light text color inside the input */
    background-color: #1a1a1a; /* Optional: dark background to contrast the light text */
    border: 1px solid #444; /* Optional: subtle border */
  }

  .custom-input::placeholder {
    color: #888; /* Lighter color for placeholder text */
    opacity: 1; /* Ensure placeholder color is applied consistently */
  }

.custom-input {
  background-color:  #1a2332;  
  color: #ffffff;              
  border: 1px solid #888888;  
  border-radius: 6px;
  font-size: 0.85rem;
  transition: 0.3s;
}

.custom-input:focus {
  outline: none;              
  border: 1px solid #888888;   
  box-shadow: none;           
}

/* Mobile optimizations for width & responsiveness */
@media (max-width: 768px) {
    /* Sidebar hidden by default */
    .sidebar {
        width: 0;
        overflow: hidden;
        transition: all 0.3s ease;
        transform: translateX(-100%);
    }
    .sidebar.active {
        width: 240px;
        overflow: visible;
        transform: translateX(0);
        position: fixed;
        z-index: 1001;
    }

    /* Show overlay when sidebar is active */
    .sidebar.active + .sidebar-overlay,
    .sidebar-overlay.active {
        display: block !important;
    }

    /* Topbar adjustments */
    .topbar {
        left: 0;
        display: none;
    }
    .mobile-topbar {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 10px 15px;
        background-color: #000;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1002;
        height: 60px;
    }

    /* Main content */
    .main-content {
        margin-left: 0;
        padding-top: 70px;
        padding-left: 10px;
        padding-right: 10px;
    }

    /* Inventory header buttons */
    .inventory-header {
        padding: 10px;
    }
    .inventory-header .header-btn {
        font-size: 0.85rem;
        padding: 5px 8px;
        white-space: nowrap;
        flex: 1 1 auto;
    }

    /* Mobile search bar */
    .mobile-search-bar {
        display: block !important;
        background: #000;
        padding: 8px 15px;
        margin-top: 60px;
    }
    .mobile-search-bar input {
        width: 100%;
        background-color: #1a1a1a;
        border: 1px solid #444;
        color: white;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.9rem;
    }
    .mobile-search-bar input::placeholder {
        color: #888;
    }

    /* Section controls responsive */
    .section-controls {
        flex-direction: column;
        gap: 10px !important;
        align-items: stretch !important;
    }
    .section-controls h5 {
        margin-bottom: 10px;
    }
    .controls-group {
        flex-direction: column;
        gap: 8px !important;
        width: 100%;
    }
    .controls-group > * {
        width: 100% !important;
        max-width: 100% !important;
    }
    .controls-group input {
        min-width: auto !important;
    }

    /* Table adjustments */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .table th, .table td {
        font-size: 0.8rem;
        padding: 0.4rem 0.3rem;
        white-space: nowrap;
    }
    
    /* Hide less important columns on small screens */
    .table th:nth-child(3), .table td:nth-child(3),
    .table th:nth-child(4), .table td:nth-child(4) {
        display: none;
    }
    
    /* Keep actions column visible and sticky */
    .table th:nth-child(6), .table td:nth-child(6) {
        position: sticky;
        right: 0;
        background-color: #000;
        min-width: 80px;
    }

    /* Customer info mobile */
    .customer-info {
        gap: 6px;
    }
    .customer-avatar {
        width: 35px;
        height: 35px;
    }
    .customer-name {
        font-size: 0.9rem;
    }
    .customer-sub {
        font-size: 0.75rem;
    }

    /* Action buttons mobile */
    .action-btn i {
        font-size: 1rem !important;
    }

    /* Pagination mobile */
    .pagination-container {
        flex-direction: column;
        align-items: center;
        gap: 10px;
        text-align: center;
    }
    .pagination-container p {
        order: 2;
        font-size: 0.85rem;
    }
    .pagination {
        order: 1;
        flex-wrap: wrap;
        justify-content: center;
    }
    .pagination .page-link {
        padding: 0.3rem 0.6rem;
        font-size: 0.85rem;
    }

    /* Modal mobile */
    .modal-dialog {
        max-width: 95%;
        margin: 1rem auto;
    }
    .modal-content {
        border-radius: 8px;
    }
    .modal-body {
        padding: 15px;
    }
    .modal-footer {
        padding: 10px 15px;
        gap: 8px;
    }
    .modal-footer .btn {
        font-size: 0.85rem;
        padding: 8px 16px;
    }

    /* Form inputs mobile */
    .custom-input {
        font-size: 0.9rem;
        padding: 8px 10px;
    }

    /* Footer text */
    .footer-text {
        font-size: 0.8rem;
    }
}

/* Extra small devices (phones, less than 576px) */
@media (max-width: 575.98px) {
    .mobile-topbar h5 {
        font-size: 1rem;
    }
    
    .inventory-header .header-btn {
        font-size: 0.75rem;
        padding: 4px 6px;
    }
    
    .table th, .table td {
        font-size: 0.75rem;
        padding: 0.3rem 0.25rem;
    }
    
    .customer-avatar {
        width: 30px;
        height: 30px;
    }
    .customer-name {
        font-size: 0.8rem;
    }
    .customer-sub {
        font-size: 0.7rem;
    }
    
    .pagination .page-link {
        padding: 0.25rem 0.4rem;
        font-size: 0.75rem;
    }
}

/* Landscape phone optimization */
@media (max-width: 768px) and (orientation: landscape) {
    .main-content {
        padding-top: 65px;
    }
    .mobile-search-bar {
        margin-top: 55px;
        padding: 5px 15px;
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
                <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-person"></i><span>Accounts</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-box"></i><span>Inventory </span></a></li>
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

<!-- Mobile Topbar -->
<div class="mobile-topbar d-flex align-items-center justify-content-between px-3 d-md-none">
    <button id="mobileSidebarToggle" class="btn btn-sm" style="background:none; color:white;">
        <i class="bi bi-list fs-3"></i>
    </button>
    <h5 class="mb-0 text-white">Accounts</h5>
    <div></div>
</div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4 d-none d-md-flex" id="topbar">
    <div class="d-flex align-items-center">
        <h4 class="mb-0 text-white">Accounts Management(Super Admin)</h4>
    </div>
    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <!-- Search Box -->
        <form class="d-flex w-100 w-md-auto">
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

<!-- Mobile Search Bar -->
<div class="mobile-search-bar d-block d-md-none" style="background:#000;">
    <input type="text" class="form-control form-control-sm" placeholder="Search vendors..." style="background-color:#1a1a1a; border:1px solid #444; color: white;">
</div>

<!-- Main Content -->
<main class="main-content">
    <div class="container-fluid">
<!-- Inventory Header -->
<div class="inventory-header rounded" style="background-color: #000; color: #fff;">
    <div class="d-flex justify-content-start align-items-center flex-wrap gap-3">

        <!-- Customers Button -->
          <a href="http://127.0.0.1:8000/superadmin/accounts">
        <button class="header-btn">
              <i class="bi bi-person-fill"></i> Customers
        </button>
        </a>

        <!-- Vendors Button -->
        <button class="header-btn active">
            <i class="bi bi-building me-1"></i> Vendors
        </button>

        <!-- Staff Button -->
        <a href="http://127.0.0.1:8000/superadmin/staff#">
            <button class="header-btn">
                <i class="bi bi-people me-1"></i> Staff
            </button>
        </a>
    </div>
    
    <!-- Horizontal Line Divider -->
    <div style="border-top: 1px solid #444; padding: 3px 10px;"></div>

    <!-- Customer Accounts Section -->
    <div class="section-controls d-flex justify-content-between align-items-center gap-3 mt-4" style="max-width: 100%;">
        <!-- Section Title -->
        <h5 class="text-white mb-0">Vendor Accounts</h5>

        <div class="controls-group d-flex align-items-center" style="gap: 5px;">
            <!-- Search Bar -->
            <div style="position: relative; width: 200px; padding: 2px; border-radius: 2px;">
                <i class="bi bi-search" 
                   style="position: absolute; left: 8px; top: 50%; transform: translateY(-50%); color: white; pointer-events: none;"></i>
                <input type="text" class="form-control form-control-sm text-white d-none d-md-block" 
                       placeholder="Search vendors..." 
                       style="min-width: 150px; padding-left: 28px; background-color:#000; border: 1px solid #444;">
            </div>

            <!-- Filter Button -->
            <button class="btn d-flex align-items-center justify-content-center" 
                    style="background-color: #000; color: #fff; border: 1px solid #444; padding: 7px; border-radius: 7px;"> 
                 <i class="bi bi-funnel"></i>
            </button>

            <!-- Add Vendor Button -->
            <button class="btn d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addvendorModal"
                    style="background-color: #ffc107; color: #000; border: none; padding: 7px 12px; border-radius: 7px; white-space: nowrap;">
                <i class="bi bi-plus ms-1"></i> 
                <span class="d-none d-sm-inline">Add Vendor</span>
                <span class="d-inline d-sm-none">Add</span>
            </button>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive mt-3">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Vendor</th>
              <th>Contact Person</th>
              <th class="d-none d-md-table-cell">Contact Info</th>
              <th class="d-none d-md-table-cell">Item Supplied</th>
              <th>Last Order</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div class="customer-info">
                  <div class="customer-avatar" style="background-color: white; color: #0d6efd; display: flex; align-items: center; justify-content: center; border-radius: 50%; width: 40px; height: 40px;">
                    <i class="bi bi-building"></i>
                  </div>
                  <div style="margin-left: 10px;">
                    <div class="customer-name">Diamond Suppliers Inc.</div>
                    <div class="customer-sub">Vendor # 1</div>
                  </div>
                </div>
              </td>
              <td>Robert Chen</td>
              <td class="contact-info d-none d-md-table-cell">
                <div><i class="bi bi-envelope"></i> robert@diamondsuppliers.com</div>
                <div><i class="bi bi-telephone"></i> (555) 987-6543</div>
              </td>
              <td class="d-none d-md-table-cell">45</td>
              <td>2023-04-20</td>
              <td>
                <button class="action-btn action-edit"><i class="bi bi-pencil-square"></i></button>
                <button class="action-btn action-delete"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
              
            <tr>
              <td>
                <div class="customer-info">
                  <div class="customer-avatar" style="background-color: white; color: #0d6efd; display: flex; align-items: center; justify-content: center; border-radius: 50%; width: 40px; height: 40px;">
                    <i class="bi bi-building"></i>
                  </div>
                  <div style="margin-left: 10px;">
                    <div class="customer-name">Gold & Silver Co.</div>
                    <div class="customer-sub">Vendor # 2</div>
                  </div>
                </div>
              </td>
              <td>Maria Garcia</td>
              <td class="contact-info d-none d-md-table-cell">
                <div><i class="bi bi-envelope"></i> maria@goldsilver.com</div>
                <div><i class="bi bi-telephone"></i> (555) 876-5432</div>
              </td>
              <td class="d-none d-md-table-cell">32</td>
              <td>2023-04-25</td>
              <td>
                <button class="action-btn action-edit"><i class="bi bi-pencil-square"></i></button>
                <button class="action-btn action-delete"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
            
            <tr>
              <td>
                <div class="customer-info">
                  <div class="customer-avatar" style="background-color: white; color: #0d6efd; display: flex; align-items: center; justify-content: center; border-radius: 50%; width: 40px; height: 40px;">
                    <i class="bi bi-building"></i>
                  </div>
                  <div style="margin-left: 10px;">
                    <div class="customer-name">Gem Traders Ltd.</div>
                    <div class="customer-sub">Vendor # 3</div>
                  </div>
                </div>
              </td>
              <td>David Kim</td>
              <td class="contact-info d-none d-md-table-cell">
                <div><i class="bi bi-envelope"></i> david@gemtraders.com</div>
                <div><i class="bi bi-telephone"></i> (555) 876-5432</div>
              </td>
              <td class="d-none d-md-table-cell">28</td>
              <td>2023-05-01</td>
              <td>
                <button class="action-btn action-edit"><i class="bi bi-pencil-square"></i></button>
                <button class="action-btn action-delete"><i class="bi bi-trash"></i></button>
              </td>
            </tr>    
          </tbody>
        </table>
      </div>

      <!-- Footer -->
      <div class="pagination-container d-flex justify-content-between align-items-center flex-wrap mt-3">
        <div class="footer-text">Showing 3 of 12 vendors</div>
        <nav>
          <ul class="pagination mb-0">
            <li class="page-item"><a class="page-link" href="#">Previous</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#">Next</a></li>
          </ul>
        </nav>
      </div>
    </div>
</div>
</main>

<!-- Add Vendor Modal -->
<div class="modal fade" id="addvendorModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">

      <!-- Header -->
      <div class="modal-header" style="border: none;">
        <h5 class="modal-title">Add New Vendor</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body -->
      <div class="modal-body">
        <form>
          <div class="mb-3">
            <label for="companyname" class="form-label" style="color:#ccc;">Company Name</label>
            <input type="text" class="form-control form-control-sm custom-input" id="companyname" placeholder="">
          </div>

          <div class="mb-3">
            <label for="email" class="form-label" style="color:#ccc;">Email Address</label>
            <input type="email" class="form-control form-control-sm custom-input" id="email" placeholder="">
          </div>

          <div class="mb-3">
            <label for="phone" class="form-label" style="color:#ccc;">Phone Number</label>
            <input type="text" class="form-control form-control-sm custom-input" id="phone" placeholder="">
          </div>
        </form>
      </div>
      
      <!-- Footer -->
      <div class="modal-footer" style="border: none;">
        <button type="button" class="btn" data-bs-dismiss="modal" 
                style="background-color:#1a2035; color:white; border:1px solid #444;">Cancel</button>
        <button type="submit" class="btn" style="background-color:#ffc107; color:black;">Save</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
<script>
// Mobile sidebar toggle functionality
document.getElementById('mobileSidebarToggle').addEventListener('click', function() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    sidebar.classList.toggle('active');

    if (sidebar.classList.contains('active')) {
        overlay.style.display = 'block';
        overlay.classList.add('active');
        // Prevent body scrolling when sidebar is open
        document.body.style.overflow = 'hidden';
    } else {
        overlay.style.display = 'none';
        overlay.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
});

// Close sidebar when overlay is clicked
document.getElementById('sidebarOverlay').addEventListener('click', function() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.remove('active');
    this.style.display = 'none';
    this.classList.remove('active');
    document.body.style.overflow = 'auto';
});

// Header button toggle functionality
const buttons = document.querySelectorAll('.header-btn');
buttons.forEach(btn => {
    btn.addEventListener('click', (e) => {
        // Remove active class from all buttons
        buttons.forEach(b => b.classList.remove('active'));
        // Add active class to clicked button
        btn.classList.add('active');
        e.preventDefault();
    });
});

// Table row hover effects (optional enhancement)
document.querySelectorAll('.table tbody tr').forEach(row => {
    row.addEventListener('click', function() {
        // Optional: Add click functionality for table rows
        console.log('Row clicked:', this);
    });
});

// Close sidebar on window resize if mobile view changes
window.addEventListener('resize', function() {
    if (window.innerWidth >= 768) {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.remove('active');
        overlay.style.display = 'none';
        overlay.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
});

// Handle modal on mobile devices
document.getElementById('addvendorModal').addEventListener('show.bs.modal', function() {
    // Ensure modal works properly on mobile
    document.body.style.paddingRight = '0px';
});

// Prevent dropdown from closing the sidebar on mobile
document.querySelectorAll('.dropdown-toggle').forEach(dropdown => {
    dropdown.addEventListener('click', function(e) {
        e.stopPropagation();
    });
});

// Handle form submission (placeholder)
document.querySelector('#addvendorModal form').addEventListener('submit', function(e) {
    e.preventDefault();
    // Add your form submission logic here
    console.log('Form submitted');
    // Close modal after successful submission
    bootstrap.Modal.getInstance(document.getElementById('addvendorModal')).hide();
});

// Initialize tooltips if needed (optional)
if (window.bootstrap) {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Handle search functionality (placeholder)
document.querySelectorAll('input[type="text"]').forEach(input => {
    if (input.placeholder && input.placeholder.includes('Search')) {
        input.addEventListener('input', function() {
            // Add your search logic here
            console.log('Searching for:', this.value);
        });
    }
});

// Set initial state
document.addEventListener('DOMContentLoaded', function() {
    // Ensure sidebar is closed on page load for mobile
    if (window.innerWidth < 768) {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.remove('active');
        overlay.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
});
</script>
</body>
</html>