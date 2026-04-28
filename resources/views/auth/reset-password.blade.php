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
    <title>Reset Password</title>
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
                <h1>Create New Password</h1>
                <p>Please create a strong password for your account. Make sure it's something you'll remember!</p>
            </div>
        </div>

        <!-- Right panel - Reset Password form -->
        <div class="right-panel">
            <div class="login-header">
                <h2>Reset Password</h2>
                <p>Enter your new password below</p>
            </div>

            <form class="login-form" method="POST" action="{{ route('password.store') }}">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Address -->
                <div class="form-group-wrapper">
                    <div class="form-group">
                        <i class='bx bx-envelope form-icon'></i>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email" value="{{ old('email', $request->email) }}"
                               placeholder="Email Address" required autofocus autocomplete="username">
                    </div>
                    @error('email')
                        <span class="error-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group-wrapper">
                    <div class="form-group has-toggle">
                        <i class='bx bx-lock-alt form-icon'></i>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                               id="password" name="password" placeholder="New Password" required autocomplete="new-password">
                        <span class="password-toggle" id="togglePassword">
                            <i class='bx bx-hide'></i>
                        </span>
                    </div>
                    @error('password')
                        <span class="error-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-group-wrapper">
                    <div class="form-group has-toggle">
                        <i class='bx bx-lock-alt form-icon'></i>
                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                               id="password_confirmation" name="password_confirmation"
                               placeholder="Confirm New Password" required autocomplete="new-password">
                        <span class="password-toggle" id="togglePasswordConfirm">
                            <i class='bx bx-hide'></i>
                        </span>
                    </div>
                    @error('password_confirmation')
                        <span class="error-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="login-btn">
                    <i class='bx bx-check-circle me-2'></i>Reset Password
                </button>
            </form>
        </div>
    </div>

    <script>
        // Password visibility toggle
        document.addEventListener('DOMContentLoaded', function() {
            // Password field toggle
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

            // Password confirmation field toggle
            const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
            const passwordConfirmInput = document.getElementById('password_confirmation');

            togglePasswordConfirm.addEventListener('click', function() {
                const type = passwordConfirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordConfirmInput.setAttribute('type', type);

                // Toggle icon
                if (type === 'password') {
                    togglePasswordConfirm.innerHTML = '<i class="bx bx-hide"></i>';
                } else {
                    togglePasswordConfirm.innerHTML = '<i class="bx bx-show"></i>';
                }
            });
        });
    </script>
</body>
</html>
