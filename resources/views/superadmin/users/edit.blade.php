<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Luxury Gems - Edit User</title>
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
    
    .sidebar-menu .nav-link i { 
      margin-right: 12px; 
      font-size: 1.1rem; 
      width: 24px; 
      text-align: center; 
    }
    
    .sidebar-divider { 
      border-top: 2px solid #333; 
      margin: 15px 0; 
      padding:0px; 
    }
    
    .sidebar-logout .nav-link { 
      color: #070c17ff; 
      transition: all 0.3s; 
    }
    
    .sidebar-logout .nav-link:hover { 
      color: #adb5bd; 
      background-color: rgba(255, 255, 255, 0.05); 
    }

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
      width: 40px; 
      height: 40px;
      border-radius: 50%;
      display: flex; 
      align-items: center; 
      justify-content: center;
      background-color: rgba(255, 255, 255, 0.1);
      color: #aaa; 
      margin-left: 15px;
      cursor: pointer;
      transition: all 0.3s;
    }
    
    .topbar-icon:hover { 
      background-color: rgba(255, 255, 255, 0.2); 
      color: #fff; 
    }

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
      margin-left: var(--sidebar-width);
      margin-top: calc(var(--topbar-height) + 10px);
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
      align-items: flex-start;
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
      flex-shrink: 0;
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

    /* Form improvements */
    .form-check {
      margin-bottom: 0.5rem;
    }
    
    .form-check-label {
      margin-left: 0.5rem;
    }
    
    .permissions-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 10px;
      margin-top: 10px;
    }
    
    /* Status indicator */
    .status-indicator {
      display: inline-block;
      width: 10px;
      height: 10px;
      border-radius: 50%;
      margin-right: 8px;
    }
    
    .status-active {
      background-color: #28a745;
    }
    
    .status-inactive {
      background-color: #dc3545;
    }

    /* ------------------ MOBILE VIEW ADJUSTMENTS ------------------ */
    @media (max-width: 768px) {
      /* Hide desktop topbar on mobile */
      .topbar {
        display: none !important;
      }

      /* Show mobile topbar and search */
      .mobile-topbar {
        display: flex !important;
      }

      .mobile-search {
        display: block !important;
      }

      /* Sidebar */
      .sidebar {
        left: -240px;
        z-index: 1050;
      }
      
      .sidebar.mobile-active {
        left: 0;
      }
      
      .sidebar-overlay.active {
        display: block;
      }

      /* Main Content */
      .main-content {
        margin-left: 0 !important;
        margin-top: calc(var(--mobile-topbar-height) + 60px) !important;
        padding: 15px !important;
      }

      /* Form adjustments */
      .row {
        gap: 20px 0 !important;
      }

      .row > div {
        max-width: 100% !important;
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
        font-size: 16px;
      }

      /* Typography adjustments */
      .card h5 {
        font-size: 1.1rem;
      }
      
      /* Permissions grid adjustment */
      .permissions-container {
        grid-template-columns: 1fr;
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
        <h6 class="mb-0 text-white">User Management</h6>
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

<!-- Mobile Search -->
<div class="mobile-search">
    <input type="text" class="form-control form-control-sm text-white border-0" 
           placeholder="Search users..." 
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
                    <small> Super Admin Panel</small>
                </div>
            </div>
        </div>

        <div class="sidebar-menu px-2">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link " href="#"><i class="bi bi-house"></i><span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link " href="#"><i class="bi bi-person"></i><span>Accounts</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-box"></i><span>Inventory</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-cart"></i><span>Sales</span></a></li>
                <li class="nav-item"><a class="nav-link " href=""><i class="bi bi-bag-plus me-2"></i><span>Products</span></a></li>
                <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-people me-2"></i><span>User Management</span></a></li>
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

<!-- Desktop Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-5 px-lg-4" id="topbar">
    <div class="d-flex align-items-center">
        <h4 class="mb-0 text-white">Edit User</h4>
    </div>

    <div class="d-flex align-items-center ms-auto gap-2 gap-lg-3">
        <!-- Search Box -->
        <form class="d-flex w-100 w-md-auto">
            <input type="text" class="form-control form-control-sm text-white border-0" 
                   placeholder="Search users" 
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
<div class="main-content flex-grow-1">
  <!-- Edit User Card -->
  <div class="card mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h5 class="mb-0 text-white">
        <a href="{{ route('superadmin.users.index') }}" class="text-decoration-none text-white">
          <i class="bi bi-arrow-left me-2"></i> Edit User
        </a>
      </h5>
      <small class="text-secondary" id="currentDateTime"></small>
    </div>

    <form action="{{ route('superadmin.users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
          @error('name')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
          @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">Role</label>
          <select class="form-select" name="role" required>
            <option value="">Select Role</option>
            <option value="Super Admin" {{ old('role', $user->role) == 'Super Admin' ? 'selected' : '' }}>Super Admin</option>
            <option value="Admin" {{ old('role', $user->role) == 'Admin' ? 'selected' : '' }}>Admin</option>
            <option value="Sales Associate" {{ old('role', $user->role) == 'Sales Associate' ? 'selected' : '' }}>Sales Associate</option>
            <option value="Inventory Manager" {{ old('role', $user->role) == 'Inventory Manager' ? 'selected' : '' }}>Inventory Manager</option>
          </select>
          @error('role')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Store</label>
          <select class="form-select" name="store" required>
            <option value="">Select Store</option>
            <option value="Colombo" {{ old('store', $user->store) == 'Colombo' ? 'selected' : '' }}>Colombo</option>
            <option value="Kandy" {{ old('store', $user->store) == 'Kandy' ? 'selected' : '' }}>Kandy</option>
            <option value="Galle" {{ old('store', $user->store) == 'Galle' ? 'selected' : '' }}>Galle</option>
            <option value="Kurunagala" {{ old('store', $user->store) == 'Kurunagala' ? 'selected' : '' }}>Kurunagala</option>
            <option value="Online Store" {{ old('store', $user->store) == 'Online Store' ? 'selected' : '' }}>Online Store</option>
            <option value="All Locations" {{ old('store', $user->store) == 'All Locations' ? 'selected' : '' }}>All Locations</option>
          </select>
          @error('store')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <!-- Status -->
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">Status</label>
          <div class="d-flex gap-4">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="status" id="statusActive" value="1" {{ $user->status == 1 ? 'checked' : '' }}>
              <label class="form-check-label" for="statusActive">
                <span class="status-indicator status-active"></span> Active
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="status" id="statusInactive" value="0" {{ $user->status == 0 ? 'checked' : '' }}>
              <label class="form-check-label" for="statusInactive">
                <span class="status-indicator status-inactive"></span> Inactive
              </label>
            </div>
          </div>
          @error('status')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <!-- Permissions -->
      <div class="mb-4">
        <label class="form-label mb-3">Permissions</label>
        <div class="permissions-container">
          @php
            $permissions = is_array($user->permissions) ? $user->permissions : json_decode($user->permissions ?? '[]', true);
            $allPermissions = ['view_users', 'edit_users', 'delete_users', 'manage_inventory', 'process_sales', 'view_reports', 'manage_products'];
          @endphp
          @foreach($allPermissions as $permission)
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission }}" 
                     id="perm_{{ $loop->index }}" {{ in_array($permission, $permissions) ? 'checked':'' }}>
              <label class="form-check-label" for="perm_{{ $loop->index }}">{{ ucwords(str_replace('_', ' ', $permission)) }}</label>
            </div>
          @endforeach
        </div>
        @error('permissions')
          <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
      </div>

      <!-- Logged-in User Info Card -->
