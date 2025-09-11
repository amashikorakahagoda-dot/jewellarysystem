<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Luxury Gems - Add Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    :root {
            --sidebar-width: 240px;
            --topbar-height: 70px;
            --mobile-topbar-height: 60px;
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

        /* Desktop Topbar */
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

        /* Mobile Topbar */
        .mobile-topbar {
            height: var(--mobile-topbar-height);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background-color: #000;
            z-index: 1100;
            display: none;
            align-items: center;
            justify-content: space-between;
            padding: 0 15px;
            border-bottom: 1px solid #222;
        }

        /* Mobile Search */
        .mobile-search {
            position: fixed;
            top: var(--mobile-topbar-height);
            left: 0;
            right: 0;
            background-color: #000;
            padding: 10px 15px;
            z-index: 1099;
            display: none;
            border-bottom: 1px solid #222;
        }

        
.main-content {
    margin-left: var(--sidebar-width); /* leave space for sidebar */
    margin-top: calc(var(--topbar-height) + 10px);  /* leave space for topbar */
    padding: 30px;
    min-height: calc(100vh - var(--topbar-height));
    transition: margin 0.3s ease;
}


    .card {
      background-color: #000000ff;
      border: none;
      border-radius: 10px;
      padding: 20px;
    }
     
    .card label {
    color: #fff;
    font-weight: 500;
}
    .form-control, .form-select {
      background-color: #252835;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 10px;
    }


    .btn-cancel {
      background-color: #252835;
      color: #fff;
      border-radius: 8px;
      border: none;
      padding: 8px 16px;
    }

    .btn-add {
      background-color: #ffc107;
      color: #000;
      border-radius: 8px;
      border: none;
      padding: 8px 16px;
    }

    .btn-draft {
      background-color: #3578e5;
      color: #fff;
      border-radius: 8px;
      border: none;
      padding: 8px 16px;
    }
.user-info-card {
    display: flex;
    align-items: flex-start; /* aligns avatar with top of text */
    gap: 15px;
    padding: 10px 15px;
    border-radius: 10px;
    background-color: #000;
    color: #fff;
    width: fit-content;
    font-family: Arial, sans-serif;
}

.avatar {
    width: 40px;
    height: 40px;
    background-color: #ffc107;
    color: #000;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    font-weight: bold;
    font-size: 16px;
    flex-shrink: 0; /* keeps avatar size fixed */
}

.user-details {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.user-details .name {
    font-weight: bold;
    font-size: 14px;
}

.user-details .role {
    color: #ffc107;
    font-size: 12px;
}

.user-details .timestamp {
    font-size: 11px;
    margin: 0;
    color: #ccc;
}

    /* Keep button colors on click/focus */
.btn-cancel:focus,
.btn-cancel:active,
.btn-cancel:hover {
    background-color: #252835 !important;
    color: #fff !important;
    box-shadow: none !important;
}

.btn-add:focus,
.btn-add:active,
.btn-add:hover {
    background-color: #ffc107 !important;
    color: #000 !important;
    box-shadow: none !important;
}

.btn-draft:focus,
.btn-draft:active,
.btn-draft:hover {
    background-color: #3578e5 !important;
    color: #fff !important;
    box-shadow: none !important;
}

/* ------------------ MOBILE VIEW ADJUSTMENTS ------------------ */
@media (max-width: 768px) {
  /* Hide desktop topbar on mobile */
.topbar {
    display: none !important;
}

/* Show mobile topbar */
.mobile-topbar {
    display: flex !important;
    position: fixed;       /* keep at top */
    top: 0;
    left: 0;
    right: 0;
    height: 50px;          /* adjust as needed */
    z-index: 1100;         /* above sidebar */
    padding: 0 10px;
    align-items: center;
    justify-content: space-between;
}

/* Mobile search inside topbar (hidden by default) */
.mobile-search {
    display: none;         /* toggle with JS */
    position: absolute;    /* optional for overlay */
    top: 50px;             /* below topbar */
    left: 0;
    right: 0;
    padding: 5px 10px;
    z-index: 1101;         /* above sidebar */
}

/* Sidebar positioning */
.sidebar {
    position: fixed;
    top: 50px;             /* below mobile topbar */
    left: -240px;          /* hidden by default */
    width: 240px;
    height: calc(100% - 50px); /* full height minus topbar */
    transition: left 0.3s ease;
    z-index: 1050;         /* under topbar */
}

.sidebar.mobile-active {
    left: 0;
}

/* Sidebar overlay */
.sidebar-overlay {
    position: fixed;
    top: 50px;              /* below topbar */
    left: 0;
    width: 100%;
    height: calc(100% - 50px);
    display: none;
    z-index: 1040;          /* under sidebar */
}

.sidebar-overlay.active {
    display: block;
}

 /* Define mobile topbar height as a variable for convenience */
:root {
    --mobile-topbar-height: 50px; /* adjust if your topbar height is different */
}

/* Main content on mobile */
.main-content {
    margin-left: 0 !important;  
    margin-top: var(--mobile-topbar-height) !important; /* starts below topbar */
    padding: 15px !important;
}

    /* Form adjustments */
    .row {
        gap: 20px 0 !important; /* Reduce gaps on mobile */
    }

    .row > div {
        max-width: 100% !important; /* Full width on mobile */
    }

    .col-md-6 {
        flex: 0 0 100%;
        max-width: 100%;
    }

    /* Card adjustments */
    .card {
        padding: 15px;
    }

    /* Action buttons stacked */
    .mt-4.d-flex {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
    }
    .mt-4.d-flex button,
    .mt-4.d-flex a {
        width: 100% !important;
        margin: 0 !important;
    }

    /* User info card adjustments */
    .user-info-card {
        width: 100%;
        flex-direction: row;
        align-items: center;
    }

    /* Form labels and inputs */
    .form-label {
        font-size: 14px;
    }

    .form-control, .form-select {
        font-size: 16px; /* Prevents zoom on iOS */
    }

    /* Typography adjustments */
    .card h5 {
        font-size: 1.1rem;
    }
}

/* Additional mobile-specific utilities */
@media (max-width: 768px) {
    .d-mobile-none { 
        display: none !important; 
    }
    
    .d-mobile-flex { 
        display: flex !important; 
    }
    
    .d-mobile-block { 
        display: block !important; 
    }
}

/* Ensure mobile overlay works properly */
@media (max-width: 768px) {
    .sidebar-overlay {
        display: none;
    }
    .sidebar-overlay.active {
        display: block !important;
        opacity: 1;
    }
}
  </style>
</head>
<body>
    
<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Mobile Topbar -->
<div class="mobile-topbar" id="mobileTopbar">
    <div class="d-flex align-items-center">
        <button class="btn btn-outline-light btn-sm me-2" id="mobileSidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <h6 class="mb-0 text-white">Admin Dashboard</h6>
    </div>
    <div class="d-flex align-items-center gap-2 position-relative">
        <!-- Notification Bell for Mobile -->
        <div class="topbar-icon position-relative d-flex justify-content-center align-items-center"
             style="background: none; width: 30px; height: 30px; cursor:pointer;" id="mobileNotificationBell">
            <i class="bi bi-bell fs-6 text-white"></i>
            <span class="notification-badge d-inline-block rounded-circle"
                  style="width: 8px; height: 8px; background-color: #ffc107; position: absolute; top: 2px; right: 2px; display:none;"></span>
        </div>

        <!-- Mobile Notification Dropdown -->
        <div id="mobileNotificationDropdown" class="dropdown-menu p-2"
             style="min-width: 250px; display:none; position:absolute; top:35px; right:0; background:#fff; box-shadow:0 2px 8px rgba(0,0,0,0.2); z-index:1050;">
            <h6 class="mb-2">Event Notifications</h6>
            <ul id="mobileNotificationList" class="list-unstyled mb-0"></ul>
        </div>

        <!-- User Avatar for Mobile -->
        <div class="d-flex justify-content-center align-items-center rounded-circle mobile-profile"
             style="width:30px; height:30px; background-color:#070c17ff; color:#ffc107; cursor:pointer;">
            <i class="bi bi-person-fill" style="font-size:16px;"></i>
        </div>

        <!-- Mobile Profile Dropdown -->
        <ul class="dropdown-menu dropdown-menu-dark" id="mobileProfileDropdown"
            style="display:none; position:absolute; top:35px; right:0; z-index:1050;">
            <li>
                <a class="dropdown-item" href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">
                   <i class="bi bi-box-arrow-right me-2"></i>Sign out
                </a>
                <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        </ul>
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
    <a class="nav-link sidebar-logout" href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       <i class="bi bi-box-arrow-right me-2"></i>Logout
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</li>
        </ul>
    </div>
</div>

<!-- Desktop Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4" id="topbar">
    <div class="d-flex align-items-center">
        <h4 class="mb-0 text-white">Admin Dashboard</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <!-- Search Box -->
     <form class="d-flex w-100 w-md-auto d-mobile-none align-items-center gap-2" 
      action="{{ route('admin.inventory.index') }}" method="GET">
    <input type="text" name="search" class="search-input form-control form-control-sm" 
           placeholder="Search products..." 
           value="{{ request()->query('search') }}"
           style="background-color: #070c17ff; color: #fff; border: 1px solid #333; padding: 5px 5px 5px 10px; border-radius: 5px; width: 200px;">
   
</form>

       <div class="topbar-icon position-relative" id="notificationBell" style="background: none; cursor:pointer;">
    <i class="bi bi-bell fs-5 text-white"></i>
    <span id="notificationBadge" class="notification-badge d-inline-block rounded-circle"
          style="width: 10px; height: 10px; background-color: #ffc107; position: absolute; top: 0; right: 0; display:none;"></span>
</div>

<!-- Dropdown -->
<div id="notificationDropdown" class="dropdown-menu dropdown-menu-end p-2" style="min-width: 250px; display:none; position:absolute; right:0; background:#fff; box-shadow:0 2px 8px rgba(0,0,0,0.2);">
    <h6 class="mb-2">Event Notifications</h6>
    <ul id="notificationList" class="list-unstyled mb-0"></ul>
</div>


        <!-- User Dropdown -->
<div class="dropdown">
    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
        <div class="d-flex justify-content-center align-items-center rounded-circle" 
             style="width:35px; height:35px; background-color:#070c17ff; color: #ffc107; margin-right:8px;">
            <i class="bi bi-person-fill" style="font-size:20px;"></i>
        </div>
        <div class="d-flex flex-column">
            <!-- Display logged-in user's name -->
            <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'User' }}</span>
            <!-- Display logged-in user's role -->
            <small class="text-warning" style="font-size:0.75rem;">{{ Auth::user()->role ?? 'role' }}</small>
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


    <!-- Main Content -->
    <div class="main-content flex-grow-1">
      <!-- Add Product Card -->
      <div class="card">
     <div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="mb-0 text-white">
    <i class="bi bi-arrow-left me-2"></i> Add New Event
  </h5>
