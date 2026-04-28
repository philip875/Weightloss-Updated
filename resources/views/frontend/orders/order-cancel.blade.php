@extends('layouts.ecommerce')
@section('page_title', 'Order Cancelled')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow">
                    <div class="card-body text-center p-5">
                        <div class="mb-4">
                            <i class="fa fa-times-circle text-warning" style="font-size: 5rem;"></i>
                        </div>
                        <h1 class="display-4 mb-3">Order Cancelled</h1>
                        <p class="lead mb-4">Your order has been cancelled. No payment has been processed.</p>

                        <div class="alert alert-light border mt-4 mb-4">
                            <p class="mb-0">If you experienced any issues during checkout or have any questions, please don't hesitate to contact our customer service team.</p>
                        </div>

                        <div class="mt-4">
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
