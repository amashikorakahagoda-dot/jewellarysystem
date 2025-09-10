@extends('layouts.admin')

@section('title', 'Vendors Management')

@section('content')
<div class="container-fluid">
    <!-- Inventory Header -->
    <div class="inventory-header rounded" style="background-color: #000; color: #fff;">
        <div class="d-flex justify-content-start align-items-center flex-wrap gap-3">
            <!-- Customers Button -->
            <a href="{{ route('admin.customers.index') }}">
                <button class="header-btn">
                    <i class="bi bi-person-fill"></i> Customers
                </button>
            </a>

            <!-- Vendors Button -->
            <a href="{{ route('admin.vendors.index') }}">
                <button class="header-btn active">
                    <i class="bi bi-building me-1"></i> Vendors
                </button>
            </a>
        </div>
        <div style="border-top: 1px solid #444; padding: 3px 10px;"></div>
         
        <!-- Vendor Accounts Section -->
        <div class="d-flex justify-content-between align-items-center gap-3 mt-4" style="max-width: 100%;">
            <h5 class="text-white mb-0">Vendor Accounts</h5>
            <div class="d-flex align-items-center" style="gap: 5px;">
                <!-- Search Bar -->
                <div style="position: relative; width: 200px; padding: 2px; border-radius: 2px;">
                    <i class="bi bi-search" style="position: absolute; left: 8px; top: 50%; transform: translateY(-50%); color: white; pointer-events: none;"></i>
                    <form action="{{ route('admin.vendors.index') }}" method="GET">
                        <input type="text" class="form-control form-control-sm text-white" name="search" value="{{ $search ?? '' }}" placeholder="Search vendors..." style="min-width: 150px; padding-left: 28px; background-color:#000; border: 1px solid #444;">
                    </form>
                </div>

                <!-- Filter Button -->
                <div class="dropdown">
                    <button class="btn d-flex align-items-center justify-content-center dropdown-toggle" type="button" data-bs-toggle="dropdown" style="background-color: #000; color: #fff; border: 1px solid #444; padding: 7px; border-radius: 7px;">
                        <i class="bi bi-funnel"></i>
                    </button>
                   <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="vendorFilterDropdown">
        <li><a class="dropdown-item" href="#" data-filter="recent_orders">Recent Orders</a></li>
        <li><a class="dropdown-item" href="#" data-filter="items_supplied">Items Supplied</a></li>
        <li><a class="dropdown-item" href="#" data-filter="">Clear Filter</a></li>
    </ul>
                </div>

                <!-- Add Vendor Button -->
                <button class="btn d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addvendorModal" style="background-color: #ffc107; color: #000; border: none; padding: 7px 12px; border-radius: 7px; white-space: nowrap;">
                    <i class="bi bi-plus ms-1"></i> Add Vendor
                </button>
            </div>
        </div>
    

    <!-- Success/Error Messages -->
    @if (session('success'))
        <div class="alert alert-success mt-3" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table -->
    <div class="table-responsive mt-3">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Vendor</th>
                    <th>Contact Person</th>
                    <th>Contact Info</th>
                    <th>Item Supplied</th>
                    <th>Last Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($vendors as $vendor)
                    <tr>
                        <td>
                            <div class="customer-info">
                                <div class="customer-avatar" style="background-color: white; color: #0d6efd; display: flex; align-items: center; justify-content: center; border-radius: 50%; width: 40px; height: 40px;">
                                    <i class="bi bi-building"></i>
                                </div>
                                <div style="margin-left: 10px;">
                                    <div class="customer-name">{{ $vendor->name }}</div>
                                    <div class="customer-sub">Vendor # {{ $vendor->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $vendor->contact_person }}</td>
                        <td class="contact-info">
                            <div><i class="bi bi-envelope"></i> {{ $vendor->email }}</div>
                            <div><i class="bi bi-telephone"></i> {{ $vendor->phone ?? 'N/A' }}</div>
                        </td>
                        <td>{{ $vendor->items_supplied }}</td>
                        <td>{{ $vendor->last_order ? \Carbon\Carbon::parse($vendor->last_order)->format('Y-m-d') : 'N/A' }}</td>
                        <td>
                            <a href="{{ route('admin.vendors.edit', $vendor->id) }}" class="action-btn action-edit"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('admin.vendors.destroy', $vendor->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this vendor?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn action-delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No vendors found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
</div>

    <!-- Table Footer -->
     <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
  <p class="footer-text">
    Showing {{ $vendors->count() }} of {{ $vendors->total() }} vendors
</p>

    <nav>
        <ul class="pagination mb-0">

            {{-- Previous Button --}}
            @if ($vendors->onFirstPage())
                <li class="page-item disabled"><span class="page-link">Previous</span></li>
            @else
                <li class="page-item"><a class="page-link" href="{{ $vendors->previousPageUrl() }}">Previous</a></li>
            @endif

            {{-- Page Numbers (limit to 5 pages) --}}
            @php
                $start = max($vendors->currentPage() - 2, 1);
                $end = min($vendors->currentPage() + 2, $vendors->lastPage());
            @endphp

            @for ($page = $start; $page <= $end; $page++)
                @if ($page == $vendors->currentPage())
                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $vendors->url($page) }}">{{ $page }}</a></li>
                @endif
            @endfor

            {{-- Next Button --}}
            @if ($vendors->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $vendors->nextPageUrl() }}">Next</a></li>
            @else
                <li class="page-item disabled"><span class="page-link">Next</span></li>
            @endif

        </ul>
    </nav>
