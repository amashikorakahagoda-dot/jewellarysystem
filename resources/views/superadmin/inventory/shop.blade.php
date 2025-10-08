<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Stripe.js for card payments -->
    <script src="https://js.stripe.com/v3/"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
      :root {
    --primary: #f1c40f;       /* Rich gold color */
    --secondary: #b8860b;     /* Darker gold */
    --dark-bg: #0d0d0d;       /* Pure black background */
    --card-bg: #030917ff;     /* Dark card background */
    --text-light: #f5f5f5;    /* Light text */
    --text-muted: #a0a0a0;    /* Muted text */
}

body {
    font-family: 'Times New Roman', Times, serif;
    background-color: #000;
    color: var(--text-light);
    min-height: 100vh;
    margin: 0;    /* remove default body margin */
    padding: 0;   /* remove default body padding */
}


/* Navbar */
.navbar {
    background-color: #000;
    box-shadow: 0 2px 10px rgba(230, 230, 230, 0.5);
}

.navbar-nav .nav-link.active {
    color: var(--primary) !important;
    font-weight: bold;
}

/* Dropdown active items */
.dropdown-item.active {
    background-color: #f1c40f !important;
    color: #000 !important;
}

/* Hero Section */
.hero-section {
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('{{ asset("images/img3.jpg") }}');
    background-size: cover;
    background-position: center;
    padding: 100px 0;
    margin-bottom: 40px;
    text-align: center;
    position: relative;
    transition: background 0.5s ease;
}
.hero-divider {
    width: 400px;          /* Longer line */
    height: 6px;           /* Thickness */
    background-color: #fff; /* White color */
    margin: 0 auto 20px;   /* Centered and space below */
    border: none;          /* Remove default border */
    border-radius: 5px;    /* Rounded edges */
}

.dots-container {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
}

.dot {
    width: 15px;
    height: 15px;
    border-radius: 50%;
    background: #fff;
    cursor: pointer;
    opacity: 0.7;
    transition: opacity 0.3s;
}

.dot.active,
.dot:hover {
    opacity: 1;
}


/* Product Cards */
.product-card {
    background-color: var(--card-bg);
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    height: 100%;
    border: 1px solid #333;
    cursor: pointer;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(212, 175, 55, 0.2);
    border-color: var(--primary);
}

.product-image {
    height: 250px;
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
    color: var(--text-muted);
    font-size: 0.9rem;
}

.stock-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 1;
}

/* Filter Section */
.filter-section {
    background-color: #7f756aff;
    border-radius: 12px;
    padding: 20px;
    margin: 0;
    border: 1px solid #7f756aff;
    width: 100%;
    box-shadow: 0 4px 15px #7f756aff;
}

/* Products Grid Container */
.products-container {
    margin-left: 0;
    padding-left: 5px;
}

/* Cart Sidebar */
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
    box-shadow: -5px 0 15px rgba(0, 0, 0, 0.5);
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
    background-color: rgba(0, 0, 0, 0.7);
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

/* Payment Options */
.payment-option, .local-payment-option {
    border: 1px solid #444;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.3s;
}

.payment-option:hover {
    border-color: var(--primary);
    background-color: rgba(212, 175, 55, 0.1);
}

.payment-option.selected {
    border-color: var(--primary);
    background-color: rgba(212, 175, 55, 0.2);
}

.payment-form {
    display: none;
}

.payment-form.active {
    display: block;
}

/* Form Controls */
.form-control, .form-select {
    background-color: #1a1a1a;
    border: 1px solid #333;
    color: var(--text-light);
}

.form-control:focus, .form-select:focus {
    background-color: #1a1a1a;
    border-color: var(--primary);
    color: var(--text-light);
    box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25);
}

/* Footer */
.footer-section {
    background-color: #030917ff;
    padding: 40px 0;
    margin-top: 0;
    border-top: 1px solid #333;
}

.footer-heading {
    color: #fff;
    margin-bottom: 15px;
    font-size: 1.2rem;
}

.footer-links a {
    color: var(--text-muted);
    text-decoration: none;
    display: block;
    margin-bottom: 8px;
    transition: color 0.3s;
}

.footer-links a:hover {
    color: var(--primary);
}
/* Services Section Styles */
.service-link {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    margin-bottom: 6px;
    border-radius: 6px;
    transition: all 0.3s ease;
    text-decoration: none;
    border: 1px solid transparent;
}

.service-link:hover {
    background-color: rgba(241, 196, 15, 0.1);
    border-color: #f1c40f;
    color: #f1c40f !important;
    transform: translateX(5px);
}

.service-link i {
    font-size: 1.1rem;
    width: 20px;
    text-align: center;
}

