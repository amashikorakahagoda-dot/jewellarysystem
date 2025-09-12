<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - vendors Accounts management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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
        
        .text-light-gray {
            color: #545454ff; 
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
        
        .mobile-menu-btn {
            color: #fff;
            font-size: 1.5rem;
            background: none;
            border: none;
            cursor: pointer;
        }
        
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
        
        .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px; /* adjust your sidebar width */
    height: 100%;
    background: var(--sidebar-bg);
    z-index: 1002; /* higher than topbar */
}

        .mobile-search {
            display: none;
            padding: 10px 15px;
            background-color: var(--sidebar-bg);
            position: fixed;
            top: 60px;
            left: 0;
            right: 0;
            z-index: 1000;
        }
           .mt-4 {
    margin-top: 5rem !important;
  }
        
        /* Settings Container */
        .settings-container {
            margin-left: var(--sidebar-width);
            padding: 30px;
            color: #fff;
            transition: all 0.3s ease;
         
}
      
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            
            .topbar {
                left: 0;
            }
            
            .settings-container {
                margin-left: 0;
                padding-top: 90px;
            }
            
            .mobile-topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
            
            .mobile-search {
                display: block;
            }
            
            .d-mobile-none {
                display: none !important;
            }
            
            .sidebar-overlay.active {
                display: block;
            }
        }
        
        @media (max-width: 768px) {
            .settings-container {
                padding: 15px;
                padding-top: 80px;
            }
            
            .topbar {
                padding: 0 10px;
            }
            
            .topbar h4 {
                font-size: 1.2rem;
            }
        }
        
        @media (max-width: 576px) {
            .settings-container {
                padding: 10px;
                padding-top: 70px;
            }
            
            .card-dark {
                padding: 15px !important;
            }
            
            .nav-tabs .nav-link {
                font-size: 0.9rem;
                padding: 8px 12px;
            }
        }
        
        .search-box {
            background: #0b0e13;
            border: 1px solid #333;
            border-radius: 4px;
            padding: 5px 10px;
            color: #ccc;
            width: 300px;
        }
        
        .card-dark {
            background-color: #000000ff;
            border: none;
            color: #fff;
        }
        
        .nav-tabs .nav-link {
            color: #ccc;
            border: none;
        }
        
        .nav-tabs .nav-link.active {
            color: #f1c40f;
            border-bottom: 2px solid #f1c40f;
            background: transparent;
        }
        
        .form-control, .form-select {
            background-color: #0d1117;
            color: #fff;
            border: 1px solid #333;
        }
        
        .btn-yellow {
            background-color: #f1c40f;
            color: #000;
            font-weight: bold;
        }
        
        .btn-yellow:hover {
            background-color: #f1c40f;
        }
        
        /* Logo preview styling */
        .logo-preview {
            max-height: 50px;
            margin-top: 5px;
            border: 1px solid #333;
            padding: 3px;
            background-color: #fff;
        }
        #notificationList li {
    list-style: none;
    padding: 10px 15px;
    border-bottom: 1px solid #f1f1f1;
    cursor: pointer;
    transition: background 0.2s;
}

#notificationList li:hover {
    background-color: #f8f9fa;
}

#notificationList li .timestamp {
    display: block;
    font-size: 0.75rem;
    color: #888;
    margin-top: 2px;
}

    </style>
</head>
<body>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Mobile Topbar -->
    <div class="mobile-topbar">
        <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="bi bi-list"></i>
        </button>
        <h5 class="mb-0 text-white">Luxury Gems</h5>
        <div class="topbar-icon position-relative" style="background: none;">
            <i class="bi bi-bell fs-5 text-white"></i>
            <span class="notification-badge d-inline-block rounded-circle" 
                  style="width: 10px; height: 10px; background-color: #ffc107; position: absolute; top: 0; right: 0;"></span>
        </div>
    </div>

    <!-- Mobile Search -->
    <div class="mobile-search">
        <input type="text" class="form-control form-control-sm text-white border-0" 
               placeholder="Search..." 
               style="background-color: #070c17ff;">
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

    <!-- Topbar -->
    <div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4" id="topbar">
        <div class="d-flex align-items-center">
            <h4 class="mb-0 text-white">Accounts Management(Super Admin)</h4>
        </div>

        <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
            <!-- Search Box -->
            <form class="d-flex w-100 w-md-auto d-mobile-none">
    <input type="text" id="searchInput" class="form-control form-control-sm text-white border-0" 
           placeholder="Search..." 
           style="min-width: 150px; background-color: #070c17ff;">
