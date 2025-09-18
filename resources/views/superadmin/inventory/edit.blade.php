<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Luxury Gems - Edit Inventory Item</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    /* === Dark Theme Variables === */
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
      --body-bg: var(--bg-dark);
      --text-color: var(--text-dark);
      --card-bg: var(--card-bg-dark);
      --card-border: var(--card-border-dark);
      --sidebar-bg: var(--sidebar-bg-dark);
      --topbar-bg: var(--topbar-bg-dark);
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #070c17;
      color: var(--text-color);
      min-height: 100vh;
    }

    /* === Sidebar === */
    .sidebar {
      width: var(--sidebar-width);
      height: 100vh;
      position: fixed;
      top: 0; left: 0;
      background-color: var(--sidebar-bg);
      box-shadow: 3px 0 10px rgba(0,0,0,0.3);
      padding: 20px 0;
      display: flex;
      flex-direction: column;
      z-index: 1050;
      transform: translateX(0);
      transition: transform 0.3s ease;
    }
    
    .sidebar-header h5 { color:#fff; }
    .sidebar-header small { color: var(--accent); }
    .sidebar-menu .nav-link {
      color: #aaa; padding: 12px 15px; border-radius: 6px;
      transition: 0.3s; font-weight: 500; display:flex; align-items:center;
    }
    .sidebar-menu .nav-link:hover,
    .sidebar-menu .nav-link.active {
      color: var(--accent); background-color:#070c17;
      border-left: 3px solid var(--accent);
    }
    .sidebar-menu .nav-link i { margin-right: 12px; }

    /* === Mobile Sidebar Overlay === */
    .sidebar-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 1040;
      display: none;
    }

    /* === Topbar === */
    .topbar {
      height: var(--topbar-height);
      position: fixed;
      top: 0;
      left: var(--sidebar-width);
      right: 0;
      background-color: #000;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      border-bottom: 1px solid #222;
      z-index: 999;
    }

    .topbar h4 { color: #fff; }

    /* === Main Content === */
    .main-content {
      margin-left: var(--sidebar-width);
      margin-top: calc(var(--topbar-height) + 20px);
      padding: 30px;
    }

    .card {
      background-color: #000;
      border-radius: 10px;
      padding: 20px;
    }
    
    .form-control, .form-select {
      background-color: #252835;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 10px;
    }
    
    .btn-cancel {
      background-color: #252835; color: #fff;
      border-radius: 8px; border: none; padding: 8px 16px;
    }
    
    .btn-add {
      background-color: #ffc107; color: #000;
      border-radius: 8px; border: none; padding: 8px 16px;
    }

    /* === Mobile Hamburger Menu === */
    .mobile-menu-toggle {
      display: none;
      background: none;
      border: none;
      color: #fff;
      font-size: 1.5rem;
      cursor: pointer;
    }

    /* === Mobile Responsive Styles === */
    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }

      .sidebar.show {
        transform: translateX(0);
      }

      .sidebar-overlay.show {
        display: block;
      }

      .topbar {
        left: 0;
        padding: 0 15px;
        height: var(--mobile-topbar-height);
      }

      .topbar h4 {
        font-size: 1.1rem;
        margin: 0;
      }

      .mobile-menu-toggle {
        display: block;
      }

      .main-content {
        margin-left: 0;
        margin-top: calc(var(--mobile-topbar-height) + 15px);
        padding: 15px;
      }

      .card {
        padding: 15px;
      }

      /* Mobile form adjustments */
      .row.g-3 {
        margin: 0 -8px;
      }

      .row.g-3 > * {
        padding: 0 8px;
        margin-bottom: 15px;
      }

      .form-label {
        font-size: 0.9rem;
        margin-bottom: 5px;
      }

      .form-control {
        padding: 12px;
        font-size: 1rem;
      }

      /* Mobile button adjustments */
      .btn-cancel, .btn-add {
        width: 100%;
        margin-bottom: 10px;
        padding: 12px;
      }

      .d-flex.justify-content-end.gap-2 {
        flex-direction: column;
        gap: 0 !important;
      }

      /* Hide desktop elements on mobile */
      .d-mobile-none {
        display: none !important;
      }

      /* Mobile topbar adjustments */
      .topbar .d-flex.align-items-center.ms-auto {
        gap: 10px;
      }

      .topbar input[type="text"] {
        min-width: 120px;
        font-size: 0.9rem;
      }

      .topbar-icon {
        margin-right: 0 !important;
      }

      /* Mobile notification dropdown */
      .notification-panel {
        right: 10px !important;
        width: calc(100vw - 20px) !important;
        max-width: 350px;
      }

      /* Mobile form row spacing */
      .col-md-6, .col-md-4 {
        margin-bottom: 20px;
      }

      /* Mobile sidebar menu adjustments */
      .sidebar-menu .nav-link {
        padding: 15px;
        font-size: 1rem;
      }

      .sidebar-menu .nav-link i {
        margin-right: 15px;
        font-size: 1.1rem;
      }

      /* Mobile sidebar header */
      .sidebar-header {
        padding: 0 15px;
      }

      .sidebar-header h5 {
        font-size: 1.1rem;
      }
    }

    @media (max-width: 576px) {
      .main-content {
        padding: 10px;
      }

      .card {
        padding: 10px;
      }

      .topbar {
        padding: 0 10px;
      }

      .topbar h4 {
        font-size: 1rem;
      }

      .form-control {
        font-size: 16px; 
      }

      /* Very small screens - stack all form fields */
      .col-md-6, .col-md-4 {
        width: 100%;
        padding: 0 8px;
      }

      /* Mobile notification adjustments */
      .notification-panel {
        right: 5px !important;
        width: calc(100vw - 10px) !important;
        top: 50px !important;
      }
    }

    /* Landscape orientation adjustments */
    @media (max-width: 768px) and (orientation: landscape) {
      .main-content {
        margin-top: calc(var(--mobile-topbar-height) + 10px);
      }
    }

    /* Touch device improvements */
    @media (hover: none) and (pointer: coarse) {
      .btn-cancel, .btn-add {
        min-height: 44px; 
      }

      .sidebar-menu .nav-link {
        min-height: 44px;
      }

      .mobile-menu-toggle {
        min-height: 44px;
        min-width: 44px;
      }
    }
  </style>