<small class="text-secondary" id="currentDateTime"></small>


</div>
<form action="{{ route('admin.dashboard.events.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Event Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Time (Optional)</label>
                <input type="time" name="time" class="form-control">
            </div>

       <div class="d-flex gap-2 mt-2"> <!-- flex container for buttons -->
    <button type="submit" class="btn btn-warning">Save Event</button>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-warning">Back</a>
</div>


        </form>
</div>
</div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    
    document.addEventListener('DOMContentLoaded', function() {
    const mobileBell = document.getElementById('mobileNotificationBell');
    const mobileDropdown = document.getElementById('mobileNotificationDropdown');
    const mobileList = document.getElementById('mobileNotificationList');
    const mobileBadge = mobileBell.querySelector('.notification-badge');

    const mobileProfile = document.querySelector('.mobile-profile');
    const mobileProfileDropdown = document.getElementById('mobileProfileDropdown');

    // Fetch mobile notifications
    async function fetchMobileNotifications() {
        try {
            const res = await fetch("{{ route('admin.admin.event.notifications') }}");
            const data = await res.json();

            // Badge visibility
            mobileBadge.style.display = data.unread_count > 0 ? 'inline-block' : 'none';

            // Populate list
            mobileList.innerHTML = '';
            if (data.notifications.length > 0) {
                data.notifications.forEach(n => {
                    const li = document.createElement('li');
                    li.classList.add('mb-1');
                    li.innerHTML = `<small>${n.message}</small>`;
                    mobileList.appendChild(li);
                });
            } else {
                mobileList.innerHTML = '<li><small>No notifications</small></li>';
            }
        } catch (err) {
            console.error('Error fetching mobile notifications:', err);
        }
    }

    // Toggle notification dropdown
    mobileBell.addEventListener('click', () => {
        mobileDropdown.style.display = mobileDropdown.style.display === 'none' ? 'block' : 'none';
        mobileProfileDropdown.style.display = 'none'; // close profile if open
    });

    // Toggle profile dropdown
    mobileProfile.addEventListener('click', () => {
        mobileProfileDropdown.style.display = mobileProfileDropdown.style.display === 'none' ? 'block' : 'none';
        mobileDropdown.style.display = 'none'; // close notifications if open
    });

    // Initial fetch & auto-refresh
    fetchMobileNotifications();
    setInterval(fetchMobileNotifications, 30000);
});
// Enhanced Mobile sidebar toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('mobileSidebarToggle');

    // Function to open sidebar
    function openSidebar() {
        sidebar.classList.add('mobile-active');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent background scroll
    }

    // Function to close sidebar
    function closeSidebar() {
        sidebar.classList.remove('mobile-active');
        overlay.classList.remove('active');
        document.body.style.overflow = ''; // Restore scroll
    }

    // Toggle button click
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (sidebar.classList.contains('mobile-active')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    // Overlay click to close
    if (overlay) {
        overlay.addEventListener('click', function() {
            closeSidebar();
        });
    }

    // Close sidebar when clicking on sidebar links (mobile only)
    const sidebarLinks = sidebar.querySelectorAll('.nav-link');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                closeSidebar();
            }
        });
    });

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            closeSidebar();
        }
    });

    // Prevent sidebar from showing on desktop
    function checkScreenSize() {
        if (window.innerWidth > 768) {
            sidebar.classList.remove('mobile-active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    // Check screen size on load and resize
    checkScreenSize();
    window.addEventListener('resize', checkScreenSize);
});

//form date and time auto update
const monthNames = ["January", "February", "March", "April", "May", "June", 
                        "July", "August", "September", "October", "November", "December"];

    function updateDateTime() {
        const now = new Date();
        const day = now.getDate();
        const month = monthNames[now.getMonth()];
        const year = now.getFullYear();

        let hours = now.getHours();
        let minutes = now.getMinutes();
        let seconds = now.getSeconds();
        const ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12; // 0 => 12
        minutes = minutes < 10 ? '0' + minutes : minutes;
        seconds = seconds < 10 ? '0' + seconds : seconds;

        const timeStr = `${hours}:${minutes}:${seconds} ${ampm}`;
        const dateStr = `${month} ${day}, ${year} · ${timeStr}`;

        const dateTimeEl = document.getElementById('currentDateTime');
        if (dateTimeEl) {
            dateTimeEl.innerText = dateStr;
        }
    }

    // Update immediately and then every 1 second
    updateDateTime();
    setInterval(updateDateTime, 1000);


    // Function to update timestamp every second
function updateTimestamp() {
    const timestampEl = document.getElementById('productTimestamp');
    if (!timestampEl) return;
    
    const now = new Date();
    
    const options = {
        year: 'numeric',
        month: 'long',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true
    };
    
    timestampEl.textContent = now.toLocaleString('en-US', options).replace(',', ' ·');
}

// Update every second
setInterval(updateTimestamp, 1000);

// Initialize immediately
updateTimestamp();

// Touch/swipe support for mobile sidebar
let startX = null;
let currentX = null;

document.addEventListener('touchstart', function(e) {
    startX = e.touches[0].clientX;
}, { passive: true });

document.addEventListener('touchmove', function(e) {
    if (!startX) return;
    currentX = e.touches[0].clientX;
}, { passive: true });

document.addEventListener('touchend', function(e) {
    if (!startX || !currentX) return;
    
    const diffX = currentX - startX;
    const sidebar = document.getElementById('sidebar');
    
    // Swipe right to open (from left edge)
    if (diffX > 50 && startX < 50 && window.innerWidth <= 768) {
        sidebar.classList.add('mobile-active');
        document.getElementById('sidebarOverlay').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    
    // Swipe left to close (when sidebar is open)
    if (diffX < -50 && sidebar.classList.contains('mobile-active')) {
        sidebar.classList.remove('mobile-active');
        document.getElementById('sidebarOverlay').classList.remove('active');
        document.body.style.overflow = '';
    }
    
    startX = null;
    currentX = null;
}, { passive: true });
    document.addEventListener('DOMContentLoaded', function() {
    const bell = document.getElementById('notificationBell');
    const dropdown = document.getElementById('notificationDropdown');
    const list = document.getElementById('notificationList');
    const badge = document.getElementById('notificationBadge');

    async function fetchNotifications() {
        try {
            const res = await fetch("{{ route('admin.admin.event.notifications') }}");
            const data = await res.json();

            // Update badge
            if (data.unread_count > 0) {
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }

            // Populate list
            list.innerHTML = '';
            if (data.notifications.length > 0) {
                data.notifications.forEach(n => {
                    const li = document.createElement('li');
                    li.classList.add('mb-1');
                    li.innerHTML = `
                        <small>${n.message}</small>
                    `;
                    list.appendChild(li);
                });
            } else {
                const li = document.createElement('li');
                li.innerHTML = '<small>No notifications</small>';
                list.appendChild(li);
            }
        } catch (err) {
            console.error('Error fetching notifications:', err);
        }
    }

    // Toggle dropdown
    bell.addEventListener('click', () => {
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    });

    // Fetch notifications initially
    fetchNotifications();

    // Optional: refresh every 30 seconds
    setInterval(fetchNotifications, 30000);
});

</script>
</body>
</html>