</form>

<div class="dropdown">
    <button class="btn btn-link position-relative" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-bell fs-5 text-dark"></i>
        <span id="notificationBadge" 
              class="position-absolute top-0 start-100 translate-middle p-1 bg-warning border border-light rounded-circle" 
              style="display:none;"></span>
    </button>

    <ul class="dropdown-menu dropdown-menu-end shadow-lg p-0" aria-labelledby="notificationDropdown" id="notificationList" style="width: 300px; max-height: 400px; overflow-y: auto;">
        <!-- Notifications populate here dynamically -->
        <li class="dropdown-item text-center">
            <button id="markAllReadBtn" class="btn btn-sm btn-primary w-100">Mark all as read</button>
        </li>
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

<!-- Settings Content -->
<div class="settings-container mt-4">
    <div class="card card-dark p-3">
    

   

            <!-- Tabs -->
            <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#general">General</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#gold">Gold Rates</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#appearance">Appearance</button></li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content mt-4">
                  <!-- General -->
        <div class="tab-pane fade show active" id="general">
            <form class="row g-4" method="POST" action="{{ route('superadmin.settings.general.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="col-md-6">
                    <label class="form-label">Store Name</label>
                    <input type="text" name="store_name" class="form-control" value="{{ $setting->store_name ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Currency</label>
                    <select name="currency" class="form-select">
                        <option value="LKR" {{ ($setting->currency ?? '')=='LKR' ? 'selected' : '' }}>LKR</option>
                        <option value="USD" {{ ($setting->currency ?? '')=='USD' ? 'selected' : '' }}>USD</option>
                    </select>
                </div>
               <div class="col-md-3">
    <label class="form-label">Date Format</label>
    <input type="date" name="date_format" class="form-control" value="{{ $setting->date_format ?? '' }}">
</div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $setting->email ?? '' }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ $setting->phone ?? '' }}">
                </div>
               
         <div class="col-12 d-flex justify-content-end align-items-center gap-2">
    <button class="btn btn-yellow">Save General</button>
    <a href="{{ route('superadmin.settings.show') }}" class="btn btn-outline-warning">
        View Current Settings
    </a>
