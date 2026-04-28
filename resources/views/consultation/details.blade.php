@extends('consultation.layout')

@section('title', 'Your Details - myBMI Consultation')

@section('additional-styles')
<style>
    .password-requirements {
        font-size: 0.9rem;
        margin-top: 1rem;
    }

    .password-requirements .requirement {
        display: flex;
        align-items: center;
        margin: 0.25rem 0;
        color: var(--text-muted);
    }

    .password-requirements .requirement.valid {
        color: var(--success-color);
    }

    .password-requirements .requirement i {
        margin-right: 0.5rem;
        width: 15px;
    }

    /* Success Stories Section */
    .success-stories {
        background: linear-gradient(135deg, #2bb2c6 0%, #2bb2c6 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .success-stories::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
        animation: float 20s linear infinite;
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        100% { transform: translateY(-100px); }
    }

    .success-metric {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        padding: 1.5rem;
        margin: 1rem 0;
        backdrop-filter: blur(10px);
        position: relative;
        z-index: 1;
    }

    .success-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: #FFD700;
        margin-bottom: 0.5rem;
    }

    .success-text {
        font-size: 1rem;
        margin-bottom: 0;
    }

    .success-testimonial {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 1.5rem;
        position: relative;
        z-index: 1;
    }

    .testimonial-text {
        font-style: italic;
        margin-bottom: 1rem;
        font-size: 0.95rem;
    }

    .testimonial-author {
        font-weight: 600;
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .testimonial-stars {
        color: #FFD700;
        margin-bottom: 0.5rem;
    }

    /* Benefits Section */
    .benefits-section {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        position: relative;
    }

    .benefits-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .benefits-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: white;
        font-size: 1.5rem;
    }

    .benefit-item {
        display: flex;
        align-items: center;
        margin: 1.5rem 0;
        padding: 1rem;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .benefit-item:hover {
        background: rgba(83, 192, 202, 0.1);
        transform: translateX(5px);
    }

    .benefit-icon {
        width: 40px;
        height: 40px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-right: 1rem;
        flex-shrink: 0;
    }

    .benefit-content h6 {
        color: var(--heading-color);
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .benefit-content p {
        color: var(--text-muted);
        margin-bottom: 0;
        font-size: 0.9rem;
    }

    .guarantee-badge {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
        margin-top: 1rem;
    }

    /* Security indicators */
    .security-badges {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-top: 2rem;
        flex-wrap: wrap;
    }

    .security-badge {
        background: #f8f9fa;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.8rem;
        color: var(--text-muted);
        border: 1px solid #e9ecef;
    }

    .security-badge i {
        color: var(--success-color);
        margin-right: 0.5rem;
    }

    /* Mobile responsive adjustments */
    @media (max-width: 991px) {
        .success-stories,
        .benefits-section {
            margin-bottom: 2rem;
        }

        /* Ensure mobile padding is consistent */
        .main-card .card-body {
            padding: 1.5rem !important;
        }

        .success-stories {
            padding: 1.5rem;
        }

        .benefits-section {
            padding: 1.5rem;
        }

        .success-number {
            font-size: 2rem;
        }

        .benefit-item {
            margin: 1rem 0;
            padding: 0.75rem;
        }
    }

    @media (max-width: 576px) {
        .main-card .card-body {
            padding: 1rem !important;
        }

        .success-stories {
            padding: 1rem;
        }

        .benefits-section {
            padding: 1rem;
        }

        .success-metric {
            padding: 1rem;
        }

        .success-number {
            font-size: 1.8rem;
        }
    }
</style>
@endsection

@section('content')
<?php $currentStep = 1; ?>

<div class="page-section active" id="details-section">
    <div class="row">
        <!-- Main Form Section - Shows first on mobile, second on desktop -->
        <div class="col-lg-8 order-1 order-lg-2">
            <div class="main-card">
                <div class="card-body p-5">
                    <div class="d-flex flex-column flex-sm-row gap-3 mb-4">
                        <button class="btn btn-primary btn-sm flex-fill p-3" id="new-user-btn">
                            <i class="fas fa-user-plus me-2"></i>I'm new
                        </button>
                        <button class="btn btn-outline-primary btn-sm flex-fill p-3" id="existing-user-btn">
                            <i class="fas fa-sign-in-alt me-2"></i>I have an account
                        </button>
                    </div>

                    <!-- Registration Form -->
                    <form id="registration-form" class="user-form" method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3 p-2">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your full name" required value="{{ old('name') }}">
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3 p-2">
                            <label class="form-label fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required value="{{ old('email') }}">
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3 p-2">
                            <label class="form-label fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" id="password-input" placeholder="Create a secure password" required>
                            <small class="text-muted">Choose a secure, memorable password so it's easy to log in next time.</small>

                            <div class="password-requirements">
                                <div class="requirement" id="req-length">
                                    <i class="fas fa-times"></i> At least 8 characters
                                </div>
                                <div class="requirement" id="req-case">
                                    <i class="fas fa-times"></i> Include at least one lowercase and one uppercase character
                                </div>
                                <div class="requirement" id="req-digit">
                                    <i class="fas fa-times"></i> Include at least 1 digit
                                </div>
                                <div class="requirement" id="req-special">
                                    <i class="fas fa-times"></i> Include at least 1 special character
                                </div>
                            </div>
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3 p-2">
                            <label class="form-label fw-bold">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm your password" required>
                        </div>

                        <!-- Date of Birth field removed -->

                        <div class="mb-3 p-2">
                            <label class="form-label fw-bold">Phone Number</label>
                            <input type="tel" name="phone" class="form-control" placeholder="Contact number" value="{{ old('phone') }}">
                        </div>

                        <!-- GP Selection -->
                        <div class="mb-3 p-2">
                            <x-gp-selection 
                                :value="old('gp_location_id')" 
                                :required="true" 
                                name="gp_location_id" 
                            />
                            @error('gp_location_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Address field removed -->

                        <div class="mb-3 d-none">
                            <label class="form-label fw-bold">Got a referral code?</label>
                            <input type="text" name="referral_code" class="form-control" placeholder="Enter your referral code" value="{{ old('referral_code') }}">
                            <small class="text-muted">Enter it now and get £40 off your first order!</small>
                        </div>

                        <!-- Hidden email and text offers fields -->
                        <input type="hidden" name="email_offers" value="0">
                        <input type="hidden" name="text_offers" value="0">

                        <!-- Hidden field to redirect to verification after registration -->
                        <input type="hidden" name="my_bmi" value="my_bmi">

                        <div class="p-3">
                            <button type="submit" class="btn btn-success btn-lg w-100" id="registration-submit">
                                Continue <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Login Form -->
                    <form id="login-form" class="user-form d-none" method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3 p-2">
                            <label class="form-label fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required value="{{ old('email') }}">
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3 p-2">
                            <label class="form-label fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3 p-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">
                                    Remember me
                                </label>
                            </div>
                        </div>

                        <div class="mb-3 p-2">
                            <a href="{{ route('password.request') }}" class="text-primary">Forgot password?</a>
                        </div>

                        <!-- Hidden field to redirect to verification after login -->
                        <input type="hidden" name="redirect_to" value="consultation_verification">

                        <div class="p-3">
                            <button type="submit" class="btn btn-success btn-lg w-100" id="login-submit">
                                Login <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Section - Shows second on mobile, first on desktop -->
        <div class="col-lg-4 order-2 order-lg-1">
            <!-- Success Stories Section -->
            <div class="success-stories">
                <div class="text-center mb-3">
                    <h4 class="fw-bold mb-3">Join Our Weightloss Program</h4>
                    <p class="mb-0">Real people, real results with our proven weight loss program</p>
                </div>

                <div class="success-metric">
                    <div class="success-number">13.7%</div>
                    <div class="success-text">Average weight loss in 4 months</div>
                </div>

                <div class="success-metric">
                    <div class="success-number">95%</div>
                    <div class="success-text">Patient satisfaction rate</div>
                </div>

                <div class="success-testimonial d-none">
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="testimonial-text">
                        "Lost 18kg in 5 months! The support and medication made all the difference. Finally found something that works!"
                    </div>
                    <div class="testimonial-author">
                        - Sarah M., Leeds
                    </div>
                </div>
            </div>

            <!-- Benefits Section -->
            <div class="benefits-section">
                <div class="benefits-header">
                    <div class="benefits-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Why Choose My Weightloss Centre?</h5>
                    <p class="text-muted mb-0">Your trusted partner in weight loss</p>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div class="benefit-content">
                        <h6>Expert Healthcare Team</h6>
                        <p>Qualified doctors and pharmacists specialized in weight management</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <div class="benefit-content">
                        <h6>Clinically Proven Treatments</h6>
                        <p>Access to Ozempic, Mounjaro, and other leading weight loss medications</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div class="benefit-content">
                        <h6>Ongoing Support</h6>
                        <p>24/7 clinical support and regular check-ins throughout your journey</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const newUserBtn = document.getElementById('new-user-btn');
    const existingUserBtn = document.getElementById('existing-user-btn');
    const registrationForm = document.getElementById('registration-form');
    const loginForm = document.getElementById('login-form');
    const passwordInput = document.getElementById('password-input');

    // Form toggle functionality
    newUserBtn.addEventListener('click', function() {
        this.classList.add('btn-primary');
        this.classList.remove('btn-outline-primary');
        existingUserBtn.classList.add('btn-outline-primary');
        existingUserBtn.classList.remove('btn-primary');
        registrationForm.classList.remove('d-none');
        loginForm.classList.add('d-none');
    });

    existingUserBtn.addEventListener('click', function() {
        this.classList.add('btn-primary');
        this.classList.remove('btn-outline-primary');
        newUserBtn.classList.add('btn-outline-primary');
        newUserBtn.classList.remove('btn-primary');
        loginForm.classList.remove('d-none');
        registrationForm.classList.add('d-none');
    });

    // Password validation
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            validatePassword(this.value);
        });
    }

    function validatePassword(password) {
        const requirements = {
            'req-length': password.length >= 8,
            'req-case': /[a-z]/.test(password) && /[A-Z]/.test(password),
            'req-digit': /\d/.test(password),
            'req-special': /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)
        };

        Object.keys(requirements).forEach(req => {
            const element = document.getElementById(req);
            if (element) {
                if (requirements[req]) {
                    element.classList.add('valid');
                    element.querySelector('i').className = 'fas fa-check';
                } else {
                    element.classList.remove('valid');
                    element.querySelector('i').className = 'fas fa-times';
                }
            }
        });
    }

    // Handle form submissions with loading states
    registrationForm.addEventListener('submit', function() {
        setButtonLoading('registration-submit', true);
    });

    loginForm.addEventListener('submit', function() {
        setButtonLoading('login-submit', true);
    });

    // Show appropriate form based on URL or session
    @if(session('show_login_form'))
        existingUserBtn.click();
    @endif
});
</script>
@endsection
