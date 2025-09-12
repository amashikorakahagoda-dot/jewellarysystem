<!DOCTYPE html>
<html lang="en">
<head>
    <!-- in <head> -->
<meta name="csrf-token" content="{{ csrf_token() }}">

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
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .sidebar-overlay.active {
            opacity: 1;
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

        .mobile-search {
            display: none;
            background-color: var(--sidebar-bg);
            padding: 10px 15px;
            border-bottom: 1px solid #222;
            position: fixed;
            top: 60px;
            left: 0;
            right: 0;
            z-index: 1000;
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
  background-color: #b0b0b0;  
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

.customer-avatar1{
    width: 50px;               /* size eka adjust karanna puluwan */
    height: 50px;
    background-color: #d4f7d4; /* light green background */
    color: #28a745;            /* letters green */
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;        /* round shape */
    font-weight: bold;
    font-size: 18px;
    font-family: Arial, sans-serif;
}

.customer-avatar2 {
    width: 50px;                /* size eka adjust karanna puluwan */
    height: 50px;
    background-color: #ffffff;  /* white background */
    color: #700139ff;             /* pink letters (#ff69b4 = hot pink) */
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;         /* round shape */
    font-weight: bold;
    font-size: 18px;
    font-family: Arial, sans-serif;
    border: 1px solid #ff69b4; /* optional, pink border */
}

/* 
Make all table text white */
.table th,
.table td {
    color: #fff !important;
}

      /* Table default text color white */
  .table td, .table th {
      color: white;
  }

  /* Price column yellow */
  .table td.text-warning {
      color: #ffc107 !important; /* Bootstrap warning yellow */
  }

/* Remove table header background */
.table thead th {
    background-color: transparent;
}

/* Category pill */
.category-pill {
    display: inline-block;
    padding: 3px 10px;
    background-color: #6c757d; /* gray */
    color: #fff;
    border-radius: 12px;
    font-size: 0.9em;
}

/* Gold Weight pill */
.gold-weight-pill {
    display: inline-block;
    padding: 5px 10px;

    color: #fff;
    border-radius: 12px;
    font-size: 0.9em;
}
.action-btn.action-print i {
    color: #fff !important;
}
/* Category pill */
.category-pill {
    display: inline-block;
    padding: 3px 10px;
   
    color: #fff;
    border-radius: 12px;
    font-size: 0.9em;
}    


  /* Make placeholder text white */
    #topbarSearch::placeholder {
        color: white;
        opacity: 1; /* ensure full opacity */
    }
@media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
                transition: all 0.3s ease;
                transform: translateX(-100%);
            }
            .sidebar.active {
                width: var(--sidebar-width);
                overflow: visible;
                transform: translateX(0);
            }
            .topbar {
                left: 0;
                display: none;
            }
            .mobile-topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
            .mobile-search {
                display: block;
            }
            .main-content {
                margin-left: 0;
                padding-top: 120px; /* 60px mobile topbar + 50px search + 10px */
            }
            .inventory-header {
                padding: 10px;
                margin: 10px;
                border-radius: 8px;
            }
            .inventory-title {
                font-size: 1.3rem;
            }

            /* Mobile header buttons */
            .header-btn {
                font-size: 14px;
                padding: 5px 10px;
            }

            /* Mobile search and controls */
            .mobile-controls {
                flex-direction: column;
                gap: 10px;
            }
            .mobile-controls > div {
                width: 100%;
            }
            .mobile-controls input {
                width: 100%;
                min-width: unset;
            }

            /* Mobile table styles */
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .table>:not(caption)>*>* {
                padding: 0.5rem 0.3rem;
                font-size: 0.85rem;
            }

            /* Hide specific columns on mobile */
            .table th:nth-child(3),
            .table td:nth-child(3) { /* Contact Info */
                display: none;
            }
            .table th:nth-child(4),
            .table td:nth-child(4) { /* Store */
                display: none;
            }

            /* Make actions column sticky */
            .table th:nth-child(6),
            .table td:nth-child(6) {
                position: sticky;
                right: 0;
                background-color: #000;
                z-index: 2;
                min-width: 80px;
            }
            

            /* Customer info mobile adjustments */
            .customer-avatar1,
            .customer-avatar2 {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }
            .customer-name {
                font-size: 0.9rem;
            }
            .customer-sub {
                font-size: 0.75rem;
            }

            /* Mobile modal adjustments */
            .modal-dialog {
                margin: 10px;
                max-width: calc(100vw - 20px);
            }
            .modal-body {
                padding: 15px;
            }
            
            /* Mobile badge adjustments */
            .badge {
                font-size: 0.75rem;
                width: 50px !important;
                height: 25px !important;
            }

            /* Mobile pagination */
            .pagination-container {
                flex-direction: column;
                align-items: center;
                gap: 15px;
                text-align: center;
            }
            .pagination {
                justify-content: center;
            }
            .page-link {
                padding: 0.3rem 0.6rem;
                font-size: 0.85rem;
            }

            /* Mobile action buttons */
            .action-edit i,
            .action-delete i {
                font-size: 1rem;
            }

            .d-mobile-none {
                display: none !important;
            }
            .d-mobile-flex {
                display: flex !important;
            }
        }

        /* Tablet styles */
        @media (min-width: 769px) and (max-width: 991px) {
            .sidebar {
                width: 200px;
            }
            .main-content {
                margin-left: 200px;
            }
            .topbar {
                left: 200px;
            }
        }

        /* Desktop styles */
        @media (min-width: 992px) {
            .d-mobile-none {
                display: block !important;
            }
            .d-mobile-flex {
                display: none !important;
            }
            .mobile-topbar {
                display: none !important;
            }
            .mobile-search {
                display: none !important;
            }
        }

        /* Small mobile devices */
        @media (max-width: 576px) {
            .card-body { 
                padding: 1rem; 
            }
            .page-title { 
                font-size: 1.4rem; 
            }
            .inventory-header {
                padding: 8px;
                margin: 5px;
            }
            .header-btn {
                font-size: 12px;
                padding: 4px 8px;
            }
            .customer-avatar1,
            .customer-avatar2 {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }
            .table>:not(caption)>*>* {
                padding: 0.4rem 0.2rem;
                font-size: 0.8rem;
            }
        }

        /* Extra small devices */
        @media (max-width: 375px) {
            .modal-dialog {
                margin: 5px;
                max-width: calc(100vw - 10px);
            }
            .header-btn {
                font-size: 11px;
                padding: 3px 6px;
            }
        }
    </style>
   


