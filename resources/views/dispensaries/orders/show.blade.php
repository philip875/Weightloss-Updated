@extends('layouts.dispensary')
@section('dispensary-content')
    <div class="page-content">
        <!--breadcrumb-->
        <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
            <div class="breadcrumb-title pe-3">Orders</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="p-0 mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dispensary.dashboard') }}"><i
                                    class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dispensary.orders.index') }}">Orders</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Order Details</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto d-flex gap-2">
                @php $latestRx = $order->latestPrescription; @endphp
                @if($latestRx)
                    <a href="{{ route('dispensary.prescriptions.pdf', $latestRx->id) }}" target="_blank"
                       class="btn btn-success">
                        <i class="bx bx-file me-1"></i> View Prescription {{ $latestRx->prescription_number }}
                    </a>
                @endif
                <a href="{{ route('dispensary.orders.index') }}" class="btn btn-primary">Back to Orders</a>
            </div>
        </div>

        @if(isset($latestRx) && $latestRx)
            <div class="alert alert-info">
                <strong>Directions to patient:</strong>
                <div style="white-space: pre-wrap;">{{ $latestRx->directions }}</div>
            </div>
        @endif

        <div class="row">
            <div class="col-xl-8">
                <!-- Order Details -->
                <div class="mb-4 card radius-10">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Order #{{ $order->order_number }}</h5>
                                <p class="mb-0 text-secondary">Placed on {{ $order->created_at->format('F d, Y H:i') }}</p>
                            </div>
                            <div>
                            @php
                                    $statusClass = [
                                        'pending' => 'status-pending',
                                        'processing' => 'status-unfulfilled',
                                        'packed' => 'status-unpaid',
                                        'shipped' => 'status-shipped',
                                        'delivered' => 'status-paid',
                                        'cancelled' => 'status-cancelled',
                                        'refunded' => 'status-refunded',
                                        'approved' => 'status-approved',
                                        ][$order->status] ?? 'bg-secondary';
                                @endphp
                                <div class="badge order-status-span {{ $statusClass }}">{{ ucfirst($order->status) }}
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <p class="mb-0 text-secondary">Customer</p>
                                <p class="mb-0 fw-bold">{{ $order->customer->name }}</p>
                                <p class="mb-0">{{ $order->customer->email }}</p>
                                <p class="mb-0">{{ $order->customer->phone ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-0 text-secondary">Doctor</p>
                                @if ($order->doctor)
                                    <p class="mb-0 fw-bold">{{ $order->doctor->name }}</p>
                                    <p class="mb-0">{{ $order->doctor->email }}</p>
                                    <p class="mb-0">{{ $order->doctor->phone ?? 'N/A' }}</p>
                                @else
                                    <p class="mb-0 text-muted">Not Yet Prescribed</p>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <p class="mb-0 text-secondary">Dispensary</p>
                                <p class="mb-0 fw-bold">{{ $order->dispensary->name }}</p>
                                <p class="mb-0">{{ $order->dispensary->email }}</p>
                                <p class="mb-0">{{ $order->dispensary->phone ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="mb-4 card radius-10">
                    <div class="card-body">
                        <h5 class="card-title">Order Items</h5>
                        <hr>
                        <div class="table-responsive">
                            <table class="table mb-0 table-borderless">
                                <thead class="table-light">
                                    <tr>
                                        <th style="min-width: 180px;">Product</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-start">
                                                    <div class="flex-shrink-0 product-img">
                                                        @php
                                                            $mainImage = null;
                                                            if ($item->product && $item->product->files) {
                                                                $mainImage = $item->product->files->firstWhere(
                                                                    'is_main',
                                                                    true,
                                                                );
                                                            }
                                                        @endphp

                                                        @if ($mainImage)
                                                            <img src="{{ asset('storage/' . $mainImage->filepath) }}"
                                                                alt="{{ $item->product_name }}" class="rounded"
                                                                width="40">
                                                        @else
                                                            <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                                                style="width: 40px; height: 40px">
                                                                <i class="bx bx-package fs-5"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="ms-2 product-details">
                                                        <h6 class="mb-0 text-wrap product-name">{{ $item->product_name }}
                                                        </h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>£{{ number_format($item->price, 2) }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td class="text-end">£{{ number_format($item->subtotal, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Subtotal</td>
                                        <td class="text-end">£{{ number_format($order->subtotal, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end">Tax</td>
                                        <td class="text-end">£{{ number_format($order->tax, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end">Shipping</td>
                                        <td class="text-end">£{{ number_format($order->shipping, 2) }}</td>
                                    </tr>
                                    @if ($order->discount > 0)
                                        <tr>
                                            <td colspan="3" class="text-end">Discount</td>
                                            <td class="text-end">-£{{ number_format($order->discount, 2) }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Total</td>
                                        <td class="text-end fw-bold">£{{ number_format($order->total, 2) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Prescription Details -->
                @if (isset($order->prescription))
                    <div class="mb-4 card radius-10">
                        <div class="card-body">
                            <h5 class="card-title">Prescription Details</h5>
                            <hr>
                            <div class="mb-3">
                                <p class="mb-1"><strong>Issue Date:</strong>
                                    {{ $order->prescription->issue_date->format('F d, Y') }}</p>
                                @if ($order->prescription->expiry_date)
                                    <p class="mb-1"><strong>Expiry Date:</strong>
                                        {{ $order->prescription->expiry_date->format('F d, Y') }}</p>
                                @endif
                                <p class="mb-1"><strong>Status:</strong>
                                    @if ($order->prescription->is_filled)
                                        <span class="badge bg-success">Filled</span>
                                    @else
                                        <span class="badge bg-warning">Not Filled</span>
                                    @endif
                                </p>
                            </div>
                            <div class="p-3 rounded bg-light">
                                <h6>Prescription Details:</h6>
                                <p class="mb-0">{{ $order->prescription->prescription_details }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-xl-4">
                <!-- Order Actions -->
                <div class="mb-4 card radius-10">
                    <div class="card-body">
                        <h5 class="card-title">Order Actions</h5>
                        <hr>

                        <!-- Generate Order Slip Button -->
                        <button type="button" class="mb-3 btn btn-outline-success w-100" onclick="generateOrderSlip()">
                            <i class="bx bx-printer me-2"></i>Generate Order Slip
                        </button>

                        @if (auth()->guard('doctor')->check() && $order->doctor_id == auth()->id() && $order->status == 'pending')
                            <button data-bs-toggle="modal" data-bs-target="#cancelModal"
                                class="mb-3 btn btn-outline-danger w-100">Cancel Order</button>
                        @endif

                        <!-- Ship Order Form -->
                        <form action="{{ route('dispensary.orders.update-status', $order->id) }}" method="POST"
                            class="mb-3">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="shipped">
                            <button type="submit" class="btn btn-outline-primary w-100"
                                {{ in_array($order->status, ['shipped', 'delivered', 'cancelled', 'refunded']) ? 'disabled' : '' }}>
                                Ship Now
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Order Notes -->
                <div class="mb-4 card radius-10">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bx bx-note me-2"></i>Order Notes</h5>
                        <button class="btn btn-sm btn-light" data-bs-toggle="collapse"
                            data-bs-target="#addOrderNoteForm">
                            <i class="bx bx-plus"></i> Add Note
                        </button>
                    </div>
                    <div class="card-body">
                        <!-- Add Note Form -->
                        <div class="collapse" id="addOrderNoteForm">
                            <form id="order-comment-form" method="POST"
                                action="{{ route('dispensary.order-comments.store', $order->id) }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="note" class="form-label">Add a note:</label>
                                    <textarea class="form-control" id="note" name="comment" rows="3"
                                        placeholder="Enter your note here..." required></textarea>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-secondary btn-sm"
                                        data-bs-toggle="collapse" data-bs-target="#addOrderNoteForm">Cancel</button>
                                    <button type="submit" class="btn btn-primary btn-sm">Save Note</button>
                                </div>
                            </form>
                        </div>

                        <!-- Notes List -->
                        <div class="mt-3 notes-container">
                            @forelse($order->comments as $note)
                                <div class="mb-3 note-item">
                                    <div class="small text-muted">
                                        {{ $note->created_at->format('M d, Y H:i') }} —
                                        {{ class_basename($note->commenter_type) }}:
                                        {{ $note->commenter->name ?? 'Unknown' }}
                                    </div>
                                    <div class="note-content">{{ $note->comment }}</div>
                                </div>
                            @empty
                                <div class="text-center note-item">
                                    <p class="mb-0 text-muted">No order notes available. Add one above!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Shipping Details -->

               <div class="mb-4 card radius-10">
    <div class="card-body">
        <h5 class="card-title">Shipping Details</h5>
        <hr>

        @if($order->shippingDetails)
            <p class="mb-1"><strong>Recipient:</strong> {{ $order->shippingDetails->recipient_name ?? 'N/A' }}</p>
            <p class="mb-1"><strong>Address:</strong> {{ $order->shippingDetails->address_line1 ?? 'N/A' }}</p>

            @if ($order->shippingDetails->address_line2)
                <p class="mb-1">{{ $order->shippingDetails->address_line2 }}</p>
            @endif

            <p class="mb-1">
                {{ $order->shippingDetails->city ?? 'N/A' }},
                {{ $order->shippingDetails->state ?? 'N/A' }}
                {{ $order->shippingDetails->postal_code ?? 'N/A' }}
            </p>

            <p class="mb-1">{{ $order->shippingDetails->country ?? 'N/A' }}</p>
            <p class="mb-1"><strong>Phone:</strong> {{ $order->shippingDetails->phone_number ?? 'N/A' }}</p>

            @if ($order->shippingDetails->tracking_number)
                <div class="mt-3">
                    <h6>Shipping Information</h6>
                    <p class="mb-1"><strong>Carrier:</strong> {{ $order->shippingDetails->shipping_carrier ?? 'N/A' }}</p>
                    <p class="mb-1"><strong>Tracking #:</strong> {{ $order->shippingDetails->tracking_number }}</p>

                    @if ($order->shippingDetails->shipped_at)
                        <p class="mb-1"><strong>Shipped On:</strong>
                            {{ $order->shippingDetails->shipped_at->format('F d, Y H:i') }}</p>
                    @endif

                    @if ($order->shippingDetails->delivered_at)
                        <p class="mb-1"><strong>Delivered On:</strong>
                            {{ $order->shippingDetails->delivered_at->format('F d, Y H:i') }}</p>
                    @endif
                </div>
            @endif

            @if ($order->shippingDetails->delivery_notes)
                <div class="mt-3">
                    <h6>Delivery Notes</h6>
                    <p class="mb-0">{{ $order->shippingDetails->delivery_notes }}</p>
                </div>
            @endif
        @else
            <!-- Show when no shipping details exist -->
            <div class="alert alert-info">
                <i class="bx bx-info-circle me-2"></i>
                <strong>No shipping details available</strong>
                <p class="mt-2 mb-0">Shipping details will be added when the order is processed for shipment.</p>
            </div>
        @endif
    </div>
</div>

            </div>
        </div>
    </div>

    <!-- Cancel Modal -->
    <div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cancel Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('dispensary.orders.update-status', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="cancelled">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="comment" class="form-label">Reason for Cancellation</label>
                            <textarea class="form-control" id="comment" name="comment" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">Cancel Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Order Slip Modal -->
    <div class="modal fade" id="orderSlipModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Order Slip - {{ $order->order_number }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="p-0 modal-body">
                    <!-- Order Slip Content -->
                    <div id="orderSlipContent">
                        <style>
                            .order-slip-container {
                                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                                max-width: 800px;
                                margin: 0 auto;
                                background: white;
                                color: #333;
                            }

                            .slip-header {
                                background: #f8f9fa;
                                padding: 30px;
                                border-bottom: 3px solid #1acece;
                            }

                            .company-info {
                                display: flex;
                                justify-content: space-between;
                                align-items: flex-start;
                                margin-bottom: 25px;
                            }

                            .logo-section h1 {
                                color: #08cfd5;
                                font-size: 28px;
                                margin: 0;
                                font-weight: bold;
                            }

                            .logo-section .tagline {
                                font-size: 14px;
                                color: #666;
                                margin: 8px 0 0 0;
                            }

                            .contact-info {
                                text-align: right;
                                font-size: 12px;
                                color: #666;
                                line-height: 1.4;
                            }

                            .order-details {
                                display: flex;
                                justify-content: space-between;
                                margin-top: 25px;
                            }

                            .order-number {
                                font-size: 20px;
                                font-weight: bold;
                                color: #333;
                            }

                            .order-amount {
                                font-size: 24px;
                                font-weight: bold;
                                color: #28a745;
                            }

                            .slip-content {
                                padding: 30px;
                            }

                            .info-grid {
                                display: grid;
                                grid-template-columns: 1fr 1fr;
                                gap: 40px;
                                margin-bottom: 30px;
                            }

                            .info-section h3 {
                                font-size: 16px;
                                color: #666;
                                margin: 0 0 15px 0;
                                border-bottom: 2px solid #eee;
                                padding-bottom: 8px;
                                font-weight: 600;
                            }

                            .info-section p {
                                margin: 8px 0;
                                font-size: 13px;
                                line-height: 1.4;
                            }

                            .status-badge {
                                display: inline-block;
                                padding: 6px 16px;
                                border-radius: 25px;
                                font-size: 12px;
                                font-weight: bold;
                                text-transform: uppercase;
                                letter-spacing: 0.5px;
                            }

                            .status-pending { background: #fff3cd; color: #856404; }
                            .status-processing { background: #d1ecf1; color: #0c5460; }
                            .status-shipped { background: #d4edda; color: #155724; }
                            .status-delivered { background: #d4edda; color: #155724; }
                            .status-cancelled { background: #f8d7da; color: #721c24; }

                            .items-table {
                                width: 100%;
                                border-collapse: collapse;
                                margin: 25px 0;
                                font-size: 13px;
                                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                            }

                            .items-table th {
                                background-color: #f8f9fa;
                                padding: 15px 12px;
                                text-align: left;
                                border: 1px solid #dee2e6;
                                font-weight: bold;
                                color: #495057;
                            }

                            .items-table td {
                                padding: 12px;
                                border: 1px solid #dee2e6;
                                vertical-align: top;
                            }

                            .items-table tbody tr:nth-child(even) {
                                background-color: #f8f9fa;
                            }

                            .product-info {
                                display: flex;
                                align-items: center;
                                gap: 12px;
                            }

                            .product-image {
                                width: 45px;
                                height: 45px;
                                background: #e9ecef;
                                border-radius: 6px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-size: 18px;
                                color: #6c757d;
                            }

                            .totals-table {
                                width: 350px;
                                margin-left: auto;
                                margin-top: 25px;
                                font-size: 13px;
                            }

                            .totals-table td {
                                padding: 8px 15px;
                                text-align: right;
                            }

                            .totals-table .total-row {
                                font-weight: bold;
                                font-size: 16px;
                                border-top: 2px solid #333;
                                background-color: #f8f9fa;
                            }

                            .prescription-section {
                                background: #f8f9fa;
                                padding: 20px;
                                border-radius: 8px;
                                margin: 25px 0;
                                border-left: 4px solid #007bff;
                            }

                            .prescription-section h3 {
                                margin: 0 0 15px 0;
                                color: #333;
                                font-size: 16px;
                            }

                            .print-button {
                                background: #57d0f5;
                                color: white;
                                border: none;
                                padding: 12px 25px;
                                border-radius: 6px;
                                cursor: pointer;
                                font-size: 14px;
                                margin: 20px 0;
                                transition: background-color 0.3s;
                            }

                            .print-button:hover {
                                background: #0056b3;
                            }

                            @media print {
                                .modal-header, .modal-footer, .print-button { display: none !important; }
                                .order-slip-container { box-shadow: none; border: none; }
                                .slip-header { background: #f8f9fa !important; }
                            }
                        </style>

                        <div class="order-slip-container">
                            <div class="slip-header">
                                <div class="company-info">
                                    <div class="logo-section">
                                        <h1>My Weightloss Centre</h1>
                                        <div class="tagline">Professional Healthcare Services</div>
                                    </div>
                                    <div class="contact-info">
                                        www.myweightlosscentre.co.uk<br>
                                        info@myweightlosscentre.co.uk<br>
                                        +44 01623 572757
                                    </div>
                                </div>

                                <div class="order-details">
                                    <div>
                                        <div style="color: #666; font-size: 13px;">Order Number</div>
                                        <div class="order-number">{{ $order->order_number }}</div>
                                        <div style="color: #666; font-size: 12px; margin-top: 8px;">
                                            Placed on {{ $order->created_at->format('F d, Y H:i') }}
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="color: #666; font-size: 13px;">Total Amount</div>
                                        <div class="order-amount">£{{ number_format($order->total, 2) }}</div>
                                        <div class="status-badge status-{{ $order->status }}" style="margin-top: 8px;">
                                            {{ ucfirst($order->status) }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="slip-content">
                                <button class="print-button" onclick="printOrderSlip()">🖨️ Print Order Slip</button>

                                <div class="info-grid">
                                    <div class="info-section">
                                        <h3>Customer Information</h3>
                                        <p><strong>{{ $order->customer->name }}</strong></p>
                                        <p>{{ $order->customer->email }}</p>
                                        <p>{{ $order->customer->phone ?? 'N/A' }}</p>
                                    </div>

                                    <div class="info-section">
                                        <h3>Prescriber Information</h3>
                                        @if ($order->doctor)
                                            <p><strong>{{ $order->doctor->name }}</strong></p>
                                        @else
                                            <p><em>Not Yet Prescribed</em></p>
                                        @endif
                                    </div>
                                </div>

                                @if (isset($order->shippingDetails))
                                <div class="info-section">
                                    <h3>Shipping Address</h3>
                                    <p><strong>{{ $order->shippingDetails->recipient_name }}</strong></p>
                                    <p>{{ $order->shippingDetails->address_line1 }}</p>
                                    @if ($order->shippingDetails->address_line2)
                                        <p>{{ $order->shippingDetails->address_line2 }}</p>
                                    @endif
                                    <p>{{ $order->shippingDetails->city }}, {{ $order->shippingDetails->state }} {{ $order->shippingDetails->postal_code }}</p>
                                    <p>{{ $order->shippingDetails->country }}</p>
                                </div>
                                @endif

                                <table class="items-table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($order->items as $item)
                                        <tr>
                                            <td>
                                                <div class="product-info">
                                                    <div class="product-image">📦</div>
                                                    <div>
                                                        <div style="font-weight: bold; margin-bottom: 4px;">{{ $item->product_name }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>£{{ number_format($item->price, 2) }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>£{{ number_format($item->subtotal, 2) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <table class="totals-table">
                                    <tr>
                                        <td>Subtotal:</td>
                                        <td>£{{ number_format($order->subtotal, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Shipping:</td>
                                        <td>£{{ number_format($order->shipping, 2) }}</td>
                                    </tr>
                                    @if ($order->discount > 0)
                                    <tr>
                                        <td>Discount:</td>
                                        <td>-£{{ number_format($order->discount, 2) }}</td>
                                    </tr>
                                    @endif
                                    <tr class="total-row">
                                        <td>Total:</td>
                                        <td>£{{ number_format($order->total, 2) }}</td>
                                    </tr>
                                </table>

                                @if (isset($order->prescription))
                                <div class="prescription-section">
                                    <h3>📋 Prescription Details</h3>
                                    <p><strong>Issue Date:</strong> {{ $order->prescription->issue_date->format('F d, Y') }}</p>
                                    @if ($order->prescription->expiry_date)
                                        <p><strong>Expiry Date:</strong> {{ $order->prescription->expiry_date->format('F d, Y') }}</p>
                                    @endif
                                    <p><strong>Status:</strong>
                                        @if ($order->prescription->is_filled)
                                            <span style="color: #28a745; font-weight: bold;">Filled</span>
                                        @else
                                            <span style="color: #ffc107; font-weight: bold;">Not Filled</span>
                                        @endif
                                    </p>
                                    <div style="margin-top: 15px; padding: 15px; background: white; border-radius: 6px; border: 1px solid #dee2e6;">
                                        <div style="font-weight: bold; margin-bottom: 8px;">Prescription Details:</div>
                                        <div>{{ $order->prescription->prescription_details }}</div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="printOrderSlip()">Print Order Slip</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Order comment form handler
            const commentForm = document.getElementById('order-comment-form');
            if (commentForm) {
                commentForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.textContent;

                    // Show loading state
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Saving...';

                    fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success && data.comment_html) {
                            // Add new comment to the container
                            const notesContainer = document.querySelector('.notes-container');
                            const emptyMessage = notesContainer.querySelector('.text-center');

                            // Remove empty message if it exists
                            if (emptyMessage) {
                                emptyMessage.remove();
                            }

                            // Add new comment at the beginning
                            notesContainer.insertAdjacentHTML('afterbegin', data.comment_html);

                            // Reset form and hide collapse
                            this.reset();
                            const collapse = bootstrap.Collapse.getInstance(document.getElementById('addOrderNoteForm'));
                            if (collapse) {
                                collapse.hide();
                            }

                            // Show success message (optional)
                            showNotification('Note added successfully!', 'success');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showNotification('Failed to add note. Please try again.', 'error');
                    })
                    .finally(() => {
                        // Reset button state
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalText;
                    });
                });
            }
        });

        // Generate Order Slip function
        function generateOrderSlip() {
            const modal = new bootstrap.Modal(document.getElementById('orderSlipModal'));
            modal.show();
        }

        // Print Order Slip function
        function printOrderSlip() {
            const printWindow = window.open('', '_blank', 'width=800,height=600');
            const printContents = document.getElementById('orderSlipContent').innerHTML;

            const printDocument = `
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="utf-8">
                    <title>Order Slip - {{ $order->order_number }}</title>
                    <style>
                        @page { margin: 0; size: A4; }
                        html, body { margin: 0; padding: 0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }

                        @media print {
                            html, body { margin: 0 !important; padding: 20px !important; }
                            .no-print, .modal-header, .modal-footer, .print-button, header, footer { display: none !important; }
                            .order-slip-container { box-shadow: none !important; border: none !important; margin: 0 !important; padding: 0 !important; width: 100% !important; max-width: none !important; }
                            .slip-header { background: #f8f9fa !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                            .items-table, .totals-table { page-break-inside: avoid; }
                            .prescription-section { page-break-before: auto; page-break-inside: avoid; }
                        }

                        .order-slip-container { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; max-width: 800px; margin: 0 auto; background: white; color: #333; }
                        .slip-header { background: #f8f9fa; padding: 30px; border-bottom: 3px solid #1acece; }
                        .company-info { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 25px; }
                        .logo-section h1 { color: #08cfd5; font-size: 28px; margin: 0; font-weight: bold; }
                        .logo-section .tagline { font-size: 14px; color: #666; margin: 8px 0 0 0; }
                        .contact-info { text-align: right; font-size: 12px; color: #666; line-height: 1.4; }
                        .order-details { display: flex; justify-content: space-between; margin-top: 25px; }
                        .order-number { font-size: 20px; font-weight: bold; color: #333; }
                        .order-amount { font-size: 24px; font-weight: bold; color: #28a745; }
                        .slip-content { padding: 30px; }
                        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 30px; }
                        .info-section h3 { font-size: 16px; color: #666; margin: 0 0 15px 0; border-bottom: 2px solid #eee; padding-bottom: 8px; font-weight: 600; }
                        .info-section p { margin: 8px 0; font-size: 13px; line-height: 1.4; }
                        .status-badge { display: inline-block; padding: 6px 16px; border-radius: 25px; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
                        .status-pending { background: #fff3cd; color: #856404; }
                        .status-processing { background: #d1ecf1; color: #0c5460; }
                        .status-shipped { background: #d4edda; color: #155724; }
                        .status-delivered { background: #d4edda; color: #155724; }
                        .status-cancelled { background: #f8d7da; color: #721c24; }
                        .items-table { width: 100%; border-collapse: collapse; margin: 25px 0; font-size: 13px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
                        .items-table th { background-color: #f8f9fa; padding: 15px 12px; text-align: left; border: 1px solid #dee2e6; font-weight: bold; color: #495057; }
                        .items-table td { padding: 12px; border: 1px solid #dee2e6; vertical-align: top; }
                        .items-table tbody tr:nth-child(even) { background-color: #f8f9fa; }
                        .product-info { display: flex; align-items: center; gap: 12px; }
                        .product-image { width: 45px; height: 45px; background: #e9ecef; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 18px; color: #6c757d; }
                        .totals-table { width: 350px; margin-left: auto; margin-top: 25px; font-size: 13px; }
                        .totals-table td { padding: 8px 15px; text-align: right; }
                        .totals-table .total-row { font-weight: bold; font-size: 16px; border-top: 2px solid #333; background-color: #f8f9fa; }
                        .prescription-section { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #007bff; }
                        .prescription-section h3 { margin: 0 0 15px 0; color: #333; font-size: 16px; }
                        .print-button { display: none; }
                    </style>
                </head>
                <body>
                    ${printContents}
                </body>
                </html>
            `;

            printWindow.document.write(printDocument);
            printWindow.document.close();

            printWindow.onload = function() {
                printWindow.focus();
                printWindow.print();
                setTimeout(function() { printWindow.close(); }, 1000);
            };
        }

        // Notification helper function
        function showNotification(message, type = 'info') {
            // Create a simple notification (you can replace this with your preferred notification system)
            const notification = document.createElement('div');
            notification.className = `alert alert-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'info'} alert-dismissible fade show`;
            notification.style.position = 'fixed';
            notification.style.top = '20px';
            notification.style.right = '20px';
            notification.style.zIndex = '9999';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;

            document.body.appendChild(notification);

            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 5000);
        }
    </script>
@endsection
