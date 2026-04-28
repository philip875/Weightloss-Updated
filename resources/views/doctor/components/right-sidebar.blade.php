<style>
    .right-sidebar-section {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1rem;
        border: 1px solid #e9ecef;
    }

    .product-item {
        transition: background-color 0.2s;
    }

    .product-item:hover {
        background-color: #f8f9fa;
    }

    #amendment-summary {
        border: 1px solid #dee2e6;
        font-size: 0.9rem;
    }

    .add-product-btn:hover {
        transform: scale(1.05);
        transition: transform 0.1s;
    }

    .spinner-border-sm {
        width: 1rem;
        height: 1rem;
    }

    #amendmentModal .modal-body {
        max-height: 70vh;
        overflow-y: auto;
    }

    .alert {
        margin-bottom: 0.5rem;
    }

    .quantity-controls {
        min-width: 100px;
    }

    .item-total {
        font-weight: 600;
        color: #28a745;
    }

    .product-search {
        position: sticky;
        top: 0;
        background: white;
        z-index: 10;
    }

    /* Responsive adjustments */
    @media (max-width: 991px) {
        .right-sidebar {
            margin-top: 2rem;
        }
    }

    /* Loading state */
    .btn:disabled {
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Animation for success modal */
    @keyframes bounce {

        0%,
        20%,
        60%,
        100% {
            transform: translateY(0);
        }

        40% {
            transform: translateY(-10px);
        }

        80% {
            transform: translateY(-5px);
        }
    }

    .fa-check-circle {
        animation: bounce 1s;
    }

    /* Enhanced Right Sidebar Styles */
    .right-sidebar {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(69, 169, 182, 0.1);
        border: 1px solid rgba(69, 169, 182, 0.1);
        max-height: calc(100vh - 2rem);
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #45A9B6 rgba(69, 169, 182, 0.1);
    }

    .right-sidebar::-webkit-scrollbar {
        width: 8px;
    }

    .right-sidebar::-webkit-scrollbar-track {
        background: rgba(69, 169, 182, 0.1);
        border-radius: 4px;
    }

    .right-sidebar::-webkit-scrollbar-thumb {
        background: #45A9B6;
        border-radius: 4px;
    }

    .right-sidebar::-webkit-scrollbar-thumb:hover {
        background: #45A9B6;
        opacity: 0.9;
    }

    .right-sidebar-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 10px rgba(69, 169, 182, 0.08);
        border: 1px solid rgba(69, 169, 182, 0.1);
    }

    .right-sidebar-section h5 {
        color: #45A9B6;
        font-weight: 600;
        margin-bottom: 1rem;
        border-bottom: 2px solid #45A9B6;
        padding-bottom: 0.5rem;
    }

    /* Order Notes Styles */
    .notes-container {
        scrollbar-width: thin;
        scrollbar-color: #45A9B6 rgba(69, 169, 182, 0.1);
    }

    .notes-container::-webkit-scrollbar {
        width: 6px;
    }

    .notes-container::-webkit-scrollbar-track {
        background: rgba(69, 169, 182, 0.1);
        border-radius: 3px;
    }

    .notes-container::-webkit-scrollbar-thumb {
        background: #45A9B6;
        border-radius: 3px;
    }

    .notes-container::-webkit-scrollbar-thumb:hover {
        background: #45A9B6;
        opacity: 0.9;
    }

    .note-item {
        transition: all 0.2s ease;
        background-color: rgba(69, 169, 182, 0.02) !important;
        border: 1px solid rgba(69, 169, 182, 0.1);
    }

    .note-item:hover {
        background-color: rgba(69, 169, 182, 0.05) !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(69, 169, 182, 0.1);
        border-color: #45A9B6;
    }

    .note-content {
        font-size: 0.9rem;
        line-height: 1.4;
        color: #45A9B6;
    }

    /* Order Info Card Styles */
    .order-info-card {
        background: linear-gradient(135deg, rgba(69, 169, 182, 0.02) 0%, rgba(69, 169, 182, 0.05) 100%);
        border-left: 4px solid #45A9B6;
        border-radius: 8px;
        padding: 1rem;
    }

    /* Prescription Item Card Styles */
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
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .quantity-badge {
        background-color: #45A9B6 !important;
    }

    /* Order Totals Section */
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

    /* Amendment Card Styles */
    .amendment-card {
        background: white;
        border: 1px solid rgba(69, 169, 182, 0.1);
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 0.75rem;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(69, 169, 182, 0.05);
    }

    .amendment-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(69, 169, 182, 0.1);
        border-color: #45A9B6;
    }

    .amount-badge {
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 500;
        margin-left: 5px;
    }

    .amount-badge.increase {
        background-color: #dc3545;
        color: white;
    }

    .amount-badge.decrease {
        background-color: #28a745;
        color: white;
    }

    .status-badge {
        background-color: #45A9B6;
        color: white;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.8rem;
        margin-left: 5px;
    }
