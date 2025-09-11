<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Luxury Gems - Sales Dashboard</title>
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
        .table thead th.order-id,
        .table thead th.customer,
        .table thead th.item {
            color: #ffffff;
        }
        .table thead th.date,
        .table thead th.payment {
            color: #545454ff;
        }
        .table tbody td.order-id,
        .table tbody td.customer,
        .table tbody td.item {
            color: #ffffff;
        }
        .table tbody td.date,
        .table tbody td.payment {
            color: #545454ff;
        }
        .table tbody tr {
            border-bottom: 1px solid #545454ff !important;
            border-style: solid !important;
        }
        .table tbody tr:last-child {
            border-bottom: none !important;
        }
        .table td, .table th {
            border: none !important;
        }
        .table thead tr {
            border-bottom: 1px solid #555;
        }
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
            color: #545454ff;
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
        .sidebar-toggle {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            margin-right: 15px;
            display: none;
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
        .text-danger {
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }
        .btn-loading {
            opacity: 0.65;
            cursor: not-allowed;
        }
/* Sales badge */
#salesCount {
    position: absolute;
    top: 0;
    right: 0;
    width: 20px;
    height: 20px;
    background-color: #e7b21eff; /* green for sales */
    color: white;
    font-size: 0.75rem;
    display: flex;
    justify-content: center;
    align-items: center;
    border: 2px solid white;
}

/* Individual sale notification item */
.sale-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 12px;
    border-bottom: 1px solid #e9ecef;
    background-color: #e2f0d9; /* light green */
    border-radius: 5px;
    margin: 5px 10px;
    transition: background 0.2s, transform 0.2s, opacity 0.2s;
}

.sale-item:hover {
    background-color: #d0e8c6;
}

.sale-item .sale-message {
    flex: 1;
    margin-right: 10px;
}

.sale-item .mark-sale-read-btn {
    font-size: 0.75rem;
    padding: 2px 8px;
    border: none;
    background-color: #e7b21eff;
    color: white;
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.2s;
}

.sale-item .mark-sale-read-btn:hover {
    background-color: #e7b21eff;
}

