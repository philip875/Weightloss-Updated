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
    <title>Forgot Password</title>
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

        .back-link {
            text-align: center;
            margin-top: 1rem;
        }

        .back-link a {
            color: #53C0CA;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left panel - Branding -->
        <div class="left-panel">
            <div class="left-content">
                <img src="{{ asset('assets/images/avatars/logo.png') }}" alt="Logo" class="brand-logo">
                <h1>Forgot Password?</h1>
                <p>No worries! Enter your email address and we'll send you a link to reset your password.</p>
            </div>
        </div>

        <!-- Right panel - Forgot Password form -->
        <div class="right-panel">
            <div class="login-header">
                <h2>Reset Password</h2>
                <p>Enter your email to receive reset instructions</p>
            </div>

            @if (session('status'))
                <div class="alert-custom alert-info-custom">
                    <div class="d-flex align-items-center">
                        <i class='bx bx-check-circle me-2'></i>
                        <div>{{ session('status') }}</div>
                    </div>
                </div>
            @endif

            <div class="description-text">
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
            </div>

            <form class="login-form" method="POST" action="{{ route('password.email') }}">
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

                <button type="submit" class="login-btn">
                    <i class='bx bx-mail-send me-2'></i>Email Password Reset Link
                </button>

                <div class="back-link">
                    <a href="{{ route('login') }}">
                        <i class='bx bx-arrow-back'></i>Back to Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
