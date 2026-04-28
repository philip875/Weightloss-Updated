@extends('layouts.doctor')
@section('doctor-content')
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Orders</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('doctor.orders.index') }}">Orders</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Order Details</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <a href="{{ route('doctor.patients.all') }}" class="btn btn-primary">Back to Orders</a>
            </div>
        </div>


        <!-- Reminder Management Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bx bx-alarm"></i> Reminder Management</h5>
                    </div>
                    <div class="card-body">
                        <!-- Current Reminder Status -->
                        <div id="reminderStatus" class="mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6>Current Reminder Status</h6>
                            </div>
                            @if ($reminderData['hasReminder'])
                                @php
                                    $progress = $reminderData['progress_percentage'];
                                    $progressClass =
                                        $progress >= 75 ? 'bg-danger' : ($progress >= 50 ? 'bg-warning' : 'bg-success');

                                    $timeLeft = $reminderData['remaining_time']
                                        ? "{$reminderData['remaining_time']['days']}d {$reminderData['remaining_time']['hours']}h {$reminderData['remaining_time']['minutes']}m"
                                        : 'Expired';
                                @endphp

                                <div class="reminder-active">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-2"><strong>Duration:</strong>
                                                {{ $reminderData['reminder_days'] }} days</p>
                                            <p class="mb-2"><strong>Started:</strong> {{ $reminderData['start_date'] }}
                                            </p>
                                            <p class="mb-2"><strong>Ends:</strong> {{ $reminderData['end_date'] }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-2"><strong>Progress:</strong> {{ round($progress) }}%</p>
                                            <div class="progress reminder-progress mb-2" style="height: 10px;">
                                                <div class="progress-bar {{ $progressClass }}"
                                                    style="width: {{ $progress }}%"></div>
                                            </div>
                                            <p class="mb-2"><strong>Time Left:</strong> {{ $timeLeft }}</p>
                                            <p class="mb-0 d-none"><strong>Emails Sent:</strong>
                                                {{ $reminderData['emails_sent'] }}/4</p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-secondary">
                                    <i class="bx bx-info-circle"></i> No active reminder set for this order.
                                </div>
                            @endif



                        </div>

                        <!-- Set/Update Reminder Form -->
                        <div class="row">
                            <div class="col-md-6">
                                <form id="reminderForm" data-order-id="{{ $order->id }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="reminder_days" class="form-label">
                                            <i class="bx bx-calendar"></i> Set Reminder Duration
                                        </label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="reminder_days"
                                                name="reminder_days" min="1" max="365" placeholder="Enter days"
                                                required>
                                            <span class="input-group-text">days</span>
                                        </div>
                                        <div class="form-text">
                                            Patient will receive reminder emails at 25%, 50%, 75%, and 100% of this
                                            duration.
                                        </div>
                                    </div>

                                    <!-- Quick Presets -->
                                    <div class="mb-3">
                                        <label class="form-label">Quick Presets:</label>
                                        <div class="btn-group w-100" role="group">
                                            <button type="button" class="btn btn-outline-secondary preset-btn"
                                                data-days="3">3 Days</button>
                                            <button type="button" class="btn btn-outline-secondary preset-btn"
                                                data-days="7">1 Week</button>
                                            <button type="button" class="btn btn-outline-secondary preset-btn"
                                                data-days="14">2 Weeks</button>
                                            <button type="button" class="btn btn-outline-secondary preset-btn"
                                                data-days="30">1 Month</button>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary" id="setReminderBtn">
                                            <i class="bx bx-check"></i> Set Reminder
                                        </button>
                                        <button type="button" class="btn btn-danger d-none" id="cancelReminderBtn">
                                            <i class="bx bx-x"></i> Cancel Reminder
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div class="col-md-6">
                                <div class="alert alert-info">
                                    <h6><i class="bx bx-info-circle"></i> How Reminders Work</h6>
                                    <ul class="mb-0 small">
                                        <li>Set a duration in days for the reminder period</li>
                                        <li>Patient sees a live countdown timer on their dashboard</li>
                                        <li>Automatic emails are sent at 25%, 50%, 75%, and 100% elapsed time</li>
                                        <li>You can update or cancel the reminder anytime</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Success/Error Messages -->
                        <div id="reminderMessages" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="row">
            <div class="col-12">
                <div class="card radius-10 mb-4">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title mb-0">Order #{{ $order->order_number }}</h5>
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
                                <div class="badge order-status-span {{ $statusClass }} px-3">
                                    {{ ucfirst($order->status) }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Tab Navigation -->
                        <ul class="nav nav-tabs" id="orderTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab" aria-controls="details" aria-selected="true">
                                    <i class="bx bx-detail me-2"></i>Order Details
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab" aria-controls="reviews" aria-selected="false">
                                    <i class="bx bx-clipboard me-2"></i>Health Reviews
                                    <span class="badge bg-primary ms-2" id="reviews-count">0</span>
                                </button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content mt-4" id="orderTabsContent">
                            <!-- Order Details Tab -->
                            <div class="tab-pane fade show active" id="details" role="tabpanel" aria-labelledby="details-tab">
                                <div class="row">
                                    <div class="col-xl-8">
                                        <div class="card radius-10 mb-4">
                                            <div class="card-body">
                                                <h5 class="card-title">Patient Information</h5>
                        <hr>
                        <div class="row g-3">
                            <div class="col-md-4">
                                                        <p class="mb-0 text-secondary">Patient Name</p>
                                <p class="mb-0 fw-bold">{{ $order->customer->name }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="mb-0 text-secondary">Email</p>
                                <p class="mb-0">{{ $order->customer->email }}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="mb-0 text-secondary">Phone</p>
                                <p class="mb-0">{{ $order->customer->phone_number ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                                        <div class="card radius-10 mb-4" style="border-left: 4px solid #53C0CA;">
                                            <div class="card-body">
                                                <h5 class="card-title d-flex align-items-center">
                                                    <i class="bx bx-envelope me-2" style="color: #53C0CA;"></i>
                                                    GP Notification
                                                </h5>
                                                <hr>

                                                @php
                                                    $gpDetail = $order->customer->gpDetail;
                                                    $gpLocation = $gpDetail ? $gpDetail->gpLocation : null;
                                                    $effectiveEmail = $gpDetail ? $gpDetail->effective_email : null;
                                                @endphp

                                                @if($gpLocation)
                                                    <!-- GP Information Display -->
                                                    <div class="mb-3 p-3 bg-light rounded">
                                                        <h6 class="mb-2 text-primary">
                                                            <i class="bx bx-buildings me-1"></i>GP Practice Details
                                                        </h6>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <p class="mb-1"><strong>Practice Name:</strong></p>
                                                                <p class="text-muted">{{ $gpLocation->practice_name }}</p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p class="mb-1"><strong>Practice Code:</strong></p>
                                                                <p class="text-muted"><code>{{ $gpLocation->practice_code }}</code></p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <p class="mb-1"><strong>Address:</strong></p>
                                                                <p class="text-muted">{{ $gpLocation->full_address }}</p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p class="mb-1"><strong>Phone:</strong></p>
                                                                <p class="text-muted">{{ $gpLocation->phone ?: 'N/A' }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <p class="mb-1"><strong>Email Status:</strong></p>
                                                                @if($effectiveEmail)
                                                                    <span class="badge bg-success">
                                                                        <i class="bx bx-check-circle"></i> Email Available: {{ $effectiveEmail }}
                                                                    </span>
                                                                @else
                                                                    <span class="badge bg-warning">
                                                                        <i class="bx bx-error-circle"></i> No Email on File
                                                                    </span>
                                                                    <a href="{{ route('super-admin.gp-locations.edit', $gpLocation->id) }}"
                                                                       class="btn btn-sm btn-outline-warning ms-2"
                                                                       target="_blank">
                                                                        <i class="bx bx-plus"></i> Add Email to GP Database
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @elseif($gpDetail)
                                                    <!-- Legacy GP Detail (no location) -->
                                                    <div class="alert alert-info">
                                                        <i class="bx bx-info-circle"></i>
                                                        <strong>Legacy GP Information:</strong><br>
                                                        Name: {{ $gpDetail->gp_name ?? 'N/A' }}<br>
                                                        Practice: {{ $gpDetail->gp_practice_name ?? 'N/A' }}
                                                    </div>
                                                @else
                                                    <div class="alert alert-warning">
                                                        <i class="bx bx-error"></i> No GP information on file for this patient
                                                    </div>
                                                @endif

                                                <!-- Send Notification Form -->
                                                <form id="gp-notification-form" data-order-id="{{ $order->id }}">
                                                    @csrf
                                                    <div class="mb-3">
                                                        <label class="form-label">GP Email Address <span class="text-danger">*</span></label>
                                                        <input type="email"
                                                               name="gp_email"
                                                               class="form-control"
                                                               value="{{ $effectiveEmail }}"
                                                               placeholder="Enter GP email address"
                                                               readonly
                                                               required>
                                                        <small class="text-muted">
                                                            @if($effectiveEmail)
                                                                This email is from the GP database and will be used to send the notification
                                                            @else
                                                                Please add the GP email to the database before sending notification
                                                            @endif
                                                        </small>
                                                    </div>
                                                    <button type="submit"
                                                            class="btn btn-primary"
                                                            style="background-color: #53C0CA; border-color: #53C0CA;"
                                                            {{ !$effectiveEmail ? 'disabled' : '' }}>
                                                        <i class="bx bx-send me-2"></i>Send GP Notification
                                                    </button>
                                                </form>
                                                <div id="gp-notification-message" class="mt-3"></div>
                                            </div>
                                        </div>

                                        <!-- Order Items -->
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
            </div>

            <div class="col-xl-4">
                <!-- Order Actions -->
                <div class="card radius-10 mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Order Actions</h5>
                        <hr>

                        @if (auth()->guard('doctor')->check() && $order->doctor_id == auth()->id())
                            {{-- Cancel Order Button --}}
                            <form action="{{ route('doctor.update-status', $order->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="cancelled">
                                <input type="hidden" name="comment" value="Cancelled by doctor">
                                <button type="submit" class="btn btn-outline-danger w-100 mb-3"
                                    @if (in_array($order->status, ['cancelled', 'approved'])) disabled @endif>
                                    {{ $order->status == 'cancelled' ? 'Order Cancelled' : 'Reject Order' }}
                                </button>
                            </form>

                            {{-- Approve Order Button --}}
                            <form action="{{ route('doctor.orders.approve', $order->id) }}" method="POST"
                                style="display: inline;">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-primary w-100 mb-3"
                                    @if (in_array($order->status, ['approved', 'cancelled'])) disabled @endif>
                                    {{ $order->status == 'approved' ? 'Order Approved' : 'Approve Order' }}
                                </button>
                            </form>

                            {{-- Request More Info from Patient --}}
                            <button type="button" class="btn btn-outline-warning w-100 mb-3"
                                    data-bs-toggle="modal" data-bs-target="#requestInfoModal"
                                    @if (in_array($order->status, ['cancelled', 'rejected', 'shipped', 'delivered'])) disabled @endif>
                                <i class="bx bx-help-circle me-1"></i> Request More Info
                            </button>

                            {{-- Issue Prescription --}}
                            @php $latestRx = $order->latestPrescription; @endphp
                            @if($latestRx)
                                <a href="{{ route('doctor.prescriptions.pdf', $latestRx->id) }}" target="_blank"
                                   class="btn btn-success w-100 mb-3">
                                    <i class="bx bx-file me-1"></i> View Prescription {{ $latestRx->prescription_number }}
                                </a>
                            @else
                                <button type="button" class="btn btn-primary w-100 mb-3 prescribe-order-btn"
                                        data-order-id="{{ $order->id }}"
                                        @if (in_array($order->status, ['cancelled', 'rejected', 'shipped', 'delivered'])) disabled @endif>
                                    <i class="bx bx-edit me-1"></i> Issue Prescription
                                </button>
                            @endif
                        @endif
                        @include('doctor.components.model.prescribe-model')
                    </div>
                </div>

                {{-- Outstanding info requests on this order --}}
                @if (auth()->guard('doctor')->check())
                    @php
                        $openInfoRequests = $order->openInfoRequests()->orderByDesc('created_at')->get();
                        $resolvedInfoRequests = $order->infoRequests()->where('status', '!=', 'open')->orderByDesc('created_at')->get();
                    @endphp
                    @if ($openInfoRequests->isNotEmpty() || $resolvedInfoRequests->isNotEmpty())
                        <div class="card radius-10 mb-4">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bx bx-message-dots me-2"></i>Info Requests</h5>
                                <hr>
                                @foreach ($openInfoRequests as $ir)
                                    <div class="alert alert-warning py-2 mb-2">
                                        <small class="d-block text-muted">{{ $ir->created_at->diffForHumans() }} &middot; <strong>Awaiting patient</strong></small>
                                        <div class="mt-1" style="white-space: pre-wrap;">{{ $ir->question }}</div>
                                    </div>
                                @endforeach
                                @foreach ($resolvedInfoRequests as $ir)
                                    <div class="border rounded p-2 mb-2 bg-light">
                                        <small class="d-block text-muted">
                                            Asked {{ $ir->created_at->diffForHumans() }}
                                            @if ($ir->resolved_at)
                                                &middot; Answered {{ $ir->resolved_at->diffForHumans() }}
                                            @endif
                                        </small>
                                        <div class="mt-1"><strong>Q:</strong> <span style="white-space: pre-wrap;">{{ $ir->question }}</span></div>
                                        @if ($ir->customer_response)
                                            <div class="mt-1"><strong>A:</strong> <span style="white-space: pre-wrap;">{{ $ir->customer_response }}</span></div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif

                {{-- Request Info Modal --}}
                <div class="modal fade" id="requestInfoModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form id="requestInfoForm" action="{{ route('doctor.orders.info-requests.store', $order->id) }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Ask the patient for more information</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="text-muted small mb-2">
                                        The patient will receive this message by email and in their portal chat. The order status
                                        will move to <strong>Awaiting customer info</strong> until they reply.
                                    </p>
                                    <textarea name="question" class="form-control" rows="5" minlength="5" maxlength="2000"
                                              placeholder="e.g. Please confirm your current dose of metformin, and whether you have taken it within the last 24 hours."
                                              required></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-warning">Send Question</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <script>
                document.getElementById('requestInfoForm')?.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    const form = e.target;
                    const submitBtn = form.querySelector('button[type="submit"]');
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Sending...';
                    try {
                        const res = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': form.querySelector('input[name=_token]').value,
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: new URLSearchParams(new FormData(form)),
                        });
                        const data = await res.json();
                        if (data.success) {
                            window.location.reload();
                        } else {
                            alert(data.message || 'Failed to send question.');
                            submitBtn.disabled = false;
                            submitBtn.textContent = 'Send Question';
                        }
                    } catch (err) {
                        alert('Network error. Please try again.');
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Send Question';
                    }
                });
                </script>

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
                        </div>
                    </div>
                @endif

                <!-- Order Notes -->
                <div class="card radius-10 mb-4">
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
                                data-url="{{ route('doctor.order-comments.store', $order->id) }}">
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
                                                            <p class="text-muted mb-0">Provide feedback on order!</p>
                                                        </div>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Health Reviews Tab -->
                            <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card radius-10">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h5 class="mb-0"><i class="bx bx-clipboard me-2"></i>Patient Health Reviews</h5>
                                                <div class="d-flex gap-2">
                                                    <button class="btn btn-sm btn-outline-primary" onclick="refreshReviews()">
                                                        <i class="bx bx-refresh me-1"></i>Refresh
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="card-body p-0">
                                                <!-- Reviews Loading State -->
                                                <div id="reviews-loading" class="text-center py-4">
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="visually-hidden">Loading...</span>
                                                    </div>
                                                    <p class="mt-2 text-muted">Loading health reviews...</p>
                                                </div>

                                                <!-- Reviews Content with Vertical Scroll -->
                                                <div id="reviews-content" style="display: none; max-height: 70vh; overflow-y: auto; padding: 1rem;">
                                                    <!-- Reviews will be loaded here -->
                                                </div>

                                                <!-- No Reviews State -->
                                                <div id="no-reviews" class="text-center py-4" style="display: none;">
                                                    <div class="mb-3">
                                                        <i class="bx bx-clipboard text-muted" style="font-size: 3rem;"></i>
                                                    </div>
                                                    <h6 class="text-muted">No Health Reviews Yet</h6>
                                                    <p class="text-muted mb-0">The patient hasn't submitted any health reviews for this order.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const reminderForm = document.getElementById('reminderForm');
        const reminderDaysInput = document.getElementById('reminder_days');
        const presetButtons = document.querySelectorAll('.preset-btn');
        const setReminderBtn = document.getElementById('setReminderBtn');
        const reminderMessages = document.getElementById('reminderMessages');
        const orderId = reminderForm.getAttribute('data-order-id');

        // Handle quick preset buttons
        presetButtons.forEach(button => {
            button.addEventListener('click', () => {
                const days = button.getAttribute('data-days');
                reminderDaysInput.value = days;

                // Remove active class from all buttons
                presetButtons.forEach(btn => btn.classList.remove('active'));
                // Add active class to clicked button
                button.classList.add('active');
            });
        });

        // Handle reminder form submission
        reminderForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const url = `/doctor/orders/${orderId}/reminder`;

            setReminderBtn.disabled = true;
            setReminderBtn.innerHTML =
                `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...`;

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': formData.get('_token'),
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    setReminderBtn.disabled = false;
                    setReminderBtn.innerHTML = '<i class="bx bx-check"></i> Set Reminder';
                    reminderMessages.innerHTML = '';

                    if (data.success) {
                        reminderMessages.innerHTML = `
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bx bx-check-circle"></i> ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`;
                    } else {
                        reminderMessages.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bx bx-error-circle"></i> ${data.error || 'Something went wrong!'}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`;
                    }
                })
                .catch(error => {
                    console.error('Error setting reminder:', error);
                    setReminderBtn.disabled = false;
                    setReminderBtn.innerHTML = '<i class="bx bx-check"></i> Set Reminder';
                    reminderMessages.innerHTML = `
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bx bx-error-circle"></i> Error setting reminder. Please try again.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>`;
                });
        });
    });

    // Health Reviews Tab Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const reviewsTab = document.getElementById('reviews-tab');
        const reviewsContent = document.getElementById('reviews-content');
        const reviewsLoading = document.getElementById('reviews-loading');
        const noReviews = document.getElementById('no-reviews');
        const reviewsCount = document.getElementById('reviews-count');
        const orderId = {{ $order->id }};
        let reviewsLoaded = false;

        // Load reviews when tab is clicked
        reviewsTab.addEventListener('shown.bs.tab', function() {
            if (!reviewsLoaded) {
                loadReviews();
            }
        });

        // Function to load reviews
        function loadReviews() {
            reviewsLoading.style.display = 'block';
            reviewsContent.style.display = 'none';
            noReviews.style.display = 'none';

            fetch(`/doctor/consultation/reviews/order/${orderId}`)
                .then(response => response.json())
                .then(data => {
                    reviewsLoaded = true;
                    reviewsLoading.style.display = 'none';

                    if (data.success && data.reviews && data.reviews.length > 0) {
                        displayReviews(data.reviews);
                        reviewsCount.textContent = data.reviews.length;
                    } else {
                        noReviews.style.display = 'block';
                        reviewsCount.textContent = '0';
                    }
                })
                .catch(error => {
                    console.error('Error loading reviews:', error);
                    reviewsLoading.style.display = 'none';
                    noReviews.style.display = 'block';
                    reviewsCount.textContent = '0';
                });
        }

        // Function to display reviews
        function displayReviews(reviews) {
            let html = '';

            reviews.forEach((review, index) => {
                const reviewDate = new Date(review.created_at).toLocaleDateString('en-GB', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });

                // Calculate review type based on days since order creation
                const orderCreatedAt = new Date('{{ $order->created_at }}');
                const reviewCreatedAt = new Date(review.created_at);
                const daysSinceOrder = Math.floor((reviewCreatedAt - orderCreatedAt) / (1000 * 60 * 60 * 24));

                let reviewType;
                if (daysSinceOrder <= 7) {
                    reviewType = 'Initial';
                } else if (daysSinceOrder <= 30) {
                    reviewType = 'Monthly Review';
                } else if (daysSinceOrder <= 90) {
                    reviewType = 'Quarterly Review';
                } else {
                    reviewType = 'Annual Review';
                }

                html += `
                    <div class="card mb-3 border-0 shadow-sm">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Review #${review.review_number} - ${reviewType}</h6>
                                <small class="text-muted">Submitted on ${reviewDate}</small>
                            </div>
                            <div class="d-flex gap-2">
                                <span class="badge bg-info">Review ${review.review_number}</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6 class="mb-3">
                                        <i class="bx bx-clipboard me-2"></i>Consultation Responses
                                        <span class="badge bg-secondary ms-2">${Object.keys(review.consultation_data).length} Questions</span>
                                    </h6>
                                    <div class="consultation-responses" style="max-height: 400px; overflow-y: auto;">
                                        ${formatConsultationData(review.consultation_data)}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="mb-3">
                                        <i class="bx bx-info-circle me-2"></i>Review Details
                                    </h6>
                                    <div class="review-meta">
                                        <p class="mb-2"><strong>Type:</strong> ${reviewType}</p>
                                        <p class="mb-2"><strong>Review Number:</strong> ${review.review_number}</p>
                                        <p class="mb-2"><strong>Submitted:</strong> ${reviewDate}</p>
                                        ${review.prescriber_notes ? `<p class="mb-0"><strong>Prescriber Notes:</strong><br><small class="text-muted">${review.prescriber_notes}</small></p>` : ''}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });

            reviewsContent.innerHTML = html;
            reviewsContent.style.display = 'block';
        }

        // Function to format consultation data
        function formatConsultationData(consultationData) {
            if (!consultationData || typeof consultationData !== 'object') {
                return '<p class="text-muted">No consultation data available</p>';
            }

            let html = '<div class="consultation-questions">';
            let questionCount = 0;

            // Get all questions from the consultation system
            const allQuestions = {
                4: "What is your date of birth?",
                5: "What is your ethnic background?",
                3: "Please read this list carefully. Have you ever been diagnosed with, or experienced, any of these conditions?",
                "3.1": "Which mental health condition(s) have you experienced?",
                "3.2": "Have you had surgery to remove your stomach or parts of your digestive system?",
                6: "Are you pregnant, breastfeeding, or trying to conceive?",
                "6.1": "Pregnancy, breastfeeding and contraception. Please be aware:",
                7: "Have you been diagnosed with any of these conditions?",
                8: "Have you ever been diagnosed with any of the following conditions related to your weight?",
                "8.1": "Depression & Mental Health: Do you consider your mental health to be stable?",
                "8.2": "Mental Health: Please read our medical guidance below and confirm that you agree.",
                9: "Have any of your first-degree relatives ever been diagnosed with thyroid cancer?",
                10: "Do you have any other conditions your practitioner should be aware of?",
                11: "Are you taking any of the following medicines?",
                "11.1": "Please specify why this medication has been prescribed to you.",
                "11.2": "Do you consider your mental health to be stable and do you have access to any mental health support that you need?",
                "11.3": "Mental Health: Please read our medical guidance below and confirm that you agree.",
                "11.4": "Additional monitoring: Please read our medical guidance below and confirm that you agree.",
                "11.5": "HRT: Please read our advice below",
                12: "Have you ever taken the following weight loss medications?",
                13: "Do you have any of the following allergies?",
                14: "Do you have a medication preference?",
                15: "About your eating behaviours: In the last 3 months, have you regularly experienced episodes of binge eating?",
                16: "Do you have any other medical conditions you have not yet told us about?",
                "16.1": "Please share more information about any other medical condition(s) you have."
            };

            Object.keys(consultationData).forEach(questionId => {
                const answerData = consultationData[questionId];
                const questionText = allQuestions[questionId] || `Question ${questionId}`;

                if (answerData && answerData.type !== 'info') {
                    questionCount++;

                    html += `
                        <div class="question-response mb-3 p-3 border rounded">
                            <h6 class="mb-2 text-primary">${questionText}</h6>
                            <div class="answer-content">
                                ${formatAnswer(answerData)}
                            </div>
                        </div>
                    `;
                }
            });

            html += '</div>';

            if (questionCount === 0) {
                return '<p class="text-muted">No consultation responses available</p>';
            }

            return html;
        }

        // Function to format individual answers
        function formatAnswer(answerData) {
            if (!answerData) return '<span class="text-muted">No answer provided</span>';

            switch (answerData.type) {
                case 'radio':
                    return `<span class="badge bg-secondary">${answerData.option_text || 'Selected option'}</span>`;

                case 'checkbox':
                    if (answerData.selected_options && answerData.selected_options.length > 0) {
                        const options = answerData.selected_options.map(opt =>
                            `<span class="badge bg-info me-1">${opt.option_text}</span>`
                        ).join('');
                        return options;
                    }
                    return '<span class="text-muted">No options selected</span>';

                case 'textarea':
                case 'text_date':
                    return `<div class="p-2 bg-light rounded">${answerData.value || 'No text provided'}</div>`;

                default:
                    return `<span class="text-muted">Unknown answer type: ${answerData.type}</span>`;
            }
        }

        // Global function for refresh button
        window.refreshReviews = function() {
            reviewsLoaded = false;
            loadReviews();
        };

    });
</script>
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

    document.addEventListener('DOMContentLoaded', function() {
        const gpForm = document.getElementById('gp-notification-form');
        const gpMessage = document.getElementById('gp-notification-message');

        if (gpForm) {
            gpForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const orderId = gpForm.getAttribute('data-order-id');
                const gpEmail = gpForm.querySelector('input[name="gp_email"]').value;
                const submitBtn = gpForm.querySelector('button[type="submit"]');
                const originalBtnText = submitBtn.innerHTML;

                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';
                gpMessage.innerHTML = '';

                fetch(`/doctor/orders/${orderId}/send-gp-notification`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': gpForm.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ gp_email: gpEmail })
                })
                .then(response => response.json())
                .then(data => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;

                    if (data.success) {
                        gpMessage.innerHTML = `
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="bx bx-check-circle me-2"></i>${data.message}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>`;
                    } else {
                        gpMessage.innerHTML = `
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="bx bx-error-circle me-2"></i>${data.message || 'Failed to send notification'}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>`;
                    }
                })
                .catch(error => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                    gpMessage.innerHTML = `
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bx bx-error-circle me-2"></i>Error sending notification. Please try again.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>`;
                });
            });
        }
    });
</script>

<style>
/* Custom styles for review display */
.consultation-responses {
    scrollbar-width: thin;
    scrollbar-color: #dee2e6 #f8f9fa;
}

.consultation-responses::-webkit-scrollbar {
    width: 6px;
}

.consultation-responses::-webkit-scrollbar-track {
    background: #f8f9fa;
    border-radius: 3px;
}

.consultation-responses::-webkit-scrollbar-thumb {
    background: #dee2e6;
    border-radius: 3px;
}

.consultation-responses::-webkit-scrollbar-thumb:hover {
    background: #adb5bd;
}


/* Review card styling */
.card.shadow-sm {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
}

/* Answer content styling */
.answer-content .badge {
    font-size: 0.75rem;
    margin: 0.125rem;
}

.answer-content .p-2 {
    font-size: 0.875rem;
    line-height: 1.4;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .consultation-responses {
        max-height: 300px !important;
    }

    .question-response {
        padding: 0.75rem !important;
    }

    .question-response h6 {
        font-size: 0.875rem;
    }
}
</style>
