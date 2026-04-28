@extends('layouts.customer')

@section('customer-content')
<link rel="stylesheet" href="{{ asset('assets/css/consultation-reorder.css') }}">

<div class="page-content">
    <!-- Breadcrumb -->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Re-Order Consultation</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('customer.orders.index') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customer.orders.index') }}">My Orders</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Re-Order Consultation</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Order Information Card -->
    <div class="card radius-10 mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-1">Re-Order Consultation from Order #{{ $orderData['order_number'] }}</h5>
                    <p class="text-muted mb-0">Prescriber: {{ $orderData['doctor_name'] }}</p>
                    <p class="text-muted mb-0">Original Total: £{{ number_format($orderData['original_total'], 2) }}</p>
                </div>
                <div>
                    <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back"></i> Back to Orders
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Multi-Tab Consultation Form -->
    <div class="card radius-10">
        <div class="card-body">
            <!-- Tab Navigation -->
            <ul class="nav nav-tabs nav-fill mb-4" id="consultationTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="questions-tab" data-bs-toggle="tab" data-bs-target="#questions" type="button" role="tab" aria-controls="questions" aria-selected="true">
                        <i class="bx bx-question-mark"></i> Health Questions
                        <span class="badge bg-secondary ms-2 d-none" id="questions-badge">
                            <i class="bx bx-check"></i>
                        </span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="medication-tab" data-bs-toggle="tab" data-bs-target="#medication" type="button" role="tab" aria-controls="medication" aria-selected="false" disabled>
                        <i class="bx bx-capsule"></i> Medication
                        <span class="badge bg-secondary ms-2 d-none" id="medication-badge">
                            <i class="bx bx-check"></i>
                        </span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="media-tab" data-bs-toggle="tab" data-bs-target="#media" type="button" role="tab" aria-controls="media" aria-selected="false" disabled>
                        <i class="bx bx-image"></i> Media Upload
                        <span class="badge bg-secondary ms-2 d-none" id="media-badge">
                            <i class="bx bx-check"></i>
                        </span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab" aria-controls="products" aria-selected="false" disabled>
                        <i class="bx bx-package"></i> Products
                        <span class="badge bg-secondary ms-2 d-none" id="products-badge">
                            <i class="bx bx-check"></i>
                        </span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="checkout-tab" data-bs-toggle="tab" data-bs-target="#checkout" type="button" role="tab" aria-controls="checkout" aria-selected="false" disabled>
                        <i class="bx bx-credit-card"></i> Checkout
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="consultationTabContent">
                <!-- Questions Tab - Health Status Confirmation -->
                <div class="tab-pane fade show active" id="questions" role="tabpanel" aria-labelledby="questions-tab">
                    <!-- Health Status Confirmation (Initial View) -->
                    <div id="health-confirmation-view">
                        <div class="row justify-content-center">
                            <div class="col-lg-7">
                                <!-- Health Status Confirmation Card -->
                                <div class="health-status-card">
                                    <div class="health-status-header">
                                        <div class="icon-wrapper">
                                            <i class="bx bx-health"></i>
                                        </div>
                                        <h5 class="mb-0">Health Status Confirmation</h5>
                                    </div>

                                    <div class="health-status-body">
                                        <!-- Main Question -->
                                        <div class="question-section">
                                            <p class="question-title">
                                                Have there been any changes to your health, medications, or conditions since your last consultation?
                                            </p>
                                            <p class="question-subtitle">
                                                This includes new medications, changes in existing conditions, new diagnoses, or any other health-related updates.
                                            </p>
                                        </div>

                                        <!-- Response Buttons -->
                                        <div class="response-buttons">
                                            <button type="button" class="response-btn response-no" id="health-status-no">
                                                <div class="response-icon">
                                                    <i class="bx bx-check-circle"></i>
                                                </div>
                                                <div class="response-content">
                                                    <h6>No Changes</h6>
                                                    <p>My health status remains the same</p>
                                                </div>
                                            </button>
                                            <button type="button" class="response-btn response-yes" id="health-status-yes">
                                                <div class="response-icon">
                                                    <i class="bx bx-info-circle"></i>
                                                </div>
                                                <div class="response-content">
                                                    <h6>Yes, I Have Changes</h6>
                                                    <p>I need to provide health updates</p>
                                                </div>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Navigation -->
                                    <div class="health-status-footer">
                                        <button type="button" class="btn btn-outline-secondary" onclick="window.location.href='{{ route('customer.orders.index') }}'">
                                            <i class="bx bx-arrow-back"></i> Cancel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Health Changes Input (Hidden Initially) -->
                    <div id="health-changes-input-view" style="display: none;">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="health-changes-card">
                                    <div class="health-changes-header">
                                        <div class="icon-wrapper">
                                            <i class="bx bx-edit"></i>
                                        </div>
                                        <h5 class="mb-0">Describe Your Health Changes</h5>
                                    </div>

                                    <div class="health-changes-body">
                                        <p class="text-muted mb-3">
                                            Please provide details about any changes to your health, medications, or conditions since your last consultation.
                                        </p>

                                        <!-- Health Changes Textarea -->
                                        <div class="form-group mb-3">
                                            <label for="health-changes-details" class="form-label fw-bold">
                                                <i class="bx bx-info-circle text-primary"></i> Health Changes Details <span class="text-danger">*</span>
                                            </label>
                                            <textarea
                                                class="form-control health-changes-textarea"
                                                id="health-changes-details"
                                                rows="6"
                                                placeholder="Example: Started taking blood pressure medication (Lisinopril 10mg daily), experienced occasional headaches, weight increased by 5kg..."
                                                maxlength="1000"></textarea>
                                            <div class="char-counter mt-2">
                                                <small class="text-muted">
                                                    <span id="char-count">0</span> / 1000 characters
                                                </small>
                                            </div>
                                        </div>

                                        <!-- Helpful Tips -->
                                        <div class="alert alert-info alert-sm">
                                            <strong><i class="bx bx-bulb"></i> What to include:</strong>
                                            <ul class="mb-0 mt-2 small">
                                                <li>New medications or supplements</li>
                                                <li>Changes to existing medications</li>
                                                <li>New diagnoses or medical conditions</li>
                                                <li>Significant weight changes</li>
                                                <li>New allergies or side effects</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <!-- Navigation Buttons -->
                                    <div class="health-changes-footer">
                                        <button type="button" class="btn btn-outline-secondary" id="back-to-confirmation-btn">
                                            <i class="bx bx-arrow-back"></i> Back
                                        </button>
                                        <button type="button" class="btn btn-primary" id="health-changes-save-btn" disabled>
                                            Save & Continue <i class="bx bx-arrow-forward"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Medication Tab -->
                <div class="tab-pane fade" id="medication" role="tabpanel" aria-labelledby="medication-tab">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="medication-continuation-card">
                                <div class="medication-continuation-header">
                                    <div class="icon-wrapper">
                                        <i class="bx bx-capsule"></i>
                                    </div>
                                    <h5 class="mb-0">Medication Selection</h5>
                                </div>

                                <div class="medication-continuation-body">
                                    <!-- Current Medication Display -->
                                    <div class="current-medication-display mb-4">
                                        <label class="text-muted small">Your Current Regimen:</label>
                                        <h6 class="fw-bold text-primary mb-0">
                                            <i class="bx bx-capsule me-2"></i>
                                            <span id="display-current-medication-full">Wegovy 1mg</span> for <span id="display-duration-full">4 weeks</span>
                                        </h6>
                                    </div>

                                    <!-- Main Question -->
                                    <div class="question-section">
                                        <p class="question-title">
                                            Are you continuing with the same medication or switching to a different one?
                                        </p>
                                    </div>

                                    <!-- Response Buttons -->
                                    <div class="medication-response-buttons">
                                        <button type="button" class="medication-response-btn" id="continue-same-med-btn-main">
                                            <div class="response-icon">
                                                <i class="bx bx-check-circle"></i>
                                            </div>
                                            <div class="response-content">
                                                <h6>Continue with Same Medication</h6>
                                                <p>Stay on my current medication</p>
                                            </div>
                                        </button>
                                        <button type="button" class="medication-response-btn" id="switch-medication-btn-main">
                                            <div class="response-icon">
                                                <i class="bx bx-transfer"></i>
                                            </div>
                                            <div class="response-content">
                                                <h6>Switch Medication</h6>
                                                <p>Change to a different medication</p>
                                            </div>
                                        </button>
                                    </div>
                                </div>

                                <!-- Navigation -->
                                <div class="medication-continuation-footer">
                                    <button type="button" class="btn btn-outline-secondary" onclick="goToPreviousTab()">
                                        <i class="bx bx-arrow-back"></i> Back
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Media Tab -->
                <div class="tab-pane fade" id="media" role="tabpanel" aria-labelledby="media-tab">
                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-4">Media Upload</h5>
                            <p class="text-muted mb-4">Upload any relevant photos or documents for your consultation (Optional).</p>

                            <!-- Media Upload Areas -->
                            <div class="row">
                                <!-- Body Photos -->
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-body text-center">
                                            <h6 class="card-title">Body Photos <span class="text-danger">*</span></h6>
                                            <p class="text-muted small mb-2"><strong>Required - Upload in this order:</strong></p>
                                            <div class="text-start mb-3" style="font-size: 0.85rem;">
                                                <p class="mb-1"><span class="badge bg-danger">1st Required</span> Front body photo</p>
                                                <p class="mb-1"><span class="badge bg-danger">2nd Required</span> Side body photo</p>
                                                <p class="mb-0"><span class="badge bg-danger">3rd Required</span> Selfie photo</p>
                                            </div>
                                            <div id="body-photos-status" class="alert alert-warning small py-2">
                                                <i class="bx bx-info-circle"></i> <strong>0/3</strong> required photos uploaded
                                            </div>

                                            <!-- Upload Options -->
                                            <div class="row mb-3">
                                                <div class="col-6">
                                                    <button type="button" class="btn btn-outline-primary btn-sm w-100" onclick="document.getElementById('body-photos-input').click()">
                                                        <i class="bx bx-upload"></i> Upload Files
                                                    </button>
                                                </div>
                                                <div class="col-6">
                                                    <button type="button" class="btn btn-outline-success btn-sm w-100" onclick="openCamera('body-photos')">
                                                        <i class="bx bx-camera"></i> Take Photo
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="upload-area" onclick="document.getElementById('body-photos-input').click()">
                                                <i class="bx bx-camera text-muted" style="font-size: 48px;"></i>
                                                <p class="text-muted mt-2 mb-0">Click to upload body photos</p>
                                                <small class="text-muted">PNG, JPG up to 10MB each</small>
                                                <input type="file" id="body-photos-input" name="body_photos[]" multiple accept="image/*" style="display: none;">
                                            </div>
                                            <div id="body-photos-preview" class="mt-3"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Verification Documents (Optional) -->
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-body text-center">
                                            <h6 class="card-title">Verification Documents <span class="text-muted">(Optional)</span></h6>
                                            <p class="text-muted small mb-2"><strong>Upload in this order:</strong></p>
                                            <div class="text-start mb-3" style="font-size: 0.85rem;">
                                                <p class="mb-1"><span class="badge bg-secondary">1st</span> ID Front photo</p>
                                                <p class="mb-1"><span class="badge bg-secondary">2nd</span> ID Back photo</p>
                                                <p class="mb-0"><span class="badge bg-secondary">3rd</span> ID Selfie photo</p>
                                            </div>

                                            <!-- Upload Options -->
                                            <div class="row mb-3">
                                                <div class="col-6">
                                                    <button type="button" class="btn btn-outline-primary btn-sm w-100" onclick="document.getElementById('verification-input').click()">
                                                        <i class="bx bx-upload"></i> Upload Files
                                                    </button>
                                                </div>
                                                <div class="col-6">
                                                    <button type="button" class="btn btn-outline-success btn-sm w-100" onclick="openCamera('verification')">
                                                        <i class="bx bx-camera"></i> Take Photo
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="upload-area" onclick="document.getElementById('verification-input').click()">
                                                <i class="bx bx-file text-muted" style="font-size: 48px;"></i>
                                                <p class="text-muted mt-2 mb-0">Click to upload documents</p>
                                                <small class="text-muted">JPG, PNG up to 10MB each</small>
                                                <input type="file" id="verification-input" name="verification_documents[]" multiple accept="image/*" style="display: none;">
                                            </div>
                                            <div id="verification-preview" class="mt-3"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-danger">
                                <i class="bx bx-error-circle"></i>
                                <strong>Important:</strong> You must upload all 3 body photos (Front, Side, Selfie) to continue.
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-secondary" onclick="goToPreviousTab()">
                                    <i class="bx bx-arrow-back"></i> Back
                                </button>
                                <button type="button" class="btn btn-primary" onclick="saveAndContinue('media')" id="media-continue-btn" disabled>
                                    <span id="media-btn-text">Continue</span> <i class="bx bx-arrow-forward"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Products Tab -->
                <div class="tab-pane fade" id="products" role="tabpanel" aria-labelledby="products-tab">
                    <div class="row">
                        <div class="col-12">
                            <!-- Dose Tracking Guidance (Will be injected by JavaScript) -->
                            <div id="dose-tracking-container"></div>

                            <!-- Products Selection View (Medication choice already made in Medication tab) -->
                            <div id="products-selection-view d-none">
                                <h5 class="mb-4">Select Products</h5>
                                <p class="text-muted mb-4">Choose the products you'd like to re-order.</p>

                                <!-- Products Grid -->
                            <div class="row" id="products-container">
                                @php
                                    $originalItems = collect($orderData['items'])->where('is_original', true);
                                    $additionalItems = collect($orderData['items'])->where('is_original', false);
                                    $outOfStockItems = $originalItems->filter(function($item) {
                                        return $item['stock_quantity'] <= 0;
                                    });
                                @endphp

                                @if($outOfStockItems->count() > 0)
                                    <div class="col-12 mb-3">
                                        <div class="alert alert-warning">
                                            <i class="bx bx-info-circle"></i>
                                            <strong>Notice:</strong> {{ $outOfStockItems->count() }} product(s) from your original order are out of stock and have been hidden.
                                        </div>
                                    </div>
                                @endif

                                @if($originalItems->count() > 0)
                                    <!-- Original Order Items Section -->
                                    <div class="col-12 mb-4">
                                        <h6 class="text-primary mb-3">
                                            <i class="bx bx-package"></i>

                                        </h6>
                                    </div>

                                    @foreach($originalItems as $item)
                                        @if($item['stock_quantity'] > 0)
                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3 product-item"
                                             data-product-id="{{ $item['id'] }}"
                                             data-category="{{ strtolower(str_replace(' ', '-', explode(' ', $item['name'])[0])) }}"
                                             data-price="{{ $item['current_price'] }}"
                                             data-stock="{{ $item['stock_quantity'] }}"
                                             data-name="{{ $item['name'] }}">
                                            <div class="product-card-box original-item" data-product-id="{{ $item['id'] }}">
                                                <!-- Original Order Badge -->
                                                <div class="product-badge">
                                                    <span class="badge-original">From Original Order</span>
                                                </div>

                                                    <!-- Product Image -->
                                                <div class="product-image">
                                                        @if($item['image'])
                                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                                                        @else
                                                        <div class="product-placeholder">
                                                            <i class="bx bx-package"></i>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <!-- Product Info -->
                                                <div class="product-info">
                                                    <h6 class="product-title">{{ $item['name'] }}</h6>
                                                    <div class="product-price">
                                                        <span class="current-price">£{{ number_format($item['current_price'], 2) }}</span>
                                                        @if($item['current_price'] != $item['price'])
                                                            <span class="original-price">£{{ number_format($item['price'], 2) }}</span>
                                                        @endif
                                                    </div>
                                                    {{-- Stock badge removed --}}
                                                </div>

                                                <!-- Selection Controls -->
                                                @if($item['stock_quantity'] > 0)
                                                    <div class="product-controls">
                                                        <div class="form-check">
                                                            <input class="form-check-input item-checkbox"
                                                                   type="checkbox"
                                                                   value="{{ $item['id'] }}"
                                                                   id="item_{{ $item['id'] }}"
                                                                   data-price="{{ $item['current_price'] }}"
                                                                   data-name="{{ $item['name'] }}"
                                                                   data-max-qty="{{ $item['stock_quantity'] }}">
                                                            <label class="form-check-label" for="item_{{ $item['id'] }}">
                                                                Select this product
                                                            </label>
                                                        </div>

                                                        <div class="quantity-controls" style="display: none;" id="qty-controls-{{ $item['id'] }}">
                                                            <div class="quantity-input-group">
                                                                <button class="qty-btn qty-minus" type="button" data-item-id="{{ $item['id'] }}">
                                                                    <i class="bx bx-minus"></i>
                                                                </button>
                                                                <input type="number"
                                                                       class="quantity-input"
                                                                       name="quantity_{{ $item['id'] }}"
                                                                       value="{{ min($item['quantity'], max(1, $item['stock_quantity'])) }}"
                                                                       min="1"
                                                                       max="{{ max(1, $item['stock_quantity']) }}"
                                                                       data-item-id="{{ $item['id'] }}"
                                                                       id="qty-input-{{ $item['id'] }}">
                                                                <button class="qty-btn qty-plus" type="button" data-item-id="{{ $item['id'] }}">
                                                                    <i class="bx bx-plus"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="product-unavailable">
                                                        <span class="unavailable-badge">Out of Stock</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                @endif

                                @if($additionalItems->count() > 0)
                                    @foreach($additionalItems as $item)
                                        @if($item['stock_quantity'] > 0)
                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3 product-item"
                                             data-product-id="{{ $item['id'] }}"
                                             data-category="{{ strtolower(str_replace(' ', '-', explode(' ', $item['name'])[0])) }}"
                                             data-price="{{ $item['current_price'] }}"
                                             data-stock="{{ $item['stock_quantity'] }}"
                                             data-name="{{ $item['name'] }}">
                                            <div class="product-card-box additional-item" data-product-id="{{ $item['id'] }}">
                                                <!-- Product Image -->
                                                <div class="product-image">
                                                    @if($item['image'])
                                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                                                    @else
                                                        <div class="product-placeholder">
                                                            <i class="bx bx-package"></i>
                                                        </div>
                                                    @endif
                                                </div>

                                                <!-- Product Info -->
                                                <div class="product-info">
                                                    <h6 class="product-title">{{ $item['name'] }}</h6>
                                                    <div class="product-price">
                                                        <span class="current-price">£{{ number_format($item['current_price'], 2) }}</span>
                                                    </div>
                                                    {{-- Stock badge removed --}}
                                                </div>

                                                    <!-- Selection Controls -->
                                                    @if($item['stock_quantity'] > 0)
                                                    <div class="product-controls">
                                                        <div class="form-check">
                                                            <input class="form-check-input item-checkbox"
                                                                   type="checkbox"
                                                                   value="{{ $item['id'] }}"
                                                                   id="item_{{ $item['id'] }}"
                                                                   data-price="{{ $item['current_price'] }}"
                                                                   data-name="{{ $item['name'] }}"
                                                                   data-max-qty="{{ $item['stock_quantity'] }}">
                                                            <label class="form-check-label" for="item_{{ $item['id'] }}">
                                                                Select this product
                                                            </label>
                                                        </div>

                                                        <div class="quantity-controls" style="display: none;" id="qty-controls-{{ $item['id'] }}">
                                                            <div class="quantity-input-group">
                                                                <button class="qty-btn qty-minus" type="button" data-item-id="{{ $item['id'] }}">
                                                                    <i class="bx bx-minus"></i>
                                                                </button>
                                                                <input type="number"
                                                                       class="quantity-input"
                                                                       name="quantity_{{ $item['id'] }}"
                                                                       value="1"
                                                                       min="1"
                                                                       max="{{ max(1, $item['stock_quantity']) }}"
                                                                       data-item-id="{{ $item['id'] }}"
                                                                       id="qty-input-{{ $item['id'] }}"
                                                                       disabled>
                                                                <button class="qty-btn qty-plus" type="button" data-item-id="{{ $item['id'] }}">
                                                                    <i class="bx bx-plus"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        </div>
                                                    @else
                                                    <div class="product-unavailable">
                                                        <span class="unavailable-badge">Out of Stock</span>
                                                    </div>
                                                    @endif
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                @endif
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-secondary" onclick="goToPreviousTab()">
                                    <i class="bx bx-arrow-back"></i> Back
                                </button>
                                <button type="button" class="btn btn-primary" onclick="saveAndContinue('products')" id="products-continue-btn" disabled>
                                    Continue to Checkout <i class="bx bx-arrow-forward"></i>
                                </button>
                            </div>
                            </div>
                            <!-- End Products Selection View -->
                        </div>
                    </div>
                </div>

                <!-- Checkout Tab -->
                <div class="tab-pane fade" id="checkout" role="tabpanel" aria-labelledby="checkout-tab">
                    <div class="row">
                        <div class="col-lg-8">
                            <h5 class="mb-4">Order Summary</h5>

                            <!-- Selected Items -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h6 class="card-title">Selected Items</h6>
                                    <div id="selected-items-list">
                                        <p class="text-muted">No items selected</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Answers Summary -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h6 class="card-title">Health Questions Summary</h6>
                                    <p class="text-muted">You have answered <span id="answers-count">0</span> health questions.</p>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="goToTab('questions')">
                                        <i class="bx bx-edit"></i> Review Answers
                                    </button>
                                </div>
                            </div>

                            <!-- Media Summary -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h6 class="card-title">Uploaded Media</h6>
                                    <p class="text-muted">You have uploaded <span id="media-count">0</span> file(s).</p>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="goToTab('media')">
                                        <i class="bx bx-edit"></i> Manage Files
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <!-- Order Summary -->
                            <div class="card sticky-top" style="top: 20px;">
                                <div class="card-body">
                                    <h6 class="card-title">Order Summary</h6>
                                    <hr>

                                    <div id="order-summary">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Selected Items:</span>
                                            <span id="selected-count">0</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Subtotal:</span>
                                            <span id="subtotal">£0.00</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Shipping:</span>
                                            <span id="shipping-display">£{{ number_format($orderData['shipping'], 2) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Tax:</span>
                                            <span>£0.00</span>
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between fw-bold fs-5">
                                            <span>Total:</span>
                                            <span id="total">£0.00</span>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <button type="button" class="btn btn-success w-100 btn-lg" id="submit-consultation-order" disabled>
                                            <i class="bx bx-credit-card"></i> Go to Payment
                                        </button>
                                    </div>

                                    <div class="mt-3 text-center">
                                        <small class="text-muted">
                                            By submitting, you agree to our terms and conditions
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-outline-secondary" onclick="goToPreviousTab()">
                            <i class="bx bx-arrow-back"></i> Back
                        </button>
                        <button type="button" class="btn btn-outline-primary" onclick="window.location.href='{{ route('customer.orders.index') }}'">
                            <i class="bx bx-home"></i> Back to Orders
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Form for Submission -->
<form id="consultation-reorder-form" action="{{ route('customer.consultation.reorder.submit', $orderData['order_id']) }}" method="POST" enctype="multipart/form-data" style="display: none;">
    @csrf
    <input type="hidden" name="answers" id="answers-data">
    <input type="hidden" name="selected_products" id="selected-products-data">
    <input type="hidden" name="shipping" value="{{ $orderData['shipping'] }}">
    <input type="hidden" name="original_order_id" value="{{ $orderData['order_id'] }}">
    <!-- Body photos will be added here -->
    <div id="body-photos-container"></div>
    <!-- Verification documents will be added here -->
    <div id="verification-documents-container"></div>
</form>

<!-- Camera Modal -->
<div class="modal fade" id="cameraModal" tabindex="-1" aria-labelledby="cameraModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cameraModalLabel">Take Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div id="camera-container">
                    <video id="camera-video" autoplay playsinline style="width: 100%; max-width: 500px; height: auto;"></video>
                    <canvas id="camera-canvas" style="display: none;"></canvas>
                </div>
                <div id="camera-preview" class="mt-3" style="display: none;">
                    <img id="captured-image" style="max-width: 100%; height: auto;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="start-camera-btn" onclick="startCamera()">Start Camera</button>
                <button type="button" class="btn btn-success" id="capture-btn" onclick="capturePhoto()" style="display: none;">Capture Photo</button>
                <button type="button" class="btn btn-primary" id="retake-btn" onclick="retakePhoto()" style="display: none;">Retake</button>
                <button type="button" class="btn btn-success" id="save-photo-btn" onclick="savePhoto()" style="display: none;">Save Photo</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/js/image-compressor.js') }}"></script>
<script src="{{ asset('assets/js/camera-upload.js') }}"></script>
<script src="{{ asset('assets/js/consultation-reorder.js') }}"></script>

<script>
// Initialize with Blade data
document.addEventListener('DOMContentLoaded', function() {
    initializeConsultationReorder({
        fixedShippingCost: {{ $orderData['shipping'] }},
        orderItems: @json($orderData['items']),
        saveAnswersUrl: '{{ route('customer.consultation.reorder.save-answers', $orderData['order_id']) }}',
        saveMediaUrl: '{{ route('customer.consultation.reorder.save-media', $orderData['order_id']) }}'
    });
});
</script>
@endpush

