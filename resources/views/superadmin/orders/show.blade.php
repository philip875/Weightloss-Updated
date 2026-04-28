@extends('layouts.superadmin')
@section('content')
    @include('loader.loader')
    <div class="page-content">
        {{-- @include('loader.loader') --}}
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Orders</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('super-admin.orders.index') }}">Orders</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Order Details</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <a href="{{ route('super-admin.orders.index') }}" class="btn btn-primary">Back to Orders</a>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8">
                <!-- Order Details -->
                <div class="card radius-10 mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Order #{{ $order->order_number }}</h5>
                                <p class="mb-0 text-secondary">Placed on {{ $order->created_at->format('F d, Y H:i') }}</p>
                            </div>
                            <div>
                                @php
                                    $statusClass =
                                        [
                                            'pending' => 'status-pending',
                                            'processing' => 'status-unfulfilled',
                                            'packed' => 'status-unpaid',
                                            'shipped' => 'status-shipped',
                                            'delivered' => 'status-paid',
                                            'cancelled' => 'status-unfulfilled',
                                            'refunded' => 'status-refunded',
                                        ][$order->status] ?? 'bg-secondary';
                                @endphp
                                <div class="badge order-status-span  {{ $statusClass }} px-3">{{ ucfirst($order->status) }}
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <p class="mb-0 text-secondary">Patients</p>
                                <p class="mb-0 fw-bold">{{ $order->customer->name }}</p>
                                <p class="mb-0">{{ $order->customer->email }}</p>
                                <p class="mb-0">{{ $order->customer->phone_number ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-0 text-secondary">Prescriber</p>
                                <p class="mb-0 fw-bold">{{ $order->doctor?->name ?? 'No Prescriber Assigned' }}</p>
                                <p class="mb-0">{{ $order->doctor?->email ?? 'No Prescriber Assigned' }}</p>
                                <p class="mb-0">{{ $order->doctor->phone_number ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-0 text-secondary">Dispensary</p>
                                <p class="mb-0 fw-bold">{{ $order->dispensary->name }}</p>
                                <p class="mb-0">{{ $order->dispensary->email }}</p>
                                <p class="mb-0">{{ $order->dispensary->contact_phone ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card radius-10 mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Order Items</h5>
                        <hr>
                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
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
                                                    <div class="product-img flex-shrink-0">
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
                                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                                style="width: 40px; height: 40px">
                                                                <i class="bx bx-package fs-5"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="ms-2 product-details">
                                                        <h6 class="mb-0 text-wrap product-name">{{ $item->product_name }}
                                                        </h6>
                                                        {{-- <p class="mb-0 text-secondary small">{{ $item->product->SKU ?? 'N/A' }}</p> --}}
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
                <!-- Order Notes -->
                @if ($order->notes)
                    <div class="card radius-10 mb-4 d-none">
                        <div class="card-body">
                            <h5 class="card-title">Order Notes</h5>
                            <hr>
                            <p>{{ $order->notes }}</p>
                        </div>
                    </div>
                @endif

                <!-- Prescription Details -->
                @if (isset($order->prescription))
                    <div class="card radius-10 mb-4">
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
                            <div class="bg-light p-3 rounded">
                                <h6>Prescription Details:</h6>
                                <p class="mb-0">{{ $order->prescription->prescription_details }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Order Status History -->
                <div class="card radius-10">
                    <div class="card-body">
                        <h5 class="card-title">Order Status History</h5>
                        <hr>
                        <div class="timeline-vertical">
                            @foreach ($order->statusHistory as $history)
                                <div class="timeline-item">
                                    <div class="timeline-start">
                                        {{ $history->created_at->format('M d, H:i') }}
                                    </div>
                                    <div class="timeline-middle">
                                        <div
                                            class="timeline-dot
                                    @if ($history->status == 'delivered') bg-success
                                    @elseif($history->status == 'cancelled' || $history->status == 'refunded') bg-danger
                                    @elseif($history->status == 'pending') bg-warning
                                    @else bg-primary @endif
                                ">
                                        </div>
                                    </div>
                                    <div class="timeline-content p-3 mb-3 rounded shadow-sm">
                                        <p class="mb-1 fw-bold">Status changed to {{ ucfirst($history->status) }}</p>
                                        <p class="mb-1">
                                            @if ($history->user_type == 'App\\Models\\Doctor')
                                                <span class="badge bg-info order-status-span ">Prescriber</span>
                                            @elseif($history->user_type == 'App\\Models\\Dispensary')
                                                <span class="badge bg-primary order-status-span ">Dispensary</span>
                                            @elseif($history->user_type == 'App\\Models\\SuperAdmin')
                                                <span class="badge bg-dark order-status-span ">Admin</span>
                                            @else
                                                <span class="badge bg-secondary order-status-span ">System</span>
                                            @endif
                                            {{ $history->user->name ?? 'Unknown User' }}
                                        </p>
                                        @if ($history->comment)
                                            <p class="mb-0 text-secondary order-status-span ">{{ $history->comment }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <!-- Order Actions -->
                <div class="card radius-10 mb-4 ">
                    <div class="card-body">
                        <h5 class="card-title">Order Actions</h5>
                        <hr>

                        {{-- @if (auth()->guard('doctor')->check() && $order->doctor_id == auth()->id() && !in_array($order->status, ['shipped', 'delivered', 'cancelled', 'refunded']))
                    <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-warning w-100 mb-3">Edit Order</a>
                    @endif --}}



                        {{-- @if (auth()->guard('doctor')->check() && $order->doctor_id == auth()->id() && $order->status == 'pending')
                    <button data-bs-toggle="modal" data-bs-target="#cancelModal" class="btn btn-outline-danger w-100 mb-3">Cancel Order</button>
                    @endif --}}

                        <a href="{{ route('super-admin.orders.status-history', $order->id) }}"
                            class="btn btn-outline-primary w-100 mb-3 d-none">View Full History</a>
                    </div>

                <!-- Order Notes -->
                <div class="card radius-10 mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center ">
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
                                data-url="{{ route('super-admin.order-comments.store', $order->id) }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="note" class="form-label">Add a note:</label>
                                    <textarea class="form-control" id="note" name="comment" rows="3" placeholder="Enter your note here..."
                                        required></textarea>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="collapse"
                                        data-bs-target="#addOrderNoteForm">Cancel</button>
                                    <button type="submit" class="btn btn-primary btn-sm">Save Note</button>
                                </div>
                            </form>

                        </div>

                        <!-- Notes List -->
                        <div class="notes-container mt-3">
                            @forelse($order->comments as $note)
                                <div class="note-item mb-3">
                                    <div class="small text-muted">
                                        {{ $note->created_at->format('M d, Y H:i') }} —
                                        {{ class_basename($note->commenter_type) }}:
                                        {{ $note->commenter->name ?? 'Unknown' }}
                                    </div>
                                    <div class="note-content">{{ $note->comment }}</div>
                                </div>
                            @empty
                                <div class="note-item text-center">
                                    <p class="text-muted mb-0">Provide feeback on order!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                </div>

                <!-- Shipping Details -->
                @if (isset($order->shippingDetails))
                    <div class="card radius-10 mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Shipping Details</h5>
                            <hr>
                            <p class="mb-1"><strong>Recipient:</strong> {{ $order->shippingDetails->recipient_name }}
                            </p>
                            <p class="mb-1"><strong>Address:</strong> {{ $order->shippingDetails->address_line1 }}</p>
                            @if ($order->shippingDetails->address_line2)
                                <p class="mb-1">{{ $order->shippingDetails->address_line2 }}</p>
                            @endif
                            <p class="mb-1">{{ $order->shippingDetails->city }}, {{ $order->shippingDetails->state }}
                                {{ $order->shippingDetails->postal_code }}</p>
                            <p class="mb-1">{{ $order->shippingDetails->country }}</p>
                            <p class="mb-1"><strong>Phone:</strong> {{ $order->shippingDetails->phone_number }}</p>

                            @if ($order->shippingDetails->tracking_number)
                                <div class="mt-3">
                                    <h6>Shipping Information</h6>
                                    <p class="mb-1"><strong>Carrier:</strong>
                                        {{ $order->shippingDetails->shipping_carrier }}</p>
                                    <p class="mb-1"><strong>Tracking #:</strong>
                                        {{ $order->shippingDetails->tracking_number }}</p>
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
                        </div>
                    </div>
                @endif

                <!-- Customer Profile Details -->
                <div class="card radius-10 d-none">
                    <div class="card-body">
                        <h5 class="card-title">Customer Profile</h5>
                        <hr>
                        @if ($order->customer && isset($order->customer->customerProfile))
                            <div class="text-center mb-3">
                                @if (isset($order->customer->customerProfile->profile_picture))
                                    <img src="{{ asset($order->customer->customerProfile->profile_picture) }}"
                                        class="rounded-circle" width="100" height="100" alt="Customer Profile">
                                @else
                                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center"
                                        style="width: 100px; height: 100px">
                                        <i class="bx bx-user fs-1"></i>
                                    </div>
                                @endif
                                <h5 class="mt-2 mb-0">{{ $order->customer->name }}</h5>
                                <p class="text-secondary mb-0">Patient ID: {{ $order->customer->id }}</p>
                            </div>

                            <div class="customer-info">
                                @if (isset($order->customer->customerProfile->date_of_birth))
                                    <p class="mb-1"><strong>Date of Birth:</strong>
                                        {{ $order->customer->customerProfile->date_of_birth->format('F d, Y') }}</p>
                                @endif
                                <p class="mb-1"><strong>Gender:</strong>
                                    {{ ucfirst($order->customer->customerProfile->gender ?? 'Not specified') }}</p>
                                <p class="mb-1"><strong>Height:</strong>
                                    {{ $order->customer->customerProfile->height ?? 'N/A' }} cm</p>
                                <p class="mb-1"><strong>Current Weight:</strong>
                                    {{ $order->customer->customerProfile->current_weight ?? 'N/A' }} kg</p>
                                <p class="mb-1"><strong>BMI:</strong>
                                    {{ $order->customer->customerProfile->bmi ?? 'N/A' }}</p>

                                @if (isset($order->customer->customerProfile->medical_conditions) ||
                                        isset($order->customer->customerProfile->allergies) ||
                                        isset($order->customer->customerProfile->medications))
                                    <div class="mt-3">
                                        <h6>Medical Information</h6>
                                        @if (isset($order->customer->customerProfile->medical_conditions))
                                            <p class="mb-1"><strong>Medical Conditions:</strong>
                                                {{ $order->customer->customerProfile->medical_conditions }}</p>
                                        @endif

                                        @if (isset($order->customer->customerProfile->allergies))
                                            <p class="mb-1"><strong>Allergies:</strong>
                                                {{ $order->customer->customerProfile->allergies }}</p>
                                        @endif

                                        @if (isset($order->customer->customerProfile->medications))
                                            <p class="mb-1"><strong>Current Medications:</strong>
                                                {{ $order->customer->customerProfile->medications }}</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @else
                            <p class="text-center">No detailed profile information available</p>
                        @endif

                        <div class="mt-3 text-center">
                            <a href="#" class="btn btn-sm btn-outline-primary">View Full Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Shipping Modal -->
    <div class="modal fade" id="shippingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Mark Order as Shipped</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="shippingForm" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="tracking_number" class="form-label">Tracking Number</label>
                            <input type="text" class="form-control" id="tracking_number" name="tracking_number"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="shipping_carrier" class="form-label">Shipping Carrier</label>
                            <select class="form-select" id="shipping_carrier" name="shipping_carrier" required>
                                <option value="">Select a carrier</option>
                                <option value="FedEx">FedEx</option>
                                <option value="UPS">UPS</option>
                                <option value="USPS">USPS</option>
                                <option value="DHL">DHL</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Mark as Shipped</button>
                    </div>
                </form>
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
                <form action="{{ route('super-admin.orders.update-status', $order->id) }}" method="POST">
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

@endsection

@push('scripts')
    <script>
        // Handle shipping modal
        $('#shippingModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var orderId = button.data('order-id');
            var form = $(this).find('#shippingForm');
            form.attr('action', "{{ route('dispensary.orders.mark-shipped', '') }}/" + orderId);
        });

        // Update status function
        function updateStatus(orderId, status) {
            if (confirm('Are you sure you want to mark this order as ' + status + '?')) {
                // Create a form dynamically
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('dispensary.orders.update-status', '') }}/" + orderId;
                form.style.display = 'none';

                // CSRF token
                var csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = "{{ csrf_token() }}";
                form.appendChild(csrfToken);

                // Method PUT
                var methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'PUT';
                form.appendChild(methodField);

                // Status field
                var statusField = document.createElement('input');
                statusField.type = 'hidden';
                statusField.name = 'status';
                statusField.value = status;
                form.appendChild(statusField);

                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endpush
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('order-comment-form');

        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const url = form.getAttribute('data-url');
                const comment = form.querySelector('textarea[name="comment"]').value;
                const token = form.querySelector('input[name="_token"]').value;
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
                            form.reset();
                            bootstrap.Collapse.getInstance(document.getElementById(
                                'addOrderNoteForm')).hide();
                        }
                    })
                    .catch(error => {
                        alert('Failed to add comment. Please try again.');
                        console.error(error);
                    });
            });
        }
    });
</script>
