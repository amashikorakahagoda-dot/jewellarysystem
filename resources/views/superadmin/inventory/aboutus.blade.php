<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Luxury Gems</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Montserrat', sans-serif;
            background-color: #000;
            color: #fff;
            line-height: 1.6;
            overflow-x: hidden;
        }
        h1, h2, h3, .logo {
            font-family: 'Playfair Display', serif;
        }
        .header {
            background-color: #000;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #333;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: background-color 0.3s ease;
        }
        .header.scrolled {
            background-color: rgba(0, 0, 0, 0.95);
        }
        .logo {
            font-size: 24px;
            font-weight: 700;
            color: #ffd700;
        }
        .nav {
            display: flex;
            gap: 20px;
        }
        .nav a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            transition: color 0.3s ease;
        }
        .nav a:hover {
            color: #ffd700;
        }
        .nav .icons {
            display: flex;
            gap: 10px;
            color: #ffd700;
        }
        .nav .icons span:hover {
            transform: scale(1.1);
            transition: transform 0.2s ease;
        }
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            padding-top: 80px; /* Account for fixed header */
        }
        .about-section {
            display: flex;
            gap: 40px;
            margin-bottom: 40px;
            opacity: 0;
            animation: fadeInUp 1s ease forwards;
        }
        .about-text {
            flex: 1;
            font-size: 22px;
        }
        .about-text h1 {
            font-size: 48px;
            margin-bottom: 20px;
            color: #f6f5f3ff;
        }
        .about-image {
            flex: 1;
            height: 600px;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }
        .about-image:hover {
            transform: scale(1.02);
        }
        .about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
        }
        .story-section {
            background-color: #000;
            padding: 40px;
            text-align: center;
            margin-bottom: 40px;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
            position: relative;
            background-image: url('{{ asset('images/crafting.jpg') }}');
            background-size:cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 500px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .story-section.animate {
            opacity: 1;
            transform: translateY(0);
        }
        
        .story-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1;
        }
        
        .story-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
        }
        
        .story-title {
            text-align: center;
            font-size: 48px;
            margin-bottom: 50px;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
        }
        
        .story-text {
            font-size: 22px;
            color: #fff;
            text-align: justify;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
            line-height: 1.8;
        }
        .heritage-section {
            background-color: #000;
            padding: 40px;
            text-align: center;
            margin-bottom: 40px;
            opacity: 0;
            animation: fadeInUp 1s ease 0.4s forwards;
        }
        .heritage-title {
            font-size: 48px;
            margin-bottom: 20px;
            color: #fff;
        }
        .heritage-text {
            font-size: 22px;
            max-width: 800px;
            margin: 0 auto 40px;
        }
        .values-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        .value-item {
            text-align: center;
            opacity: 0;
            animation: fadeIn 0.8s ease forwards;
        }
        .value-item:nth-child(1) { animation-delay: 0.5s; }
        .value-item:nth-child(2) { animation-delay: 0.6s; }
        .value-item:nth-child(3) { animation-delay: 0.7s; }
        .value-image {
            height: 400px;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }
        .value-image:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(255, 215, 0, 0.2);
        }
        .value-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .value-title {
            font-size: 22px;
            margin-bottom: 10px;
            color: #f7f6f2ff;
        }
        .leadership-section {
            background-color: #000;
            padding: 40px;
            text-align: center;
            margin-bottom: 40px;
            opacity: 0;
            animation: fadeInUp 1s ease 0.6s forwards;
        }
        .leadership-title {
            font-size: 48px;
            margin-bottom: 40px;
            color: #fff;
        }
        .leadership-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .leader {
            text-align: center;
            opacity: 0;
            animation: fadeIn 0.8s ease forwards;
        }
        .leader:nth-child(1) { animation-delay: 0.8s; }
        .leader:nth-child(2) { animation-delay: 0.9s; }
        .leader:nth-child(3) { animation-delay: 1s; }
        .leader:nth-child(4) { animation-delay: 1.1s; }
        .leader-image {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            margin: 0 auto 10px;
            overflow: hidden;
            transition: transform 0.3s ease, border 0.3s ease;
            border: 2px solid transparent;
        }
        .leader:hover .leader-image {
            transform: scale(1.1);
            border-color: #ffd700;
        }
        .leader-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .leader-name {
            font-size: 16px;
            margin-bottom: 5px;
        }
        .leader-title {
            font-size: 14px;
            color: #ccc;
        }
        .footer {
            background-color: #001f3f;
            padding: 20px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 20px;
            text-align: left;
            opacity: 0;
            animation: fadeInUp 1s ease 0.8s forwards;
        }
        .footer-section h4 {
            margin-bottom: 10px;
            color: #ffd700;
        }
        .footer-section ul {
            list-style: none;
            padding: 0;
        }
        .footer-section li {
            margin-bottom: 5px;
            transition: color 0.3s ease;
        }
        .footer-section li:hover {
            color: #ffd700;
        }
        .social-icons {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .social-icons img {
            width: 20px;
            height: 20px;
            transition: transform 0.2s ease;
        }
        .social-icons img:hover {
            transform: scale(1.2);
        }
        .copyright {
            grid-column: 1 / -1;
            text-align: center;
            margin-top: 20px;
            color: #ccc;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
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

        /* Scroll animations trigger */
        .scroll-trigger {
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .scroll-trigger.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }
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

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .main-content {
        padding: 10px;
        padding-top: 100px; /* Adjust for mobile navbar */
    }

    .about-section {
        flex-direction: column;
        gap: 20px;
    }

    .about-text h1 {
        font-size: 32px;
        text-align: center;
    }

    .about-text {
        font-size: 16px;
        text-align: center;
    }

    .about-image {
        height: 300px;
        order: -1; /* Image first on mobile */
    }

    .story-section {
        padding: 20px;
        min-height: 400px;
    }

    .story-title {
        font-size: 32px;
    }

    .story-text {
        font-size: 16px;
    }

    .heritage-section,
    .leadership-section {
        padding: 20px;
    }

    .heritage-title,
    .leadership-title {
        font-size: 28px;
    }

    .heritage-text {
        font-size: 16px;
    }

    .values-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .value-image {
        height: 250px;
    }

    .value-title {
        font-size: 18px;
    }

    .leadership-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .leader-image {
        width: 120px;
        height: 120px;
    }

    .leader-name {
        font-size: 16px;
    }

    .leader-title {
        font-size: 14px;
    }

    /* Navbar mobile adjustments */
    .input-group {
        max-width: 200px !important;
    }

    /* Footer mobile */
    .footer-section {
        padding: 20px 0;
    }

    .social-icons {
        justify-content: center;
    }

    .service-link small {
        display: none; /* Hide badges on mobile for space */
    }
}

@media (max-width: 576px) {
    .leadership-grid {
        grid-template-columns: 1fr;
    }

    .story-section {
        min-height: 350px;
    }

    .about-text h1 {
        font-size: 28px;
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
        <a class="nav-link" href="{{ route('superadmin.inventory.shop') }}" data-category="all" style="color: #fff;">Home</a>
    </li>
   <li class="nav-item">
    <a class="nav-link active" href="{{ route('superadmin.inventory.aboutus') }}" style="color: #fff;">About Us</a>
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

    <main class="main-content">
        <section class="about-section scroll-trigger">
            <div class="about-text">
                <h1>About Us</h1>
                <p>At JewelAura, we believe that every piece of jewelry tells a story of elegance, love, and timeless beauty. Our collection is carefully crafted to offer a wide range of necklaces, rings, earrings, and bracelets that suit every occasion. Whether you're searching for a meaningful gift, a symbol of commitment, or a statement piece to elevate your style, our jewelry is designed to shine with unmatched quality and craftsmanship. With a commitment to authenticity, affordability, and customer satisfaction, JewelAura is more than just a shop—it's a destination where your moments become everlasting treasures.</p>
            </div>
            <div class="about-image">
                <img src="{{ asset('images/shop.jpg') }}" alt="Modern jewelry store with displays and seating">
            </div>
        </section>
     <h2 class="story-title">Our Story</h2>
    <section class="story-section scroll-trigger" id="our-story-section">
        <div class="story-content">
            <p class="story-text">Founded with a passion for timeless beauty and fine craftsmanship, JewelAura began as a small dream to create jewelry that celebrates life's most precious moments. From humble beginnings, we have grown into a trusted destination for those who seek elegant, quality, and meaningful pieces we wear. Each design is inspired by love, culture, and artistry, blending tradition with modern trends to create jewelry that is both classic and contemporary. At JewelAura, our story is built on trust, creativity, and a promise to make every piece feel truly special.</p>
        </div>
    </section>

        <section class="heritage-section scroll-trigger">
            <h2 class="heritage-title">Our Heritage</h2>
            <p class="heritage-text">At JewelAura, our heritage is built on a deep respect for tradition and innovation. Every piece we create is a reflection of our dedication to design, where timeless elegance meets modern trends to bring unique styles to life. We believe true beauty lies in the details to ensure perfection in quality. Our legacy of craftsmanship is the finest materials and carried forward by skilled artisans whose hands bring passion and precision into every creation. With each jewel, we honor the past while shaping treasures for generations to come.</p>
            <div class="values-grid">
                <div class="value-item">
                    <div class="value-image">
                        <img src="{{ asset('images/earrings1.jpg') }}" alt="Earrings with diamonds">
                    </div>
                    <h3 class="value-title">Uncompromising <br>Quality</h3>
                </div>
                <div class="value-item">
                    <div class="value-image">
                        <img src="{{ asset('images/necklace-red.jpg') }}" alt="Necklace in red tones">
                    </div>
                    <h3 class="value-title">Masterful <br>Craftsmanship</h3>
                </div>
                <div class="value-item">
                    <div class="value-image">
                        <img src="{{ asset('images/modern-necklace.jpg') }}" alt="Modern necklace design">
                    </div>
                    <h3 class="value-title">Timeless Design</h3>
                </div>
            </div>
        </section>

        <section class="leadership-section scroll-trigger">
            <h2 class="leadership-title">Our Leadership</h2>
            <div class="leadership-grid">
                <div class="leader">
                    <div class="leader-image">
                        <img src="{{ asset('images/leader1.jpg') }}" alt="Cameron Williamson">
                    </div>
                    <div class="leader-name">Cameron Williamson</div>
                    <div class="leader-title">Director</div>
                </div>
                <div class="leader">
                    <div class="leader-image">
                        <img src="{{ asset('images/leader2.jpg') }}" alt="Cameron Williamson">
                    </div>
                    <div class="leader-name">Emily Carter</div>
                    <div class="leader-title">Chief Designer</div>
                </div>
                <div class="leader">
                    <div class="leader-image">
                        <img src="{{ asset('images/leader3.jpg') }}" alt="Cameron Williamson">
                    </div>
                    <div class="leader-name">Sophia Lee</div>
                    <div class="leader-title">Marketing Director</div>
                </div>
                <div class="leader">
                    <div class="leader-image">
                        <img src="{{ asset('images/leader4.jpg') }}" alt="Cameron Williamson">
                    </div>
                    <div class="leader-name">Michael Thorne</div>
                    <div class="leader-title">Operations Manager</div>
                </div>
            </div>
        </section>
    </main>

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
        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('.header');
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-trigger').forEach(el => {
            observer.observe(el);
        });

        // Authentication and Modal Management
        let currentCustomer = null;

        // Modal Instances
        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        const registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
        const ordersModal = new bootstrap.Modal(document.getElementById('ordersModal'));

        // DOM Elements
        const userButton = document.getElementById('userButton');
        const logoutLink = document.getElementById('logoutLink');
        const customerWelcome = document.getElementById('customerWelcome');
        const customerName = document.getElementById('customerName');
        const logoutItem = document.getElementById('logoutItem');

        // Initialize on DOM load
        document.addEventListener('DOMContentLoaded', () => {
            checkCustomerLogin();
            userButton.addEventListener('click', handleUserButton);
            document.getElementById('showRegister').addEventListener('click', showRegisterForm);
            document.getElementById('showLogin').addEventListener('click', showLoginForm);
            document.getElementById('loginForm').addEventListener('submit', handleLogin);
            document.getElementById('registerForm').addEventListener('submit', handleRegistration);
            logoutLink.addEventListener('click', function(e) {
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
                // Show customer welcome and logout
                customerWelcome.style.display = 'block';
                customerName.textContent = currentCustomer.firstName;
                logoutItem.style.display = 'block';
            } else {
                // Hide customer elements
                customerWelcome.style.display = 'none';
                logoutItem.style.display = 'none';
            }
        }

        // Handle user button click
        function handleUserButton() {
            if (currentCustomer) {
                showOrdersModal();
            } else {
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

        // Show Alert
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

         // Animation for Our Story section
        function animateStorySection() {
            const storySection = document.getElementById('our-story-section');
            const sectionPosition = storySection.getBoundingClientRect().top;
            const screenPosition = window.innerHeight / 1.3;
            
            if (sectionPosition < screenPosition) {
                storySection.classList.add('animate');
            }
        }
        
        // Initial check on page load
        window.addEventListener('load', animateStorySection);
        
        // Check on scroll
        window.addEventListener('scroll', animateStorySection);
    </script>
</body>
</html>