</head>
<body>

<!-- Mobile Sidebar Overlay -->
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
                    <small> Super Admin Panel</small>
                </div>
            </div>
        </div>

        <!-- Horizontal line -->
        <hr class="m-0 mb-3" style="border-top: 2px solid #444;">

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
    
    <div class="mt-auto px-2">
        <!-- Horizontal line above logout -->
        <hr class="m-0 mb-2" style="border-top: 1px solid #444;">
        <a class="nav-link text-secondary fw-semibold" href="{{ route('login') }}">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </div>
</div>

<!-- Desktop Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4" id="topbar">
    <div class="d-flex align-items-center">
        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle me-3" id="mobileMenuToggle">
            <i class="bi bi-list"></i>
        </button>
        <h4 class="mb-0 text-white">Edit Inventory Item</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <!-- Search Box -->
        <form class="d-flex w-100 w-md-auto">
            <input type="text" id="inventorySearch" 
                   class="form-control form-control-sm text-white border-0" 
                   placeholder="Search inventory" 
                   style="min-width: 150px; background-color: #070c17ff;">
        </form>

        <!-- Inventory Notifications -->
        <div class="topbar-icon position-relative me-3" style="cursor:pointer;" id="inventoryBell">
            <i class="bi bi-bell fs-4 text-white"></i>
            @if($inventoryUnreadCount > 0)
                <span class="notification-badge position-absolute top-0 start-100 translate-middle rounded-circle"
                      style="background:#FFD700; color:#000; width:14px; height:14px; font-size:10px;">
                    {{ $inventoryUnreadCount }}
                </span>
            @endif
        </div>

        <div class="notification-panel shadow rounded" id="inventoryDropdown" style="display:none; position:absolute; right:20px; top:60px; width:350px; max-height:400px; overflow-y:auto; background:#fff; z-index:1000;">
            <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
                <h6 class="mb-0 fw-bold" style="color:#FFD700;">Inventory Notifications</h6>
                @if($inventoryUnreadCount > 0)
                    <button class="btn btn-sm btn-outline-primary" id="markAllInventoryRead">Mark all read</button>
                @endif
            </div>
            <div id="inventoryNotificationItems">
                @forelse($inventoryNotifications as $notification)
                    <a href="#" class="dropdown-item {{ $notification->is_read ? '' : 'fw-bold' }}">
                        {{ $notification->message }}
                        <small class="text-muted d-block">{{ $notification->created_at->diffForHumans() }}</small>
                    </a>
                @empty
                    <span class="dropdown-item text-muted">No notifications</span>
                @endforelse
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
<div class="main-content">
  <div class="card">
    <form action="{{ route('superadmin.inventory.update', $item->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">SKU</label>
          <input type="text" class="form-control" name="sku" value="{{ old('sku', $item->sku) }}" required>
          @error('sku')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Item Name</label>
          <input type="text" class="form-control" name="item_name" value="{{ old('item_name', $item->item_name) }}" required>
          @error('item_name')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">Category</label>
          <input type="text" class="form-control" name="category" value="{{ old('category', $item->category) }}">
        </div>
        <div class="col-md-6">
          <label class="form-label">Supplier</label>
          <input type="text" class="form-control" name="supplier" value="{{ old('supplier', $item->supplier) }}">
        </div>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-4">
          <label class="form-label">Stock</label>
          <input type="number" class="form-control" name="stock" value="{{ old('stock', $item->stock) }}" min="0" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Price (LKR)</label>
          <input type="number" class="form-control" name="price" value="{{ old('price', $item->price) }}" step="0.01" min="0" required>
        </div>
        <div class="mb-3">
    <label for="discount" class="form-label">Discount (%)</label>
    <input type="number" name="discount" class="form-control" id="discount" 
           value="{{ old('discount', $item->discount ?? 0) }}" min="0" max="100" step="0.01">
