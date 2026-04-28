@extends('layouts.customer')
@section('customer-content')
    <div class="page-content">
        <!-- Breadcrumb -->
        <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
            <div class="breadcrumb-title pe-3">Prescribe Orders</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="p-0 mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Prescribe Orders</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="card radius-10">
            <div class="card-body">
                <h5 class="card-title">My Prescribe Orders</h5>
                <hr>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Success/Error Messages -->
                <div id="alertContainer"></div>

                <div class="table-responsive">
                    <table class="table mb-0 align-middle" id="dataTable">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Amendment Status</th>
                                <th>Prescriber</th>
                                <th>Payment Status</th>
                                <th>Reminder Timer</th>
                                <th>Chat</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($prescribeOrders && $prescribeOrders->count() > 0)
                                @foreach ($prescribeOrders as $order)
                                    <tr>
                                        <td>#{{ $order->order_number }}</td>
                                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                                        <td>£{{ number_format($order->total, 2) }}</td>
                                        <td>
                                            @php
                                                $statusClass = [
                                                    'pending'    => 'status-pending',
                                                    'processing' => 'status-unfulfilled',
                                                    'packed'     => 'status-unpaid',
                                                    'shipped'    => 'status-shipped',
                                                    'delivered'  => 'status-paid',
                                                    'cancelled'  => 'status-cancelled',
                                                    'refunded'   => 'status-refunded',
                                                    'approved'   => 'status-approved',
                                                    'rejected'   => 'status-rejected',
                                                    'prescribed' => 'status-prescribed',
                                                    'amended'    => 'status-amended',
                                                ][$order->status] ?? 'bg-secondary';
                                            @endphp

                                            <span class="badge order-status-span {{ $statusClass }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($order->amendment_status)
                                                @php
                                                    $amendmentClass = [
                                                        'amended' => 'bg-info',
                                                        'original' => 'bg-warning',
                                                    ][$order->amendment_status] ?? 'bg-secondary';
                                                @endphp
                                                <span class="badge {{ $amendmentClass }}">
                                                    {{ ucfirst($order->amendment_status) }}
                                                </span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($order->doctor)
                                                <div class="d-flex align-items-center">
                                                    <div class="doctor-image">
                                                        @if (isset($order->doctor->profilePhoto) && $order->doctor->profilePhoto->filepath)
                                                            <img src="{{ Storage::url($order->doctor->profilePhoto->filepath) }}"
                                                                alt="{{ $order->doctor->name }}" class="rounded-circle"
                                                                width="40" height="40">
                                                        @else
                                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                                style="width: 40px; height: 40px">
                                                                <i class="bx bx-user"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="ms-2">
                                                        <h6 class="mb-0">{{ $order->doctor->name }}</h6>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
         <td>
    @php
        $totalPaid = $order->allPayments->where('status', 'paid')->where('amount', '>', 0)->sum('amount');
        $totalRefunded = abs($order->allPayments->where('payment_type', 'amendment_refund')->sum('amount'));
        $pendingAmount = max(0, $order->amount_difference);
    @endphp

    @if($totalPaid == 0)
        <div class="gap-1 d-flex flex-column">
                                                    <span class="badge bg-warning">
                                                        Pending: £{{ number_format($pendingAmount, 2) }}
                                                    </span>
                                                    <a href="{{ route('customer.prescribe.orders.payment', $order->id) }}"
                                                       class="btn btn-xs btn-primary"
                                                       style="font-size: 11px; padding: 2px 8px;">
                                                        <i class="bx bx-credit-card me-1"></i>Pay Now
                                                    </a>
                                                </div>
    @elseif($pendingAmount > 0)
        {{-- Payment made but there's still pending amount - show Paid amount --}}
        <span class="badge bg-success">
            Paid: £{{ number_format($totalPaid, 2) }}
        </span>
    @elseif($totalRefunded > 0)
        <span class="badge bg-info">
            Partially Refunded
        </span>
    @else
        <span class="badge bg-success">
            Paid: £{{ number_format($totalPaid, 2) }}
        </span>
    @endif
</td>                  <td>
                                            @if ($order->hasActiveReminder())
                                                <div class="countdown-timer" data-order-id="{{ $order->id }}">
                                                    <div class="timer-display">
                                                        <span class="days">0</span>d
                                                        <span class="hours">0</span>h
                                                        <span class="minutes">0</span>m
                                                        <span class="seconds">0</span>s
                                                    </div>
                                                    <div class="mt-1 timer-progress">
                                                        <div class="progress" style="height: 5px;">
                                                            <div class="progress-bar bg-warning" role="progressbar"
                                                                style="width: 0%"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">No Timer</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($order->doctor)
                                                <a class="consultation-cta-btn"
                                                    href="{{ route('chat.index', ['user' => $order->doctor->id, 'order_id' => $order->id]) }}"
                                                    class="btn view-btn"
                                                    style="margin-left: -18px; text-transform: capitalize">
                                                    <i class="bx bx-chat"></i> Chat with prescriber
                                                </a>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="">
                                                <button class="btn dropdown-toggle custom-dropdown-btn" type="button"
                                                        id="dropdownMenuButton{{ $order->id }}"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $order->id }}">
                                                    <li>
                                                        <a class="dropdown-item view-order" href="{{ route('customer.prescribe.orders.show', $order->id) }}" data-id="{{ $order->id }}">View Details</a>
                                                    </li>
                                                    @if($pendingAmount > 0)
                                                        <li>
                                                            <a class="dropdown-item text-success" href="{{ route('customer.prescribe.orders.payment', $order->id) }}">
                                                                <i class="bx bx-credit-card me-2"></i>Complete Payment
                                                            </a>
                                                        </li>
                                                    @endif
                                                    @if($order->status == 'prescribed' && $order->canBeAmended())
                                                        <li>
                                                            <a class="dropdown-item text-primary" href="{{ route('orders.items', $order->id) }}">Re-Order</a>
                                                        </li>
                                                    @endif
                                                    <li class="d-none">
                                                        <button class="dropdown-item text-primary request-refund"
                                                                data-order-id="{{ $order->id }}"
                                                                data-order-total="{{ $order->total }}"
                                                                data-order-number="{{ $order->order_number }}">
                                                            Refund Request
                                                        </button>
                                                    </li>
                                                    @if (in_array($order->status, ['pending', 'approved']))
                                                        <li class="d-none">
                                                            <form class="cancel-order-form" action="{{ route('orders.cancel', $order->id) }}" data-id="{{ $order->id }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <button type="submit" class="dropdown-item text-danger">Cancel Order</button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="10" class="py-4 text-center">
                                        <i class="bx bx-package" style="font-size: 40px; color: #ccc;"></i>
                                        <h6 class="mt-2 text-muted">No Prescribe Orders Found</h6>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                    @if (isset($prescribeOrders) && method_exists($prescribeOrders, 'links') && $prescribeOrders->hasPages())
                        <div class="mt-3">
                            {{ $prescribeOrders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Refund Request Modal -->
    <div class="modal fade" id="refundModal" tabindex="-1" aria-labelledby="refundModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="border-0 shadow-lg modal-content rounded-4">
                <div class="text-white modal-header bg-primary rounded-top-4">
                    <h5 class="modal-title" id="refundModalLabel">Request Prescribe Order Refund</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="refundForm">
                    <div class="px-5 text-center modal-body">
                        <!-- Order Info -->
                        <div class="mb-3">
                            <h6 class="text-muted">Prescribe Order #<span id="modal-order-number"></span></h6>
                        </div>

                        <div class="mb-4">
                            <label for="refund_amount" class="text-center form-label w-100 fw-semibold">Refund Amount (£)</label>
                            <input type="number" class="mx-auto text-center form-control" id="refund_amount"
                                name="refund_amount" step="0.01" min="0.01" required
                                style="max-width: 200px;">
                            <div class="mt-1 text-center form-text text-muted">Maximum refundable: £<span id="max_amount">0.00</span></div>
                        </div>

                        <div class="mb-4">
                            <label for="reason" class="text-center form-label w-100 fw-semibold">Reason for Refund</label>
                            <textarea class="mx-auto form-control" id="reason" name="reason" rows="4"
                                placeholder="Please explain why you are requesting a refund for this prescribe order..." required style="max-width: 400px;"></textarea>
                        </div>

                        <!-- Success/Error Messages -->
                        <div id="refund_message" class="mt-2 small fw-semibold"></div>
                    </div>
                    <div class="modal-footer justify-content-center bg-light rounded-bottom-4">
                        <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="px-4 btn btn-primary" id="submitRefundBtn">
                            <span id="submitBtnText">Submit Request</span>
                            <span id="submitBtnSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .alert-fixed {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .fade-in {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-out {
            animation: fadeOut 0.3s ease-out;
        }

        @keyframes fadeOut {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-20px); }
        }

        .status-prescribed {
            background-color: #28a745 !important;
            color: white;
        }

        .status-amended {
            background-color: #17a2b8 !important;
            color: white;
        }

        .btn-xs {
            padding: 2px 8px;
            font-size: 11px;
            border-radius: 3px;
        }
    </style>