</div>

            </form>
        </div>

        <!-- Gold Rates -->
        <div class="tab-pane fade" id="gold">
            <form class="row g-4" method="POST" action="{{ route('superadmin.settings.gold.store') }}">
                @csrf
                <div class="col-md-3">
                    <label class="form-label">24K per g (LKR)</label>
                    <input type="text" name="gold_24k" class="form-control" value="{{ $setting->gold_24k ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">22K per g (LKR)</label>
                    <input type="text" name="gold_22k" class="form-control" value="{{ $setting->gold_22k ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">18K per g (LKR)</label>
                    <input type="text" name="gold_18k" class="form-control" value="{{ $setting->gold_18k ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Wastage %</label>
                    <input type="text" name="wastage" class="form-control" value="{{ $setting->wastage ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Making Charge (per g)</label>
                    <input type="text" name="making_charge" class="form-control" value="{{ $setting->making_charge ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Auto Update</label>
                    <select name="auto_update" class="form-select">
                        <option value="0" {{ ($setting->auto_update ?? 0)==0 ? 'selected' : '' }}>Off</option>
                        <option value="1" {{ ($setting->auto_update ?? 0)==1 ? 'selected' : '' }}>On</option>
                    </select>
                </div>
                <div class="col-12 d-flex justify-content-end align-items-center gap-2">
                    <button class="btn btn-yellow">Save General</button>
    <a href="{{ route('superadmin.settings.goldrates') }}" class="btn btn-outline-warning">
        View Current Settings
    </a>
                </div>
            </form>
        </div>

        <!-- Appearance -->
        <div class="tab-pane fade" id="appearance">
            <form class="row g-4" method="POST" action="{{ route('superadmin.settings.appearance.store') }}">
                @csrf
                <div class="col-md-4">
                    <label class="form-label">Theme</label>
                    <select name="theme" class="form-select">
                        <option value="dark" {{ ($setting->theme ?? '')=='dark' ? 'selected' : '' }}>Dark</option>
                        <option value="light" {{ ($setting->theme ?? '')=='light' ? 'selected' : '' }}>Light</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Accent Color</label>
                    <input type="color" name="accent_color" class="form-control form-control-color" value="{{ $setting->accent_color ?? '#fbc02d' }}">
                </div>
             <div class="col-12 d-flex justify-content-end align-items-center gap-2">
                    <button class="btn btn-yellow">Save Appearance</button>
                    <a href="{{ route('superadmin.settings.apparence') }}" class="btn btn-outline-warning">
        View Current Settings
    </a>
                </div>
            </form>
        </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>

         flatpickr("#date_format", {
        dateFormat: "Y-m-d", // format like 2025-09-08
        defaultDate: "{{ $setting->date_format ?? '' }}"
    });
        // Mobile menu functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            
            // Toggle sidebar on mobile menu button click
            mobileMenuBtn.addEventListener('click', function() {
                sidebar.classList.toggle('mobile-open');
                sidebarOverlay.classList.toggle('active');
            });
            
            // Close sidebar when clicking on overlay
            sidebarOverlay.addEventListener('click', function() {
                sidebar.classList.remove('mobile-open');
                sidebarOverlay.classList.remove('active');
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 992) {
                    sidebar.classList.remove('mobile-open');
                    sidebarOverlay.classList.remove('active');
                }
            });
            
            // Logo preview functionality
            const logoInput = document.getElementById('logoInput');
            if (logoInput) {
                logoInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            // Create or update logo preview
                            let logoPreview = document.getElementById('logoPreview');
                            const noLogoText = document.getElementById('noLogoText');
                            
                            if (noLogoText) {
                                noLogoText.style.display = 'none';
                            }
                            
                            if (!logoPreview) {
                                logoPreview = document.createElement('img');
                                logoPreview.id = 'logoPreview';
                                logoPreview.className = 'logo-preview';
                                logoInput.parentNode.appendChild(logoPreview);
                            }
                            
                            logoPreview.src = e.target.result;
                            logoPreview.style.display = 'block';
                        }
                        reader.readAsDataURL(file);
                    }
                });
            }
        });

        // Live search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const settingsContainer = document.querySelector('.settings-container');

    if (searchInput && settingsContainer) {
        searchInput.addEventListener('keyup', function() {
            const query = searchInput.value.toLowerCase();

            // Search through all form inputs and labels inside settings-container
            const rows = settingsContainer.querySelectorAll('.row, .col-md-6, .col-md-3, .col-md-4');

            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const badge = document.getElementById('notificationBadge');
    const listContainer = document.getElementById('notificationList');
    const markAllBtn = document.getElementById('markAllReadBtn');

    async function fetchNotifications() {
        const res = await fetch('{{ route("superadmin.notifications.unread") }}');
        const data = await res.json();

        if (data.length > 0) {
            badge.style.display = 'inline-block';
            badge.textContent = data.length;
        } else {
            badge.style.display = 'none';
        }

        listContainer.innerHTML = `
            ${data.map(n => `
                <li class="dropdown-item d-flex justify-content-between">
                    <span>${n.message}</span>
                    <span class="timestamp text-muted">${new Date(n.created_at).toLocaleString()}</span>
                </li>
            `).join('')}
            <li class="dropdown-item text-center">
                <button id="markAllReadBtn" class="btn btn-sm btn-primary w-100">Mark all as read</button>
            </li>
        `;

        // Re-bind button event after refresh
        document.getElementById('markAllReadBtn').addEventListener('click', markAllRead);
    }

    async function markAllRead() {
        await fetch('{{ route("superadmin.superadmin.notifications.markAllRead") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        });

        badge.style.display = 'none'; // hide badge
        listContainer.innerHTML = `
            <li class="dropdown-item text-center text-muted">No new notifications</li>
        `;
    }

  // Initial fetch
fetchNotifications();



});


    </script>
</body>
</html>