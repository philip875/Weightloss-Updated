@extends('layouts.customer')
@section('customer-content')
<div class="page-content">
     <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Order #{{ $order->id }} Details</h4>

                    <div class="d-flex gap-2 align-items-center">
                        <button type="button" class="btn" style="background-color: #fff !important; color: #000 !important; border: 1px solid #ddd !important;" onclick="showReviewModal({{ $order->id }})">
                            <i class="fas fa-clipboard-list me-1"></i>Submit Health Review
                        </button>
                        @php
                            $statusLabels = [
                                'pending' => ['warning', 'Awaiting Prescriber'],
                                'awaiting_customer_info' => ['warning', 'Waiting on You'],
                                'approved' => ['success', 'Approved'],
                                'prescribed' => ['info', 'Prescribed'],
                                'amended' => ['info', 'Amended'],
                                'shipped' => ['primary', 'Shipped'],
                                'delivered' => ['success', 'Delivered'],
                                'cancelled' => ['danger', 'Cancelled'],
                                'rejected' => ['danger', 'Rejected'],
                                'shipping_failed' => ['danger', 'Shipping Failed'],
                                'processing' => ['secondary', 'Processing'],
                            ];
                            [$statusColor, $statusLabel] = $statusLabels[$order->status] ?? ['info', ucfirst(str_replace('_', ' ', $order->status))];
                        @endphp
                        <span class="badge bg-{{ $statusColor }} fs-6">{{ $statusLabel }}</span>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @php
                        $orderOpenInfoRequests = $order->openInfoRequests()->with('doctor')->orderBy('created_at')->get();
                    @endphp
                    @if($orderOpenInfoRequests->isNotEmpty())
                        <div class="alert alert-warning">
                            <h6 class="alert-heading mb-2"><i class="bx bx-help-circle me-1"></i>Your prescriber has a question</h6>
                            <p class="mb-2">Please answer below so your prescriber can continue reviewing your order.</p>
                            <p class="mb-0">
                                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-warning">Answer on your dashboard</a>
                            </p>
                        </div>
                    @endif

                    @php $customerLatestRx = $order->latestPrescription; @endphp
                    @if($customerLatestRx && $customerLatestRx->directions)
                        {{-- The prescription itself is an internal clinical document.
                             The customer sees their order + the prescriber's directions
                             here, which is what they actually need. --}}
                        <div class="alert alert-light border">
                            <strong>Your prescriber's directions:</strong>
                            <div style="white-space: pre-wrap;">{{ $customerLatestRx->directions }}</div>
                        </div>
                    @endif

                    <!-- Reminder Timer Section -->
                    @if($order->hasActiveReminder())
                    <div class="mb-4 row d-none">
                        <div class="col-12">
                            <div class="card reminder-card">
                                <div class="card-header bg-warning text-dark">
                                    <h5 class="mb-0"><i class="bx bx-alarm"></i> Doctor's Reminder Timer</h5>
                                </div>
                                <div class="text-center card-body">
                                    <div class="countdown-timer-detail" data-order-id="{{ $order->id }}">
                                        <div class="mb-3 timer-display-large">
                                            <div class="time-unit">
                                                <span class="time-value days">0</span>
                                                <span class="time-label">Days</span>
                                            </div>
                                            <div class="time-unit">
                                                <span class="time-value hours">0</span>
                                                <span class="time-label">Hours</span>
                                            </div>
                                            <div class="time-unit">
                                                <span class="time-value minutes">0</span>
                                                <span class="time-label">Minutes</span>
                                            </div>
                                            <div class="time-unit">
                                                <span class="time-value seconds">0</span>
                                                <span class="time-label">Seconds</span>
                                            </div>
                                        </div>
                                        <div class="mb-3 progress" style="height: 10px;">
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: 0%"></div>
                                        </div>
                                        <p class="mb-0 timer-info">Timer set by Dr. {{ $order->doctor->name ?? 'N/A' }}</p>
                                        <small class="text-muted progress-text">Time elapsed: <span class="progress-percentage">0</span>%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="row">
                      <div class="col-md-6">
                            <h5>Order Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Order Date:</th>
                                    <td>{{ $order->created_at->format('M d, Y h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Order Status:</th>
                                    <td>{{ ucfirst($order->status) }}</td>
                                </tr>
                                @php
                                    // Get the original/main payment
                                    $originalPayment = $order->allPayments()
                                        ->whereIn('payment_type', ['original', null])
                                        ->first() ?? $order->allPayments()->first();

                                    // Calculate payment summary
                                    $totalPaid = $order->allPayments()
                                        ->where('status', 'paid')
                                        ->where('amount', '>', 0)
                                        ->sum('amount');

                                    $totalRefunded = abs($order->allPayments()
                                        ->where('payment_type', 'amendment_refund')
                                        ->sum('amount'));

                                    $pendingAmount = $order->allPayments()
                                        ->where('status', 'pending')
                                        ->where('amount', '>', 0)
                                        ->sum('amount');
                                @endphp
                                <tr>
                                    <th>Payment Method:</th>
                                    <td>{{ $originalPayment->payment_method ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Payment Status:</th>
                                    <td>
                                        @if($pendingAmount > 0)
                                            <span class="badge bg-warning">Pending: £{{ number_format($pendingAmount, 2) }}</span>
                                        @elseif($totalRefunded > 0)
                                            <span class="badge bg-info">Partially Refunded</span>
                                        @else
                                            <span class="badge bg-success">Paid: £{{ number_format($totalPaid, 2) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @if($order->relationLoaded('discounts') && $order->discounts)
                                <tr>
                                    <th>Discount Applied:</th>
                                    <td>
                                        <span class="badge bg-success">{{ $order->discounts->code }}</span>
                                        <br>
                                        <small class="text-muted">
                                            @if($order->discounts->type == 'percentage')
                                                Percentage Discount: {{ $order->discounts->value }}%
                                            @elseif($order->discounts->type == 'fixed_amount')
                                                Fixed Amount: £{{ number_format($order->discounts->value, 2) }}
                                            @elseif($order->discounts->type == 'first_order')
                                                First Order Discount:
                                                @if($order->discounts->first_order_discount_type == 'percentage')
                                                    {{ $order->discounts->value }}%
                                                @else
                                                    £{{ number_format($order->discounts->value, 2) }}
                                                @endif
                                            @elseif($order->discounts->type == 'product_specific')
                                                Product Specific Discount
                                            @endif
                                        </small>
                                    </td>
                                </tr>
                                @endif
                            </table>

                            <!-- Payment History Section -->
                            @if($order->allPayments && $order->allPayments->count() > 1)
                            <div class="mt-4">
                                <h6>Payment History</h6>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Type</th>
                                                        <th>Amount</th>
                                                        <th>Status</th>
                                                        <th>Method</th>
                                                        {{-- <th>Payment Type</th> --}}

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($order->allPayments as $payment)
                                                    <tr>
                                                        <td>{{ $payment->created_at->format('M d, Y') }}</td>
                                                        <td>
                                                            @php
                                                                $typeLabels = [
                                                                    'original' => 'Original Payment',
                                                                    'amendment_additional' => 'Additional Payment',
                                                                    'amendment_refund' => 'Refund',
                                                                    null => 'Original Payment'
                                                                ];
                                                            @endphp
                                                            <small class="badge bg-secondary">{{ $typeLabels[$payment->payment_type] ?? 'Payment' }}</small>
                                                        </td>
                                                        <td>
                                                            @if($payment->payment_type == 'amendment_refund')
                                                                <span class="text-danger">-£{{ number_format($payment->amount, 2) }}</span>
                                                            @else
                                                                <span class="text-success">£{{ number_format($payment->amount, 2) }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @php
                                                                $statusClass = [
                                                                    'pending' => 'bg-warning',
                                                                    'paid' => 'bg-success',
                                                                    'failed' => 'bg-danger',
                                                                    'cancelled' => 'bg-secondary',
                                                                ][$payment->status] ?? 'bg-secondary';
                                                            @endphp
                                                            <small class="badge {{ $statusClass }}">{{ ucfirst($payment->status) }}</small>
                                                        </td>
                                                        <td><small>{{ $payment->payment_method ?? 'N/A' }}</small></td>
                                                        {{-- <td><small>{{ $payment->payment_type ?? 'N/A' }}</small></td> --}}

                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Payment Summary -->
                                        <div class="pt-3 mt-3 border-top">
                                            <div class="row">
                                                <div class="col-6">
                                                    <small class="text-muted">Total Paid:</small>
                                                    <div class="fw-bold text-success">£{{ number_format($totalPaid, 2) }}</div>
                                                </div>
                                                @if($totalRefunded > 0)
                                                <div class="col-6">
                                                    <small class="text-muted">Total Refunded:</small>
                                                    <div class="fw-bold text-danger">£{{ number_format($totalRefunded, 2) }}</div>
                                                </div>
                                                @endif
                                                @if($pendingAmount > 0)
                                                <div class="col-6">
                                                    <small class="text-muted">Pending:</small>
                                                    <div class="fw-bold text-warning">£{{ number_format($pendingAmount, 2) }}</div>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <h5>Shipping Address</h5>
                            @if(isset($order->shippingDetails))
                            <div class="mb-4 card radius-10">
                                <div class="card-body">
                                    <hr>
                                    <p class="mb-1"><strong>Recipient:</strong> {{ $order->shippingDetails->recipient_name }}</p>
                                    <p class="mb-1"><strong>Address:</strong> {{ $order->shippingDetails->address_line1 }}</p>
                                    @if($order->shippingDetails->address_line2)
                                    <p class="mb-1">{{ $order->shippingDetails->address_line2 }}</p>
                                    @endif
                                    <p class="mb-1">{{ $order->shippingDetails->city }}, {{ $order->shippingDetails->state }} {{ $order->shippingDetails->postal_code }}</p>
                                    <p class="mb-1">{{ $order->shippingDetails->country }}</p>
                                    <p class="mb-1"><strong>Phone:</strong> {{ $order->shippingDetails->phone_number }}</p>

                                    @if($order->shippingDetails->tracking_number)
                                    <div class="mt-3">
                                        <h6>Shipping Information</h6>
                                        <p class="mb-1"><strong>Carrier:</strong> {{ $order->shippingDetails->shipping_carrier }}</p>
                                        <p class="mb-1"><strong>Tracking #:</strong> {{ $order->shippingDetails->tracking_number }}</p>
                                        @if($order->shippingDetails->shipped_at)
                                        <p class="mb-1"><strong>Shipped On:</strong> {{ $order->shippingDetails->shipped_at->format('F d, Y H:i') }}</p>
                                        @endif
                                        @if($order->shippingDetails->delivered_at)
                                        <p class="mb-1"><strong>Delivered On:</strong> {{ $order->shippingDetails->delivered_at->format('F d, Y H:i') }}</p>
                                        @endif
                                    </div>
                                    @endif

                                    @if($order->shippingDetails->delivery_notes)
                                    <div class="mt-3">
                                        <h6>Delivery Notes</h6>
                                        <p class="mb-0">{{ $order->shippingDetails->delivery_notes }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif

                            <!-- Discount Details Card -->
                            @if($order->relationLoaded('discounts') && $order->discounts)
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Discount Details</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <th style="width: 40%;">Code:</th>
                                            <td><span class="badge bg-success">{{ $order->discounts->code }}</span></td>
                                        </tr>
                                        <tr>
                                            <th>Type:</th>
                                           <td>
    @if($order->discounts->type == 'percentage')
        <i class="bx bx-percent text-info"></i> Percentage
    @elseif($order->discounts->type == 'fixed_amount')
        <i class="bx bx-money text-success"></i> Fixed Amount
    @elseif($order->discounts->type == 'first_order')
        <i class="bx bx-gift text-warning"></i> First Order
    @elseif($order->discounts->type == 'product_specific')
        <i class="bx bx-package text-primary"></i> Product Specific
    @endif
</td>

                                        </tr>
                                        <tr>
                                            <th>Value:</th>
                                            <td>
                                                @if($order->discounts->type == 'first_order' && $order->discounts->first_order_discount_type)
                                                    @if($order->discounts->first_order_discount_type == 'percentage')
                                                        {{ $order->discounts->value }}%
                                                    @else
                                                        £{{ number_format($order->discounts->value, 2) }}
                                                    @endif
                                                @elseif($order->discounts->type == 'percentage')
                                                    {{ $order->discounts->value }}%
                                                @else
                                                    £{{ number_format($order->discounts->value, 2) }}
                                                @endif
                                            </td>
                                        </tr>
                                        @if($order->discounts->minimum_order_amount)
                                        <tr>
                                            <th>Min. Order:</th>
                                            <td>£{{ number_format($order->discounts->minimum_order_amount, 2) }}</td>
                                        </tr>
                                         @endif
                                    </table>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 row">
                        <div class="col-md-12">
                            <h5>Order Items</h5>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items ?? [] as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($item->product && $item->product->image)
                                                    <img src="{{ asset('storage/'.$item->product->image) }}" alt="{{ $item->product_name }}" class="img-thumbnail me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                                    @endif
                                                    <div>
                                                        <h6 class="mb-0">{{ $item->product_name }}</h6>
                                                        @if($item->options)
                                                            <small class="text-muted">
                                                                @foreach(json_decode($item->options) as $key => $value)
                                                                    <span>{{ ucfirst($key) }}: {{ $value }}</span><br>
                                                                @endforeach
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>£{{ number_format($item->price, 2) }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td class="text-end">£{{ number_format($item->price * $item->quantity, 2) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                            <td class="text-end">£{{ number_format($order->subtotal ?? 0, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>Shipping:</strong></td>
                                            <td class="text-end">£{{ number_format($order->shipping ?? 0, 2) }}</td>
                                        </tr>
                                        @if($order->relationLoaded('discounts') && $order->discounts && isset($order->discount_amount) && $order->discount_amount > 0)
                                        <tr>
                                            <td colspan="3" class="text-end">
                                                <strong>Discount ({{ $order->discounts->code }}):</strong>
                                                <br>
                                                <small class="text-muted">
                                                    @if($order->discounts->type == 'percentage')
                                                        {{ $order->discounts->value }}% off
                                                    @elseif($order->discounts->type == 'first_order')
                                                        First order {{ $order->discounts->first_order_discount_type == 'percentage' ? $order->discounts->value.'%' : '£'.number_format($order->discounts->value, 2) }} off
                                                    @else
                                                        £{{ number_format($order->discounts->value, 2) }} off
                                                    @endif
                                                </small>
                                            </td>
                                            <td class="text-end text-success">-£{{ number_format($order->discount_amount, 2) }}</td>
                                        </tr>
                                        @elseif($order->relationLoaded('discounts') && $order->discounts && $order->discount > 0)
                                        <tr>
                                            <td colspan="3" class="text-end">
                                                <strong>Discount ({{ $order->discounts->code }}):</strong>
                                                <br>
                                                <small class="text-muted">
                                                    @if($order->discounts->type == 'percentage')
                                                        {{ $order->discounts->value }}% off
                                                    @elseif($order->discounts->type == 'first_order')
                                                        First order {{ $order->discounts->first_order_discount_type == 'percentage' ? $order->discounts->value.'%' : '£'.number_format($order->discounts->value, 2) }} off
                                                    @else
                                                        £{{ number_format($order->discounts->value, 2) }} off
                                                    @endif
                                                </small>
                                            </td>
                                            <td class="text-end text-success">-£{{ number_format($order->discount, 2) }}</td>
                                        </tr>
                                        @elseif(isset($order->discount) && is_numeric($order->discount) && $order->discount > 0)
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>Discount:</strong></td>
                                            <td class="text-end text-success">-£{{ number_format($order->discount, 2) }}</td>
                                        </tr>
                                        @endif
                                        @if(isset($order->tax) && $order->tax > 0)
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>Tax:</strong></td>
                                            <td class="text-end">£{{ number_format($order->tax, 2) }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                            <td class="text-end"><strong>£{{ number_format($order->total ?? 0, 2) }}</strong></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 row">
                        <div class="col-md-12 d-flex justify-content-between">
                            <div>
                                @if($order->status == 'pending')
                                <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="d-inline cancel-order-form">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-times"></i> Cancel Order
                                    </button>
                                </form>
                                @endif
                            </div>
                            <a href="{{ route('orders.invoice', $order->id) }}" class="btn btn-primary d-none">
                                <i class="fas fa-download"></i> Download Invoice
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Full-width background section to match header -->
<div class="full-width-bg"></div>

@push('styles')
<style>
/* Full-width background to match header */
.full-width-bg {
    position: fixed;
    top: 60px; /* Below header */
    left: 250px; /* After sidebar */
    right: 0;
    bottom: 0;
    background-color: #fff; /* Same as header background */
    z-index: -1;
}

/* Ensure page content has proper background */
.page-content {
    background-color: #fff;
    min-height: calc(100vh - 60px);
}

.reminder-card {
    border: 2px solid #ffc107;
    box-shadow: 0 4px 8px rgba(255, 193, 7, 0.2);
}

.timer-display-large {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 30px;
    flex-wrap: wrap;
}

.time-unit {
    text-align: center;
    min-width: 80px;
}

.time-value {
    display: block;
    font-size: 2.5rem;
    font-weight: bold;
    font-family: 'Courier New', monospace;
    color: #495057;
    line-height: 1;
}

.time-label {
    display: block;
    font-size: 0.9rem;
    color: #6c757d;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.timer-display-large.warning .time-value {
    color: #fd7e14;
}

.timer-display-large.danger .time-value {
    color: #dc3545;
}

.progress-bar {
    transition: width 0.5s ease;
}

.timer-info {
    font-weight: 500;
    color: #495057;
}

.discount-info {
    display: flex;
    align-items: center;
}

@media (max-width: 768px) {
    .timer-display-large {
        gap: 15px;
    }

    .time-value {
        font-size: 2rem;
    }

    .time-unit {
        min-width: 60px;
    }

    .card-header {
        flex-direction: column;
        text-align: center;
    }

    .card-header h4, .discount-info {
        margin-bottom: 10px;
    }

    /* Mobile responsive adjustments for full-width background */
    .full-width-bg {
        left: 0; /* Full width on mobile */
    }
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize countdown timer
    const timerElement = $('.countdown-timer-detail');
    if (timerElement.length) {
        initializeDetailTimer(timerElement);
        setInterval(() => updateDetailTimer(timerElement), 1000);
    }

    // Confirm order cancellation
    $('.cancel-order-form').on('submit', function(e) {
        e.preventDefault();
        if (confirm('Are you sure you want to cancel this order?')) {
            $(this).unbind('submit').submit();
        }
    });

    function initializeDetailTimer(timerElement) {
        const orderId = timerElement.data('order-id');
        loadDetailTimerData(orderId, timerElement);
    }

    function loadDetailTimerData(orderId, timerElement) {
        fetch(`/orders/${orderId}/reminder`)
            .then(response => response.json())
            .then(data => {
                if (data.hasReminder) {
                    const endDate = new Date(data.endDate);
                    timerElement.data('end-date', endDate.getTime());
                    timerElement.data('total-days', data.totalDays);
                    updateDetailTimer(timerElement);
                } else {
                    timerElement.html('<p class="text-muted">No active reminder for this order</p>');
                }
            })
            .catch(error => {
                console.error('Error loading timer data:', error);
                timerElement.html('<p class="text-danger">Error loading timer</p>');
            });
    }

    function updateDetailTimer(timerElement) {
        const endTime = parseInt(timerElement.data('end-date'));
        const totalDays = parseInt(timerElement.data('total-days'));
        const now = new Date().getTime();
        const distance = endTime - now;

        if (distance < 0) {
            timerElement.html('<p class="text-muted">Timer has expired</p>');
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Calculate progress percentage (time elapsed)
        const totalTime = totalDays * 24 * 60 * 60 * 1000;
        const timeElapsed = totalTime - distance;
        const progressPercent = Math.min(100, (timeElapsed / totalTime) * 100);

        // Update timer display
        timerElement.find('.days').text(days);
        timerElement.find('.hours').text(hours);
        timerElement.find('.minutes').text(minutes);
        timerElement.find('.seconds').text(seconds);

        // Update progress bar and percentage
        const progressBar = timerElement.find('.progress-bar');
        const progressText = timerElement.find('.progress-percentage');

        progressBar.css('width', progressPercent + '%');
        progressText.text(Math.round(progressPercent));

        // Update styling based on time remaining
        const timerDisplay = timerElement.find('.timer-display-large');
        if (progressPercent >= 75) {
            timerDisplay.removeClass('warning').addClass('danger');
            progressBar.removeClass('bg-warning').addClass('bg-danger');
        } else if (progressPercent >= 50) {
            timerDisplay.removeClass('danger').addClass('warning');
            progressBar.removeClass('bg-danger').addClass('bg-warning');
        } else {
            timerDisplay.removeClass('warning danger');
            progressBar.removeClass('bg-warning bg-danger').addClass('bg-warning');
        }
    }
});

// Review Modal Functions
function showReviewModal(orderId) {
    const modalHtml = `
        <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="reviewModalLabel">Submit Health Review - Order #${orderId}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="review-form-container">
                            <div class="text-center">
                                <i class="fas fa-spinner fa-spin fa-2x"></i>
                                <p class="mt-2">Loading review form...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Remove existing modal if any
    $('#reviewModal').remove();

    // Add modal to body
    $('body').append(modalHtml);

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('reviewModal'));
    modal.show();

    // Load the review form
    loadReviewForm(orderId);
}

function loadReviewForm(orderId) {
    $('#review-form-container').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><p class="mt-2">Loading review form...</p></div>');

    // Redirect to the standalone review form
    window.location.href = `/consultation/review-form/${orderId}`;
}

// Function to close modal after successful submission
function closeReviewModal() {
    const modal = document.getElementById('reviewModal');
    if (modal) {
        const bsModal = bootstrap.Modal.getInstance(modal);
        if (bsModal) {
            bsModal.hide();
        }
    }
}
</script>
@endpush
@endsection