/* Service Modal Styles */
.service-modal-content {
    background: linear-gradient(135deg, #0d0d0d 0%, #1a1a1a 100%);
    border: 1px solid #f1c40f;
    border-radius: 15px;
}

.service-modal-header {
    border-bottom: 1px solid #333;
    background: rgba(241, 196, 15, 0.1);
}

.service-icon {
    font-size: 3rem;
    color: #f1c40f;
    margin-bottom: 1rem;
}

.service-feature {
    display: flex;
    align-items: center;
    margin-bottom: 0.5rem;
    padding: 8px 0;
}

.service-feature i {
    color: #f1c40f;
    margin-right: 10px;
    font-size: 1.1rem;
}

.service-cta {
    background: linear-gradient(45deg, #f1c40f, #b8860b);
    border: none;
    color: #000;
    font-weight: bold;
    padding: 12px 30px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.service-cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(241, 196, 15, 0.4);
}
/* Pagination */
.py-5 {
    padding-top: 3rem !important;
    padding-bottom: 0 !important;
}

.custom-pagination {
    gap: 8px; 
}

.custom-pagination .page-link {
    background-color: #fff;
    color: #000;
    border: 1px solid #ddd;
    transition: 0.3s;
    border-radius: 8px;
    padding: 8px 14px;
}

.custom-pagination .page-link:hover,
.custom-pagination .page-item.active .page-link,
.custom-pagination .page-link:focus {
    background-color: #f1c40f;
    color: #000;
    border-color: #f1c40f;
}

/* Reduced gap between filter and products */
.container.mb-5 .row {
    --bs-gutter-x: 5px;
    margin-left: 0;
    margin-right: 0;
}

.container.mb-5 .row > [class*="col-"] {
    padding-left: 5px;
    padding-right: 5px;
}

/* Products grid spacing */
#productsGrid {
    margin-left: -5px;
    margin-right: -5px;
}

#productsGrid > .col-md-6 {
    padding-left: 5px;
    padding-right: 5px;
}

/* Responsive adjustments */
@media (max-width: 991px) {
    .container.mb-5 .row {
        --bs-gutter-x: 15px;
    }
    
    .container.mb-5 .row > [class*="col-"] {
        padding-left: 15px;
        padding-right: 15px;
    }
    
    #productsGrid {
        margin-left: -8px;
        margin-right: -8px;
    }
    
    #productsGrid > .col-md-6 {
        padding-left: 8px;
        padding-right: 8px;
    }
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
        <a class="nav-link active" href="#" data-category="all" style="color: #fff;">Home</a>
    </li>
   <li class="nav-item">
    <a class="nav-link" href="{{ route('superadmin.inventory.aboutus') }}" style="color: #fff;">About Us</a>
</li>
<li class="nav-item">
    <a class="nav-link" href="{{ route('superadmin.inventory.ourcollecttion') }}" style="color: #fff;">Our Collection</a>
</li>
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="jewelryDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #fff;">
            Gems and Jewelry
        </a>
       <!-- Dropdown -->
<ul class="dropdown-menu" aria-labelledby="jewelryDropdown">
    <select class="form-select bg-dark text-light border-dark" id="categoryFilter" onchange="if(this.value) window.location.href=this.value;">
        <option value="">All Categories</option>
        <option value="{{ route('superadmin.inventory.jewellary') }}">Jewellary</option>
        <option value="{{ route('superadmin.inventory.gems') }}">Gems</option>
    </select>
</ul>



    </li>
   <li class="nav-item">
    <a class="nav-link" href="{{ route('superadmin.inventory.contactus') }}" style="color: #fff;">Contact Us</a>
</li>
    <li class="nav-item" id="logoutItem" style="display: none;">
        <a class="nav-link" href="#" id="logoutLink" style="color: #fff;">Logout</a>
    </li>
</ul>

<div class="d-flex align-items-center">
    <div id="customerWelcome" class="me-3" style="display: none; color: #fff;">
        <span class="customer-badge">Welcome, <span id="customerName">Customer</span></span>
    </div>



                    <div class="input-group me-3" style="max-width: 300px;">
                        <input type="text" class="form-control bg-dark text-light border-dark" placeholder="Search products..." id="searchInput">
                        <button class="btn btn-outline-warning" type="button" id="searchButton">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                  <!-- User Button -->
<button class="btn btn-outline-warning me-2" id="userButton">
    <i class="bi bi-person"></i>
</button>

<!-- Cart Button -->
<button class="btn btn-outline-warning position-relative" id="cartButton">
    <i class="bi bi-cart3"></i>
    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartCount">0</span>
</button>

                </div>
            </div>
        </div>
    </nav>