</div>

        <div class="col-md-4">
          <label class="form-label">Cost (LKR)</label>
          <input type="number" class="form-control" name="cost" value="{{ old('cost', $item->cost) }}" step="0.01" min="0">
        </div>
      </div>

      <div class="mt-4 d-flex justify-content-end gap-2">
        <a href="{{ route('superadmin.inventory.index') }}" class="btn btn-cancel">Cancel</a>
        <button type="submit" class="btn btn-add">Update Item</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Mobile menu functionality
const mobileMenuToggle = document.getElementById('mobileMenuToggle');
const sidebar = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');

mobileMenuToggle.addEventListener('click', function() {
    sidebar.classList.add('show');
    sidebarOverlay.classList.add('show');
});

sidebarOverlay.addEventListener('click', function() {
    sidebar.classList.remove('show');
    sidebarOverlay.classList.remove('show');
});

// Close sidebar when clicking on menu items (mobile)
const sidebarLinks = document.querySelectorAll('.sidebar-menu .nav-link');
sidebarLinks.forEach(link => {
    link.addEventListener('click', function() {
        if (window.innerWidth <= 768) {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        }
    });
});

// Existing search functionality
document.getElementById("inventorySearch").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#inventoryTable tbody tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});

// Existing notification functionality
const inventoryBell = document.getElementById('inventoryBell');
const inventoryDropdown = document.getElementById('inventoryDropdown');
const markAllInventoryReadBtn = document.getElementById('markAllInventoryRead');

// Toggle dropdown
inventoryBell.addEventListener('click', e => {
    e.stopPropagation();
    inventoryDropdown.style.display = inventoryDropdown.style.display === 'block' ? 'none' : 'block';
});

// Mark all as read
if (markAllInventoryReadBtn) {
    markAllInventoryReadBtn.addEventListener('click', e => {
        e.preventDefault();
        fetch("{{ route('superadmin.inventory.notifications.markRead') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const badge = inventoryBell.querySelector('.notification-badge');
                if (badge) badge.remove();

                document.querySelectorAll('#inventoryNotificationItems .fw-bold')
                        .forEach(el => el.classList.remove('fw-bold'));
                markAllInventoryReadBtn.remove();
            }
        });
    });
}

// Close when clicking outside
document.addEventListener('click', e => {
    if (!inventoryBell.contains(e.target) && !inventoryDropdown.contains(e.target)) {
        inventoryDropdown.style.display = 'none';
    }
});

// Existing form search functionality
const searchInput = document.getElementById('formSearch');
const formRows = document.querySelectorAll('.form-row');

if (searchInput && formRows.length > 0) {
    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();

        formRows.forEach(row => {
            const labels = row.querySelectorAll('label');
            let match = false;

            labels.forEach(label => {
                if (label.textContent.toLowerCase().includes(filter)) {
                    match = true;
                }
            });

            row.style.display = match ? 'flex' : 'none';
        });
    });
}

// Handle window resize
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        sidebar.classList.remove('show');
        sidebarOverlay.classList.remove('show');
    }
});

// Prevent body scroll when sidebar is open on mobile
const body = document.body;
const observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
        if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
            if (sidebar.classList.contains('show')) {
                body.style.overflow = 'hidden';
            } else {
                body.style.overflow = 'auto';
            }
        }
    });
});

observer.observe(sidebar, { attributes: true });
</script>

</body>
</html>