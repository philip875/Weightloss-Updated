@extends('layouts.dispensary')
@section('dispensary-content')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Orders</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="#"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dispensary.orders.index') }}">Orders</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create Order</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title">Create New Order</h5>
                </div>
                <div>
                    <a href="{{ route('dispensary.orders.index') }}" class="btn btn-primary">Back to Orders</a>
                </div>
            </div>
            <hr>
            <form action="{{ route('dispensary.orders.store') }}" method="POST" id="createOrderForm">
                @csrf
                
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-primary mb-3">Customer Information</h6>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="user_id" class="form-label">Select Customer <span class="text-danger">*</span></label>
                        <select class="form-select select2" id="user_id" name="user_id" required>
                            <option value="">Select Customer</option>
                            @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('user_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} ({{ $customer->email }})
                            </option>
                            @endforeach
                        </select>
                        @error('user_id')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-primary mb-3">Doctor Information</h6>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="doctor_id" class="form-label">Select Doctor <span class="text-danger">*</span></label>
                        <select class="form-select select2" id="doctor_id" name="doctor_id" required>
                            <option value="">Select Doctor</option>
                            @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->name }} ({{ $doctor->email }})
                            </option>
                            @endforeach
                        </select>
                        @error('doctor_id')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-primary mb-3">Dispensary Information</h6>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="dispensary_id" class="form-label">Select Dispensary <span class="text-danger">*</span></label>
                        <select class="form-select select2" id="dispensary_id" name="dispensary_id" required>
                            <option value="">Select Dispensary</option>
                            @foreach($dispensaries as $dispensary)
                            <option value="{{ $dispensary->id }}" {{ old('dispensary_id') == $dispensary->id ? 'selected' : '' }}>
                                {{ $dispensary->name }} ({{ $dispensary->address }}, {{ $dispensary->city }})
                            </option>
                            @endforeach
                        </select>
                        @error('dispensary_id')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-primary mb-3">Products</h6>
                    </div>
                    <div class="col-md-12">
                        <div class="product-items">
                            <div class="product-item mb-3">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-5">
                                        <label class="form-label">Product <span class="text-danger">*</span></label>
                                        <select class="form-select product-select" name="items[0][product_id]" required onchange="updateProductDetails(this, 0)">
                                            <option value="">Select Product</option>
                                            @foreach($products as $product)
                                            <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-name="{{ $product->title }}">
                                                {{ $product->title }} - ${{ number_format($product->price, 2) }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="items[0][product_name]" class="product-name-input">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Price <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control price-input" name="items[0][price]" step="0.01" min="0.01" required readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control quantity-input" name="items[0][quantity]" value="1" min="1" required onchange="calculateSubtotal(0)">
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <button type="button" class="btn btn-danger remove-product" onclick="removeProduct(this)" style="display: none;"><i class="bx bx-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <button type="button" class="btn btn-outline-primary" id="addProductBtn">
                                <i class="bx bx-plus"></i> Add Another Product
                            </button>
                        </div>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-primary mb-3">Shipping Information</h6>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="shipping_details_recipient_name" class="form-label">Recipient Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_recipient_name" name="shipping_details[recipient_name]" value="{{ old('shipping_details.recipient_name') }}" required>
                        @error('shipping_details.recipient_name')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="shipping_details_phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_phone_number" name="shipping_details[phone_number]" value="{{ old('shipping_details.phone_number') }}" required>
                        @error('shipping_details.phone_number')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="shipping_details_address_line1" class="form-label">Address Line 1 <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_address_line1" name="shipping_details[address_line1]" value="{{ old('shipping_details.address_line1') }}" required>
                        @error('shipping_details.address_line1')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="shipping_details_address_line2" class="form-label">Address Line 2</label>
                        <input type="text" class="form-control" id="shipping_details_address_line2" name="shipping_details[address_line2]" value="{{ old('shipping_details.address_line2') }}">
                        @error('shipping_details.address_line2')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="shipping_details_city" class="form-label">City <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_city" name="shipping_details[city]" value="{{ old('shipping_details.city') }}" required>
                        @error('shipping_details.city')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="shipping_details_state" class="form-label">State <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_state" name="shipping_details[state]" value="{{ old('shipping_details.state') }}" required>
                        @error('shipping_details.state')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="shipping_details_postal_code" class="form-label">Postal Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_postal_code" name="shipping_details[postal_code]" value="{{ old('shipping_details.postal_code') }}" required>
                        @error('shipping_details.postal_code')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="shipping_details_country" class="form-label">Country <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_country" name="shipping_details[country]" value="{{ old('shipping_details.country', 'US') }}" required>
                        @error('shipping_details.country')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-primary mb-3">Order Details</h6>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="notes" class="form-label">Order Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                        @error('notes')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mx-auto">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td class="fw-bold">Subtotal:</td>
                                        <td class="text-end">$<span id="subtotal">0.00</span>
                                            <input type="hidden" name="subtotal" id="subtotal-input" value="0">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Tax (5%):</td>
                                        <td class="text-end">$<span id="tax">0.00</span>
                                            <input type="hidden" name="tax" id="tax-input" value="0">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Shipping:</td>
                                        <td class="text-end">
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="number" class="form-control text-end" id="shipping-input" name="shipping" value="{{ old('shipping', '10.00') }}" step="0.01" min="0" onchange="calculateTotal()">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Discount:</td>
                                        <td class="text-end">
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="number" class="form-control text-end" id="discount-input" name="discount" value="{{ old('discount', '0.00') }}" step="0.01" min="0" onchange="calculateTotal()">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Total:</td>
                                        <td class="text-end fw-bold">$<span id="total">0.00</span>
                                            <input type="hidden" name="total" id="total-input" value="0">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-12 text-center">
                        <button type="submit" class="btn btn-primary px-5">Create Order</button>
                        <a href="{{ route('dispensary.orders.index') }}" class="btn btn-secondary px-5 ms-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Product Template (Hidden) -->
<template id="product-template">
    <div class="product-item mb-3">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Product <span class="text-danger">*</span></label>
                <select class="form-select product-select" name="items[INDEX][product_id]" required onchange="updateProductDetails(this, INDEX)">
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-name="{{ $product->title }}">
                        {{ $product->title }} - ${{ number_format($product->price, 2) }}
                    </option>
                    @endforeach
                </select>
                <input type="hidden" name="items[INDEX][product_name]" class="product-name-input">
            </div>
            <div class="col-md-3">
                <label class="form-label">Price <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input type="number" class="form-control price-input" name="items[INDEX][price]" step="0.01" min="0.01" required readonly>
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label">Quantity <span class="text-danger">*</span></label>
                <input type="number" class="form-control quantity-input" name="items[INDEX][quantity]" value="1" min="1" required onchange="calculateSubtotal(INDEX)">
            </div>
            <div class="col-md-2 text-end">
                <button type="button" class="btn btn-danger remove-product" onclick="removeProduct(this)"><i class="bx bx-trash"></i></button>
            </div>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
// Script remains the same as in the previous version
let productCount = 1;

document.addEventListener('DOMContentLoaded', function() {
    // Initialize select2 if available
    if (typeof $.fn.select2 !== 'undefined') {
        $('.select2').select2({
            width: '100%'
        });
    }

    // Add product button click
    document.getElementById('addProductBtn').addEventListener('click', function() {
        addProductRow();
    });

    // Auto-fill shipping details from customer profile
    document.getElementById('user_id').addEventListener('change', function() {
        const customerId = this.value;
        if (customerId) {
            fetch(`/api/customers/${customerId}/shipping-info`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const customerProfile = data.data;
                        document.getElementById('shipping_details_recipient_name').value = customerProfile.name;
                        document.getElementById('shipping_details_phone_number').value = customerProfile.phone_number;
                        document.getElementById('shipping_details_address_line1').value = customerProfile.address;
                        document.getElementById('shipping_details_city').value = customerProfile.city;
                        document.getElementById('shipping_details_state').value = customerProfile.state;
                        document.getElementById('shipping_details_postal_code').value = customerProfile.postal_code;
                        document.getElementById('shipping_details_country').value = customerProfile.country;
                    }
                })
                .catch(error => console.error('Error fetching customer data:', error));
        }
    });

    // Form validation before submit
    document.getElementById('createOrderForm').addEventListener('submit', function(e) {
        // Check if at least one product is added with a valid selection
        const productSelects = document.querySelectorAll('select[name$="[product_id]"]');
        let validProductsCount = 0;
        
        productSelects.forEach(select => {
            if (select.value !== '') {
                validProductsCount++;
                
                // Set the product name from the selected option's data-name attribute
                const selectedOption = select.options[select.selectedIndex];
                const productName = selectedOption.getAttribute('data-name');
                const productItem = select.closest('.product-item');
                const productNameInput = productItem.querySelector('.product-name-input');
                
                if (productNameInput) {
                    productNameInput.value = productName;
                }
            }
        });

        if (validProductsCount === 0) {
            e.preventDefault();
            alert('Please add at least one product to the order.');
            return false;
        }

        // Calculate final order total before submission
        calculateOrderTotals();
        
        return true;
    });

    // Initialize the first product row if present
    const firstProductSelect = document.querySelector('.product-select');
    if (firstProductSelect) {
        updateProductDetails(firstProductSelect, 0);
    }
});