<!-- Hero Section -->
<section class="hero-section text-center" id="heroSection">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">
            Timeless Elegance, Inspired <br> by Heritage
        </h1>
        <hr class="hero-divider">
        <p class="lead mb-4">
            Explore timeless jewelry that blends heritage design with modern elegance
        </p>
        <a href="#products" class="btn btn-lg bg-white text-dark">
            VIEW JEWELLERY
        </a>
    </div>


    <!-- Dots for background selection -->
    <div class="dots-container">
        <span class="dot active" data-img="{{ asset('images/img3.jpg') }}"></span>
        <span class="dot" data-img="{{ asset('images/img.jpg') }}"></span>
        <span class="dot" data-img="{{ asset('images/img2.jpg') }}"></span>
         <span class="dot" data-img="{{ asset('images/img5.jpg') }}"></span>
          <span class="dot" data-img="{{ asset('images/img6.jpg') }}"></span>
    </div>
</section>

<!-- Products Section -->
<section class="products-section py-5">
    <div class="container">
        <!-- Section Header -->
        <div class="row mb-4">
            <div class="col-12">
              <h3 class="section-title text-center mb-4" style="border-bottom: none; color: white;">Our Products</h3>
            </div>
        </div>

        <div class="container mb-5">
    <div class="row">
        <!-- Filter Section -->
        <div class="col-lg-3 order-1 order-lg-1 mb-4">
            <div class="filter-section">
                <div class="row g-3 align-items-end">
                    <div class="col-12">
                        <label for="categoryFilter" class="form-label">Filter by Category</label>
                        <select class="form-select bg-dark text-light border-dark" id="categoryFilter">
                            <option value="">All Categories</option>
                            <option value="">Necklace</option>
                            <option value="">Ring</option>
                            <option value="">Earring</option>
                            <option value="">Bracelet</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="goldStandardFilter" class="form-label">Filter by Gold Standard</label>
                        <select class="form-select bg-dark text-light border-dark" id="goldStandardFilter">
                            <option value="all">All Standards</option>
                            <option value="18KT Gold">18KT Gold</option>
                            <option value="18KT Gold | White Gold">18KT Gold | White Gold</option>
                            <option value="18KT White Gold">18KT White Gold</option>
                            <option value="22KT Gold">22KT Gold</option>
                            <option value="Platinum">Platinum</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="priceRange" class="form-label">Price Range</label>
                        <input type="range" class="form-range" id="priceRange" min="5000" max="200000" step="5000" value="200000">
                        <div class="d-flex justify-content-between">
                            <small>Rs 5,000</small>
                            <small id="priceRangeValue">Rs 200,000</small>
                        </div>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-outline-warning w-100" id="applyFilters">Apply Filters</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9 order-2 order-lg-2 products-container">
            <div class="row g-3" id="productsGrid">
                @foreach($items as $item)
                    @php
                        $discountedPrice = $item->discounted_price ?? ($item->price - ($item->price * ($item->discount ?? 0) / 100));
                        $getCategoryImage = function($category) {
                            $categoryImages = [
                                'Rings' => asset('images/rings.jpg'),
                                'Necklaces'  => asset('images/necklaces.jpg'),
                                'Bracelets'=> asset('images/bracelet.jpg'),
                                'Earrings' => asset('images/earrings.jpg'),
                                'Pendant'=> asset('images/pendant.jpg'),
                                'Chain'=> asset('images/chain.jpg'),
                                'Gemstone' => 'https://images.unsplash.com/photo-1599643478551-1e56a5df5e4a?ixlib=rb-4.0.3&auto=format&fit=crop&w=3840&q=80'
                            ];
                            return $categoryImages[$category] ?? 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
                        };
                        $productImage = $item->image ? asset('storage/' . $item->image) : $getCategoryImage($item->category);
                    @endphp
                    <div class="col-md-6 col-lg-4 mb-4 product-item" data-category="{{ $item->category }}" data-name="{{ strtolower($item->item_name) }}" data-price="{{ $discountedPrice }}">
                        <div class="product-card" data-id="{{ $item->id }}" 
                            data-name="{{ strtolower($item->item_name) }}"  
                            data-price="{{ $discountedPrice }}" 
                            data-original-price="{{ $item->price }}" 
                            data-discount="{{ $item->discount }}" 
                            data-description="{{ strtolower($item->description ?? '') }}" 
                            data-sku="{{ $item->sku }}" 
                            data-category="{{ $item->category }}" 
                            data-stock="{{ $item->stock }}" 
                            data-image="{{ $productImage }}"
                            data-gold-standard="{{ $item->gold_standard ?? '' }}">
                            <div class="position-relative">
                                <img src="{{ $productImage }}" class="product-image" alt="{{ $item->item_name }}">
                                @if($item->stock <= 2)
                                    <span class="stock-badge badge bg-danger">Low Stock</span>
                                @endif
                               @if($item->discount > 0)
    <span class="stock-badge badge" style="background-color: #000; color: #f1c40f;">
        {{ $item->discount }}% Off
    </span>
