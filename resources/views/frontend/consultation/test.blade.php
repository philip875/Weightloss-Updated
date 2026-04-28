<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weight Loss Consultation</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('assets/images/avatars/apple-touch-icon.png') }}" type="image/png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* General Styles */
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main {
            padding: 40px 0;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .card-header {
            background-color: #53C0CA;
            color: white;
            padding: 15px;
        }

        /* Progress Bar */
        .progress-container {
            margin-bottom: 20px;
        }

        .progress {
            height: 8px;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .progress-bar {
            background-color: #53C0CA;
        }

        /* Form Steps */
        .form-step {
            display: none;
            padding: 20px;
        }

        .form-step.active {
            display: block;
        }

        /* Buttons */
        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .btn-custom {
            padding: 10px 25px;
            border-radius: 6px;
        }

        .btn-primary {
            background-color: #53C0CA;
            border-color: #53C0CA;
        }

        .btn-primary:hover {
            background-color: #45a8b0;
            border-color: #45a8b0;
        }

        /* Form Controls */
        .form-control {
            height: 50px;
            border-radius: 6px;
            padding: 10px 15px;
            margin-bottom: 15px;
        }

        /* Error Messages */
        .error-message {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 5px;
            display: none;
        }

        /* Product Selection */
        .product-card {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            position: relative;
            cursor: pointer;
            transition: all 0.3s;
        }

        .product-card:hover {
            border-color: #53C0CA;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .product-card.selected {
            border-color: #53C0CA;
            background-color: #f0f9fa;
        }

        .product-checkbox {
            position: absolute;
            opacity: 0;
        }

        .product-img-container {
            position: relative;
            margin-bottom: 15px;
            text-align: center;
        }

        .product-img {
            max-width: 100%;
            max-height: 150px;
            object-fit: contain;
        }

        .discount-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: #dc3545;
            color: white;
            font-size: 0.75rem;
            padding: 3px 8px;
            border-radius: 4px;
        }

        .product-name {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .product-price {
            font-weight: 600;
            color: #53C0CA;
        }

        .current-price {
            font-weight: 600;
            color: #53C0CA;
        }

        .old-price {
            text-decoration: line-through;
            color: #999;
            font-size: 0.85rem;
            margin-left: 8px;
        }

        /* Payment Methods */
        .payment-method-card {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .payment-method-card:hover {
            border-color: #53C0CA;
        }

        .payment-method-card.active {
            border-color: #53C0CA;
            background-color: #f0f9fa;
        }

        .payment-method-icon {
            font-size: 2rem;
            color: #53C0CA;
            margin-right: 15px;
        }

        /* Shipping Options */
        .shipping-option {
            margin-bottom: 15px;
            transition: all 0.3s;
        }

        .shipping-option:hover {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Order Summary */
        .order-summary {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
        }

        .order-totals {
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <main class="main">
        <div class="container" style="max-width: 650px;">
            <div class="card">
                <div class="card-header text-center">
                    <h3 class="mb-0">Your Weight Loss Journey</h3>
                </div>
                <div class="progress-container px-4 pt-4">
                    <div class="progress">
                        <div class="progress-bar" id="progress-bar" role="progressbar" style="width: 25%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="step-text d-flex justify-content-between mb-2">
                        <span class="current-step" id="current-step">Step 1 of 4</span>
                        <span class="step-name" id="step-name">Create Account</span>
                    </div>
                </div>
                <form id="consultationForm" method="POST" action="{{ route('website.consultation.test') }}">
                    @csrf

                    <!-- Step: Create Account -->
                    <div class="form-step active" id="step-account">
                        <h4>Create Your Account</h4>
                        <p>Set up your account to track your progress</p>
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            <div class="invalid-feedback">Please enter your name</div>
                        </div>
                        <div class="mb-3">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Your email" required>
                        </div>

                        <div class="mb-3 position-relative">
                            <label for="password">Password</label>
                            <div class="input-group">
                                <input type="password" id="password" name="password" class="form-control" placeholder="Create a password" required>
                                <button style="height: 50px" type="button" class="btn btn-outline-secondary toggle-password" onclick="togglePassword('password', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3 position-relative">
                            <label for="password_confirmation">Confirm Password</label>
                            <div class="input-group">
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm your password" required>
                                <button style="height: 50px" type="button" class="btn btn-outline-secondary toggle-password" onclick="togglePassword('password_confirmation', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="button-group">
                            <button type="button" class="btn btn-secondary btn-custom" disabled>Back</button>
                            <button type="button" class="btn btn-primary btn-custom" onclick="validateAccount()">Continue</button>
                        </div>
                    </div>

                    <!-- Step: Products -->
                    <div class="form-step" id="step-products">
                        <h4 class="section-title">Select Products</h4>
                        <p class="section-description">Choose one or multiple products for your order</p>

                        <div class="selected-products-summary mb-3" style="display: none;">
                            <span class="badge bg-primary"><span id="selected-count">0</span> products selected</span>
                        </div>

                        <div class="product-grid-container mb-4">
                            <div class="row row-cols-1 row-cols-md-3 g-3" id="products-grid">
                                @foreach($products as $product)
                                    <div class="col product-item"
                                         data-id="{{ $product->id }}"
                                         data-title="{{ $product->title }}"
                                         data-price="{{ $product->hasDiscount() ? $product->discounted_price : $product->price }}"
                                         data-original-price="{{ $product->price }}"
                                         data-has-discount="{{ $product->hasDiscount() ? 'true' : 'false' }}"
                                         data-discount-percentage="{{ $product->discount_percentage ?? 0 }}">
                                        <label class="product-card h-100 d-flex flex-column">
                                            <input type="checkbox" name="products[]" value="{{ $product->id }}" class="product-checkbox" onchange="updateSelectedProducts()">
                                            <span class="checkmark">
                                                <i class="fas fa-check"></i>
                                            </span>

                                            <div class="product-img-container">
                                                @if($product->hasDiscount())
                                                    <span class="discount-badge">{{ $product->discount_percentage }}% OFF</span>
                                                @endif
                                                @if($product->getMainImageAttribute())
                                                    <img src="{{ asset('storage/' . $product->getMainImageAttribute()->filepath) }}"
                                                         alt="{{ $product->title }}"
                                                         class="product-img"
                                                         loading="lazy">
                                                @else
                                                    <div class="product-img-placeholder">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="product-info">
                                                <h5 class="product-name">{{ $product->title }}</h5>

                                                @if($product->hasDiscount())
                                                <div class="product-price-wrapper">
                                                    <span class="current-price">${{ number_format($product->discounted_price, 2) }}</span>
                                                    <span class="old-price">${{ number_format($product->price, 2) }}</span>
                                                </div>
                                                @else
                                                <div class="product-price">${{ number_format($product->price, 2) }}</div>
                                                @endif
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div id="selected-products-table" class="mb-3" style="display: none;">
                            <h6 class="mb-3">Your Selected Products</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead>
                                        <tr>
                                            <th width="40"></th>
                                            <th>Product</th>
                                            <th class="text-end">Price</th>
                                            <th width="40"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="selected-products-list"></tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="2" class="text-end fw-bold">Total:</td>
                                            <td class="text-end fw-bold" id="products-total-price">$0.00</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <p id="products-error" class="error-message">Please select at least one product.</p>

                        <div id="product-data-container"></div>

                        <div class="button-group mt-4">
                            <button type="button" class="btn btn-secondary btn-custom" onclick="prevStep('products')">
                                <i class="fas fa-chevron-left"></i> Back
                            </button>
                            <button type="button" class="btn btn-primary btn-custom" onclick="validateProducts()">
                                Continue to Address <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Address Step -->
                    <div class="form-step" id="step-address">
                        <h4>Shipping Address</h4>
                        <p>Please provide your shipping details</p>

                        <div class="mb-3">
                            <label for="full_name">Full Name</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Your full name" required>
                        </div>

                        <div class="mb-3">
                            <label for="address_line1">Address Line 1</label>
                            <input type="text" id="address_line1" name="address_line1" class="form-control" placeholder="Street address" required>
                        </div>

                        <div class="mb-3">
                            <label for="address_line2">Address Line 2 (Optional)</label>
                            <input type="text" id="address_line2" name="address_line2" class="form-control" placeholder="Apartment, suite, etc.">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" class="form-control" placeholder="City" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="state">State/Province</label>
                                <input type="text" id="state" name="state" class="form-control" placeholder="State/Province" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="zip">Postal/Zip Code</label>
                                <input type="text" id="zip" name="zip" class="form-control" placeholder="Postal/Zip code" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="country">Country</label>
                                <select id="country" name="country" class="form-control" required>
                                    <option value="">Select Country</option>
                                    <option value="UK">United Kingdom</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="Phone number" required>
                        </div>

                        <div class="button-group">
                            <button type="button" class="btn btn-secondary btn-custom" onclick="prevStep('address')">Back</button>
                            <button type="button" class="btn btn-primary btn-custom" onclick="validateAddress()">Continue to Payment</button>
                        </div>
                    </div>

                    <!-- Payment Step -->
                    <div class="form-step" id="step-payment">
                        <div class="shipping-method mb-4">
                            <h5>Shipping Method</h5>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="shipping-option border rounded p-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="shipping_method" id="royal_mail_48" value="royal_mail_48" checked>
                                            <label class="form-check-label w-100" for="royal_mail_48">
                                                <div class="text-center mb-2">
                                                    <img src="{{ asset('front-end/assets/imgs/page/48-hours.jpg') }}" alt="Royal Mail Tracked 48" class="img-fluid" style="max-height: 80px;">
                                                </div>
                                                <div class="shipping-details">
                                                    <p class="fw-bold mb-1">Royal Mail Tracked 48 (£3.95)</p>
                                                    <p class="text-muted small mb-0">(3-5 working days)</p>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="shipping-option border rounded p-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="shipping_method" id="royal_mail_24" value="royal_mail_24">
                                            <label class="form-check-label w-100" for="royal_mail_24">
                                                <div class="text-center mb-2">
                                                    <img src="{{ asset('front-end/assets/imgs/page/24-hours.jpg') }}" alt="Royal Mail Tracked 24" class="img-fluid" style="max-height: 80px;">
                                                </div>
                                                <div class="shipping-details">
                                                    <p class="fw-bold mb-1">Royal Mail Tracked 24 (£4.95)</p>
                                                    <p class="text-muted small mb-0">(1-2 working days)</p>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h4>Payment Information</h4>
                        <p class="text-muted mb-4">Enter your payment details to complete your order</p>
                        @php
                            $initialAmount = 0;
                        @endphp

                        <super-checkout
                            amount="{{ $initialAmount }}"
                            data-amount-container="true"
                            checkout-session-token="{{ $checkoutSessionToken }}"
                            checkout-session-id="{{ $checkoutSessionId }}">
                        </super-checkout>

                        <!-- Order Summary Section -->
                        <div class="order-summary mb-4">
                            <h5>Order Summary</h5>
                            <div class="order-items" id="order-summary-items">
                                <!-- Will be populated with selected products -->
                            </div>
                            <div class="order-totals mt-3 pt-3 border-top">
                                <div class="d-flex justify-content-between">
                                    <span>Subtotal:</span>
                                    <span id="order-subtotal">£0.00</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Shipping:</span>
                                    <span id="order-shipping">£0.00</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Tax:</span>
                                    <span id="order-tax">£0.00</span>
                                </div>
                                <div class="d-flex justify-content-between fw-bold mt-2">
                                    <span>Total:</span>
                                    <span id="order-total">£0.00</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the <a href="#" target="_blank">Terms and Conditions</a> and
                                <a href="#" target="_blank">Privacy Policy</a>
                            </label>
                        </div>

                        <div class="button-group d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary btn-lg" onclick="prevStep('payment')">
                                <i class="fas fa-arrow-left me-2"></i>Back
                            </button>
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-lock me-2"></i>Complete Order
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.superpayments.com/js/payment.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      // Global variables
let currentStep = 'account';
let totalSteps = 3; // Changed from 4 to 3 (Account, Products, Address)

// Step names for progress indicator
let stepNames = {
    "account": "Create Account",
    "products": "Product Selection",
    "address": "Shipping Address"
};

// Toggle password visibility
function togglePassword(fieldId, toggleButton) {
    const input = document.getElementById(fieldId);
    const icon = toggleButton.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Navigate to next step
function nextStep(step) {
    // Hide current step
    const currentStepElement = document.getElementById(`step-${currentStep}`);
    if (currentStepElement) {
        currentStepElement.classList.remove('active');
    }

    // Show next step
    currentStep = step;
    const nextStepElement = document.getElementById(`step-${step}`);
    if (nextStepElement) {
        nextStepElement.classList.add('active');
    }

    // Update progress bar
    updateProgressBar();

    // Scroll to top
    window.scrollTo(0, 0);
}

// Navigate to previous step
function prevStep(currentStepStr) {
    const stepOrder = ['account', 'products', 'address'];
    const currentIndex = stepOrder.indexOf(currentStepStr);

    if (currentIndex > 0) {
        const prevStep = stepOrder[currentIndex - 1];
        nextStep(prevStep);
    }
}

// Update progress bar
function updateProgressBar() {
    const stepOrder = ['account', 'products', 'address'];
    const stepNumber = stepOrder.indexOf(currentStep) + 1;

    const progressPercentage = (stepNumber / totalSteps) * 100;
    const progressBar = document.getElementById('progress-bar');
    if (progressBar) {
        progressBar.style.width = `${progressPercentage}%`;
    }

    // Update step text
    const currentStepEl = document.getElementById('current-step');
    if (currentStepEl) {
        currentStepEl.textContent = `Step ${stepNumber} of ${totalSteps}`;
    }

    // Update step name
    const stepName = stepNames[currentStep] || "Step";
    const stepNameEl = document.getElementById('step-name');
    if (stepNameEl) {
        stepNameEl.textContent = stepName;
    }
}

// Form validation functions
function validateAccount() {
    const accountForm = document.getElementById('step-account');
    const name = accountForm.querySelector('#name');
    const email = accountForm.querySelector('#email');
    const password = accountForm.querySelector('#password');
    const confirmPassword = accountForm.querySelector('#password_confirmation');
    let isValid = true;

    // Basic client-side validation
    if (!name.value || name.value.trim() === '') {
        name.classList.add('is-invalid');
        isValid = false;
    } else {
        name.classList.remove('is-invalid');
    }

    if (!email.value || !email.value.includes('@')) {
        email.classList.add('is-invalid');
        isValid = false;
    } else {
        email.classList.remove('is-invalid');
    }

    if (!password.value || password.value.length < 8) {
        password.classList.add('is-invalid');
        isValid = false;
    } else {
        password.classList.remove('is-invalid');
    }

    if (password.value !== confirmPassword.value) {
        confirmPassword.classList.add('is-invalid');
        isValid = false;
    } else {
        confirmPassword.classList.remove('is-invalid');
    }

    if (isValid) {
        // Store user info in localStorage
        const userInfo = {
            name: name.value,
            email: email.value
        };
        localStorage.setItem('consultationUserInfo', JSON.stringify(userInfo));

        // Go to products step
        nextStep('products');
    }
}

function validateProducts() {
    const productsSelected = document.querySelectorAll('#step-products input[type="checkbox"]:checked');

    if (productsSelected.length === 0) {
        document.getElementById('products-error').style.display = 'block';
        return;
    }

    document.getElementById('products-error').style.display = 'none';
    nextStep('address');

    // Update order summary immediately
    updateOrderSummary();
}

function validateAddress() {
    const addressForm = document.getElementById('step-address');
    const requiredInputs = addressForm.querySelectorAll('input[required], select[required]');
    let isValid = true;

    // Check if all required fields are filled
    requiredInputs.forEach(input => {
        if (!input.value) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });

    // Check if terms are accepted
    // const termsInput = document.querySelector('input[name="terms"]');
    // if (termsInput && !termsInput.checked) {
    //     alert('Please accept the Terms and Conditions to continue.');
    //     return;
    // }

    // If valid, prepare and submit the form directly
    if (isValid) {
        // Update order summary one last time
        updateOrderSummary();

        // Show loading state on submit button
        const submitButton = document.querySelector('#step-address button[type="submit"]');
        if (submitButton) {
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            submitButton.disabled = true;
        }

        // Submit the form
        document.getElementById('consultationForm').submit();
    }
}

// Update selected products
function updateSelectedProducts() {
    const selectedProducts = document.querySelectorAll('.product-checkbox:checked');
    const selectedCount = selectedProducts.length;

    // Update counter
    document.getElementById('selected-count').textContent = selectedCount;
    document.querySelector('.selected-products-summary').style.display = selectedCount > 0 ? 'block' : 'none';

    // Update selected products list
    const productsList = document.getElementById('selected-products-list');
    if (!productsList) return;

    let productsHTML = '';
    let totalPrice = 0;

    selectedProducts.forEach(checkbox => {
        const productCard = checkbox.closest('.product-item');
        if (!productCard) return;

        const productId = productCard.dataset.id;
        const productTitle = productCard.dataset.title;
        const productPrice = parseFloat(productCard.dataset.price);

        productsHTML += `
            <tr>
                <td><img src="${productCard.querySelector('.product-img')?.src || ''}" width="30" height="30" alt=""></td>
                <td>${productTitle}</td>
                <td class="text-end">${productPrice.toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeProduct('${productId}')">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            </tr>
        `;

        totalPrice += productPrice;
    });

    productsList.innerHTML = productsHTML;
    document.getElementById('products-total-price').textContent = `${totalPrice.toFixed(2)}`;

    // Show/hide table
    document.getElementById('selected-products-table').style.display = selectedCount > 0 ? 'block' : 'none';

    // Create hidden inputs for products
    updateHiddenProductInputs(selectedProducts);
}

// Create hidden inputs for selected products
function updateHiddenProductInputs(selectedProducts) {
    const container = document.getElementById('product-data-container');
    if (!container) return;

    // Clear existing inputs
    container.innerHTML = '';

    // Create hidden inputs for each product
    selectedProducts.forEach((checkbox, index) => {
        const productCard = checkbox.closest('.product-item');
        if (!productCard) return;

        const productId = productCard.dataset.id;
        const productTitle = productCard.dataset.title;
        const productPrice = productCard.dataset.price;

        // Create hidden inputs
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = `product_data[${index}][id]`;
        idInput.value = productId;

        const titleInput = document.createElement('input');
        titleInput.type = 'hidden';
        titleInput.name = `product_data[${index}][title]`;
        titleInput.value = productTitle;

        const priceInput = document.createElement('input');
        priceInput.type = 'hidden';
        priceInput.name = `product_data[${index}][price]`;
        priceInput.value = productPrice;

        // Append to container
        container.appendChild(idInput);
        container.appendChild(titleInput);
        container.appendChild(priceInput);
    });
}

// Remove product from selection
function removeProduct(productId) {
    const checkbox = document.querySelector(`.product-item[data-id="${productId}"] .product-checkbox`);
    if (checkbox) {
        checkbox.checked = false;
        const productCard = checkbox.closest('.product-card');
        if (productCard) {
            productCard.classList.remove('selected');
        }
        updateSelectedProducts();
    }
}

// Update order summary
function updateOrderSummary() {
    const selectedProducts = document.querySelectorAll('.product-checkbox:checked');
    const orderItems = document.getElementById('order-summary-items');
    if (!orderItems) return;

    let itemsHTML = '';
    let subtotal = 0;

    selectedProducts.forEach(checkbox => {
        const productCard = checkbox.closest('.product-item');
        if (!productCard) return;

        const productTitle = productCard.dataset.title;
        const productPrice = parseFloat(productCard.dataset.price);

        itemsHTML += `
            <div class="d-flex justify-content-between mb-2">
                <span>${productTitle}</span>
                <span>£${productPrice.toFixed(2)}</span>
            </div>
        `;

        subtotal += productPrice;
    });

    // Add items to order summary
    if (orderItems) {
        orderItems.innerHTML = itemsHTML;
    }

    // Calculate shipping cost based on selected method
    const shippingMethod = document.querySelector('input[name="shipping_method"]:checked');
    const shippingCost = shippingMethod && shippingMethod.value === 'royal_mail_24' ? 4.95 : 3.95;

    // Calculate tax (for example, 20% VAT)
    const taxRate = 0.20;
    const tax = subtotal * taxRate;

    // Calculate total
    const total = subtotal + shippingCost + tax;

    // Update order summary totals
    const orderSubtotalEl = document.getElementById('order-subtotal');
    const orderShippingEl = document.getElementById('order-shipping');
    const orderTaxEl = document.getElementById('order-tax');
    const orderTotalEl = document.getElementById('order-total');

    if (orderSubtotalEl) orderSubtotalEl.textContent = `£${subtotal.toFixed(2)}`;
    if (orderShippingEl) orderShippingEl.textContent = `£${shippingCost.toFixed(2)}`;
    if (orderTaxEl) orderTaxEl.textContent = `£${tax.toFixed(2)}`;
    if (orderTotalEl) orderTotalEl.textContent = `£${total.toFixed(2)}`;

    // Update hidden form fields for submission
    const form = document.getElementById('consultationForm');
    if (form) {
        // Create hidden inputs if they don't exist
        // Order Subtotal
        let orderSubtotalInput = form.querySelector('input[name="order_subtotal"]');
        if (!orderSubtotalInput) {
            orderSubtotalInput = document.createElement('input');
            orderSubtotalInput.type = 'hidden';
            orderSubtotalInput.name = 'order_subtotal';
            form.appendChild(orderSubtotalInput);
        }
        orderSubtotalInput.value = subtotal.toFixed(2);

        // Order Shipping
        let orderShippingInput = form.querySelector('input[name="order_shipping"]');
        if (!orderShippingInput) {
            orderShippingInput = document.createElement('input');
            orderShippingInput.type = 'hidden';
            orderShippingInput.name = 'order_shipping';
            form.appendChild(orderShippingInput);
        }
        orderShippingInput.value = shippingCost.toFixed(2);

        // Order Tax
        let orderTaxInput = form.querySelector('input[name="order_tax"]');
        if (!orderTaxInput) {
            orderTaxInput = document.createElement('input');
            orderTaxInput.type = 'hidden';
            orderTaxInput.name = 'order_tax';
            form.appendChild(orderTaxInput);
        }
        orderTaxInput.value = tax.toFixed(2);

        // Order Total
        let orderTotalInput = form.querySelector('input[name="order_total"]');
        if (!orderTotalInput) {
            orderTotalInput = document.createElement('input');
            orderTotalInput.type = 'hidden';
            orderTotalInput.name = 'order_total';
            form.appendChild(orderTotalInput);
        }
        orderTotalInput.value = total.toFixed(2);

        // Create cart_data hidden input with JSON format
        let cartDataInput = form.querySelector('input[name="cart_data"]');
        if (!cartDataInput) {
            cartDataInput = document.createElement('input');
            cartDataInput.type = 'hidden';
            cartDataInput.name = 'cart_data';
            form.appendChild(cartDataInput);
        }

        // Prepare cart data
        const cartData = {
            products: Array.from(selectedProducts).map(checkbox => {
                const productCard = checkbox.closest('.product-item');
                return {
                    id: productCard.dataset.id,
                    title: productCard.dataset.title,
                    price: parseFloat(productCard.dataset.price),
                    quantity: 1
                };
            }),
            summary: {
                subtotal: subtotal,
                shipping: shippingCost,
                tax: tax,
                total: total
            }
        };

        cartDataInput.value = JSON.stringify(cartData);
    }
}

// Initialize product selection and shipping method handlers
document.addEventListener("DOMContentLoaded", function() {
    // Handle product card clicks
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.addEventListener('click', function(event) {
            // Prevent default behavior
            event.preventDefault();

            // Get the checkbox input
            const input = this.querySelector('input[type="checkbox"]');
            if (!input) return;

            // Toggle checked state
            input.checked = !input.checked;

            // Toggle selected class
            if (input.checked) {
                this.classList.add('selected');
            } else {
                this.classList.remove('selected');
            }

            // Update product selection
            updateSelectedProducts();
        });
    });

    // Handle shipping method changes
    const shippingOptions = document.querySelectorAll('input[name="shipping_method"]');
    shippingOptions.forEach(option => {
        option.addEventListener('change', function() {
            updateOrderSummary();
        });
    });

    // Update progress on page load
    updateProgressBar();

    // Fix missing checkmark styles
    const style = document.createElement('style');
    style.textContent = `
        .checkmark {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 20px;
            height: 20px;
            background-color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ddd;
            color: transparent;
            font-size: 12px;
        }

        .product-card.selected .checkmark {
            background-color: #53C0CA;
            border-color: #53C0CA;
            color: white;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            padding-right: calc(1.5em + 0.75rem);
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }

        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }

        .is-invalid ~ .invalid-feedback {
            display: block;
        }
    `;
    document.head.appendChild(style);
});

    </script>
