<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Luxury Gems - Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root {
    --sidebar-width: 240px;
    --topbar-height: 70px;
    --accent: #f1c40f;
}
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #0d1117;
    color: #e6e6e6;
    overflow-x: hidden;
    min-height: 100vh;
}
/* Sidebar */
.sidebar {
    width: var(--sidebar-width);
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background-color: #000;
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
    border-bottom: 1px solid #333;
    margin-bottom: 15px;
}
.sidebar-header h5 { color:#fff; }
.sidebar-header small { color: #e6b800; }
.sidebar-menu { padding: 0 15px; }
.sidebar-menu .nav-link {
    color: #fff;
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
    color: #e6b800;
    background-color: #1a1a1a;
    border-left: 3px solid #e6b800;
}
.sidebar-menu .nav-link i { margin-right: 12px; font-size: 1.1rem; width: 24px; text-align: center; }
.sidebar-divider { border-top: 2px solid #333; margin: 15px 0; padding:0px; }
.sidebar-logout .nav-link { color: #fff; transition: all 0.3s; }
.sidebar-logout .nav-link {
    color: #fff; /* same as other menu text */
    transition: all 0.3s;
}
.sidebar-logout .nav-link:hover {
    color: #e6b800; /* same hover color as other links */
    background-color: #1a1a1a;
    border-left: 3px solid #e6b800;
}

/* Topbar */
.topbar {
    height: var(--topbar-height);
    position: fixed;
    top: 0;
    right: 0;
    left: var(--sidebar-width);
    background-color: #121212;
    z-index: 999;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    display: flex;
    align-items: center;
    padding: 0 25px;
    border-bottom: 1px solid #222;
    transition: all 0.3s ease;
}
.topbar input { width: 250px; }
.topbar-icon {
    width: 40px; height: 40px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    background-color: #1a1a1a;
    color: #aaa; margin-left: 15px;
    cursor: pointer;
}
.topbar-icon:hover { background-color: #222; color: #fff; }
/* Main content */
.main-content {
    margin-left: var(--sidebar-width);
    padding-top: var(--topbar-height);
    min-height: 100vh;
    padding: 25px;
    transition: all 0.3s ease;
}
.page-title { color: #fff; font-weight: 600; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #2a2a2a; }
/* Cards */
.card {
    background-color: #000;
    border: 1px solid #2a2a2a;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    margin-bottom: 25px;
    border-radius: 10px;
    overflow: hidden;
}
/* Stat Cards */
.stat-card { transition: transform 0.3s; }
.stat-card:hover { transform: translateY(-5px); }
.stat-card .card-body {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
}
.stat-label { font-size: 0.9rem; color: #aaa; margin-bottom: 5px; }
.stat-value { font-size: 1.8rem; font-weight: 700; color: #fff; }
.stat-icon {
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 50px; height: 50px;
    border-radius: 50%;
}
.stat-card-1 .stat-icon { background-color: #007bff; color: #fff; }
.stat-card-2 .stat-icon { background-color: #6f42c1; color: #fff; }
.stat-card-3 .stat-icon { background-color: #28a745; color: #fff; }
.stat-card-4 .stat-icon { background-color: #8b4513; color: #f1c40f; }
/* Event Items */
.event-item { border-radius:10px; padding:15px; color:#fff; margin-bottom:10px; }
.view-calendar-btn { text-decoration:none; display:block; text-align:center; padding:10px 0; border-radius:8px; font-weight:600; }

/* Custom table styles */
.table {
    color: #e6e6e6;
    border-color: #2a2a2a;
}
.table thead th {
    border-bottom: 2px solid #2a2a2a;
    color: #f1c40f;
    font-weight: 600;
}
.table tbody tr {
    transition: background-color 0.2s;
}
.table tbody tr:hover {
    background-color: rgba(255, 255, 255, 0.05);
}

/* Modal styles */
.modal-content {
    background-color: #121212;
    border: 1px solid #2a2a2a;
    color: #e6e6e6;
}
.modal-header {
    border-bottom: 1px solid #2a2a2a;
}
.modal-footer {
    border-top: 1px solid #2a2a2a;
}
.form-control, .form-select {
    background-color: #1a1a1a;
    border: 1px solid #2a2a2a;
    color: #e6e6e6;
}
.form-control:focus, .form-select:focus {
    background-color: #1a1a1a;
    border-color: #f1c40f;
    color: #e6e6e6;
    box-shadow: 0 0 0 0.25rem rgba(241, 196, 15, 0.25);
}
.btn-warning {
    background-color: #f1c40f;
    border-color: #f1c40f;
    color: #000;
    font-weight: 600;
}
.btn-secondary {
    background-color: #2a2a2a;
    border-color: #2a2a2a;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
    }
    .sidebar.active {
        transform: translateX(0);
    }
    .topbar, .main-content {
        left: 0;
    }
    .topbar.active, .main-content.active {
        left: var(--sidebar-width);
    }
    .topbar {
        padding: 0 15px;
    }
    .topbar input {
        width: 150px;
    }
}
</style>
</head>
<body>
<!-- Sidebar -->
<div class="sidebar">
    <div>
        <div class="sidebar-header px-3 mb-3">
            <div class="d-flex align-items-center">
                <img src="{{ asset('images/img1.png') }}" alt="Image" width="45" height="45" class="rounded-circle me-3">
                <div>
                    <h5 class="mb-0">Luxury Gems</h5>
                    <small>Admin Panel</small>
                </div>
            </div>
        </div>

        <div class="sidebar-menu px-2">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-people me-2"></i>Accounts</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-boxes me-2"></i>Inventory Management</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-graph-up me-2"></i>Sales</a></li>
            </ul>
        </div>
    </div>
    <div class="px-3 mb-3">
        <div class="sidebar-divider my-2"></div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link sidebar-logout" href="#"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
    </div>
</div>

<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between px-4" style="height: 70px; background-color: #000; color: #fff;">
    <div class="d-flex align-items-center">
        <button class="btn btn-dark d-lg-none me-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <h4 class="mb-0 text-white d-none d-lg-block">Admin Dashboard</h4>
    </div>
    <div class="d-flex align-items-center ms-auto gap-3">
        <input type="text" class="form-control form-control-sm bg-dark border-0 text-white" placeholder="Search..." style="min-width: 250px;">
        <div class="topbar-icon position-relative"><i class="bi bi-bell fs-5 text-white"></i></div>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://ui-avatars.com/api/?name=Main+Arjasingpa&background=4e73df&color=fff" alt="User" class="rounded-circle" style="width:35px; height:35px; margin-right:8px;">
                <span>Mihin Ariyasingha</span>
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

<!-- Main Content -->
<main class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="page-title">Dashboard</h2>
           
        </div>

        <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-1 h-100">
                    <div class="card-body">
                        <i class="bi bi-people-fill stat-icon"></i>
                        <div>
                            <div class="stat-label">Total Customers</div>
                            <div class="stat-value">1,247</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-2 h-100">
                    <div class="card-body">
                        <i class="bi bi-box-seam stat-icon"></i>
                        <div>
                            <div class="stat-label">Inventory Items</div>
                            <div class="stat-value">842</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-3 h-100">
                    <div class="card-body">
                         <i class="bi bi-cart-fill stat-icon"></i>
                        <div>
                            <div class="stat-label">Monthly Sales</div>
                            <div class="stat-value" id="monthlySales">$58,492</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-4 h-100">
                    <div class="card-body">
                        <i class="bi bi-graph-up-arrow stat-icon"></i>
                        <div>
                            <div class="stat-label">Growth</div>
                            <div class="stat-value">+12.5%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lower Row -->
        <div class="row">
            <!-- Recent Sales -->
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="card-title m-0">Recent Sales</h6>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-warning" id="filterSalesBtn">
                                <i class="bi bi-funnel"></i> Filter
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" id="refreshSalesBtn">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </div>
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
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="salesTableBody">
                                    <!-- Sales data will be populated here -->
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
                        <h6 class="card-title m-0" style="color:#fff; border-bottom: 1px solid #444; padding-bottom: 10px;">Low Stock Alerts</h6>
                    </div>
                    <div class="card-body p-3">
                        <!-- Alert Items -->
                        <div class="alert-item mb-3 p-2 rounded" style="background-color:#330000; display:flex; gap:10px; align-items:center;">
                            <div class="alert-icon rounded-circle d-flex align-items-center justify-content-center" style="width:35px; height:35px; background-color:#dc3545; color:#fff;">
                                <i class="bi bi-exclamation-lg"></i>
                            </div>
                            <div class="alert-info">
                                <div class="alert-title" style="font-weight:600; color:#fff;">Diamond Studs 1ct</div>
                                <div class="alert-desc" style="color:#ffb3b3;">Quantity: 2 / 5</div>
                            </div>
                        </div>
                        <div class="alert-item mb-3 p-2 rounded" style="background-color:#332600; display:flex; gap:10px; align-items:center;">
                            <div class="alert-icon rounded-circle d-flex align-items-center justify-content-center" style="width:35px; height:35px; background-color:#ffc107; color:#000;">
                                <i class="bi bi-exclamation-lg"></i>
                            </div>
                            <div class="alert-info">
                                <div class="alert-title" style="font-weight:600; color:#fff;">18K Gold Chain 20"</div>
                                <div class="alert-desc" style="color:#fff3cd;">Quantity: 3 / 5</div>
                            </div>
                        </div>
                        <div class="alert-item mb-3 p-2 rounded" style="background-color:#330000; display:flex; gap:10px; align-items:center;">
                            <div class="alert-icon rounded-circle d-flex align-items-center justify-content-center" style="width:35px; height:35px; background-color:#dc3545; color:#fff;">
                                <i class="bi bi-exclamation-lg"></i>
                            </div>
                            <div class="alert-info">
                                <div class="alert-title" style="font-weight:600; color:#fff;">Emerald Pendant</div>
                                <div class="alert-desc" style="color:#ffb3b3;">Quantity: 1 / 3</div>
                            </div>
                        </div>
                        <a href="#" class="d-block text-center text-warning fw-bold mt-2" style="text-decoration: none; padding: 10px 0;">
                            View All Inventory
                        </a>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="card">
                    <div class="card-header" style="background-color:#000; color:#fff; display:flex; align-items:center; justify-content:space-between;">
                        <h6 class="card-title m-0">Upcoming Events</h6>
                        <i class="bi bi-calendar-event fs-5"></i>
                    </div>
                    <div class="card-body p-3">
                        <!-- Line under title -->
                        <div style="height:0.5px; background-color:#444; margin-bottom:15px;"></div>

                        <!-- Event Items -->
                        <div class="event-item mb-3 p-3 rounded" style="background-color:#5a32a3; color:#fff;">
                            <div class="event-date fw-bold">May 15, 2023 - 9:00 AM</div>
                            <div class="event-title fw-semibold">Inventory Audit</div>
                        </div>
                        <div class="event-item mb-3 p-3 rounded" style="background-color:#0062cc; color:#fff;">
                            <div class="event-date fw-bold">May 20, 2023 - 10:00 AM</div>
                            <div class="event-title fw-semibold">New Collection Launch</div>
                        </div>
                        <div class="event-item mb-3 p-3 rounded" style="background-color:#6b3e1f; color:#fff;">
                            <div class="event-date fw-bold">May 22, 2023 - 2:00 PM</div>
                            <div class="event-title fw-semibold">Staff Meeting</div>
                        </div>

                        <!-- View Calendar Button -->
                        <a href="#" class="view-calendar-btn d-block text-center fw-bold mt-2" style="text-decoration:none; color:#ffc107; padding:10px 0;">
                            View Calendar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Add Sale Modal -->
<div class="modal fade" id="addSaleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Sale</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addSaleForm">
                    <div class="mb-3">
                        <label for="saleItem" class="form-label">Item Name</label>
                        <input type="text" class="form-control" id="saleItem" required>
                    </div>
                    <div class="mb-3">
                        <label for="saleCustomer" class="form-label">Customer Name</label>
                        <input type="text" class="form-control" id="saleCustomer" required>
                    </div>
                    <div class="mb-3">
                        <label for="saleDate" class="form-label">Date</label>
                        <input type="date" class="form-control" id="saleDate" required>
                    </div>
                    <div class="mb-3">
                        <label for="saleAmount" class="form-label">Amount ($)</label>
                        <input type="number" class="form-control" id="saleAmount" min="0" step="0.01" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="saveSaleBtn">Save Sale</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
<script>
// Database simulation for sales records
let salesDatabase = [
    { id: 1, item: "Diamond Engagement Ring", customer: "Emma Johnson", date: "2023-05-01", amount: 2499 },
    { id: 2, item: "Gold Chain Necklace", customer: "Michael Smith", date: "2023-04-30", amount: 889 },
    { id: 3, item: "Sapphire Earrings", customer: "Sophia Williams", date: "2023-04-29", amount: 1250 },
    { id: 4, item: "Pearl Bracelet", customer: "James Brown", date: "2023-04-28", amount: 850 },
    { id: 5, item: "Silver Watch", customer: "Olivia Davis", date: "2023-04-27", amount: 1190 },
    { id: 6, item: "Ruby Ring", customer: "William Taylor", date: "2023-04-26", amount: 1750 },
    { id: 7, item: "Emerald Pendant", customer: "Ava Martinez", date: "2023-04-25", amount: 950 },
    { id: 8, item: "Diamond Tennis Bracelet", customer: "Benjamin Anderson", date: "2023-04-24", amount: 3200 },
    { id: 9, item: "Gold Hoop Earrings", customer: "Charlotte Thomas", date: "2023-04-23", amount: 750 },
    { id: 10, item: "Platinum Wedding Band", customer: "Henry Jackson", date: "2023-04-22", amount: 1500 }
];

// DOM Elements
const salesTableBody = document.getElementById('salesTableBody');
const addSaleBtn = document.getElementById('addSaleBtn');
const saveSaleBtn = document.getElementById('saveSaleBtn');
const refreshSalesBtn = document.getElementById('refreshSalesBtn');
const monthlySalesElement = document.getElementById('monthlySales');

// Initialize the dashboard
document.addEventListener('DOMContentLoaded', function() {
    // Initialize sales table
    renderSalesTable();
    
    // Calculate and display monthly sales
    updateMonthlySales();
    
    // Initialize modal
    const addSaleModal = new bootstrap.Modal(document.getElementById('addSaleModal'));
    
    // Event listeners
    addSaleBtn.addEventListener('click', function() {
        // Reset form
        document.getElementById('addSaleForm').reset();
        // Set today's date as default
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('saleDate').value = today;
        // Show modal
        addSaleModal.show();
    });
    
    saveSaleBtn.addEventListener('click', function() {
        addSale();
        addSaleModal.hide();
    });
    
    refreshSalesBtn.addEventListener('click', function() {
        renderSalesTable();
        updateMonthlySales();
    });
    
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
});

// Function to render sales table
function renderSalesTable() {
    // Clear existing table rows
    salesTableBody.innerHTML = '';
    
    // Sort sales by date (newest first)
    const sortedSales = [...salesDatabase].sort((a, b) => 
        new Date(b.date) - new Date(a.date)
    );
    
    // Add sales to table
    sortedSales.forEach(sale => {
        const row = document.createElement('tr');
        
        // Format date for display
        const formattedDate = new Date(sale.date).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
        
        // Format currency
        const formattedAmount = new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD'
        }).format(sale.amount);
        
        row.innerHTML = `
            <td>${sale.item}</td>
            <td>${sale.customer}</td>
            <td>${formattedDate}</td>
            <td class="text-end">${formattedAmount}</td>
            <td class="text-end">
                <button class="btn btn-sm btn-outline-warning me-1 edit-sale" data-id="${sale.id}">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger delete-sale" data-id="${sale.id}">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        
        salesTableBody.appendChild(row);
    });
    
    // Add event listeners for delete buttons
    document.querySelectorAll('.delete-sale').forEach(button => {
        button.addEventListener('click', function() {
            const saleId = parseInt(this.getAttribute('data-id'));
            deleteSale(saleId);
        });
    });
    
    // Add event listeners for edit buttons
    document.querySelectorAll('.edit-sale').forEach(button => {
        button.addEventListener('click', function() {
            const saleId = parseInt(this.getAttribute('data-id'));
            editSale(saleId);
        });
    });
}

// Function to add a new sale
function addSale() {
    const item = document.getElementById('saleItem').value;
    const customer = document.getElementById('saleCustomer').value;
    const date = document.getElementById('saleDate').value;
    const amount = parseFloat(document.getElementById('saleAmount').value);
    
    if (item && customer && date && !isNaN(amount)) {
        // Create new sale object
        const newSale = {
            id: salesDatabase.length > 0 ? Math.max(...salesDatabase.map(s => s.id)) + 1 : 1,
            item: item,
            customer: customer,
            date: date,
            amount: amount
        };
        
        // Add to database
        salesDatabase.push(newSale);
        
        // Update table
        renderSalesTable();
        updateMonthlySales();
        
        // Show success message
        showToast('Sale added successfully!', 'success');
    }
}

// Function to delete a sale
function deleteSale(id) {
    if (confirm('Are you sure you want to delete this sale record?')) {
        // Remove from database
        salesDatabase = salesDatabase.filter(sale => sale.id !== id);
        
        // Update table
        renderSalesTable();
        updateMonthlySales();
        
        // Show success message
        showToast('Sale deleted successfully!', 'success');
    }
}

// Function to edit a sale (simplified for this example)
function editSale(id) {
    const sale = salesDatabase.find(s => s.id === id);
    if (sale) {
        // For simplicity, we'll just populate the modal with the sale data
        document.getElementById('saleItem').value = sale.item;
        document.getElementById('saleCustomer').value = sale.customer;
        document.getElementById('saleDate').value = sale.date;
        document.getElementById('saleAmount').value = sale.amount;
        
        // Change modal title and button
        document.querySelector('#addSaleModal .modal-title').textContent = 'Edit Sale';
        document.getElementById('saveSaleBtn').textContent = 'Update Sale';
        
        // Store the sale ID in a data attribute for later reference
        document.getElementById('saveSaleBtn').setAttribute('data-sale-id', id);
        
        // Show modal
        const addSaleModal = new bootstrap.Modal(document.getElementById('addSaleModal'));
        addSaleModal.show();
        
        // Update save button behavior for edit
        saveSaleBtn.onclick = function() {
            updateSale(id);
            addSaleModal.hide();
        };
    }
}

// Function to update a sale
function updateSale(id) {
    const item = document.getElementById('saleItem').value;
    const customer = document.getElementById('saleCustomer').value;
    const date = document.getElementById('saleDate').value;
    const amount = parseFloat(document.getElementById('saleAmount').value);
    
    if (item && customer && date && !isNaN(amount)) {
        // Find the sale in the database
        const saleIndex = salesDatabase.findIndex(s => s.id === id);
        
        if (saleIndex !== -1) {
            // Update the sale
            salesDatabase[saleIndex] = {
                id: id,
                item: item,
                customer: customer,
                date: date,
                amount: amount
            };
            
            // Update table
            renderSalesTable();
            updateMonthlySales();
            
            // Show success message
            showToast('Sale updated successfully!', 'success');
            
            // Reset save button behavior
            saveSaleBtn.onclick = function() {
                addSale();
                document.getElementById('addSaleModal').hide();
            };
        }
    }
}

// Function to calculate and update monthly sales
function updateMonthlySales() {
    const now = new Date();
    const currentMonth = now.getMonth();
    const currentYear = now.getFullYear();
    
    // Filter sales for current month
    const monthlySales = salesDatabase.filter(sale => {
        const saleDate = new Date(sale.date);
        return saleDate.getMonth() === currentMonth && saleDate.getFullYear() === currentYear;
    });
    
    // Calculate total sales
    const totalSales = monthlySales.reduce((sum, sale) => sum + sale.amount, 0);
    
    // Update display
    monthlySalesElement.textContent = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(totalSales);
}

// Function to show toast notifications
function showToast(message, type) {
    // Create toast element if it doesn't exist
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.style.position = 'fixed';
        toastContainer.style.bottom = '20px';
        toastContainer.style.right = '20px';
        toastContainer.style.zIndex = '2000';
        document.body.appendChild(toastContainer);
    }
    
    // Create toast
    const toast = document.createElement('div');
    toast.className = `toast show align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0`;
    toast.style.marginBottom = '10px';
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');
    
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
</script>
</body>
</html>