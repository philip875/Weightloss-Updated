@extends('layouts.customer')

@section('customer-content')
<div class="page-content">
    <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
        <div class="breadcrumb-title pe-3">Prescribe Order Payment</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="p-0 mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('customer.prescribe.orders') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customer.prescribe.orders') }}">Prescribe Orders</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Payment</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card radius-10">
                <div class="card-header">
                    <h5 class="mb-0 card-title">Prescribe Order Payment - #{{ $order->order_number }}</h5>
                </div>
                <div class="card-body">
                    @if($order->amendment_status == 'amended')
                        <div class="alert alert-info">
                            <i class="bx bx-info-circle"></i>
                            This is an amended prescribe order. You're paying for the additional amount due.
                            @if($order->amendment_reason)
                                <br><strong>Amendment Reason:</strong> {{ $order->amendment_reason }}
                            @endif
                        </div>
                    @endif

                    @if($order->notes)
                        <div class="border alert alert-light">
                            <i class="bx bx-note"></i> {{ $order->notes }}
                        </div>
                    @endif

                    <!-- Payment Summary -->
                    <div class="mb-4 row">
                        <div class="col-md-6">
                            <div class="p-3 rounded bg-light">
                                <h6 class="mb-2 text-muted">Order Information</h6>
                                <p class="mb-1"><strong>Order Number:</strong> #{{ $order->order_number }}</p>
                                <p class="mb-1"><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
                                <p class="mb-1"><strong>Status:</strong>
                                    <span class="badge bg-info">{{ ucfirst($order->status) }}</span>
                                </p>
                                @if($order->amendment_status)
                                    <p class="mb-0"><strong>Amendment:</strong>
                                        <span class="badge bg-warning">{{ ucfirst($order->amendment_status) }}</span>
                                    </p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded bg-light">
                                <h6 class="mb-2 text-muted">Payment Breakdown</h6>
                                <p class="mb-1"><strong>Order Total:</strong> £{{ number_format($order->total, 2) }}</p>
                                <p class="mb-1"><strong>Amount Paid:</strong> £{{ number_format($order->total, 2) - $pendingAmount }}</p>
                                <hr>
                                {{-- <p class="mb-0 h5 text-primary"><strong>Amount Due:</strong> £{{ number_format($pendingAmount, 2) }}</p> --}}
                            </div>
                        </div>
                    </div>

                    <!-- Prescribed Items -->
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead>
                                <tr>
                                    <th>Prescribed Product</th>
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
                                                    <i class="bx bx-plus-medical"></i>
                                                </div>
                                            @else
                                                <div class="rounded bg-light d-flex align-items-center justify-content-center me-3"
                                                     style="width: 50px; height: 50px;">
                                                    <i class="bx bx-plus-medical"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $item->product_name }}</h6>
                                                @if($item->product)
                                                    <small class="text-muted">{{ $item->product->SKU ?? '' }}</small>
                                                @endif
                                                <br>
                                                <small class="badge bg-success">Prescribed</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>£{{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>£{{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 offset-md-6">
                            <table class="table table-borderless">
                                @if($order->original_amount && $order->original_amount != $order->total)
                                    <tr>
                                        <td><strong>Original Amount:</strong></td>
                                        <td class="text-end"><strong>£{{ number_format($order->original_amount, 2) }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Amendment Difference:</td>
                                        <td class="text-end">
                                            @if($order->amount_difference > 0)
                                                <span class="text-primary">+£{{ number_format($order->amount_difference, 2) }}</span>
                                            @else
                                                <span class="text-success">£{{ number_format($order->amount_difference, 2) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                                <tr>
                                    <td><strong>Order Total:</strong></td>
                                    <td class="text-end"><strong>£{{ number_format($order->total, 2) }}</strong></td>
                                </tr>
                                @if($order->shipping > 0)
                                <tr>
                                    <td>Shipping:</td>
                                    <td class="text-end">£{{ number_format($order->shipping, 2) }}</td>
                                </tr>
                                @endif
                                @if($order->discount > 0)
                                <tr>
                                    <td>Discount:</td>
                                    <td class="text-end text-success">-£{{ number_format($order->discount, 2) }}</td>
                                </tr>
                                @endif
                                <tr class="text-muted">
                                    <td>Previously Paid:</td>
                                    <td class="text-end">-£{{ number_format($paymentSummary['total_paid'], 2) }}</td>
                                </tr>
                                @if($paymentSummary['total_refunded'] > 0)
                                <tr class="text-muted">
                                    <td>Refunded:</td>
                                    <td class="text-end">+£{{ number_format($paymentSummary['total_refunded'], 2) }}</td>
                                </tr>
                                @endif
                                <tr class="border-top">
                                    <td><strong class="text-primary">Amount Due:</strong></td>
                                    <td class="text-end"><strong class="h5 text-primary" id="payment-total">£{{ number_format($pendingAmount, 2) }}</strong></td>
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
                    <h5 class="mb-0 card-title">Complete Payment</h5>
                </div>
                <div class="card-body">
                    @if($order->doctor)
                        <div class="mb-3">
                            <h6>Prescribing Doctor</h6>
                            <div class="d-flex align-items-center">
                                @if(isset($order->doctor->profilePhoto) && $order->doctor->profilePhoto->filepath)
                                    <img src="{{ Storage::url($order->doctor->profilePhoto->filepath) }}"
                                         alt="{{ $order->doctor->name }}" class="rounded-circle me-3" width="40" height="40">
                                @else
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3"
                                         style="width: 40px; height: 40px">
                                        <i class="bx bx-user-plus"></i>
                                    </div>
                                @endif
                                <div>
                                    <strong>{{ $order->doctor->name }}</strong>
                                    <br>
                                    <small class="text-muted">Medical Prescriber</small>
                                </div>
                            </div>
                        </div>
                        <hr>
                    @endif

                    <div id="checkout-container">
                        @if($checkoutSessionToken && $checkoutSessionId)
                            <!-- Form for payment submission -->
                            <form id="prescribe-payment-form" action="{{ route('customer.prescribe.orders.process-payment', $order->id) }}" method="POST">
                                @csrf

                                @php
                                    $amountInPence = (int) round($pendingAmount * 100);
                                @endphp

                                <div class="mb-3 text-center">
                                    <div class="p-3 rounded bg-primary bg-opacity-10">
                                        <h6 class="mb-1 text-primary">Payment Amount</h6>
                                        <h4 class="mb-0 text-primary">£{{ number_format($pendingAmount, 2) }}</h4>
                                    </div>
                                </div>

                                <super-checkout
                                    amount="{{ $amountInPence }}"
                                    data-amount-container="true"
                                    checkout-session-token="{{ $checkoutSessionToken }}"
                                    checkout-session-id="{{ $checkoutSessionId }}">
                                </super-checkout>

                                <div class="gap-2 mt-3 d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg" id="pay-prescribe-order-btn" disabled>
                                        <i class="bx bx-credit-card me-2"></i>Pay £{{ number_format($pendingAmount, 2) }}
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-danger">
                                <i class="bx bx-error-circle"></i>
                                Payment system is currently unavailable. Please try again later.
                            </div>
                            <div class="gap-2 mt-3 d-grid">
                                <a href="{{ route('customer.prescribe.orders.show', $order->id) }}" class="btn btn-outline-secondary">
                                    <i class="bx bx-arrow-back me-2"></i>Back to Order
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
        </div>
    </div>
</div>

<!-- Super Payments Script -->
<script src="https://cdn.superpayments.com/js/payment.js"></script>

<script>
let isProcessing = false;

async function handlePrescribePaymentClicked() {
    if (isProcessing) {
        return;
    }

    isProcessing = true;

    try {
        const payButton = document.getElementById('pay-prescribe-order-btn');
        if (payButton) {
            payButton.innerHTML = '<i class="bx bx-loader-alt bx-spin me-2"></i>Processing Payment...';
            payButton.disabled = true;
        }

        // Get customer information
        const customerInfo = {
            firstName: '{{ Auth::user()->first_name ?? Auth::user()->name }}',
            lastName: '{{ Auth::user()->last_name ?? "" }}',
            email: '{{ Auth::user()->email }}',
            phoneNumber: '{{ Auth::user()->phone ?? "" }}'
        };

        const result = await window.superCheckout.submit({
            customerInformation: customerInfo
        });

        if (result.status === "FAILURE") {
            // Reset button on failure
            if (payButton) {
                payButton.innerHTML = '<i class="bx bx-credit-card me-2"></i>Pay £{{ number_format($pendingAmount, 2) }}';
                payButton.disabled = false;
            }

            // Show error message
            const messageDiv = document.getElementById('payment-message');
            if (messageDiv) {
                messageDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bx bx-error-circle"></i> ${result.errorMessage || 'Payment failed. Please try again.'}
                    </div>
                `;
                messageDiv.style.display = 'block';

                // Hide message after 5 seconds
                setTimeout(() => {
                    messageDiv.style.display = 'none';
                }, 5000);
            }

            isProcessing = false;

        } else if (result.status === "SUCCESS") {
            // Update button to show success
            if (payButton) {
                payButton.innerHTML = '<i class="bx bx-check me-2"></i>Processing...';
                payButton.style.backgroundColor = '#28a745';
            }

            // Submit the form to process payment on server
            const form = document.getElementById('prescribe-payment-form');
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
                    { name: 'payment_amount', value: '{{ $pendingAmount }}' }
                ];

                hiddenFields.forEach(field => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = field.name;
                    input.value = field.value;
                    form.appendChild(input);
                });

                // Clear processing state and submit the form
                isProcessing = false;
                form.submit();
            }
        }
    } catch (error) {
        console.error('Payment error:', error);

        // Reset button on error
        const payButton = document.getElementById('pay-prescribe-order-btn');
        if (payButton) {
            payButton.innerHTML = '<i class="bx bx-credit-card me-2"></i>Pay £{{ number_format($pendingAmount, 2) }}';
            payButton.style.backgroundColor = '';
            payButton.disabled = false;
        }

        // Show error message
        const messageDiv = document.getElementById('payment-message');
        if (messageDiv) {
            messageDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bx bx-error-circle"></i> An error occurred while processing payment. Please try again.
                </div>
            `;
            messageDiv.style.display = 'block';
        }

        isProcessing = false;
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    const payButton = document.getElementById('pay-prescribe-order-btn');
    if (payButton) {
        payButton.addEventListener('click', function(e) {
            e.preventDefault();
            handlePrescribePaymentClicked();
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
    const form = document.getElementById('prescribe-payment-form');
    if (form) {
        form.addEventListener('submit', function() {
            isProcessing = false; // Clear processing state when form submits
        });
    }
});
</script>
@endsection