/* Mobile optimizations */
@media (max-width: 992px) {
    body {
        overflow-x: hidden;
    }

    .sidebar {
        width: 260px;
        transform: translateX(-100%);
        z-index: 1100;
        transition: transform 0.3s ease;
        overflow-y: auto;
    }

    .sidebar.active {
        transform: translateX(0);
    }

    .sidebar-close {
        display: block;
        color: #fff;
        font-size: 1.3rem;
        padding: 10px;
    }

    .sidebar-overlay {
        display: none;
        background-color: rgba(0, 0, 0, 0.6);
        z-index: 1050;
        transition: opacity 0.3s ease;
        opacity: 0;
    }

    .sidebar-overlay.active {
        display: block;
        opacity: 1;
    }

    .topbar {
        left: 0;
        padding: 0 15px;
        height: 60px;
        justify-content: space-between;
        background-color: var(--sidebar-bg);
        border-bottom: 1px solid #222;
    }

    .topbar.active {
        left: 0;
    }

    .sidebar-toggle {
        display: block;
        position: static;
        font-size: 1.4rem;
        padding: 10px;
    }

    .topbar h4 {
        font-size: 1.1rem;
        text-align: center;
        flex: 1;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .topbar input {
        width: 150px;
        padding: 8px 8px 8px 35px;
        font-size: 0.9rem;
        border-radius: 6px;
    }

    .topbar .search-container i {
        font-size: 1rem;
        left: 12px;
    }

    .main-content {
        margin-left: 0;
        padding-top: 80px;
        padding-left: 15px;
        padding-right: 15px;
        padding-bottom: 20px;
    }

    .main-content.active {
        margin-left: 0;
    }

    .stat-card .card-body {
        padding: 15px;
        flex-direction: row;
        align-items: center;
        gap: 12px;
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        font-size: 1.3rem;
    }

    .stat-value {
        font-size: 1.4rem;
    }

    .stat-label {
        font-size: 0.85rem;
    }

    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table>:not(caption)>*>* {
        padding: 0.6rem 0.5rem;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    /* Hide less critical columns on mobile */
    .table th:nth-child(3), /* Date */
    .table td:nth-child(3),
    .table th:nth-child(4), /* Items */
    .table td:nth-child(4),
    .table th:nth-child(6), /* Payment */
    .table td:nth-child(6) {
        display: none;
    }

    .table th:nth-child(8), /* Actions */
    .table td:nth-child(8) {
        position: sticky;
        right: 0;
        background-color: var(--card-bg);
        z-index: 1;
        min-width: 80px;
    }

    .inventory-header {
        padding: 12px;
    }

    .inventory-title {
        font-size: 1.2rem;
    }

    .inventory-subtitle {
        font-size: 0.85rem;
    }

    .inventory-buttons {
        flex-direction: column;
        gap: 10px;
        margin-top: 12px;
    }

    .inventory-buttons .btn {
        width: 100%;
        padding: 10px;
        font-size: 0.9rem;
    }

    .search-categories-container {
        flex-direction: column;
        gap: 10px;
        max-width: 100%;
    }

    .search-categories-container .search-container {
        width: 100%;
    }

    .search-categories-container input {
        width: 100%;
        padding: 8px 8px 8px 35px;
        font-size: 0.9rem;
        border-radius: 6px;
    }

    .search-categories-container .dropdown {
        width: 100%;
    }

    .search-categories-container .btn {
        width: 100%;
        padding: 10px;
        font-size: 0.9rem;
        border-radius: 6px;
    }

    .pagination-container {
        flex-direction: column;
        align-items: center;
        gap: 12px;
        margin: 1.5rem 0;
    }

    .pagination-container p {
        order: 2;
        font-size: 0.85rem;
    }

    .pagination {
        order: 1;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 5px;
    }

    .pagination .page-link {
        padding: 6px 12px;
        font-size: 0.9rem;
        border-radius: 6px;
    }

    .modal-dialog {
        margin: 12px;
        max-width: 95%;
    }

    .modal-content {
        border-radius: 8px;
    }

    .modal-body {
        padding: 1.2rem;
    }

    .modal-footer .btn {
        padding: 8px 12px;
        font-size: 0.9rem;
    }

    .form-control-sm, .form-select-sm {
        padding: 8px 12px;
        font-size: 0.9rem;
        border-radius: 6px;
    }

    .customer-icon {
        width: 22px;
        height: 22px;
        font-size: 0.8rem;
    }

    .printer-icon, .bi-eye, .bi-trash {
        font-size: 1.1rem;
        padding: 6px;
    }

    #salesDropdown {
        right: 0;
        min-width: 280px;
        max-height: 350px;
        border-radius: 8px;
    }

    .sale-item {
        padding: 8px 10px;
        margin: 5px;
        font-size: 0.85rem;
    }

    .sale-item .mark-sale-read-btn {
        padding: 4px 8px;
        font-size: 0.8rem;
    }

    #salesHeader {
        padding: 8px 10px;
    }

    #salesFooter {
        padding: 8px 10px;
        font-size: 0.8rem;
    }
}

@media (max-width: 576px) {
    .topbar {
        padding: 0 12px;
        height: 56px;
    }

    .topbar input {
        display: none;
    }

    .sidebar-toggle {
        font-size: 1.3rem;
        padding: 8px;
    }

    .topbar h4 {
        font-size: 1rem;
    }

    .stat-card .card-body {
        flex-direction: column;
        text-align: center;
        padding: 12px;
    }

    .stat-icon {
        margin-bottom: 10px;
        width: 40px;
        height: 40px;
        font-size: 1.2rem;
    }

    .stat-value {
        font-size: 1.3rem;
    }

    .stat-label {
        font-size: 0.75rem;
    }

    .table>:not(caption)>*>* {
        padding: 0.5rem 0.4rem;
        font-size: 0.85rem;
    }

    .table th:nth-child(2), /* Customer */
    .table td:nth-child(2) {
        display: none;
    }

    .table th:nth-child(8), /* Actions */
    .table td:nth-child(8) {
        min-width: 70px;
    }

    .inventory-title {
        font-size: 1.1rem;
    }

    .inventory-subtitle {
        font-size: 0.8rem;
    }

    .inventory-buttons .btn {
        padding: 8px;
        font-size: 0.85rem;
    }

    .search-categories-container input {
        padding: 7px 7px 7px 30px;
        font-size: 0.85rem;
    }

    .search-categories-container .btn {
        padding: 8px;
        font-size: 0.85rem;
    }

    .pagination .page-link {
        padding: 5px 10px;
        font-size: 0.85rem;
    }

    .modal-body {
        padding: 1rem;
    }

    .modal-footer .btn {
        padding: 7px 10px;
        font-size: 0.85rem;
    }

    .form-control-sm, .form-select-sm {
        padding: 7px 10px;
        font-size: 0.85rem;
    }

    .customer-icon {
        width: 20px;
        height: 20px;
        font-size: 0.75rem;
    }

    .printer-icon, .bi-eye, .bi-trash {
        font-size: 1rem;
        padding: 5px;
    }

    #salesDropdown {
        min-width: 260px;
        max-height: 320px;
    }

    .sale-item {
        padding: 7px 8px;
        font-size: 0.8rem;
    }

    .sale-item .mark-sale-read-btn {
        padding: 3px 6px;
        font-size: 0.75rem;
    }
}