</head>
<body>
    
<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Mobile Topbar -->
<div class="mobile-topbar d-mobile-flex" id="mobileTopbar">
    <div class="d-flex align-items-center">
        <button class="btn btn-outline-light btn-sm me-2" id="mobileSidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <h6 class="mb-0 text-white">Staff Management</h6>
    </div>
    <div class="d-flex align-items-center">
        <div class="topbar-icon position-relative me-2" style="background: none; width: 30px; height: 30px;">
            <i class="bi bi-bell fs-6 text-white"></i>
            <span class="notification-badge d-inline-block rounded-circle" 
                  style="width: 8px; height: 8px; background-color: #ffc107; position: absolute; top: 2px; right: 2px;"></span>
        </div>
        <div class="d-flex justify-content-center align-items-center rounded-circle" 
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
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}" href="{{ route('superadmin.dashboard') }}">
    <i class="bi bi-house"></i><span>Dashboard</span></a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('superadmin.accounts*') ? 'active' : '' }}"    href="{{ route('superadmin.accounts') }}">
    <i class="bi bi-person"></i><span>Accounts</span></a></li>
    <li class="nav-item"> <a class="nav-link {{ request()->routeIs('superadmin.inventory*') ? 'active' : '' }}"    href="{{ route('superadmin.inventory.index') }}">
    <i class="bi bi-box"></i><span>Inventory</span></a></li>
    <li class="nav-item"> <a class="nav-link {{ request()->routeIs('superadmin.sales*') ? 'active' : '' }}"     href="{{ route('superadmin.sales') }}">
    <i class="bi bi-cart"></i><span>Sales</span></a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('superadmin.products*') ? 'active' : '' }}" href="{{ route('superadmin.products.index') }}">
    <i class="bi bi-bag-plus me-2"></i><span>Products</span></a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('superadmin.users*') ? 'active' : '' }}"  href="{{ route('superadmin.users.index') }}">
    <i class="bi bi-people me-2"></i><span>User Management</span> </a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('superadmin.analytics*') ? 'active' : '' }}" href="{{ route('superadmin.analytics') }}">
    <i class="bi bi-bar-chart-line me-2"></i><span>Analytics</span></a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('superadmin.settings*') ? 'active' : '' }}" href="{{ route('superadmin.settings.index') }}">
    <i class="bi bi-gear me-2"></i><span>Settings</span></a></li>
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
           placeholder="Search staff..." 
           style="background-color: #070c17ff;">
