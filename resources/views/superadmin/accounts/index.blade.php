<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - Accounts management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 240px;
            --sidebar-width-collapsed: 80px;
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

    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 999;
        display: none;
    }

    .sidebar-overlay.show {
        display: block;
    }

    /* Mobile Topbar */
    .mobile-topbar {
        display: none;
        background-color: var(--sidebar-bg);
        height: 60px;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1001;
        padding: 0 15px;
        border-bottom: 1px solid #222;
    }

    .mobile-search {
        display: none;
        position: fixed;
        top: 60px;
        left: 0;
        right: 0;
        z-index: 1000;
        padding: 10px 15px;
        background-color: #070c17ff;
        border-bottom: 1px solid #222;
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

    .custom-input {

    background-color: #1a1a1a; 
    border: 1px solid #444; 
  }

  .custom-input::placeholder {
    color: #888; 
    opacity: 1; 
  }

.custom-input {
  background-color: #1a2332;  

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

/* Mobile optimizations - Enhanced for better mobile experience */
        @media (max-width: 768px) {
            .sidebar {
                width: 70% !important;
                left: -100% !important;
                overflow: hidden;
                transition: left 0.3s ease;
                z-index: 1002 !important;
            }
            .sidebar.active {
                left: 0 !important;
                overflow: visible;
            }
            .topbar {
                display: none !important;
            }
            .mobile-topbar {
                display: flex !important;
                align-items: center;
                justify-content: space-between;
            }
            .mobile-search {
                display: block !important;
            }
            .main-content {
                margin-left: 0 !important;
                padding-top: 120px !important; 
                padding-left: 10px !important;
                padding-right: 10px !important;
            }
            .inventory-header {
                padding: 10px !important;
            }
            .inventory-title {
                font-size: 1.3rem !important;
            }
            .d-mobile-none {
                display: none !important;
            }
            .d-mobile-flex {
                display: flex !important;
            }
            .table-responsive {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch;
            }
            .table>:not(caption)>*>* {
                padding: 0.5rem 0.4rem !important;
                font-size: 0.85rem !important;
                white-space: nowrap !important;
            }
            .inventory-buttons {
                flex-direction: column !important;
                gap: 8px !important;
                margin-top: 10px !important;
            }
            .inventory-buttons .btn {
                width: 100% !important;
                justify-content: center !important;
            }
            .search-categories-container {
                flex-direction: column !important;
            }
            .search-categories-container .btn {
                width: 100% !important;
                margin-top: 10px !important;
            }
            .pagination-container {
                flex-direction: column !important;
                align-items: center !important;
                gap: 10px !important;
            }
            .pagination-container p {
                order: 2 !important;
            }
            .pagination {
                order: 1 !important;
            }
            .card {
                margin-bottom: 15px !important;
            }
            
            /* Optimize table columns for mobile */
            .table th:nth-child(3),
            .table td:nth-child(3),
            .table th:nth-child(4),
            .table td:nth-child(4),
            .table th:nth-child(5),
            .table td:nth-child(5) {
                display: none !important;
            }
            
            /* Keep actions column sticky */
            .table th:nth-child(6),
            .table td:nth-child(6) {
                position: sticky !important;
                right: 0 !important;
                background-color: #000 !important;
                z-index: 1 !important;
            }
            
            /* Adjust header buttons for mobile */
            .header-btn {
                padding: 8px 12px !important;
                font-size: 14px !important;
                margin: 2px !important;
            }
            
            /* Customer accounts section adjustments */
            .d-flex.justify-content-between.align-items-center.gap-3 {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 15px !important;
            }
            
            /* Mobile specific customer controls */
            .d-flex.align-items-center[style*="gap: 5px"] {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 10px !important;
                width: 100% !important;
            }

            .d-flex.align-items-center[style*="gap: 5px"] > div,
            .d-flex.align-items-center[style*="gap: 5px"] > button {
                width: 100% !important;
            }

            .d-flex.align-items-center[style*="gap: 5px"] input {
                min-width: unset !important;
                width: 100% !important;
            }
            
            /* Modal adjustments */
            .modal-dialog {
                margin: 10px !important;
            }
            
            /* Footer adjustments */
            .footer-text {
                font-size: 0.8rem !important;
                text-align: center !important;
                width: 100% !important;
            }
            
            .pagination {
                flex-wrap: wrap !important;
                justify-content: center !important;
            }
            
            .pagination .page-item {
                margin: 2px !important;
            }

            /* Header tabs mobile adjustment */
            .d-flex.justify-content-start.align-items-center.flex-wrap {
                flex-wrap: wrap !important;
                gap: 5px !important;
            }

            /* Customer accounts section title mobile */
            .d-flex.justify-content-between.align-items-center h5 {
                text-align: center !important;
                margin-bottom: 10px !important;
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
            .card-body { 
                padding: 1rem !important; 
            }
            .page-title { 
                font-size: 1.4rem !important; 
            }
            
            /* Further reduce table cell padding */
            .table>:not(caption)>*>* {
                padding: 0.4rem 0.3rem !important;
            }
            
            /* Hide more columns on very small screens */
            .table th:nth-child(2),
            .table td:nth-child(2) {
                display: none !important;
            }
            
            /* Adjust customer info display */
            .customer-info {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 2px !important;
            }
            
            .customer-avatar {
                width: 30px !important;
                height: 30px !important;
                font-size: 0.8rem !important;
            }
            
            .customer-name {
                font-size: 0.9rem !important;
            }
            
            .customer-sub {
                font-size: 0.7rem !important;
            }
            
            /* Adjust action buttons */
            .action-btn i {
                font-size: 1rem !important;
            }

            /* Stack header buttons vertically on very small screens */
            .header-btn {
                display: block !important;
                width: 100% !important;
                text-align: center !important;
                margin: 3px 0 !important;
                padding: 10px !important;
            }

            .main-content {
                padding-top: 140px !important; 
            }

           
            .mobile-topbar {
                display: flex !important;
            }
        }
    </style>
</head>
<body>
<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Mobile Topbar -->
<div class="mobile-topbar" id="mobileTopbar">
    <button class="btn btn-link text-white p-0" id="mobileSidebarToggle">
        <i class="bi bi-list fs-4"></i>
    </button>
    <h6 class="text-white mb-0">Luxury Gems</h6>
    <div class="d-flex align-items-center">
        <div class="topbar-icon" style="background: none; margin: 0;">
            <i class="bi bi-bell fs-6 text-white"></i>
        </div>
        <div class="d-flex justify-content-center align-items-center rounded-circle ms-2" 
             style="width:30px; height:30px; background-color:#070c17ff; color: #ffc107;">
            <i class="bi bi-person-fill" style="font-size:16px;"></i>
        </div>
    </div>
</div>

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
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-box"></i><span>Inventory</span></a></li>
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
    <div class="d-flex align-items-center">
        <h4 class="mb-0 text-white">Accounts Management(Super Admin)</h4>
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
<!-- Inventory Header -->
<div class="inventory-header rounded" style="background-color: #000; color: #fff;">
    <div class="d-flex justify-content-start align-items-center flex-wrap gap-3">

        <!-- Customers Button -->
         
<a href="#">
        <button class="header-btn active">
              <i class="bi bi-person-fill"></i> Customers
        </button>
</a>

     <a href="http://127.0.0.1:8000/superadmin/vendors">
    <button class="header-btn">
        <i class="bi bi-building me-1"></i> Vendors
    </button>
</a>

<a href="http://127.0.0.1:8000/superadmin/staff#">
    <button class="header-btn">
        <i class="bi bi-people me-1"></i> Staff
    </button>
</a>


    </div>
    <!-- Horizontal Line Divider -->
    <div style="border-top: 1px solid #444; padding: 3px 10px;"></div>
<!-- Customer Accounts Section -->
<div class="d-flex justify-content-between align-items-center gap-3 mt-4" style="max-width: 100%;">

    <!-- Section Title -->
    <h5 class="text-white mb-0">Customer Accounts</h5>

   
<div class="d-flex align-items-center" style="gap: 5px;"> <!-- gap eka adu karala -->

    <!-- Search Bar -->
<div style="width: 200px; padding: 2px; border-radius: 2px;">
    <input type="text" class="form-control form-control-sm text-white" 
           value="Search customer..." 
           style="min-width: 150px; background-color:#000; border: 1px solid #444;">
</div>


  <!-- Icon Button with centered icon -->
<button class="btn d-flex align-items-center justify-content-center" 
        style="background-color: #000; color: #fff; border: 1px solid #444; padding: 7px; border-radius: 7px;"> 
     <i class="bi bi-funnel"></i> <!-- ms-2 remove karala -->
</button>

<!-- Add Customer Button -->
<button class="btn d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addCustomerModal"
        style="background-color: #ffc107; color: #000; border: none; padding: 7px 12px; border-radius: 7px; white-space: nowrap;">
    <i class="bi bi-plus ms-1"></i> Add Customer
</button>

<!-- Modal (your existing code) -->
<div class="modal fade" id="addCustomerModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">

      <!-- Header -->
      <div class="modal-header" style="border: none;">
        <h5 class="modal-title">Add New Customer</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body -->
      <div class="modal-body">
        <form>
          <div class="mb-3">
            <label for="fullname" class="form-label" style="color:#ccc;">Full Name</label>
            <input type="text" class="form-control form-control-sm custom-input" id="fullname" placeholder="">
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

</div>
    </div>



        <!-- Table -->
      <div class="table-responsive mt-3">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Customer</th>
              <th>Contact Info</th>
              <th>Purchases</th>
              <th>Total Spent</th>
              <th>Last Purchase</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div class="customer-info">
                  <div class="customer-avatar">EJ</div>
                  <div>
                    <div class="customer-name">Emma Johnson</div>
                    <div class="customer-sub">Customer #1</div>
                  </div>
                </div>
              </td>
              <td class="contact-info">
                <div><i class="bi bi-envelope"></i> emma@example.com</div>
                <div><i class="bi bi-telephone"></i> (555) 123-4567</div>
              </td>
              <td>12</td>
              <td class="spent">$8,450</td>
              <td>2023-04-28</td>
     <td>
  <button class="action-btn action-edit"><i class="bi bi-pencil-square"></i></button>
  <button class="action-btn action-delete"><i class="bi bi-trash"></i></button>
</td>

            </tr>
            <tr>
              <td>
                <div class="customer-info">
                  <div class="customer-avatar">MS</div>
                  <div>
                    <div class="customer-name">Michael Smith</div>
                    <div class="customer-sub">Customer #2</div>
                  </div>
                </div>
              </td>
              <td class="contact-info">
                <div><i class="bi bi-envelope"></i> michael@example.com</div>
                <div><i class="bi bi-telephone"></i> (555) 234-5678</div>
              </td>
              <td>8</td>
              <td class="spent">$5,320</td>
              <td>2023-05-01</td>
              <td>
                <button class="action-btn action-edit"><i class="bi bi-pencil-square"></i></button>
                <button class="action-btn action-delete"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
            <tr>
              <td>
                <div class="customer-info">
                  <div class="customer-avatar">SW</div>
                  <div>
                    <div class="customer-name">Sophia Williams</div>
                    <div class="customer-sub">Customer #3</div>
                  </div>
                </div>
              </td>
              <td class="contact-info">
                <div><i class="bi bi-envelope"></i> sophia@example.com</div>
                <div><i class="bi bi-telephone"></i> (555) 345-6789</div>
              </td>
              <td>15</td>
              <td class="spent">$12,750</td>
              <td>2023-04-30</td>
              <td>
                <button class="action-btn action-edit"><i class="bi bi-pencil-square"></i></button>
                <button class="action-btn action-delete"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
             <tr>
              <td>
                <div class="customer-info">
                  <div class="customer-avatar">JB</div>
                  <div>
                    <div class="customer-name">James Brown</div>
                    <div class="customer-sub">Customer #4</div>
                  </div>
                </div>
              </td>
              <td class="contact-info">
                <div><i class="bi bi-envelope"></i> james@example.com</div>
                <div><i class="bi bi-telephone"></i> (555) 456-7890</div>
              </td>
              <td>5</td>
              <td class="spent">$3,280</td>
              <td>2023-04-15</td>
              <td>
                <button class="action-btn action-edit"><i class="bi bi-pencil-square"></i></button>
                <button class="action-btn action-delete"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
             <tr>
              <td>
                <div class="customer-info">
                  <div class="customer-avatar">OD</div>
                  <div>
                    <div class="customer-name">Olivia Davis</div>
                    <div class="customer-sub">Customer #5</div>
                  </div>
                </div>
              </td>
              <td class="contact-info">
                <div><i class="bi bi-envelope"></i> olivia@example.com</div>
                <div><i class="bi bi-telephone"></i> (555) 567-8901</div>
              </td>
              <td>9</td>
              <td class="spent">$6,890</td>
              <td>2023-04-22</td>
              <td>
                <button class="action-btn action-edit"><i class="bi bi-pencil-square"></i></button>
                <button class="action-btn action-delete"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Footer -->
      <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
        <div class="footer-text">Showing 5 of 24 customers</div>
        <nav>
          <ul class="pagination mb-0">
            <li class="page-item active"><a class="page-link" href="#">Previous</a></li>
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

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
<script>
// Mobile sidebar toggle
document.getElementById('mobileSidebarToggle').addEventListener('click', function() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    sidebar.classList.toggle('active');
    overlay.classList.toggle('show');
});

// Close sidebar when overlay is clicked
document.getElementById('sidebarOverlay').addEventListener('click', function() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    sidebar.classList.remove('active');
    overlay.classList.remove('show');
});

// Desktop sidebar toggle (if you want to add this functionality later)
// document.getElementById('sidebarToggle').addEventListener('click', function() {
//     document.querySelector('.sidebar').classList.toggle('collapsed');
// });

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

// Toggle active class on click
const buttons = document.querySelectorAll('.header-btn');
buttons.forEach(btn => {
    btn.addEventListener('click', () => {
        buttons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    });
});

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('mobileSidebarToggle');
    
    if (window.innerWidth <= 768 && 
        sidebar.classList.contains('active') && 
        !sidebar.contains(e.target) && 
        !toggleBtn.contains(e.target)) {
        sidebar.classList.remove('active');
        overlay.classList.remove('show');
    }
});

// Handle window resize
window.addEventListener('resize', function() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    if (window.innerWidth > 768) {
        sidebar.classList.remove('active');
        overlay.classList.remove('show');
    }
});
</script>
</body>
</html>