/* Ensure desktop styles don't interfere */
@media (min-width: 993px) {
    .sidebar {
        transform: translateX(0);
    }

    .sidebar-overlay {
        display: none !important;
    }

    .sidebar-close {
        display: none !important;
    }

    .sidebar-toggle {
        display: none !important;
    }

    .topbar {
        left: var(--sidebar-width);
    }

    .main-content {
        margin-left: var(--sidebar-width);
    }
}


    </style>
</head>
<body>
<!-- Sidebar Overlay -->
<div class="sidebar-overlay"></div>

<!-- Sidebar -->
<div class="sidebar">
    <button class="sidebar-close"><i class="bi bi-x-lg"></i></button>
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
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-house me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                <i class="bi bi-person me-2"></i>Accounts</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}" href="{{ route('admin.inventory.index') }}">
                <i class="bi bi-box me-2"></i>Inventory</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.sales.*') ? 'active' : '' }}" href="{{ route('admin.sales.index') }}">
                <i class="bi bi-cart me-2"></i>Sales</a></li>
            </ul>
        </div>
    </div>
    <div class="px-0 mb-0.5 mt-auto">
        <div class="sidebar-divider my-2"></div>
      <ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link text-secondary fw-semibold" href="{{ route('logout') }}" 
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right me-3"></i>Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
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
        <form class="d-flex w-100 w-md-auto d-mobile-none">
            <div class="search-container position-relative" style="width: 200px;">
                <i class="bi bi-search" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #fff;"></i>
                <input type="text" name="search" class="form-control form-control-sm" 
                       placeholder="Search orders..." 
                       value="{{ request()->query('search') }}"
                       style="background-color: #070c17ff; color: #fff; border: 1px solid #333; 
                              padding: 5px 5px 5px 30px; border-radius: 5px; width: 100%;">
            </div>
        </form>
 <!-- Sales Notifications -->
<div style="position: relative;">
  <button id="salesBell" class="topbar-icon position-relative" aria-haspopup="true" aria-expanded="false"
          aria-controls="salesDropdown" title="Sales Notifications" style="background:none; border:none; cursor:pointer; z-index:1000;">
 <i class="bi bi-bell fs-5 text-white" aria-hidden="true"></i>

    <!-- badge shows count; hidden when 0 -->
    <span id="salesCount" class="notification-badge rounded-circle" aria-live="polite" aria-atomic="true" hidden>0</span>
  </button>

  <div id="salesDropdown" class="dropdown-menu shadow-sm" role="region" aria-label="Sales Notifications"
       style="display:none; right:0; position:absolute; min-width:300px; max-height:380px; overflow-y:auto; z-index:1001;">
    <div id="salesHeader" class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
      <strong>Sales Notifications</strong>
      <button id="markAllSalesReadBtn" class="btn btn-sm btn-link">Mark all read</button>
    </div>
    <div id="salesList" class="list-group" style="max-height:300px; overflow:auto;"></div>
    <div id="salesFooter" class="px-3 py-2 border-top text-center small text-muted">Last updated: <span id="salesUpdated">—</span></div>
  </div>
</div>


        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="d-flex justify-content-center align-items-center rounded-circle" style="width:35px; height:35px; background-color:#070c17ff; color: #ffc107; margin-right:8px;">
                    <i class="bi bi-person-fill" style="font-size:20px;"></i>
                </div>
                <div class="d-flex flex-column">
                    <span class="d-none d-md-inline">{{ auth()->user()->name ?? 'Admin User' }}</span>
                    <small class="text-warning" style="font-size:0.75rem;">admin</small>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="dropdownUser">
                <li><a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right me-2"></i>Sign out</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Main Content -->
