<!-- Right Sidebar - Actions -->
<div class="col-lg-3 d-none d-lg-block right-sidebar">
    <div class="right-sidebar-section d-none">
        <h5 class="mb-3" style="color: #45A9B6; font-weight: 600;">Actions</h5>
        <div class="gap-2 d-grid">
            <input type="file" id="uploadPhoto" class="d-none">
            <label for="uploadPhoto" class="btn request-btn" style="background: linear-gradient(135deg, #45A9B6, #45A9B6); border-color: #45A9B6; color: white;">Upload Photo</label>
        </div>
    </div>

    <!-- Enhanced Prescription Details Section -->
    <div class="right-sidebar-section prescription-details-card">
        <div class="section-header">
            <h5 class="mb-3" style="color: #45A9B6; font-weight: 600; margin-bottom: 1rem;">
                <i class="fas fa-prescription-bottle-alt me-2"></i>Prescription Details
            </h5>
        </div>

        @if(isset($orderDetails) && $orderDetails)
        <div class="mb-3 order-details-section order-info-card">
            <div class="order-header">
                <h6 class="order-number" style="color: #45A9B6; font-weight: 600; margin-bottom: 0.5rem;">
                    <i class="fas fa-receipt me-2"></i>Order #{{ $orderDetails->order_number }}
                </h6>
            <input type="hidden" id="order_id" name="order_id" value="{{ $orderDetails->id }}">
                <div class="patient-id" style="color: #666; font-size: 0.9rem; margin-bottom: 0.5rem;">
                    <i class="fas fa-user me-1"></i>Patient ID: {{ $orderDetails->user_id ?? auth()->id() }}
                </div>
                <div class="order-date" style="color: #888; font-size: 0.85rem;">
                    <i class="fas fa-calendar-alt me-1"></i>{{ $orderDetails->created_at->format('d M Y, H:i') }}
                </div>
            </div>

            @if($orderDetails->items && $orderDetails->items->count() > 0)
            <div class="mt-3 prescription-items">
                <div class="items-header" style="color: #45A9B6; font-weight: 600; margin-bottom: 1rem;">
                    <i class="fas fa-pills me-2"></i>Prescription Items
                </div>
                <div class="items-list" id="current-prescription-items">
                    @foreach($orderDetails->items as $item)
                    <div class="prescription-item-card" data-product-id="{{ $item->product_id }}">
                        <div class="item-header">
                            <div class="item-name" style="color: #45A9B6; font-weight: 500;">{{ $item->product_name }}</div>
                            <div class="item-price" style="color: #45A9B6; font-weight: 600;">£{{ number_format($item->price, 2) }}</div>
                        </div>
                        <div class="item-details">
                            <div class="quantity-info">
                                <span style="color: #666; font-size: 0.9rem;">Quantity:</span>
                                <span class="quantity-badge" style="background-color: #45A9B6; color: white; padding: 2px 8px; border-radius: 12px; font-size: 0.8rem; margin-left: 5px;">{{ $item->quantity }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Enhanced Order Totals -->
                <div class="order-totals-section">
                    <div class="totals-header" style="color: #45A9B6; font-weight: 600; margin-bottom: 1rem; padding-top: 1rem; border-top: 2px solid #f0f0f0;">
                        <i class="fas fa-calculator me-2"></i>Order Summary
                    </div>
                    <div class="totals-list">
                        <div class="total-item">
                            <div class="total-label" style="color: #666;">Sub Total</div>
                            <div class="total-value" style="color: #45A9B6; font-weight: 500;">£{{ number_format($orderDetails->subtotal ?? 0, 2) }}</div>
                        </div>
                        <div class="total-item">
                            <div class="total-label" style="color: #666;">Shipping</div>
                            <div class="total-value" style="color: #45A9B6; font-weight: 500;">£{{ number_format($orderDetails->shipping ?? 0, 2) }}</div>
                        </div>
                        <div class="total-item grand-total">
                            <div class="total-label" style="color: #45A9B6; font-weight: 600; font-size: 1.1rem;">Total</div>
                            <div class="total-value" style="color: #45A9B6; font-weight: 700; font-size: 1.2rem;">£{{ number_format($orderDetails->total ?? 0, 2) }}</div>
                    </div>
                    </div>
                </div>
            </div>
            @else
            <p class="mt-2 text-muted">No prescription items found.</p>
            @endif

            <!-- Enhanced Amendment History -->
            @if(isset($orderDetails->amendments) && $orderDetails->amendments->count() > 0)
            <div class="mt-3 amendment-history-section">
                <div class="amendment-header" style="color: #45A9B6; font-weight: 600; margin-bottom: 1rem;">
                    <i class="fas fa-history me-2"></i>Amendment History
                </div>
                <div class="amendments-list">
                @foreach($orderDetails->amendments as $amendment)
                    <div class="amendment-card">
                        <div class="amendment-date" style="color: #888; font-size: 0.85rem; margin-bottom: 0.5rem;">
                            <i class="fas fa-clock me-1"></i>{{ $amendment->amended_at->format('d M Y, H:i') }}
                        </div>
                        <div class="amendment-details">
                            <div class="amount-change" style="margin-bottom: 0.5rem;">
                                <span style="color: #666; font-size: 0.9rem;">Amount Change:</span>
                                <span class="amount-badge {{ $amendment->amount_difference >= 0 ? 'increase' : 'decrease' }}">
                            {{ $amendment->amount_difference >= 0 ? '+' : '' }}£{{ number_format($amendment->amount_difference, 2) }}
                        </span>
                    </div>
                            <div class="payment-status">
                                <span style="color: #666; font-size: 0.9rem;">Payment Status:</span>
                                <span class="status-badge">{{ ucfirst(str_replace('_', ' ', $amendment->payment_status)) }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        @else
        <div class="alert alert-info">
            No order information available.
        </div>
        @endif

        <div class="d-grid d-none">
            <button class="set-availability-btn" id="prescribeBtn" style="background: linear-gradient(135deg, #45A9B6, #45A9B6); border-color: #45A9B6; color: white;">Prescribe</button>
        </div>
    </div>
    </div>
</div>

<style>
/* Enhanced Right Sidebar Styles */
.right-sidebar {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 20px rgba(69, 169, 182, 0.1);
    border: 1px solid rgba(69, 169, 182, 0.1);
}

.prescription-details-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(69, 169, 182, 0.08);
    border: 1px solid rgba(69, 169, 182, 0.1);
}

.order-info-card {
    background: linear-gradient(135deg, rgba(69, 169, 182, 0.02) 0%, rgba(69, 169, 182, 0.05) 100%);
    border-radius: 8px;
    padding: 1rem;
    border-left: 4px solid #45A9B6;
}

.prescription-item-card {
    background: white;
    border: 1px solid rgba(69, 169, 182, 0.1);
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 0.75rem;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(69, 169, 182, 0.05);
}

.prescription-item-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(69, 169, 182, 0.15);
    border-color: #45A9B6;
}

