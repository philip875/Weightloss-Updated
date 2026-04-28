@extends('layouts.ecommerce')
@section('content')'
<div class="container py-5 text-center">
    <h1 class="display-5 fw-bold text-success">Thank You!</h1>

    @if(session('success'))
        <p class="lead mb-4">{{ session('success') }}</p>
    @endif

    @if($order)
        <p class="lead mb-4">Your order <strong>#{{ $order->order_number ?? $order->id ?? 'N/A' }}</strong> has been placed successfully.</p>
    @endif

    <a href="{{ route('home') }}" class="btn btn-primary">Return to Homepage</a>
</div>

{{-- Data Layer for Purchase Event --}}
@if(isset($dataLayer))
<script>
    window.dataLayer = window.dataLayer || [];
    const pushedData = @json($dataLayer);
    window.dataLayer.push(pushedData);

    // Console log and alert for debug
    console.log("Pushed dataLayer:", pushedData);
    // alert(JSON.stringify(pushedData, null, 2));
</script>
@endif
@endsection