</div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4" id="topbar">
    <div class="d-flex align-items-center">
        <h4 class="mb-0 text-white">Products</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <!-- Search Box -->
       <form class="d-flex w-100 w-md-auto d-mobile-none">
    <input type="text" 
           id="topbarSearch" 
           class="form-control form-control-sm text-white border-0" 
           placeholder="Search products..." 
           style="min-width: 150px; background-color: #070c17ff; color: white;">
</form>

<!-- Notification Icon -->
<div class="topbar-icon position-relative" id="productNotificationBell" style="cursor:pointer;">
    <i class="bi bi-bell fs-5 text-white"></i>
    <span class="notification-badge d-inline-block rounded-circle text-white bg-warning"
          style="min-width: 18px; height: 18px; font-size: 12px; line-height: 18px; text-align: center; position: absolute; top: -5px; right: -5px; display: none;">
        0
    </span>
</div>

<!-- Notification Dropdown -->
<div class="notification-dropdown position-absolute bg-white rounded shadow" 
     id="productNotificationDropdown" 
     style="right: 0; top: 30px; width: 300px; display: none; max-height: 400px; overflow-y: auto; z-index: 999;">
    <ul class="list-group list-group-flush" id="productNotificationList">
        <!-- Notifications will be injected here -->
    </ul>
</div>

        <!-- User Dropdown -->
<div class="dropdown d-mobile-none">
    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
        <div class="d-flex justify-content-center align-items-center rounded-circle" 
             style="width:35px; height:35px; background-color:#070c17ff; color: #ffc107; margin-right:8px;">
            <i class="bi bi-person-fill" style="font-size:20px;"></i>
        </div>
        <div class="d-flex flex-column">
            <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'User' }}</span>
            <small class="text-warning" style="font-size:0.75rem;">{{ Auth::user()->role ?? 'role' }}</small>
        </div>
    </a>
    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="dropdownUser">
         <li><a class="dropdown-item" href="{{ route('superadmin.settings.index') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
        <li>
            <a class="dropdown-item" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right me-2"></i>Sign out
            </a>
        </li>
    </ul>
    
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</div>
    </div>
</div>



<!-- Main Content -->
<main class="main-content">
    <div class="container-fluid">
<!-- Inventory Header -->
<div class="inventory-header rounded" style="background-color: #000; color: #fff;">
    <div class="d-flex justify-content-start align-items-center flex-wrap gap-3">

<!-- Customer Accounts Section -->
<div class="d-flex justify-content-between align-items-center gap-3 mt-4" style="width: 100%;">

    <!-- Section Title -->
    <h5 class="text-white mb-0">Product List</h5>

    <!-- Add New Product Button -->
    <a href="http://127.0.0.1:8000/superadmin/products/add" 
       class="btn btn-warning d-flex align-items-center">
        <i class="bi bi-plus me-2"></i> Add New Product
    </a>
</div>

    </div>
     <div class="table-responsive mt-3">
  <table class="table align-middle">
    <thead>
      <tr>
        <th>Product Name</th>
        <th>Category</th>
        <th>Gold Weight (g)</th>
        <th>Price ($)</th>
        <th>Added By</th>
        <th>Added At</th>
        <th>Actions</th>
      </tr>
    </thead>
   <tbody>
    @if(count($products) > 0)
        @foreach($products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td><span class="category-pill">{{ $product->category }}</span></td>
            <td><span class="gold-weight-pill">{{ $product->gold_weight }}</span></td>
          <td class="text-warning">${{ number_format($product->price, 2) }}</td>
           <td>{{ $product->added_by }}</td>
          <td class="created-at" data-time="{{ $product->created_at }}"></td>

           <td>
    <a href="{{ url('superadmin/products/edit', $product->id) }}" 
   class="btn btn-sm btn-icon"
   style="background: none; border: none; padding: 0;">
   <i class="bi bi-pencil-square" style="color: #0d6efd; font-size: 1.1rem;"></i>
</a>

<button
  class="btn btn-sm btn-icon"
  data-url="{{ route('superadmin.products.destroy', $product->id) }}"
  onclick="deleteProduct(this)"
  style="width:40px; margin-left:5px; background: none; border: none; padding: 0;">
  <i class="bi bi-trash" style="color: #dc3545; font-size: 1.1rem;"></i>
</button>


   <button class="action-btn action-print btn btn-sm btn-outline-secondary" onclick="printRow(this)" style="width: 40px; margin-left: 5px;">
    <i class="bi bi-printer"></i>
</button>
</td>

        </tr>
        @endforeach
    @else
        <tr>
            <td colspan="7" class="text-center">No products found</td>
        </tr>
    @endif
</tbody>
  </table>
</div>

    
      
    </div>
</main>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
<script>
// Mobile sidebar toggle
document.getElementById('mobileSidebarToggle').addEventListener('click', function() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    sidebar.classList.toggle('active');
    
    if (sidebar.classList.contains('active')) {
        overlay.style.display = 'block';
        setTimeout(() => overlay.classList.add('active'), 10);
        document.body.style.overflow = 'hidden';
    } else {
        overlay.classList.remove('active');
        setTimeout(() => {
            overlay.style.display = 'none';
            document.body.style.overflow = '';
        }, 300);
    }
});

