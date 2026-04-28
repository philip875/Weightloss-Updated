@extends('layouts.customer')

@section('customer-content')
<div class="page-content">
    <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
        <div class="breadcrumb-title pe-3">Checkout</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="p-0 mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('customer.orders.index') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customer.orders.index') }}">Orders</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card radius-10">
                <div class="card-header">
                    <h5 class="mb-0 card-title">Order Summary - #{{ $order->order_number }}</h5>
                </div>
                <div class="card-body">
                    @if($order->notes)
                        <div class="alert alert-info">
                            <i class="bx bx-info-circle"></i> {{ $order->notes }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->product && $item->product->files->count() > 0)
                                                @php
                                                    $mainFile = $item->product->files->where('is_main', true)->first()
                                                             ?: $item->product->files->first();
                                                @endphp
                                                <img src="{{ $mainFile->url }}" alt="{{ $item->product_name }}"
                                                     class="rounded me-3" width="50" height="50"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <div class="rounded bg-light d-flex align-items-center justify-content-center me-3"
                                                     style="width: 50px; height: 50px; display: none;">
                                                    <i class="bx bx-package"></i>
                                                </div>
                                            @else
                                                <div class="rounded bg-light d-flex align-items-center justify-content-center me-3"
                                                     style="width: 50px; height: 50px;">
                                                    <i class="bx bx-package"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $item->product_name }}</h6>
                                                @if($item->product)
                                                    <small class="text-muted">{{ $item->product->SKU ?? '' }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>£{{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>£{{ number_format($item->subtotal, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 offset-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Subtotal:</strong></td>
                                    <td class="text-end"><strong>£{{ number_format($order->subtotal, 2) }}</strong></td>
                                </tr>
                                @if($order->shipping > 0)
                                <tr>
                                    <td>Shipping:</td>
                                    <td class="text-end">£{{ number_format($order->shipping, 2) }}</td>
                                </tr>
                                @endif
                                @if($order->tax > 0)
                                <tr>
                                    <td>Tax:</td>
                                    <td class="text-end">£{{ number_format($order->tax, 2) }}</td>
                                </tr>
                                @endif
                                @if($order->discount > 0)
                                <tr>
                                    <td>Discount:</td>
                                    <td class="text-end text-success">-£{{ number_format($order->discount, 2) }}</td>
                                </tr>
                                @endif
                                <tr class="border-top">
                                    <td><strong>Total:</strong></td>
                                    <td class="text-end"><strong class="h5 text-primary" id="order-total">£{{ number_format($order->total, 2) }}</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card radius-10">
                <div class="card-header">
                    <h5 class="mb-0 card-title">Payment</h5>
                </div>
                <div class="card-body">
                    @if($order->doctor)
                        <div class="mb-3">
                            <h6>Prescriber</h6>
                            <div class="d-flex align-items-center">
                                @if(isset($order->doctor->profilePhoto) && $order->doctor->profilePhoto->filepath)
                                    <img src="{{ Storage::url($order->doctor->profilePhoto->filepath) }}"
                                         alt="{{ $order->doctor->name }}" class="rounded-circle me-3" width="40" height="40">
                                @else
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3"
                                         style="width: 40px; height: 40px">
                                        <i class="bx bx-user"></i>
                                    </div>
                                @endif
                                <div>
                                    <strong>{{ $order->doctor->name }}</strong>
                                </div>
                            </div>
                        </div>
                        <hr>
                    @endif

                    <div id="checkout-container">
                        @if($checkoutSessionToken && $checkoutSessionId)
                            <!-- Form for AJAX submission -->
                            <form id="checkout-form" action="{{ route('checkout.process', $order->id) }}" method="POST">
                                @csrf

                                @php
                                    $amountInPence = (int) round($initialAmount * 100);
                                @endphp

                                <super-checkout
                                    amount="{{ $amountInPence }}"
                                    data-amount-container="true"
                                    checkout-session-token="{{ $checkoutSessionToken }}"
                                    checkout-session-id="{{ $checkoutSessionId }}">
                                </super-checkout>

                                <div class="gap-2 mt-3 d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg" id="place-order-btn" disabled>
                                        <i class="bx bx-credit-card me-2"></i>Place Order
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-danger">
                                <i class="bx bx-error-circle"></i>
                                Payment system is currently unavailable. Please try again later.
                            </div>
                            <div class="gap-2 mt-3 d-grid">
                                <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-secondary">
                                    <i class="bx bx-arrow-back me-2"></i>Back to Orders
                                </a>
                            </div>
                        @endif

                        <div id="payment-message" class="mt-3" style="display: none;"></div>
                    </div>

                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="bx bx-shield-check text-success"></i>
                            Your payment information is secure and encrypted
                        </small>
                    </div>
                </div>
            </div>

            <div class="mt-3 card radius-10">
                <div class="text-center card-body">
                    <h6>Need Help?</h6>
                    <p class="mb-3 text-muted small">Contact our support team if you have any questions</p>
                    <a href="mailto:support@example.com" class="btn btn-outline-primary btn-sm">
                        <i class="bx bx-envelope me-1"></i>Contact Support
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
let isProcessing = false;

function updateSuperCheckoutAmount() {
    const orderTotal = document.getElementById('order-total');
    const totalValue = orderTotal ? parseFloat(orderTotal.textContent.replace('£', '')) : {{ $order->total }};
    const amountInPence = Math.round(totalValue * 100);

    const superCheckout = document.querySelector('super-checkout');
    if (superCheckout) {
        superCheckout.setAttribute('amount', amountInPence.toString());
    }
}

async function handlePlaceOrderClicked() {
    if (isProcessing) {
        return;
    }

    isProcessing = true;

    try {
        const payButton = document.getElementById('place-order-btn');
        if (payButton) {
            payButton.innerHTML = '<i class="bx bx-loader-alt bx-spin me-2"></i>Processing...';
            payButton.disabled = true;
        }

        updateSuperCheckoutAmount();

        const result = await window.superCheckout.submit();

        if (result.status === "FAILURE") {
            // Reset button immediately, no alerts
            if (payButton) {
                payButton.innerHTML = '<i class="bx bx-credit-card me-2"></i>Place Order';
                payButton.disabled = false;
            }
            isProcessing = false;

        } else if (result.status === "SUCCESS") {
            // Update button to show success
            if (payButton) {
                payButton.innerHTML = '<i class="bx bx-check me-2"></i>Processing...';
                payButton.style.backgroundColor = '#28a745';
            }

            // Prepare form for submission
            const form = document.getElementById('checkout-form');
            if (form) {
                // Remove any existing hidden fields to avoid duplicates
                form.querySelectorAll('input[type="hidden"]').forEach(input => {
                    if (['payment_status', 'payment_id', 'payment_amount'].includes(input.name)) {
                        input.remove();
                    }
                });

                // Add payment data as hidden fields
                const hiddenFields = [
                    { name: 'payment_status', value: 'paid' },
                    { name: 'payment_id', value: result.paymentId || '' },
                    { name: 'payment_amount', value: '{{ $order->total }}' }
                ];

                hiddenFields.forEach(field => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = field.name;
                    input.value = field.value;
                    form.appendChild(input);
                });

                // Clear processing state and submit the form immediately
                isProcessing = false;
                form.submit();
            }
        }
    } catch (error) {
        // Reset button on error, no alerts
        const payButton = document.getElementById('place-order-btn');
        if (payButton) {
            payButton.innerHTML = '<i class="bx bx-credit-card me-2"></i>Place Order';
            payButton.style.backgroundColor = '';
            payButton.disabled = false;
        }
        isProcessing = false;
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    const payButton = document.getElementById('place-order-btn');
    if (payButton) {
        payButton.addEventListener('click', function(e) {
            e.preventDefault();
            handlePlaceOrderClicked();
        });
    }

    // Wait for SuperCheckout to initialize
    let checkCount = 0;
    const maxChecks = 10;

    const checkSuperCheckout = () => {
        checkCount++;

        if (window.superCheckout && typeof window.superCheckout.submit === 'function') {
            if (payButton) {
                payButton.disabled = false;
            }
        } else if (checkCount < maxChecks) {
            setTimeout(checkSuperCheckout, 1000);
        } else {
            const messageDiv = document.getElementById('payment-message');
            if (messageDiv) {
                messageDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bx bx-error-circle"></i> Payment system failed to load. Please refresh the page.
                    </div>
                `;
                messageDiv.style.display = 'block';
            }
        }
    };

    setTimeout(checkSuperCheckout, 1000);
});

// Clean up processing state on form submission
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('checkout-form');
    if (form) {
        form.addEventListener('submit', function() {
            isProcessing = false; // Clear processing state when form submits
        });
    }
});
</script>
@endsection
