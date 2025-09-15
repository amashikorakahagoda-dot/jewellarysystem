<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <meta name="csrf-token" content="{{ csrf_token() }}">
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

    .sidebar-toggle {
        background: none;
        border: none;
        color: #fff;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 0;
        display: none;
    }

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

        .dashboard-card {
            background-color: #1b1f27;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 30px;
            max-width: 600px;
            margin: auto;
        }

        .card-header-custom h6 {
            color: var(--text-light);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            font-size: 1.2rem;
        }

        .form-label {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            background-color: rgba(255,255,255,0.05);
            border: 1px solid #444;
            color: var(--text-light);
            padding: 8px 12px;
            border-radius: 6px;
        }

        .form-control::placeholder {
            color: rgba(255,255,255,0.5);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            background-color: rgba(255,255,255,0.1);
            box-shadow: 0 0 0 0.25rem rgba(255,158,26,0.25);
            color: var(--text-light);
        }

        .btn-primary {
            background-color: var(--accent);
            border: none;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--accent-hover);
            transform: translateY(-2px);
        }

        #storeSuccess {
            margin-top: 20px;
            text-align: center;
        }

        .d-mobile-none {
            display: block;
        }

        /* Mobile Styles */
        @media (max-width: 991.98px) {
            .sidebar {
                left: -100%;
                width: 280px;
            }

            .sidebar.mobile-open {
                left: 0;
            }

            .sidebar-overlay {
                display: none;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .topbar {
                left: 0;
                padding: 0 15px;
            }

            .sidebar-toggle {
                display: block;
            }

            .main-content {
                margin-left: 0;
                padding: 80px 15px 20px;
            }

            .dashboard-card {
                padding: 20px;
                margin: 0 auto;
                max-width: 100%;
            }

            .card-header-custom h6 {
                font-size: 1.1rem;
            }

            .d-mobile-none {
                display: none !important;
            }

            .topbar h4 {
                font-size: 1.1rem;
            }

            .topbar .d-flex.align-items-center.ms-auto {
                gap: 10px;
            }

            .form-control, .form-select {
                font-size: 16px; /* Prevent zoom on iOS */
            }

            .btn {
                padding: 10px 15px;
                font-size: 14px;
            }

            .d-flex.justify-content-end.gap-2 {
                flex-direction: column;
                gap: 10px;
            }

            .d-flex.justify-content-end.gap-2 .btn {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .dashboard-card {
                padding: 15px;
            }

            .topbar {
                padding: 0 10px;
            }

            .main-content {
                padding: 80px 10px 20px;
            }

            .card-header-custom h6 {
                font-size: 1rem;
            }

            .form-label {
                font-size: 0.85rem;
            }

            .topbar h4 {
                font-size: 1rem;
            }

            .sidebar-header h5 {
                font-size: 1rem;
            }

            .sidebar-header small {
                font-size: 0.75rem;
            }

            .notification-dropdown {
                width: calc(100vw - 20px) !important;
                right: 10px !important;
            }
        }

        /* Mobile Search */
        .mobile-search {
            display: none;
            padding: 10px 15px;
            background-color: #070c17ff;
            border-bottom: 1px solid #333;
        }

        @media (max-width: 991.98px) {
            .mobile-search {
                display: block;
                position: fixed;
                top: var(--topbar-height);
                left: 0;
                right: 0;
                z-index: 998;
            }

            .main-content {
                padding-top: 120px; /* Account for mobile search */
            }
        }

        /* Notification dropdown mobile adjustments */
        @media (max-width: 576px) {
            #notificationDropdown {
                width: calc(100vw - 20px) !important;
                right: 10px !important;
                max-height: 300px !important;
            }
        }

        /* Better touch targets for mobile */
        @media (max-width: 991.98px) {
            .topbar-icon {
                min-height: 44px;
                min-width: 44px;
            }

            .sidebar-menu .nav-link {
                padding: 15px;
                min-height: 44px;
            }

            .btn {
                min-height: 44px;
            }
        }

        /* Responsive form adjustments */
        @media (max-width: 768px) {
            .input-group-text {
                min-width: auto;
                padding: 8px 10px;
            }

            .input-group .form-control {
                min-width: 0;
            }
        }

        /* Landscape phone adjustments */
        @media (max-width: 896px) and (orientation: landscape) {
            .main-content {
                padding-top: 70px;
            }

            .mobile-search {
                display: none;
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
           <!-- Desktop search -->
<input type="text" id="desktopSearch" class="form-control form-control-sm text-white border-0" 
       placeholder="Search..." style="min-width: 150px; background-color: #070c17ff;">
        </form>

    <!-- Notification Icon -->
<div class="topbar-icon position-relative" style="background: none; cursor:pointer;" id="notificationIcon">
    <i class="bi bi-bell fs-5 text-white"></i>
    @if($unreadCount > 0)
        <span class="notification-badge d-inline-block rounded-circle text-dark fw-bold" 
              style="min-width: 18px; height: 18px; background-color: #ffc107; position: absolute; 
                     top: -5px; right: -5px; font-size: 12px; line-height: 18px; text-align:center;">
            {{ $unreadCount }}
        </span>
    @endif
</div>

<!-- Notification Dropdown -->
<div id="notificationDropdown"
     class="shadow-lg"
     style="display:none; position:absolute; top:40px; right:0; background:#1c1c1c; color:#fff; width:280px;
            z-index:1000; border-radius:10px; max-height:350px; overflow-y:auto; font-family:Arial, sans-serif;">

    <div class="p-3 border-bottom" style="border-color:#333; font-weight:600; font-size:16px;">
        Notifications
    </div>

    <div id="notificationList">
        @forelse($notifications as $notification)
            <div class="px-3 py-2 mb-1 rounded notification-item" 
                 style="background:#2a2a2a; transition: background 0.3s; cursor:pointer;">
                {{ $notification->message }}
                <span class="text-muted d-block" style="font-size:12px; margin-top:3px;">
                    {{ $notification->created_at->diffForHumans() }}
                </span>
            </div>
        @empty
            <div class="px-3 py-2 text-center text-muted" style="font-size:14px;">
                No notifications found.
            </div>
        @endforelse
    </div>

    <div class="text-center p-2 border-top" style="border-color:#333;">
        <a href="javascript:void(0);" id="readMoreBtn" 
           class="text-warning fw-semibold" 
           style="text-decoration:none; display:inline-block; padding:6px 12px; border:1px solid #ffc107; 
                  border-radius:5px; transition: all 0.3s;">
            Read More
        </a>
    </div>


    </div>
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
<main class="main-content" id="mainContent">
    <div class="container-fluid">
        <div class="row">

    <div class="container">
        <div class="dashboard-card">
            <div class="card-header-custom">
                <h6><i class="fas fa-plus-circle"></i> Add New Store</h6>
            </div>

            <form id="addStoreForm">
                @csrf
                <!-- Store Name -->
                <div class="mb-3">
                    <label class="form-label">Store Name</label>
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Enter store name" required>
                </div>

                <!-- Monthly Revenue -->
                <div class="mb-3">
                    <label class="form-label">Monthly Revenue ($)</label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" name="monthly_revenue" class="form-control form-control-sm" placeholder="0.00" step="0.01" required>
                    </div>
                </div>

                <!-- Growth (%) -->
                <div class="mb-3">
                    <label class="form-label">Growth (%)</label>
                    <div class="input-group">
                        <input type="number" name="growth" class="form-control form-control-sm" placeholder="0.00" step="0.01" required>
                        <span class="input-group-text">%</span>
                    </div>
                </div>

                <!-- Status -->
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select form-select-sm" required>
                        <option value="">Select Status</option>
                        <option value="On Target">On Target</option>
                        <option value="Below Target">Below Target</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-sm">+ Add Store</button>
                </div>
            </form>

            <!-- Success Message -->
            <div id="storeSuccess" class="alert alert-success" style="display:none;">
                <i class="fas fa-check-circle me-2"></i> Store added successfully!
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#addStoreForm').submit(function(e) {
                e.preventDefault();
                let formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('superadmin.superadmin.store.add') }}",
                    method: "POST",
                    data: formData,
                    success: function(response) {
                        if(response.success) {
                            $('#storeSuccess').fadeIn(500).delay(2500).fadeOut(500);
                            $('#addStoreForm')[0].reset();
                        }
                    },
                    error: function(xhr) {
                        let msg = xhr.responseJSON?.message || "Something went wrong!";
                        alert("Error: " + msg);
                    }
                });
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
    const icon = document.getElementById('notificationIcon');
    const dropdown = document.getElementById('notificationDropdown');
    let page = 1; // for "Read More" pagination

    if(icon) {
        icon.addEventListener('click', function(e) {
            e.stopPropagation(); 
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';

            // Mark notifications as read
            fetch('{{ route("superadmin.superadmin.notifications.markRead") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    const badge = icon.querySelector('.notification-badge');
                    if(badge) badge.remove();
                }
            });
        });

        // Close dropdown if clicked outside
        document.addEventListener('click', function() {
            dropdown.style.display = 'none';
        });

        // 🔄 Auto refresh notifications every 20s
        function refreshNotifications(reset = false) {
            if(reset) page = 1; // reset pagination when auto-refresh
            fetch('{{ route("superadmin.notifications.unreadCount") }}')
                .then(res => res.json())
                .then(data => {
                    // update badge
                    let badge = icon.querySelector('.notification-badge');
                    if(data.unread > 0) {
                        if(!badge) {
                            badge = document.createElement('span');
                            badge.className = 'notification-badge d-inline-block rounded-circle text-dark fw-bold';
                            badge.style = "min-width:18px;height:18px;background-color:#ffc107;position:absolute;top:-5px;right:-5px;font-size:12px;line-height:18px;text-align:center;";
                            icon.appendChild(badge);
                        }
                        badge.textContent = data.unread;
                    } else if(badge) {
                        badge.remove();
                    }

                    // update dropdown content
                    const dropdown = document.getElementById('notificationDropdown');
                    if(dropdown) {
                        let html = '';
                        data.latest.forEach(n => {
                            html += `<div class="p-2 mb-1 border-bottom" style="border-color:#444;">${n.message}</div>`;
                        });
                        html += `
                            <div class="text-center mt-2">
                                <a href="javascript:void(0);" id="readMoreBtn" class="text-warning fw-semibold" style="text-decoration:none;">
                                    Read More
                                </a>
                            </div>
                        `;
                        dropdown.innerHTML = html;

                        // Add event listener for Read More
                        const readMoreBtn = document.getElementById('readMoreBtn');
                        if(readMoreBtn) {
                            readMoreBtn.addEventListener('click', function() {
                                page++;
                                fetch(`/superadmin/notifications/load?page=${page}`)
                                    .then(res => res.json())
                                    .then(data => {
                                        if(data.notifications.length > 0) {
                                            data.notifications.forEach(n => {
                                                const div = document.createElement('div');
                                                div.className = "p-2 mb-1 border-bottom";
                                                div.style.borderColor = "#444";
                                                div.textContent = n.message;
                                                dropdown.insertBefore(div, readMoreBtn.parentElement);
                                            });
                                        } else {
                                            readMoreBtn.remove(); // no more notifications
                                        }
                                    });
                            });
                        }
                    }
                });
        }

        // refreshNotifications();
        // setInterval(() => refreshNotifications(true), 20000);
    }
});

