<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Menu Toggle Fix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Professional Hero Slider Styles */
        .hero-slider {
            position: relative;
            height: 70vh;
            overflow: hidden;
            background: linear-gradient(135deg, #53C0CA, #53C0CA);
        }

        .carousel-item {
            height: 70vh;
            position: relative;
        }

        .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform 0.6s ease;
        }

        .carousel-item.active img {
            transform: scale(1.05);
        }

        /* CTA Button Styling */
        .cta-container {
            position: absolute;
            bottom: 80px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            text-align: center;
        }

        .cta-button {
            background: linear-gradient(45deg, #53C0CA, #53C0CA);
            border: none;
            padding: 18px 45px;
            border-radius: 50px;
            color: white;
            font-size: 18px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px #53C0CA;
            position: relative;
            overflow: hidden;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button:hover {
            background: linear-gradient(45deg, #53C0CA, #53C0CA);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255, 107, 107, 0.4);
            color: white;
            text-decoration: none;
        }

        /* Custom Mobile Menu Toggle Styles */
        .custom-navbar-toggler {
            border: none;
            background: transparent;
            padding: 8px 12px;
            position: relative;
            z-index: 1001;
        }

        .custom-navbar-toggler:focus {
            outline: none;
            box-shadow: none;
        }

        /* Hamburger Menu Animation */
        .hamburger {
            display: flex;
            flex-direction: column;
            width: 25px;
            height: 20px;
            cursor: pointer;
            position: relative;
        }

        .hamburger span {
            display: block;
            height: 3px;
            width: 100%;
            background-color: #333;
            margin-bottom: 4px;
            transition: all 0.3s ease;
            transform-origin: center;
        }

        .hamburger span:last-child {
            margin-bottom: 0;
        }

        /* Hamburger Animation when Active */
        .hamburger.active span:first-child {
            transform: rotate(45deg) translate(6px, 6px);
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
            transform: scale(0);
        }

        .hamburger.active span:last-child {
            transform: rotate(-45deg) translate(6px, -6px);
        }

        /* Custom Mobile Menu Styles */
        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: rgba(0, 0, 0, 0.8);
            z-index: 998;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .mobile-menu-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .mobile-menu {
            position: fixed;
            top: 0;
            right: -100%;
            width: 300px;
            max-width: 80vw;
            height: 100vh;
            background: white;
            z-index: 999;
            transition: right 0.3s ease;
            overflow-y: auto;
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
        }

        .mobile-menu.show {
            right: 0;
        }

        .mobile-menu-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .mobile-menu-close {
            background: none;
            border: none;
            font-size: 24px;
            color: #666;
            cursor: pointer;
            margin-left: auto;
        }

        .mobile-menu-body {
            padding: 20px 0;
        }

        .mobile-nav-item {
            display: block;
            padding: 15px 20px;
            color: #333;
            text-decoration: none;
            border-bottom: 1px solid #f5f5f5;
            transition: all 0.3s ease;
        }

        .mobile-nav-item:hover {
            background: #f8f9fa;
            color: #53C0CA;
            text-decoration: none;
        }

        .mobile-nav-item.active {
            background: #53C0CA;
            color: white;
        }

        .mobile-dropdown {
            position: relative;
        }

        .mobile-dropdown-toggle {
            display: flex;
            justify-content: between;
            align-items: center;
            width: 100%;
        }

        .mobile-dropdown-toggle::after {
            content: '\f107';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            margin-left: auto;
            transition: transform 0.3s ease;
        }

        .mobile-dropdown.active .mobile-dropdown-toggle::after {
            transform: rotate(180deg);
        }

        .mobile-dropdown-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: #f8f9fa;
        }

        .mobile-dropdown.active .mobile-dropdown-menu {
            max-height: 200px;
        }

        .mobile-dropdown-item {
            display: block;
            padding: 12px 30px;
            color: #666;
            text-decoration: none;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .mobile-dropdown-item:hover {
            background: white;
            color: #53C0CA;
            text-decoration: none;
        }

        .consultation-cta-mobile {
            background: #53C0CA;
            color: white !important;
            margin: 10px 20px;
            padding: 15px 20px;
            border-radius: 25px;
            text-align: center;
            font-weight: 600;
        }

        .consultation-cta-mobile:hover {
            background: #45a8b5;
            color: white !important;
        }

        /* Navbar Styles */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            background: white;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.15);
        }

        .navbar-brand img {
            height: 40px;
        }

        .nav-link {
            color: #333 !important;
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #53C0CA !important;
        }

        .consultation-cta-btn {
            background: #53C0CA;
            color: white !important;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .consultation-cta-btn:hover {
            background: #45a8b5;
            color: white !important;
            transform: translateY(-2px);
        }

        .login-btn {
            border: 2px solid #53C0CA;
            color: #53C0CA !important;
            padding: 8px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .login-btn:hover {
            background: #53C0CA;
            color: white !important;
        }

        /* Custom Carousel Controls */
        .carousel-control-prev,
        .carousel-control-next {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .carousel-control-prev {
            left: 30px;
        }

        .carousel-control-next {
            right: 30px;
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.4);
        }

        /* Custom Indicators */
        .carousel-indicators {
            bottom: 30px;
        }

        .carousel-indicators [data-bs-target] {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            border: 2px solid rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
        }

        .carousel-indicators .active {
            background: white;
            transform: scale(1.2);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-slider {
                height: 50vh;
            }

            .carousel-item {
                height: 50vh;
            }

            .cta-container {
                bottom: 40px;
            }

            .cta-button {
                padding: 15px 35px;
                font-size: 16px;
            }

            .carousel-control-prev,
            .carousel-control-next {
                width: 45px;
                height: 45px;
            }

            .carousel-control-prev {
                left: 15px;
            }

            .carousel-control-next {
                right: 15px;
            }

            /* Hide desktop menu items on mobile */
            .navbar-nav:not(.mobile-menu-nav) {
                display: none !important;
            }
        }

        @media (max-width: 480px) {
            .hero-slider {
                height: 50vh;
            }

            .carousel-item {
                height: 50vh;
            }

            .cta-container {
                bottom: 20px;
            }

            .cta-button {
                padding: 12px 28px;
                font-size: 14px;
            }

            .carousel-indicators {
                bottom: 10px;
            }

            .mobile-menu {
                width: 280px;
            }
        }

        /* Hide mobile menu on desktop */
        @media (min-width: 769px) {
            .custom-navbar-toggler,
            .mobile-menu-overlay,
            .mobile-menu {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="hero-wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
            <div class="container">
                <a class="navbar-brand" href="/">
                    <img class="logo" src="/assets/images/avatars/weightloss-loss-logo.png" alt="Weight Loss Logo">
                </a>

                <!-- Custom Mobile Menu Toggle Button -->
                <button class="custom-navbar-toggler d-lg-none" type="button" id="mobileMenuToggle">
                    <div class="hamburger" id="hamburgerIcon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </button>

                <!-- Desktop Menu -->
                <div class="collapse navbar-collapse d-none d-lg-flex" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="/">Home</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Treatments
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/mounjaro">Treatment Backed by Clinical Trials (16–22% Weight Loss)</a></li>
                                <li><a class="dropdown-item" href="/mounjaro">Treatment Backed by Clinical Trials (10–15% Weight Loss)</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/about-us">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="consultation-cta-btn" href="/consultation">
                                <i class="fas fa-calendar-check me-2"></i>Start Consultation
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#bmi-section">Check Your BMI</a>
                        </li>
                    </ul>

                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link login-btn" href="/login">Login</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Mobile Menu Overlay -->
        <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobileMenu">
            <div class="mobile-menu-header">
                <img src="/assets/images/avatars/weightloss-loss-logo.png" alt="Weight Loss Logo" height="30">
                <button class="mobile-menu-close" id="mobileMenuClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="mobile-menu-body">
                <a href="/" class="mobile-nav-item active">
                    <i class="fas fa-home me-2"></i>Home
                </a>

                <div class="mobile-dropdown" id="treatmentsDropdown">
                    <a href="#" class="mobile-nav-item mobile-dropdown-toggle">
                        <span><i class="fas fa-syringe me-2"></i>Treatments</span>
                    </a>
                    <div class="mobile-dropdown-menu">
                        <a href="/mounjaro" class="mobile-dropdown-item">
                            Treatment Backed by Clinical Trials (16–22% Weight Loss)
                        </a>
                        <a href="/mounjaro" class="mobile-dropdown-item">
                            Treatment Backed by Clinical Trials (10–15% Weight Loss)
                        </a>
                    </div>
                </div>

                <a href="/about-us" class="mobile-nav-item">
                    <i class="fas fa-info-circle me-2"></i>About Us
                </a>

                <a href="/consultation" class="mobile-nav-item consultation-cta-mobile">
                    <i class="fas fa-calendar-check me-2"></i>Start Consultation
                </a>

                <a href="#bmi-section" class="mobile-nav-item">
                    <i class="fas fa-calculator me-2"></i>Check Your BMI
                </a>

                <a href="/login" class="mobile-nav-item">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </a>
            </div>
        </div>

        <!-- Professional Hero Slider Section -->
        <section class="hero-slider">
            <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
                <!-- Carousel Indicators -->
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
                </div>

                <!-- Carousel Items -->
                <div class="carousel-inner">
                    <!-- Slide 1 -->
                    <div class="carousel-item active">
                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Weight Loss Banner" class="d-block">
                    </div>
                    <!-- Slide 2 -->
                    <div class="carousel-item">
                        <img src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80" alt="Health Professional" class="d-block">
                    </div>
                    <!-- Slide 3 -->
                    <div class="carousel-item">
                        <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Medical Consultation" class="d-block">
                    </div>
                    <!-- Slide 4 -->
                    <div class="carousel-item">
                        <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2020&q=80" alt="Healthy Lifestyle" class="d-block">
                    </div>
                </div>

                <!-- Carousel Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Next</span>
                </button>

                <!-- Call to Action Button -->
                <div class="cta-container">
                    <a href="/consultation" class="cta-button">
                        <i class="fas fa-rocket me-2"></i>
                        Start Your Transformation
                    </a>
                </div>
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile Menu Toggle Functionality
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
            const mobileMenuClose = document.getElementById('mobileMenuClose');
            const hamburgerIcon = document.getElementById('hamburgerIcon');

            // Function to open mobile menu
            function openMobileMenu() {
                mobileMenu.classList.add('show');
                mobileMenuOverlay.classList.add('show');
                hamburgerIcon.classList.add('active');
                document.body.style.overflow = 'hidden'; // Prevent scroll
            }

            // Function to close mobile menu
            function closeMobileMenu() {
                mobileMenu.classList.remove('show');
                mobileMenuOverlay.classList.remove('show');
                hamburgerIcon.classList.remove('active');
                document.body.style.overflow = ''; // Restore scroll
            }

            // Toggle mobile menu
            mobileMenuToggle.addEventListener('click', function(e) {
                e.preventDefault();
                if (mobileMenu.classList.contains('show')) {
                    closeMobileMenu();
                } else {
                    openMobileMenu();
                }
            });

            // Close mobile menu when close button is clicked
            mobileMenuClose.addEventListener('click', closeMobileMenu);

            // Close mobile menu when overlay is clicked
            mobileMenuOverlay.addEventListener('click', closeMobileMenu);

            // Close mobile menu when pressing Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && mobileMenu.classList.contains('show')) {
                    closeMobileMenu();
                }
            });

            // Mobile dropdown functionality
            const treatmentsDropdown = document.getElementById('treatmentsDropdown');
            const dropdownToggle = treatmentsDropdown.querySelector('.mobile-dropdown-toggle');

            dropdownToggle.addEventListener('click', function(e) {
                e.preventDefault();
                treatmentsDropdown.classList.toggle('active');
            });

            // Close mobile menu when a regular link is clicked
            const mobileNavItems = document.querySelectorAll('.mobile-nav-item:not(.mobile-dropdown-toggle)');
            mobileNavItems.forEach(item => {
                item.addEventListener('click', function() {
                    // Don't close if it's the consultation button or dropdown
                    if (!this.classList.contains('consultation-cta-mobile') &&
                        !this.classList.contains('mobile-dropdown-toggle')) {
                        setTimeout(closeMobileMenu, 100); // Small delay for better UX
                    }
                });
            });

            // Initialize carousel with custom options
            const carousel = new bootstrap.Carousel('#heroCarousel', {
                interval: 5000,
                wrap: true,
                touch: true
            });

            // Add touch/swipe support for mobile
            let startX = 0;
            let endX = 0;

            const carouselElement = document.getElementById('heroCarousel');

            carouselElement.addEventListener('touchstart', function(e) {
                startX = e.touches[0].clientX;
            });

            carouselElement.addEventListener('touchend', function(e) {
                endX = e.changedTouches[0].clientX;
                handleSwipe();
            });

            function handleSwipe() {
                const threshold = 50;
                const diff = startX - endX;

                if (Math.abs(diff) > threshold) {
                    if (diff > 0) {
                        carousel.next();
                    } else {
                        carousel.prev();
                    }
                }
            }

            // Navbar scroll effect
            window.addEventListener('scroll', function() {
                const navbar = document.getElementById('mainNav');
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        });
    </script>
</body>
</html>
