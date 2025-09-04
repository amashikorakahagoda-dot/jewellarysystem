<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jewelry Inventory Management - @yield('title', 'Dashboard')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <style>
        .spin {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Toastr custom positioning */
        #toast-container {
            z-index: 9999;
        }
        
        /* Custom toastr styles */
        .toast-success {
            background-color: #28a745 !important;
        }
        .toast-error {
            background-color: #dc3545 !important;
        }
        .toast-info {
            background-color: #17a2b8 !important;
        }
        .toast-warning {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }
    </style>
</head>
<body class="bg-gray-50 font-poppins">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="flex-shrink-0 flex items-center">
                            <div class="flex items-center">
                                <svg class="h-8 w-8 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                                </svg>
                                <span class="ml-2 text-xl font-bold text-gray-800">Jewelry Inventory</span>
                            </div>
                        </div>
                        <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                            <a href="{{ route('inventory.index') }}" class="border-blue-500 text-gray-900 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium {{ request()->routeIs('inventory.index') ? 'border-blue-500' : 'border-transparent hover:border-gray-300 hover:text-gray-700' }}">
                                Dashboard
                            </a>
                            <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                                Reports
                            </a>
                            <a href="{{ route('admin.vendors.index') }}" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium {{ request()->routeIs('admin.vendors.index') ? 'border-blue-500' : '' }}">
                                Suppliers
                            </a>
                        </div>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:items-center">
                        <div class="relative mr-4">
                            <div class="flex items-center">
                                <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" class="search-input form-control pl-10 pr-4 py-2 rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Search..." aria-label="Search">
                            </div>
                        </div>
                        <button class="bg-white p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none">
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </button>
                        <div class="ml-3 relative">
                            <div>
                                <button class="flex text-sm rounded-full focus:outline-none" id="user-menu-button">
                                    <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name=Admin&background=3b82f6&color=fff" alt="">
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Mobile Menu Button -->
                    <div class="sm:hidden flex items-center">
                        <button id="mobileMenuToggle" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="sm:hidden hidden bg-white shadow-md">
                <div class="pt-2 pb-3 space-y-1">
                    <a href="{{ route('inventory.index') }}" class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('inventory.index') ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800' }} text-base font-medium">
                        Dashboard
                    </a>
                    <a href="#" class="block pl-3 pr-4 py-2 border-l-4 border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 text-base font-medium">
                        Reports
                    </a>
                    <a href="{{ route('admin.vendors.index') }}" class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('admin.vendors.index') ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800' }} text-base font-medium">
                        Suppliers
                    </a>
                    <div class="pl-3 pr-4 py-2">
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="search-input form-control pl-10 pr-4 py-2 rounded-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm w-full" placeholder="Search..." aria-label="Search">
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main>
            <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
                @yield('content')
            </div>
        </main>
    </div>

