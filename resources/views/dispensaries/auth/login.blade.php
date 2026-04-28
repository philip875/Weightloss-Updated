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
    <title>Dispensary Login</title>
</head>

<body>
    <div class="login-container">
        <!-- Left panel - Branding -->
        <div class="left-panel">
            <div class="left-content">
                <img src="{{ asset('assets/images/avatars/logo.png') }}" alt="Logo" class="brand-logo">
                <h1>Welcome to Dispensary</h1>
                <p>Log in to manage your dispensary operations and inventory efficiently. We're here to help you provide the best service to your patients.</p>
            </div>
        </div>

        <!-- Right panel - Login form -->
        <div class="right-panel">
            <div class="login-header">
                <h2>Dispensary Login</h2>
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

            <form class="login-form" method="POST" action="{{ route('dispensary.login') }}">
                @csrf
                <div class="form-group">
                    <i class='bx bx-envelope form-icon'></i>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           id="email" name="email" value="{{ old('email') }}"
                           placeholder="Email Address" required autofocus autocomplete="username">
                    @error('email')
                        <span class="error-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <i class='bx bx-lock-alt form-icon'></i>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                           id="password" name="password" placeholder="Password" required autocomplete="current-password">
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

                    @if (Route::has('dispensary.password.request'))
                        <a href="{{ route('dispensary.password.request') }}" class="forgot-link">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="login-btn">
                    <i class='bx bx-log-in-circle me-2'></i>Sign In
                </button>

                @if (Route::has('dispensary.register'))
                <div class="register-link">
                    Don't have an account? <a href="{{ route('dispensary.register') }}">Register here</a>
                </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <!--plugins-->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
    <!--Password show & hide js -->
    <script>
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
    <!--app JS-->
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
