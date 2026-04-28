@extends('layouts.customer')
@section('customer-content')
    <div class="page-content">
        <!-- Breadcrumb -->
        <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
            <div class="breadcrumb-title pe-3">Prescribe Refund Details</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="p-0 mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('customer.prescribe.orders') }}">Prescribe Orders</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('customer.prescribe.refunds') }}">Refunds</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Refund #{{ $refundRequest->id }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Refund Status Cards -->
        <div class="mb-4 row">
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Refund Status</p>
                                @php
                                    $statusClass = [
                                        'pending'    => 'bg-warning',
                                        'approved'   => 'bg-info',
                                        'processed'  => 'bg-success',
                                        'rejected'   => 'bg-danger',
                                        'cancelled'  => 'bg-secondary',
                                    ][$refundRequest->status] ?? 'bg-secondary';
                                @endphp
                                <h4 class="my-1"><span class="badge {{ $statusClass }}">{{ ucfirst($refundRequest->status) }}</span></h4>
                            </div>
                            <div class="text-primary ms-auto font-35">
                                <i class="bx bx-receipt"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Refund Amount</p>
                                <h4 class="my-1 text-danger">£{{ number_format($refundRequest->refund_amount, 2) }}</h4>
                                <small class="text-muted">{{ $refundRequest->currency ?? 'GBP' }}</small>
                            </div>
                            <div class="text-danger ms-auto font-35">
                                <i class="bx bx-money"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Order Total</p>
                                <h4 class="my-1 text-info">£{{ number_format($refundRequest->order->total, 2) }}</h4>
                                <small class="text-muted">Original order amount</small>
                            </div>
                            <div class="text-info ms-auto font-35">
                                <i class="bx bx-package"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Request Date</p>
                                <h6 class="my-1">{{ $refundRequest->created_at->format('M d, Y') }}</h6>
                                <small class="text-muted">{{ $refundRequest->created_at->format('H:i') }}</small>
                            </div>
                            <div class="text-warning ms-auto font-35">
                                <i class="bx bx-time"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Refund Details -->
            <div class="col-lg-8">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="mb-4 d-flex align-items-center justify-content-between">
                            <h5 class="card-title">Refund Request Details</h5>

                        </div>

                        <!-- Refund Information -->
                        <div class="mb-4 row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold">Refund ID:</td>
                                        <td>#{{ $refundRequest->id }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Order Number:</td>
                                        <td>
                                            <a href="{{ route('customer.prescribe.orders.show', $refundRequest->order->id) }}" class="text-primary">
                                                #{{ $refundRequest->order->order_number }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Request Date:</td>
                                        <td>{{ $refundRequest->created_at->format('M d, Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Status:</td>
                                        <td><span class="badge {{ $statusClass }}">{{ ucfirst($refundRequest->status) }}</span></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold">Refund Amount:</td>
                                        <td class="fs-5 fw-bold text-danger">£{{ number_format($refundRequest->refund_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Currency:</td>
                                        <td>{{ $refundRequest->currency ?? 'GBP' }}</td>
                                    </tr>
                                    @if($refundRequest->transaction_id)
                                        <tr>
                                            <td class="fw-bold">Transaction ID:</td>
                                            <td><code>{{ $refundRequest->transaction_id }}</code></td>
                                        </tr>
                                    @endif
                                    @if($refundRequest->status == 'processed' && $refundRequest->updated_at != $refundRequest->created_at)
                                        <tr>
                                            <td class="fw-bold">Processed Date:</td>
                                            <td>{{ $refundRequest->updated_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>

                        <!-- Refund Reason -->
                        <div class="mb-4">
                            <h6 class="mb-3">Refund Reason</h6>
                            <div class="border alert alert-light">
                                <p class="mb-0">{{ $refundRequest->reason }}</p>
                            </div>
                        </div>

                        <!-- Status Timeline -->
                        <div class="mb-4">
                            <h6 class="mb-3">Status Timeline</h6>
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-warning"></div>
                                    <div class="timeline-content">
                                        <h6 class="timeline-title">Request Submitted</h6>
                                        <p class="timeline-text">Refund request created and submitted for review.</p>
                                        <small class="text-muted">{{ $refundRequest->created_at->format('M d, Y H:i') }}</small>
                                    </div>
                                </div>

                                @if(in_array($refundRequest->status, ['approved', 'processed']))
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-info"></div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Request Approved</h6>
                                            <p class="timeline-text">Your refund request has been reviewed and approved.</p>
                                            <small class="text-muted">{{ $refundRequest->updated_at->format('M d, Y H:i') }}</small>
                                        </div>
                                    </div>
                                @endif

                                @if($refundRequest->status == 'processed')
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-success"></div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Refund Processed</h6>
                                            <p class="timeline-text">Refund has been processed and money will be returned to your original payment method.</p>
                                            <small class="text-muted">{{ $refundRequest->updated_at->format('M d, Y H:i') }}</small>
                                        </div>
                                    </div>
                                @endif

                                @if($refundRequest->status == 'rejected')
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-danger"></div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Request Rejected</h6>
                                            <p class="timeline-text">Your refund request has been reviewed and rejected.</p>
                                            <small class="text-muted">{{ $refundRequest->updated_at->format('M d, Y H:i') }}</small>
                                        </div>
                                    </div>
                                @endif

                                @if($refundRequest->status == 'cancelled')
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-secondary"></div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Request Cancelled</h6>
                                            <p class="timeline-text">Refund request was cancelled.</p>
                                            <small class="text-muted">{{ $refundRequest->updated_at->format('M d, Y H:i') }}</small>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Order Details -->
                <div class="mt-4 card radius-10">
                    <div class="card-body">
                        <h5 class="card-title">Related Order Items</h5>
                        <hr>

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($refundRequest->order->items as $item)
                                        <tr>
                                            <td>{{ $item->product_name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>£{{ number_format($item->price, 2) }}</td>
                                            <td>£{{ number_format($item->price * $item->quantity, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="3" class="text-end">Order Total:</th>
                                        <th>£{{ number_format($refundRequest->order->total, 2) }}</th>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-end">Refund Amount:</th>
                                        <th class="text-danger">-£{{ number_format($refundRequest->refund_amount, 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Prescriber Info -->
                @if($refundRequest->order->doctor)
                    <div class="card radius-10">
                        <div class="card-body">
                            <h6 class="card-title">Prescriber Information</h6>
                            <hr>
                            <div class="mb-3 d-flex align-items-center">
                                <div class="doctor-image me-3">
                                    @if (isset($refundRequest->order->doctor->profilePhoto) && $refundRequest->order->doctor->profilePhoto->filepath)
                                        <img src="{{ Storage::url($refundRequest->order->doctor->profilePhoto->filepath) }}"
                                            alt="{{ $refundRequest->order->doctor->name }}" class="rounded-circle"
                                            width="60" height="60">
                                    @else
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                            style="width: 60px; height: 60px">
                                            <i class="bx bx-user fs-3"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $refundRequest->order->doctor->name }}</h6>
                                    <small class="text-muted">Prescribing Doctor</small>
                                </div>
                            </div>
                            <a href="{{ route('chat.index', ['user' => $refundRequest->order->doctor->id, 'order_id' => $refundRequest->order->id]) }}"
                               class="btn btn-primary w-100">
                                <i class="bx bx-chat me-2"></i>Chat with Prescriber
                            </a>
                        </div>
                    </div>
                @endif


                <!-- Refund Information -->
                <div class="card radius-10">
                    <div class="card-body">
                        <h6 class="card-title">Refund Information</h6>
                        <hr>
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="p-3 text-center rounded bg-light">
                                    <h6 class="mb-1 text-muted">Processing Time</h6>
                                    <p class="mb-0">
                                        @if($refundRequest->status == 'pending')
                                            <span class="text-warning">Under Review</span>
                                        @elseif($refundRequest->status == 'approved')
                                            <span class="text-info">2-3 Business Days</span>
                                        @elseif($refundRequest->status == 'processed')
                                            <span class="text-success">Completed</span>
                                        @elseif($refundRequest->status == 'rejected')
                                            <span class="text-danger">N/A</span>
                                        @else
                                            <span class="text-secondary">N/A</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 text-center rounded bg-light">
                                    <h6 class="mb-1 text-muted">Refund Method</h6>
                                    <p class="mb-0">Original Payment Method</p>
                                </div>
                            </div>
                        </div>

                        @if($refundRequest->status == 'processed')
                            <div class="mt-3 alert alert-success">
                                <i class="bx bx-check-circle me-2"></i>
                                <strong>Refund Processed!</strong><br>
                                The refund has been processed and will appear in your account within 2-3 business days.
                            </div>
                        @elseif($refundRequest->status == 'pending')
                            <div class="mt-3 alert alert-warning">
                                <i class="bx bx-time me-2"></i>
                                <strong>Under Review</strong><br>
                                Your refund request is being reviewed. We'll notify you once there's an update.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cancel Refund Modal -->
    <div class="modal fade" id="cancelRefundModal" tabindex="-1" aria-labelledby="cancelRefundModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="border-0 shadow-lg modal-content rounded-4">
                <div class="text-white modal-header bg-danger rounded-top-4">
                    <h5 class="modal-title" id="cancelRefundModalLabel">Cancel Refund Request</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="cancelRefundForm">
                    <div class="px-4 text-center modal-body">
                        <div class="mb-3">
                            <i class="bx bx-error-circle text-warning" style="font-size: 48px;"></i>
                        </div>

                        <h6 class="mb-3">Are you sure you want to cancel this refund request?</h6>

                        <div class="mb-3">
                            <p class="mb-1 text-muted">Refund Amount:</p>
                            <h5 class="text-danger">£{{ number_format($refundRequest->refund_amount, 2) }}</h5>
                        </div>

                        <p class="text-muted small">
                            Once cancelled, you'll need to submit a new refund request if you change your mind.
                        </p>

                        <!-- Success/Error Messages -->
                        <div id="cancel_refund_message" class="mt-2 small fw-semibold"></div>
                    </div>
                    <div class="modal-footer justify-content-center bg-light rounded-bottom-4">
                        <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Keep Request</button>
                        <button type="submit" class="px-4 btn btn-danger" id="cancelRefundBtn">
                            <span id="cancelBtnText">Yes, Cancel Request</span>
                            <span id="cancelBtnSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #dee2e6;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }

        .timeline-marker {
            position: absolute;
            left: -22px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 3px solid #fff;
            box-shadow: 0 0 0 3px #dee2e6;
        }

        .timeline-content {
            padding: 10px 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 3px solid #dee2e6;
        }

        .timeline-title {
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: 600;
        }

        .timeline-text {
            margin-bottom: 5px;
            font-size: 13px;
            color: #6c757d;
        }

        @media print {
            .breadcrumb, .dropdown, .btn, .modal {
                display: none !important;
            }
        }
    </style>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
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

            // Handle cancel refund button click
            $(document).on('click', '.cancel-refund', function(e) {
                e.preventDefault();

                const refundId = $(this).data('refund-id');

                // Reset form
                $('#cancelRefundForm')[0].reset();
                $('#cancel_refund_message').removeClass('text-success text-danger').text('');

                // Set form data
                $('#cancelRefundForm').attr('data-refund-id', refundId);

                // Show modal
                $('#cancelRefundModal').modal('show');
            });

            // Handle cancel refund form submission
            $('#cancelRefundForm').on('submit', function(e) {
                e.preventDefault();

                const refundId = $(this).attr('data-refund-id');

                if (!refundId) {
                    showCancelMessage('Refund ID is missing.', 'danger');
                    return;
                }

                // Show loading state
                const submitBtn = $('#cancelRefundBtn');
                const submitBtnText = $('#cancelBtnText');
                const submitBtnSpinner = $('#cancelBtnSpinner');

                submitBtn.prop('disabled', true);
                submitBtnText.addClass('d-none');
                submitBtnSpinner.removeClass('d-none');

                // Clear previous messages
                $('#cancel_refund_message').removeClass('text-success text-danger').text('');

                // Submit cancellation request
                fetch(`/refunds/${refundId}/cancel`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showCancelMessage(data.message || 'Refund request cancelled successfully!', 'success');

                        // Hide modal after short delay and redirect
                        setTimeout(() => {
                            $('#cancelRefundModal').modal('hide');
                            showAlert(data.message || 'Refund request has been cancelled successfully.', 'success');
                            // Redirect to refunds list
                            setTimeout(() => {
                                window.location.href = '{{ route("customer.prescribe.refunds") }}';
                            }, 1000);
                        }, 1500);

                    } else {
                        showCancelMessage(data.error || data.message || 'Something went wrong. Please try again.', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Cancel refund error:', error);
                    showCancelMessage('An error occurred while processing your request. Please try again.', 'danger');
                })
                .finally(() => {
                    // Reset loading state
                    submitBtn.prop('disabled', false);
                    submitBtnText.removeClass('d-none');
                    submitBtnSpinner.addClass('d-none');
                });
            });

            // Helper function to show messages in cancel modal
            function showCancelMessage(message, type) {
                const messageEl = $('#cancel_refund_message');
                messageEl.removeClass('text-success text-danger')
                        .addClass(`text-${type}`)
                        .text(message);
            }

            // Clean up modal on hide
            $('#cancelRefundModal').on('hidden.bs.modal', function() {
                $('#cancelRefundForm')[0].reset();
                $('#cancel_refund_message').removeClass('text-success text-danger').text('');
                $('#cancelRefundForm').removeAttr('data-refund-id');
            });
        });
    </script>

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
    </style>
@endpush