// Close sidebar when overlay is clicked
document.getElementById('sidebarOverlay').addEventListener('click', function() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = this;
    
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
    setTimeout(() => {
        overlay.style.display = 'none';
        document.body.style.overflow = '';
    }, 300);
});

// Close sidebar on window resize if mobile view is exited
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
        overlay.style.display = 'none';
        document.body.style.overflow = '';
    }
});

// Desktop sidebar toggle (if needed)
const desktopToggle = document.getElementById('sidebarToggle');
if (desktopToggle) {
    desktopToggle.addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('active');
    });
}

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

// Handle dropdown menu closing on mobile
document.addEventListener('click', function(event) {
    const dropdowns = document.querySelectorAll('.dropdown-menu.show');
    dropdowns.forEach(dropdown => {
        if (!dropdown.contains(event.target) && !dropdown.previousElementSibling.contains(event.target)) {
            dropdown.classList.remove('show');
        }
    });
});

// Improve mobile scrolling performance
if ('ontouchstart' in window) {
    document.body.style.webkitOverflowScrolling = 'touch';
}

// Auto-focus search on mobile when opened
document.querySelector('.mobile-search input').addEventListener('focus', function() {
    this.scrollIntoView({ behavior: 'smooth', block: 'center' });
});

// Handle table row clicks for mobile
document.querySelectorAll('.table tbody tr').forEach(row => {
    row.addEventListener('click', function(e) {
        // Don't trigger if clicking on action buttons
        if (e.target.closest('.action-btn')) {
            return;
        }
        
        // Add mobile-specific row click behavior here if needed
        console.log('Row clicked:', this);
    });
});

// Mobile-friendly form validation
document.querySelectorAll('.custom-input').forEach(input => {
    input.addEventListener('blur', function() {
        if (this.value.trim() === '') {
            this.style.borderColor = '#dc3545';
        } else {
            this.style.borderColor = '#888888';
        }
    });
});

// Prevent zoom on mobile form inputs
document.querySelectorAll('input, select, textarea').forEach(element => {
    element.addEventListener('focus', function() {
        if (window.innerWidth <= 768) {
            document.querySelector('meta[name="viewport"]').setAttribute(
                'content', 
                'width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no'
            );
        }
    });
    
    element.addEventListener('blur', function() {
        if (window.innerWidth <= 768) {
            document.querySelector('meta[name="viewport"]').setAttribute(
                'content', 
                'width=device-width, initial-scale=1.0'
            );
        }
    });
});

function updateTime() {
    document.querySelectorAll('.created-at').forEach(td => {
        const time = td.getAttribute('data-time');
        const date = new Date(time);
        td.innerText = date.toLocaleString(); // format as per browser locale
    });
}

// Initial call
updateTime();

// Update every second
setInterval(updateTime, 1000);


//delete button
function deleteProduct(btn) {
    if (!confirm('Are you sure you want to delete this product?')) return;

    const url   = btn.getAttribute('data-url');
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const originalHtml = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-arrow-clockwise"></i>';
    btn.disabled = true;

    fetch(url, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin' // ensure auth cookies are sent
    })
    .then(async (res) => {
        // if not OK, try to read JSON; else throw
        if (!res.ok) {
            let msg = 'Request failed';
            try { const j = await res.json(); msg = j.message || msg; } catch(e){}
            throw new Error(msg + ' (' + res.status + ')');
        }
        return res.json();
    })
    .then(data => {
        if (data.success) {
            const tr = btn.closest('tr');
            tr.style.opacity = '0.5';
            setTimeout(() => tr.remove(), 300);
        } else {
            alert(data.message || 'Failed to delete');
            btn.innerHTML = originalHtml; btn.disabled = false;
        }
    })
    .catch(err => {
        console.error(err);
        alert(err.message || 'Something went wrong!');
        btn.innerHTML = originalHtml; btn.disabled = false;
    });
}

