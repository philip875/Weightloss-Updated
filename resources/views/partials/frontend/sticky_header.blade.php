<header class="site-header" id="sticky-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg">
            <!-- Logo -->
            <div class="logo">
                <img src="{{ asset('front-end/assets/imgs/theme/Weighloss_final_logoqws 1.png') }}" alt="Weight Loss Logo"
                class="rounded-circle">
            </div>
            <!-- Navbar Toggler for Mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Navigation Links -->
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav center-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}" style="color:black !important">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mobile-ml-12rem" href="{{ route('consultation.index') }}" style="color:black !important">Treatments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about-us.index') }}" style="color:black !important">About Us</a>
                    </li>
                    <li class="nav-item consultation-item">
                        <a class="consultation-cta-btn {{ request()->is('consultation') ? 'active' : '' }}" href="{{ route('consultation.index') }}">
                            <i class="fas fa-calendar-check"></i>
                            Start Consultation
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}#bmi-section" style="color:black !important">Check Your BMI</a>
                    </li>
                </ul>
            </div>
            <!-- Login Button -->
            <div class="ms-auto">
                @if(auth('web')->check())
                    <a class="login-btn mobile-ml-12rem" href="{{ route('dashboard') }}" style="color:black !important;border: 2px solid rgba(65, 65, 65, 1)">Dashboard</a>
                @else
                    <a class="login-btn mobile-ml-12rem" href="{{ route('login') }}" style="color:black !important;border: 2px solid rgba(65, 65, 65, 1)">Login</a>
                @endif
            </div>
        </nav>
    </div>
</header>
