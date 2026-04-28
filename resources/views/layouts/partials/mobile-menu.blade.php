<div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

    <!-- Mobile Menu Panel (only shows on mobile) -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-header">
            <img src="{{ asset('assets/images/avatars/weightloss-loss-logo.png') }}" alt="Weight Loss Logo" height="30">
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

            <a href="{{ route('about-us.index') }}" class="mobile-nav-item {{ request()->routeIs('about-us.index') ? 'active' : '' }}">
                <i class="fas fa-info-circle me-2"></i>About Us
            </a>

            <a href="{{ route('consultation.index') }}" class="mobile-nav-item consultation-cta-mobile {{ request()->is('consultation') ? 'active' : '' }}">
                <i class="fas fa-calendar-check me-2"></i>Start Consultation
            </a>

            <a href="#bmi-section" class="mobile-nav-item {{ request()->has('bmi') ? 'active' : '' }}">
                <i class="fas fa-calculator me-2"></i>Check Your BMI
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
