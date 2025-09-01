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

    /* === Topbar === */
    .topbar {
  height: var(--topbar-height);
  position: fixed;
  top: 0;
  left: var(--sidebar-width);
  right: 0;
  background-color: #000; /* Changed */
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
  </style>
</head>
<body>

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
                <li class="nav-item"><a class="nav-link " href="#"><i class="bi bi-house"></i><span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link " href="#"><i class="bi bi-person"></i><span>Accounts</span></a></li>
                <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-box"></i><span>Inventory</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-cart"></i><span>Sales</span></a></li>
                <li class="nav-item"><a class="nav-link " href=""><i class="bi bi-bag-plus me-2"></i><span>Products</span></a></li>
                <li class="nav-item"><a class="nav-link " href="#"><i class="bi bi-people me-2"></i><span>User Management</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-bar-chart-line me-2"></i><span>Analytics</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-gear me-2"></i><span>Settings</span></a></li>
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
          <label class="form-label">Price ($)</label>
          <input type="number" class="form-control" name="price" value="{{ old('price', $item->price) }}" step="0.01" min="0" required>
        </div>
        <div class="col-md-4">
  <label class="form-label">Cost ($)</label>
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
document.getElementById("inventorySearch").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#inventoryTable tbody tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

</body>
</html>