</style>
<div class="col-lg-3 d-none d-lg-block right-sidebar">
    <!-- Existing Prescription Details Section -->
    <div class="right-sidebar-section">
        <h5 class="mb-3" style="color: #45A9B6; font-weight: 600; margin-bottom: 1rem;">
            <i class="fas fa-prescription-bottle-alt me-2"></i>Prescription Details
        </h5>

        @if(isset($orderDetails) && $orderDetails)
        <div class="mb-3 order-details-section order-info-card">
            <div class="order-header">
                <h6 class="order-number" style="color: #45A9B6; font-weight: 600; margin-bottom: 0.5rem;">
                    <i class="fas fa-receipt me-2"></i>Order #{{ $orderDetails->order_number }}
                </h6>
            <input type="hidden" id="order_id" name="order_id" value="{{ $orderDetails->id }}">
                <div class="patient-id-info" style="color: #666; font-size: 0.9rem; margin-bottom: 0.5rem;">
                    <i class="fas fa-user me-1"></i>Patient ID: {{ $userId }}
                </div>
                <div class="order-date" style="color: #888; font-size: 0.85rem;">
                    <i class="fas fa-calendar me-1"></i>{{ $orderDetails->created_at->format('d M Y, H:i') }}
                </div>
            </div>
            @if($orderDetails->items && $orderDetails->items->count())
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


            <!-- Amendment History -->
            @if($orderDetails->amendments && $orderDetails->amendments->count() > 0)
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
            @else
            <div class="alert alert-info">
                No order information available.
            </div>
            @endif
        </div>

        <!-- Order Notes Section -->
        @if(isset($orderDetails) && $orderDetails)
        <div class="mt-4 right-sidebar-section">
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0" style="color: #45A9B6; font-weight: 600;">
                    <i class="fas fa-sticky-note me-2"></i>Order Notes
                </h5>
                <button class="btn btn-sm" style="background: #45A9B6; color: white; border: none;" data-bs-toggle="collapse" data-bs-target="#addOrderNoteForm">
                    <i class="fas fa-plus me-1"></i> Add Note
                </button>
            </div>

            <!-- Add Note Form -->
            <div class="collapse" id="addOrderNoteForm">
                <form id="order-comment-form" method="POST" data-url="{{ route('doctor.order-comments.store', $orderDetails->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="note" class="form-label">Add a note:</label>
                        <textarea class="form-control" id="note" name="comment" rows="3" placeholder="Enter your note here..." required></textarea>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#addOrderNoteForm">Cancel</button>
                        <button type="submit" class="btn btn-sm" style="background: #45A9B6; color: white; border: none;">Save Note</button>
                    </div>
                </form>
            </div>

            <!-- Notes List -->
            <div class="mt-3 notes-container" style="max-height: 300px; overflow-y: auto;">
                @forelse($orderDetails->comments as $note)
                    <div class="p-2 mb-3 border rounded note-item" style="background-color: rgba(83, 192, 202, 0.02);">
                        <div class="mb-1 small text-muted">
                            {{ $note->created_at->format('M d, Y H:i') }} —
                            {{ class_basename($note->commenter_type) }}:
                            {{ $note->commenter->name ?? 'Unknown' }}
                        </div>
                        <div class="note-content">{{ $note->comment }}</div>
                    </div>
                @empty
                    <div class="p-3 text-center note-item">
                        <p class="mb-0 text-muted">No notes added yet. Add your first note!</p>
                    </div>
                @endforelse
            </div>
        </div>
        @endif

        <div class="mt-4 right-sidebar-section" id="amendment-section">
            <h5 class="mb-3" style="color: #45A9B6; font-weight: 600;">
                <i class="fas fa-prescription-bottle-alt me-2"></i>Change Prescription
                <button type="button" class="btn btn-sm ms-2" style="background: #45A9B6; color: white; border: none;" id="toggle-amendment">
                    <i class="fas fa-edit"></i>
                </button>
            </h5>

            <!-- Amendment Form (Initially Hidden) -->
            <div id="amendment-form" style="display: none;">
                <!-- Product List -->
                <div class="p-2 mb-3 border rounded product-list" style="max-height: 250px; overflow-y: auto;">
                    <div class="mb-2">
                        <input type="text" id="product-search" class="form-control form-control-sm"
                            placeholder="Search products...">
                    </div>
                    <ul class="list-group list-group-flush" id="available-products">
                        @foreach($products as $product)
                        <li class="px-0 list-group-item d-flex justify-content-between align-items-center product-item"
                            data-product-id="{{ $product->id }}">
                            <div class="d-flex align-items-center">
                                @php
                                $productImage = $product->getMainImageAttribute()
                                ? asset('storage/' . $product->getMainImageAttribute()->filepath)
                                : asset('images/default-product.jpg');
                                @endphp

                                <img src="{{ $productImage }}" alt="{{ $product->title }}" class="me-2"
                                    style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px;">

                                <div>
                                    <strong class="product-title">{{ $product->title }}</strong>
                                    @if($product->strength)
                                    <div><small class="text-muted">{{ $product->strength }}</small></div>
                                    @endif
                                    <div><small class="text-success">£{{ number_format($product->price, 2) }}</small>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary add-product-btn"
                                data-product-id="{{ $product->id }}" data-product-name="{{ $product->title }}"
                                data-product-price="{{ $product->price }}">
                                Add
                            </button>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Selected Items -->
                <div class="mt-3">
                    <strong>New Prescription Items:</strong>
                    <ul class="mt-2 list-group list-group-flush" id="selected-items">
                        <!-- JS will populate this -->
                    </ul>

                    <!-- Totals Display -->
                    <div class="p-2 mt-3 rounded bg-light" id="amendment-summary" style="display: none;">
                        <div class="d-flex justify-content-between">
                            <span>Original Total:</span>
                            {{-- @dd($orderDetails->total); --}}
                            <span id="original-total">£{{ number_format($orderDetails->subtotal ?? 0, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>New Total:</span>
                            <span id="new-total">£0.00</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Difference:</span>
                            <span id="amount-difference" class="text-primary">£0.00</span>
                        </div>
                        <div class="mt-2">
                            <small id="payment-message" class="text-muted"></small>
                        </div>
                    </div>
                </div>

                <!-- Amendment Reason -->
                <div class="mt-3">
                    <label for="amendment-reason" class="form-label">
                        <small>Reason for Amendment (Optional)</small>
                    </label>
                    <textarea id="amendment-reason" class="form-control form-control-sm" rows="2"
                        placeholder="Enter reason for prescription change..."></textarea>
                </div>

                <!-- Action Buttons -->
                <div class="gap-2 mt-3 d-grid">
                    <button type="button" class="btn btn-sm" style="background: #45A9B6; color: white; border: none;" id="save-amendment" disabled>
                        Save New Prescription
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm" id="cancel-amendment">
                        Cancel
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- Amendment Success Modal -->
    <div class="modal fade" id="amendmentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Prescription Amendment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="amendment-result-content">
                        <!-- Content will be populated by JavaScript -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
    let selectedItems = [];
    const originalTotal = {{ $orderDetails->subtotal ?? 0 }};
    // alert(originalTotal);
    let currentNewTotal = 0;

    // Toggle amendment form
    const toggleBtn = document.getElementById('toggle-amendment');
    const amendmentForm = document.getElementById('amendment-form');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            if (amendmentForm.style.display === 'none') {
                amendmentForm.style.display = 'block';
                this.innerHTML = '<i class="fas fa-times"></i>';
                this.style.background = '#dc3545';
                this.style.color = 'white';
            } else {
                hideAmendmentForm();
            }
        });
    }

    // Cancel amendment
    const cancelBtn = document.getElementById('cancel-amendment');
    if (cancelBtn) {
        cancelBtn.addEventListener('click', hideAmendmentForm);
    }

    function hideAmendmentForm() {
        amendmentForm.style.display = 'none';
        toggleBtn.innerHTML = '<i class="fas fa-edit"></i>';
        toggleBtn.style.background = '#45A9B6';
        toggleBtn.style.color = 'white';
        resetAmendmentForm();
    }

    function resetAmendmentForm() {
        selectedItems = [];
        updateSelectedItemsDisplay();
        updateAmendmentSummary();
        document.getElementById('amendment-reason').value = '';
    }

    // Product search
    const searchInput = document.getElementById('product-search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const productItems = document.querySelectorAll('.product-item');

            productItems.forEach(item => {
                const productTitle = item.querySelector('.product-title').textContent.toLowerCase();
                if (productTitle.includes(searchTerm)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }

    // Add product to prescription
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-product-btn')) {
            const productId = e.target.dataset.productId;
            const productName = e.target.dataset.productName;
            const productPrice = parseFloat(e.target.dataset.productPrice);

            // Check if product already selected
            const existingIndex = selectedItems.findIndex(item => item.product_id == productId);

            if (existingIndex >= 0) {
                // Increase quantity
                selectedItems[existingIndex].quantity += 1;
            } else {
                // Add new item
                selectedItems.push({
                    product_id: productId,
                    product_name: productName,
                    price: productPrice,
                    quantity: 1
                });
            }

            updateSelectedItemsDisplay();
            updateAmendmentSummary();
        }
    });

    // Remove or decrease quantity
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('decrease-qty')) {
            const index = parseInt(e.target.dataset.index);
            if (selectedItems[index].quantity > 1) {
                selectedItems[index].quantity -= 1;
            } else {
                selectedItems.splice(index, 1);
            }
            updateSelectedItemsDisplay();
            updateAmendmentSummary();
        }

        if (e.target.classList.contains('increase-qty')) {
            const index = parseInt(e.target.dataset.index);
            selectedItems[index].quantity += 1;
            updateSelectedItemsDisplay();
            updateAmendmentSummary();
        }

        if (e.target.classList.contains('remove-item')) {
            const index = parseInt(e.target.dataset.index);
            selectedItems.splice(index, 1);
            updateSelectedItemsDisplay();
            updateAmendmentSummary();
        }
    });

    function updateSelectedItemsDisplay() {
        const container = document.getElementById('selected-items');

        if (selectedItems.length === 0) {
            container.innerHTML = '<li class="px-0 list-group-item text-muted">No items selected</li>';
            document.getElementById('save-amendment').disabled = true;
            return;
        }

        let html = '';
        selectedItems.forEach((item, index) => {
            const itemTotal = item.price * item.quantity;
            html += `
                <li class="px-0 list-group-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="flex-grow-1">
                            <strong>${item.product_name}</strong>
                            <div>
                                <small class="text-success">£${item.price.toFixed(2)} each</small>
                                <span class="mx-2">|</span>
                                <small class="text-primary">Total: £${itemTotal.toFixed(2)}</small>
                            </div>
                        </div>
                        <div class="gap-1 d-flex align-items-center">
                            <button type="button" class="btn btn-sm btn-outline-secondary decrease-qty" data-index="${index}">-</button>
                            <span class="mx-2">${item.quantity}</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary increase-qty" data-index="${index}">+</button>
                            <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-item" data-index="${index}">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </li>
            `;
        });

        container.innerHTML = html;
        document.getElementById('save-amendment').disabled = false;
    }

    function updateAmendmentSummary() {
        currentNewTotal = selectedItems.reduce((total, item) => {
            return total + (item.price * item.quantity);
        }, 0);
        const difference = currentNewTotal - originalTotal;
        const summaryDiv = document.getElementById('amendment-summary');

        if (selectedItems.length > 0) {
            summaryDiv.style.display = 'block';

            document.getElementById('new-total').textContent = `£${currentNewTotal.toFixed(2)}`;

            const differenceElement = document.getElementById('amount-difference');
            const paymentMessage = document.getElementById('payment-message');

            if (difference > 0) {
                differenceElement.textContent = `+£${difference.toFixed(2)}`;
                differenceElement.className = 'text-danger';
                paymentMessage.textContent = 'Additional payment will be required from patient';
                paymentMessage.className = 'text-danger';
            } else if (difference < 0) {
                differenceElement.textContent = `-£${Math.abs(difference).toFixed(2)}`;
                differenceElement.className = 'text-success';
                paymentMessage.textContent = 'Refund request will  be generate automatically';
                paymentMessage.className = 'text-success';
            } else {
                differenceElement.textContent = '£0.00';
                differenceElement.className = 'text-primary';
                paymentMessage.textContent = 'No payment adjustment needed';
                paymentMessage.className = 'text-muted';
            }
        } else {
            summaryDiv.style.display = 'none';
        }
    }

    // Save amendment
    const saveBtn = document.getElementById('save-amendment');
    if (saveBtn) {
        saveBtn.addEventListener('click', function() {
            if (selectedItems.length === 0) {
                alert('Please select at least one product for the new prescription.');
                return;
            }

            // Show loading state
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
let orderId = document.getElementById('order_id').value;
            const amendmentData = {
                items: selectedItems,
                orderId: orderId,
                reason: document.getElementById('amendment-reason').value,
                _token: document.querySelector('meta[name="csrf-token"]')?.content
            };

            fetch(`/doctor/orders/{{ $orderDetails->id ?? '' }}/amend`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': amendmentData._token
                },
                body: JSON.stringify(amendmentData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAmendmentSuccessModal(data);
                    hideAmendmentForm();
                    // Optionally reload the page to show updated prescription
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    throw new Error(data.message || 'Failed to amend prescription');
                }
            })
            .catch(error => {
                console.error('Amendment error:', error);
                alert('Error: ' + error.message);
            })
            .finally(() => {
                // Reset button state
                this.disabled = false;
                this.innerHTML = 'Save New Prescription';
            });
        });
    }

  function showAmendmentSuccessModal(data) {
    const modalEl = document.getElementById('amendmentModal');
    const modal = new bootstrap.Modal(modalEl, {
        backdrop: 'static',   // prevent closing when clicking outside
        keyboard: false       // prevent closing with ESC
    });
    const content = document.getElementById('amendment-result-content');

    let paymentInfo = '';
    if (data.payment_action) {
        if (data.payment_action.type === 'refund') {
            paymentInfo = `

            `;
        } else if (data.payment_action.type === 'additional_payment') {
            paymentInfo = `

            `;
        } else {
            paymentInfo = `

            `;
        }
    }

    content.innerHTML = `
        <div class="mb-3 text-center">
            <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
            <h4 class="mt-2 text-success">Prescription Amendment Successful</h4>
        </div>


        ${paymentInfo}
    `;

    modal.show();

    // Hide modal after 10 seconds
    setTimeout(() => {
        modal.hide();
    }, 30000);
}


    // Auto-populate current prescription items for comparison
    const currentItems = document.querySelectorAll('#current-prescription-items li');
    const currentPrescription = [];

    currentItems.forEach(item => {
        const productId = item.dataset.productId;
        const productName = item.querySelector('div > div').textContent;
        const quantityText = item.querySelector('small').textContent;
        const quantity = parseInt(quantityText.match(/\d+/)[0]);

        // You might want to get price from server or store it in data attributes
        currentPrescription.push({
            product_id: productId,
            product_name: productName,
            quantity: quantity
        });
    });

    // Add "Copy Current Prescription" button
    if (document.getElementById('selected-items')) {
        //copyBtn.innerHTML = '<i class="fas fa-copy me-1"></i>Copy Current Prescription';
        copyBtn.onclick = function() {
            // This would require product prices to be available
            // For now, just show a message
            alert('Please manually add products from the current prescription above.');
        };

        document.getElementById('selected-items').parentNode.insertBefore(copyBtn, document.getElementById('selected-items'));
    }
});

    // Order Notes functionality
    const orderCommentForm = document.getElementById('order-comment-form');
    if (orderCommentForm) {
        orderCommentForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const url = orderCommentForm.getAttribute('data-url');
            const comment = orderCommentForm.querySelector('textarea[name="comment"]').value;
            const token = orderCommentForm.querySelector('input[name="_token"]').value;

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    comment
                })
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                // Success — append new comment
                if (data.success && data.comment_html) {
                    const notesContainer = document.querySelector('.notes-container');
                    notesContainer.insertAdjacentHTML('afterbegin', data.comment_html);
                    orderCommentForm.reset();
                    bootstrap.Collapse.getInstance(document.getElementById('addOrderNoteForm')).hide();
                }
            })
            .catch(error => {
                alert('Failed to add comment. Please try again.');
                console.error(error);
            });
        });
    }
    </script>
