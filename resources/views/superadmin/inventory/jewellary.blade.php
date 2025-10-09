<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Gems - Jewellery Collection</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Stripe.js for card payments -->
    <script src="https://js.stripe.com/v3/"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
      :root {
    --primary: #f1c40f;       
    --secondary: #b8860b;    
    --dark-bg: #0d0d0d;       
    --card-bg: #030917ff;     
    --text-light: #f5f5f5;    
    --text-muted: #a0a0a0;    
}

body {
    font-family: 'Times New Roman', Times, serif;
    background-color: #000;
    color: var(--text-light);
    min-height: 100vh;
    margin: 0;
    padding: 0;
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

/* Jewellery Hero Section */
.jewellery-hero {
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/jewellery-banner.jpg');
    background-size: cover;
    background-position: center;
    padding: 120px 0 80px;
    margin-bottom: 40px;
    text-align: center;
    position: relative;
}

.jewellery-hero h1 {
    font-size: 3.5rem;
    margin-bottom: 20px;
    color: #f1c40f;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.jewellery-hero p {
    font-size: 1.2rem;
    max-width: 600px;
    margin: 0 auto 30px;
}

.hero-divider {
    width: 400px;
    height: 6px;
    background-color: #fff;
    margin: 0 auto 20px;
    border: none;
    border-radius: 5px;
}

/* Jewellery Categories */
.jewellery-categories {
    padding: 40px 0;
    background-color: #030917ff;
}

.category-card {
    background-color: var(--card-bg);
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    height: 100%;
    border: 1px solid #333;
    cursor: pointer;
    text-align: center;
    padding: 20px;
    margin-bottom: 20px;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(212, 175, 55, 0.2);
    border-color: var(--primary);
}

.category-icon {
    font-size: 3rem;
    color: #f1c40f;
    margin-bottom: 15px;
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

.custom-input {
    background-color: #000;
    color: #fff;
    border: 1px solid #969594;
}

.custom-input::placeholder {
    color: #969594;
    opacity: 1;
}

.map-container {
    box-shadow: 0 4px 15px rgba(241, 196, 15, 0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

.map-container:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(241, 196, 15, 0.2);
}

.contact-info, .contact-form {
    box-shadow: 0 4px 15px rgba(241, 196, 15, 0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}

.contact-info:hover, .contact-form:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(241, 196, 15, 0.2);
}

.form-control:focus {
    background-color: #1a1a1a;
    border-color: #f1c40f;
    color: #fff;
    box-shadow: 0 0 0 0.25rem rgba(241, 196, 15, 0.25);
}

.social-icons a {
    transition: all 0.3s ease;
}

.social-icons a:hover {
    background-color: #f1c40f !important;
    color: #000 !important;
    transform: translateY(-3px);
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

/* Loading Spinner */
#loadingSpinner {
    display: none;
}

/* No Products Message */
#noProductsMessage {
    display: none;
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
    
    .jewellery-hero h1 {
        font-size: 2.5rem;
    }
    
    .jewellery-hero {
        padding: 100px 0 60px;
    }
}

@media (max-width: 768px) {
    .map-container {
        margin-bottom: 20px;
    }
    
    .jewellery-hero h1 {
        font-size: 2rem;
    }
    
    .jewellery-hero p {
        font-size: 1rem;
    }
    
    .cart-sidebar {
        width: 100%;
        right: -100%;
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
    <a class="nav-link" href="{{ route('superadmin.inventory.shop') }}" style="color: #fff;">
        Home
    </a>
</li>

   <li class="nav-item">
    <a class="nav-link" href="{{ route('superadmin.inventory.aboutus') }}" style="color: #fff;">About Us</a>
</li>
<li class="nav-item">
    <a class="nav-link" href="{{ route('superadmin.inventory.ourcollecttion') }}" style="color: #fff;">Our Collection</a>
</li>
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle active" href="#" id="jewelryDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #fff;">
            Gems and Jewelry
        </a>
     <!-- Dropdown -->
<ul class="dropdown-menu" aria-labelledby="jewelryDropdown">
    <select class="form-select bg-dark text-light border-dark" id="categoryFilter" onchange="if(this.value) window.location.href=this.value;">
        <option value="">All Categories</option>
        <option value="{{ route('superadmin.inventory.jewellary') }}" selected>Jewellary</option>
        <option value="{{ route('superadmin.inventory.gems') }}">Gems</option>
    </select>
</ul>

  



    </li>
   <li class="nav-item">
    <a class="nav-link " href="{{ route('superadmin.inventory.contactus') }}" style="color: #fff;">Contact Us</a>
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

    <h1 class="text-center mb-3 mt-5">Jewellery</h1>
    <p class="text-center mb-5" style="font-family: Arial, sans-serif; font-size: 16px; font-weight: 400; color: #fff;">
  Jewellery is more than just an accessory — it is a timeless expression of beauty, emotion, and individuality.<br>
  Each piece tells a story, whether it symbolizes love, celebrates a milestone, or simply enhances personal style.<br>
  Crafted with care and precision, fine jewellery reflects elegance and artistry.
</p>


    <!-- Filter and Products Section -->
<div class="container mb-5" style="font-family: Arial, sans-serif;">
    <div class="row">
        <!-- Products Grid -->
        <div class="col-lg-12 products-container">
            <div class="row g-3" id="productsGrid">
                <!-- Products will be loaded here dynamically from database -->
            </div>

            <!-- Loading Spinner -->
            <div id="loadingSpinner" class="text-center py-5">
                <div class="spinner-border text-warning" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading jewellery items...</p>
            </div>

            <!-- No Products Message -->
            <div id="noProductsMessage" class="text-center py-5" style="display: none;">
                <i class="bi bi-jewel display-1 text-muted"></i>
                <h4 class="mt-3 text-muted">No Jewellery Items Found</h4>
                <p class="text-muted">Check back later for new arrivals.</p>
            </div>
        </div>
    </div>
</div>

<!-- Custom Pagination (Right Side) -->
<nav class="mt-4 d-flex justify-content-end" style="font-family: Arial, sans-serif;">
    <ul class="pagination custom-pagination" id="paginationContainer">
        <li class="page-item disabled">
            <a class="page-link" href="#" tabindex="-1">Previous</a>
        </li>
        <li class="page-item active"><a class="page-link" href="#">1</a></li>
        <li class="page-item"><a class="page-link" href="#">2</a></li>
        <li class="page-item"><a class="page-link" href="#">3</a></li>
        <li class="page-item">
            <a class="page-link" href="#">Next</a>
        </li>
    </ul>
</nav>

<!-- Footer -->
<footer class="footer-section" style="background-color: #030917ff; color: #ffffff; font-family: Arial, sans-serif;">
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
                    <a href="https://www.google.com/maps/place/Kandy,+Sri+Lanka" target="_blank" class="text-white">
                        <i class="bi bi-geo-alt me-2"></i> Kandy, Sri Lanka
                    </a>
                    <a href="tel:+94771234567" class="text-white">
                        <i class="bi bi-telephone me-2"></i> +94 77 123 4567
                    </a>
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
                                <span class="fw-bold">Gold Standard: </span>
                                <span id="productDetailGoldStandard"></span>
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
        // Global variables
        let cart = [];
        let currentProduct = null;
        let currentCustomer = null;
        let currentPage = 1;
        const itemsPerPage = 9;
        let allJewelleryItems = [];
        let filteredJewelleryItems = [];

        // DOM Elements
        const productsGrid = document.getElementById('productsGrid');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const noProductsMessage = document.getElementById('noProductsMessage');
        const paginationContainer = document.getElementById('paginationContainer');
        const cartButton = document.getElementById('cartButton');
        const cartCount = document.getElementById('cartCount');
        const searchInput = document.getElementById('searchInput');
        const searchButton = document.getElementById('searchButton');

        // Modal Instances
        let loginModal, registerModal, productDetailModal, paymentModal;

        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize modal instances
            if (document.getElementById('loginModal')) {
                loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
            }
            if (document.getElementById('registerModal')) {
                registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
            }
            if (document.getElementById('productDetailModal')) {
                productDetailModal = new bootstrap.Modal(document.getElementById('productDetailModal'));
            }
            if (document.getElementById('paymentModal')) {
                paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));
            }

            loadJewelleryItems();
            checkCustomerLogin();
            setupEventListeners();
            updateCartUI();
        });

        // Load jewellery items from database
        async function loadJewelleryItems() {
            try {
                showLoading(true);
                
                const response = await fetch('{{ route("superadmin.inventory.jewellery-data") }}');
                const result = await response.json();
                
                if (result.success) {
                    allJewelleryItems = result.data;
                    filteredJewelleryItems = [...allJewelleryItems];
                    displayProducts(currentPage);
                    setupPagination();
                } else {
                    throw new Error(result.message || 'Failed to load items');
                }
            } catch (error) {
                console.error('Error loading jewellery items:', error);
                showNoProductsMessage();
                showAlert('Error loading jewellery items. Please try again later.', 'danger');
            } finally {
                showLoading(false);
            }
        }

        // Display products for current page
        function displayProducts(page) {
            const startIndex = (page - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const itemsToDisplay = filteredJewelleryItems.slice(startIndex, endIndex);

            productsGrid.innerHTML = '';

            if (itemsToDisplay.length === 0) {
                showNoProductsMessage();
                return;
            }

            hideNoProductsMessage();

            itemsToDisplay.forEach(item => {
                const productCard = createProductCard(item);
                productsGrid.appendChild(productCard);
            });

            // Re-attach event listeners to new product cards
            attachProductCardListeners();
        }

    function getCategoryImage(category, imageUrl) {
    if (imageUrl && imageUrl.trim() !== '') {
        return imageUrl;
    }

    // Normalize category name by removing extra spaces and converting to lowercase
    const normalizedCategory = category ? category.toString().trim().toLowerCase().replace(/\s+/g, '') : '';
    
    // Default images based on category
    switch (normalizedCategory) {
        case 'ring':
        case 'rings':
            return '/images/rings.jpg';
        case 'necklace':
        case 'necklaces':
            return '/images/necklaces.jpg';
        case 'earring':
        case 'earrings':
            return '/images/earrings.jpg';
        case 'bracelet':
        case 'bracelets':
            return '/images/bracelet.jpg';
        case 'chain':
        case 'chains':
            return '/images/chain.jpg';
        case 'pendant':
        case 'pendants':
            return '/images/pendant.jpg';
        default:
            return '/images/default-jewellery.jpg';
    }
}
// In your createProductCard function
function createProductCard(item) {
    const discountedPrice = item.discounted_price || (item.price - (item.price * (item.discount || 0) / 100));
    const hasDiscount = item.discount > 0;
    const isLowStock = item.stock <= 5;
    const stockStatus = getStockStatus(item.stock);

    const imageUrl = getCategoryImage(item.category, item.image_url);

    return document.createRange().createContextualFragment(`
        <div class="col-md-6 col-lg-4 mb-4 product-item" 
             data-category="${item.category ? item.category.toLowerCase() : 'jewellery'}" 
             data-price="${discountedPrice}" 
             data-name="${item.item_name}" 
             data-gold-standard="18k">
            <div class="product-card" 
                 data-id="${item.id}"
                 data-name="${item.item_name}"
                 data-price="${discountedPrice}"
                 data-original-price="${item.price}"
                 data-discount="${item.discount || 0}"
                 data-description="${item.description || 'Beautiful jewellery piece crafted with precision.'}"
                 data-sku="${item.sku}"
                 data-category="${item.category || 'Jewellery'}"
                 data-stock="${item.stock}"
                 data-image="${imageUrl}"
                 data-gold-standard="18k">
                <div class="position-relative">
                    <img src="${imageUrl}" 
                         class="product-image" 
                         alt="${item.item_name}"
                         onerror="this.src='/images/rings.jpg'">
                    ${isLowStock ? `<span class="stock-badge badge bg-danger">${stockStatus}</span>` : ''}
                    ${hasDiscount ? `<span class="stock-badge badge" style="background-color: #000; color: #f1c40f;">${item.discount}% Off</span>` : ''}
                </div>
                <div class="card-body">
                    <h5 class="card-title">${item.item_name}</h5>
                    <p class="card-text text-truncate">${item.description || 'Sri Lankan traditional handcrafted jewellery.'}</p>
                    <div class="d-flex align-items-center mb-2">
                        <span class="product-price">Rs ${discountedPrice.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                        ${hasDiscount ? `<span class="original-price ms-2">Rs ${item.price.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>` : ''}
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-secondary">${item.category || 'Jewellery'}</span>
                        <span class="badge ${getStockBadgeClass(item.stock)}">Stock: ${item.stock}</span>
                        <button class="btn btn-sm view-details" style="color: #fff; background-color: #333;">View Details</button>
                    </div>
                </div>
            </div>
        </div>
    `).firstElementChild;
}

        // Get stock status text
        function getStockStatus(stock) {
            if (stock === 0) return 'Out of Stock';
            if (stock <= 2) return 'Very Low Stock';
            if (stock <= 5) return 'Low Stock';
            return 'In Stock';
        }

        // Get stock badge class
        function getStockBadgeClass(stock) {
            if (stock === 0) return 'bg-danger';
            if (stock <= 2) return 'bg-danger';
            if (stock <= 5) return 'bg-warning';
            return 'bg-success';
        }

        // Setup pagination
        function setupPagination() {
            const totalPages = Math.ceil(filteredJewelleryItems.length / itemsPerPage);
            paginationContainer.innerHTML = '';

            if (totalPages <= 1) return;

            // Previous button
            const prevLi = document.createElement('li');
            prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
            prevLi.innerHTML = `<a class="page-link" href="#" onclick="changePage(${currentPage - 1})">&laquo;</a>`;
            paginationContainer.appendChild(prevLi);

            // Page numbers
            for (let i = 1; i <= totalPages; i++) {
                const pageLi = document.createElement('li');
                pageLi.className = `page-item ${i === currentPage ? 'active' : ''}`;
                pageLi.innerHTML = `<a class="page-link" href="#" onclick="changePage(${i})">${i}</a>`;
                paginationContainer.appendChild(pageLi);
            }

            // Next button
            const nextLi = document.createElement('li');
            nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
            nextLi.innerHTML = `<a class="page-link" href="#" onclick="changePage(${currentPage + 1})">&raquo;</a>`;
            paginationContainer.appendChild(nextLi);
        }

        // Change page
        function changePage(page) {
            const totalPages = Math.ceil(filteredJewelleryItems.length / itemsPerPage);
            if (page < 1 || page > totalPages) return;
            
            currentPage = page;
            displayProducts(currentPage);
            setupPagination();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Show/hide loading spinner
        function showLoading(show) {
            if (loadingSpinner) {
                loadingSpinner.style.display = show ? 'block' : 'none';
            }
        }

        // Show no products message
        function showNoProductsMessage() {
            if (noProductsMessage) {
                noProductsMessage.style.display = 'block';
            }
            if (productsGrid) {
                productsGrid.innerHTML = '';
            }
            paginationContainer.innerHTML = '';
        }

        // Hide no products message
        function hideNoProductsMessage() {
            if (noProductsMessage) {
                noProductsMessage.style.display = 'none';
            }
        }

        // Setup event listeners
        function setupEventListeners() {
            // Search functionality
            if (searchButton) {
                searchButton.addEventListener('click', performSearch);
            }
            if (searchInput) {
                searchInput.addEventListener('input', performSearch);
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        performSearch();
                    }
                });
            }

            // Cart functionality
            if (cartButton) {
                cartButton.addEventListener('click', openCart);
            }

            // User authentication
            const userButton = document.getElementById('userButton');
            if (userButton) userButton.addEventListener('click', handleUserButton);
            
            const showRegister = document.getElementById('showRegister');
            if (showRegister) showRegister.addEventListener('click', showRegisterForm);
            
            const showLogin = document.getElementById('showLogin');
            if (showLogin) showLogin.addEventListener('click', showLoginForm);
            
            const loginForm = document.getElementById('loginForm');
            if (loginForm) loginForm.addEventListener('submit', handleLogin);
            
            const registerForm = document.getElementById('registerForm');
            if (registerForm) registerForm.addEventListener('submit', handleRegistration);
            
            const logoutLink = document.getElementById('logoutLink');
            if (logoutLink) logoutLink.addEventListener('click', function(e) {
                e.preventDefault();
                logoutCustomer();
            });

            // Cart sidebar
            const closeCart = document.getElementById('closeCart');
            const cartOverlay = document.getElementById('cartOverlay');
            if (closeCart) closeCart.addEventListener('click', closeCartSidebar);
            if (cartOverlay) cartOverlay.addEventListener('click', closeCartSidebar);

            // Checkout button
            const checkoutButton = document.getElementById('checkoutButton');
            if (checkoutButton) checkoutButton.addEventListener('click', proceedToCheckout);

            // Product detail modal
            const decreaseQuantityBtn = document.getElementById('decreaseQuantity');
            const increaseQuantityBtn = document.getElementById('increaseQuantity');
            const quantityInput = document.getElementById('quantity');
            const addToCartDetail = document.getElementById('addToCartDetail');

            if (decreaseQuantityBtn) decreaseQuantityBtn.addEventListener('click', () => updateQuantity(-1));
            if (increaseQuantityBtn) increaseQuantityBtn.addEventListener('click', () => updateQuantity(1));
            if (quantityInput) quantityInput.addEventListener('change', validateQuantity);
            if (addToCartDetail) addToCartDetail.addEventListener('click', addToCartFromModal);

            // Footer category links
            document.querySelectorAll('.footer-links a[data-category]').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const category = this.getAttribute('data-category');
                    filterByCategory(category);
                });
            });

            // Service links
            document.querySelectorAll('.service-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const serviceType = this.getAttribute('data-service');
                    showServiceModal(serviceType);
                });
            });
        }

        // Attach event listeners to product cards
        function attachProductCardListeners() {
            document.querySelectorAll('.product-card').forEach(card => {
                card.addEventListener('click', function(e) {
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

            document.querySelectorAll('.view-details').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const card = this.closest('.product-card');
                    const productData = {
                        id: card.dataset.id,
                        item_name: card.dataset.name,
                        price: parseFloat(card.dataset.price),
                        originalPrice: parseFloat(card.dataset.originalPrice),
                        discount: parseFloat(card.dataset.discount),
                        description: card.dataset.description,
                        sku: card.dataset.sku,
                        category: card.dataset.category,
                        stock: parseInt(card.dataset.stock),
                        image: card.dataset.image,
                        goldStandard: card.dataset.goldStandard || ''
                    };
                    showProductDetails(productData);
                });
            });
        }

        // Perform search
        function performSearch() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            
            if (searchTerm === '') {
                filteredJewelleryItems = [...allJewelleryItems];
            } else {
                filteredJewelleryItems = allJewelleryItems.filter(item => 
                    item.item_name.toLowerCase().includes(searchTerm) ||
                    (item.category && item.category.toLowerCase().includes(searchTerm)) ||
                    (item.description && item.description.toLowerCase().includes(searchTerm)) ||
                    item.sku.toLowerCase().includes(searchTerm)
                );
            }

            currentPage = 1;
            displayProducts(currentPage);
            setupPagination();
        }

        // Filter by category
        function filterByCategory(category) {
            if (category === 'all') {
                filteredJewelleryItems = [...allJewelleryItems];
            } else {
                filteredJewelleryItems = allJewelleryItems.filter(item => 
                    item.category && item.category.toLowerCase() === category.toLowerCase()
                );
            }

            currentPage = 1;
            displayProducts(currentPage);
            setupPagination();
            
            // Scroll to products section
            const productsSection = document.querySelector('.products-container');
            if (productsSection) {
                productsSection.scrollIntoView({ behavior: 'smooth' });
            }
        }

        // Show product details modal
        function showProductDetails(product) {
            currentProduct = product;
            
            // Update modal content
            document.getElementById('productDetailTitle').textContent = product.item_name;
            document.getElementById('productDetailImage').src = product.image;
            document.getElementById('productDetailName').textContent = product.item_name;
            document.getElementById('productDetailPrice').textContent = `Rs ${product.price.toFixed(2)}`;
            
            const originalPriceElement = document.getElementById('productDetailOriginalPrice');
            if (product.discount > 0) {
                originalPriceElement.textContent = `Rs ${product.originalPrice.toFixed(2)}`;
                document.getElementById('productDetailDiscount').textContent = `${product.discount}% OFF`;
            } else {
                originalPriceElement.textContent = '';
                document.getElementById('productDetailDiscount').textContent = '';
            }
            
            document.getElementById('productDetailDescription').textContent = product.description;
            document.getElementById('productDetailSKU').textContent = product.sku;
            document.getElementById('productDetailCategory').textContent = product.category;
            document.getElementById('productDetailStock').textContent = `${product.stock} available`;
            document.getElementById('productDetailGoldStandard').textContent = product.goldStandard || '18k';
            
            // Update quantity input
            const quantityInput = document.getElementById('quantity');
            quantityInput.value = 1;
            quantityInput.max = product.stock;
            
            // Show modal
            if (productDetailModal) productDetailModal.show();
        }

        // Update quantity in modal
        function updateQuantity(change) {
            if (!currentProduct) return;
            
            const quantityInput = document.getElementById('quantity');
            let newQuantity = parseInt(quantityInput.value) + change;
            if (newQuantity < 1) newQuantity = 1;
            if (newQuantity > currentProduct.stock) newQuantity = currentProduct.stock;
            quantityInput.value = newQuantity;
        }

        // Validate quantity input
        function validateQuantity() {
            if (!currentProduct) return;
            
            const quantityInput = document.getElementById('quantity');
            let newQuantity = parseInt(quantityInput.value);
            if (isNaN(newQuantity) || newQuantity < 1) newQuantity = 1;
            if (newQuantity > currentProduct.stock) newQuantity = currentProduct.stock;
            quantityInput.value = newQuantity;
        }

        // Add to cart from modal
        function addToCartFromModal() {
            if (!currentProduct) return;
            
            const quantityInput = document.getElementById('quantity');
            const quantity = parseInt(quantityInput.value);
            
            addToCart(currentProduct, quantity);
            if (productDetailModal) productDetailModal.hide();
        }

        // Add product to cart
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
                cart.push({
                    ...product,
                    quantity: quantity
                });
            }
            
            updateCartUI();
            showAlert(`${quantity} ${product.item_name} added to cart!`, 'success');
        }

        // Update cart UI
        function updateCartUI() {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            if (cartCount) cartCount.textContent = totalItems;

            const cartItems = document.getElementById('cartItems');
            const emptyCartMessage = document.getElementById('emptyCartMessage');
            const checkoutButton = document.getElementById('checkoutButton');

            if (cart.length === 0) {
                if (emptyCartMessage) emptyCartMessage.style.display = 'block';
                if (cartItems) {
                    cartItems.innerHTML = '';
                    cartItems.appendChild(emptyCartMessage);
                }
                if (checkoutButton) checkoutButton.disabled = true;
            } else {
                if (emptyCartMessage) emptyCartMessage.style.display = 'none';
                
                let subtotal = 0;
                if (cartItems) {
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
                }

                if (document.getElementById('cartSubtotal')) {
                    document.getElementById('cartSubtotal').textContent = `Rs ${subtotal.toFixed(2)}`;
                }
                if (checkoutButton) checkoutButton.disabled = false;
            }
        }

        // Change cart quantity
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

        // Update cart quantity via input
        function updateCartQuantity(productId, value) {
            const item = cart.find(i => i.id === productId);
            if (!item) return;
            
            let newQuantity = parseInt(value);
            if (isNaN(newQuantity) || newQuantity < 1) newQuantity = 1;
            if (newQuantity > item.stock) newQuantity = item.stock;
            
            item.quantity = newQuantity;
            updateCartUI();
        }

        // Remove from cart
        function removeFromCart(productId) {
            cart = cart.filter(i => i.id !== productId);
            updateCartUI();
            showAlert('Item removed from cart.', 'info');
        }

        // Cart sidebar functions
        function openCart() {
            const cartSidebar = document.getElementById('cartSidebar');
            const cartOverlay = document.getElementById('cartOverlay');
            
            if (cartSidebar) cartSidebar.classList.add('open');
            if (cartOverlay) cartOverlay.classList.add('open');
        }
        
        function closeCartSidebar() {
            const cartSidebar = document.getElementById('cartSidebar');
            const cartOverlay = document.getElementById('cartOverlay');
            
            if (cartSidebar) cartSidebar.classList.remove('open');
            if (cartOverlay) cartOverlay.classList.remove('open');
        }

        // Proceed to checkout
        function proceedToCheckout() {
            if (cart.length === 0) {
                showAlert('Your cart is empty!', 'warning');
                return;
            }

            // Update order summary
            updateOrderSummary();
            
            // Show payment modal
            if (paymentModal) paymentModal.show();
        }

        // Update order summary in payment modal
        function updateOrderSummary() {
            const orderSummary = document.getElementById('orderSummary');
            const paymentTotal = document.getElementById('paymentTotal');
            
            if (!orderSummary) return;
            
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
            
            if (paymentTotal) paymentTotal.textContent = `Rs ${total.toFixed(2)}`;
        }

        // Customer authentication functions
        function handleUserButton() {
            if (currentCustomer) {
                showOrdersModal();
            } else {
                if (loginModal) loginModal.show();
            }
        }

        function checkCustomerLogin() {
            const savedCustomer = localStorage.getItem('currentCustomer');
            if (savedCustomer) {
                try {
                    currentCustomer = JSON.parse(savedCustomer);
                    updateNavForLoggedInUser();
                } catch (e) {
                    console.error('Error parsing customer data:', e);
                    localStorage.removeItem('currentCustomer');
                }
            }
        }

        function updateNavForLoggedInUser() {
            const customerWelcome = document.getElementById('customerWelcome');
            const customerName = document.getElementById('customerName');
            const logoutItem = document.getElementById('logoutItem');
            
            if (currentCustomer) {
                if (customerWelcome) customerWelcome.style.display = 'block';
                if (customerName) customerName.textContent = currentCustomer.firstName;
                if (logoutItem) logoutItem.style.display = 'block';
            } else {
                if (customerWelcome) customerWelcome.style.display = 'none';
                if (logoutItem) logoutItem.style.display = 'none';
            }
        }

        function showRegisterForm() {
            if (loginModal) loginModal.hide();
            if (registerModal) registerModal.show();
        }

        function showLoginForm() {
            if (registerModal) registerModal.hide();
            if (loginModal) loginModal.show();
        }

        function handleLogin(e) {
            e.preventDefault();
            
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            if (!email || !password) {
                showAlert('Please enter both email and password', 'warning');
                return;
            }
            
            // Get customers from localStorage
            const customers = JSON.parse(localStorage.getItem('customers') || '[]');
            const customer = customers.find(c => c.email === email && c.password === password);
            
            if (customer) {
                currentCustomer = customer;
                localStorage.setItem('currentCustomer', JSON.stringify(currentCustomer));
                updateNavForLoggedInUser();
                if (loginModal) loginModal.hide();
                showAlert(`Welcome back, ${customer.firstName}!`, 'success');
                
                setTimeout(() => {
                    showOrdersModal();
                }, 1000);
            } else {
                showAlert('Invalid email or password', 'danger');
            }
        }

        function handleRegistration(e) {
            e.preventDefault();
            
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const email = document.getElementById('registerEmail').value;
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const phone = document.getElementById('phone').value;
            
            if (!firstName || !lastName || !email || !password) {
                showAlert('Please fill in all required fields', 'warning');
                return;
            }
            
            if (password !== confirmPassword) {
                showAlert('Passwords do not match', 'warning');
                return;
            }
            
            const customers = JSON.parse(localStorage.getItem('customers') || '[]');
            const existingCustomer = customers.find(c => c.email === email);
            
            if (existingCustomer) {
                showAlert('An account with this email already exists', 'warning');
                return;
            }
            
            const newCustomer = {
                id: 'cust_' + Date.now(),
                firstName,
                lastName,
                email,
                password,
                phone,
                createdAt: new Date().toISOString()
            };
            
            customers.push(newCustomer);
            localStorage.setItem('customers', JSON.stringify(customers));
            
            currentCustomer = newCustomer;
            localStorage.setItem('currentCustomer', JSON.stringify(currentCustomer));
            updateNavForLoggedInUser();
            
            if (registerModal) registerModal.hide();
            showAlert(`Account created successfully! Welcome, ${firstName}!`, 'success');
            
            setTimeout(() => {
                showOrdersModal();
            }, 1000);
        }

        function showOrdersModal() {
            const ordersModalElement = document.getElementById('ordersModal');
            if (!ordersModalElement) return;
            
            const ordersModal = new bootstrap.Modal(ordersModalElement);
            const ordersList = document.getElementById('ordersList');
            
            if (!ordersList) return;
            
            const allOrders = JSON.parse(localStorage.getItem('orders') || '[]');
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

        function logoutCustomer() {
            currentCustomer = null;
            localStorage.removeItem('currentCustomer');
            updateNavForLoggedInUser();
            showAlert('You have been logged out', 'info');
        }

        // Alert function
        function showAlert(message, type = 'info') {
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
            
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 4000);
        }

        // Service modal functionality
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

            const existingModal = document.getElementById('serviceModal');
            if (existingModal) {
                existingModal.remove();
            }

            document.body.insertAdjacentHTML('beforeend', modalHtml);

            const serviceModal = new bootstrap.Modal(document.getElementById('serviceModal'));
            serviceModal.show();
        }

        function scheduleConsultation(serviceType) {
            showAlert(`Consultation request received for ${serviceType.replace('-', ' ')}! We'll contact you within 24 hours.`, 'success');
            
            const serviceModal = bootstrap.Modal.getInstance(document.getElementById('serviceModal'));
            if (serviceModal) {
                serviceModal.hide();
            }
        }

        // Payment functions (simplified for demo)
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

        function generateOrderId() {
            return 'LG' + Date.now().toString().slice(-8);
        }

        function completeOrder(paymentMethod, transactionId) {
            const orderData = {
                items: cart,
                total: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0),
                paymentMethod: paymentMethod,
                transactionId: transactionId,
                orderId: generateOrderId(),
                timestamp: new Date().toISOString(),
                customerId: currentCustomer ? currentCustomer.id : null
            };

            let orders = JSON.parse(localStorage.getItem('orders') || '[]');
            orders.push(orderData);
            localStorage.setItem('orders', JSON.stringify(orders));

            cart = [];
            updateCartUI();
            if (paymentModal) paymentModal.hide();
            closeCartSidebar();

            setTimeout(() => {
                showAlert(`Order placed successfully! Your order ID is ${orderData.orderId}`, 'success');
            }, 500);
        }
    </script>
</body>
</html>