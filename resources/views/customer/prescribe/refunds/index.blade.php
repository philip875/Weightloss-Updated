@extends('layouts.customer')
@section('customer-content')
    <div class="page-content">
        <!-- Breadcrumb -->
        <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
            <div class="breadcrumb-title pe-3">Prescribe Refunds</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="p-0 mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('customer.prescribe.orders') }}">Prescribe Orders</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Refunds</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="card radius-10">
            <div class="card-body">
                <h5 class="card-title">My Prescribe Order Refunds</h5>
                <hr>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table mb-0 align-middle" id="dataTable">
                        <thead class="table-light">
                            <tr>
                                <th>Refund ID</th>
                                <th>Order ID</th>
                                <th>Date Requested</th>
                                <th>Refund Amount</th>
                                <th>Status</th>
                                <th>Prescriber</th>
                                <th>Reason</th>
                                <th>Transaction ID</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($prescribeRefunds && $prescribeRefunds->count() > 0)
                                @foreach ($prescribeRefunds as $refund)
                                    <tr>
                                        <td>#{{ $refund->id }}</td>
                                        <td>
                                            <a href="{{ route('customer.prescribe.orders.show', $refund->order->id) }}" class="text-primary">
                                                #{{ $refund->order->order_number }}
                                            </a>
                                        </td>
                                        <td>{{ $refund->created_at->format('M d, Y H:i') }}</td>
                                        <td>£{{ number_format($refund->refund_amount, 2) }}</td>
                                        <td>
                                            @php
                                                $statusClass = [
                                                    'pending'    => 'bg-warning',
                                                    'approved'   => 'bg-info',
                                                    'processed'  => 'bg-success',
                                                    'rejected'   => 'bg-danger',
                                                    'cancelled'  => 'bg-secondary',
                                                ][$refund->status] ?? 'bg-secondary';
                                            @endphp

                                            <span class="badge {{ $statusClass }}">
                                                {{ ucfirst($refund->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($refund->order->doctor)
                                                <div class="d-flex align-items-center">
                                                    <div class="doctor-image">
                                                        @if (isset($refund->order->doctor->profilePhoto) && $refund->order->doctor->profilePhoto->filepath)
                                                            <img src="{{ Storage::url($refund->order->doctor->profilePhoto->filepath) }}"
                                                                alt="{{ $refund->order->doctor->name }}" class="rounded-circle"
                                                                width="30" height="30">
                                                        @else
                                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                                style="width: 30px; height: 30px">
                                                                <i class="bx bx-user"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="ms-2">
                                                        <small class="mb-0">{{ $refund->order->doctor->name }}</small>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="text-truncate" style="max-width: 200px; display: inline-block;"
                                                  title="{{ $refund->reason }}">
                                                {{ Str::limit($refund->reason, 50) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($refund->transaction_id)
                                                <code>{{ $refund->transaction_id }}</code>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="">
                                                <button class="btn dropdown-toggle custom-dropdown-btn" type="button"
                                                        id="dropdownMenuButton{{ $refund->id }}"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $refund->id }}">
                                                    <li class="d-none">
                                                        <a class="dropdown-item" href="{{ route('customer.prescribe.refunds.show', $refund->id) }}">
                                                            <i class="bx bx-show me-2"></i>View Details
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('customer.prescribe.orders.show', $refund->order->id) }}">
                                                            <i class="bx bx-package me-2"></i>View Order
                                                        </a>
                                                    </li>
                                                    @if($refund->status == 'pending')
                                                        <li>
                                                            <hr class="dropdown-divider">
                                                        </li>
                                                        <li class="d-none">
                                                            <button class="dropdown-item text-danger cancel-refund"
                                                                    data-refund-id="{{ $refund->id }}"
                                                                    data-refund-amount="{{ $refund->refund_amount }}">
                                                                <i class="bx bx-x me-2"></i>Cancel Request
                                                            </button>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9" class="py-4 text-center">
                                        <i class="bx bx-receipt" style="font-size: 40px; color: #ccc;"></i>
                                        <h6 class="mt-2 text-muted">No Prescribe Order Refunds Found</h6>
                                        <p class="text-muted">Your prescribe order refund requests will appear here.</p>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                    @if (isset($prescribeRefunds) && method_exists($prescribeRefunds, 'links') && $prescribeRefunds->hasPages())
                        <div class="mt-3">
                            {{ $prescribeRefunds->links() }}
                        </div>
                    @endif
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
                            <h5 class="text-danger">£<span id="cancel-refund-amount">0.00</span></h5>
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

        .text-truncate {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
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
                const refundAmount = parseFloat($(this).data('refund-amount'));

                // Reset form
                $('#cancelRefundForm')[0].reset();
                $('#cancel_refund_message').removeClass('text-success text-danger').text('');

                // Set form data
                $('#cancel-refund-amount').text(refundAmount.toFixed(2));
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

                        // Hide modal after short delay and reload page
                        setTimeout(() => {
                            $('#cancelRefundModal').modal('hide');
                            showAlert(data.message || 'Refund request has been cancelled successfully.', 'success');
                            // Reload the page to show updated status
                            setTimeout(() => {
                                window.location.reload();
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
@endpush