// Add a new product row
function addProductRow() {
    const template = document.getElementById('product-template').innerHTML;
    const newRow = template.replace(/INDEX/g, productCount);
    
    // Create a temporary container for the new HTML
    const tempContainer = document.createElement('div');
    tempContainer.innerHTML = newRow;
    
    // Append the new row to the product-items container
    document.querySelector('.product-items').appendChild(tempContainer.firstElementChild);

    // Show all remove buttons
    document.querySelectorAll('.remove-product').forEach(button => {
        button.style.display = 'block';
    });

    // Initialize select2 for the new select if available
    if (typeof $.fn.select2 !== 'undefined') {
        $(`.product-items .product-select:last`).select2({
            width: '100%'
        });
    }

    productCount++;
}

// Remove a product row
function removeProduct(button) {
    const productItem = button.closest('.product-item');
    productItem.remove();

    // If only one product item left, hide its remove button
    const remainingItems = document.querySelectorAll('.product-item');
    if (remainingItems.length === 1) {
        remainingItems[0].querySelector('.remove-product').style.display = 'none';
    }

    // Recalculate totals
    calculateOrderTotals();
}

// Update product details when product is selected
function updateProductDetails(selectElement, index) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    
    if (selectedOption && selectedOption.value) {
        const price = selectedOption.getAttribute('data-price');
        const productName = selectedOption.getAttribute('data-name');
        
        const productItem = selectElement.closest('.product-item');
        const priceInput = productItem.querySelector('.price-input');
        const productNameInput = productItem.querySelector('.product-name-input');
        
        if (priceInput) {
            priceInput.value = price;
        }
        
        if (productNameInput) {
            productNameInput.value = productName;
        }
    }

    calculateSubtotal(index);
}

