@extends('layouts.ecommerce')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body text-center p-5">
                    <!-- Success Icon -->
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    <!-- Thank You Message -->
                    <h1 class="display-5 mb-4">Thank You For Your Order!</h1>
                     <p class="lead mb-4">
    Your order #{{ $order->order_number ?? '' }} has been placed successfully.
</p>

                    @if(session('success') || isset($success))
                        <div class="alert alert-success mb-4">
                            {{ session('success') ?? $success }}
                        </div>
                    @endif

                    <!-- Order Details Summary -->
                    <div class="order-summary mb-4 p-3 bg-light rounded">
                        <h5 class="mb-3">Order Summary</h5>
                        <div class="row mb-2">
                            <div class="col-6 text-start">Order Number:</div>
                            <div class="col-6 text-end fw-bold">{{ $order->order_number }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6 text-start">Order Date:</div>
                            <div class="col-6 text-end">{{ date('M d, Y', strtotime($order->created_at)) }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6 text-start">Status:</div>
                            <div class="col-6 text-end">
                                <span class="badge bg-{{ $order->status === 'pending' ? 'warning' : ($order->status === 'completed' ? 'success' : 'info') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6 text-start">Order Total:</div>
                         <div class="col-6 text-end fw-bold">£{{ number_format($order->total, 2) }}</div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    @if($order->items && $order->items->count() > 0)
                    <div class="order-items mb-4">
                        <h5 class="mb-3">Order Items</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product_name ?? $item->name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>£{{ number_format($item->price, 2) }}</td>

                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- Shipping Details -->
                    @if($order->shippingDetails)
                    <div class="shipping-details mb-4 p-3 bg-light rounded">
                        <h5 class="mb-3">Shipping Details</h5>
                        <p class="mb-1"><strong>Recipient:</strong> {{ $order->shippingDetails->recipient_name }}</p>
                        <p class="mb-1">{{ $order->shippingDetails->address_line1 }}</p>
                        @if($order->shippingDetails->address_line2)
                        <p class="mb-1">{{ $order->shippingDetails->address_line2 }}</p>
                        @endif
                        <p class="mb-1">
                            {{ $order->shippingDetails->city }},
                            {{ $order->shippingDetails->state }}
                            {{ $order->shippingDetails->postal_code }}
                        </p>
                        <p class="mb-1">{{ $order->shippingDetails->country }}</p>
                        <p class="mb-0"><strong>Phone:</strong> {{ $order->shippingDetails->phone_number }}</p>
                    </div>
                    @endif

                    <!-- Next Steps -->
                    <div class="next-steps mb-4">
                        <h5 class="mb-3">What's Next?</h5>
                        <p>You will receive an email confirmation shortly at <strong>{{ $order->customer->email }}</strong></p>
                        <p>Our team is preparing your products for shipment. You'll receive tracking information once your order ships.</p>
                    </div>

                    <!-- Weight Loss Program Tips -->
                    <div class="weight-loss-tips p-3 bg-light rounded mb-4">
                        <h5 class="mb-3">Getting Started With Your Weight Loss Journey</h5>
                        <p>While waiting for your products to arrive, here are some tips to help you prepare:</p>
                        <ul class="text-start">
                            <li>Set realistic goals for your weight loss journey</li>
                            <li>Stay hydrated by drinking plenty of water daily</li>
                            <li>Begin incorporating more movement into your daily routine</li>
                            <li>Plan your meals ahead of time</li>
                        </ul>
                    </div>

                    <!-- Call to Actions -->
                    <div class="cta-buttons">
                        <a href="{{ route('home') }}" class="btn pages-bg">Continue Shopping</a>
                    </div>

                    <!-- Customer Support Info -->
                    <div class="customer-support mt-5">
                        <p class="mb-1">Need help? Our support team is here for you</p>
                        <p><i class="fas fa-envelope me-2"></i>support@weightloss.com | <i class="fas fa-phone me-2"></i>0162 3572757</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@if(isset($dataLayer))
    <script>
        window.dataLayer = window.dataLayer || [];
        const pushedData = @json($dataLayer);
        window.dataLayer.push(pushedData);
        console.log("This Meta tag data:", pushedData);
    </script>
@endif


@endsection
