@extends('consultation.layout')

@section('title', 'Treatment Selection - myBMI Consultation')

@section('additional-styles')
<style>
    /* Package Selection Styles */
    .packages-section {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .treatment-type-selector {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        justify-content: center;
    }

    .treatment-type-btn {
        padding: 0.75rem 2rem;
        border: 2px solid #e9ecef;
        border-radius: 25px;
        background: white;
        color: var(--text-muted);
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .treatment-type-btn.active {
        border-color: var(--primary-color);
        background: var(--primary-color);
        color: white;
    }

    .packages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .package-card {
        border: 2px solid #e9ecef;
        border-radius: 15px;
        padding: 1.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        text-align: center;
        background: white;
        min-height: 320px;
        display: flex;
        flex-direction: column;
    }

    .package-card:hover {
        border-color: var(--primary-color);
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .package-card.selected {
        border-color: var(--primary-color);
        background: rgba(83, 192, 202, 0.05);
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(83, 192, 202, 0.2);
    }

    .package-selector {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 28px;
        height: 28px;
        border: 2px solid #e9ecef;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .package-card.selected .package-selector {
        border-color: var(--primary-color);
        background: var(--primary-color);
        color: white;
    }

    .package-badge {
        position: absolute;
        top: -8px;
        left: 50%;
        transform: translateX(-50%);
        background: var(--primary-color);
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .package-badge.starter {
        background: var(--success-color);
    }

    .package-badge.maintenance {
        background: #6f42c1;
    }

    .package-icon {
        font-size: 2.5rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .package-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
    }

    .package-dosage {
        color: var(--primary-color);
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .package-duration {
        color: var(--text-muted);
        font-size: 0.85rem;
        margin-bottom: 1rem;
        font-weight: 500;
    }

    .package-description {
        color: var(--text-muted);
        font-size: 0.85rem;
        line-height: 1.4;
        margin-bottom: 1.5rem;
        flex-grow: 1;
    }

    .package-features {
        list-style: none;
        padding: 0;
        margin: 1rem 0;
        text-align: left;
    }

    .package-features li {
        display: flex;
        align-items: center;
        margin: 0.5rem 0;
        font-size: 0.8rem;
        color: var(--text-dark);
    }

    .package-features li i {
        margin-right: 0.5rem;
        color: var(--success-color);
        width: 14px;
        font-size: 12px;
    }

    .package-price-display {
        background: linear-gradient(135deg, rgba(83, 192, 202, 0.1), rgba(83, 192, 202, 0.05));
        border-radius: 12px;
        padding: 1rem;
        margin-top: auto;
        border: 1px solid rgba(83, 192, 202, 0.2);
    }

    .package-price {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--primary-color);
    }

    .package-per-month {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-top: 0.25rem;
    }

    .checkout-summary {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin-top: 7.2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        position: sticky;
        top: 2rem;
    }

    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 1rem 0;
        border-bottom: 1px solid #e9ecef;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .cart-item-info {
        flex: 1;
        margin-right: 1rem;
    }

    .cart-item-title {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.25rem;
        font-size: 0.95rem;
    }

    .cart-item-details {
        font-size: 0.8rem;
        color: var(--text-muted);
        line-height: 1.3;
    }

    .cart-item-price {
        font-weight: 700;
        color: var(--primary-color);
        white-space: nowrap;
        font-size: 0.95rem;
    }

    .cart-total {
        border-top: 2px solid var(--primary-color);
        padding-top: 1rem;
        margin-top: 1rem;
    }

    .cart-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 0.5rem 0;
        font-size: 0.9rem;
    }

    .cart-total-final {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary-color);
    }

    .treatment-info {
        background: rgba(83, 192, 202, 0.1);
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 2rem;
        border-left: 4px solid var(--primary-color);
    }

    .treatment-info h6 {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .treatment-info p {
        color: var(--text-muted);
        font-size: 0.85rem;
        margin: 0;
    }

    @media (max-width: 992px) {
        .packages-grid {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .package-card {
            padding: 1.25rem;
            min-height: 300px;
        }

        .treatment-type-selector {
            flex-direction: column;
            gap: 0.5rem;
        }
    }

    @media (max-width: 768px) {
        .packages-section {
            padding: 1.5rem;
        }

        .packages-grid {
            grid-template-columns: 1fr;
        }

        .package-card {
            padding: 1rem;
            min-height: 280px;
        }

        .package-icon {
            font-size: 2rem;
        }

        .package-title {
            font-size: 1.2rem;
        }

        .checkout-summary {
            margin-top: 1.5rem;
            padding: 1.5rem;
            position: static;
        }
    }
</style>
@endsection

@section('content')
<?php $currentStep = 6; ?>
<div class="row">
    <div class="col-lg-8">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 text-center text-md-start">
            <!-- Back Button -->
            <a href="{{ route('consultation.body-photos') }}" class="btn btn-outline-primary mb-3 mb-md-0">
                <i class="fas fa-arrow-left me-2"></i> Back to Previous Step
            </a>

            <!-- Heading -->
            <div>
                <h2 class="mb-1 h4 h3-md">Choose Your Treatment</h2>
                <p class="text-muted mb-0 small">Select your monthly treatment package</p>
            </div>

            <!-- Spacer -->
            <div class="d-none d-md-block" style="width: 140px;"></div>
        </div>

        <!-- Treatment Packages Section -->
        <div class="packages-section">
            <h4 class="mb-3">
                <i class="fas fa-pills me-2"></i>
                Select Your Treatment Package
            </h4>
            <p class="text-muted mb-3">Choose your preferred medication and monthly supply</p>

            <!-- Treatment Type Selector - Dynamic -->
            @if(isset($treatmentTypes) && count($treatmentTypes) > 0)
                <div class="treatment-type-selector">
                    @foreach($treatmentTypes as $index => $treatmentType)
                        <button class="treatment-type-btn {{ $index === 0 ? 'active' : '' }}"
                                data-treatment="{{ $treatmentType }}"
                                onclick="selectTreatmentType('{{ $treatmentType }}')">
                            {{ $treatmentConfigs[$treatmentType]['display_name'] ?? ucfirst($treatmentType) }}
                            {{ $treatmentConfigs[$treatmentType]['subtitle'] ?? '' }}
                        </button>
                    @endforeach
                </div>

                <!-- Treatment Information - Dynamic -->
                @foreach($treatmentTypes as $index => $treatmentType)
                    <div class="treatment-info" id="{{ $treatmentType }}-info" style="{{ $index === 0 ? '' : 'display: none;' }}">
                        <h6>{{ $treatmentConfigs[$treatmentType]['info_title'] ?? (ucfirst($treatmentType) . ' Treatment Plan') }}</h6>
                        <p>{{ $treatmentConfigs[$treatmentType]['info_description'] ?? 'Progressive treatment plan. Please consult with your healthcare provider for specific dosage instructions.' }}</p>
                    </div>
                @endforeach
            @endif

            <!-- Dynamic Packages Grid -->
            @if(isset($consultationPackages) && isset($treatmentTypes))
                @foreach($treatmentTypes as $index => $treatmentType)
                    <div class="packages-grid" id="{{ $treatmentType }}-packages" style="{{ $index === 0 ? '' : 'display: none;' }}">
                        @if(isset($consultationPackages[$treatmentType]) && $consultationPackages[$treatmentType]->count() > 0)
                            @foreach($consultationPackages[$treatmentType] as $package)
                                <div class="package-card"
                                     data-package="{{ $treatmentType }}-{{ str_replace('.', '', $package['dosage']) }}"
                                     data-product-id="{{ $package['product_id'] }}"
                                     onclick="selectPackage('{{ $treatmentType }}-{{ str_replace('.', '', $package['dosage']) }}', {{ $package['product_id'] }}, {{ $package['product_price'] }})">

                                    <!-- Badge -->
                                    <div class="package-badge {{ $package['month_number'] == 1 ? 'starter' : ($package['is_maintenance'] ? 'maintenance' : '') }}">
                                        @if($package['month_number'] == 1)
                                            Month {{ $package['month_number'] }} - Starter
                                        @elseif($package['is_maintenance'])
                                            Month {{ $package['month_number'] }}+ Maintenance
                                        @else
                                            Month {{ $package['month_number'] }}
                                        @endif
                                    </div>

                                    <!-- Selector -->
                                    <div class="package-selector">
                                        <i class="fas fa-check" style="display: none;"></i>
                                    </div>

                                    <!-- Icon -->
                                    <div class="package-icon">
                                        <i class="fas fa-syringe"></i>
                                    </div>

                                    <!-- Package Details -->
                                    <h5 class="package-title">{{ $package['package_name'] }}</h5>
                                    <div class="package-dosage">{{ $package['dosage'] }} Dose</div>
                                    <p class="package-duration">{{ $package['duration'] }}</p>
                                    <p class="package-description">{{ $package['description'] }}</p>

                                    <!-- Features -->
                                    @if(!empty($package['features']))
                                        <ul class="package-features">
                                            @foreach($package['features'] as $feature)
                                                <li><i class="fas fa-check"></i> {{ $feature }}</li>
                                            @endforeach
                                        </ul>
                                    @endif

                                    <!-- Price -->
                                    <div class="package-price-display">
                                        <div class="package-price">£{{ number_format($package['product_price'], 2) }}</div>
                                        <div class="package-per-month">Per month supply</div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-12 text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-info-circle fa-3x mb-3"></i>
                                    <p>No {{ ucfirst($treatmentType) }} packages available at the moment.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="col-12 text-center py-4">
                    <div class="text-muted">
                        <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                        <p>No consultation packages available. Please contact support.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Checkout Summary -->
        <div class="checkout-summary">
            <h5 class="mb-3">
                <i class="fas fa-shopping-cart me-2"></i>Order Summary
            </h5>

            <div id="cart-items">
                <div class="text-center text-muted py-3">
                    <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                    <p>Select a treatment package</p>
                </div>
            </div>

            <div class="cart-total" id="cart-total" style="display: none;">
                <div class="cart-total-row">
                    <span>Treatment Package:</span>
                    <span id="package-price">£0.00</span>
                </div>
                <div class="cart-total-row d-none">
                    <span>Consultation:</span>
                    <span id="consultation-fee">£00.00</span>
                </div>
                <div class="cart-total-row cart-total-final">
                    <span>Total:</span>
                    <span id="total-amount">£0.00</span>
                </div>
            </div>

            <button type="button" class="btn btn-success btn-lg w-100 mt-3" id="proceed-to-checkout" disabled>
                <i class="fas fa-credit-card me-2"></i>
                Proceed to Checkout
            </button>
        </div>
    </div>
</div>

<!-- Pass packages data to JavaScript -->
<script>
    window.consultationPackages = @json($consultationPackages ?? []);
    window.treatmentTypes = @json($treatmentTypes ?? []);
    window.treatmentConfigs = @json($treatmentConfigs ?? []);
</script>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize with first available treatment type or default to 'mounjaro'
    let selectedTreatmentType = window.treatmentTypes && window.treatmentTypes.length > 0 ?
        window.treatmentTypes[0] : 'mounjaro';
    let selectedPackage = '';
    let selectedProductId = null;
    let selectedPrice = 0;

    // Initialize
    initializeEventListeners();

    function initializeEventListeners() {
        const checkoutBtn = document.getElementById('proceed-to-checkout');
        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', proceedToCheckout);
        }
    }

    function selectTreatmentType(type) {
        selectedTreatmentType = type;
        selectedPackage = ''; // Reset package selection
        selectedProductId = null;
        selectedPrice = 0;

        // Update buttons
        document.querySelectorAll('.treatment-type-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        const targetBtn = document.querySelector(`[data-treatment="${type}"]`);
        if (targetBtn) {
            targetBtn.classList.add('active');
        }

        // Show/hide packages and info for all treatment types dynamically
        if (window.treatmentTypes) {
            window.treatmentTypes.forEach(treatmentType => {
                const packagesContainer = document.getElementById(`${treatmentType}-packages`);
                const infoContainer = document.getElementById(`${treatmentType}-info`);

                if (packagesContainer) {
                    packagesContainer.style.display = treatmentType === type ? 'grid' : 'none';
                }
                if (infoContainer) {
                    infoContainer.style.display = treatmentType === type ? 'block' : 'none';
                }
            });
        }

        // Clear package selections
        document.querySelectorAll('.package-card').forEach(card => {
            card.classList.remove('selected');
            const checkIcon = card.querySelector('.package-selector i');
            if (checkIcon) {
                checkIcon.style.display = 'none';
            }
        });

        updateCartSummary();
    }

    function selectPackage(packageType, productId, price) {
        selectedPackage = packageType;
        selectedProductId = productId;
        selectedPrice = parseFloat(price);

        // Update UI
        document.querySelectorAll('.package-card').forEach(card => {
            card.classList.remove('selected');
            const checkIcon = card.querySelector('.package-selector i');
            if (checkIcon) {
                checkIcon.style.display = 'none';
            }
        });

        const selectedCard = document.querySelector(`[data-package="${packageType}"]`);
        if (selectedCard) {
            selectedCard.classList.add('selected');
            const checkIcon = selectedCard.querySelector('.package-selector i');
            if (checkIcon) {
                checkIcon.style.display = 'block';
            }
        }

        updateCartSummary();
    }

    function updateCartSummary() {
        const cartItemsContainer = document.getElementById('cart-items');
        const cartTotal = document.getElementById('cart-total');
        const proceedBtn = document.getElementById('proceed-to-checkout');

        if (selectedPackage && selectedProductId && selectedPrice > 0) {
            // Find the selected package details from the data
            let packageDetails = null;
            if (window.consultationPackages &&
                window.consultationPackages[selectedTreatmentType]) {
                packageDetails = window.consultationPackages[selectedTreatmentType].find(pkg =>
                    pkg.product_id == selectedProductId
                );
            }

            const packageName = packageDetails ?
                `${packageDetails.package_name} - ${packageDetails.dosage}` :
                'Selected Package';

            const featuresCount = packageDetails && packageDetails.features ?
                packageDetails.features.length : 3;

            cartItemsContainer.innerHTML = `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <div class="cart-item-title">${packageName}</div>
                        <div class="cart-item-details">${packageDetails ? packageDetails.duration : '4 week supply'} • ${featuresCount} features included</div>
                    </div>
                    <div class="cart-item-price">£${selectedPrice.toFixed(2)}</div>
                </div>
            `;

            // Update totals
            const consultationFee = 0.00;
            const total = selectedPrice + consultationFee;

            const packagePriceEl = document.getElementById('package-price');
            const totalAmountEl = document.getElementById('total-amount');

            if (packagePriceEl) packagePriceEl.textContent = `£${selectedPrice.toFixed(2)}`;
            if (totalAmountEl) totalAmountEl.textContent = `£${total.toFixed(2)}`;

            if (cartTotal) cartTotal.style.display = 'block';
            if (proceedBtn) proceedBtn.disabled = false;
        } else {
            cartItemsContainer.innerHTML = `
                <div class="text-center text-muted py-3">
                    <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                    <p>Select a treatment package</p>
                </div>
            `;

            if (cartTotal) cartTotal.style.display = 'none';
            if (proceedBtn) proceedBtn.disabled = true;
        }
    }

    async function proceedToCheckout() {
        if (!selectedPackage || !selectedProductId) {
            showToast('Please select a treatment package.', 'error');
            return;
        }

        setButtonLoading('proceed-to-checkout', true);

        try {
            const orderData = {
                consultation_type: 'paid',
                package: selectedPackage,
                products: [{
                    id: selectedProductId,
                    quantity: 1,
                    price: selectedPrice
                }],
                package_total: selectedPrice,
                treatment_type: selectedTreatmentType
            };

            const result = await apiCall('/api/consultation/save-products', 'POST', orderData);

            if (result.success) {
                showToast('Package selected successfully!', 'success');
                // Check if this is Google testing environment
                const isGoogleTesting = window.location.hostname === 'myweightlosscentre.co.uk' &&
                    window.location.port === '8000';
                const checkoutUrl = isGoogleTesting ?
                    '/consultation/checkout-no-payment' : '/consultation/checkout';
                window.location.href = checkoutUrl;
            } else {
                throw new Error(result.message || 'Failed to save package selection');
            }
        } catch (error) {
            showToast(error.message || 'Failed to save package selection. Please try again.', 'error');
        } finally {
            setButtonLoading('proceed-to-checkout', false);
        }
    }

    // Make functions globally accessible
    window.selectTreatmentType = selectTreatmentType;
    window.selectPackage = selectPackage;

    // Initialize the first treatment type if available
    if (window.treatmentTypes && window.treatmentTypes.length > 0) {
        // The first treatment type is already active by default from the backend
        // Just ensure the display is correct
        selectTreatmentType(window.treatmentTypes[0]);
    }
});
</script>
@endsection