// Calculate subtotal for a product
function calculateSubtotal(index) {
    // Calculate order totals directly
    calculateOrderTotals();
}

// Calculate order totals
function calculateOrderTotals() {
    let subtotal = 0;

    // Sum up all product items
    document.querySelectorAll('.product-item').forEach(item => {
        const priceInput = item.querySelector('.price-input');
        const quantityInput = item.querySelector('.quantity-input');
        const productSelect = item.querySelector('.product-select');
        
        if (priceInput && quantityInput && productSelect) {
            const price = parseFloat(priceInput.value) || 0;
            const quantity = parseInt(quantityInput.value) || 0;
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            
            // Ensure product name is set in the hidden input
            const productNameInput = item.querySelector('.product-name-input');
            if (productNameInput && selectedOption) {
                productNameInput.value = selectedOption.getAttribute('data-name') || '';
            }
            
            subtotal += price * quantity;
        }
    });

    // Calculate tax (5%)
    const taxRate = 0.05;
    const tax = subtotal * taxRate;

    // Get shipping and discount
    const shippingInput = document.getElementById('shipping-input');
    const discountInput = document.getElementById('discount-input');
    
    const shipping = shippingInput ? (parseFloat(shippingInput.value) || 0) : 0;
    const discount = discountInput ? (parseFloat(discountInput.value) || 0) : 0;

    // Calculate total
    const total = subtotal + tax + shipping - discount;

    // Update displayed values
    const subtotalElement = document.getElementById('subtotal');
    const taxElement = document.getElementById('tax');
    const totalElement = document.getElementById('total');
    
    if (subtotalElement) subtotalElement.textContent = subtotal.toFixed(2);
    if (taxElement) taxElement.textContent = tax.toFixed(2);
    if (totalElement) totalElement.textContent = total.toFixed(2);

    // Update hidden inputs
    const subtotalInput = document.getElementById('subtotal-input');
    const taxInput = document.getElementById('tax-input');
    const totalInput = document.getElementById('total-input');
    
    if (subtotalInput) subtotalInput.value = subtotal.toFixed(2);
    if (taxInput) taxInput.value = tax.toFixed(2);
    if (totalInput) totalInput.value = total.toFixed(2);
}

// Calculate total when shipping or discount changes
function calculateTotal() {
    calculateOrderTotals();
}
</script>