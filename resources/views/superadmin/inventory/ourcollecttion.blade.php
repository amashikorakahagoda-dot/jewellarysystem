<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Collection - Luxury Gems</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #f1c40f;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #000;
            color: #fff;
            font-family: 'Georgia', serif;
            overflow-x: hidden;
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

    

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #f1c40f;
            color: #000;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }

        .input-group .form-control {
            background-color: #1a1a1a;
            border: 1px solid #333;
            color: #fff;
        }

        .input-group .btn-outline-warning {
            border-color: #f1c40f;
            color: #f1c40f;
        }

        .input-group .btn-outline-warning:hover {
            background-color: #f1c40f;
            color: #000;
        }

        /* Animations - Only for content, not navbar */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes rotateDiamond {
            from {
                transform: rotate(45deg);
            }
            to {
                transform: rotate(405deg);
            }
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Hero Section */
        .hero-section {
            text-align: center;
            padding: 60px 20px 40px;
            animation: fadeIn 1s ease;
        }

        .hero-section h1 {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 30px;
            font-family: 'Georgia', serif;
            animation: fadeInDown 1s ease 0.2s both;
            background: linear-gradient(90deg, #fff, #f1c40f, #fff);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInDown 1s ease 0.2s both, shimmer 3s linear infinite;
        }

        .hero-section p {
            font-size: 16px;
            line-height: 1.8;
            max-width: 900px;
            margin: 0 auto;
            color: #ddd;
            animation: fadeInUp 1s ease 0.4s both;
        }

        /* Collection Cards */
        .collection-card {
            background-color: #f5f5f5;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            color: #000;
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.5s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .collection-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .collection-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(241, 196, 15, 0.3);
        }

        .collection-card.reverse {
            flex-direction: row-reverse;
        }

        .collection-image {
            width: 50%;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
        }

        .collection-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.7s ease;
            z-index: 1;
        }

        .collection-card:hover .collection-image::before {
            left: 100%;
        }

        .collection-image img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 15px;
            transition: transform 0.7s ease;
        }

        .collection-card:hover .collection-image img {
            transform: scale(1.1);
        }

        .collection-content {
            width: 50%;
            padding: 0 40px;
        }

        .collection-content h2 {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 20px;
            font-family: 'Georgia', serif;
            position: relative;
            display: inline-block;
        }

        .collection-content h2::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #f1c40f, transparent);
            transition: width 0.5s ease;
        }

        .collection-card:hover .collection-content h2::after {
            width: 100%;
        }

        .collection-content p {
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 10px;
            opacity: 0.9;
            transition: opacity 0.3s ease;
        }

        .collection-card:hover .collection-content p {
            opacity: 1;
        }

        .brand-name {
            font-weight: bold;
            color: #f1c40f;
        }

        .tagline {
            font-style: italic;
            font-weight: bold;
        }

        .btn-click {
            border: 2px solid #000;
            background-color: transparent;
            color: #000;
            padding: 10px 30px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn-click::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background-color: #000;
            transition: left 0.4s ease;
            z-index: -1;
        }

        .btn-click:hover::before {
            left: 0;
        }

        .btn-click:hover {
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        /* Modal Animations */
        .modal.fade .modal-dialog {
            transform: scale(0.8);
            opacity: 0;
            transition: all 0.3s ease;
        }

        .modal.show .modal-dialog {
            transform: scale(1);
            opacity: 1;
        }

        .modal-content {
            background-color: #1a1a2e !important;
            color: #fff;
            border-radius: 20px;
            border: 1px solid #f1c40f;
            box-shadow: 0 20px 60px rgba(241, 196, 15, 0.3);
            animation: scaleIn 0.5s ease;
        }

        .modal-header {
            border-bottom: 1px solid #333;
            background: linear-gradient(135deg, #1a1a2e, #2a2a3e);
        }

        .modal-body img {
            transition: transform 0.3s ease;
        }

        .modal-body img:hover {
            transform: scale(1.05);
        }

        #modalFeatures li {
            animation: fadeInLeft 0.5s ease both;
        }

        #modalFeatures li:nth-child(1) { animation-delay: 0.1s; }
        #modalFeatures li:nth-child(2) { animation-delay: 0.2s; }
        #modalFeatures li:nth-child(3) { animation-delay: 0.3s; }
        #modalFeatures li:nth-child(4) { animation-delay: 0.4s; }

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
            color: #a0a0a0;
            text-decoration: none;
            display: block;
            margin-bottom: 8px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #f1c40f;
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

        /* Social Media Icons */
        .social-icons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .social-icons a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #1a1a1a;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background-color: #f1c40f;
            color: #000;
            transform: translateY(-3px);
        }

        @media (max-width: 768px) {
            .collection-card {
                flex-direction: column !important;
            }

            .collection-image,
            .collection-content {
                width: 100%;
                padding: 20px 0;
            }

            .hero-section h1 {
                font-size: 36px;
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
        <a class="nav-link" href="{{ route('superadmin.inventory.shop') }}"data-category="all" style="color: #fff;">Home</a>
    </li>
   <li class="nav-item">
    <a class="nav-link" href="{{ route('superadmin.inventory.aboutus') }}" style="color: #fff;">About Us</a>
</li>
<li class="nav-item">
    <a class="nav-link active" href="{{ route('superadmin.inventory.ourcollecttion') }}" style="color: #fff;">Our Collection</a>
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
    <section class="hero-section">
        <h1>Our Collection</h1>
        <p>Have a look through our comprehensive collection of finely-crafted jewellery and allow us to beautify you with bold sophistication. Our offerings encompass a wide spectrum of luxurious adornments, letting you discover something truly exquisite.</p>
    </section>

    <!-- Collections -->
    <div class="container" style="margin-top: 60px;">
        <!-- Bridal Jewellery Collection -->
        <div class="collection-card" data-animation="slide-in">
            <div class="collection-image">
                <img src="{{ asset('images/ourcollection bridal.png') }}" alt="Bridal Jewellery">
            </div>
            <div class="collection-content">
                <h2>Bridal Jewellery Collection</h2>
                <p><span class="brand-name">Navantatre'</span> Bridal Jewellery Wear</p>
                <p>Every bride is beautiful and <span class="tagline">"Wear them with Pride</span></p>
                <button class="btn-click">Click here</button>
            </div>
        </div>

        <!-- Diamond Collection -->
        <div class="collection-card reverse" data-animation="slide-in">
            <div class="collection-image">
                <img src="{{ asset('images/diamond collection.jpg') }}" alt="Diamond Collection">
            </div>
            <div class="collection-content">
                <h2>Diamond Collection</h2>
                <p>A paragon means someone or something that is admirable or excellent. Dream Big, Sparkle More, and Shine Bright like a Diamond.</p>
                <button class="btn-click">Click here</button>
            </div>
        </div>

        <!-- Workwear Collection -->
        <div class="collection-card" data-animation="slide-in">
            <div class="collection-image">
                <img src="{{ asset('images/ourworkcollection.jpg') }}" alt="Workwear Collection">
            </div>
            <div class="collection-content">
                <h2>Workwear Collection</h2>
                <p><span class="tagline">Adding elegance to your personality.</span> <span class="brand-name">"Opera"</span> work wear collection</p>
                <button class="btn-click">Click here</button>
            </div>
        </div>

        <!-- Men's Jewellery Collection -->
        <div class="collection-card reverse" data-animation="slide-in">
            <div class="collection-image">
                <img src="{{ asset('images/menscollection.jpg') }}" alt="Men's Jewellery">
            </div>
            <div class="collection-content">
                <h2>Men's Jewellery Collection</h2>
                <p>Style reflects your attitude and your personality. <span class="brand-name">PERSONA</span> exquisite jewellery for men.</p>
                <button class="btn-click">Click here</button>
            </div>
        </div>

        <!-- Color Stone Jewellery Collection -->
        <div class="collection-card" data-animation="slide-in">
            <div class="collection-image">
                <img src="{{ asset('images/colorstone.png') }}" alt="Color Stone Jewellery">
            </div>
            <div class="collection-content">
                <h2>Color stone Jewellery Collection</h2>
                <p>Enhance Your Inner Beauty!</p>
                <p>Serendib Exclusive Sapphire and Color Stone Jewellery Collection.</p>
                <button class="btn-click">Click here</button>
            </div>
        </div>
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

    <!-- Modal for Collection Details -->
    <div class="modal fade" id="collectionModal" tabindex="-1" aria-labelledby="collectionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="collectionModalLabel" style="font-size: 28px; font-weight: bold;"></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 30px;">
                    <div class="row">
                        <div class="col-md-6">
                            <img id="modalImage" src="" alt="" class="img-fluid" style="border-radius: 15px; width: 100%; height: 300px; object-fit: cover;">
                        </div>
                        <div class="col-md-6">
                            <h4 id="modalBrand" style="color: #f1c40f; margin-bottom: 15px;"></h4>
                            <p id="modalDescription" style="line-height: 1.8; margin-bottom: 20px;"></p>
                            <div id="modalFeatures" style="margin-bottom: 20px;"></div>
                            <div id="modalPrice" style="font-size: 24px; font-weight: bold; color: #f1c40f; margin-bottom: 20px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        // Observe collection cards
        document.querySelectorAll('.collection-card').forEach(card => {
            observer.observe(card);
        });

        // Collection data
        const collections = {
            bridal: {
                title: "Bridal Jewellery Collection",
                brand: "Navantatre'",
                description: "Every bride is beautiful and deserves to wear jewellery with pride. Our bridal collection features exquisite pieces designed to make your special day unforgettable.",
                image: "{{ asset('images/ourcollection bridal.png') }}",
                features: [
                    "Handcrafted with premium materials",
                    "Traditional and contemporary designs",
                    "Customization available",
                    "Matching sets for complete bridal look"
                ],
                priceRange: "Starting from Rs.22,000"
            },
            diamond: {
                title: "Diamond Collection",
                brand: "Luxury Gems Premium",
                description: "A paragon means someone or something that is admirable or excellent. Dream Big, Sparkle More, and Shine Bright like a Diamond. Our diamond collection showcases the finest cuts and clarity.",
                image: "{{ asset('images/diamond collection.jpg') }}",
                features: [
                    "GIA certified diamonds",
                    "Ethically sourced stones",
                    "Lifetime warranty",
                    "Expert craftsmanship"
                ],
                priceRange: "Starting from Rs.30,000"
            },
            workwear: {
                title: "Workwear Collection",
                brand: "Opera",
                description: "Adding elegance to your personality. Our Opera work wear collection combines sophistication with versatility, perfect for the modern professional woman.",
                image: "{{ asset('images/ourworkcollection.jpg') }}",
                features: [
                    "Subtle and elegant designs",
                    "Perfect for office and casual wear",
                    "Lightweight and comfortable",
                    "Versatile styling options"
                ],
                priceRange: "Starting from Rs.4,500"
            },
            mens: {
                title: "Men's Jewellery Collection",
                brand: "PERSONA",
                description: "Style reflects your attitude and your personality. PERSONA exquisite jewellery for men brings together contemporary design and masculine elegance.",
                image: "{{ asset('images/menscollection.jpg') }}",
                features: [
                    "Bold and masculine designs",
                    "Premium metals and stones",
                    "Statement pieces for every occasion",
                    "Durable and long-lasting"
                ],
                priceRange: "Starting from Rs.3,000"
            },
            colorstone: {
                title: "Color Stone Jewellery Collection",
                brand: "Serendib Exclusive",
                description: "Enhance Your Inner Beauty! Serendib Exclusive Sapphire and Color Stone Jewellery Collection features vibrant gemstones that tell your unique story.",
                image: "{{ asset('images/colorstone.png') }}",
                features: [
                    "Rare sapphires and colored gems",
                    "Unique and exclusive designs",
                    "Certified gemstones",
                    "Custom color combinations available"
                ],
                priceRange: "Starting from Rs.35,000"
            }
        };

        // Function to show collection details
        function showCollectionDetails(collectionType) {
            const collection = collections[collectionType];
            
            // Update modal content
            document.getElementById('collectionModalLabel').textContent = collection.title;
            document.getElementById('modalBrand').textContent = collection.brand;
            document.getElementById('modalDescription').textContent = collection.description;
            document.getElementById('modalImage').src = collection.image;
            document.getElementById('modalImage').alt = collection.title;
            document.getElementById('modalPrice').textContent = collection.priceRange;
            
            // Update features list
            let featuresHTML = '<ul style="list-style: none; padding: 0;">';
            collection.features.forEach(feature => {
                featuresHTML += `<li style="margin-bottom: 10px;"><i class="fas fa-check-circle" style="color: #f1c40f; margin-right: 10px;"></i>${feature}</li>`;
            });
            featuresHTML += '</ul>';
            document.getElementById('modalFeatures').innerHTML = featuresHTML;
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('collectionModal'));
            modal.show();
        }

        // Add event listeners to all "Click here" buttons
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.btn-click');
            const collectionTypes = ['bridal', 'diamond', 'workwear', 'mens', 'colorstone'];
            
            buttons.forEach((button, index) => {
                button.addEventListener('click', function() {
                    showCollectionDetails(collectionTypes[index]);
                });
            });
        });

        // Smooth scroll for links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>