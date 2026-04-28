<style>
    .treatment-dropdown-menu {
        min-width: 500px;
        max-width: 700px;
    }

    .treatment-card {
        display: block;
        background: #eaf4ff;
        border: 2px solid #b6e0fe;
        border-radius: 12px;
        margin-bottom: 16px;
        padding: 16px 20px;
        text-decoration: none;
        transition: box-shadow 0.2s;
        box-shadow: 0 2px 8px rgba(80, 180, 255, 0.08);
    }

    .treatment-card:hover {
        box-shadow: 0 4px 16px rgba(80, 180, 255, 0.18);
        background: #d4eaff;
        text-decoration: none !important;
    }

    .treatment-card-title {
        font-weight: bold;
        color: #222;
        font-size: 1rem;
    }

    .treatment-card-subtitle {
        color: #4fc3f7;
        font-size: 0.95rem;
        margin-top: 4px;
    }

    .treatment-info-card {
        background: #f7fbff;
        border: 2px dashed #b6e0fe;
        border-radius: 12px;
        padding: 18px 12px;
        text-align: center;
    }

    .treatment-info-title {
        font-weight: bold;
        font-size: 1.1rem;
        margin-bottom: 8px;
    }

    .treatment-info-logo {
        margin-bottom: 8px;
    }

    .treatment-info-chart {
        margin-top: 8px;
    }

    .icon {
        font-size: 40px;
    }

    /* === Mobile Menu Styles (Only shows on mobile) === */
    @media (max-width: 991.98px) {

        /* Hide the default Bootstrap mobile menu */
        .navbar-collapse {
            display: none !important;
        }

        /* Custom Mobile Menu Toggle Button */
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

        /* Hamburger Icon */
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

        /* Mobile Menu Overlay */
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

        /* Mobile Menu Panel */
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
            justify-content: space-between;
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

        /* Mobile Menu Items */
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

        /* Mobile Dropdown */
        .mobile-dropdown {
            position: relative;
        }

        .mobile-dropdown-toggle {
            display: flex;
            justify-content: space-between;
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

        /* Mobile CTA Button */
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
    }

    /* === Desktop Styles (Shows on desktop only) === */
    @media (min-width: 992px) {

        /* Hide mobile menu components on desktop */
        .custom-navbar-toggler,
        .mobile-menu-overlay,
        .mobile-menu {
            display: none !important;
        }
    }

    /* === Your Existing Slider Styles - Kept Exactly As Is === */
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

    /* Dark overlay for better button visibility */
    .carousel-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1;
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

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        width: 24px;
        height: 24px;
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

    /* Responsive Design for Slider Only */
    @media (max-width: 768px) {
        .hero-slider {
            height: 20vh;
        }

        .carousel-item {
            height: 27vh;
        }

        .carousel-item img {
            object-fit: unset;
            width: 100% !important;
            height: 27vh;
            object-fit: ;
            object-position: center;
            margin-left: 0;
        }

        .cta-button {
            font-size: 8px;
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
    }

    @media (max-width: 480px) {
        .hero-slider {
            height: 29vh;
        }

        .carousel-item {
            height: 29vh;
        }

        .cta-container {
            bottom: 6px;
        }

        .cta-button {
            padding: 5px 28px;
            font-size: 14px;
        }

        .carousel-indicators {
            bottom: 10px;
        }

        .mobile-menu {
            width: 280px;
        }
    }

    /* Animation for slide transition */
    .carousel-item {
        transition: transform 0.6s ease-in-out;
    }

    /* === Your Existing Navbar Styles === */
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
</style>

<div class="hero-wrapper">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light" id="mainNav" style="height:15vh !important;">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img class="logo" src="{{ asset('assets/images/avatars/weightloss-loss-logo.png') }}"
                    alt="Weight Loss Logo">
            </a>

            <!-- Custom Mobile Menu Toggle Button (replaces the default Bootstrap toggle) -->
            <button class="custom-navbar-toggler d-lg-none" type="button" id="mobileMenuToggle">
                <div class="hamburger" id="hamburgerIcon">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </button>

            <!-- Desktop Menu (remains exactly as you had it) -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav center-menu">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle mobile-ml-12rem {{ request()->is('eligibility_check') ? 'active' : '' }}"
                            href="#" id="navbarDropdownScrolled" role="button" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            Treatments
                        </a>

                        <div class="dropdown-menu  p-3 " aria-labelledby="navbarDropdown"
                            style="width: 800px !important;">
                            <div class="row" style="width: 800px !important; height: 400px !important;">
                                <!-- Left: Treatments List -->
                                <div class="col-7 p-4">
                                    <a class="treatment-card d-flex align-items-center" href="{{ route('Mounjaro') }}">
                                        <!-- Left: Icon -->
                                        <div class="icon-box d-flex align-items-center justify-content-center me-3"
                                            style="background-color: white; width: 60px; height: 60px; border-radius: 10%;">
                                            <i class="fa-solid fa-stethoscope icon"></i>
                                        </div>
                                        <!-- Right: Text Content -->
                                        <div class="treatment-card-content">
                                            <div class="treatment-card-title">Treatment Backed by Clinical Trials
                                            </div>
                                            <div class="treatment-card-subtitle">16–22% Weight Loss</div>
                                        </div>
                                    </a>

                                    <a class="treatment-card d-flex align-items-center" href="{{ route('Mounjaro') }}">
                                        <!-- Left: Icon -->
                                        <div class="icon-box d-flex align-items-center justify-content-center me-3"
                                            style="background-color: white; width: 60px; height: 60px; border-radius: 10%;">
                                            <i class="fa-solid fa-stethoscope icon"></i>
                                        </div>

                                        <!-- Right: Text Content -->
                                        <div class="treatment-card-content">
                                            <div class="treatment-card-title">Treatment Backed by Clinical Trials</div>
                                            <div class="treatment-card-subtitle">10–15% Weight Loss</div>
                                        </div>
                                    </a>
                                </div>
                                <!-- Right: Info Card -->
                                <div class="col-5 p-4">
                                    <div class="treatment-info-card">
                                        <div class="treatment-info-title">20% Average Weight Loss<br>in 12 Months</div>
                                        <img src="{{ asset('assets/images/avatars/weightloss-loss-logo.png') }}"
                                            alt="My Weightloss Centre" class="treatment-info-logo"
                                            style="max-width: 150px;">
                                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/Chart 8.png') }}"
                                            alt="Weight Loss Chart" class="treatment-info-chart"
                                            style="width: 100%; margin-top: 10px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about-us.index') ? 'active' : '' }}"
                            href="{{ route('about-us.index') }}">
                            About Us
                        </a>
                    </li>
                    <li class="nav-item consultation-item">
                        <a class="consultation-cta-btn {{ request()->is('consultation') ? 'active' : '' }}"
                            href="{{ route('consultation.index') }}">
                            <i class="fas fa-calendar-check"></i>
                            Start Consultation
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link   {{ request()->has('bmi') ? 'active' : '' }}" href="#bmi-section">Check
                            Your BMI</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle mobile-ml-12rem {{ request()->is('what-you-pay.index') ? 'active' : '' }}"
                            href="#" id="whatYouPayDropdown" role="button" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            What You Pay
                        </a>

                        <div class="dropdown-menu p-3" aria-labelledby="whatYouPayDropdown"
                            style="width: 500px !important;">
                            <div class="row" style="width: 500px !important; height: auto;">
                                <!-- Left Side: Info or Links -->
                                <div class="col-12 p-2">
                                    <a class="treatment-card d-flex align-items-center"
                                        href="{{ route('what-you-pay.index') }}">
                                        <!-- Icon -->
                                        <div class="icon-box d-flex align-items-center justify-content-center me-3"
                                            style="background-color: white; width: 60px; height: 60px; border-radius: 10%;">
                                            <i class="fa-solid fa-credit-card icon"></i>
                                        </div>
                                        <!-- Text Content -->
                                        <div class="treatment-card-content">
                                            <div class="treatment-card-title">Check What You Pay, and Why</div>
                                            <div class="treatment-card-subtitle">Understand our pricing breakdown and
                                                transparency</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>


                </ul>

                <ul class="navbar-nav ms-auto mobile-ml-12rem">
                    <li class="nav-item login-btn-container">
                        @if (auth('web')->check())
                            <a class="nav-link login-btn" href="{{ route('dashboard') }}">Dashboard</a>
                        @else
                            <a class="nav-link login-btn" href="{{ route('login') }}">Login</a>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay (only shows on mobile) -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

    <!-- Mobile Menu Panel (only shows on mobile) -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-header">
            <img src="{{ asset('assets/images/avatars/weightloss-loss-logo.png') }}" alt="Weight Loss Logo"
                height="30">
            <button class="mobile-menu-close" id="mobileMenuClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="mobile-menu-body">
            <a href="/" class="mobile-nav-item {{ request()->is('/') ? 'active' : '' }}">
                <i class="fas fa-home me-2"></i>Home
            </a>

            <div class="mobile-dropdown" id="treatmentsDropdown">
                <a href="#" class="mobile-nav-item mobile-dropdown-toggle">
                    <span><i class="fas fa-syringe me-2"></i>Treatments</span>
                </a>
                <div class="mobile-dropdown-menu">
                    <a href="{{ route('Mounjaro') }}" class="mobile-dropdown-item">
                        Treatment Backed by Clinical Trials (16–22% Weight Loss)
                    </a>
                    <a href="{{ route('Mounjaro') }}" class="mobile-dropdown-item">
                        Treatment Backed by Clinical Trials (10–15% Weight Loss)
                    </a>
                </div>
            </div>

            <a href="{{ route('about-us.index') }}"
                class="mobile-nav-item {{ request()->routeIs('about-us.index') ? 'active' : '' }}">
                <i class="fas fa-info-circle me-2"></i>About Us
            </a>

            <a href="{{ route('consultation.index') }}"
                class="mobile-nav-item consultation-cta-mobile {{ request()->is('consultation') ? 'active' : '' }}">
                <i class="fas fa-calendar-check me-2"></i>Start Consultation
            </a>

            <a href="#bmi-section" class="mobile-nav-item {{ request()->has('bmi') ? 'active' : '' }}">
                <i class="fas fa-calculator me-2"></i>Check Your BMI
            </a>
             <a class="treatment-card d-flex align-items-center"
                                        href="{{ route('what-you-pay.index') }}">
                                         <div class="icon-box d-flex align-items-center justify-content-center me-3"
                                            style="background-color: white; width: 60px; height: 60px; border-radius: 10%;">
                                            <i class="fa-solid fa-credit-card icon"></i>
                                        </div>
                                         <div class="treatment-card-content">
                                            <div class="treatment-card-title">Check What You Pay, and Why</div>
                                            <div class="treatment-card-subtitle">Understand our pricing breakdown and
                                                transparency</div>
                                        </div>
                                    </a>

            @if (auth('web')->check())
                <a href="{{ route('dashboard') }}" class="mobile-nav-item">
                    <i class="fas fa-sign-in-alt me-2"></i>Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="mobile-nav-item">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </a>
            @endif
        </div>
    </div>

    <!-- Professional Hero Slider Section - Kept Exactly As You Had It -->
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
                <!-- Slide 1 - Your Weight Loss Banner -->
                <div class="carousel-item active">
                    <img src="{{ asset('front-end/assets/imgs/banner/My_Weight_Lose_Baner_1.png') }}"
                        alt="Weight Loss Banner" class="d-block">
                </div>

                <!-- Slide 2 - Professional Business -->
                <div class="carousel-item">
                    <img src="front-end/assets/imgs/banner/My Weight Lose Baner 2.png" alt="Health Professional"
                        class="d-block">
                </div>

                <!-- Slide 3 - Medical Consultation -->
                <div class="carousel-item">
                    <img src="front-end/assets/imgs/banner/My Weight Lose Baner 3..png" alt="Medical Consultation"
                        class="d-block">
                </div>

                <!-- Slide 4 - Healthy Lifestyle -->
                <div class="carousel-item">
                    <img src="front-end/assets/imgs/banner/My Weight Lose Baner 3..png" alt="Healthy Lifestyle"
                        class="d-block">
                </div>
            </div>

            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Next</span>
            </button>

            <!-- Call to Action Button -->
            <div class="cta-container">
                <a href="{{ route('consultation.index') }}" class="cta-button">
                    <i class="fas fa-rocket me-2"></i>
                    Start Your Transformation
                </a>
            </div>
        </div>
    </section>

    <!-- Scrolled Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light scrolled" id="scrollNav" style="height:15vh !important;">
        <div class="container p-3">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img class="logo" src="{{ asset('assets/images/avatars/weightloss-loss-logo.png') }}"
                    alt="Weight Loss Logo">
            </a>
            <!-- OPEN Menu Button -->
            <button class="custom-navbar-toggler d-lg-none" type="button" id="mobileMenuToggleScrolled">
                <div class="hamburger" id="hamburgerIconScrolled">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavScrolled">
                <ul class="navbar-nav center-menu">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                            href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle mobile-ml-12rem {{ request()->is('eligibility_check') ? 'active' : '' }}"
                            href="#" id="navbarDropdownScrolled" role="button" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            Treatments
                        </a>

                        <div class="dropdown-menu  p-3 " aria-labelledby="navbarDropdown"
                            style="width: 800px !important;">
                            <div class="row" style="width: 800px !important; height: 400px !important;">
                                <!-- Left: Treatments List -->
                                <div class="col-7 p-4">
                                    <a class="treatment-card d-flex align-items-center"
                                        href="{{ route('Mounjaro') }}">
                                        <!-- Left: Icon -->
                                        <div class="icon-box d-flex align-items-center justify-content-center me-3"
                                            style="background-color: white; width: 60px; height: 60px; border-radius: 10%;">
                                            <i class="fa-solid fa-stethoscope icon"></i>
                                        </div>

                                        <!-- Right: Text Content -->
                                        <div class="treatment-card-content">
                                            <div class="treatment-card-title">Treatment Backed by Clinical Trials
                                            </div>
                                            <div class="treatment-card-subtitle">16–22% Weight Loss</div>
                                        </div>
                                    </a>

                                    <a class="treatment-card d-flex align-items-center"
                                        href="{{ route('Mounjaro') }}">
                                        <!-- Left: Icon -->
                                        <div class="icon-box d-flex align-items-center justify-content-center me-3"
                                            style="background-color: white; width: 60px; height: 60px; border-radius: 10%;">
                                            <i class="fa-solid fa-stethoscope icon"></i>
                                        </div>

                                        <!-- Right: Text Content -->
                                        <div class="treatment-card-content">
                                            <div class="treatment-card-title">Treatment Backed by Clinical Trials</div>
                                            <div class="treatment-card-subtitle">10–15% Weight Loss</div>
                                        </div>
                                    </a>
                                </div>
                                <!-- Right: Info Card -->
                                <div class="col-5 p-4">
                                    <div class="treatment-info-card">
                                        <div class="treatment-info-title">20% Average Weight Loss<br>in 12 Months</div>
                                        <img src="{{ asset('assets/images/avatars/weightloss-loss-logo.png') }}"
                                            alt="My Weightloss Centre" class="treatment-info-logo"
                                            style="max-width: 150px;">
                                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/Chart 8.png') }}"
                                            alt="Weight Loss Chart" class="treatment-info-chart"
                                            style="width: 100%; margin-top: 10px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about-us.index') ? 'active' : '' }}"
                            href="{{ route('about-us.index') }}">
                            About Us
                        </a>
                    </li>
                    <li class="nav-item consultation-item">
                        <a class="consultation-cta-btn {{ request()->is('consultation') ? 'active' : '' }}"
                            href="{{ route('consultation.index') }}">
                            <i class="fas fa-calendar-check"></i>
                            Start Consultation
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link   {{ request()->has('bmi') ? 'active' : '' }}" href="#bmi-section">Check
                            Your BMI</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle mobile-ml-12rem {{ request()->is('what-you-pay.index') ? 'active' : '' }}"
                            href="#" id="whatYouPayDropdown" role="button" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            What You Pay
                        </a>

                        <div class="dropdown-menu p-3" aria-labelledby="whatYouPayDropdown"
                            style="width: 500px !important;">
                            <div class="row" style="width: 500px !important; height: auto;">
                                <!-- Left Side: Info or Links -->
                                <div class="col-12 p-2">
                                    <a class="treatment-card d-flex align-items-center"
                                        href="{{ route('what-you-pay.index') }}">
                                        <!-- Icon -->
                                        <div class="icon-box d-flex align-items-center justify-content-center me-3"
                                            style="background-color: white; width: 60px; height: 60px; border-radius: 10%;">
                                            <i class="fa-solid fa-credit-card icon"></i>
                                        </div>
                                        <!-- Text Content -->
                                        <div class="treatment-card-content">
                                            <div class="treatment-card-title">Check What You Pay, and Why</div>
                                            <div class="treatment-card-subtitle">Understand our pricing breakdown and
                                                transparency</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto mobile-ml-12rem">
                    <li class="nav-item login-btn-container">
                        @if (auth('web')->check())
                            <a class="nav-link login-btn" href="{{ route('dashboard') }}">Dashboard</a>
                        @else
                            <a class="nav-link login-btn" href="{{ route('login') }}">Login</a>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile Menu Toggle Functionality
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mobileMenuToggleScrolled = document.getElementById('mobileMenuToggleScrolled');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
        const mobileMenuClose = document.getElementById('mobileMenuClose');
        const hamburgerIcon = document.getElementById('hamburgerIcon');
        const hamburgerIconScrolled = document.getElementById('hamburgerIconScrolled');

        // Function to open mobile menu
        function openMobileMenu() {
            mobileMenu.classList.add('show');
            mobileMenuOverlay.classList.add('show');
            hamburgerIcon.classList.add('active');
            if (hamburgerIconScrolled) hamburgerIconScrolled.classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevent scroll
        }

        // Function to close mobile menu
        function closeMobileMenu() {
            mobileMenu.classList.remove('show');
            mobileMenuOverlay.classList.remove('show');
            hamburgerIcon.classList.remove('active');
            if (hamburgerIconScrolled) hamburgerIconScrolled.classList.remove('active');
            document.body.style.overflow = ''; // Restore scroll
        }

        // Toggle mobile menu from main nav
        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', function(e) {
                e.preventDefault();
                if (mobileMenu.classList.contains('show')) {
                    closeMobileMenu();
                } else {
                    openMobileMenu();
                }
            });
        }

        // Toggle mobile menu from scrolled nav
        if (mobileMenuToggleScrolled) {
            mobileMenuToggleScrolled.addEventListener('click', function(e) {
                e.preventDefault();
                if (mobileMenu.classList.contains('show')) {
                    closeMobileMenu();
                } else {
                    openMobileMenu();
                }
            });
        }

        // Close mobile menu when close button is clicked
        if (mobileMenuClose) {
            mobileMenuClose.addEventListener('click', closeMobileMenu);
        }

        // Close mobile menu when overlay is clicked
        if (mobileMenuOverlay) {
            mobileMenuOverlay.addEventListener('click', closeMobileMenu);
        }

        // Close mobile menu when pressing Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && mobileMenu.classList.contains('show')) {
                closeMobileMenu();
            }
        });

        // Mobile dropdown functionality
        const treatmentsDropdown = document.getElementById('treatmentsDropdown');
        if (treatmentsDropdown) {
            const dropdownToggle = treatmentsDropdown.querySelector('.mobile-dropdown-toggle');
            dropdownToggle.addEventListener('click', function(e) {
                e.preventDefault();
                treatmentsDropdown.classList.toggle('active');
            });
        }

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
            const scrollNav = document.getElementById('scrollNav');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
                if (scrollNav) scrollNav.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
                if (scrollNav) scrollNav.classList.remove('scrolled');
            }
        });
    });
</script>
