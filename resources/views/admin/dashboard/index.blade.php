You said:
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Luxury Gems - Admin Dashboard</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
  <style>
        :root {
            --sidebar-width: 250px;
            --topbar-height: 60px;
            --accent: #f1c40f; /* yellow for active/hover */
            --primary-dark: #16213e;
            --primary-darker: #0f3460;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
        }
        
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #1a1a2e;
            color: #f8f9fa;
            overflow-x: hidden;
        }
        
        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: #000; /* fully black */
            transition: all 0.3s;
            z-index: 1000;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.2);
        }
        
        .sidebar-header {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            padding: 0 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            flex-direction: column;
            justify-content: center;
        }
        
        .sidebar-header h5 {
            color: #fff; /* Luxury Gems - white */
            margin-bottom: 0;
        }

        .sidebar-header small {
            color: #f1c40f; /* Admin Panel - yellow */
        }
        
        .sidebar-menu {
            padding: 1rem 0;
        }
        
        .sidebar-menu .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 0.75rem 1.5rem;
            margin: 0.25rem 0;
            border-radius: 0;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .sidebar-menu .nav-link:hover,
        .sidebar-menu .nav-link.active {
            color: #f1c40f; /* yellow on hover or active */
            background-color: rgba(255, 255, 255, 0.05);
            border-left: 4px solid #f1c40f; /* left border yellow */
        }
        
        .sidebar-menu .nav-link i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }
        
        /* Topbar */
        .topbar {
            height: var(--topbar-height);
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            background-color: var(--primary-darker);
            z-index: 999;
            transition: all 0.3s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        /* Main content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding-top: var(--topbar-height);
            min-height: 100vh;
            transition: all 0.3s;
        }
        
        /* Cards */
        .card {
            background-color: var(--primary-dark);
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            margin-bottom: 1.5rem;
            border-radius: 0.5rem;
            overflow: hidden;
        }
        
        .card-header {
            background-color: rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1rem 1.5rem;
        }
        
        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0;
            color: #fff;
        }

        /* Stats card icons */
        .stat-card-1 .stat-icon { color: var(--accent); }
        .stat-card-2 .stat-icon { color: var(--success); }
        .stat-card-3 .stat-icon { color: var(--info); }
        .stat-card-4 .stat-icon { color: var(--warning); }

        /* Table */
        .table {
            color: #f8f9fa;
            margin-bottom: 0;
        }

        .table th {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            padding: 1rem 1.5rem;
            background-color: rgba(0, 0, 0, 0.05);
        }
        
        .table td {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1rem 1.5rem;
            vertical-align: middle;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        /* Alerts & events */
        .alert-item, .event-item {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .alert-item:last-child, .event-item:last-child {
            border-bottom: none;
        }

        .alert-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .alert-info {
            flex: 1;
        }

        .alert-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .alert-desc {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 0;
        }

        .view-all-btn {
            display: block;
            text-align: center;
            padding: 0.75rem;
            background-color: rgba(255, 255, 255, 0.05);
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }

        .view-all-btn:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .sidebar { left: calc(-1 * var(--sidebar-width)); }
            .sidebar.active { left: 0; }
            .main-content { margin-left: 0; }
            .topbar { left: 0; }
            .topbar.active { left: var(--sidebar-width); }
        }

        @media (max-width: 768px) {
            .stat-card .stat-value { font-size: 1.5rem; }
            .stat-card .stat-icon { font-size: 2rem; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h5 class="mb-0">Luxury Gems</h5>
            <small>Admin Panel</small>
        </div>
        <div class="sidebar-menu">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="#">
                        <i class="bi bi-speedometer2"></i>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="bi bi-person-lines-fill"></i>
                        Accounts
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="bi bi-box-seam"></i>
                        Inventory
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="bi bi-graph-up"></i>
                        Sales
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Topbar -->
    <nav class="topbar navbar navbar-expand navbar-dark">
        <div class="container-fluid">
            <button class="btn btn-dark d-lg-none me-2" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            
            <div class="search-bar me-auto">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Search...">
            </div>
            
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://ui-avatars.com/api/?name=Main+Arjasingpa&background=4e73df&color=fff" alt="User" class="user-avatar">
                        <span>Main Arjasingpa</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="dropdownUser">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-right me-2"></i>Sign out</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-white">Dashboard</h1>
                <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                    <i class="bi bi-download me-1"></i> Generate Report
                </a>
            </div>

            <!-- Stats Cards -->
            <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card stat-card-1">
                        <div class="card-body">
                            <div class="stat-label">Total Customers</div>
                            <div class="stat-value">1,247</div>
                            <i class="bi bi-people-fill stat-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card stat-card-2">
                        <div class="card-body">
                            <div class="stat-label">Inventory Items</div>
                            <div class="stat-value">842</div>
                            <i class="bi bi-box-seam stat-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card stat-card-3">
                        <div class="card-body">
                            <div class="stat-label">Monthly Sales</div>
                            <div class="stat-value">$58,492</div>
                            <i class="bi bi-currency-dollar stat-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card stat-card-4">
                        <div class="card-body">
                            <div class="stat-label">Growth</div>
                            <div class="stat-value">+12.5%</div>
                            <i class="bi bi-graph-up-arrow stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Row -->
            <div class="row">
                <!-- Recent Sales -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="card-title m-0">Recent Sales</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Customer</th>
                                            <th>Date</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Diamond Engagement Ring</td>
                                            <td>Emma Johnson</td>
                                            <td>2023-05-01</td>
                                            <td class="text-end">$2,499</td>
                                        </tr>
                                        <tr>
                                            <td>Gold Chain Nextlace</td>
                                            <td>Michael Smith</td>
                                            <td>2023-04-30</td>
                                            <td class="text-end">$889</td>
                                        </tr>
                                        <tr>
                                            <td>Supplier Earnings</td>
                                            <td>Sophia Williams</td>
                                            <td>2023-04-29</td>
                                            <td class="text-end">$1,250</td>
                                        </tr>
                                        <tr>
                                            <td>Pearl Bracket</td>
                                            <td>James Brown</td>
                                            <td>2023-04-28</td>
                                            <td class="text-end">$850</td>
                                        </tr>
                                        <tr>
                                            <td>Silver Watch</td>
                                            <td>Olivia Davis</td>
                                            <td>2023-04-27</td>
                                            <td class="text-end">$1,190</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alerts & Events -->
                <div class="col-lg-4">
                    <!-- Low Stock Alerts -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="card-title m-0">Low Stock Alerts</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="alert-item">
                                <div class="alert-icon bg-danger">
                                    <i class="bi bi-exclamation-lg"></i>
                                </div>
                                <div class="alert-info">
                                    <div class="alert-title">Diamond Studs 1ct</div>
                                    <div class="alert-desc">Quantity: 2 / 5</div>
                                </div>
                            </div>
                            <div class="alert-item">
                                <div class="alert-icon bg-warning">
                                    <i class="bi bi-exclamation-lg"></i>
                                </div>
                                <div class="alert-info">
                                    <div class="alert-title">18K Gold Chain 20"</div>
                                    <div class="alert-desc">Quantity: 3 / 5</div>
                                </div>
                            </div>
                            <div class="alert-item">
                                <div class="alert-icon bg-danger">
                                    <i class="bi bi-exclamation-lg"></i>
                                </div>
                                <div class="alert-info">
                                    <div class="alert-title">Emerald Pendant</div>
                                    <div class="alert-desc">Quantity: 1 / 3</div>
                                </div>
                            </div>
                            <a href="#" class="view-all-btn">
                                <i class="bi bi-box-arrow-in-down me-1"></i> View All Inventory
                            </a>
                        </div>
                    </div>

                    <!-- Upcoming Events -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="card-title m-0">Upcoming Events</h6>
                        </div>
                        <div class="card-body">
                            <div class="event-item">
                                <div class="event-date">May 15, 2023 - 9:00 AM</div>
                                <div class="event-title">Inventory Audit</div>
                            </div>
                            <div class="event-item">
                                <div class="event-date">May 20, 2023 - 10:00 AM</div>
                                <div class="event-title">New Collection Launch</div>
                            </div>
                            <div class="event-item">
                                <div class="event-date">May 22, 2023 - 2:00 PM</div>
                                <div class="event-title">Staff Meeting</div>
                            </div>
                            <a href="#" class="view-all-btn mt-2">
                                <i class="bi bi-calendar me-1"></i> View Calendar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('.main-content').classList.toggle('active');
            document.querySelector('.topbar').classList.toggle('active');
        });
        
        // Add active class to nav items
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>