@endif

                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $item->item_name }}</h5>
                                <p class="card-text text-truncate">{{ $item->description ?? 'Sri Lankan Traditional Gold Jewelry' }}</p>
                                <div class="d-flex align-items-center mb-2">
                                    <span class="product-price">Rs {{ number_format($discountedPrice, 2) }}</span>
                                    @if($item->discount > 0)
                                        <span class="original-price ms-2">Rs {{ number_format($item->price, 2) }}</span>
                                    @endif
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-secondary">{{ $item->category }}</span>
                                  <button class="btn btn-sm view-details"  style="color: #fff; background-color: #333; border-color: #333;" data-id="{{ $item->id }}" 
        data-name="{{ strtolower($item->item_name) }}"  data-price="{{ $discountedPrice }}" 
        data-original-price="{{ $item->price }}" 
        data-discount="{{ $item->discount }}" 
        data-description="{{ strtolower($item->description ?? '') }}" 
        data-sku="{{ $item->sku }}" 
        data-category="{{ $item->category }}" 
        data-stock="{{ $item->stock }}" 
        data-image="{{ $productImage }}"
        data-gold-standard="{{ $item->gold_standard ?? '' }}">
    View Details
</button>

                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Custom Pagination -->
<nav class="mt-4">
    <ul class="pagination justify-content-end custom-pagination">
        {{-- Previous Page Link --}}
        @if ($items->onFirstPage())
            <li class="page-item disabled">
                <span class="page-link">&laquo;</span>
            </li>
        @else
            <li class="page-item">
                <a class="page-link" href="{{ $items->previousPageUrl() }}">&laquo;</a>
            </li>
        @endif

        {{-- Page Numbers --}}
        @foreach ($items->links()->elements[0] ?? [] as $page => $url)
            @if ($page == $items->currentPage())
                <li class="page-item active">
                    <span class="page-link">{{ $page }}</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($items->hasMorePages())
            <li class="page-item">
                <a class="page-link" href="{{ $items->nextPageUrl() }}">&raquo;</a>
            </li>
        @else
            <li class="page-item disabled">
                <span class="page-link">&raquo;</span>
            </li>
        @endif
    </ul>
</nav>
  </div>

<!-- Footer -->
<footer class="footer-section" style="background-color: #030917ff; color: #ffffff;">
    <div class="container">
        <div class="row">
            <!-- About Us -->
            <div class="col-md-3 mb-4">
                <h5 class="footer-heading">About Us</h5>
                <p>
                    Luxury Gems offers timeless jewelry that blends heritage design with modern elegance. Our collection features exquisite pieces crafted with precision and passion.
                </p>
               
               <!-- Social Media Icons -->
<div class="social-icons mt-2 d-flex gap-2">
    <a href="https://www.facebook.com" target="_blank" class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
        <i class="bi bi-facebook"></i>
    </a>
    <a href="https://www.instagram.com" target="_blank" class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
        <i class="bi bi-instagram"></i>
    </a>
    <a href="https://www.twitter.com" target="_blank" class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
        <i class="bi bi-twitter"></i>
    </a>
    <a href="https://www.youtube.com" target="_blank" class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
        <i class="bi bi-youtube"></i>
    </a>
</div>

            </div>

            <!-- Jewellery -->
            <div class="col-md-3 mb-4">
                <h5 class="footer-heading">Jewellery</h5>
                <div class="footer-links">
    <a href="#" class="text-white" data-category="rings">Rings</a>
    <a href="#" class="text-white" data-category="necklaces">Necklaces</a>
    <a href="#" class="text-white" data-category="earrings">Earrings</a>
    <a href="#" class="text-white" data-category="bracelets">Bracelets</a>
    <a href="#" class="text-white" data-category="chains">Chains</a>
</div>
            </div>

           <!-- Services -->
<div class="col-md-3 mb-4">
    <h5 class="footer-heading">
        <i class="bi bi-star-fill me-2 text-warning"></i>Our Services
    </h5>
    <div class="footer-links">
        <a href="#" class="text-white service-link" data-service="custom-designs">
            <i class="bi bi-palette me-2"></i>Custom Designs
            <small class="ms-auto text-warning">New</small>
        </a>
        <a href="#" class="text-white service-link" data-service="repair">
            <i class="bi bi-tools me-2"></i>Jewelry Repair
            <small class="ms-auto text-warning">Fast</small>
        </a>
        <a href="#" class="text-white service-link" data-service="export">
            <i class="bi bi-globe me-2"></i>Export Support
            <small class="ms-auto text-warning">Global</small>
        </a>
        <a href="#" class="text-white service-link" data-service="engraving">
            <i class="bi bi-pencil me-2"></i>Engraving
            <small class="ms-auto text-warning">Precise</small>
        </a>
    </div>
    
    <!-- Service Badge -->
    <div class="mt-3 p-3 bg-dark rounded border border-warning">
        <div class="d-flex align-items-center">
            <i class="bi bi-award text-warning me-2 fs-4"></i>
            <div>
                <small class="text-warning fw-bold">Premium Services</small>
                <br>
                <small class="text-muted">Expert craftsmanship guaranteed</small>
            </div>
        </div>
    </div>
