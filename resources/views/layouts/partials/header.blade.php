<header class="site-header">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" height="40">
            </a>

            <button class="navbar-toggler" type="button" id="mobileMenuToggle">
                <span class="navbar-toggler-icon"></span>
            </button>

           <!-- Desktop Menu (remains exactly as you had it) -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav center-menu">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle mobile-ml-12rem {{ request()->is('eligibility_check') ? 'active' : '' }}"
                            href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            Treatments
                        </a>

                        <div class="dropdown-menu custom-mega-dropdown p-3" aria-labelledby="navbarDropdown">
                            <!-- First Treatment Option -->
                            <a class="dropdown-item custom-dropdown-item" href="{{ route('Mounjaro') }}">
                                <div class="d-flex align-items-center w-100 justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <i class="fas fa-syringe dropdown-icon"></i>
                                        <div class="dropdown-text">
                                            <strong>Treatment Backed by Clinical Trials (16–22% Weight Loss)</strong><br>
                                        </div>
                                    </div>
                                </div>
                            </a>

                            <!-- Second Treatment Option -->
                            <a class="dropdown-item custom-dropdown-item">
                                <div class="d-flex align-items-center w-100 justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <i class="fas fa-syringe dropdown-icon"></i>
                                        <div class="dropdown-text">
                                            <strong>Treatment Backed by Clinical Trials (10–15% Weight Loss)</strong><br>
                                        </div>
                                    </div>
                                </div>
                            </a>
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
                        <a class="nav-link {{ request()->has('bmi') ? 'active' : '' }}" href="#bmi-section">Check Your BMI</a>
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
</header>

@include('layouts.partials.mobile-menu')
@include('layouts.partials.slider')

