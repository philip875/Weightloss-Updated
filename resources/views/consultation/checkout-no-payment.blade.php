@extends('consultation.layout')

@section('title', 'Checkout - myBMI Consultation')

@section('additional-styles')
<style>
    .checkout-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 15px; /* Add padding for mobile */
    }

    .checkout-section {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .section-header {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e9ecef;
    }

    .section-header i {
        background: var(--primary-color);
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
    }

    .section-header h4 {
        margin: 0;
        color: var(--heading-color);
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #e9ecef;
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .order-item-info h6 {
        margin: 0 0 0.25rem 0;
        color: var(--text-dark);
        font-weight: 600;
    }

    .order-item-details {
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    .order-item-price {
        font-weight: 700;
        color: var(--primary-color);
        font-size: 1.1rem;
    }

    .order-total {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-color);
        padding-top: 1rem;
        border-top: 2px solid var(--primary-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .shipping-options {
        margin-top: 1.5rem;
    }

    .shipping-option {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .shipping-option:hover {
        border-color: var(--primary-color);
        background: rgba(83, 192, 202, 0.05);
    }

    .shipping-option.selected {
        border-color: var(--primary-color);
        background: rgba(83, 192, 202, 0.1);
    }

    .shipping-option-selector {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 20px;
        height: 20px;
        border: 2px solid #e9ecef;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .shipping-option.selected .shipping-option-selector {
        border-color: var(--primary-color);
        background: var(--primary-color);
        color: white;
    }

    .shipping-option-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
        padding-right: 2.5rem;
    }

    .shipping-option-title {
        font-weight: 600;
        color: var(--text-dark);
    }

    .shipping-option-price {
        font-weight: 700;
        color: var(--primary-color);
    }

    .shipping-option-description {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin: 0;
        padding-right: 2.5rem;
    }

    /* Discount Section Styles */
    .discount-section {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1.5rem;
        margin-top: 1rem;
        border: 1px solid #e9ecef;
    }

    .discount-input-group {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .discount-input {
        flex: 1;
        padding: 0.75rem;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        font-size: 0.9rem;
        transition: border-color 0.3s ease;
    }

    .discount-input:focus {
        outline: none;
        border-color: var(--primary-color);
    }

    .discount-btn {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .discount-btn:hover {
        background: #4a9aa8;
        transform: translateY(-1px);
    }

    .discount-btn:disabled {
        background: #ccc;
        cursor: not-allowed;
        transform: none;
    }

    .discount-message {
        padding: 0.75rem;
        border-radius: 6px;
        font-size: 0.9rem;
        margin-top: 0.5rem;
    }

    .discount-message.success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .discount-message.error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .applied-discount {
        background: #d4edda;
        border: 1px solid #c3e6cb;
        border-radius: 8px;
        padding: 1rem;
        margin-top: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .applied-discount-info {
        color: #155724;
    }

    .applied-discount-info strong {
        font-weight: 600;
    }

    .remove-discount-btn {
        background: #dc3545;
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .remove-discount-btn:hover {
        background: #c82333;
    }

    .shipping-required-notice {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        text-align: center;
        display: none; /* Hidden by default since we'll auto-select standard shipping */
    }

    .shipping-required-notice i {
        color: #856404;
        margin-right: 0.5rem;
    }

    .place-order-button {
        background: linear-gradient(135deg, var(--primary-color), #4a9aa8);
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 10px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 1.5rem;
        box-shadow: 0 4px 15px rgba(83, 192, 202, 0.3);
    }

    .place-order-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(83, 192, 202, 0.4);
    }

    .place-order-button:active {
        transform: translateY(0);
    }

    .place-order-button:disabled {
        background: #ccc;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .place-order-button:disabled:hover {
        transform: none;
        box-shadow: none;
    }

    .place-order-button i {
        margin-right: 0.5rem;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
        .checkout-container {
            padding: 0 10px; /* Reduced padding for mobile */
            margin: 0;
        }

        .shipping-option-selector{
            right:-5px !important;
        }
        .checkout-section {
            padding: 1.5rem 1rem; /* Reduced padding */
            margin-bottom: 1.5rem;
            border-radius: 10px;
        }

        .section-header {
            flex-direction: column;
            text-align: center;
        }

        .section-header i {
            margin-right: 0;
            margin-bottom: 0.5rem;
        }

        .order-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .order-item-price {
            align-self: flex-end;
        }

        .shipping-option-header,
        .shipping-option-description {
            padding-right: 0;
        }

        .discount-input-group {
            flex-direction: column;
        }

        .discount-btn {
            width: 100%;
        }

        .applied-discount {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        /* Mobile header navigation */
        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }

        .d-flex.justify-content-between > div:last-child {
            display: none; /* Hide spacer on mobile */
        }
    }

    .checkout-section {
        background-color: #f9f9f9;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        border: 1px solid #eee;
    }

    .section-header {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
    }

    .shipping-address-form .form-control {
        border-radius: 6px;
        box-shadow: none;
        border: 1px solid #ccc;
        transition: border-color 0.2s ease-in-out;
    }

    .shipping-address-form .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.1rem rgba(0, 123, 255, 0.25);
    }

    .shipping-address-form label {
        font-weight: 500;
        color: #444;
    }

    .order-confirmation-section {
        background: #e8f5e8;
        border: 2px solid #28a745;
        border-radius: 15px;
        padding: 2rem;
        margin-top: 2rem;
        text-align: center;
    }

    .order-confirmation-section h5 {
        color: #28a745;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .order-confirmation-section p {
        color: #155724;
        margin-bottom: 0;
    }
</style>
@endsection

@section('content')
<?php $currentStep = 7; ?>

<div class="checkout-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('consultation.products') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i> Back to Products
        </a>
        <h2 class="mb-0">Checkout (No Payment)</h2>
        <div style="width: 140px;"></div> <!-- Spacer -->
    </div>

    <!-- Order Summary Section -->
    <div class="checkout-section">
        <div class="section-header">
            <i class="fas fa-shopping-cart"></i>
            <h4>Order Summary</h4>
        </div>
        <div id="order-summary">
            <div class="text-center py-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Loading order summary...</p>
            </div>
        </div>

        <!-- Discount Section -->
        <div class="discount-section">
            <h6 class="mb-3">
                <i class="fas fa-tag me-2"></i>
                Have a discount code?
            </h6>

            <div id="discount-form">
                <div class="discount-input-group">
                    <input type="text"
                           id="discount-code"
                           class="discount-input"
                           placeholder="Enter discount code"
                           maxlength="50">
                    <button type="button"
                            id="apply-discount-btn"
                            class="discount-btn"
                            onclick="applyDiscount()">
                        Apply
                    </button>
                </div>
                <div id="discount-message"></div>
            </div>

            <div id="applied-discount" class="applied-discount" style="display: none;">
                <div class="applied-discount-info">
                    <strong id="applied-discount-text"></strong>
                    <div id="applied-discount-amount"></div>
                </div>
                <button type="button"
                        class="remove-discount-btn"
                        onclick="removeDiscount()">
                    Remove
                </button>
            </div>
        </div>
    </div>

    <!-- Shipping Options Section -->
    <div class="checkout-section">
        <div class="section-header">
            <i class="fas fa-truck"></i>
            <h4>Shipping Options</h4>
        </div>

        <div class="shipping-required-notice" id="shipping-notice">
            <i class="fas fa-info-circle"></i>
            Please select a shipping option to continue
        </div>

        <div class="shipping-options">
            <div class="shipping-option selected" data-shipping="standard" onclick="selectShipping('standard')">
                <div class="shipping-option-selector">
                    <i class="fas fa-check" style="display: block; font-size: 10px;"></i>
                </div>
                <div class="shipping-option-header">
                    <div class="shipping-option-title">Standard Delivery</div>
                    <div class="shipping-option-price">£3.95</div>
                </div>
                <p class="shipping-option-description">3-5 working days delivery</p>
            </div>

            <div class="shipping-option" data-shipping="royal_mail_24" onclick="selectShipping('royal_mail_24')">
                <div class="shipping-option-selector">
                    <i class="fas fa-check" style="display: none; font-size: 10px;"></i>
                </div>
                <div class="shipping-option-header">
                    <div class="shipping-option-title">Royal Mail 24</div>
                    <div class="shipping-option-price">£4.95</div>
                </div>
                <p class="shipping-option-description">Next working day delivery</p>
            </div>
        </div>
    </div>

    <!-- Shipping Address Section -->
    <div class="checkout-section mt-4">
        <div class="section-header mb-3 d-flex align-items-center">
            <i class="fas fa-address-card me-2"></i>
            <h4 class="mb-0">Shipping Address</h4>
        </div>

        <form class="shipping-address-form">
            <div class="mb-3">
                <label for="shipping-address1" class="form-label">Address Line 1</label>
                <input type="text" class="form-control" id="shipping-address1" name="shipping_address1" placeholder="Address Line 1" required>
            </div>
            <div class="mb-3">
                <label for="shipping-address2" class="form-label">Address Line 2 (Optional)</label>
                <input type="text" class="form-control" id="shipping-address2" name="shipping_address2" placeholder="Address Line 2">
            </div>
            <div class="mb-3">
                <label for="shipping-city" class="form-label">Country</label>
                <input type="text" class="form-control" id="shipping-country" name="shipping_country" placeholder="Country" value="UK"  readonly>
            </div>
            <div class="mb-3">
                <label for="shipping-city" class="form-label">City</label>
                <input type="text" class="form-control" id="shipping-city" name="shipping_city" placeholder="City" required>
            </div>
            <div class="mb-3">
                <label for="shipping-postal" class="form-label">Postal Code</label>
                <input type="text" class="form-control" id="shipping-postal" name="shipping_postal" placeholder="Postal Code" required>
            </div>
            <div class="mb-3">
                <label for="shipping-phone" class="form-label">Phone Number</label>
                <input type="text" class="form-control" id="shipping-phone" name="shipping_phone" placeholder="Phone Number" required>
            </div>
        </form>
    </div>

    <!-- Order Confirmation Section -->
    <div class="checkout-section">
        <div class="section-header">
            <i class="fas fa-check-circle"></i>
            <h4>Order Confirmation</h4>
        </div>

        <div class="order-confirmation-section">
            <h5><i class="fas fa-info-circle me-2"></i>Order Without Payment</h5>
            <p>This order will be processed without payment.</p>
        </div>

        <!-- Place Order Button -->
        <button class="place-order-button" id="place-order-button" onclick="handlePlaceOrderClicked()" disabled>
            <i class="fas fa-check"></i>
            Submit Order (No Payment)
        </button>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let selectedShipping = 'standard'; // Default to standard shipping
    let orderData = null;
    let appliedDiscount = null;

    // Initialize with standard shipping selected
    loadOrderSummary();
    enablePlaceOrderButton();

    async function loadOrderSummary() {
        try {
            const result = await apiCall('/api/consultation/order-summary', 'POST', {
                shipping_method: selectedShipping || 'standard',
                discount_code: appliedDiscount ? appliedDiscount.code : null
            });

            if (result.success) {
                orderData = result.order_summary;
                renderOrderSummary(orderData);
                enablePlaceOrderButton();
            } else {
                throw new Error(result.message || 'Failed to load order summary');
            }
        } catch (error) {
            console.error('Error loading order summary:', error);
            document.getElementById('order-summary').innerHTML = `
                <div class="alert alert-danger">
                    <p>Failed to load order summary. Please try again.</p>
                    <button class="btn btn-primary btn-sm" onclick="window.location.reload()">
                        Refresh Page
                    </button>
                </div>
            `;
        }
    }

    function selectShipping(shippingMethod) {
        selectedShipping = shippingMethod;

        // Update UI
        document.querySelectorAll('.shipping-option').forEach(option => {
            option.classList.remove('selected');
            option.querySelector('.shipping-option-selector i').style.display = 'none';
        });

        const selectedOption = document.querySelector(`[data-shipping="${shippingMethod}"]`);
        selectedOption.classList.add('selected');
        selectedOption.querySelector('.shipping-option-selector i').style.display = 'block';

        // Hide shipping notice
        document.getElementById('shipping-notice').style.display = 'none';

        // Reload order summary with new shipping
        loadOrderSummary();
    }

    function renderOrderSummary(orderSummary) {
        const summaryHTML = orderSummary.items.map(item => `
            <div class="order-item">
                <div class="order-item-info">
                    <h6>${item.name}</h6>
                    <div class="order-item-details">Qty: ${item.quantity} - Monthly supply</div>
                </div>
                <div class="order-item-price">£${item.subtotal.toFixed(2)}</div>
            </div>
        `).join('');

        let totalHTML = `
            <div class="order-item">
                <div class="order-item-info">
                    <h6>Subtotal:</h6>
                </div>
                <div class="order-item-price">£${orderSummary.subtotal.toFixed(2)}</div>
            </div>
        `;

        // Add discount line if applied
        if (appliedDiscount) {
            totalHTML += `
                <div class="order-item">
                    <div class="order-item-info">
                        <h6>Discount (${appliedDiscount.code}):</h6>
                    </div>
                    <div class="order-item-price" style="color: #28a745;">-£${appliedDiscount.discount_amount.toFixed(2)}</div>
                </div>
            `;
        }

        totalHTML += `
            <div class="order-item">
                <div class="order-item-info">
                    <h6>Shipping (${orderSummary.shipping_method}):</h6>
                </div>
                <div class="order-item-price">£${orderSummary.shipping_cost.toFixed(2)}</div>
            </div>
            <div class="order-total">
                <div>Total:</div>
                <div>£${(orderSummary.total - (appliedDiscount ? appliedDiscount.discount_amount : 0)).toFixed(2)}</div>
            </div>
        `;

        document.getElementById('order-summary').innerHTML = summaryHTML + totalHTML;
    }

    function enablePlaceOrderButton() {
        if (orderData && selectedShipping) {
            const placeOrderButton = document.getElementById('place-order-button');
            placeOrderButton.disabled = false;
            placeOrderButton.innerHTML = '<i class="fas fa-check"></i> Submit Order (No Payment)';
        }
    }

    window.applyDiscount = async function() {
        const discountCode = document.getElementById('discount-code').value.trim();
        const applyBtn = document.getElementById('apply-discount-btn');
        const messageDiv = document.getElementById('discount-message');

        if (!discountCode) {
            showDiscountMessage('Please enter a discount code.', 'error');
            return;
        }

        if (!orderData) {
            showDiscountMessage('Please wait for order summary to load.', 'error');
            return;
        }

        // Disable button and show loading
        applyBtn.disabled = true;
        applyBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Applying...';

        try {
            const response = await fetch('/validate-discount', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    code: discountCode,
                    order_amount: orderData.subtotal // Use subtotal before shipping
                })
            });

            const result = await response.json();

            // Modified validation check to handle both response formats
            if (result.valid || result.success) {
                appliedDiscount = {
                    code: discountCode,
                    type: result.type || 'fixed_amount', // Default to fixed_amount if not specified
                    value: parseFloat(result.value) || 0, // Ensure numeric value
                    discount_amount: parseFloat(result.discount_amount) || 0 // Ensure numeric value
                };

                // Show applied discount UI
                showAppliedDiscount(appliedDiscount);
                hideDiscountForm();

                // Refresh order summary
                loadOrderSummary();

                showDiscountMessage(result.success || 'Discount applied successfully!', 'success');
            } else {
                showDiscountMessage(result.message || 'Invalid discount code', 'error');
            }
        } catch (error) {
            console.error('Discount validation error:', error);
            showDiscountMessage('Failed to validate discount. Please try again.', 'error');
        } finally {
            // Re-enable button
            applyBtn.disabled = false;
            applyBtn.innerHTML = 'Apply';
        }
    };

    window.removeDiscount = function() {
        appliedDiscount = null;

        // Hide applied discount UI
        document.getElementById('applied-discount').style.display = 'none';
        showDiscountForm();

        // Clear discount code input
        document.getElementById('discount-code').value = '';

        // Clear any messages
        document.getElementById('discount-message').innerHTML = '';

        // Refresh order summary
        loadOrderSummary();
    };

    function showDiscountMessage(message, type) {
        const messageDiv = document.getElementById('discount-message');
        messageDiv.innerHTML = `<div class="discount-message ${type}">${message}</div>`;

        // Auto-hide success messages after 3 seconds
        if (type === 'success') {
            setTimeout(() => {
                messageDiv.innerHTML = '';
            }, 3000);
        }
    }

    function showAppliedDiscount(discount) {
        const appliedDiv = document.getElementById('applied-discount');
        const textElement = document.getElementById('applied-discount-text');
        const amountElement = document.getElementById('applied-discount-amount');

        textElement.textContent = `Discount Code: ${discount.code}`;
        amountElement.textContent = `You saved £${discount.discount_amount.toFixed(2)}`;

        appliedDiv.style.display = 'flex';
    }

    function hideDiscountForm() {
        document.getElementById('discount-form').style.display = 'none';
    }

    function showDiscountForm() {
        document.getElementById('discount-form').style.display = 'block';
    }

    // Place Order Button Handler (No Payment)
    window.handlePlaceOrderClicked = async function() {
        if (!selectedShipping) {
            showToast('Please select a shipping option first', 'error');
            return;
        }

        // Validate shipping address
        const requiredFields = ['shipping-address1', 'shipping-city', 'shipping-postal', 'shipping-phone'];
        let isValid = true;

        requiredFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (!field.value.trim()) {
                field.style.borderColor = '#dc3545';
                isValid = false;
            } else {
                field.style.borderColor = '#ccc';
            }
        });

        if (!isValid) {
            showToast('Please fill in all required shipping address fields', 'error');
            return;
        }

        const placeOrderButton = document.getElementById('place-order-button');
        placeOrderButton.disabled = true;
        placeOrderButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

        try {
            await handleOrderSubmission();
        } catch (error) {
            console.error('Place order error:', error);
            showToast(error.message || 'Failed to submit order. Please try again.', 'error');

            placeOrderButton.disabled = false;
            placeOrderButton.innerHTML = '<i class="fas fa-check"></i> Submit Order (No Payment)';
        }
    };

    async function handleOrderSubmission() {
        try {
            showToast('Processing your order...', 'success');

            console.log('Processing order without payment');

            const getShippingCost = (method) => {
                switch(method) {
                    case 'royal_mail_24':
                        return 4.95;
                    case 'standard':
                    default:
                        return 3.95;
                }
            };

            const shippingCost = getShippingCost(selectedShipping);
            const subtotal = orderData ? (orderData.total - shippingCost) : 0;
            const discountAmount = appliedDiscount ? appliedDiscount.discount_amount : 0;
            const finalTotal = orderData.total - discountAmount;

            const orderPayload = {
                shipping_method: selectedShipping,
                payment_data: {
                    status: 'PENDING',
                    payment_id: null,
                    transaction_id: null,
                    amount: finalTotal * 100, // Amount in pence
                    currency: 'GBP',
                    payment_method: 'manual',
                    provider: 'manual',
                    created_at: new Date().toISOString(),
                    raw_response: { status: 'no_payment_required' }
                },
                customer_info: {
                    firstName: '{{ auth()->user()->first_name ?? "" }}',
                    lastName: '{{ auth()->user()->last_name ?? "" }}',
                    email: '{{ auth()->user()->email ?? "" }}',
                    phoneNumber: '{{ auth()->user()->phone ?? "" }}'
                },
                shipping_address: {
                    address1: document.getElementById('shipping-address1').value,
                    address2: document.getElementById('shipping-address2').value,
                    city: document.getElementById('shipping-city').value,
                    postal_code: document.getElementById('shipping-postal').value,
                    phone: document.getElementById('shipping-phone').value,
                    country: document.getElementById('shipping-country').value
                },
                discount_data: appliedDiscount ? {
                    code: appliedDiscount.code,
                    type: appliedDiscount.type,
                    value: appliedDiscount.value,
                    discount_amount: appliedDiscount.discount_amount
                } : null,
                order_total: finalTotal,
                subtotal: subtotal,
                shipping_cost: shippingCost,
                discount_amount: discountAmount,
                shipping_method_display: selectedShipping === 'royal_mail_24' ? 'Royal Mail 24' : 'Standard Delivery',
                no_payment: true // Flag to indicate this is a no-payment order
            };

            console.log('Sending order payload:', orderPayload);

            const result = await apiCall('/api/consultation/process-order', 'POST', orderPayload);

            if (result.success) {
                showToast('Order submitted successfully!', 'success');

                setTimeout(() => {
                    window.location.href = result.redirect_url || '/consultation/complete';
                }, 2000);
            } else {
                throw new Error(result.message || 'Failed to process order');
            }
        } catch (error) {
            console.error('Order processing error:', error);
            showToast('Failed to submit order. Please contact support.', 'error');

            const placeOrderButton = document.getElementById('place-order-button');
            placeOrderButton.disabled = false;
            placeOrderButton.innerHTML = '<i class="fas fa-check"></i> Submit Order (No Payment)';
        }
    }

    // Handle Enter key press in discount input
    document.getElementById('discount-code').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            applyDiscount();
        }
    });

    // Make functions globally accessible
    window.selectShipping = selectShipping;
});
</script>
@endsection
