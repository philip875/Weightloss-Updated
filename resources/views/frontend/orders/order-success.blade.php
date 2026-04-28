@extends('layouts.ecommerce')
@section('page_title', 'Order Successful')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow">
                    <div class="card-body text-center p-5">
                        <div class="mb-4">
                            <i class="fa fa-check-circle text-success" style="font-size: 5rem;"></i>
                        </div>
                        <h1 class="display-4 mb-3">Thank You!</h1>
                        <h2 class="mb-4">Your Order Has Been Placed Successfully</h2>
                        <p class="lead mb-4">We have sent a confirmation email to your registered email address with all the details.</p>

                        {{-- @if(isset($order))
                        <div class="order-info mb-4">
                            <h3 class="mb-3">Order Summary</h3>
                            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                            <p><strong>Total Amount:</strong> £{{ number_format($order->total, 2) }}</p>
                        </div>
                        @endif

                        <div class="mt-5">
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary me-3">Return to Home</a>
                            <a href="{{ route('account.orders') }}" class="btn btn-primary">View My Orders</a>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(isset($order))
    <script>
        // Data Layer for Google Analytics
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({!! json_encode($dataLayer) !!});
    </script>
    @endif
@endsection
