<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('frontend.pages.component.seo-meta')
    <meta name="google-site-verification" content="nrKB4IF_xlFQCTdrXaaMfPmqdmOfksWKo3jF4-9S0tg" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MyWeightlossCentre - Professional Weight Loss Solutions')</title>

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap and Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/avatars/apple-touch-icon.png') }}" type="image/png">

    <!-- Your existing CSS files -->
    <link rel="stylesheet" href="{{ asset('front-end/assets/css/root/main.css') }}">
    <link rel="stylesheet" href="{{ asset('front-end/assets/css/root/footer.css') }}">

    <!-- Consultation-specific styles -->
    <style>
        :root {
            --primary-color: #53C0CA;
            --primary-dark: #45a3ac;
            --secondary-color: #f8f9fa;
            --success-color: #09939f;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --text-dark: #2c3e50;
            --text-muted: #6c757d;
        }

        /* Consultation Progress Indicator */
        .consultation-progress {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin: 2rem 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .progress-step {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #e9ecef;
            color: var(--text-muted);
            font-weight: 600;
            margin: 0 auto;
            transition: all 0.3s ease;
            position: relative;
        }

        .progress-step.active {
            background: var(--primary-color);
            color: white;
            transform: scale(1.1);
        }

        .progress-step.completed {
            background: var(--success-color);
            color: white;
        }

        .progress-line {
            height: 4px;
            background: #e9ecef;
            position: relative;
            margin: 0;
            transition: all 0.3s ease;
        }

        .progress-line.active {
            background: var(--primary-color);
        }

        .step-label {
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 0.5rem;
            color: var(--text-dark);
        }

        /* Consultation Cards */
        .consultation-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            margin: 2rem 0;
            border: none;
        }

        /* Form Styling */
        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(83, 192, 202, 0.25);
        }

        /* Button Styling */
        .btn-primary {
            background: var(--primary-color);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-outline-primary {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        /* Animations */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Toast notifications */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }

        .alert-toast {
            min-width: 300px;
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            font-family: 'Poppins', sans-serif;
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .consultation-card {
                margin: 1rem;
                border-radius: 15px;
            }

            .consultation-progress {
                padding: 1rem;
            }

            .progress-step {
                width: 50px;
                height: 50px;
                font-size: 0.9rem;
            }

            .step-label {
                font-size: 0.75rem;
            }
        }

        /* Integration with existing styles */
        .wrapper {
            font-family: 'Poppins', sans-serif;
        }

        /* Consultation-specific overrides */
        .consultation-body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        @yield('additional-styles')
    </style>

    <!-- Your existing scripts -->
    <script src="{{ asset('front-end/assets/js/common/common.js') }}"></script>
    <script src="https://cdn.superpayments.com/js/payment.js"></script>

    <!-- Analytics Scripts -->
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-KXW3XCXP');</script>
    <!-- End Google Tag Manager -->

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MHSEJ3J7PZ"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-MHSEJ3J7PZ');
    </script>

    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '554816487680273');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=554816487680273&ev=PageView&noscript=1"
    /></noscript>

    <!-- Clarity -->
    <script type="text/javascript">
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", "ru5uodx62e");
    </script>

    @yield('head-scripts')