</div>
            <!-- Contact Information -->
            <div class="col-md-3 mb-4">
                <h5 class="footer-heading">Contact Information</h5>
                <div class="footer-links">
    <!-- Google Maps link to Kandy -->
    <a href="https://www.google.com/maps/place/Kandy,+Sri+Lanka" target="_blank" class="text-white">
        <i class="bi bi-geo-alt me-2"></i> Kandy, Sri Lanka
    </a>

    <!-- Phone link -->
    <a href="tel:+94771234567" class="text-white">
        <i class="bi bi-telephone me-2"></i> +94 77 123 4567
    </a>

    <!-- Email link -->
    <a href="mailto:info@luxurygems.lk" class="text-white">
        <i class="bi bi-envelope me-2"></i> info@luxurygems.lk
    </a>
</div>
            </div>
        </div>

         <!-- Footer Bottom -->
        <div class="text-center pt-3 border-top border-secondary">
            <p class="text-muted mb-0">&copy; 2025 Luxury Gems. All rights reserved.</p>
        </div>
    </div>
</footer>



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
                <strong id="cartSubtotal">Rs 0.00</strong>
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
                            <strong id="paymentTotal">Rs 0.00</strong>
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
    const hero = document.getElementById('heroSection');
const dots = document.querySelectorAll('.dot');