//print
function printRow(button) {
    let row = button.closest('tr');
    let headers = [];
    let data = [];

    let table = row.closest('table');
    table.querySelectorAll('thead th').forEach(th => headers.push(th.innerText));
    row.querySelectorAll('td').forEach(td => data.push(td.innerText));

    let logoUrl = "https://upload.wikimedia.org/wikipedia/commons/4/47/PNG_transparency_demonstration_1.png"; 

    let printContents = `
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #000000ff;
                color: #03041bff;
                padding: 30px;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .print-container {
                max-width: 800px;
                margin: auto;
                padding: 20px;
                border-radius: 10px;
                background: #000000ff;
                box-shadow: 0 0 30px rgba(255, 215, 0, 0.3);
            }
            .print-header {
                text-align: center;
                margin-bottom: 20px;
            }
            .print-header img {
                width: 120px;
                margin-bottom: 10px;
            }
            .print-header h2 {
                margin: 0;
                font-size: 28px;
                color: #FFD700;
                letter-spacing: 2px;
            }
            .print-header p {
                font-size: 14px;
                color: #aaa;
                margin-top: 5px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            table td {
                border: 1px solid #444;
                padding: 12px;
            }
            table td.header {
                font-weight: bold;
                background: #262626;
                color: #FFD700;
                width: 30%;
            }
            table td.value {
                background: #000000ff;
                color: #ffffff;
            }
            .print-footer {
                text-align: center;
                margin-top: 30px;
                font-size: 12px;
                color: #777;
            }
        </style>

        <div class="print-container">
            <div class="print-header">
                <img src="${logoUrl}" alt="Luxury Gems Logo">
                <h2>Luxury Gems</h2>
                <p>Premium Quality Gemstones</p>
            </div>
            <table>
                <tbody>
                    ${headers.map((h, i) => `
                        <tr>
                            <td class="header">${h}</td>
                            <td class="value">${data[i]}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
            <div class="print-footer">
                Printed on ${new Date().toLocaleString()} | © Luxury Gems
            </div>
        </div>
    `;

    let newWin = window.open("", "_blank");
    newWin.document.write(`<html><head><title>Luxury Gems - Print</title></head><body>${printContents}</body></html>`);
    newWin.document.close();
    newWin.focus();
    newWin.print();
}
//search
document.getElementById('topbarSearch').addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    document.querySelectorAll('.table tbody tr').forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});


document.addEventListener("DOMContentLoaded", function() {

    const bell = document.getElementById('productNotificationBell');
    const dropdown = document.getElementById('productNotificationDropdown');
    const list = document.getElementById('productNotificationList');
    const badge = bell.querySelector('.notification-badge');

    // Toggle dropdown
    bell.addEventListener('click', () => {
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    });

    // Fetch product notifications
    async function loadProductNotifications() {
        try {
            const res = await fetch("{{ route('superadmin.superadmin.notifications.products') }}");
            const notifications = await res.json();

            list.innerHTML = '';
            let unreadCount = 0;

            notifications.forEach(n => {
                const li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between align-items-start';
                li.dataset.id = n.id;

                li.innerHTML = `
                    <div>
                        <div>${n.message}</div>
                        <small class="text-muted">${new Date(n.created_at).toLocaleString()}</small>
                    </div>
                    ${!n.is_read ? `<button class="btn btn-sm btn-primary mark-read-btn">Read</button>` : ''}
                `;

                list.appendChild(li);

                if (!n.is_read) unreadCount++;
            });

            updateBadge(unreadCount);

        } catch (error) {
            console.error("Failed to load product notifications:", error);
        }
    }

    function updateBadge(count) {
        if (count > 0) {
            badge.style.display = 'inline-block';
            badge.textContent = count;
        } else {
            badge.style.display = 'none';
        }
    }

    // Delegate "Read" button clicks
    list.addEventListener('click', async function(e) {
        if (!e.target.classList.contains('mark-read-btn')) return;

        const li = e.target.closest('li');
        const id = li.dataset.id;

        try {
            await fetch("{{ route('superadmin.superadmin.notifications.products.markRead') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ ids: [id] })
            });

            e.target.remove(); // Remove button
            const currentCount = parseInt(badge.textContent) || 0;
            updateBadge(currentCount - 1);

        } catch (error) {
            console.error("Failed to mark product notification as read:", error);
        }
    });

    // Initial load + refresh every 30 seconds
    loadProductNotifications();
    setInterval(loadProductNotifications, 30000);

});


</script>
</body>
</html>