@endsection

@push('scripts')
    <script>
        // Global timer functions (same as original)
        function initializeCountdownTimers() {
            $('.countdown-timer').each(function() {
                const timerElement = $(this);
                const orderId = timerElement.data('order-id');

                if (orderId) {
                    loadTimerData(orderId, timerElement);
                }
            });
        }

        function loadTimerData(orderId, timerElement) {
            fetch(`/orders/${orderId}/reminder`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.hasReminder && data.endDate) {
                        const endDate = new Date(data.endDate);
                        timerElement.data('end-date', endDate.getTime());
                        timerElement.data('total-days', data.totalDays || 0);
                        updateTimer(timerElement);
                    } else {
                        timerElement.html('<span class="text-muted">No Timer</span>');
                    }
                })
                .catch(error => {
                    console.error('Error loading timer data:', error);
                    timerElement.html('<span class="text-muted">Error loading timer</span>');
                });
        }

        function updateTimer(timerElement) {
            const endTime = parseInt(timerElement.data('end-date'));
            const totalDays = parseInt(timerElement.data('total-days'));
            const now = new Date().getTime();
            const distance = endTime - now;

            if (distance < 0) {
                timerElement.html('<span class="text-muted">Timer expired</span>');
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Calculate progress percentage
            const totalTime = totalDays * 24 * 60 * 60 * 1000;
            const timeElapsed = totalTime - distance;
            const progressPercent = Math.min(100, (timeElapsed / totalTime) * 100);

            // Update timer display
            timerElement.find('.days').text(days);
            timerElement.find('.hours').text(hours);
            timerElement.find('.minutes').text(minutes);
            timerElement.find('.seconds').text(seconds);

            // Update progress bar
            const progressBar = timerElement.find('.progress-bar');
            progressBar.css('width', progressPercent + '%');

            // Update progress bar color based on time remaining
            if (progressPercent >= 75) {
                progressBar.removeClass('bg-warning bg-success').addClass('bg-danger');
            } else if (progressPercent >= 50) {
                progressBar.removeClass('bg-success bg-danger').addClass('bg-warning');
            } else {
                progressBar.removeClass('bg-warning bg-danger').addClass('bg-success');
            }
        }

        function updateAllTimers() {
            $('.countdown-timer').each(function() {
                const timerElement = $(this);
                const endDate = timerElement.data('end-date');

                if (endDate) {
                    updateTimer(timerElement);
                }
            });
        }

        $(document).ready(function() {
            // Initialize countdown timers
            initializeCountdownTimers();
            setInterval(updateAllTimers, 1000);

            // Show alert function
            function showAlert(message, type = 'success', duration = 5000) {
                const alertId = 'alert-' + Date.now();
                const alertHtml = `
                    <div id="${alertId}" class="alert alert-${type} alert-dismissible fade show alert-fixed fade-in" role="alert">
                        <i class="bx ${type === 'success' ? 'bx-check-circle' : 'bx-error-circle'} me-2"></i>
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;

                $('body').append(alertHtml);

                // Auto-remove after duration
                setTimeout(() => {
                    $(`#${alertId}`).addClass('fade-out');
                    setTimeout(() => {
                        $(`#${alertId}`).remove();
                    }, 300);
                }, duration);
            }

            // Handle refund request button click
            $(document).on('click', '.request-refund', function(e) {
                e.preventDefault();

                const orderId = $(this).data('order-id');
                const orderTotal = parseFloat($(this).data('order-total'));
                const orderNumber = $(this).data('order-number');

                // Reset form
                $('#refundForm')[0].reset();
                $('#refund_message').removeClass('text-success text-danger').text('');

                // Set form data
                $('#modal-order-number').text(orderNumber);
                $('#max_amount').text(orderTotal.toFixed(2));
                $('#refund_amount').attr('max', orderTotal).val(orderTotal.toFixed(2));
                $('#refundForm').attr('data-order-id', orderId);

                // Show modal
                $('#refundModal').modal('show');
            });

            // Handle refund form submission
            $('#refundForm').on('submit', function(e) {
                e.preventDefault();

                const orderId = $(this).attr('data-order-id');
                const refundAmount = parseFloat($('#refund_amount').val());
                const reason = $('#reason').val().trim();
                const maxAmount = parseFloat($('#max_amount').text());

                // Client-side validation
                if (!orderId) {
                    showMessage('Order ID is missing.', 'danger');
                    return;
                }

                if (!refundAmount || refundAmount <= 0) {
                    showMessage('Please enter a valid refund amount.', 'danger');
                    return;
                }

                if (refundAmount > maxAmount) {
                    showMessage(`Refund amount cannot exceed £${maxAmount.toFixed(2)}.`, 'danger');
                    return;
                }

                if (!reason) {
                    showMessage('Please provide a reason for the refund.', 'danger');
                    return;
                }

                // Show loading state
                const submitBtn = $('#submitRefundBtn');
                const submitBtnText = $('#submitBtnText');
                const submitBtnSpinner = $('#submitBtnSpinner');

                submitBtn.prop('disabled', true);
                submitBtnText.addClass('d-none');
                submitBtnSpinner.removeClass('d-none');

                // Clear previous messages
                $('#refund_message').removeClass('text-success text-danger').text('');

                // Submit request
                fetch(`/orders/${orderId}/refund`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    body: JSON.stringify({
                        refund_amount: refundAmount,
                        reason: reason
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Refund response:', data);

                    if (data.success) {
                        showMessage(data.message || 'Refund request submitted successfully!', 'success');

                        // Hide modal after short delay
                        setTimeout(() => {
                            $('#refundModal').modal('hide');
                            // Show success alert
                            showAlert(data.message || 'Prescribe order refund request submitted successfully! You will be notified once it is reviewed.', 'success');
                        }, 1500);

                    } else {
                        showMessage(data.error || data.message || 'Something went wrong. Please try again.', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Refund request error:', error);
                    showMessage('An error occurred while processing your request. Please try again.', 'danger');
                })
                .finally(() => {
                    // Reset loading state
                    submitBtn.prop('disabled', false);
                    submitBtnText.removeClass('d-none');
                    submitBtnSpinner.addClass('d-none');
                });
            });

            // Helper function to show messages in modal
            function showMessage(message, type) {
                const messageEl = $('#refund_message');
                messageEl.removeClass('text-success text-danger')
                        .addClass(`text-${type}`)
                        .text(message);
            }

            // Validate refund amount input
            $('#refund_amount').on('input', function() {
                const value = parseFloat($(this).val());
                const max = parseFloat($(this).attr('max'));
                const messageEl = $('#refund_message');

                if (value > max) {
                    messageEl.removeClass('text-success').addClass('text-danger')
                            .text(`Amount cannot exceed £${max.toFixed(2)}`);
                } else {
                    messageEl.removeClass('text-danger text-success').text('');
                }
            });

            // Handle cancel order form
            $('.cancel-order-form').on('submit', function(e) {
                e.preventDefault();
                if (confirm('Are you sure you want to cancel this prescribe order?')) {
                    this.submit();
                }
            });

            // Clean up modal on hide
            $('#refundModal').on('hidden.bs.modal', function() {
                $('#refundForm')[0].reset();
                $('#refund_message').removeClass('text-success text-danger').text('');
                $('#refundForm').removeAttr('data-order-id');
            });
        });
    </script>
@endpush
