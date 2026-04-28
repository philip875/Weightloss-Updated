@extends('layouts.superadmin')
@section('content')
@include('loader.loader')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Discounts</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a  href="{{ route('super-admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.discounts.index') }}">Discounts</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ isset($discount) ? 'Edit' : 'Create' }} Discount</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-body">
            <h4>{{ isset($discount) ? 'Edit' : 'Create' }} Discount Code</h4>
            <p class="text-muted">NOTE: If discount quantity is empty or 0, then it will apply unlimited times.</p>
            <hr>

            <form action="{{ isset($discount) ? route('super-admin.discounts.update', $discount->id) : route('discounts.store') }}" method="POST">
                @csrf
                @if(isset($discount))
                    @method('PUT')
                @endif

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="code" class="form-label">Discount Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code"
                            value="{{ old('code', $discount->code ?? '') }}" required placeholder="ENTER DISCOUNT CODE">
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="type" class="form-label">Discount Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                            <option value="">Select</option>
                            <option value="percentage" {{ old('type', $discount->type ?? '') == 'percentage' ? 'selected' : '' }}>Percentage</option>
                            <option value="fixed_amount" {{ old('type', $discount->type ?? '') == 'fixed_amount' ? 'selected' : '' }}>Fixed Amount</option>
                            <option value="first_order" {{ old('type', $discount->type ?? '') == 'first_order' ? 'selected' : '' }}>First Order</option>

                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="value" class="form-label">Discount Amount/Percentage <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('value') is-invalid @enderror" id="value" name="value"
                            value="{{ old('value', $discount->value ?? '') }}" required placeholder="Enter Amount/Percentage">
                        <small id="valueHelp" class="form-text text-muted">For percentage, enter a value between 0-100</small>
                        @error('value')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="expires_at" class="form-label">Discount Expiry</label>
                        <input type="date" class="form-control @error('expires_at') is-invalid @enderror" id="expires_at" name="expires_at"
                            value="{{ old('expires_at', isset($discount) && $discount->expires_at ? $discount->expires_at->format('Y-m-d') : '') }}">
                        <small class="form-text text-muted">Leave empty for no expiry</small>
                        @error('expires_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="minimum_order_amount" class="form-label">Order Minimum Amount</label>
                        <input type="number" step="0.01" class="form-control @error('minimum_order_amount') is-invalid @enderror" id="minimum_order_amount"
                            name="minimum_order_amount" value="{{ old('minimum_order_amount', $discount->minimum_order_amount ?? '') }}"
                            placeholder="Enter minimum order amount">
                        <small class="form-text text-muted">Minimum order amount required to use this discount</small>
                        @error('minimum_order_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="quantity" class="form-label">Discount Quantity</label>
                        <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity"
                            value="{{ old('quantity', $discount->quantity ?? '') }}" placeholder="Enter quantity">
                        <small class="form-text text-muted">How many times this code can be used (leave empty for unlimited)</small>
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Product selection for product-specific discounts -->
                <div id="products-section" class="row mb-3" style="display: {{ old('type', $discount->type ?? '') == 'product_specific' ? 'flex' : 'none' }}">
                    <div class="col-12">
                        <label for="products" class="form-label">Select Products <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('products') is-invalid @enderror" id="products" name="products[]" multiple>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ isset($discount) && $discount->products->contains($product->id) ? 'selected' : '' }}>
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

                <!-- Category selection for category-specific discounts -->
                <div id="categories-section" class="row mb-3" style="display: {{ old('type', $discount->type ?? '') == 'category_specific' ? 'flex' : 'none' }}">
                    <div class="col-12">
                        <label for="categories" class="form-label">Select Categories <span class="text-danger">*</span></label>
                        <select class="form-select select2 @error('categories') is-invalid @enderror" id="categories" name="categories[]" multiple>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ isset($discount) && $discount->categories->contains($category->id) ? 'selected' : '' }}>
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
                                {{ old('active', isset($discount) && $discount->active ? 'checked' : '') }}>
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

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2({
            placeholder: "Select items",
            allowClear: true
        });

        // Show/hide product/category sections based on discount type
        $('#type').change(function() {
            let type = $(this).val();

            $('#products-section').hide();
            $('#categories-section').hide();

            if (type === 'product_specific') {
                $('#products-section').show();
            } else if (type === 'category_specific') {
                $('#categories-section').show();
            }

            // Show appropriate helper text for the value input
            if (type === 'percentage') {
                $('#valueHelp').text('For percentage, enter a value between 0-100');
            } else {
                $('#valueHelp').text('Enter the fixed amount to discount');
            }
        });

        // Trigger change on page load to ensure proper display
        $('#type').trigger('change');
    });
</script>
@endpush
@endsection
