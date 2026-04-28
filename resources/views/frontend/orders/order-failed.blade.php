@extends('layouts.ecommerce')
@section('page_title', 'Order Failed')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow">
                    <div class="card-body text-center p-5">
                        <div class="mb-4">
                            <i class="fa fa-exclamation-circle text-danger" style="font-size: 5rem;"></i>
                        </div>
                        <h1 class="display-4 mb-3">Payment Failed</h1>
                        <p class="lead mb-4">We were unable to process your payment. Your order has not been completed.</p>

                        <div class="alert alert-light border mt-4 mb-4">
                            <h4 class="alert-heading mb-3">Common reasons for payment failure:</h4>
                            <ul class="text-start">
                                <li>Insufficient funds in your account</li>
                                <li>Incorrect card details</li>
                                <li>Transaction declined by your bank</li>
                                <li>Connection issue during payment processing</li>
                            </ul>
                        </div>

                        <p class="mb-4">Your items are still in your cart. You can try again with a different payment method.</p>

                        <div class="mt-5">
                         </div>

                        <div class="mt-4">
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
