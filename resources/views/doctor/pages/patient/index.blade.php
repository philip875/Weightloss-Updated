@extends('layouts.doctor')

@section('doctor-content')
<div class="page-content">

    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Table Card -->
    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Patients</h5>
            <hr>
            <div class="table-responsive">
                @if (!empty($orders) && count($orders) > 0)
                <table class="table mb-0 align-middle" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Order No</th>
                            <th>Date/Time</th>
                            <th>Customer Name</th>
                            <th>Claim Order</th>
                             <th>Order Status</th>
                            <th>Reminder</th>
                            <th>Chat</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $key => $order)
                        <tr>
                            <td>{{ $orders->firstItem() + $key }}</td>
                            <td>
                                <a href="{{ route('doctor.orders.show', $order->id) }}" class="text-primary fw-bold">{{
                                    $order->order_number }}</a>
                            </td>
                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $order->customer->name ?? 'N/A' }}</td>
                            <td id="prescribe-cell-{{ $order->id }}">
                                @if ($order->doctor_id)
                                <div class="d-flex flex-column">
                                    <button class="btn btn-success btn-sm" disabled>
                                        <i class="bx bx-check"></i> Claimed
                                    </button>
                                    <small class="mt-1 text-muted">
                                        by {{ $order->doctor->name ?? 'Doctor' }}
                                    </small>
                                </div>
                                @else
                                <button class="btn btn-primary btn-sm prescribe-order-btn"
                                    data-order-id="{{ $order->id }}">
                                    <i class="bx bx-prescription"></i> Claim Order
                                </button>
                                @endif
                            </td>
                            <td>
                                @php
                                $statusClass =
                                [
                                'pending' => 'status-pending',
                                'rejected' => 'status-rejected',
                                'approved' => 'status-unpaid',
                                'shipped' => 'status-shipped',
                                'delivered' => 'status-paid',
                                'cancelled' => 'status-cancelled',
                                'refunded' => 'status-refunded',
                                'approved' => 'status-paid',

                                ][$order->status] ?? 'status-unfulfilled';
                                @endphp
                                <div class="badge order-status-span {{ $statusClass }}">
                                    {{ ucfirst($order->status) }}</div>
                            </td>
                            <td>
                                @if ($order->status !== 'rejected')
                                <div class="reminder-status" data-order-id="{{ $order->id }}">
                                    @if ($order->hasActiveReminder())
                                    @php
                                    $reminder = $order->reminder;
                                    $remainingTime = $reminder->getRemainingTime();
                                    $progressPercentage = $reminder->getTimeElapsedPercentage();
                                    $progressClass =
                                    $progressPercentage >= 75
                                    ? 'danger'
                                    : ($progressPercentage >= 50
                                    ? 'warning'
                                    : 'success');
                                    @endphp

                                    @if ($remainingTime)
                                    <div class="reminder-mini">
                                        <div class="d-flex align-items-center">
                                            <i class="bx bx-alarm text-{{ $progressClass }} me-1"></i>
                                            <small class="fw-bold">
                                                {{ $remainingTime->days }}d {{ $remainingTime->h }}h
                                            </small>
                                        </div>
                                        <div class="mt-1 progress" style="height: 6px;">
                                            <div class="progress-bar bg-{{ $progressClass }}"
                                                style="width: {{ $progressPercentage }}%"></div>
                                        </div>
                                        <small class="text-muted">{{ round($progressPercentage) }}% elapsed</small>
                                    </div>
                                    @else
                                    <span class="badge bg-danger">
                                        <i class="bx bx-time"></i> Expired
                                    </span>
                                    @endif
                                    @else
                                    <span class="badge bg-secondary" title="No active reminder set">
                                        <i class="bx bx-alarm-off"></i> Not Set
                                    </span>
                                    @endif
                                </div>
                                @else
                                <span class="text-muted">—</span>
                                @endif
                            </td>

                              <td>
                                <a class="consultation-cta-btn"
                                    href="{{ route('doctor.chat.index', ['order_id' => $order->id, 'user_id' => $order->user_id]) }}">
                                    <i class="bx bx-chat"></i> Chat
                                </a>
                            </td>

                            <td>
                                <div>
                                    <button class="btn btn-sm dropdown-toggle view-btn" type="button"
                                        data-bs-toggle="dropdown">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('doctor.orders.show', $order->id) }}">
                                                <i class="bx bx-show"></i> View Details
                                            </a>
                                        </li>
                                        @if ($order->hasActiveReminder())
                                        <li class="d-none">
                                            <a class="dropdown-item text-warning update-reminder" href="#"
                                                data-order-id="{{ $order->id }}">
                                                <i class="bx bx-edit"></i> Update Reminder
                                            </a>
                                        </li>
                                        <li class="d-none">
                                            <a class="dropdown-item text-danger cancel-reminder" href="#"
                                                data-order-id="{{ $order->id }}">
                                                <i class="bx bx-x"></i> Cancel Reminder
                                            </a>
                                        </li>
                                        @else
                                        <li class="d-none">
                                            <a class="dropdown-item text-success set-reminder" href="#"
                                                data-order-id="{{ $order->id }}">
                                                <i class="bx bx-alarm"></i> Set Reminder
                                            </a>
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center">No orders found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                @else
                <div class="py-4 text-center">
                    <i class="bx bx-package" style="font-size: 48px; color: #ccc;"></i>
                    <h5 class="mt-3 text-muted">No Orders Found</h5>
                    <p class="text-muted">There are no orders to display at the moment.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Reminder Modal -->