</div>

    <!-- Add Vendor Modal -->
    <div class="modal fade" id="addvendorModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color:#1a2035; color:white; border-radius:12px;">
                <div class="modal-header" style="border: none;">
                    <h5 class="modal-title">Add New Vendor</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.vendors.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label" style="color:#ccc;">Vendor Name</label>
                            <input type="text" class="form-control form-control-sm custom-input" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="contact_person" class="form-label" style="color:#ccc;">Contact Person</label>
                            <input type="text" class="form-control form-control-sm custom-input" id="contact_person" name="contact_person" value="{{ old('contact_person') }}" required>
                            @error('contact_person')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label" style="color:#ccc;">Email Address</label>
                            <input type="email" class="form-control form-control-sm custom-input" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label" style="color:#ccc;">Phone Number</label>
                            <input type="text" class="form-control form-control-sm custom-input" id="phone" name="phone" value="{{ old('phone') }}">
                            @error('phone')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="modal-footer" style="border: none;">
                            <button type="button" class="btn" data-bs-dismiss="modal" style="background-color:#1a2035; color:white; border:1px solid #444;">Cancel</button>
                            <button type="submit" class="btn" style="background-color:#ffc107; color:black;">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Mobile responsive improvements */
@media (max-width: 768px) {
    .container-fluid {
        padding-left: 5px;
        padding-right: 5px;
    }
    
    .inventory-header {
        padding: 10px;
    }
    
    /* Header section mobile adjustments */
    .inventory-header .d-flex.justify-content-between {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 15px !important;
    }
    
    .inventory-header .d-flex.align-items-center[style*="gap: 5px"] {
        flex-wrap: wrap;
        width: 100%;
        gap: 8px !important;
    }
    
    /* Search bar mobile */
    .inventory-header .d-flex.align-items-center[style*="gap: 5px"] > div[style*="position: relative"] {
        width: 100% !important;
        order: 1;
        margin-bottom: 8px;
    }
    
    .inventory-header .d-flex.align-items-center[style*="gap: 5px"] > div[style*="position: relative"] input {
        width: 100% !important;
        min-width: unset !important;
    }
    
    /* Buttons container mobile */
    .inventory-header .dropdown,
    .inventory-header button[data-bs-target="#addvendorModal"] {
        order: 2;
    }
    
    /* Mobile table improvements */
    .table-responsive {
        font-size: 0.8rem;
        overflow-x: auto;
    }
    
    .table th,
    .table td {
        padding: 0.5rem 0.3rem;
        white-space: nowrap;
    }
    
    .customer-info {
        display: flex;
        align-items: center;
        min-width: 120px;
    }
    
    .customer-avatar {
        width: 30px !important;
        height: 30px !important;
        flex-shrink: 0;
    }
    
    .customer-name {
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .customer-sub {
        font-size: 0.7rem;
        color: #666;
    }
    
    .contact-info {
        min-width: 140px;
        font-size: 0.7rem;
    }
    
    .contact-info div {
        margin-bottom: 2px;
    }
    
    .action-btn {
        padding: 4px 6px;
        margin: 0 2px;
    }
    
    /* Footer mobile */
    .d-flex.justify-content-between.align-items-center.flex-wrap {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .footer-text {
        order: 2;
        margin: 0;
    }
    
    .pagination {
        order: 1;
        justify-content: center;
    }
    
    .pagination .page-link {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
    }
    
    /* Modal mobile */
    .modal-dialog {
        margin: 0.5rem;
        max-width: calc(100% - 1rem);
    }
    
    .modal-content {
        border-radius: 8px !important;
    }
    
    .modal-body {
        padding: 1rem;
    }
    
    .modal-footer {
        padding: 1rem;
        flex-direction: column;
        gap: 10px;
    }
    
    .modal-footer .btn {
        width: 100%;
    }
    
    .modal-footer .btn:last-child {
        order: -1;
    }
}

/* Very small screens (phones) */
@media (max-width: 576px) {
    .container-fluid {
        padding-left: 2px;
        padding-right: 2px;
    }
    
    .inventory-header {
        padding: 8px;
    }
    
    .inventory-header h5 {
        font-size: 1rem;
    }
    
    .table-responsive {
        font-size: 0.7rem;
    }
    
    .table th,
    .table td {
        padding: 0.3rem 0.2rem;
    }
    
    .customer-info > div {
        margin-left: 6px !important;
    }
    
    .pagination .page-link {
        padding: 0.2rem 0.4rem;
        font-size: 0.7rem;
    }
    
    /* Hide some columns on very small screens */
    .table td:nth-child(4),
    .table th:nth-child(4) {
        display: none;
    }
}

/* Horizontal scroll indicator for mobile tables */
@media (max-width: 768px) {
    .table-responsive::after {
        content: "← Scroll horizontally to see more →";
        display: block;
        text-align: center;
        font-size: 0.7rem;
        color: #666;
        padding: 5px;
        font-style: italic;
    }
}

/* Touch-friendly improvements */
@media (hover: none) and (pointer: coarse) {
    .btn, .action-btn, .page-link, .dropdown-toggle {
        min-height: 44px;
        min-width: 44px;
    }
    
    .dropdown-item {
        padding: 12px 16px;
    }
}
</style>

@endsection

@section('scripts')
<script>
    // Mobile sidebar toggle
    const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
    if (mobileSidebarToggle) {
        mobileSidebarToggle.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });
    }

    // Desktop sidebar toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });
    }

    // Toggle active class on header buttons
    const buttons = document.querySelectorAll('.header-btn');
    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });

    // Filter functionality
    document.addEventListener('DOMContentLoaded', function () {
        const dropdownItems = document.querySelectorAll('.dropdown-item');

        dropdownItems.forEach(item => {
            item.addEventListener('click', function (e) {
                e.preventDefault();

                const filter = this.getAttribute('data-filter');
                let url = '{{ route("admin.vendors.index") }}';

                if (filter) {
                    url += '?filter=' + filter;
                }

                window.location.href = url;
            });
        });
    });

    // Mobile-specific enhancements
    if (window.innerWidth <= 768) {
        // Auto-hide pagination text on very small screens
        const paginationText = document.querySelector('.footer-text');
        if (paginationText && window.innerWidth <= 480) {
            paginationText.style.fontSize = '0.7rem';
        }
        
        // Add touch feedback for action buttons
        document.querySelectorAll('.action-btn').forEach(btn => {
            btn.addEventListener('touchstart', function() {
                this.style.backgroundColor = '#e9ecef';
            });
            
            btn.addEventListener('touchend', function() {
                setTimeout(() => {
                    this.style.backgroundColor = '';
                }, 150);
            });
        });
        
        // Improve dropdown behavior on mobile
        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const dropdown = this.closest('.dropdown');
                const menu = dropdown.querySelector('.dropdown-menu');
                
                // Close other dropdowns
                document.querySelectorAll('.dropdown-menu.show').forEach(otherMenu => {
                    if (otherMenu !== menu) {
                        otherMenu.classList.remove('show');
                    }
                });
                
                // Toggle current dropdown
                menu.classList.toggle('show');
            });
        });
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                    menu.classList.remove('show');
                });
            }
        });
    }

    // Responsive table behavior
    function handleTableResponsiveness() {
        const table = document.querySelector('.table-responsive');
        if (table && window.innerWidth <= 768) {
            // Add scroll hint
            let scrollHint = table.querySelector('.scroll-hint');
            if (!scrollHint) {
                scrollHint = document.createElement('div');
                scrollHint.className = 'scroll-hint';
                scrollHint.style.cssText = 'text-align: center; font-size: 0.7rem; color: #666; padding: 5px; font-style: italic;';
                scrollHint.textContent = '← Scroll horizontally to see more →';
                table.appendChild(scrollHint);
            }
            
            // Hide scroll hint after user scrolls
            table.addEventListener('scroll', function() {
                if (scrollHint && table.scrollLeft > 0) {
                    scrollHint.style.opacity = '0.3';
                }
            });
        }
    }

    // Initialize responsive features
    handleTableResponsiveness();
    window.addEventListener('resize', handleTableResponsiveness);

    // Enhanced search experience for mobile
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput && window.innerWidth <= 768) {
        let searchTimeout;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            // Auto-submit after user stops typing for 1.5 seconds
            searchTimeout = setTimeout(() => {
                if (query.length >= 2 || query.length === 0) {
                    this.form.submit();
                }
            }, 1500);
        });
        
        // Submit on Enter key
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                clearTimeout(searchTimeout);
                this.form.submit();
            }
        });
    }
</script>
@endsection