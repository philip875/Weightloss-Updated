{{-- Chat Header --}}
@if($selectedChat && $orderDetails)
    <div class="chat-header">
        <h6>Order #{{ $orderDetails->order_number }} - {{ $selectedChat->user->name }}</h6>
        <small class="text-muted">{{ $orderDetails->status }}</small>
    </div>
@endif
