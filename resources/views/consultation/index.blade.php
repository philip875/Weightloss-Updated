<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'myBMI - Professional Weight Loss Solutions')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #53C0CA;
            --primary-dark: #45a3ac;
            --secondary-color: #f8f9fa;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --text-dark: #2c3e50;
            --text-muted: #6c757d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: var(--text-dark);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
        }

        .progress-indicator {
            background: white;
            border-radius: 50px;
            padding: 1rem 2rem;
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
        }

        .progress-line.active {
            background: var(--primary-color);
        }

        .main-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            margin: 2rem 0;
        }

        .trustpilot-section {
            background: var(--secondary-color);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }

        .trustpilot-stars {
            color: #00b67a;
            font-size: 1.2rem;
            margin: 0.5rem 0;
        }

        .feature-list {
            list-style: none;
            padding: 0;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            margin: 1rem 0;
            color: var(--primary-color);
            font-weight: 500;
        }

        .feature-list li i {
            margin-right: 0.5rem;
            width: 20px;
        }

        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(83, 192, 202, 0.25);
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .page-section {
            display: none;
        }

        .page-section.active {
            display: block;
        }

        @media (max-width: 768px) {
            .main-card {
                margin: 1rem;
                border-radius: 15px;
            }

            .progress-indicator {
                padding: 1rem;
            }

            .progress-step {
                width: 50px;
                height: 50px;
                font-size: 0.9rem;
            }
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
        }

        @yield('additional-styles')
    </style>

    @yield('head-scripts')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('consultation.details') }}">
                <i class="fas fa-heartbeat me-2"></i>myBMI
            </a>
            <div class="d-flex align-items-center">
                @auth
                    <span class="text-muted me-3">Welcome, {{ Auth::user()->first_name }}</span>
                    <a href="{{ route('logout') }}" class="btn btn-outline-secondary btn-sm"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Progress Indicator -->
    <div class="container">
        <div class="progress-indicator">
            <div class="row align-items-center justify-content-center">
                <div class="col-2">
                    <div class="text-center">
                        <div class="progress-step {{ $currentStep >= 1 ? ($currentStep == 1 ? 'active' : 'completed') : '' }}" id="step-1">
                            <i class="fas fa-user"></i>
                        </div>
                        <small class="d-block mt-2 fw-bold">Your Details</small>
                    </div>
                </div>
                <div class="col-1">
                    <div class="progress-line {{ $currentStep > 1 ? 'active' : '' }}" id="line-1"></div>
                </div>
                <div class="col-2">
                    <div class="text-center">
                        <div class="progress-step {{ $currentStep >= 2 ? ($currentStep == 2 ? 'active' : 'completed') : '' }}" id="step-2">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <small class="d-block mt-2 fw-bold">Verification</small>
                    </div>
                </div>
                <div class="col-1">
                    <div class="progress-line {{ $currentStep > 2 ? 'active' : '' }}" id="line-2"></div>
                </div>
                <div class="col-2">
                    <div class="text-center">
                        <div class="progress-step {{ $currentStep >= 3 ? ($currentStep == 3 ? 'active' : 'completed') : '' }}" id="step-3">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <small class="d-block mt-2 fw-bold">BMI</small>
                    </div>
                </div>
                <div class="col-1">
                    <div class="progress-line {{ $currentStep > 3 ? 'active' : '' }}" id="line-3"></div>
                </div>
                <div class="col-2">
                    <div class="text-center">
                        <div class="progress-step {{ $currentStep >= 4 ? ($currentStep == 4 ? 'active' : 'completed') : '' }}" id="step-4">
                            <i class="fas fa-comments"></i>
                        </div>
                        <small class="d-block mt-2 fw-bold">Questions</small>
                    </div>
                </div>
                <div class="col-1">
                    <div class="progress-line {{ $currentStep > 4 ? 'active' : '' }}" id="line-4"></div>
                </div>
                <div class="col-2">
                    <div class="text-center">
                        <div class="progress-step {{ $currentStep >= 5 ? ($currentStep == 5 ? 'active' : 'completed') : '' }}" id="step-5">
                            <i class="fas fa-pills"></i>
                        </div>
                        <small class="d-block mt-2 fw-bold">Treatment</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toast-container"></div>

    <!-- Main Content -->
    <div class="container">
        @yield('content')
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Base JavaScript -->
    <script>
        // Global utility functions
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
            const formData = new FormData(form);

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
    </script>

    @yield('scripts')
</body>
</html>
