<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">
    <!-- Auth CSS -->
    <link href="{{ asset('assets/css/auth/login.css') }}" rel="stylesheet">
    <title>Confirm Password</title>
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

        .description-text {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            color: #aaa;
            cursor: pointer;
            z-index: 2;
        }

        .form-group.has-toggle .form-control {
            padding-right: 35px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left panel - Branding -->
        <div class="left-panel">
            <div class="left-content">
                <img src="{{ asset('assets/images/avatars/logo.png') }}" alt="Logo" class="brand-logo">
                <h1>Secure Area</h1>
                <p>This is a secure area of the application. Please confirm your password to continue with your request.</p>
            </div>
        </div>

        <!-- Right panel - Password Confirmation form -->
        <div class="right-panel">
            <div class="login-header">
                <h2>Confirm Password</h2>
                <p>Please enter your password to continue</p>
            </div>

            <div class="description-text">
                {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
            </div>

            <form class="login-form" method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div class="form-group-wrapper">
                    <div class="form-group has-toggle">
                        <i class='bx bx-lock-alt form-icon'></i>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                               id="password" name="password" placeholder="Enter your password"
                               required autocomplete="current-password">
                        <span class="password-toggle" id="togglePassword">
                            <i class='bx bx-hide'></i>
                        </span>
                    </div>
                    @error('password')
                        <span class="error-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="login-btn">
                    <i class='bx bx-check-circle me-2'></i>Confirm
                </button>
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
