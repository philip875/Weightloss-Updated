@extends('consultation.layout')

@section('title', 'Order Complete - myBMI Consultation')

@section('additional-styles')
<style>
    .completion-container {
        max-width: 600px;
        margin: 0 auto;
        text-align: center;
    }

    .success-icon {
        width: 100px;
        height: 100px;
        background: var(--success-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        color: white;
        font-size: 3rem;
    }

    .completion-card {
        background: white;
        border-radius: 15px;
        padding: 3rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }

    .next-steps {
        background: var(--secondary-color);
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .step-item {
        display: flex;
        align-items: center;
        margin: 1rem 0;
        text-align: left;
    }

    .step-number {
        width: 30px;
        height: 30px;
        background: var(--primary-color);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-right: 1rem;
    }
</style>
@endsection

@section('content')
<?php $currentStep = 7; ?>

<div class="completion-container">
    <div class="completion-card">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>

        <h2 class="mb-3">Order Completed!</h2>
        <p class="mb-4 text-muted">Thank you for completing your Order at MyweightlossCentre. Your journey to better health starts now.</p>

        @if(isset($order) && $order)
            <div class="alert alert-success">
                <strong>Order #{{ $order->order_number }}</strong><br>
                Total: £{{ number_format($order->total, 2) }}
            </div>
        @endif
    </div>


</div>
@endsection

@section('scripts')
@if(isset($dataLayer))
    <script>
        window.dataLayer = window.dataLayer || [];
        const pushedData = @json($dataLayer);
        window.dataLayer.push(pushedData);
        console.log("This Meta tag data:", pushedData);
    </script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Clear session data on completion
    sessionStorage.removeItem('consultation_data');
    sessionStorage.removeItem('consultation_answers');
    sessionStorage.removeItem('selected_products');
    sessionStorage.removeItem('user_measurements');

    // Show completion message
    showToast('Consultation completed successfully!', 'success');

    // For Google testing, clear the testing session after page load
    @if(isset($dataLayer) && isset($dataLayer['google_testing']))
        // Clear Google testing session data after a delay
        setTimeout(function() {
            fetch('/api/consultation/clear-testing-session', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
        }, 2000);
    @endif
});
</script>
@endsection
