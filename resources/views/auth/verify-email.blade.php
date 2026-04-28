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
    <title>Verify Email</title>
    <style>
        .description-text {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        .verification-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.5rem;
        }

        .btn-secondary {
            background: #6c757d;
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #5a6268;
            color: white;
            text-decoration: none;
        }

        @media (max-width: 576px) {
            .verification-actions {
                flex-direction: column;
                gap: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left panel - Branding -->
        <div class="left-panel">
            <div class="left-content">
                <img src="{{ asset('assets/images/avatars/logo.png') }}" alt="Logo" class="brand-logo">
                <h1>Verify Your Email</h1>
                <p>We've sent a verification link to your email address. Please check your inbox and click the link to verify your account.</p>
            </div>
        </div>

        <!-- Right panel - Email Verification -->
        <div class="right-panel">
            <div class="login-header">
                <h2>Email Verification</h2>
                <p>Please verify your email to continue</p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="alert-custom alert-info-custom">
                    <div class="d-flex align-items-center">
                        <i class='bx bx-check-circle me-2'></i>
                        <div>{{ __('A new verification link has been sent to the email address you provided during registration.') }}</div>
                    </div>
                </div>
            @endif

            <div class="description-text">
                {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
            </div>

            <div class="verification-actions">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="login-btn">
                        <i class='bx bx-mail-send me-2'></i>Resend Verification Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-secondary">
                        <i class='bx bx-log-out me-2'></i>Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
