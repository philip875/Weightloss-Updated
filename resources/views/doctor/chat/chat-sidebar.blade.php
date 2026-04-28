{{-- Chat Sidebar Component --}}
<div class="col-lg-3 col-md-4 orders-sidebar">
    <div class="p-3">
        <div class="mb-4 d-flex align-items-center">
            <i class="fas fa-comments me-2" style="color: #53C0CA; font-size: 24px;"></i>
            <h5 class="mb-0 fw-bold">Patient Chats</h5>
        </div>

        <div class="mb-3 search-box d-none">
            <input type="text" class="form-control chat-input" placeholder="Search patients..." style="border-radius: 15px;">
        </div>

        <div class="orders-list" style="height: calc(100vh - 250px); overflow-y: auto;">
            @forelse($orders as $order)
              <div class="order-item list-group-item d-flex justify-content-between align-items-center {{ $selectedOrderId == $order['order_id'] ? 'active' : '' }}"
     wire:click="selectOrder({{ $order['order_id'] }}, {{ $order['user_id'] }})">
                    <div class="d-flex align-items-center">
                        <div class="message-avatar me-3 position-relative">
                            {{ strtoupper(substr($order['user_name'], 0, 2)) }}
                            @if($order['is_online'])
                                <div class="online-status"></div>
                            @endif
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $order['user_name'] }}</div>
                            <small class="text-muted d-flex align-items-center">
                                <i class="fas fa-receipt me-1"></i>
                                {{ $order['order_number'] }}

                            </small>
                            @if(!$order['chat_exists'])
                                <small class="text-muted">
                                    <i class="fas fa-plus-circle me-1 text-primary"></i>
                                    Click to start chat
                                </small>
                            @endif
                        </div>
                    </div>
                    <div class="d-flex flex-column align-items-end">
                        @if($order['unread_count'] > 0)
                            <span class="mb-1 badge unread-badge rounded-pill">{{ $order['unread_count'] }}</span>
                        @else
                            <span class="mb-1 badge bg-light text-dark rounded-pill">0</span>
                        @endif
                        <small class="text-muted">{{ $order['last_message_time'] }}</small>
                    </div>
                </div>
            @empty
                <div class="py-5 text-center text-muted">
                    <i class="mb-3 fas fa-user-md fa-3x"></i>
                    <h6 class="mb-2">No Patient Orders</h6>
                    <p class="mb-0 small">No orders assigned to you yet.<br>Patient orders will appear here when available.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>