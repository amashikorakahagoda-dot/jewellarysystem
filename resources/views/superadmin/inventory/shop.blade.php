<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Stripe.js for card payments -->
    <script src="https://js.stripe.com/v3/"></script>
    <!-- PayPal SDK -->
    <!-- <script src="https://www.paypal.com/sdk/js?client-id=test&currency=LKR"></script> -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        :root {
            --primary: #f1c40f;
            --dark-bg: #0d1117;
            --card-bg: #1a2035;
            --text-light: #e6e6e6;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--dark-bg);
            color: var(--text-light);
            min-height: 100vh;
        }
        
        .payment-option {
            border: 1px solid #444;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .payment-option:hover {
            border-color: var(--primary);
            background-color: rgba(241, 196, 15, 0.1);
        }
        
        .payment-option.selected {
            border-color: var(--primary);
            background-color: rgba(241, 196, 15, 0.2);
        }
        
        .payment-form {
            display: none;
        }
        
        .payment-form.active {
            display: block;
        }
        
        /* Existing styles remain the same */
        .navbar {
            background-color: #000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            padding: 80px 0;
            margin-bottom: 40px;
        }
        
        .product-card {
            background-color: var(--card-bg);
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        
        .product-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .product-price {
            color: var(--primary);
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .discounted-price {
            color: #28a745;
            font-weight: bold;
        }
        
        .original-price {
            text-decoration: line-through;
            color: #ccc;
            font-size: 0.9rem;
        }
        
        .stock-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1;
        }
        
        .filter-section {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100vh;
            background-color: var(--card-bg);
            z-index: 1050;
            padding: 20px;
            overflow-y: auto;
            transition: right 0.3s ease;
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.2);
        }
        
        .cart-sidebar.open {
            right: 0;
        }
        
        .cart-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1040;
        }
        
        .cart-overlay.open {
            display: block;
        }
        
        .cart-item {
            border-bottom: 1px solid #444;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #333;
            border: none;
            color: white;
            border-radius: 4px;
        }
        
        .quantity-input {
            width: 40px;
            text-align: center;
            margin: 0 5px;
            background-color: #333;
            border: 1px solid #555;
            color: white;
            border-radius: 4px;
        }
        
        @media (max-width: 768px) {
            .cart-sidebar {
                width: 100%;
                right: -100%;
            }
        }
        
        .loading-spinner {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px;
        }
        
        .local-payment-option {
            background-color: #1a2035;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
        }
        
        .bank-details {
            background-color: #0d1117;
            border-radius: 5px;
            padding: 10px;
            margin-top: 10px;
            font-size: 0.9rem;
        }
        
        /* Navbar active state */
        .navbar-nav .nav-link.active {
            color: var(--primary) !important;
            font-weight: bold;
        }
        
        /* Customer badge */
        .customer-badge {
            background-color: var(--primary);
            color: #000;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <div class="rounded-circle overflow-hidden me-2" style="width: 40px; height: 40px;">
                    <img src="http://127.0.0.1:8000/images/img1.png" alt="Luxury Gems" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <span class="fw-bold">Luxury Gems</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" data-category="all">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-category="Rings">Rings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-category="Necklaces">Necklaces</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-category="Bracelets">Bracelets</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-category="Earrings">Earrings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="viewOrders">My Orders</a>
                    </li>
                    <li class="nav-item" id="logoutItem" style="display: none;">
                        <a class="nav-link" href="#" id="logoutLink">Logout</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <div id="customerWelcome" class="me-3" style="display: none;">
                        <span class="customer-badge">Welcome, <span id="customerName">Customer</span></span>
                    </div>
                    <div class="input-group me-3" style="max-width: 300px;">
                        <input type="text" class="form-control bg-dark text-light border-dark" placeholder="Search products..." id="searchInput">
                        <button class="btn btn-outline-warning" type="button" id="searchButton"><i class="bi bi-search"></i></button>
                    </div>
                    
                    <button class="btn btn-outline-warning position-relative" id="cartButton">
                        <i class="bi bi-cart3"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartCount">0</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Exquisite Jewelry Collection</h1>
            <p class="lead mb-4">Discover our premium selection of luxury gems and jewelry</p>
            <a href="#products" class="btn btn-warning btn-lg">Shop Now</a>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container mb-5" id="products">
        <!-- Filter Section -->
        <div class="filter-section">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="categoryFilter" class="form-label">Category</label>
                    <select class="form-select bg-dark text-light border-dark" id="categoryFilter">
                        <option value="all">All Categories</option>
                        <option value="Rings">Rings</option>
                        <option value="Necklaces">Necklaces</option>
                        <option value="Bracelets">Bracelets</option>
                        <option value="Earrings">Earrings</option>
                        <option value="Pendant">Pendant</option>
                        <option value="Chain">Chain</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="sortFilter" class="form-label">Sort By</label>
                    <select class="form-select bg-dark text-light border-dark" id="sortFilter">
                        <option value="name">Name</option>
                        <option value="price_low">Price: Low to High</option>
                        <option value="price_high">Price: High to Low</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="priceRange" class="form-label">Price Range</label>
                    <input type="range" class="form-range" id="priceRange" min="0" max="10000" step="100">
                    <div class="d-flex justify-content-between">
                        <small>LKR 0</small>
                        <small id="priceRangeValue">LKR 10000</small>
                    </div>
                </div>
                <div class="col-md-3 mb-3 d-flex align-items-end">
                    <button class="btn btn-outline-warning w-100" id="applyFilters">Apply Filters</button>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <h2 class="mb-4">Our Products</h2>
        <div class="row g-4" id="productsGrid">
            <!-- Products will be loaded here dynamically from the database -->
            @foreach($items as $item)
                @php
                    $discountedPrice = $item->discounted_price ?? ($item->price - ($item->price * ($item->discount ?? 0) / 100));
                    
                    // Function to get appropriate image based on category
                    $getCategoryImage = function($category) {
                        $categoryImages = [
                            'Rings' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                            'Necklaces' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                            'Bracelets' => 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                            'Earrings' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                            'Pendant' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                            'Chain' => 'https://images.unsplash.com/photo-1506629905607-84d42d26a5b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
                        ];
                        
                        return $categoryImages[$category] ?? 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
                    };
                    
                    $productImage = $item->image ?? $getCategoryImage($item->category);
                @endphp
                <div class="col-md-6 col-lg-4 mb-4 product-item" data-category="{{ strtolower($item->category) }}" data-name="{{ strtolower($item->item_name) }}" data-price="{{ $discountedPrice }}">
                    <div class="product-card">
                        <div class="position-relative">
                            <img src="{{ $productImage }}" 
                                 class="product-image" alt="{{ $item->item_name }}">
                            @if($item->stock <= 2)
                                <span class="stock-badge badge bg-danger">Low Stock</span>
                            @endif
                            @if($item->discount > 0)
                                <span class="stock-badge badge bg-warning text-dark">{{ $item->discount }}% Off</span>
                            @endif
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->item_name }}</h5>
                            <p class="card-text text-truncate">{{ $item->description ?? 'No description available' }}</p>
                            <div class="d-flex align-items-center mb-2">
                                <span class="product-price">LKR {{ number_format($discountedPrice, 2) }}</span>
                                @if($item->discount > 0)
                                    <span class="original-price ms-2">LKR {{ number_format($item->price, 2) }}</span>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-secondary">{{ $item->category }}</span>
                                <button class="btn btn-sm btn-outline-warning view-details" 
                                        data-id="{{ $item->id }}"
                                        data-name="{{ $item->item_name }}"
                                        data-price="{{ $discountedPrice }}"
                                        data-original-price="{{ $item->price }}"
                                        data-discount="{{ $item->discount }}"
                                        data-description="{{ $item->description }}"
                                        data-sku="{{ $item->sku }}"
                                        data-category="{{ $item->category }}"
                                        data-stock="{{ $item->stock }}"
                                        data-image="{{ $productImage }}">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Custom Pagination -->
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                {{-- Previous Page Link --}}
                @if ($items->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link bg-dark text-warning border-dark">Previous</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link bg-dark text-warning border-dark" href="{{ $items->previousPageUrl() }}">Previous</a>
                    </li>
                @endif

                {{-- Page Numbers --}}
                @foreach ($items->links()->elements[0] ?? [] as $page => $url)
                    @if ($page == $items->currentPage())
                        <li class="page-item active">
                            <span class="page-link bg-warning text-dark border-warning">{{ $page }}</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link bg-dark text-warning border-dark" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($items->hasMorePages())
                    <li class="page-item">
                        <a class="page-link bg-dark text-warning border-dark" href="{{ $items->nextPageUrl() }}">Next</a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link bg-dark text-warning border-dark">Next</span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>

    <!-- Cart Sidebar -->
    <div class="cart-overlay" id="cartOverlay"></div>
    <div class="cart-sidebar" id="cartSidebar">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Your Cart</h4>
            <button class="btn btn-sm btn-outline-warning" id="closeCart">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        
        <div id="cartItems">
            <!-- Cart items will be loaded here -->
            <div class="text-center text-muted py-4" id="emptyCartMessage">
                <i class="bi bi-cart-x" style="font-size: 3rem;"></i>
                <p class="mt-2">Your cart is empty</p>
            </div>
        </div>
        
        <div class="mt-auto pt-3">
            <div class="d-flex justify-content-between mb-3">
                <strong>Subtotal:</strong>
                <strong id="cartSubtotal">LKR 0.00</strong>
            </div>
            <button class="btn btn-warning w-100" id="checkoutButton" disabled>Proceed to Checkout</button>
        </div>
    </div>

    <!-- Product Detail Modal -->
    <div class="modal fade" id="productDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-dark text-light">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title" id="productDetailTitle">Product Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <img src="" id="productDetailImage" class="img-fluid rounded" alt="Product Image">
                        </div>
                        <div class="col-md-6">
                            <h4 id="productDetailName"></h4>
                            <div class="d-flex align-items-center mb-3">
                                <span class="product-price fs-4 me-2" id="productDetailPrice"></span>
                                <span class="original-price" id="productDetailOriginalPrice"></span>
                                <span class="badge bg-warning text-dark ms-2" id="productDetailDiscount"></span>
                            </div>
                            <p id="productDetailDescription"></p>
                            <div class="mb-3">
                                <span class="fw-bold">SKU: </span>
                                <span id="productDetailSKU"></span>
                            </div>
                            <div class="mb-3">
                                <span class="fw-bold">Category: </span>
                                <span id="productDetailCategory"></span>
                            </div>
                            <div class="mb-3">
                                <span class="fw-bold">In Stock: </span>
                                <span id="productDetailStock"></span>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <label for="quantity" class="me-2 fw-bold">Quantity:</label>
                                <div class="quantity-control">
                                    <button class="quantity-btn" id="decreaseQuantity">-</button>
                                    <input type="number" class="quantity-input" id="quantity" value="1" min="1" max="1">
                                    <button class="quantity-btn" id="increaseQuantity">+</button>
                                </div>
                            </div>
                            <button class="btn btn-warning w-100" id="addToCartDetail">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark text-light">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title" id="paymentModalLabel">Select Payment Method</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-4">
                        <h6>Order Summary</h6>
                        <div id="orderSummary">
                            <!-- Order items will be populated here -->
                        </div>
                        <div class="d-flex justify-content-between mt-3">
                            <strong>Total:</strong>
                            <strong id="paymentTotal">LKR 0.00</strong>
                        </div>
                    </div>
                    
                    <h6 class="mb-3">Choose Payment Method</h6>
                    
                    <!-- Payment Options -->
                    <div class="payment-option" data-method="card">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="paymentMethod" id="cardPayment" value="card">
                            <label class="form-check-label d-flex align-items-center" for="cardPayment">
                                <i class="bi bi-credit-card me-2"></i> Credit/Debit Card
                            </label>
                        </div>
                    </div>
                    
                    
                    <div class="payment-option" data-method="local">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="paymentMethod" id="localPayment" value="local">
                            <label class="form-check-label d-flex align-items-center" for="localPayment">
                                <i class="bi bi-phone me-2"></i> Local Payment (Sri Lanka)
                            </label>
                        </div>
                    </div>
                    
                    <!-- Card Payment Form -->
                    <div id="cardForm" class="payment-form mt-3">
                        <form id="stripePaymentForm">
                            <div class="mb-3">
                                <label for="cardholderName" class="form-label">Cardholder Name</label>
                                <input type="text" class="form-control bg-dark text-light border-dark" id="cardholderName" required>
                            </div>
                            <div class="mb-3">
                                <label for="cardElement" class="form-label">Card Details</label>
                                <div id="cardElement" class="form-control bg-dark text-light border-dark p-2">
                                    <!-- Stripe Card Element will be inserted here -->
                                </div>
                            </div>
                            <button type="submit" class="btn btn-warning w-100" id="cardSubmitBtn">
                                <span id="cardSubmitText">Pay with Card</span>
                                <div id="cardSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </button>
                        </form>
                    </div>
                    
                    <!-- PayPal Payment Form -->
                    <div id="paypalForm" class="payment-form mt-3">
                        <div id="paypal-button-container"></div>
                    </div>
                    
                    <!-- Local Payment Options -->
                    <div id="localForm" class="payment-form mt-3">
                        <div class="local-payment-option">
                            <h6><i class="bi bi-bank me-2"></i> Bank Transfer</h6>
                            <div class="bank-details">
                                <p><strong>Bank:</strong> Commercial Bank of Ceylon</p>
                                <p><strong>Account Name:</strong> Luxury Gems (Pvt) Ltd</p>
                                <p><strong>Account Number:</strong> 123456789012</p>
                                <p><strong>Branch:</strong> Colombo 03</p>
                                <p class="text-warning">Please include your order ID as the reference</p>
                            </div>
                            <button class="btn btn-outline-warning w-100 mt-2" onclick="confirmBankTransfer()">
                                I've Made the Transfer
                            </button>
                        </div>
                        
                        <div class="local-payment-option">
                            <h6><i class="bi bi-phone me-2"></i> Mobile Payment</h6>
                            <div class="bank-details">
                                <p><strong>Dialog eZ Cash:</strong> 077-1234567</p>
                                <p><strong>FriMi:</strong> 077-1234567</p>
                                <p><strong>mCash:</strong> 077-1234567</p>
                                <p class="text-warning">Please include your order ID as the reference</p>
                            </div>
                            <button class="btn btn-outline-warning w-100 mt-2" onclick="confirmMobilePayment()">
                                I've Made the Payment
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Modal -->
    <div class="modal fade" id="ordersModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark text-light">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">My Orders</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="ordersList">
                    <!-- Orders will be populated here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content bg-dark text-light">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">Customer Login</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-4">Please login to view your orders</p>
                    
                    <form id="loginForm">
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label">Email Address</label>
                            <input type="email" class="form-control bg-dark text-light border-dark" id="loginEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="loginPassword" class="form-label">Password</label>
                            <input type="password" class="form-control bg-dark text-light border-dark" id="loginPassword" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 mb-3">Login</button>
                    </form>
                    
                    <div class="text-center">
                        <p class="mb-2">Don't have an account?</p>
                        <button class="btn btn-outline-warning btn-sm" id="showRegister">Register Now</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Registration Modal -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content bg-dark text-light">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">Create Account</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="registerForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="firstName" class="form-label">First Name</label>
                                <input type="text" class="form-control bg-dark text-light border-dark" id="firstName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="lastName" class="form-label">Last Name</label>
                                <input type="text" class="form-control bg-dark text-light border-dark" id="lastName" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="registerEmail" class="form-label">Email Address</label>
                            <input type="email" class="form-control bg-dark text-light border-dark" id="registerEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="registerPassword" class="form-label">Password</label>
                            <input type="password" class="form-control bg-dark text-light border-dark" id="registerPassword" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control bg-dark text-light border-dark" id="confirmPassword" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control bg-dark text-light border-dark" id="phone">
                        </div>
                        <button type="submit" class="btn btn-warning w-100">Create Account</button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p class="mb-0">Already have an account? <a href="#" class="text-warning" id="showLogin">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize Stripe with your publishable key
        // Replace with your actual Stripe publishable key
        const stripe = Stripe('pk_test_your_publishable_key_here');
        const elements = stripe.elements();
        
        // Cart and Products
        let cart = [];
        let currentProduct = null;
        let currentPaymentMethod = null;
        let cardElement = null;
        let currentCustomer = null;

        // Modal Instances
        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        const registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
        const productDetailModal = new bootstrap.Modal(document.getElementById('productDetailModal'));
        const paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));

        // DOM Elements
        const cartButton = document.getElementById('cartButton');
        const cartOverlay = document.getElementById('cartOverlay');
        const cartSidebar = document.getElementById('cartSidebar');
        const closeCart = document.getElementById('closeCart');
        const cartItems = document.getElementById('cartItems');
        const emptyCartMessage = document.getElementById('emptyCartMessage');
        const cartCount = document.getElementById('cartCount');
        const cartSubtotal = document.getElementById('cartSubtotal');
        const checkoutButton = document.getElementById('checkoutButton');
        const productsGrid = document.getElementById('productsGrid');
        const searchInput = document.getElementById('searchInput');
        const searchButton = document.getElementById('searchButton');

        // Product Modal Elements
        const productDetailTitle = document.getElementById('productDetailTitle');
        const productDetailImage = document.getElementById('productDetailImage');
        const productDetailName = document.getElementById('productDetailName');
        const productDetailPrice = document.getElementById('productDetailPrice');
        const productDetailOriginalPrice = document.getElementById('productDetailOriginalPrice');
        const productDetailDiscount = document.getElementById('productDetailDiscount');
        const productDetailDescription = document.getElementById('productDetailDescription');
        const productDetailSKU = document.getElementById('productDetailSKU');
        const productDetailCategory = document.getElementById('productDetailCategory');
        const productDetailStock = document.getElementById('productDetailStock');
        const quantityInput = document.getElementById('quantity');
        const decreaseQuantityBtn = document.getElementById('decreaseQuantity');
        const increaseQuantityBtn = document.getElementById('increaseQuantity');
        const addToCartDetail = document.getElementById('addToCartDetail');

        // Payment Modal Elements
        const orderSummary = document.getElementById('orderSummary');
        const paymentTotal = document.getElementById('paymentTotal');
        const paymentOptions = document.querySelectorAll('.payment-option');
        const paymentForms = document.querySelectorAll('.payment-form');
        const stripePaymentForm = document.getElementById('stripePaymentForm');
        const cardSubmitBtn = document.getElementById('cardSubmitBtn');
        const cardSubmitText = document.getElementById('cardSubmitText');
        const cardSpinner = document.getElementById('cardSpinner');

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            updateCartUI();
            checkCustomerLogin();

            // Event Listeners
            cartButton.addEventListener('click', openCart);
            closeCart.addEventListener('click', closeCartSidebar);
            cartOverlay.addEventListener('click', closeCartSidebar);
            checkoutButton.addEventListener('click', proceedToCheckout);

            document.getElementById('applyFilters').addEventListener('click', applyFilters);
            document.getElementById('priceRange').addEventListener('input', function() {
                document.getElementById('priceRangeValue').textContent = `LKR ${this.value}`;
            });

            // Navbar category links
            document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
                if (link.id !== 'viewOrders' && link.id !== 'logoutLink') {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        
                        // Remove active class from all links
                        document.querySelectorAll('.navbar-nav .nav-link').forEach(l => {
                            l.classList.remove('active');
                        });
                        
                        // Add active class to clicked link
                        this.classList.add('active');
                        
                        // Filter products by category
                        const category = this.getAttribute('data-category');
                        filterProductsByCategory(category);
                    });
                }
            });

            // Search functionality
            searchButton.addEventListener('click', performSearch);
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    performSearch();
                }
            });

            // Product detail modal events
            document.querySelectorAll('.view-details').forEach(button => {
                button.addEventListener('click', function() {
                    const productData = {
                        id: this.dataset.id,
                        item_name: this.dataset.name,
                        price: parseFloat(this.dataset.price),
                        originalPrice: parseFloat(this.dataset.originalPrice),
                        discount: parseFloat(this.dataset.discount),
                        description: this.dataset.description,
                        sku: this.dataset.sku,
                        category: this.dataset.category,
                        stock: parseInt(this.dataset.stock),
                        image: this.dataset.image
                    };
                    showProductDetails(productData);
                });
            });

            // Quantity controls
            decreaseQuantityBtn.addEventListener('click', () => updateQuantity(-1));
            increaseQuantityBtn.addEventListener('click', () => updateQuantity(1));
            quantityInput.addEventListener('change', validateQuantity);

            // Payment method selection
            paymentOptions.forEach(option => {
                option.addEventListener('click', function() {
                    // Update UI
                    paymentOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    
                    // Check the radio button
                    const radio = this.querySelector('input[type="radio"]');
                    radio.checked = true;
                    
                    // Show corresponding form
                    const method = this.dataset.method;
                    showPaymentForm(method);
                });
            });

            // Stripe form submission
            stripePaymentForm.addEventListener('submit', handleStripePayment);

            // Initialize Stripe card element
            initializeStripe();
            
            // Initialize PayPal
            initializePayPal();
            
            // Customer authentication
            document.getElementById('viewOrders').addEventListener('click', handleViewOrders);
            document.getElementById('showRegister').addEventListener('click', showRegisterForm);
            document.getElementById('showLogin').addEventListener('click', showLoginForm);
            document.getElementById('loginForm').addEventListener('submit', handleLogin);
            document.getElementById('registerForm').addEventListener('submit', handleRegistration);
            document.getElementById('logoutLink').addEventListener('click', function(e) {
                e.preventDefault();
                logoutCustomer();
            });
        });

        // Check if customer is logged in
        function checkCustomerLogin() {
            const savedCustomer = localStorage.getItem('currentCustomer');
            if (savedCustomer) {
                currentCustomer = JSON.parse(savedCustomer);
                updateNavForLoggedInUser();
            }
        }

        // Update navigation for logged-in user
        function updateNavForLoggedInUser() {
            if (currentCustomer) {
                const viewOrdersLink = document.getElementById('viewOrders');
                viewOrdersLink.innerHTML = `<i class="bi bi-person-circle me-1"></i> ${currentCustomer.firstName}'s Orders`;
                
                // Show customer welcome and logout
                document.getElementById('customerWelcome').style.display = 'block';
                document.getElementById('customerName').textContent = currentCustomer.firstName;
                document.getElementById('logoutItem').style.display = 'block';
            } else {
                // Hide customer elements
                document.getElementById('customerWelcome').style.display = 'none';
                document.getElementById('logoutItem').style.display = 'none';
            }
        }

        // Handle "My Orders" click
        function handleViewOrders(e) {
            e.preventDefault();
            
            if (currentCustomer) {
                // Customer is logged in, show orders
                showOrdersModal();
            } else {
                // Customer not logged in, show login modal
                loginModal.show();
            }
        }

        // Show registration form
        function showRegisterForm() {
            loginModal.hide();
            registerModal.show();
        }

        // Show login form
        function showLoginForm() {
            registerModal.hide();
            loginModal.show();
        }

        // Handle login
        function handleLogin(e) {
            e.preventDefault();
            
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            // Simple validation
            if (!email || !password) {
                showAlert('Please enter both email and password', 'warning');
                return;
            }
            
            // Get customers from localStorage
            const customers = JSON.parse(localStorage.getItem('customers') || '[]');
            
            // Find customer with matching credentials
            const customer = customers.find(c => c.email === email && c.password === password);
            
            if (customer) {
                // Login successful
                currentCustomer = customer;
                localStorage.setItem('currentCustomer', JSON.stringify(currentCustomer));
                updateNavForLoggedInUser();
                loginModal.hide();
                showAlert(`Welcome back, ${customer.firstName}!`, 'success');
                
                // Show orders after successful login
                setTimeout(() => {
                    showOrdersModal();
                }, 1000);
            } else {
                // Login failed
                showAlert('Invalid email or password', 'danger');
            }
        }

        // Handle registration
        function handleRegistration(e) {
            e.preventDefault();
            
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const email = document.getElementById('registerEmail').value;
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const phone = document.getElementById('phone').value;
            
            // Validation
            if (!firstName || !lastName || !email || !password) {
                showAlert('Please fill in all required fields', 'warning');
                return;
            }
            
            if (password !== confirmPassword) {
                showAlert('Passwords do not match', 'warning');
                return;
            }
            
            // Check if email already exists
            const customers = JSON.parse(localStorage.getItem('customers') || '[]');
            const existingCustomer = customers.find(c => c.email === email);
            
            if (existingCustomer) {
                showAlert('An account with this email already exists', 'warning');
                return;
            }
            
            // Create new customer
            const newCustomer = {
                id: 'cust_' + Date.now(),
                firstName,
                lastName,
                email,
                password, // In a real app, this would be hashed
                phone,
                createdAt: new Date().toISOString()
            };
            
            // Save customer
            customers.push(newCustomer);
            localStorage.setItem('customers', JSON.stringify(customers));
            
            // Auto-login the new customer
            currentCustomer = newCustomer;
            localStorage.setItem('currentCustomer', JSON.stringify(currentCustomer));
            updateNavForLoggedInUser();
            
            // Close modal and show success message
            registerModal.hide();
            showAlert(`Account created successfully! Welcome, ${firstName}!`, 'success');
            
            // Show orders after registration
            setTimeout(() => {
                showOrdersModal();
            }, 1000);
        }

        // Show orders modal
        function showOrdersModal() {
            const ordersModal = new bootstrap.Modal(document.getElementById('ordersModal'));
            const ordersList = document.getElementById('ordersList');
            
            // Get all orders from localStorage
            const allOrders = JSON.parse(localStorage.getItem('orders') || '[]');
            
            // Filter orders for current customer
            const customerOrders = allOrders.filter(order => 
                order.customerId === currentCustomer.id
            );
            
            if (customerOrders.length === 0) {
                ordersList.innerHTML = `
                    <div class="text-center py-4">
                        <i class="bi bi-box-seam display-4 text-muted"></i>
                        <p class="mt-3 text-muted">You haven't placed any orders yet.</p>
                        <button class="btn btn-warning mt-2" data-bs-dismiss="modal">Start Shopping</button>
                    </div>
                `;
            } else {
                ordersList.innerHTML = customerOrders.map(order => `
                    <div class="border-bottom mb-3 pb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>Order ID:</strong> ${order.orderId}<br>
                                <strong>Date:</strong> ${new Date(order.timestamp).toLocaleString()}<br>
                                <strong>Payment Method:</strong> ${order.paymentMethod}<br>
                                <strong>Status:</strong> <span class="badge bg-warning">Processing</span>
                            </div>
                            <div class="text-end">
                                <strong>Total: LKR ${order.total.toFixed(2)}</strong>
                            </div>
                        </div>
                        <div class="mt-2">
                            <strong>Items:</strong>
                            <ul class="mt-1">
                                ${order.items.map(item => `
                                    <li>${item.item_name} x${item.quantity} - LKR ${(item.price * item.quantity).toFixed(2)}</li>
                                `).join('')}
                            </ul>
                        </div>
                    </div>
                `).join('');
            }
            
            ordersModal.show();
        }

        // Logout customer
        function logoutCustomer() {
            currentCustomer = null;
            localStorage.removeItem('currentCustomer');
            const viewOrdersLink = document.getElementById('viewOrders');
            viewOrdersLink.innerHTML = 'My Orders';
            updateNavForLoggedInUser();
            showAlert('You have been logged out', 'info');
        }

        // Filter products by category
        function filterProductsByCategory(category) {
            const productItems = document.querySelectorAll('.product-item');
            const categoryFilter = document.getElementById('categoryFilter');
            
            // Update category filter dropdown
            categoryFilter.value = category;
            
            productItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category');
                
                if (category === 'all' || itemCategory === category.toLowerCase()) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Show message if no products found
            const visibleProducts = Array.from(productItems).filter(item => item.style.display !== 'none');
            showNoProductsMessage(visibleProducts.length === 0);
        }

        // Search products
        function performSearch() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            const productItems = document.querySelectorAll('.product-item');
            
            if (searchTerm === '') {
                // If search is empty, show all products
                productItems.forEach(item => {
                    item.style.display = 'block';
                });
                showNoProductsMessage(false);
                return;
            }
            
            let foundProducts = 0;
            
            productItems.forEach(item => {
                const productName = item.getAttribute('data-name');
                const productCategory = item.getAttribute('data-category');
                
                if (productName.includes(searchTerm) || productCategory.includes(searchTerm)) {
                    item.style.display = 'block';
                    foundProducts++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            showNoProductsMessage(foundProducts === 0);
        }

        // Show/hide no products message
        function showNoProductsMessage(show) {
            let messageElement = document.getElementById('noProductsMessage');
            
            if (show) {
                if (!messageElement) {
                    messageElement = document.createElement('div');
                    messageElement.id = 'noProductsMessage';
                    messageElement.className = 'alert alert-warning mt-3';
                    messageElement.textContent = 'No products found matching your criteria.';
                    productsGrid.appendChild(messageElement);
                }
            } else {
                if (messageElement) {
                    messageElement.remove();
                }
            }
        }

        // Initialize Stripe Card Element
        function initializeStripe() {
            const style = {
                base: {
                    color: '#e6e6e6',
                    fontFamily: '"Segoe UI", Tahoma, Geneva, Verdana, sans-serif',
                    fontSmoothing: 'antialiased',
                    fontSize: '16px',
                    '::placeholder': {
                        color: '#aab7c4'
                    }
                },
                invalid: {
                    color: '#fa755a',
                    iconColor: '#fa755a'
                }
            };

            cardElement = elements.create('card', { style: style });
            cardElement.mount('#cardElement');
        }

        function initializePayPal() {
            const paypalContainer = document.getElementById('paypal-button-container');
            paypalContainer.innerHTML = `
                <button class="btn btn-warning w-100" id="mockPaypalButton">Pay with PayPal (Mock)</button>
            `;
            
            document.getElementById('mockPaypalButton').addEventListener('click', () => {
                // Simulate PayPal order creation
                const totalAmount = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                
                // Simulate PayPal approval
                setTimeout(() => {
                    const mockDetails = {
                        id: 'paypal_mock_' + Math.random().toString(36).substr(2, 9),
                        status: 'COMPLETED'
                    };
                    showAlert('Payment successful! Thank you for your purchase.', 'success');
                    completeOrder('paypal', mockDetails.id);
                }, 1000); // Simulate network delay
            });
        }

        // Show Payment Form Based on Selection
        function showPaymentForm(method) {
            currentPaymentMethod = method;
            
            // Hide all forms
            paymentForms.forEach(form => form.classList.remove('active'));
            
            // Show selected form
            document.getElementById(`${method}Form`).classList.add('active');
        }

        // Show Product Modal
        function showProductDetails(product) {
            currentProduct = product;
            productDetailTitle.textContent = product.item_name;
            productDetailImage.src = product.image;
            productDetailName.textContent = product.item_name;
            productDetailPrice.textContent = `LKR ${product.price.toFixed(2)}`;
            productDetailOriginalPrice.textContent = product.discount > 0 ? `LKR ${product.originalPrice.toFixed(2)}` : '';
            productDetailDiscount.textContent = product.discount > 0 ? `${product.discount}% OFF` : '';
            productDetailDescription.textContent = product.description || 'No description available';
            productDetailSKU.textContent = product.sku;
            productDetailCategory.textContent = product.category;
            productDetailStock.textContent = `${product.stock} available`;
            quantityInput.value = 1;
            quantityInput.max = product.stock;

            productDetailModal.show();
        }

        // Update Quantity in Modal
        function updateQuantity(change) {
            let newQuantity = parseInt(quantityInput.value) + change;
            if (newQuantity < 1) newQuantity = 1;
            if (newQuantity > currentProduct.stock) newQuantity = currentProduct.stock;
            quantityInput.value = newQuantity;
        }

        // Validate quantity input
        function validateQuantity() {
            let newQuantity = parseInt(quantityInput.value);
            if (isNaN(newQuantity) || newQuantity < 1) newQuantity = 1;
            if (newQuantity > currentProduct.stock) newQuantity = currentProduct.stock;
            quantityInput.value = newQuantity;
        }

        // Add to Cart from Modal
        addToCartDetail.addEventListener('click', () => {
            if (!currentProduct) return;
            addToCart(currentProduct, parseInt(quantityInput.value));
            productDetailModal.hide();
        });

        // Add Product to Cart
        function addToCart(product, quantity = 1) {
            const existingItem = cart.find(item => item.id === product.id);
            if (existingItem) {
                if (existingItem.quantity + quantity > product.stock) {
                    showAlert(`Only ${product.stock} items available in stock.`, 'warning');
                    return;
                }
                existingItem.quantity += quantity;
            } else {
                if (quantity > product.stock) {
                    showAlert(`Only ${product.stock} items available in stock.`, 'warning');
                    return;
                }
                cart.push({...product, quantity});
            }
            updateCartUI();
            showAlert(`${quantity} ${product.item_name} added to cart!`, 'success');
        }

        // Update Cart UI
        function updateCartUI() {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            cartCount.textContent = totalItems;

            if (cart.length === 0) {
                emptyCartMessage.style.display = 'block';
                cartItems.innerHTML = '';
                cartItems.appendChild(emptyCartMessage);
                checkoutButton.disabled = true;
            } else {
                emptyCartMessage.style.display = 'none';
                let subtotal = 0;
                cartItems.innerHTML = '';

                cart.forEach(item => {
                    const itemTotal = item.price * item.quantity;
                    subtotal += itemTotal;

                    const cartItem = document.createElement('div');
                    cartItem.className = 'cart-item mb-3';
                    cartItem.innerHTML = `
                        <div class="d-flex align-items-center">
                            <img src="${item.image}" style="width:60px; height:60px; object-fit:cover; border-radius:5px;">
                            <div class="ms-3 flex-grow-1">
                                <h6 class="mb-0">${item.item_name}</h6>
                                <small class="text-muted">SKU: ${item.sku}</small>
                                <div class="product-price">LKR ${item.price.toFixed(2)}</div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="quantity-control">
                                <button class="quantity-btn" onclick="changeCartQuantity('${item.id}', -1)">-</button>
                                <input type="number" class="quantity-input" value="${item.quantity}" min="1" max="${item.stock}" onchange="updateCartQuantity('${item.id}', this.value)">
                                <button class="quantity-btn" onclick="changeCartQuantity('${item.id}', 1)">+</button>
                            </div>
                            <div class="product-price">LKR ${itemTotal.toFixed(2)}</div>
                            <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart('${item.id}')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    `;
                    cartItems.appendChild(cartItem);
                });

                cartSubtotal.textContent = `LKR ${subtotal.toFixed(2)}`;
                checkoutButton.disabled = false;
            }
        }

        // Change Cart Quantity
        function changeCartQuantity(productId, change) {
            const item = cart.find(i => i.id === productId);
            if (!item) return;

            let newQuantity = item.quantity + change;
            if (newQuantity < 1) return;
            if (newQuantity > item.stock) {
                showAlert(`Only ${item.stock} items available in stock.`, 'warning');
                return;
            }

            item.quantity = newQuantity;
            updateCartUI();
        }

        // Update Quantity via Input
        function updateCartQuantity(productId, value) {
            const item = cart.find(i => i.id === productId);
            if (!item) return;
            let newQuantity = parseInt(value);
            if (isNaN(newQuantity) || newQuantity < 1) newQuantity = 1;
            if (newQuantity > item.stock) newQuantity = item.stock;
            item.quantity = newQuantity;
            updateCartUI();
        }

        // Remove from Cart
        function removeFromCart(productId) {
            cart = cart.filter(i => i.id !== productId);
            updateCartUI();
            showAlert('Item removed from cart.', 'info');
        }

        // Cart Sidebar
        function openCart() {
            cartSidebar.classList.add('open');
            cartOverlay.classList.add('open');
        }
        
        function closeCartSidebar() {
            cartSidebar.classList.remove('open');
            cartOverlay.classList.remove('open');
        }

        // Checkout
        function proceedToCheckout() {
            if (cart.length === 0) {
                showAlert('Your cart is empty!', 'warning');
                return;
            }

            // Update order summary
            updateOrderSummary();
            
            // Show payment modal
            paymentModal.show();
        }

        // Update Order Summary in Payment Modal
        function updateOrderSummary() {
            orderSummary.innerHTML = '';
            let total = 0;
            
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                
                const itemElement = document.createElement('div');
                itemElement.className = 'd-flex justify-content-between';
                itemElement.innerHTML = `
                    <span>${item.item_name} x${item.quantity}</span>
                    <span>LKR ${itemTotal.toFixed(2)}</span>
                `;
                orderSummary.appendChild(itemElement);
            });
            
            paymentTotal.textContent = `LKR ${total.toFixed(2)}`;
        }

        // Handle Stripe Payment
        async function handleStripePayment(e) {
            e.preventDefault();

            if (!currentPaymentMethod || currentPaymentMethod !== 'card') {
                showAlert('Please select a payment method.', 'warning');
                return;
            }

            // Show loading state
            cardSubmitText.textContent = 'Processing...';
            cardSpinner.classList.remove('d-none');
            cardSubmitBtn.disabled = true;

            try {
                // Simulate card validation (mocking Stripe's createPaymentMethod)
                const cardholderName = document.getElementById('cardholderName').value;
                if (!cardholderName) {
                    throw new Error('Please enter cardholder name');
                }

                // Simulate successful payment response
                const mockPaymentMethod = {
                    id: 'pm_mock_' + Math.random().toString(36).substr(2, 9),
                    card: { last4: '4242' }
                };

                // Simulate server response (replace fetch to /process-payment)
                setTimeout(() => {
                    const mockResponse = {
                        success: true,
                        paymentIntentId: 'pi_mock_' + Math.random().toString(36).substr(2, 9)
                    };

                    if (mockResponse.success) {
                        showAlert('Payment successful! Thank you for your purchase.', 'success');
                        completeOrder('card', mockResponse.paymentIntentId);
                    } else {
                        showAlert('Payment failed: Mock server error', 'danger');
                    }
                    resetCardButton();
                }, 1000); // Simulate network delay
            } catch (error) {
                console.error('Payment error:', error);
                showAlert(`Payment failed: ${error.message}`, 'danger');
                resetCardButton();
            }
        }

        // Reset Card Button State
        function resetCardButton() {
            cardSubmitText.textContent = 'Pay with Card';
            cardSpinner.classList.add('d-none');
            cardSubmitBtn.disabled = false;
        }

        // Handle Local Payment Confirmations
        function confirmBankTransfer() {
            const orderId = generateOrderId();
            showAlert(`Please transfer the amount to our bank account and use order ID ${orderId} as reference. We'll confirm your order once payment is received.`, 'info');
            completeOrder('bank_transfer', orderId);
        }

        function confirmMobilePayment() {
            const orderId = generateOrderId();
            showAlert(`Please make the payment to our mobile number and use order ID ${orderId} as reference. We'll confirm your order once payment is received.`, 'info');
            completeOrder('mobile_payment', orderId);
        }

        // Generate Order ID
        function generateOrderId() {
            return 'LG' + Date.now().toString().slice(-8);
        }

        // Complete Order
        function completeOrder(paymentMethod, transactionId) {
            const orderData = {
                items: cart,
                total: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0),
                paymentMethod: paymentMethod,
                transactionId: transactionId,
                orderId: generateOrderId(),
                timestamp: new Date().toISOString(),
                customerId: currentCustomer ? currentCustomer.id : null // Add customer ID if logged in
            };

            // Save to localStorage
            let orders = JSON.parse(localStorage.getItem('orders') || '[]');
            orders.push(orderData);
            localStorage.setItem('orders', JSON.stringify(orders));

            // Clear cart and close modals
            cart = [];
            updateCartUI();
            paymentModal.hide();
            closeCartSidebar();

            // Show confirmation
            setTimeout(() => {
                showAlert(`Order placed successfully! Your order ID is ${orderData.orderId}`, 'success');
            }, 500);
        }

        // Filters & Sorting
        function applyFilters() {
            const categoryFilter = document.getElementById('categoryFilter').value;
            const maxPrice = parseFloat(document.getElementById('priceRange').value);
            const sortBy = document.getElementById('sortFilter').value;

            const productItems = document.querySelectorAll('.product-item');

            productItems.forEach(item => {
                const price = parseFloat(item.getAttribute('data-price'));
                const category = item.getAttribute('data-category');
                const matchesCategory = categoryFilter === 'all' || category === categoryFilter.toLowerCase();
                const matchesPrice = price <= maxPrice;
                item.style.display = matchesCategory && matchesPrice ? 'block' : 'none';
            });

            applySorting(sortBy);

            const visibleProducts = Array.from(productItems).filter(item => item.style.display !== 'none');
            showNoProductsMessage(visibleProducts.length === 0);
        }

        // Sorting
        function applySorting(sortBy) {
            const productItems = Array.from(document.querySelectorAll('.product-item'));
            const visibleProducts = productItems.filter(item => item.style.display !== 'none');

            visibleProducts.sort((a, b) => {
                const priceA = parseFloat(a.getAttribute('data-price'));
                const priceB = parseFloat(b.getAttribute('data-price'));
                const nameA = a.getAttribute('data-name').toLowerCase();
                const nameB = b.getAttribute('data-name').toLowerCase();
                
                if (sortBy === 'price_low') return priceA - priceB;
                if (sortBy === 'price_high') return priceB - priceA;
                if (sortBy === 'name') return nameA.localeCompare(nameB);
                return 0;
            });

            // Reorder products in the grid
            const productsGrid = document.getElementById('productsGrid');
            productsGrid.innerHTML = '';
            visibleProducts.forEach(product => productsGrid.appendChild(product));
        }

        // Alerts
        function showAlert(message, type = 'info') {
            // Remove existing alerts
            const existingAlerts = document.querySelectorAll('.alert');
            existingAlerts.forEach(alert => alert.remove());
            
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 1060; min-width: 300px;';
            alertDiv.role = 'alert';
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            document.body.appendChild(alertDiv);
            
            // Auto-remove after 4 seconds
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 4000);
        }
    </script>
</body>
</html>