dots.forEach(dot => {
    dot.addEventListener('click', () => {
        // Change hero background to the clicked image
        hero.style.backgroundImage = `linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('${dot.dataset.img}')`;

        // Update active dot
        dots.forEach(d => d.classList.remove('active'));
        dot.classList.add('active');
    });
});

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

        // Filter Elements
        const categoryFilter = document.getElementById('categoryFilter');
        const goldStandardFilter = document.getElementById('goldStandardFilter');
        const priceRange = document.getElementById('priceRange');
        const priceRangeValue = document.getElementById('priceRangeValue');
        const applyFiltersBtn = document.getElementById('applyFilters');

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

        // Filter State Management
        let currentFilters = {
            category: 'all',
            goldStandard: 'all',
            maxPrice: 200000,
            searchTerm: ''
        };

        // Search timeout for debouncing
        let searchTimeout;

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            updateCartUI();
            checkCustomerLogin();
            initializeDropdownFiltering();
            initializeServices();

            // Initialize filter values
            priceRangeValue.textContent = `Rs ${parseInt(priceRange.value).toLocaleString()}`;
            currentFilters.maxPrice = parseFloat(priceRange.value);

            // Event Listeners
            cartButton.addEventListener('click', openCart);
            closeCart.addEventListener('click', closeCartSidebar);
            cartOverlay.addEventListener('click', closeCartSidebar);
            checkoutButton.addEventListener('click', proceedToCheckout);

            // Filter event listeners
            categoryFilter.addEventListener('change', function() {
                currentFilters.category = this.value;
                applyAllFilters();
            });

            goldStandardFilter.addEventListener('change', function() {
                currentFilters.goldStandard = this.value;
                applyAllFilters();
            });

            priceRange.addEventListener('input', function() {
                currentFilters.maxPrice = parseFloat(this.value);
                priceRangeValue.textContent = `Rs ${parseInt(this.value).toLocaleString()}`;
                applyAllFilters();
            });

            applyFiltersBtn.addEventListener('click', applyAllFilters);

            // Navbar category links
            document.querySelectorAll('.navbar-nav .nav-link[data-category], .dropdown-item[data-category]').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all navbar links
                    document.querySelectorAll('.navbar-nav .nav-link').forEach(l => {
                        l.classList.remove('active');
                    });
                    
                    // Remove active class from all dropdown items
                    document.querySelectorAll('.dropdown-item').forEach(item => {
                        item.classList.remove('active');
                    });
                    
                    // Add active class to clicked link or parent
                    if (this.classList.contains('dropdown-item')) {
                        const parentNavItem = this.closest('.nav-item');
                        if (parentNavItem) {
                            parentNavItem.querySelector('.nav-link').classList.add('active');
                        }
                        // Also add active class to the dropdown item itself
                        this.classList.add('active');
                    } else {
                        this.classList.add('active');
                    }
                    
                    // Update category filter
                    const category = this.getAttribute('data-category');
                    currentFilters.category = category === 'all' ? 'all' : category;
                    updateFilterDropdowns();
                    applyAllFilters();
                });
            });

            // Footer jewelry links
            document.querySelectorAll('.footer-links a[data-category]').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const category = this.getAttribute('data-category');
                    currentFilters.category = category;
                    updateFilterDropdowns();
                    applyAllFilters();
                    
                    // Scroll to products section
                    document.querySelector('.products-section').scrollIntoView({ 
                        behavior: 'smooth' 
                    });
                });
            });

            // Product card click events
            document.querySelectorAll('.product-card').forEach(card => {
                card.addEventListener('click', function(e) {
                    // Don't trigger if the click was on the view details button
                    if (!e.target.closest('.view-details')) {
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
                            image: this.dataset.image,
                            goldStandard: this.dataset.goldStandard || ''
                        };
                        showProductDetails(productData);
                    }
                });
            });

            // Search functionality
            searchButton.addEventListener('click', performSearch);
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    performSearch();
                }
            });

            // Real-time search with debouncing
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    performSearch();
                }, 300); // 300ms delay
            });

            // Product detail modal events
            document.querySelectorAll('.view-details').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation(); // Prevent triggering the card click event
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
                        image: this.dataset.image,
                        goldStandard: this.dataset.goldStandard || ''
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
            
            // Customer authentication
            document.getElementById('userButton').addEventListener('click', handleUserButton);
            document.getElementById('showRegister').addEventListener('click', showRegisterForm);
            document.getElementById('showLogin').addEventListener('click', showLoginForm);
            document.getElementById('loginForm').addEventListener('submit', handleLogin);
            document.getElementById('registerForm').addEventListener('submit', handleRegistration);
            document.getElementById('logoutLink').addEventListener('click', function(e) {
                e.preventDefault();
                logoutCustomer();
            });

            // Apply initial filters
            applyAllFilters();
        });

        // Initialize dropdown filtering
        function initializeDropdownFiltering() {
            document.querySelectorAll('.dropdown-item[data-category]').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const category = this.getAttribute('data-category');
                    
                    // Update current filters
                    currentFilters.category = category;
                    
                    // Update the category filter dropdown
                    categoryFilter.value = category;
                    
                    // Apply filters
                    applyAllFilters();
                    
                    // Close the dropdown
                    const dropdown = bootstrap.Dropdown.getInstance(document.getElementById('jewelryDropdown'));
                    if (dropdown) {
                        dropdown.hide();
                    }
                    
                    // Scroll to products section
                    document.querySelector('.products-section').scrollIntoView({ 
                        behavior: 'smooth' 
                    });
                });
            });
        }

        // Update filter dropdowns to match current state
        function updateFilterDropdowns() {
            categoryFilter.value = currentFilters.category;
            goldStandardFilter.value = currentFilters.goldStandard;
            priceRange.value = currentFilters.maxPrice;
            priceRangeValue.textContent = `Rs ${parseInt(currentFilters.maxPrice).toLocaleString()}`;
            searchInput.value = currentFilters.searchTerm;
        }

        // Search products
        function performSearch() {
            currentFilters.searchTerm = searchInput.value.trim().toLowerCase();
            console.log('Searching for:', currentFilters.searchTerm);
            applyAllFilters();
        }

        // Apply all filters
        function applyAllFilters() {
            const productItems = document.querySelectorAll('.product-item');
            let visibleCount = 0;
            
            productItems.forEach(item => {
                const price = parseFloat(item.getAttribute('data-price'));
                const category = item.getAttribute('data-category');
                const name = item.getAttribute('data-name');
                
                // Get product card for additional data
                const productCard = item.querySelector('.product-card');
                const productName = productCard ? productCard.dataset.name || name : name;
                const productDescription = productCard ? productCard.dataset.description || '' : '';
                const goldStandard = productCard ? productCard.dataset.goldStandard || '' : '';
                
                // Normalize for comparison
                const normalize = (str) => str ? str.toLowerCase().trim() : '';
                
                // Check category filter
                const matchesCategory = currentFilters.category === 'all' || 
                                      normalize(category) === normalize(currentFilters.category);
                
                // Check gold standard filter
                const matchesGoldStandard = currentFilters.goldStandard === 'all' || 
                                          (goldStandard && normalize(goldStandard).includes(normalize(currentFilters.goldStandard)));
                
                // Check price filter
                const matchesPrice = price <= currentFilters.maxPrice;
                
                // Check search filter - search in name, category, and description
                let matchesSearch = true;
                if (currentFilters.searchTerm !== '') {
                    const searchTerm = currentFilters.searchTerm;
                    matchesSearch = 
                        normalize(productName).includes(searchTerm) ||
                        normalize(category).includes(searchTerm) ||
                        normalize(productDescription).includes(searchTerm);
                }
                
                const shouldShow = matchesCategory && matchesGoldStandard && matchesPrice && matchesSearch;
                
                if (shouldShow) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            showNoProductsMessage(visibleCount === 0);
        }

        // Handle user button click
        function handleUserButton() {
            if (currentCustomer) {
                showOrdersModal();
            } else {
                loginModal.show();
            }
        }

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
                                <strong>Total: Rs ${order.total.toFixed(2)}</strong>
                            </div>
                        </div>
                        <div class="mt-2">
                            <strong>Items:</strong>
                            <ul class="mt-1">
                                ${order.items.map(item => `
                                    <li>${item.item_name} x${item.quantity} - Rs ${(item.price * item.quantity).toFixed(2)}</li>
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
            updateNavForLoggedInUser();
            showAlert('You have been logged out', 'info');
        }

        // Show/hide no products message
        function showNoProductsMessage(show) {
            let messageElement = document.getElementById('noProductsMessage');
            
            if (show) {
                if (!messageElement) {
                    messageElement = document.createElement('div');
                    messageElement.id = 'noProductsMessage';
                    messageElement.className = 'alert alert-warning text-center mt-3';
                    messageElement.innerHTML = `
                        <i class="bi bi-search display-4 d-block mb-2"></i>
                        <h5>No products found</h5>
                        <p class="mb-0">Try adjusting your filters to see more results.</p>
                    `;
                    
                    // Insert after the products grid
                    const productsGrid = document.getElementById('productsGrid');
                    productsGrid.parentNode.insertBefore(messageElement, productsGrid.nextSibling);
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
            productDetailPrice.textContent = `Rs ${product.price.toFixed(2)}`;
            productDetailOriginalPrice.textContent = product.discount > 0 ? `Rs ${product.originalPrice.toFixed(2)}` : '';
            productDetailDiscount.textContent = product.discount > 0 ? `${product.discount}% OFF` : '';
            productDetailDescription.textContent = product.description || 'Sri Lankan Traditional Gold Jewelry';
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
                                <div class="product-price">Rs ${item.price.toFixed(2)}</div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="quantity-control">
                                <button class="quantity-btn" onclick="changeCartQuantity('${item.id}', -1)">-</button>
                                <input type="number" class="quantity-input" value="${item.quantity}" min="1" max="${item.stock}" onchange="updateCartQuantity('${item.id}', this.value)">
                                <button class="quantity-btn" onclick="changeCartQuantity('${item.id}', 1)">+</button>
                            </div>
                            <div class="product-price">Rs ${itemTotal.toFixed(2)}</div>
                            <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart('${item.id}')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    `;
                    cartItems.appendChild(cartItem);
                });

                cartSubtotal.textContent = `Rs ${subtotal.toFixed(2)}`;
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
                    <span>Rs ${itemTotal.toFixed(2)}</span>
                `;
                orderSummary.appendChild(itemElement);
            });
            
            paymentTotal.textContent = `Rs ${total.toFixed(2)}`;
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

        // Service Modal Functionality
        function initializeServices() {
            const serviceLinks = document.querySelectorAll('.service-link');
            
            serviceLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const serviceType = this.getAttribute('data-service');
                    showServiceModal(serviceType);
                });
            });
        }

        function showServiceModal(serviceType) {
            const serviceData = {
                'custom-designs': {
                    title: 'Custom Jewelry Designs',
                    icon: 'bi-palette',
                    description: 'Bring your unique vision to life with our bespoke jewelry design service. Our expert craftsmen will work with you to create one-of-a-kind pieces that reflect your personal style.',
                    features: [
                        'Free initial consultation',
                        '3D design visualization',
                        'Expert craftsmanship',
                        'Multiple revision rounds',
                        'Premium materials selection'
                    ],
                    process: [
                        'Consultation & Concept',
                        'Design & Visualization',
                        'Material Selection',
                        'Crafting & Production',
                        'Final Fitting & Delivery'
                    ]
                },
                'repair': {
                    title: 'Jewelry Repair & Restoration',
                    icon: 'bi-tools',
                    description: 'Restore your precious jewelry to its original beauty. Our skilled artisans specialize in repairing and restoring all types of jewelry with precision and care.',
                    features: [
                        'Ring resizing',
                        'Stone replacement',
                        'Chain repair',
                        'Clasp replacement',
                        'Antique restoration',
                        'Deep cleaning & polishing'
                    ],
                    timeline: 'Most repairs completed within 3-7 business days'
                },
                'export': {
                    title: 'International Export Support',
                    icon: 'bi-globe',
                    description: 'We make international jewelry purchases seamless with our comprehensive export services, handling all documentation and logistics for worldwide delivery.',
                    features: [
                        'Worldwide shipping',
                        'Customs documentation',
                        'Insurance coverage',
                        'Real-time tracking',
                        'Tax & duty assistance',
                        'Secure packaging'
                    ],
                    countries: 'Serving 50+ countries worldwide'
                },
                'engraving': {
                    title: 'Professional Engraving Services',
                    icon: 'bi-pencil',
                    description: 'Add a personal touch to your jewelry with our precision engraving services. From simple initials to intricate designs, we bring your messages to life.',
                    features: [
                        'Laser & hand engraving',
                        'Font style selection',
                        'Multiple languages',
                        'Design customization',
                        'Discreet placement',
                        'Quick turnaround'
                    ],
                    options: 'Names, dates, messages, and custom designs available'
                }
            };

            const service = serviceData[serviceType];
            if (!service) return;

            const modalHtml = `
                <div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content service-modal-content text-light">
                            <div class="modal-header service-modal-header">
                                <div class="d-flex align-items-center">
                                    <i class="bi ${service.icon} service-icon me-3"></i>
                                    <div>
                                        <h4 class="modal-title mb-0">${service.title}</h4>
                                        <p class="text-muted mb-0 mt-1">Luxury Gems Exclusive Service</p>
                                    </div>
                                </div>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="row">
                                    <div class="col-md-8">
                                        <p class="lead mb-4">${service.description}</p>
                                        
                                        <h6 class="text-warning mb-3">Key Features:</h6>
                                        <div class="mb-4">
                                            ${service.features.map(feature => `
                                                <div class="service-feature">
                                                    <i class="bi bi-check-circle"></i>
                                                    <span>${feature}</span>
                                                </div>
                                            `).join('')}
                                        </div>
                                        
                                        ${service.process ? `
                                            <h6 class="text-warning mb-3">Our Process:</h6>
                                            <div class="mb-4">
                                                ${service.process.map((step, index) => `
                                                    <div class="service-feature">
                                                        <span class="badge bg-warning text-dark me-2">${index + 1}</span>
                                                        <span>${step}</span>
                                                    </div>
                                                `).join('')}
                                            </div>
                                        ` : ''}
                                        
                                        ${service.timeline ? `
                                            <div class="alert alert-dark border-warning">
                                                <i class="bi bi-clock me-2"></i>
                                                <strong>Timeline:</strong> ${service.timeline}
                                            </div>
                                        ` : ''}
                                        
                                        ${service.countries ? `
                                            <div class="alert alert-dark border-warning">
                                                <i class="bi bi-geo-alt me-2"></i>
                                                <strong>Coverage:</strong> ${service.countries}
                                            </div>
                                        ` : ''}
                                        
                                        ${service.options ? `
                                            <div class="alert alert-dark border-warning">
                                                <i class="bi bi-star me-2"></i>
                                                <strong>Options:</strong> ${service.options}
                                            </div>
                                        ` : ''}
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="bg-dark p-4 rounded border border-warning">
                                            <h6 class="text-warning mb-3">Get Started</h6>
                                            <p class="small text-muted mb-3">Contact us to discuss your requirements and get a personalized quote.</p>
                                            
                                            <div class="mb-3">
                                                <a href="tel:+94771234567" class="btn btn-outline-warning w-100 mb-2">
                                                    <i class="bi bi-telephone me-2"></i>Call Now
                                                </a>
                                                <a href="https://wa.me/94771234567" class="btn btn-outline-warning w-100 mb-2">
                                                    <i class="bi bi-whatsapp me-2"></i>WhatsApp
                                                </a>
                                                <a href="mailto:services@luxurygems.lk" class="btn btn-outline-warning w-100">
                                                    <i class="bi bi-envelope me-2"></i>Email Us
                                                </a>
                                            </div>
                                            
                                            <div class="text-center">
                                                <small class="text-muted">
                                                    <i class="bi bi-info-circle me-1"></i>
                                                    Free consultation available
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-top border-secondary">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn service-cta" onclick="scheduleConsultation('${serviceType}')">
                                    <i class="bi bi-calendar-check me-2"></i>Schedule Consultation
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Remove existing modal if any
            const existingModal = document.getElementById('serviceModal');
            if (existingModal) {
                existingModal.remove();
            }

            // Add new modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);

            // Show the modal
            const serviceModal = new bootstrap.Modal(document.getElementById('serviceModal'));
            serviceModal.show();
        }

        function scheduleConsultation(serviceType) {
            // Here you can integrate with your booking system
            // For now, we'll show a success message
            showAlert(`Consultation request received for ${serviceType.replace('-', ' ')}! We'll contact you within 24 hours.`, 'success');
            
            // Close the modal
            const serviceModal = bootstrap.Modal.getInstance(document.getElementById('serviceModal'));
            serviceModal.hide();
        }
    </script>
</body>
</html>