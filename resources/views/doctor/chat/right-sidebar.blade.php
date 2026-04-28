{{-- Right Sidebar - Order Details & Prescription Management --}}
<div class="col-lg-3 col-md-12 d-flex flex-column">
    <div class="prescription-panel h-100">
        <div class="prescription-panel-header">
            <i class="fas fa-prescription-bottle me-2"></i>
            Order & Prescriptions
        </div>

        <div class="prescription-panel-content">
            {{-- Order Details Section --}}
            @if($selectedChat && $orderDetails)
                <div class="mb-4 right-sidebar-section">
                    <h6 class="mb-3">Order #{{ $orderDetails->order_number }}</h6>
                    <input type="hidden" id="order_id" name="order_id" value="{{ $orderDetails->id }}">
                    <input type="hidden" id="doctor-id" value="{{ Auth::guard('doctor')->id() }}">
                    <input type="hidden" id="chat-id" value="{{ $selectedChat->id }}">

                    {{-- Patient Information --}}
                    <div class="mb-3 patient-info">
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">Patient:</small>
                            </div>
                            <div class="col-6">
                                <strong class="small">{{ $selectedChat->user->name ?? 'N/A' }}</strong>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">Patient ID:</small>
                            </div>
                            <div class="col-6">
                                <small>{{ $userId ?? 'N/A' }}</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">Order Date:</small>
                            </div>
                            <div class="col-6">
                                <small>{{ $orderDetails->created_at->format('d M Y') }}</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">Status:</small>
                            </div>
                            <div class="col-6">
                                <span class="badge badge-{{ $orderDetails->status == 'completed' ? 'success' : ($orderDetails->status == 'pending' ? 'warning' : 'primary') }} badge-sm">
                                    {{ ucfirst($orderDetails->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="mb-3">
                        @php
                            $chatUserId = $selectedChat->user_id ?? $orderDetails->user_id ?? null;
                        @endphp
                        
                        {{-- Open User Chat Details Button --}}
                        <a href="{{ route('doctor.chat.index') }}?user_id={{ $chatUserId }}&order_id={{ $orderDetails->id }}" 
                           class="mb-2 btn btn-primary btn-sm w-100"
                           style="background: linear-gradient(135deg, #53C0CA, #45A9B6); border: none; padding: 8px 16px; border-radius: 8px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <i class="fas fa-comments"></i>
                            Open User Chat Details
                        </a>
                        
                        {{-- Back to Orders Button --}}
                        <a href="{{ route('doctor.patients.awaiting') }}" 
                           class="btn btn-outline-secondary btn-sm w-100"
                           style="padding: 8px 16px; border-radius: 8px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <i class="fas fa-arrow-left"></i>
                            Back to Orders
                        </a>
                    </div>

                    {{-- Order Items --}}
                    @if($orderDetails->items && $orderDetails->items->count())
                        <div class="prescription-items">
                            <div class="mb-2 d-flex justify-content-between align-items-center">
                                <strong class="d-block">Order Items:</strong>
                            </div>
                            <div class="order-items-list">
                                @foreach($orderDetails->items as $item)
                                    <div class="mb-2 order-item-card" data-product-id="{{ $item->product_id ?? $item->id }}">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <div class="item-name">{{ $item->product->name ?? $item->product_name ?? 'Unknown Product' }}</div>
                                                <div class="item-details">
                                                    <small class="text-muted">
                                                        Qty: {{ $item->quantity }} × £{{ number_format($item->price, 2) }}
                                                    </small>
                                                </div>
                                                @if(isset($item->product->description) && $item->product->description)
                                                    <div class="item-description">
                                                        <small class="text-muted">{{ Str::limit($item->product->description, 40) }}</small>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="item-total">
                                                <strong class="small">£{{ number_format($item->price * $item->quantity, 2) }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Order Totals --}}
                            <div class="pt-3 mt-3 order-totals border-top">
                                <div class="mb-1 d-flex justify-content-between">
                                    <small>Subtotal:</small>
                                    <small id="original-subtotal">£{{ number_format($orderDetails->subtotal ?? 0, 2) }}</small>
                                </div>
                                @if(isset($orderDetails->shipping) && $orderDetails->shipping > 0)
                                    <div class="mb-1 d-flex justify-content-between">
                                        <small>Shipping:</small>
                                        <small>£{{ number_format($orderDetails->shipping, 2) }}</small>
                                    </div>
                                @endif
                                <div class="pt-2 d-flex justify-content-between border-top">
                                    <strong class="small">Total:</strong>
                                    <strong class="small text-primary">£{{ number_format($orderDetails->total ?? $orderDetails->total_amount ?? 0, 2) }}</strong>
                                </div>
                            </div>
                        </div>

                        {{-- Amendment Form (Initially Hidden) --}}
                        <div id="amendment-form" style="display: none;" class="mt-4">
                            <div class="amendment-form-section">
                                <h6 class="mb-3">Modify Prescription</h6>

                                {{-- Product Search --}}
                                <div class="mb-3">
                                    <input type="text" id="product-search" class="form-control form-control-sm"
                                           placeholder="Search products..." wire:model="productSearch">
                                </div>

                                {{-- Available Products --}}
                                <div class="mb-3 product-list" style="max-height: 200px; overflow-y: auto;">
                                    @foreach($products as $product)
                                        <div class="p-2 mb-2 border rounded product-item" data-product-id="{{ $product->id }}">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="fw-semibold small product-title">{{ $product->title }}</div>
                                                    @if($product->strength)
                                                        <small class="text-muted">{{ $product->strength }}</small>
                                                    @endif
                                                    <div><small class="text-success">£{{ number_format($product->price, 2) }}</small></div>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-primary add-product-btn"
                                                        data-product-id="{{ $product->id }}"
                                                        data-product-name="{{ $product->title }}"
                                                        data-product-price="{{ $product->price }}">
                                                    Add
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Selected Items --}}
                                <div class="mb-3">
                                    <strong class="small">New Prescription Items:</strong>
                                    <div id="selected-items" class="mt-2">
                                        <div class="text-muted small">No items selected</div>
                                    </div>
                                </div>

                                {{-- Amendment Summary --}}
                                <div id="amendment-summary" class="p-2 mb-3 rounded bg-light" style="display: none;">
                                    <div class="d-flex justify-content-between small">
                                        <span>Original Total:</span>
                                        <span id="original-total">£{{ number_format($orderDetails->subtotal ?? 0, 2) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between small">
                                        <span>New Total:</span>
                                        <span id="new-total">£0.00</span>
                                    </div>
                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between fw-bold small">
                                        <span>Difference:</span>
                                        <span id="amount-difference" class="text-primary">£0.00</span>
                                    </div>
                                    <div class="mt-2">
                                        <small id="payment-message" class="text-muted"></small>
                                    </div>
                                </div>

                                {{-- Amendment Reason --}}
                                <div class="mb-3">
                                    <label for="amendment-reason" class="form-label small">Reason (Optional)</label>
                                    <textarea id="amendment-reason" class="form-control form-control-sm" rows="2"
                                              placeholder="Enter reason for prescription change..." wire:model="amendmentReason"></textarea>
                                </div>

                                {{-- Action Buttons --}}
                                <div class="gap-2 d-flex">
                                    <button type="button" class="btn btn-success btn-sm flex-fill" id="save-amendment" disabled>
                                        <i class="fas fa-save me-1"></i>Save Changes
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" id="cancel-amendment">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="py-2 alert alert-info">
                            <small><i class="fas fa-info-circle me-1"></i>No prescription items found.</small>
                        </div>
                    @endif {{-- This was the missing @endif --}}
                </div>

            @else
                {{-- No Order Selected State --}}
                <div class="py-5 text-center text-muted">
                    <i class="mb-3 fas fa-shopping-cart fa-3x"></i>
                    <h6>No Order Selected</h6>
                    <p class="mb-0 small">Select a chat to view order details</p>
                </div>
            @endif

            {{-- Success/Error Messages --}}
            @if (session()->has('message'))
                <div class="py-2 mt-3 alert alert-success alert-sm" role="alert">
                    <small><i class="fas fa-check-circle me-1"></i>{{ session('message') }}</small>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="py-2 mt-3 alert alert-danger alert-sm" role="alert">
                    <small><i class="fas fa-exclamation-circle me-1"></i>{{ session('error') }}</small>
                </div>
            @endif
        </div>
    </div>
</div>
