<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('assets/images/avatars/apple-touch-icon.png') }}" type="image/png">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">
    <!-- Auth CSS -->
    <link href="{{ asset('assets/css/auth/login.css') }}" rel="stylesheet">
    <title>Customer Login</title>
    <style>
        .form-group {
            position: relative;
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .form-icon {
            position: absolute;
            left: 10px;
            color: #aaa;
            pointer-events: none;
            z-index: 2;
        }

        .form-control {
            padding-left: 35px; /* Space for icon */
            width: 100%;
        }

        .error-feedback {
            position: absolute;
            bottom: -18px;
            left: 0;
            font-size: 0.85rem;
            color: red;
        }

        .form-group-wrapper {
            position: relative;
            margin-bottom: 2rem; /* extra space for error msg */
        }
    </style>
</head>
<body>
    <div class="login-container">
    <!-- Left panel - Branding -->
        <div class="left-panel">
            <div class="left-content">
            <img src="{{ asset('assets/images/avatars/logo.png') }}" alt="Logo" class="brand-logo">
                <h1>Welcome Back!</h1>
                <p>Log in to access your account and continue your journey with us. We're excited to have you back.</p>
            </div>
        </div>
        <!-- Right panel - Login form -->
        <div class="right-panel">
        <div class="login-header">
                <h2>Customer Login</h2>
                <p>Welcome back! Please login to your account</p>
            </div>

            @if (session('status'))
                <div class="alert-custom alert-info-custom">
                    <div class="d-flex align-items-center">
                        <i class='bx bx-info-circle me-2'></i>
                        <div>{{ session('status') }}</div>
                    </div>
                </div>
            @endif

            <form class="login-form" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group-wrapper">
                    <div class="form-group">
                        <i class='bx bx-envelope form-icon'></i>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email" value="{{ old('email') }}"
                               placeholder="Email Address" required autofocus>
                    </div>
                    @error('email')
                        <span class="error-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <i class='bx bx-lock-alt form-icon'></i>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                           id="password" name="password" placeholder="Password" required>
                    <span class="password-toggle" id="togglePassword">
                        <i class='bx bx-hide'></i>
                    </span>
                    @error('password')
                        <span class="error-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="login-options">
                    <div class="form-check d-none">
                        <input class="form-check-input" type="checkbox" id="remember_me" name="remember"
                               {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember_me">
                            Remember me
                        </label>
                    </div>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="login-btn">
                    <i class='bx bx-log-in-circle me-2'></i>Sign In
                </button>

                <div class="social-divider d-none">
                    <span>Or sign in with</span>
                </div>

                <div class="social-login">
                    @if (Route::has('login.google'))
                        <a href="{{ route('login.google') }}" class="social-btn google-btn">
                            <i class='bx bxl-google'></i>
                        </a>
                    @endif

                    @if (Route::has('login.facebook'))
                        <a href="{{ route('login.facebook') }}" class="social-btn facebook-btn">
                            <i class='bx bxl-facebook'></i>
                        </a>
                    @endif

                    @if (Route::has('login.apple'))
                        <a href="{{ route('login.apple') }}" class="social-btn apple-btn">
                            <i class='bx bxl-apple'></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <script>
        // Password visibility toggle
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                // Toggle icon
                if (type === 'password') {
                    togglePassword.innerHTML = '<i class="bx bx-hide"></i>';
                } else {
                    togglePassword.innerHTML = '<i class="bx bx-show"></i>';
                }
            });
        });
    </script>
</body>
</html>
