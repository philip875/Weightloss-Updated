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
        <h2 class="mb-1 h4 h3-md">Choose Your Treatment</h2> <!-- h4 on mobile, h3 on desktop -->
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

            <!-- Treatment Type Selector -->
            <div class="treatment-type-selector">
                <button class="treatment-type-btn active" data-treatment="mounjaro" onclick="selectTreatmentType('mounjaro')">
                    Mounjaro (Tirzepatide) 20% Weight Loss Treatment
                </button>
                <button class="treatment-type-btn" data-treatment="wegovy" onclick="selectTreatmentType('wegovy')">
                    Wegovy (Semaglutide) 15%  Weight Loss Treatment
                </button>
            </div>

            <!-- Treatment Information -->
            <div class="treatment-info" id="mounjaro-info">
                <h6>Mounjaro Treatment Plan</h6>
                <p>Progressive dosage plan: Start with 2.5mg, increase every 4 weeks to 5mg, 7.5mg, 10mg, 12.5mg, then maintain at 15mg. Select your current month below.</p>
            </div>

            <div class="treatment-info" id="wegovy-info" style="display: none;">
                <h6>Wegovy Treatment Plan</h6>
                <p>Progressive dosage plan: Start with 0.25mg, increase every 4 weeks to 0.5mg, 1mg, 1.7mg, then maintain at 2.4mg. Select your current month below.</p>
            </div>

            <!-- Mounjaro Packages -->
            <div class="packages-grid" id="mounjaro-packages">
                <!-- Month 1: 2.5mg -->
                <div class="package-card" data-package="mounjaro-2.5mg" data-product-id="18" onclick="selectPackage('mounjaro-2.5mg', 18, 179.99)">
                    <div class="package-badge starter">Month 1 - Starter</div>
                    <div class="package-selector">
                        <i class="fas fa-check" style="display: none;"></i>
                    </div>

                    <div class="package-icon">
                        <i class="fas fa-syringe"></i>
                    </div>

                    <h5 class="package-title">Mounjaro Kickstart</h5>
                    <div class="package-dosage">2.5mg Dose</div>
                    <p class="package-duration">Week 1-4 Supply</p>
                    <p class="package-description">Starting dose for new patients. Gentle introduction to help your body adjust to treatment.</p>

                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 4 pre-filled injection pens</li>
                        <li><i class="fas fa-check"></i> Starter dose for beginners</li>
                        <li><i class="fas fa-check"></i> Professional support included</li>
                    </ul>

                    <div class="package-price-display">
                        <div class="package-price">£179.99</div>
                        <div class="package-per-month">Per month supply</div>
                    </div>
                </div>

                <!-- Month 2: 5mg -->
                <div class="package-card" data-package="mounjaro-5mg" data-product-id="19" onclick="selectPackage('mounjaro-5mg', 19, 199.99)">
                    <div class="package-badge">Month 2</div>
                    <div class="package-selector">
                        <i class="fas fa-check" style="display: none;"></i>
                    </div>

                    <div class="package-icon">
                        <i class="fas fa-syringe"></i>
                    </div>

                    <h5 class="package-title">Mounjaro Build-Up</h5>
                    <div class="package-dosage">5mg Dose</div>
                    <p class="package-duration">Week 5-8 Supply</p>
                    <p class="package-description">Second month dose increase for continued weight loss progress.</p>

                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 4 pre-filled injection pens</li>
                        <li><i class="fas fa-check"></i> Increased effectiveness</li>
                        <li><i class="fas fa-check"></i> Ongoing medical support</li>
                    </ul>

                    <div class="package-price-display">
                        <div class="package-price">£199.99</div>
                        <div class="package-per-month">Per month supply</div>
                    </div>
                </div>

                <!-- Month 3: 7.5mg -->
                <div class="package-card" data-package="mounjaro-7.5mg" data-product-id="20" onclick="selectPackage('mounjaro-7.5mg', 20, 249.99)">
                    <div class="package-badge">Month 3</div>
                    <div class="package-selector">
                        <i class="fas fa-check" style="display: none;"></i>
                    </div>

                    <div class="package-icon">
                        <i class="fas fa-syringe"></i>
                    </div>

                    <h5 class="package-title">Mounjaro Boost</h5>
                    <div class="package-dosage">7.5mg Dose</div>
                    <p class="package-duration">Week 9-12 Supply</p>
                    <p class="package-description">Third month dose for enhanced appetite control and weight loss.</p>

                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 4 pre-filled injection pens</li>
                        <li><i class="fas fa-check"></i> Enhanced appetite control</li>
                        <li><i class="fas fa-check"></i> Regular progress monitoring</li>
                    </ul>

                    <div class="package-price-display">
                        <div class="package-price">£249.99</div>
                        <div class="package-per-month">Per month supply</div>
                    </div>
                </div>

                <!-- Month 4: 10mg -->
                <div class="package-card" data-package="mounjaro-10mg" data-product-id="21" onclick="selectPackage('mounjaro-10mg', 21, 279.99)">
                    <div class="package-badge">Month 4</div>
                    <div class="package-selector">
                        <i class="fas fa-check" style="display: none;"></i>
                    </div>

                    <div class="package-icon">
                        <i class="fas fa-syringe"></i>
                    </div>

                    <h5 class="package-title">Mounjaro Power-Up</h5>
                    <div class="package-dosage">10mg Dose</div>
                    <p class="package-duration">Week 13-16 Supply</p>
                    <p class="package-description">Fourth month dose for maximum therapeutic benefit.</p>

                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 4 pre-filled injection pens</li>
                        <li><i class="fas fa-check"></i> Optimal therapeutic dose</li>
                        <li><i class="fas fa-check"></i> Maximum weight loss benefit</li>
                    </ul>

                    <div class="package-price-display">
                        <div class="package-price">£279.99</div>
                        <div class="package-per-month">Per month supply</div>
                    </div>
                </div>

                <!-- Month 5: 12.5mg -->
                <div class="package-card" data-package="mounjaro-12.5mg" data-product-id="22" onclick="selectPackage('mounjaro-12.5mg', 22, 299.99)">
                    <div class="package-badge">Month 5</div>
                    <div class="package-selector">
                        <i class="fas fa-check" style="display: none;"></i>
                    </div>

                    <div class="package-icon">
                        <i class="fas fa-syringe"></i>
                    </div>

                    <h5 class="package-title">Mounjaro Rise Higher</h5>
                    <div class="package-dosage">12.5mg Dose</div>
                    <p class="package-duration">Week 17-20 Supply</p>
                    <p class="package-description">Fifth month dose approaching maximum strength.</p>

                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 4 pre-filled injection pens</li>
                        <li><i class="fas fa-check"></i> High-strength dose</li>
                        <li><i class="fas fa-check"></i> Sustained weight loss</li>
                    </ul>

                    <div class="package-price-display">
                        <div class="package-price">£299.99</div>
                        <div class="package-per-month">Per month supply</div>
                    </div>
                </div>

                <!-- Month 6+: 15mg -->
                <div class="package-card" data-package="mounjaro-15mg" data-product-id="23" onclick="selectPackage('mounjaro-15mg', 23, 309.99)">
                    <div class="package-badge maintenance">Month 6+ Maintenance</div>
                    <div class="package-selector">
                        <i class="fas fa-check" style="display: none;"></i>
                    </div>

                    <div class="package-icon">
                        <i class="fas fa-syringe"></i>
                    </div>

                    <h5 class="package-title">Mounjaro Final Push</h5>
                    <div class="package-dosage">15mg Dose</div>
                    <p class="package-duration">Week 21+ Supply</p>
                    <p class="package-description">Maximum maintenance dose for long-term weight management.</p>

                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 4 pre-filled injection pens</li>
                        <li><i class="fas fa-check"></i> Maximum strength dose</li>
                        <li><i class="fas fa-check"></i> Long-term maintenance</li>
                    </ul>

                    <div class="package-price-display">
                        <div class="package-price">£309.99</div>
                        <div class="package-per-month">Per month supply</div>
                    </div>
                </div>
            </div>

            <!-- Wegovy Packages -->
            <div class="packages-grid" id="wegovy-packages" style="display: none;">
                <!-- Month 1: 0.25mg -->
                <div class="package-card" data-package="wegovy-0.25mg" data-product-id="24" onclick="selectPackage('wegovy-0.25mg', 24, 149)">
                    <div class="package-badge starter"> Month 1</div>
                    <div class="package-selector">
                        <i class="fas fa-check" style="display: none;"></i>
                    </div>

                    <div class="package-icon">
                        <i class="fas fa-syringe"></i>
                    </div>

                    <h5 class="package-title">Wegovy Start – for Month 1</h5>
                    <div class="package-dosage">0.25mg Dose</div>
                    <p class="package-duration">Week 1-4 Supply</p>
                    <p class="package-description">Starting dose for new patients. Gentle introduction to Wegovy treatment.</p>

                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 4 pre-filled injection pens</li>
                        <li><i class="fas fa-check"></i> Starter dose for beginners</li>
                        <li><i class="fas fa-check"></i> Professional support included</li>
                    </ul>

                    <div class="package-price-display">
                        <div class="package-price">£149</div>
                        <div class="package-per-month">Per month supply</div>
                    </div>
                </div>

                <!-- Month 2: 0.5mg -->
                <div class="package-card" data-package="wegovy-0.5mg" data-product-id="25" onclick="selectPackage('wegovy-0.5mg', 25, 149)">
                    <div class="package-badge">Month 2</div>
                    <div class="package-selector">
                        <i class="fas fa-check" style="display: none;"></i>
                    </div>

                    <div class="package-icon">
                        <i class="fas fa-syringe"></i>
                    </div>

                    <h5 class="package-title">Wegovy Progress – for 2</h5>
                    <div class="package-dosage">0.5mg Dose</div>
                    <p class="package-duration">Week 5-8 Supply</p>
                    <p class="package-description">Second month dose increase for continued progress.</p>

                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 4 pre-filled injection pens</li>
                        <li><i class="fas fa-check"></i> Increased effectiveness</li>
                        <li><i class="fas fa-check"></i> Ongoing medical support</li>
                    </ul>

                    <div class="package-price-display">
                        <div class="package-price">£149</div>
                        <div class="package-per-month">Per month supply</div>
                    </div>
                </div>

                <!-- Month 3: 1mg -->
                <div class="package-card" data-package="wegovy-1mg" data-product-id="26" onclick="selectPackage('wegovy-1mg', 26, 164)">
                    <div class="package-badge">Month 3</div>
                    <div class="package-selector">
                        <i class="fas fa-check" style="display: none;"></i>
                    </div>

                    <div class="package-icon">
                        <i class="fas fa-syringe"></i>
                    </div>

                    <h5 class="package-title">Wegovy Advance – for 3</h5>
                    <div class="package-dosage">1mg Dose</div>
                    <p class="package-duration">Week 9-12 Supply</p>
                    <p class="package-description">Third month dose for enhanced appetite control.</p>

                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 4 pre-filled injection pens</li>
                        <li><i class="fas fa-check"></i> Enhanced appetite control</li>
                        <li><i class="fas fa-check"></i> Regular progress monitoring</li>
                    </ul>

                    <div class="package-price-display">
                        <div class="package-price">£164</div>
                        <div class="package-per-month">Per month supply</div>
                    </div>
                </div>

                <!-- Month 4: 1.7mg -->
                <div class="package-card" data-package="wegovy-1.7mg" data-product-id="27" onclick="selectPackage('wegovy-1.7mg', 27, 194)">
                    <div class="package-badge">Month 4</div>
                    <div class="package-selector">
                        <i class="fas fa-check" style="display: none;"></i>
                    </div>

                    <div class="package-icon">
                        <i class="fas fa-syringe"></i>
                    </div>

                    <h5 class="package-title">Wegovy Boost – for 4</h5>
                    <div class="package-dosage">1.7mg Dose</div>
                    <p class="package-duration">Week 13-16 Supply</p>
                    <p class="package-description">Fourth month dose approaching maximum strength.</p>

                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 4 pre-filled injection pens</li>
                        <li><i class="fas fa-check"></i> High therapeutic dose</li>
                        <li><i class="fas fa-check"></i> Significant weight loss benefit</li>
                    </ul>

                    <div class="package-price-display">
                        <div class="package-price">£194</div>
                        <div class="package-per-month">Per month supply</div>
                    </div>
                </div>

                <!-- Month 5+: 2.4mg -->
                <div class="package-card" data-package="wegovy-2.4mg" data-product-id="28" onclick="selectPackage('wegovy-2.4mg', 28, 214)">
                    <div class="package-badge maintenance">Month 5+ Maintenance</div>
                    <div class="package-selector">
                        <i class="fas fa-check" style="display: none;"></i>
                    </div>

                    <div class="package-icon">
                        <i class="fas fa-syringe"></i>
                    </div>

                    <h5 class="package-title">Wegovy Maintain – for 5+</h5>
                    <div class="package-dosage">2.4mg Dose</div>
                    <p class="package-duration">Week 17+ Supply</p>
                    <p class="package-description">Maximum maintenance dose for long-term weight management.</p>

                    <ul class="package-features">
                        <li><i class="fas fa-check"></i> 4 pre-filled injection pens</li>
                        <li><i class="fas fa-check"></i> Maximum strength dose</li>
                        <li><i class="fas fa-check"></i> Long-term maintenance</li>
                    </ul>

                    <div class="package-price-display">
                        <div class="package-price">£214</div>
                        <div class="package-per-month">Per month supply</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 ">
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
                    <span id="total-amount">£29.00</span>
                </div>
            </div>

            <button type="button" class="btn btn-success btn-lg w-100 mt-3" id="proceed-to-checkout" disabled>
                <i class="fas fa-credit-card me-2"></i>
                Proceed to Checkout
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let selectedTreatmentType = 'mounjaro';
    let selectedPackage = '';
    let selectedProductId = null;
    let selectedPrice = 0;

    // Initialize
    initializeEventListeners();

    function initializeEventListeners() {
        document.getElementById('proceed-to-checkout').addEventListener('click', proceedToCheckout);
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
        document.querySelector(`[data-treatment="${type}"]`).classList.add('active');

        // Show/hide packages and info
        document.getElementById('mounjaro-packages').style.display = type === 'mounjaro' ? 'grid' : 'none';
        document.getElementById('wegovy-packages').style.display = type === 'wegovy' ? 'grid' : 'none';
        document.getElementById('mounjaro-info').style.display = type === 'mounjaro' ? 'block' : 'none';
        document.getElementById('wegovy-info').style.display = type === 'wegovy' ? 'block' : 'none';

        // Clear package selections
        document.querySelectorAll('.package-card').forEach(card => {
            card.classList.remove('selected');
            card.querySelector('.package-selector i').style.display = 'none';
        });

        updateCartSummary();
    }

    function selectPackage(packageType, productId, price) {
        selectedPackage = packageType;
        selectedProductId = productId;
        selectedPrice = price;

        // Update UI
        document.querySelectorAll('.package-card').forEach(card => {
            card.classList.remove('selected');
            card.querySelector('.package-selector i').style.display = 'none';
        });

        const selectedCard = document.querySelector(`[data-package="${packageType}"]`);
        selectedCard.classList.add('selected');
        selectedCard.querySelector('.package-selector i').style.display = 'block';

        updateCartSummary();
    }

    function updateCartSummary() {
        const cartItemsContainer = document.getElementById('cart-items');
        const cartTotal = document.getElementById('cart-total');
        const proceedBtn = document.getElementById('proceed-to-checkout');

        if (selectedPackage && selectedProductId) {
            // Get package name for display
            const packageNames = {
                'mounjaro-2.5mg': 'Mounjaro 2.5mg - Month 1',
                'mounjaro-5mg': 'Mounjaro 5mg - Month 2',
                'mounjaro-7.5mg': 'Mounjaro 7.5mg - Month 3',
                'mounjaro-10mg': 'Mounjaro 10mg - Month 4',
                'mounjaro-12.5mg': 'Mounjaro 12.5mg - Month 5',
                'mounjaro-15mg': 'Mounjaro 15mg - Month 6+',
                'wegovy-0.25mg': 'Wegovy 0.25mg - Month 1',
                'wegovy-0.5mg': 'Wegovy 0.5mg - Month 2',
                'wegovy-1mg': 'Wegovy 1mg - Month 3',
                'wegovy-1.7mg': 'Wegovy 1.7mg - Month 4',
                'wegovy-2.4mg': 'Wegovy 2.4mg - Month 5+'
            };

            const packageName = packageNames[selectedPackage] || 'Selected Package';

            cartItemsContainer.innerHTML = `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <div class="cart-item-title">${packageName}</div>
                        <div class="cart-item-details">4 week supply • 4 pre-filled injection pens</div>
                    </div>
                    <div class="cart-item-price">£${selectedPrice.toFixed(2)}</div>
                </div>
            `;

            // Update totals
            const consultationFee = 0.00;
            const total = selectedPrice + consultationFee;

            document.getElementById('package-price').textContent = `£${selectedPrice.toFixed(2)}`;
             document.getElementById('total-amount').textContent = `£${total.toFixed(2)}`;

            cartTotal.style.display = 'block';
            proceedBtn.disabled = false;
        } else {
            cartItemsContainer.innerHTML = `
                <div class="text-center text-muted py-3">
                    <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                    <p>Select a treatment package</p>
                </div>
            `;

            cartTotal.style.display = 'none';
            proceedBtn.disabled = true;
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
                // Check if this is Google testing environment (localhost:8000)
                const isGoogleTesting = window.location.hostname === 'myweightlosscentre.co.uk' && window.location.port === '8000';
                const checkoutUrl = isGoogleTesting ? '/consultation/checkout-no-payment' : '/consultation/checkout';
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
});
</script>
@endsection
