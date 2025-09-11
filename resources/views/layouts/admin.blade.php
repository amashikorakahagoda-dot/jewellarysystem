<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - @yield('title', 'Admin Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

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
            .text-light-gray { color: #545454ff; }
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
        .sidebar-divider { border-top: 2px solid #333; margin:0px; padding:0px; }
        .sidebar-logout .nav-link { color: #070c17ff; transition: all 0.3s; }
        .sidebar-logout .nav-link:hover { color: #adb5bd; background-color: rgba(255, 255, 255, 0.05); }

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
            background-color: transparent;
            color: #545454ff;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 7px 15px;
            cursor: pointer;
            transition: color 0.3s, border-color 0.3s;
            font-size: 16px;
            width: auto;
        }
        .header-btn.active {
            color: #f1c40f;
            border-bottom: 2px solid yellow;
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
            color: #424242ff !important;
            margin-right: 5px;
        }
        td.contact-info,
        td:nth-child(3),
        td:nth-child(5) {
            color: #545454ff !important;
        }
        .customer-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .customer-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #fff;
            color: purple;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }
        .customer-name {
            color: #fff;
            font-weight: 500;
        }
        .customer-sub {
            color: #888;
            font-size: 0.85rem;
        }
        .contact-info i {
            margin-right: 5px;
        }
        td.spent {
            color: green;
            font-weight: 500;
        }
        .action-btn {
            border: none;
            padding: 5px 8px;
            border-radius: 5px;
            cursor: pointer;
            color: #fff;
        }
        .action-btn {
            background: none !important;
            border: none !important;
            padding: 0 !important;
            cursor: pointer;
        }
        .action-edit i {
            color: #007bff !important;
            font-size: 1.2rem;
        }
        .action-delete i {
            color: #dc3545 !important;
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
        .custom-input::placeholder {
            color: #888;
            opacity: 1;
        }
       /* Mobile optimizations */
@media (max-width: 768px) {
    .sidebar {
        width: 0;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .sidebar.active {
        width: var(--sidebar-width);
        overflow: visible;
    }

    /* Topbar adjustments */
    .topbar {
        left: 0;
        display: none;
    }
    .mobile-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 10px; /* Add some gap from the top/sidebar */
        padding: 10px;    /* Optional: make it a bit taller */
        background-color: #000; /* optional to match design */
        z-index: 1000;    /* stay above content */
    }

    .main-content {
        margin-left: 0;
        padding-top: 100px; /* Increased to include mobile topbar height + gap */
    }

    .inventory-header {
        padding: 10px;
    }

    .inventory-title {
        font-size: 1.3rem;
    }

    .d-mobile-none {
        display: none !important;
    }
    .d-mobile-flex {
        display: flex !important;
    }

    /* Table adjustments */
    .table-responsive {
        overflow-x: auto;
    }
    .table>:not(caption)>*>* {
        padding: 0.4rem 0.4rem;
        font-size: 0.85rem;
    }

    /* Buttons and layout adjustments */
    .inventory-buttons {
        flex-direction: column;
        gap: 8px;
        margin-top: 10px;
    }
    .inventory-buttons .btn {
        width: 100%;
        justify-content: center;
    }
    .search-categories-container {
        flex-direction: column;
    }
    .search-categories-container .btn {
        width: 100%;
        margin-top: 10px;
    }
    .pagination-container {
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }
    .pagination-container p {
        order: 2;
    }
    .pagination {
        order: 1;
    }

    .card {
        margin-bottom: 15px;
    }
    .table th:nth-child(3),
    .table td:nth-child(3),
    .table th:nth-child(6),
    .table td:nth-child(6) {
        display: none;
    }
    .table th:nth-child(7),
    .table td:nth-child(7) {
        position: sticky;
        right: 0;
        background-color: #000;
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
            .card-body { padding: 1rem; }
            .page-title { font-size: 1.4rem; }
        }
   .notification-panel a.dropdown-item {
    background-color: #fff; /* White background */
    color: #000;            /* Black text */
    font-weight: bold;      /* Bold text */
    padding: 10px;          /* Optional padding for spacing */
    display: block;         /* Ensure full width clickable */
    text-decoration: none;  /* Remove underline */
}
.notification-panel h6.mb-0 {
    color: #edc309ff;       /* Black text */
    font-weight: bold;  /* Bold font */
    margin: 0;          /* Ensure no extra margin if needed */
}

.notification-panel a.dropdown-item:hover {
    background-color: #f1f1f1; /* Hover effect */
}

    </style>
</head>
<body>
<!-- Mobile Topbar -->
<div class="mobile-topbar">
    <div class="d-flex align-items-center">
        <button class="btn btn-dark me-2" id="mobileSidebarToggle"><i class="bi bi-list"></i></button>
        <h5 class="mb-0 text-white">AccountsManagement(Super Admin)</h5>
    </div>
    <div class="d-flex align-items-center">
        <div class="topbar-icon me-2" style="background: none;">
            <i class="bi bi-bell fs-5 text-white"></i>
            <span class="notification-badge d-inline-block rounded-circle" style="width: 10px; height: 10px; background-color: #ffc107; position: absolute; top: 0; right: 0;"></span>
        </div>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUserMobile" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="d-flex justify-content-center align-items-center rounded-circle" style="width:35px; height:35px; background-color:#070c17ff; color: #ffc107;">
                    <i class="bi bi-person-fill" style="font-size:20px;"></i>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="dropdownUserMobile">
                <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-right me-2"></i>Sign out</a></li>
            </ul>
        </div>
    </div>
</div>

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
                    <small>Super Admin Panel</small>
                </div>
            </div>
        </div>
        <div class="sidebar-menu px-2">
            <ul class="nav flex-column">
               <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-house me-2"></i>Dashboard</a></li>
                 <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.vendors.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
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
<div class="topbar d-flex align-items-center justify-content-between px-3 px-lg-4">
    <div class="d-flex align-items-center">
        <button class="btn btn-dark d-lg-none me-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <h4 class="mb-0 text-white d-none d-lg-block">Accounts Management(Super Admin)</h4>
    </div>
    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
          <form class="d-flex w-100 w-md-auto d-mobile-none align-items-center gap-2" role="search">
    <div class="search-container" style="position: relative; display: inline-block;">
        <input type="text" name="search" class="search-input form-control form-control-sm" 
               placeholder="Search ..." 
               aria-label="Search customers"
               value="{{ request()->query('search') }}"
               style="background-color: #070c17ff; color: #fff; border: 1px solid #333; padding: 5px 5px 5px 28px; border-radius: 5px; width: 200px;">
    </div>
</form>
<!-- Notification Bell -->
<div class="topbar-icon position-relative me-3" style="cursor:pointer;" id="notificationBell">
    <i class="bi bi-bell fs-4 text-white"></i>
    @if($unreadCount > 0)
        <span class="position-absolute top-0 start-100 translate-middle d-flex justify-content-center align-items-center rounded-circle notification-badge" 
              style="background:#FFD700; color:#000; width:14px; height:14px; font-size:10px; border:none; padding:0;">
            {{ $unreadCount }}
        </span>
    @endif
</div>


<!-- Notification Dropdown (Floating White Panel) -->
<div class="notification-panel shadow rounded" id="notificationDropdown" style="display:none; position:absolute; right:20px; top:60px; width:350px; max-height:400px; overflow-y:auto; background:#fff; z-index:1000;">
    <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
        <h6 class="mb-0">Vendor Notifications</h6>
        @if($unreadCount > 0)
            <button class="btn btn-sm btn-outline-primary" id="markAllRead">Mark all read</button>
        @endif
    </div>
    <div id="notificationItems">
        @forelse($vendorNotifications as $notification)
            <a href="#" class="dropdown-item {{ $notification->is_read ? '' : 'fw-bold' }}">
                {{ $notification->message }}
                <small class="text-muted d-block">{{ $notification->created_at->diffForHumans() }}</small>
            </a>
        @empty
            <span class="dropdown-item text-muted">No notifications</span>
        @endforelse
    </div>
</div>



               <!--user dropdown-->
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="d-flex justify-content-center align-items-center rounded-circle" 
                     style="width:35px; height:35px; background-color:#070c17ff; color: #ffc107; margin-right:8px;">
                    <i class="bi bi-person-fill" style="font-size:20px;"></i>
                </div>
        @php
    use App\Models\User;

    // Get the latest registered superadmin
    $superAdmin = User::where('role', 'super_admin')
                      ->orderBy('created_at', 'desc')
                      ->first();
@endphp

<div class="d-flex flex-column">
    @if($superAdmin)
        <span class="d-none d-md-inline">{{ $superAdmin->name }}</span>
        <small class="text-warning" style="font-size:0.75rem;">superadmin</small>
    @else
        <span class="d-none d-md-inline">Super Admin</span>
        <small class="text-warning" style="font-size:0.75rem;">superadmin</small>
    @endif
</div>
</a>

<ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="dropdownUser">
    <li>
        <a class="dropdown-item" href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right me-2"></i>Sign out
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </li>
</ul>
    </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<main class="main-content">
    @yield('content')
</main>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
<script>
const bell = document.getElementById('notificationBell');
const dropdown = document.getElementById('notificationDropdown');
const markAllReadBtn = document.getElementById('markAllRead');

// Toggle the floating panel
bell.addEventListener('click', function(e) {
    e.stopPropagation();
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
});

// Mark all notifications as read
if (markAllReadBtn) {
    markAllReadBtn.addEventListener('click', function(e) {
        e.preventDefault();
        fetch("{{ route('admin.notifications.markRead') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const badge = bell.querySelector('.notification-badge');
                if (badge) badge.remove();

                document.querySelectorAll('#notificationItems .fw-bold').forEach(el => el.classList.remove('fw-bold'));
                markAllReadBtn.remove();
            }
        });
    });
}

// Close panel when clicking outside
document.addEventListener('click', function(e) {
    if (!bell.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.style.display = 'none';
    }
});


</script>
</body>
</html>