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
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li><a class="dropdown-item" href="{{ route('admin.vendors.index', ['filter' => 'recent_orders']) }}">Recent Orders</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.vendors.index', ['filter' => 'items_supplied']) }}">Items Supplied</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.vendors.index') }}">Clear Filter</a></li>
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

    <!-- Footer -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
        <div class="footer-text">Showing {{ $vendors->firstItem() }} to {{ $vendors->lastItem() }} of {{ $vendors->total() }} vendors</div>
        <nav>
            {{ $vendors->links('pagination::bootstrap-5') }}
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
@endsection

@section('scripts')
<script>
    // Mobile sidebar toggle
    document.getElementById('mobileSidebarToggle').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('active');
    });

    // Desktop sidebar toggle
    document.getElementById('sidebarToggle').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('active');
    });

    // Toggle active class on header buttons
    const buttons = document.querySelectorAll('.header-btn');
    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });
</script>
@endsection