// Mobile sidebar toggle functionality
const sidebar = document.getElementById('sidebar');
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebarOverlay = document.getElementById('sidebarOverlay');
const topbar = document.getElementById('topbar');
const mainContent = document.getElementById('mainContent');

function toggleSidebar() {
    sidebar.classList.toggle('mobile-open');
    sidebarOverlay.classList.toggle('show');
    document.body.style.overflow = sidebar.classList.contains('mobile-open') ? 'hidden' : '';
}

if (sidebarToggle) {
    sidebarToggle.addEventListener('click', toggleSidebar);
}

if (sidebarOverlay) {
    sidebarOverlay.addEventListener('click', toggleSidebar);
}

// Close sidebar when clicking on a link (for mobile)
document.querySelectorAll('.sidebar-menu .nav-link').forEach(link => {
    link.addEventListener('click', () => {
        if (window.innerWidth < 992) {
            toggleSidebar();
        }
    });
});

// Handle window resize
window.addEventListener('resize', function() {
    if (window.innerWidth >= 992) {
        sidebar.classList.remove('mobile-open');
        sidebarOverlay.classList.remove('show');
        document.body.style.overflow = '';
    }
});

// Prevent body scroll when sidebar is open on mobile
document.addEventListener('touchmove', function(e) {
    if (sidebar.classList.contains('mobile-open') && !sidebar.contains(e.target)) {
        e.preventDefault();
    }
}, { passive: false });
    </script>
</body>
</html>