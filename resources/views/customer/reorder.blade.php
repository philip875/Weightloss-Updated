@extends('layouts.customer')

@section('customer-content')
<div class="page-content">
    <!-- Breadcrumb -->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Re-Order</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('customer.orders.index') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customer.orders.index') }}">My Orders</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Re-Order</li>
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
    <div class="card radius-10 mb-4" id="orderInfoCard" style="display: none;">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-1">Re-Order from Order #{{ $orderData['order_number'] }}</h5>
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

    <!-- Re-Order Form -->
    <div class="card radius-10" id="reorderFormCard" style="display: none;">
        <div class="card-body">
            <h5 class="card-title">Select Items to Re-Order</h5>
            <hr>

            <form id="reorderForm" action="{{ route('orders.reorder', $orderData['order_id']) }}" method="POST">
                @csrf
                <input type="hidden" name="shipping" id="shipping" value="{{ $orderData['shipping'] }}">
                <input type="hidden" name="health_changed" id="health_changed" value="">
                <input type="hidden" name="original_order_id" value="{{ $orderData['order_id'] }}">

                <div class="row">
                    @foreach($orderData['items'] as $item)
                        <div class="col-lg-6 col-xl-4 mb-4">
                            <div class="card h-100 product-card" data-product-id="{{ $item['id'] }}">
                                <div class="card-body">
                                    <div class="product-item-card">
                                        <!-- Product Image -->
                                        <div class="text-center mb-3">
                                            @if($item['image'])
                                                <img src="{{ $item['image'] }}"
                                                     alt="{{ $item['name'] }}"
                                                     class="img-fluid rounded"
                                                     style="max-height: 150px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                     style="height: 150px;">
                                                    <i class="bx bx-package" style="font-size: 40px; color: #ccc;"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Product Info -->
                                        <h6 class="product-name mb-2">{{ $item['name'] }}</h6>

                                        <div class="product-details mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="text-muted">Original Price:</span>
                                                <span class="fw-bold">£{{ number_format($item['price'], 2) }}</span>
                                            </div>

                                            @if($item['current_price'] != $item['price'])
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="text-muted">Current Price:</span>
                                                    <span class="fw-bold text-{{ $item['current_price'] > $item['price'] ? 'danger' : 'success' }}">
                                                        £{{ number_format($item['current_price'], 2) }}
                                                    </span>
                                                </div>
                                            @endif

                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="text-muted">Original Qty:</span>
                                                <span>{{ $item['quantity'] }}</span>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="text-muted">Stock:</span>
                                                <span class="badge bg-{{ $item['stock_quantity'] > 0 ? 'success' : 'danger' }}">
                                                    {{ $item['stock_quantity'] > 0 ? $item['stock_quantity'] . ' available' : 'Out of stock' }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Selection Controls -->
                                        @if($item['stock_quantity'] > 0)
                                            <div class="form-check mb-3">
                                                <input class="form-check-input item-checkbox"
                                                       type="checkbox"
                                                       value="{{ $item['id'] }}"
                                                       id="item_{{ $item['id'] }}"
                                                       data-price="{{ $item['current_price'] }}"
                                                       data-name="{{ $item['name'] }}"
                                                       data-max-qty="{{ $item['stock_quantity'] }}">
                                                <label class="form-check-label fw-bold" for="item_{{ $item['id'] }}">
                                                    Add to Re-Order
                                                </label>
                                            </div>

                                            <div class="quantity-controls" style="display: none;" id="qty-controls-{{ $item['id'] }}">
                                                <label class="form-label">Quantity</label>
                                                <div class="input-group">
                                                    <button class="btn btn-outline-secondary qty-btn-minus" type="button" data-item-id="{{ $item['id'] }}">
                                                        <i class="bx bx-minus"></i>
                                                    </button>
                                                    <input type="number"
                                                           class="form-control text-center quantity-input"
                                                           name="quantity_{{ $item['id'] }}"
                                                           value="{{ min($item['quantity'], max(1, $item['stock_quantity'])) }}"
                                                           min="1"
                                                           max="{{ max(1, $item['stock_quantity']) }}"
                                                           data-item-id="{{ $item['id'] }}"
                                                           id="qty-input-{{ $item['id'] }}"
                                                           disabled>
                                                    <button class="btn btn-outline-secondary qty-btn-plus" type="button" data-item-id="{{ $item['id'] }}">
                                                        <i class="bx bx-plus"></i>
                                                    </button>
                                                </div>
                                                <small class="text-muted">Max: {{ $item['stock_quantity'] }} available</small>
                                            </div>
                                        @else
                                            <div class="text-center">
                                                <span class="badge bg-warning">Out of Stock</span>
                                                <p class="text-muted mt-2">This item is currently unavailable</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="row mt-4">
                    <div class="col-lg-6 ms-auto">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">Order Summary</h6>
                                <hr>

                                <div id="order-summary">
                                    <div id="selected-items-list" class="mb-3">
                                        <p class="text-muted">No items selected</p>
                                    </div>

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
                                        <span>£{{ $orderData['shipping'] }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Tax:</span>
                                        <span>£0.00</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between fw-bold">
                                        <span>Total:</span>
                                        <span id="total">£0.00</span>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary w-100" id="submit-reorder" disabled>
                                        <i class="bx bx-shopping-bag"></i> Proceed to Checkout
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Redirect to consultation reorder page on load

document.addEventListener('DOMContentLoaded', function() {
    // Redirect directly to consultation reorder page with better health confirmation UI
    redirectToConsultation();
});

function redirectToConsultation() {
    // Get the order ID
    const orderId = {{ $orderData['order_id'] }};

    // Store reorder intent in session/localStorage
    sessionStorage.setItem('reorder_in_progress', 'true');
    sessionStorage.setItem('reorder_order_id', orderId);

    // Redirect to consultation reorder page with better health confirmation UI
    window.location.href = `/consultation/reorder/${orderId}`;
}
</script>

@endpush
