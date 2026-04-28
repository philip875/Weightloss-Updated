@extends('layouts.superadmin')
@section('content')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Discounts</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.discounts.index') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.discounts.index') }}">Discounts</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create Discount</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-body">
            <h4>Create Discount Code</h4>

            <form action="{{ route('super-admin.discounts.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="code" class="form-label">Discount Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code"
                            value="{{ old('code') }}" required placeholder="ENTER DISCOUNT CODE">
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="type" class="form-label">Discount Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required onchange="handleTypeChange()">
                            <option value="">Select</option>
                            <option value="percentage" {{ old('type') == 'percentage' ? 'selected' : '' }}>Percentage</option>
                            <option value="fixed_amount" {{ old('type') == 'fixed_amount' ? 'selected' : '' }}>Fixed Amount</option>
                            <option value="first_order" {{ old('type') == 'first_order' ? 'selected' : '' }}>First Order</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="value" class="form-label">Discount Amount/Percentage <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('value') is-invalid @enderror" id="value" name="value"
                            value="{{ old('value') }}" required placeholder="Enter Amount/Percentage">
                        <small id="valueHelp" class="form-text text-muted">For percentage, enter a value between 0-100</small>
                        @error('value')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- First Order Type Selection (shown only for first_order type) -->
                <div id="first-order-section" class="row mb-3" style="display: none;">
                    <div class="col-md-6">
                        <label for="first_order_type" class="form-label">First Order Discount Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('first_order_type') is-invalid @enderror" id="first_order_type" name="first_order_type" onchange="handleFirstOrderTypeChange()">
                            <option value="">Select Type</option>
                            <option value="percentage" {{ old('first_order_type') == 'percentage' ? 'selected' : '' }}>Percentage</option>
                            <option value="fixed_amount" {{ old('first_order_type') == 'fixed_amount' ? 'selected' : '' }}>Fixed Amount</option>
                        </select>
                        @error('first_order_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="expires_at" class="form-label">Discount Expiry</label>
                        <input type="date" class="form-control @error('expires_at') is-invalid @enderror" id="expires_at" name="expires_at"
                            value="{{ old('expires_at') }}">
                        <small class="form-text text-muted">Leave empty for no expiry</small>
                        @error('expires_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="minimum_order_amount" class="form-label">Order Minimum Amount</label>
                        <input type="number" step="0.01" class="form-control @error('minimum_order_amount') is-invalid @enderror" id="minimum_order_amount"
                            name="minimum_order_amount" value="{{ old('minimum_order_amount') }}"
                            placeholder="Enter minimum order amount">
                        <small class="form-text text-muted">Minimum order amount required to use this discount</small>
                        @error('minimum_order_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="quantity" class="form-label">Discount Quantity</label>
                        <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity"
                            value="{{ old('quantity') }}" placeholder="Enter quantity">
                        <small class="form-text text-muted">How many times this code can be used (leave empty for unlimited)</small>
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Product selection for product-specific discounts (HIDDEN) -->
                <div id="products-section" class="row mb-3" style="display: none;">
                    <div class="col-12">
                        <label for="products" class="form-label">Select Products <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('products') is-invalid @enderror" id="products" name="products[]" multiple>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ in_array($product->id, old('products', [])) ? 'selected' : '' }}>
                                    {{ $product->title }} (${{ number_format($product->price, 2) }})
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Select products this discount applies to</small>
                        @error('products')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Category selection for category-specific discounts (HIDDEN) -->
                <div id="categories-section" class="row mb-3" style="display: none;">
                    <div class="col-12">
                        <label for="categories" class="form-label">Select Categories <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('categories') is-invalid @enderror" id="categories" name="categories[]" multiple>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ in_array($category->id, old('categories', [])) ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">Select categories this discount applies to</small>
                        @error('categories')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="active" name="active"
                                {{ old('active') ? 'checked' : '' }}>
                            <label class="form-check-label" for="active">Active</label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ route('super-admin.discounts.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Place this inline script right before the closing body tag for the most reliable execution -->
<script>
// Inline script for immediate execution
function handleTypeChange() {
    // Get the selected value
    var type = document.getElementById('type').value;

    // Get the sections
    var productsSection = document.getElementById('products-section');
    var categoriesSection = document.getElementById('categories-section');
    var firstOrderSection = document.getElementById('first-order-section');

    // Hide all sections initially
    productsSection.style.display = 'none';
    categoriesSection.style.display = 'none';
    firstOrderSection.style.display = 'none';

    // Show the relevant section based on selection
    // Note: product_specific and category_specific are kept hidden as requested
    if (type === 'first_order') {
        firstOrderSection.style.display = 'flex';
    }

    // Update value helper text based on type
    handleFirstOrderTypeChange();
}

function handleFirstOrderTypeChange() {
    var type = document.getElementById('type').value;
    var firstOrderType = document.getElementById('first_order_type').value;
    var valueHelp = document.getElementById('valueHelp');

    if (type === 'first_order') {
        if (firstOrderType === 'percentage') {
            valueHelp.textContent = 'For percentage, enter a value between 0-100';
        } else if (firstOrderType === 'fixed_amount') {
            valueHelp.textContent = 'Enter the fixed amount to discount';
        } else {
            valueHelp.textContent = 'Select first order discount type first';
        }
    } else if (type === 'percentage') {
        valueHelp.textContent = 'For percentage, enter a value between 0-100';
    } else if (type === 'fixed_amount') {
        valueHelp.textContent = 'Enter the fixed amount to discount';
    } else {
        valueHelp.textContent = 'Select discount type first';
    }
}

// Run on page load to set initial state
window.onload = function() {
    // Try to initialize the initial state
    handleTypeChange();

    // If there's an old selection from validation, set it too
    var oldType = "{{ old('type') }}";
    if (oldType === 'first_order') {
        document.getElementById('first-order-section').style.display = 'flex';
    }
    // Note: product_specific and category_specific sections remain hidden
};
</script>

@endsection

@push('scripts')
<script>
// This is the script that will be included in the scripts section
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Select2 if available
    if (typeof $.fn.select2 !== 'undefined') {
        $('.select2').select2({
            placeholder: "Select items",
            allowClear: true
        });
    }

    // Make sure our handleTypeChange function works
    var typeSelect = document.getElementById('type');
    if (typeSelect) {
        typeSelect.addEventListener('change', handleTypeChange);
    }

    var firstOrderTypeSelect = document.getElementById('first_order_type');
    if (firstOrderTypeSelect) {
        firstOrderTypeSelect.addEventListener('change', handleFirstOrderTypeChange);
    }

    // Force the initial state
    handleTypeChange();
});
</script>
@endpush