<main class="main-content">
    <div class="container-fluid">
        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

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
                            <div class="stat-value">$0</div>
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
                            <div class="stat-value">0</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-3 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px; background-color: #6b3f15ff; color: #c7a40aff;">
                            <i class="bi bi-clock-fill fs-4"></i>
                        </div>
                        <div>
                            <div class="stat-label">Pending</div>
                            <div class="stat-value">$0</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-4 h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="icon-wrapper d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px; background-color: purple; color: #fff;">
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
            <div class="card text-white mt-4" style="background-color: #000;">
                <div class="card-body">
                    <div class="inventory-header rounded" style="background-color: #000; color: #fff;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h1 class="inventory-title text-white">Sales Orders</h1>
                                <p class="inventory-subtitle" style="color: #5a5858ff;">View and manage all sales transactions</p>
                            </div>
                            <div class="inventory-buttons d-flex gap-2">
                                <div class="d-flex gap-2 mb-3">
                                    <button class="btn btn-warning d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addItemModal">
                                        <i class="bi bi-plus-lg me-1"></i> New Sale
                                    </button>
                                    <button class="btn d-flex align-items-center" onclick="exportSales()" style="background-color: #070c17ff; color: #fff; border: none;">
                                        <i class="bi bi-download me-1" style="color: #fff;"></i> Export
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #444; padding: 3px 10px;"></div>
                        <form action="{{ route('admin.sales.index') }}" method="GET" class="search-categories-container d-flex align-items-center gap-2 mt-4" style="max-width: 600px;">
                            <div class="search-container position-relative" style="width: 200px;">
                                <i class="bi bi-search" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #fff;"></i>
                                <input type="text" name="search" class="form-control form-control-sm" 
                                       placeholder="Search orders..." 
                                       value="{{ request()->query('search') }}"
                                       style="background-color: #070c17ff; color: #fff; border: 1px solid #333; 
                                              padding: 5px 5px 5px 30px; border-radius: 5px; width: 100%;">
                            </div>
                            <div class="dropdown">
                                <button class="btn dropdown-toggle d-flex align-items-center" type="button" id="statusDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #070c17ff; color: #fff; border: none; padding: 7px 12px; border-radius: 7px;">
                                    {{ request()->query('status', 'All Statuses') }} <i class="bi bi-funnel ms-1"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="statusDropdown">
                                    <li><a class="dropdown-item" href="{{ route('admin.sales.index', ['search' => request()->query('search'), 'date_filter' => request()->query('date_filter')]) }}">All Statuses</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.sales.index', ['status' => 'Completed', 'search' => request()->query('search'), 'date_filter' => request()->query('date_filter')]) }}">Completed</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.sales.index', ['status' => 'Pending', 'search' => request()->query('search'), 'date_filter' => request()->query('date_filter')]) }}">Pending</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.sales.index', ['status' => 'Cancelled', 'search' => request()->query('search'), 'date_filter' => request()->query('date_filter')]) }}">Cancelled</a></li>
                                </ul>
                            </div>
                            <div class="dropdown">
                                <button class="btn dropdown-toggle d-flex align-items-center" type="button" id="dateFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #070c17ff; color: #fff; border: none; padding: 7px 12px; border-radius: 7px;">
                                    {{ request()->query('date_filter', 'Last 30 Days') }} <i class="bi bi-calendar3 ms-1"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dateFilterDropdown">
                                    <li><a class="dropdown-item" href="{{ route('admin.sales.index', ['search' => request()->query('search'), 'status' => request()->query('status')]) }}">All Time</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.sales.index', ['date_filter' => 'Last 30 Days', 'search' => request()->query('search'), 'status' => request()->query('status')]) }}">Last 30 Days</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.sales.index', ['date_filter' => 'Last 7 Days', 'search' => request()->query('search'), 'status' => request()->query('status')]) }}">Last 7 Days</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.sales.index', ['date_filter' => 'Today', 'search' => request()->query('search'), 'status' => request()->query('status')]) }}">Today</a></li>
                                </ul>
                            </div>
                          
                        </form>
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
                            <tbody id="salesTableBody">
                                @forelse($sales as $sale)
                                    <tr data-id="{{ $sale->id }}">
                                        <td class="order-id">{{ $sale->order_id }}</td>
                                        <td class="customer"><span class="customer-icon"><i class="bi bi-person-fill"></i></span>{{ $sale->customer }}</td>
                                        <td class="date">{{ $sale->date ? $sale->date->format('Y-m-d') : 'N/A' }}</td>
                                        <td class="item">{{ $sale->items }}</td>
                                        <td class="text-success">${{ number_format($sale->total, 2) }}</td>
                                        <td class="payment">{{ $sale->payment }}</td>
                                        <td>
                                            @if($sale->status === 'Completed')
                                                <span class="badge bg-success bg-opacity-25 text-success"><i class="bi bi-check-circle me-1"></i> {{ $sale->status }}</span>
                                            @elseif($sale->status === 'Pending')
                                                <span class="badge bg-warning bg-opacity-25 text-warning"><i class="bi bi-clock me-1"></i> {{ $sale->status }}</span>
                                            @else
                                                <span class="badge bg-danger bg-opacity-25 text-danger"><i class="bi bi-x-circle me-1"></i> {{ $sale->status }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                           <i class="bi bi-eye text-info me-2" style="cursor: pointer;" title="View Details" onclick="viewSaleDetails({{ $sale->id }})"></i>

                                           
                                            <i class="bi bi-printer-fill printer-icon" style="cursor: pointer;" title="Print" onclick="window.print()"></i>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                            No sales records found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                      <!-- Table Footer -->
      <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
    <p class="footer-text">
        Showing {{ $sales->lastItem() }} of {{ $sales->total() }} Orders
    </p>

    <nav>
        <ul class="pagination mb-0">

            {{-- Previous Button --}}
            @if ($sales->onFirstPage())
                <li class="page-item disabled"><span class="page-link">Previous</span></li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $sales->previousPageUrl() }}">Previous</a>
                </li>
            @endif

            {{-- Page Numbers --}}
            @foreach ($sales->getUrlRange(1, $sales->lastPage()) as $page => $url)
                @if ($page == $sales->currentPage())
                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Next Button --}}
            @if ($sales->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $sales->nextPageUrl() }}">Next</a>
                </li>
            @else
                <li class="page-item disabled"><span class="page-link">Next</span></li>
            @endif

        </ul>
    </nav>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
            <div class="modal-header border-0">
                <h5 class="modal-title">Add New Sale</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="errorContainer" class="alert alert-danger d-none" role="alert">
                    <ul id="errorList" class="mb-0"></ul>
                </div>
                <form id="newSaleForm" method="POST" action="{{ route('admin.sales.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="customer" style="color:#ccc;">Customer</label>
                        <input type="text" class="form-control form-control-sm @error('customer') is-invalid @enderror" id="customer" name="customer" placeholder="Enter Customer Name" value="{{ old('customer') }}" required>
                        @error('customer')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="date" style="color:#ccc;">Date</label>
                        <input type="date" class="form-control form-control-sm @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="items" style="color:#ccc;">Items</label>
                        <input type="text" class="form-control form-control-sm @error('items') is-invalid @enderror" id="items" name="items" placeholder="Enter Items" value="{{ old('items') }}" required>
                        @error('items')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="total" style="color:#ccc;">Total</label>
                        <input type="number" class="form-control form-control-sm @error('total') is-invalid @enderror" id="total" name="total" placeholder="Enter Total" step="0.01" min="0" value="{{ old('total') }}" required>
                        @error('total')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="payment" style="color:#ccc;">Payment</label>
                        <select class="form-select form-select-sm @error('payment') is-invalid @enderror" id="payment" name="payment" required>
                            <option selected disabled>Select Payment</option>
                            <option value="PayPal" {{ old('payment') == 'PayPal' ? 'selected' : '' }}>PayPal</option>
                            <option value="Credit Card" {{ old('payment') == 'Credit Card' ? 'selected' : '' }}>Credit Card</option>
                            <option value="Cash" {{ old('payment') == 'Cash' ? 'selected' : '' }}>Cash</option>
                        </select>
                        @error('payment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="status" style="color:#ccc;">Status</label>
                        <select class="form-select form-select-sm @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option selected disabled>Select Status</option>
                            <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Cancelled" {{ old('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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

<!-- View Sale Details Modal -->
<div class="modal fade" id="viewSaleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
            <div class="modal-header border-0">
                <h5 class="modal-title">Sale Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="viewErrorContainer" class="alert alert-danger d-none" role="alert">
                    <span id="viewErrorMessage"></span>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color:#ccc;">Order ID</label>
                    <p id="viewOrderId" class="text-white"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color:#ccc;">Customer</label>
                    <p id="viewCustomer" class="text-white"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color:#ccc;">Date</label>
                    <p id="viewDate" class="text-white"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color:#ccc;">Items</label>
                    <p id="viewItems" class="text-white"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color:#ccc;">Total</label>
                    <p id="viewTotal" class="text-white"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color:#ccc;">Payment</label>
                    <p id="viewPayment" class="text-white"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color:#ccc;">Status</label>
                    <p id="viewStatus" class="text-white"></p>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Success Toast -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
    <div id="successToast" class="toast text-white bg-success" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-check-circle-fill me-2"></i>
                <span id="toastMessage">Sale added successfully!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Error Toast -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
    <div id="errorToast" class="toast text-white bg-danger" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <span id="errorToastMessage">An error occurred!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// Set up CSRF token for AJAX requests
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Mobile sidebar toggle functionality
const sidebarToggle = document.querySelector('.sidebar-toggle');
const sidebarClose = document.querySelector('.sidebar-close');
const sidebar = document.querySelector('.sidebar');
const topbar = document.querySelector('.topbar');
const mainContent = document.querySelector('.main-content');
const sidebarOverlay = document.querySelector('.sidebar-overlay');

sidebarToggle.addEventListener('click', function() {
    toggleSidebar();
});

sidebarClose.addEventListener('click', function() {
    closeSidebar();
});

sidebarOverlay.addEventListener('click', function() {
    closeSidebar();
});

function toggleSidebar() {
    sidebar.classList.toggle('active');
    topbar.classList.toggle('active');
    mainContent.classList.toggle('active');
    sidebarOverlay.classList.toggle('active');
}

function closeSidebar() {
    sidebar.classList.remove('active');
    topbar.classList.remove('active');
    mainContent.classList.remove('active');
    sidebarOverlay.classList.remove('active');
}

document.addEventListener('click', function(event) {
    const isClickInsideSidebar = sidebar.contains(event.target);
    const isClickInsideToggle = sidebarToggle.contains(event.target);
    if (!isClickInsideSidebar && !isClickInsideToggle && sidebar.classList.contains('active')) {
        closeSidebar();
    }
});

// Toast functions
function showSuccessToast(message) {
    document.getElementById('toastMessage').textContent = message;
    const toast = new bootstrap.Toast(document.getElementById('successToast'));
    toast.show();
}

function showErrorToast(message) {
    document.getElementById('errorToastMessage').textContent = message;
    const toast = new bootstrap.Toast(document.getElementById('errorToast'));
    toast.show();
}

// Clear form validation errors
function clearFormErrors() {
    document.getElementById('errorContainer').classList.add('d-none');
    document.getElementById('errorList').innerHTML = '';
    document.querySelectorAll('.form-control, .form-select').forEach(field => {
        field.classList.remove('is-invalid');
        const feedback = field.nextElementSibling;
        if (feedback && feedback.classList.contains('invalid-feedback')) {
            feedback.textContent = '';
        }
    });
}

// Display form validation errors
function displayFormErrors(errors) {
    const errorContainer = document.getElementById('errorContainer');
    const errorList = document.getElementById('errorList');
    errorContainer.classList.remove('d-none');
    errorList.innerHTML = '';
    Object.keys(errors).forEach(field => {
        const fieldElement = document.getElementById(field);
        if (fieldElement) {
            fieldElement.classList.add('is-invalid');
            const feedback = fieldElement.nextElementSibling;
            if (feedback && feedback.classList.contains('invalid-feedback')) {
                feedback.textContent = errors[field][0];
            }
        }
        errors[field].forEach(error => {
            const li = document.createElement('li');
            li.textContent = error;
            errorList.appendChild(li);
        });
    });
}

// Generate status badge HTML
function getStatusBadgeHtml(status) {
    if (status === 'Completed') {
        return '<span class="badge bg-success bg-opacity-25 text-success"><i class="bi bi-check-circle me-1"></i> ' + status + '</span>';
    } else if (status === 'Pending') {
        return '<span class="badge bg-warning bg-opacity-25 text-warning"><i class="bi bi-clock me-1"></i> ' + status + '</span>';
    } else {
        return '<span class="badge bg-danger bg-opacity-25 text-danger"><i class="bi bi-x-circle me-1"></i> ' + status + '</span>';
    }
}

// Add new sale submission
document.getElementById('newSaleForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.textContent;
    clearFormErrors();
    submitBtn.disabled = true;
    submitBtn.textContent = 'Saving...';
    submitBtn.classList.add('btn-loading');

    const formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('Submit response status:', response.status);
        if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const tbody = document.getElementById('salesTableBody');
            const noRecordsRow = tbody.querySelector('td[colspan="8"]');
            if (noRecordsRow) {
                noRecordsRow.parentElement.remove();
            }
            const newRow = document.createElement('tr');
            newRow.setAttribute('data-id', data.sale.id);
            newRow.innerHTML = `
                <td class="order-id">${data.sale.order_id}</td>
                <td class="customer"><span class="customer-icon"><i class="bi bi-person-fill"></i></span>${data.sale.customer}</td>
                <td class="date">${data.sale.date}</td>
                <td class="item">${data.sale.items}</td>
                <td class="text-success">$${parseFloat(data.sale.total).toFixed(2)}</td>
                <td class="payment">${data.sale.payment}</td>
                <td>${getStatusBadgeHtml(data.sale.status)}</td>
                <td class="text-end">
                    <i class="bi bi-eye text-info me-2" style="cursor: pointer;" title="View Details" onclick="viewSaleDetails(${data.sale.id})"></i>
                    <i class="bi bi-trash text-danger me-2" style="cursor: pointer;" title="Delete" onclick="deleteSale(${data.sale.id})"></i>
                    <i class="bi bi-printer-fill printer-icon" style="cursor: pointer;" title="Print"></i>
                </td>
            `;
            if (!form.querySelector('input[name="_method"]') || form.querySelector('input[name="_method"]').value !== 'PUT') {
                tbody.insertBefore(newRow, tbody.firstChild);
            } else {
                const existingRow = tbody.querySelector(`tr[data-id="${data.sale.id}"]`);
                if (existingRow) existingRow.replaceWith(newRow);
            }

            // Update stat cards
            updateStatCards();

            // Close modal and reset form
            bootstrap.Modal.getInstance(document.getElementById('addItemModal')).hide();
            form.reset();
            form.action = '{{ route("admin.sales.store") }}';
            form.method = 'POST';
            form.querySelector('input[name="_method"]')?.remove();
            showSuccessToast(data.message);
        } else {
            showErrorToast(data.message || 'Failed to save sale');
            if (data.errors) {
                displayFormErrors(data.errors);
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showErrorToast(error.message || 'An error occurred while saving the sale');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
        submitBtn.classList.remove('btn-loading');
    });
});