<div class="modal fade" id="quickReminderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bx bx-alarm text-primary"></i> Set Reminder
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="quickReminderForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="quick_reminder_days" class="form-label">Reminder Duration</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="quick_reminder_days" min="1" max="365"
                                value="7" required>
                            <span class="input-group-text">days</span>
                        </div>
                    </div>

                    <!-- Quick preset buttons -->
                    <div class="mb-3">
                        <label class="form-label">Quick Presets:</label>
                        <div class="btn-group w-100" role="group">
                            <button type="button" class="btn btn-outline-secondary preset-btn" data-days="3">3
                                Days</button>
                            <button type="button" class="btn btn-outline-secondary preset-btn" data-days="7">1
                                Week</button>
                            <button type="button" class="btn btn-outline-secondary preset-btn" data-days="14">2
                                Weeks</button>
                            <button type="button" class="btn btn-outline-secondary preset-btn" data-days="30">1
                                Month</button>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <small>
                            <i class="bx bx-info-circle"></i>
                            Patient will receive automatic emails at 25%, 50%, 75%, and 100% of this duration.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-check"></i> Set Reminder
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Loading Spinner -->
<div id="loadingSpinner" class="d-none">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
            console.log('Document ready - initializing scripts');

            let currentOrderId = null;

            // Initialize CSRF token for all AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Prescribe Order Button Handler
            $(document).on('click', '.prescribe-order-btn', function(e) {
                e.preventDefault();

                const button = $(this);
                const orderId = button.data('order-id');
                const doctorId = {{ auth('doctor')->id() }};

                console.log(`Prescribing order ${orderId} for doctor ${doctorId}`);

                // Show loading state
                const originalHtml = button.html();
                button.html('<i class="bx bx-loader bx-spin"></i> Prescribing...').prop('disabled', true);

                // Make AJAX request to prescribe order
                $.ajax({
                    url: `/doctor/orders/${orderId}/prescribe`,
                    method: 'POST',
                    data: {
                        doctor_id: doctorId,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            // Update the prescribe cell with success state
                            updatePrescribeCell(orderId, response.doctor_name);
                            showToast('success', response.message ||
                                'Order prescribed successfully!');
                        } else {
                            showToast('error', response.message || 'Failed to prescribe order');
                            button.html(originalHtml).prop('disabled', false);
                        }
                    },
                    error: function(xhr) {
                        console.error('Error prescribing order:', xhr);
                        let errorMessage = 'Failed to prescribe order';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 422) {
                            errorMessage =
                                'This order has already been prescribed by another doctor';
                        } else if (xhr.status === 404) {
                            errorMessage = 'Order not found';
                        }

                        showToast('error', errorMessage);
                        button.html(originalHtml).prop('disabled', false);
                    }
                });
            });

            // Function to update prescribe cell after successful prescription
            function updatePrescribeCell(orderId, doctorName) {
                const cell = $(`#prescribe-cell-${orderId}`);
                cell.html(`
            <div class="d-flex flex-column">
                <button class="btn btn-success btn-sm" disabled>
                    <i class="bx bx-check"></i> Prescribed
                </button>
                <small class="mt-1 text-muted">
                    by ${doctorName}
                </small>
            </div>
        `);
            }



            function setQuickReminder() {
                const days = $('#quick_reminder_days').val();
                const submitBtn = $('#quickReminderForm button[type="submit"]');
                const originalText = submitBtn.html();

                submitBtn.html('<i class="bx bx-loader bx-spin"></i> Setting...').prop('disabled', true);

                $.ajax({
                    url: `/doctor/orders/${currentOrderId}/reminder`,
                    method: 'POST',
                    data: {
                        reminder_days: days,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $('#quickReminderModal').modal('hide');
                        showToast('success', response.message);
                        updateSingleReminderStatus(currentOrderId);

                        // Reset form
                        $('#quick_reminder_days').val('7');
                        $('.preset-btn').removeClass('active');
                        $('.modal-title').html('<i class="bx bx-alarm text-primary"></i> Set Reminder');
                    },
                    error: function(xhr) {
                        const errorMsg = xhr.responseJSON?.message || 'Error setting reminder';
                        showToast('error', errorMsg);
                    },
                    complete: function() {
                        submitBtn.html(originalText).prop('disabled', false);
                    }
                });
            }

            function cancelReminder(orderId) {
                $.ajax({
                    url: `/doctor/orders/${orderId}/reminder`,
                    method: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        showToast('success', response.message);
                        updateSingleReminderStatus(orderId);
                    },
                    error: function(xhr) {
                        const errorMsg = xhr.responseJSON?.message || 'Error cancelling reminder';
                        showToast('error', errorMsg);
                    }
                });
            }

            function updateReminderStatuses() {
                $('.reminder-status[data-order-id]').each(function() {
                    const orderId = $(this).data('order-id');
                    updateSingleReminderStatus(orderId);
                });
            }

            function updateSingleReminderStatus(orderId) {
                const statusElement = $(`.reminder-status[data-order-id="${orderId}"]`);

                $.get(`/doctor/orders/${orderId}/reminder`)
                    .done(function(data) {
                        if (data.hasReminder && data.remaining_time) {
                            const progressClass = data.progress_percentage >= 75 ? 'danger' :
                                data.progress_percentage >= 50 ? 'warning' : 'success';

                            statusElement.html(`
                        <div class="reminder-mini">
                            <div class="d-flex align-items-center">
                                <i class="bx bx-alarm text-${progressClass} me-1"></i>
                                <small class="fw-bold">
                                    ${data.remaining_time.days}d ${data.remaining_time.hours}h
                                </small>
                            </div>
                            <div class="mt-1 progress" style="height: 4px;">
                                <div class="progress-bar bg-${progressClass}" style="width: ${data.progress_percentage}%"></div>
                            </div>
                            <small class="text-muted">${Math.round(data.progress_percentage)}% elapsed</small>
                        </div>
                    `);
                        } else if (data.hasReminder && !data.remaining_time) {
                            statusElement.html(`
                        <span class="badge bg-danger">
                            <i class="bx bx-time"></i> Expired
                        </span>
                    `);
                        } else {
                            statusElement.html(`
                        <button class="btn btn-sm btn-outline-primary quick-reminder-btn"
                                data-order-id="${orderId}" title="Set Reminder">
                            <i class="bx bx-alarm"></i> Set
                        </button>
                    `);
                        }
                    })
                    .fail(function() {
                        statusElement.html('<span class="text-muted">Error</span>');
                    });
            }

            function showToast(type, message) {
                const toastClass = type === 'success' ? 'bg-success' : 'bg-danger';
                const icon = type === 'success' ? 'bx-check-circle' : 'bx-error-circle';

                // Create toast element with better positioning and styling
                const toast = $(`
            <div class="toast align-items-center text-white ${toastClass} border-0 shadow-lg" role="alert" style="min-width: 300px;">
                <div class="d-flex">
                    <div class="py-3 toast-body">
                        <i class="bx ${icon} me-2 fs-5"></i>
                        <span class="fw-medium">${message}</span>
                    </div>
                    <button type="button" class="m-auto btn-close btn-close-white me-2" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `);

                // Create toast container if it doesn't exist with better positioning
                if (!$('#toast-container').length) {
                    $('body').append(`
                <div id="toast-container"
                     class="top-0 p-3 toast-container position-fixed end-0"
                     style="z-index: 9999; margin-top: 20px; margin-right: 20px;">
                </div>
            `);
                }

                // Add toast to container
                $('#toast-container').append(toast);

                // Initialize and show toast with better options
                const toastElement = new bootstrap.Toast(toast[0], {
                    delay: 6000, // Show for 6 seconds
                    autohide: true
                });

                toastElement.show();

                // Add slide-in animation
                toast.addClass('animate__animated animate__slideInRight');

                // Remove toast after it's hidden
                toast.on('hidden.bs.toast', function() {
                    $(this).remove();
                    // Remove container if no more toasts
                    if ($('#toast-container .toast').length === 0) {
                        $('#toast-container').remove();
                    }
                });

                // Auto-hide on click anywhere on the toast
                toast.on('click', function() {
                    toastElement.hide();
                });
            }

            // Auto-dismiss success alerts after 5 seconds
            setTimeout(function() {
                $('#success-alert').fadeOut();
            }, 5000);
        });
</script>
@endpush