<script>
    // Configure Toastr
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };

    // Mobile menu toggle
    document.getElementById('mobileMenuToggle').addEventListener('click', function() {
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenu.classList.toggle('hidden');
    });

    // AJAX-based search functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInputs = document.querySelectorAll('.search-input');
        let tableBody, footerText, noResults, paginationContainer, loadingSpinner;

        // Initialize elements only if they exist (for pages with tables)
        if (document.querySelector('.inventory-table')) {
            tableBody = document.querySelector('.inventory-table tbody');
            footerText = document.querySelector('.footer-text');
            noResults = document.getElementById('noResults');
            paginationContainer = document.querySelector('.pagination-container');
            loadingSpinner = document.createElement('div');
            loadingSpinner.id = 'loadingSpinner';
            loadingSpinner.className = 'text-center text-gray-500 mt-3';
            loadingSpinner.style.display = 'none';
            loadingSpinner.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
            if (document.querySelector('.table-responsive')) {
                document.querySelector('.table-responsive').before(loadingSpinner);
            }
        }

        // Debounced Search Function
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        const debouncedSearch = debounce(performSearch, 300);

        // Sync search inputs and trigger search
        searchInputs.forEach(input => {
            input.addEventListener('keyup', function() {
                searchInputs.forEach(otherInput => {
                    if (otherInput !== input) otherInput.value = input.value;
                });
                debouncedSearch();
            });
        });

        // Determine the correct route based on the current page
        function getSearchRoute() {
            const path = window.location.pathname;
            if (path.includes('/vendors')) {
                return '{{ route("admin.vendors.index") }}';
            } else if (path.includes('/customers')) {
                return '{{ route("admin.customers.index") }}';
            } else {
                return '{{ route("inventory.index") }}'; // Default to inventory
            }
        }

        function performSearch(page = 1) {
            if (!tableBody) return; // Exit if not on a table-based page
            const searchValue = searchInputs[0].value;
            const url = `${getSearchRoute()}?search=${encodeURIComponent(searchValue)}&page=${page}`;

            loadingSpinner.style.display = 'block';
            if (noResults) noResults.style.display = 'none';

            fetch(url, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                loadingSpinner.style.display = 'none';

                // Update table based on data type
                if (tableBody) {
                    tableBody.innerHTML = data.items ? data.items.map(item => {
                        return `
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                <i class="fas fa-gem text-blue-500"></i>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">${item.name}</div>
                                            <div class="text-sm text-gray-500">ID: ${item.id}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.category}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.quantity}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.supplier}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.last_updated ? new Date(item.last_updated).toLocaleDateString() : 'N/A'}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="${item.edit_url}" class="text-blue-600 hover:text-blue-900 mr-4"><i class="fas fa-edit"></i></a>
                                    <button class="text-red-600 hover:text-red-900 delete-btn" data-id="${item.id}"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        `;
                    }).join('') : '';

                    // Show/hide no results message
                    if (noResults) {
                        noResults.style.display = data.items.length === 0 ? 'block' : 'none';
                    }

                    // Update footer text
                    if (footerText) {
                        footerText.textContent = `Showing ${data.from} to ${data.to} of ${data.total} items`;
                    }

                    // Update pagination
                    if (paginationContainer) {
                        paginationContainer.innerHTML = `
                            <div class="footer-text">Showing ${data.from} to ${data.to} of ${data.total} items</div>
                            <nav class="flex justify-end">
                                <ul class="pagination flex space-x-1">
                                    ${data.current_page > 1 ?
                                        `<li><a href="#" class="px-3 py-2 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50" data-page="${data.current_page - 1}">Previous</a></li>` :
                                        `<li><span class="px-3 py-2 bg-gray-100 border border-gray-300 rounded-md text-sm font-medium text-gray-500 cursor-not-allowed">Previous</span></li>`
                                    }
                                    ${Array.from({ length: data.last_page }, (_, i) => i + 1).map(page => `
                                        <li><a href="#" class="px-3 py-2 ${page === data.current_page ? 'bg-blue-500 text-white' : 'bg-white text-gray-700'} border border-gray-300 rounded-md text-sm font-medium hover:bg-gray-50" data-page="${page}">${page}</a></li>
                                    `).join('')}
                                    ${data.current_page < data.last_page ?
                                        `<li><a href="#" class="px-3 py-2 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50" data-page="${data.current_page + 1}">Next</a></li>` :
                                        `<li><span class="px-3 py-2 bg-gray-100 border border-gray-300 rounded-md text-sm font-medium text-gray-500 cursor-not-allowed">Next</span></li>`
                                    }
                                </ul>
                            </nav>
                        `;

                        // Add event listeners for pagination links
                        paginationContainer.querySelectorAll('.pagination a').forEach(link => {
                            link.addEventListener('click', function(e) {
                                e.preventDefault();
                                const page = this.getAttribute('data-page');
                                if (page) performSearch(page);
                            });
                        });
                    }

                    // Re-attach delete event listeners (if applicable)
                    document.querySelectorAll('.delete-btn').forEach(button => {
                        button.addEventListener('click', function() {
                            // Implement delete functionality if needed
                            toastr.info('Delete functionality not implemented in this layout.');
                        });
                    });
                }
            })
            .catch(error => {
                loadingSpinner.style.display = 'none';
                if (noResults) {
                    noResults.style.display = 'block';
                    noResults.textContent = 'Error loading data';
                }
                toastr.error('Error loading search results');
                console.error('Error fetching data:', error);
            });
        }

        // Clear search
        window.clearSearch = function() {
            searchInputs.forEach(input => input.value = '');
            if (document.getElementById('mobileMenu')) {
                document.getElementById('mobileMenu').classList.add('hidden');
            }
            if (tableBody) performSearch();
        };
    });

    /* ---------------------------
       Vendor CRUD with Toastr
    --------------------------- */

    $(document).ready(function() {
        // Prevent all forms from submitting normally and handle with AJAX
        $(document).on('submit', 'form[data-ajax="true"], #vendorForm, #editVendorForm', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const form = $(this);
            const method = form.find('input[name="_method"]').val() || form.attr('method') || 'POST';
            const submitBtn = form.find('button[type="submit"]');
            const originalText = submitBtn.html();
            
            // Show loading state
            if (method.toLowerCase() === 'put') {
                submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Updating...').prop('disabled', true);
            } else if (method.toLowerCase() === 'delete') {
                submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Deleting...').prop('disabled', true);
            } else {
                submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Adding...').prop('disabled', true);
            }
            
            // Prepare form data
            const formData = new FormData(this);
            
            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message || 'Operation completed successfully!');
                        
                        // Reset form if it's an add form
                        if (method.toLowerCase() === 'post') {
                            form[0].reset();
                        }
                        
                        // Close any open modals
                        $('.modal').modal('hide');
                        
                        // Reload page after delay
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        toastr.error(response.message || 'Operation failed');
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        // Validation errors
                        const errors = xhr.responseJSON.errors;
                        let errorMessage = 'Please fix the following errors:\n';
                        Object.keys(errors).forEach(function(field) {
                            errorMessage += '• ' + errors[field][0] + '\n';
                        });
                        toastr.error(errorMessage);
                    } else {
                        const response = xhr.responseJSON;
                        toastr.error(response?.message || 'An unexpected error occurred');
                    }
                    console.error('AJAX Error:', xhr);
                },
                complete: function() {
                    // Reset button state
                    submitBtn.html(originalText).prop('disabled', false);
                }
            });
        });

        // Handle edit buttons - populate modal
        $(document).on('click', '[data-bs-toggle="modal"][data-vendor-id]', function() {
            const vendorId = $(this).data('vendor-id');
            const vendorName = $(this).data('vendor-name');
            const vendorEmail = $(this).data('vendor-email');
            const vendorPhone = $(this).data('vendor-phone');
            const vendorContact = $(this).data('vendor-contact');
            
            // Populate edit form
            $('#edit_name').val(vendorName);
            $('#edit_email').val(vendorEmail);
            $('#edit_phone').val(vendorPhone);
            $('#edit_contact_person').val(vendorContact);
            
            // Set form action
            $('#editVendorForm').attr('action', `/admin/vendors/${vendorId}`);
        });

        // Handle delete buttons with confirmation
        $(document).on('click', '.delete-vendor-btn, .btn-delete', function(e) {
            e.preventDefault();
            
            const vendorId = $(this).data('id') || $(this).data('vendor-id');
            const vendorName = $(this).data('name') || $(this).data('vendor-name') || 'this vendor';
            
            if (confirm(`Are you sure you want to delete "${vendorName}"?`)) {
                const deleteBtn = $(this);
                const originalText = deleteBtn.html();
                
                deleteBtn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
                
                $.ajax({
                    url: `/admin/vendors/${vendorId}`,
                    type: 'POST',
                    data: {
                        '_method': 'DELETE'
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message || 'Vendor deleted successfully!');
                            setTimeout(() => window.location.reload(), 1500);
                        } else {
                            toastr.error(response.message || 'Failed to delete vendor');
                        }
                    },
                    error: function(xhr) {
                        const response = xhr.responseJSON;
                        toastr.error(response?.message || 'An error occurred while deleting the vendor');
                        console.error('Delete Error:', xhr);
                    },
                    complete: function() {
                        deleteBtn.html(originalText).prop('disabled', false);
                    }
                });
            }
        });
    });
</script>

</body>
</html>