// Delete sale
function deleteSale(id) {
    if (confirm('Are you sure you want to delete this sale?')) {
        fetch(`{{ route('admin.sales.destroy', '') }}/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
            return response.json();
        })
        .then(data => {
            if (data.success) {
                document.querySelector(`tr[data-id="${id}"]`)?.remove();
                showSuccessToast(data.message);
                updateStatCards();
            } else {
                showErrorToast(data.message || 'Failed to delete sale');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showErrorToast('An error occurred while deleting the sale: ' + error.message);
        });
    }
}

// View sale details
function viewSaleDetails(id) {
    fetch("{{ url('admin/sales') }}/" + id, {
        headers: { "Accept": "application/json" }
    })
    .then(res => res.json())
    .then(data => {
        console.log("Fetched sale:", data);

        document.getElementById('viewOrderId').textContent = data.order_id;
        document.getElementById('viewCustomer').textContent = data.customer;
        document.getElementById('viewDate').textContent = data.date;
        document.getElementById('viewItems').textContent = data.items;
        document.getElementById('viewTotal').textContent = data.total;
        document.getElementById('viewPayment').textContent = data.payment;
        document.getElementById('viewStatus').textContent = data.status;

        new bootstrap.Modal(document.getElementById('viewSaleModal')).show();
    })
    .catch(err => console.error("Error fetching sale:", err));
}

// Update stat cards
function updateStatCards() {
    fetch('{{ route("admin.sales.stats") }}')
        .then(response => {
            if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
            return response.json();
        })
        .then(data => {
            document.querySelector('.stat-card-1 .stat-value').textContent = `$${data.total_sales}`;
            document.querySelector('.stat-card-2 .stat-value').textContent = data.total_orders;
            document.querySelector('.stat-card-3 .stat-value').textContent = `$${data.pending_sales}`;
        })
        .catch(error => console.error('Error updating stats:', error));
}

// Export sales
function exportSales() {
    fetch('{{ route("admin.sales.export") }}')
        .then(response => {
            if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
            return response.blob();
        })
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'sales_export.csv';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(url);
        })
        .catch(error => {
            console.error('Export error:', error);
            showErrorToast('Failed to export sales: ' + error.message);
        });
}

// Set today's date as default and reset modal title
document.addEventListener('DOMContentLoaded', function() {
    updateStatCards();
    const dateInput = document.getElementById('date');
    if (dateInput && !dateInput.value) {
        dateInput.value = new Date().toISOString().split('T')[0];
    }
});

// Reset form when modal is closed
document.getElementById('addItemModal').addEventListener('hidden.bs.modal', function() {
    const form = document.getElementById('newSaleForm');
    form.reset();
    form.action = '{{ route("admin.sales.store") }}';
    form.method = 'POST';
    form.querySelector('input[name="_method"]')?.remove();
    document.querySelector('#addItemModal .modal-title').textContent = 'Add New Sale';
    clearFormErrors();
    const dateInput = document.getElementById('date');
    if (dateInput) {
        dateInput.value = new Date().toISOString().split('T')[0];
    }
});

// Reset view modal when closed
document.getElementById('viewSaleModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('viewErrorContainer').classList.add('d-none');
    document.getElementById('viewOrderId').textContent = '';
    document.getElementById('viewCustomer').textContent = '';
    document.getElementById('viewDate').textContent = '';
    document.getElementById('viewItems').textContent = '';
    document.getElementById('viewTotal').textContent = '';
    document.getElementById('viewPayment').textContent = '';
    document.getElementById('viewStatus').textContent = '';
});

document.addEventListener('DOMContentLoaded', function() {
    const bell = document.getElementById('salesBell');
    const dropdown = document.getElementById('salesDropdown');
    const list = document.getElementById('salesList');
    const badge = document.getElementById('salesCount');
    const markAllBtn = document.getElementById('markAllSalesReadBtn');
    const footerTime = document.getElementById('salesUpdated');

    async function fetchSalesNotifications() {
        const res = await fetch("{{ route('admin.notifications.get') }}"); // your route
        const data = await res.json();

        list.innerHTML = '';
        const unreadCount = data.notifications.length;

        if (unreadCount === 0) {
            badge.hidden = true;
            list.innerHTML = '<div class="text-center text-muted py-3">No new sales notifications</div>';
        } else {
            badge.hidden = false;
            badge.textContent = unreadCount;

            data.notifications.forEach(notif => {
                const div = document.createElement('div');
                div.classList.add('sale-item');
                div.dataset.id = notif.id;
                div.innerHTML = `
                    <div class="sale-message">${notif.message}</div>
                    <button class="mark-sale-read-btn">Mark as read</button>
                `;

                div.querySelector('.mark-sale-read-btn').addEventListener('click', async (e) => {
                    e.stopPropagation();
                    await fetch(`/sales-notifications/read/${notif.id}`, {
                        method: 'POST',
                        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
                    });

                    div.style.opacity = '0';
                    div.style.transform = 'translateX(20px)';
                    setTimeout(() => div.remove(), 200);
                    updateBadgeCount();
                });

                list.appendChild(div);
            });
        }

        footerTime.textContent = new Date().toLocaleTimeString();
    }

    function updateBadgeCount() {
        const remaining = list.querySelectorAll('.sale-item').length;
        if (remaining === 0) badge.hidden = true;
        else badge.textContent = remaining;
    }

    markAllBtn.addEventListener('click', async () => {
        await fetch("/sales-notifications/mark-all-read", {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
        });

        list.innerHTML = '<div class="text-center text-muted py-3">No new sales notifications</div>';
        badge.hidden = true;
    });

    bell.addEventListener('click', () => {
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    });

    document.addEventListener('click', e => {
        if (!bell.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });

    fetchSalesNotifications();
    setInterval(fetchSalesNotifications, 10000);
});

function toggleSidebar() {
    sidebar.classList.toggle('active');
    topbar.classList.toggle('active');
    mainContent.classList.toggle('active');
    sidebarOverlay.classList.toggle('active');
    document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
}

function closeSidebar() {
    sidebar.classList.remove('active');
    topbar.classList.remove('active');
    mainContent.classList.remove('active');
    sidebarOverlay.classList.remove('active');
    document.body.style.overflow = '';
}
document.querySelectorAll('.sidebar-menu .nav-link').forEach(link => {
    link.addEventListener('click', () => {
        if (window.innerWidth <= 992) {
            closeSidebar();
        }
    });
});
bell.addEventListener('click', () => {
    setTimeout(() => {
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    }, 100);
});


</script>
</body>
</html>