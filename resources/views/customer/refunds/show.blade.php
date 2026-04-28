@extends('layouts.customer')

@section('customer-content')
<div class="page-content">
    <!-- Breadcrumb -->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Refund Request Details</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('refunds.index') }}">Refund Requests</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Request #{{ $refundRequest->id }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="card radius-10">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">
                            <i class="bx bx-money me-2"></i>
                            Refund Request #{{ $refundRequest->id }}
                        </h5>
                        <div class="status-badge">
                            @if ($refundRequest->status == 'pending')
                                <span class="badge bg-warning">
                                    <i class="bx bx-time me-1"></i>Pending Review
                                </span>
                            @elseif($refundRequest->status == 'approved')
                                <span class="badge bg-info">
                                    <i class="bx bx-check me-1"></i>Approved
                                </span>
                            @elseif($refundRequest->status == 'processed')
                                <span class="badge bg-success">
                                    <i class="bx bx-check-circle me-1"></i>Processed
                                </span>
                            @elseif($refundRequest->status == 'rejected')
                                <span class="badge bg-danger">
                                    <i class="bx bx-x me-1"></i>Rejected
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Refund Details -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-primary">
                                <i class="bx bx-info-circle me-2"></i>Request Information
                            </h6>
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <td><strong>Request ID:</strong></td>
                                    <td>#{{ $refundRequest->id }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Refund Amount:</strong></td>
                                    <td class="text-primary"><strong>£{{ number_format($refundRequest->refund_amount, 2) }}</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>Currency:</strong></td>
                                    <td>{{ strtoupper($refundRequest->currency) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge {{ $refundRequest->status_badge }}">
                                            {{ ucfirst($refundRequest->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Submitted:</strong></td>
                                    <td>{{ $refundRequest->created_at->format('M d, Y \a\t H:i A') }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-primary">
                                <i class="bx bx-shopping-bag me-2"></i>Order Information
                            </h6>
                            @if($refundRequest->order)
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td><strong>Order Number:</strong></td>
                                        <td>
                                            <a href="{{ route('orders.view', $refundRequest->order->id) }}" class="text-decoration-none">
                                                #{{ $refundRequest->order->order_number }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Order Total:</strong></td>
                                        <td>£{{ number_format($refundRequest->order->total, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Order Date:</strong></td>
                                        <td>{{ $refundRequest->order->created_at->format('M d, Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Order Status:</strong></td>
                                        <td>
                                            <span class="badge bg-{{ $refundRequest->order->status == 'completed' ? 'success' : 'primary' }}">
                                                {{ ucfirst($refundRequest->order->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            @else
                                <p class="text-muted">Order information not available.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Refund Reason -->
                    <div class="mb-4">
                        <h6 class="text-primary">
                            <i class="bx bx-edit me-2"></i>Refund Reason
                        </h6>
                        <div class="bg-light p-3 rounded">
                            <p class="mb-0">{{ $refundRequest->reason }}</p>
                        </div>
                    </div>

                    <!-- Transaction Details -->
                    @if($refundRequest->transaction_id)
                        <div class="mb-4">
                            <h6 class="text-primary">
                                <i class="bx bx-credit-card me-2"></i>Transaction Details
                            </h6>
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <td><strong>Original Transaction ID:</strong></td>
                                    <td><code>{{ $refundRequest->transaction_id }}</code></td>
                                </tr>
                                @if($refundRequest->refund_transaction_id)
                                    <tr>
                                        <td><strong>Refund Transaction ID:</strong></td>
                                        <td><code>{{ $refundRequest->refund_transaction_id }}</code></td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    @endif

                    <!-- Admin Notes -->
                    @if($refundRequest->admin_notes)
                        <div class="mb-4">
                            <h6 class="text-primary">
                                <i class="bx bx-note me-2"></i>Admin Notes
                            </h6>
                            <div class="alert alert-info">
                                <p class="mb-0">{{ $refundRequest->admin_notes }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Processing Information -->
                    @if($refundRequest->processed_at)
                        <div class="mb-4">
                            <h6 class="text-primary">
                                <i class="bx bx-check-circle me-2"></i>Processing Information
                            </h6>
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <td><strong>Processed At:</strong></td>
                                    <td>{{ $refundRequest->processed_at->format('M d, Y \a\t H:i A') }}</td>
                                </tr>
                                @if($refundRequest->processedBy)
                                    <tr>
                                        <td><strong>Processed By:</strong></td>
                                        <td>{{ $refundRequest->processedBy->name ?? 'System Admin' }}</td>
                                    </tr>
                                @endif
                                @if($refundRequest->refunded_amount && $refundRequest->refunded_amount != $refundRequest->refund_amount)
                                    <tr>
                                        <td><strong>Actual Refunded Amount:</strong></td>
                                        <td class="text-success"><strong>£{{ number_format($refundRequest->refunded_amount, 2) }}</strong></td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card radius-10 mb-3">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bx bx-cog me-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('refunds.index') }}" class="btn btn-outline-primary">
                            <i class="bx bx-arrow-back me-2"></i>Back to Refund Requests
                        </a>

                        @if($refundRequest->order)
                            <a href="{{ route('orders.view', $refundRequest->order->id) }}" class="btn btn-outline-secondary">
                                <i class="bx bx-show me-2"></i>View Original Order
                            </a>
                        @endif

                        @if($refundRequest->status == 'pending')
                            <small class="text-muted mt-2">
                                <i class="bx bx-info-circle me-1"></i>
                                Your refund request is being reviewed. You will be notified of any updates.
                            </small>
                        @elseif($refundRequest->status == 'approved')
                            <small class="text-info mt-2">
                                <i class="bx bx-check me-1"></i>
                                Your refund has been approved and will be processed soon.
                            </small>
                        @elseif($refundRequest->status == 'processed')
                            <small class="text-success mt-2">
                                <i class="bx bx-check-circle me-1"></i>
                                Your refund has been processed. Please allow 3-5 business days for the amount to reflect in your account.
                            </small>
                        @elseif($refundRequest->status == 'rejected')
                            <small class="text-danger mt-2">
                                <i class="bx bx-x me-1"></i>
                                Your refund request has been rejected. Please contact support for more information.
                            </small>
                        @endif
                    </d-flex>
                </div>
            </div>

            <!-- Status Timeline -->
            <div class="card radius-10">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="bx bx-time me-2"></i>Status Timeline
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item {{ $refundRequest->status == 'processed' ? 'completed' : ($refundRequest->status == 'rejected' ? 'rejected' : 'pending') }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6>Request Submitted</h6>
                                <small class="text-muted">{{ $refundRequest->created_at->format('M d, Y H:i A') }}</small>
                            </div>
                        </div>

                        <div class="timeline-item {{ in_array($refundRequest->status, ['approved', 'processed']) ? 'completed' : ($refundRequest->status == 'rejected' ? 'rejected' : 'pending') }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6>Under Review</h6>
                                <small class="text-muted">
                                    @if(in_array($refundRequest->status, ['approved', 'processed', 'rejected']))
                                        Reviewed
                                    @else
                                        Pending review
                                    @endif
                                </small>
                            </div>
                        </div>

                        <div class="timeline-item {{ $refundRequest->status == 'processed' ? 'completed' : ($refundRequest->status == 'rejected' ? 'rejected' : 'pending') }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6>
                                    @if($refundRequest->status == 'processed')
                                        Refund Processed
                                    @elseif($refundRequest->status == 'rejected')
                                        Request Rejected
                                    @else
                                        Processing
                                    @endif
                                </h6>
                                <small class="text-muted">
                                    @if($refundRequest->processed_at)
                                        {{ $refundRequest->processed_at->format('M d, Y H:i A') }}
                                    @else
                                        Awaiting processing
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
        background: #e9ecef;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 30px;
    }

    .timeline-marker {
        position: absolute;
        left: -23px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #e9ecef;
        border: 3px solid #fff;
        box-shadow: 0 0 0 3px #e9ecef;
    }

    .timeline-item.completed .timeline-marker {
        background: #28a745;
        box-shadow: 0 0 0 3px #28a745;
    }

    .timeline-item.rejected .timeline-marker {
        background: #dc3545;
        box-shadow: 0 0 0 3px #dc3545;
    }

    .timeline-item.pending .timeline-marker {
        background: #ffc107;
        box-shadow: 0 0 0 3px #ffc107;
    }

    .timeline-content h6 {
        margin-bottom: 5px;
        font-size: 0.9rem;
    }

    .timeline-item.completed .timeline-content h6 {
        color: #28a745;
    }

    .timeline-item.rejected .timeline-content h6 {
        color: #dc3545;
    }

    .timeline-item.pending .timeline-content h6 {
        color: #6c757d;
    }

    .status-badge .badge {
        font-size: 0.9rem;
        padding: 8px 12px;
    }

    .table-borderless td {
        border: none;
        padding: 0.5rem 0;
    }

    .table-borderless td:first-child {
        width: 40%;
        font-weight: 500;
    }

    code {
        background: #f8f9fa;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 0.85rem;
    }

    .alert {
        border: none;
        border-radius: 8px;
    }

    .bg-light {
        border: 1px solid #e9ecef;
        border-radius: 8px;
    }

    @media (max-width: 768px) {
        .timeline {
            padding-left: 20px;
        }

        .timeline-marker {
            left: -18px;
            width: 10px;
            height: 10px;
        }

        .timeline::before {
            left: 10px;
        }

        .table-borderless td:first-child {
            width: 50%;
        }
    }
</style>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Add any additional JavaScript functionality here
    console.log('Refund request details page loaded');
});
</script>
@endpush