.item-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.item-name {
    flex: 1;
    font-size: 0.95rem;
}

.item-price {
    font-size: 1rem;
}

.quantity-badge {
    background-color: #45A9B6 !important;
    color: white !important;
    padding: 2px 8px !important;
    border-radius: 12px !important;
    font-size: 0.8rem !important;
    margin-left: 5px !important;
    font-weight: 500;
}

.order-totals-section {
    background: linear-gradient(135deg, rgba(69, 169, 182, 0.02) 0%, rgba(69, 169, 182, 0.05) 100%);
    border-radius: 8px;
    padding: 1rem;
    margin-top: 1rem;
}

.total-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid rgba(69, 169, 182, 0.1);
}

.total-item:last-child {
    border-bottom: none;
}

.grand-total {
    border-top: 2px solid #45A9B6;
    margin-top: 0.5rem;
    padding-top: 0.75rem;
}

.amendment-card {
    background: white;
    border: 1px solid rgba(69, 169, 182, 0.1);
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 0.75rem;
    transition: all 0.3s ease;
}

.amendment-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(69, 169, 182, 0.1);
}

.amount-badge.increase {
    background-color: #dc3545;
    color: white;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 500;
}

.amount-badge.decrease {
    background-color: #28a745;
    color: white;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 500;
}

.status-badge {
    background-color: #45A9B6;
    color: white;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 500;
    margin-left: 5px;
}

.section-header h5 {
    border-bottom: 2px solid #45A9B6;
    padding-bottom: 0.5rem;
}

/* Responsive adjustments */
@media (max-width: 1200px) {
    .right-sidebar {
        margin-top: 1rem;
    }
}
</style>