</head>
<body class="consultation-body">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KXW3XCXP"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <div class="wrapper">
        <!-- Header -->
        @include('partials.frontend.page-header')

        <!-- Consultation Progress Indicator -->
        <div class="container">
            <div class="consultation-progress">
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-2 col-md-2 col-4">
                        <div class="text-center">
                            <div class="progress-step {{ isset($currentStep) && $currentStep >= 1 ? ($currentStep == 1 ? 'active' : 'completed') : '' }}" id="step-1">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="step-label">Your Details</div>
                        </div>
                    </div>
                    <div class="col-lg-1 col-md-1 col-2">
                        <div class="progress-line {{ isset($currentStep) && $currentStep > 1 ? 'active' : '' }}" id="line-1"></div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-4">
                        <div class="text-center">
                            <div class="progress-step {{ isset($currentStep) && $currentStep >= 2 ? ($currentStep == 2 ? 'active' : 'completed') : '' }}" id="step-2">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <div class="step-label">Verification</div>
                        </div>
                    </div>
                    <div class="col-lg-1 col-md-1 col-2">
                        <div class="progress-line {{ isset($currentStep) && $currentStep > 2 ? 'active' : '' }}" id="line-2"></div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-4">
                        <div class="text-center">
                            <div class="progress-step {{ isset($currentStep) && $currentStep >= 3 ? ($currentStep == 3 ? 'active' : 'completed') : '' }}" id="step-3">
                                <i class="fas fa-calculator"></i>
                            </div>
                            <div class="step-label">BMI</div>
                        </div>
                    </div>
                    <div class="col-lg-1 col-md-1 col-2">
                        <div class="progress-line {{ isset($currentStep) && $currentStep > 3 ? 'active' : '' }}" id="line-3"></div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-4">
                        <div class="text-center">
                            <div class="progress-step {{ isset($currentStep) && $currentStep >= 4 ? ($currentStep == 4 ? 'active' : 'completed') : '' }}" id="step-4">
                                <i class="fas fa-comments"></i>
                            </div>
                            <div class="step-label">Questions</div>
                        </div>
                    </div>
                    <div class="col-lg-1 col-md-1 col-2">
                        <div class="progress-line {{ isset($currentStep) && $currentStep > 4 ? 'active' : '' }}" id="line-4"></div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-4">
                        <div class="text-center">
                            <div class="progress-step {{ isset($currentStep) && $currentStep >= 5 ? ($currentStep == 5 ? 'active' : 'completed') : '' }}" id="step-5">
                                <i class="fas fa-pills"></i>
                            </div>
                            <div class="step-label">Treatment</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Toast Container -->
        <div class="toast-container" id="toast-container"></div>

        <!-- Main Content -->
        <div class="page-wrapper">
            <div class="container">
                @yield('content')
            </div>
        </div>

        <!-- Footer -->
        @include('partials.frontend.footer')
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.frontend.script')

    <!-- Consultation JavaScript -->
    <script>
        // Global utility functions for consultation
        function showToast(message, type = 'info') {
            const toastContainer = document.getElementById('toast-container');
            const toastId = 'toast_' + Date.now();

            const alertClass = type === 'success' ? 'alert-success' :
                              type === 'error' ? 'alert-danger' :
                              type === 'warning' ? 'alert-warning' : 'alert-info';

            const toast = document.createElement('div');
            toast.className = `alert ${alertClass} alert-toast alert-dismissible fade show`;
            toast.id = toastId;
            toast.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

            toastContainer.appendChild(toast);

            // Auto remove after 5 seconds
            setTimeout(() => {
                const toastEl = document.getElementById(toastId);
                if (toastEl) {
                    const bsAlert = new bootstrap.Alert(toastEl);
                    bsAlert.close();
                }
            }, 5000);
        }

        // CSRF token helper
        function getCSRFToken() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        }

        // API helper function
        async function apiCall(url, method = 'GET', data = null) {
            const options = {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCSRFToken(),
                    'Accept': 'application/json'
                }
            };

            if (data && method !== 'GET') {
                options.body = JSON.stringify(data);
            }

            try {
                const response = await fetch(url, options);
                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Request failed');
                }

                return result;
            } catch (error) {
                console.error('API call error:', error);
                throw error;
            }
        }

        // Session storage helper
        function saveToSession(key, data) {
            sessionStorage.setItem(key, JSON.stringify(data));
        }

        function getFromSession(key, defaultValue = null) {
            const stored = sessionStorage.getItem(key);
            return stored ? JSON.parse(stored) : defaultValue;
        }

        // Form validation helper
        function validateForm(formId, rules = {}) {
            const form = document.getElementById(formId);
            if (!form) return false;

            let isValid = true;

            // Clear previous errors
            form.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });

            // Basic required field validation
            form.querySelectorAll('[required]').forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                }
            });

            // Custom validation rules
            Object.keys(rules).forEach(fieldName => {
                const field = form.querySelector(`[name="${fieldName}"]`);
                const rule = rules[fieldName];

                if (field && rule.test && !rule.test(field.value)) {
                    field.classList.add('is-invalid');
                    if (rule.message) {
                        showToast(rule.message, 'error');
                    }
                    isValid = false;
                }
            });

            return isValid;
        }

        // Loading button helper
        function setButtonLoading(buttonId, loading = true) {
            const button = document.getElementById(buttonId);
            if (!button) return;

            if (loading) {
                button.disabled = true;
                const originalText = button.innerHTML;
                button.dataset.originalText = originalText;
                button.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                    Loading...
                `;
            } else {
                button.disabled = false;
                button.innerHTML = button.dataset.originalText || 'Continue';
            }
        }

        // Navigation toggle functionality from your existing code
        document.addEventListener("DOMContentLoaded", function() {
            // For main nav
            let toggler = document.querySelector("#custom-open-btn");
            let navbarCollapse = document.querySelector("#navbarNav");
            if (toggler && navbarCollapse) {
                toggler.addEventListener("click", function() {
                    navbarCollapse.classList.toggle("show");
                });
            }

            // For scrolled nav
            let togglerScrolled = document.querySelector("#custom-open-btn-scrolled");
            let navbarCollapseScrolled = document.querySelector("#navbarNavScrolled");
            if (togglerScrolled && navbarCollapseScrolled) {
                togglerScrolled.addEventListener("click", function() {
                    navbarCollapseScrolled.classList.toggle("show");
                });
            }

            // Track consultation progress for analytics
            if (typeof gtag !== 'undefined') {
                const currentStep = {{ isset($currentStep) ? $currentStep : 1 }};
                gtag('event', 'consultation_step_view', {
                    'step_number': currentStep,
                    'step_name': ['details', 'verification', 'bmi', 'questions', 'treatment'][currentStep - 1] || 'unknown'
                });
            }

            // Track consultation progress for Facebook Pixel
            if (typeof fbq !== 'undefined') {
                const currentStep = {{ isset($currentStep) ? $currentStep : 1 }};
                fbq('track', 'ConsultationProgress', {
                    step: currentStep,
                    content_name: 'Weight Loss Consultation'
                });
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