<div class="user-info-card mb-3">
  <div class="d-flex align-items-center">
    <div class="avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
    <div class="user-details ms-3">
      <div class="name">{{ $user->name }}</div>
      <small class="role text-warning">{{ $user->role }}</small>
      <p class="timestamp mb-0 mt-1">Last updated: 
        <span id="userTimestamp">{{ $user->updated_at->format('F d, Y · h:i A') }}</span>
      </p>
    </div>
  </div>
</div>


      <!-- Action Buttons -->
      <div class="mt-4 d-flex gap-2 justify-content-end">
        <a href="{{ route('superadmin.users.index') }}" class="btn btn-cancel">Cancel</a>
        <button type="submit" class="btn btn-add">Update User</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  const mobileToggle = document.getElementById('mobileSidebarToggle');

  if(mobileToggle) {
    mobileToggle.addEventListener('click', function() {
      sidebar.classList.toggle('mobile-active');
      overlay.classList.toggle('active');
    });
  }

  if(overlay) {
    overlay.addEventListener('click', function() {
      sidebar.classList.remove('mobile-active');
      overlay.classList.remove('active');
    });
  }
});

// Update datetime every second
const monthNames = ["January","February","March","April","May","June","July","August","September","October","November","December"];
function updateDateTime() {
  const now = new Date();
  let hours = now.getHours(), minutes = now.getMinutes(), seconds = now.getSeconds();
  const ampm = hours >= 12 ? 'PM' : 'AM';
  hours = hours%12; hours = hours ? hours:12;
  minutes = minutes<10?'0'+minutes:minutes;
  seconds = seconds<10?'0'+seconds:seconds;
  const timeStr = `${hours}:${minutes}:${seconds} ${ampm}`;
  const dateStr = `${monthNames[now.getMonth()]} ${now.getDate()}, ${now.getFullYear()} · ${timeStr}`;
  document.getElementById('currentDateTime').innerText = dateStr;
}
setInterval(updateDateTime,1000);
updateDateTime();
</script>
</body>
</html>