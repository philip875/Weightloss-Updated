@extends('layouts.customer')

@section('customer-content')
<div class="page-content">
    <!-- Breadcrumb -->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">My Refund Requests</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Refund Requests</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="card-title mb-0">
                    <i class="bx bx-money me-2"></i>My Refund Requests
                </h5>
                <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Back to Orders
                </a>
            </div>
            <hr>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bx bx-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bx bx-error-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Request ID</th>
                            <th>Order</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Reason</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($refundRequests && $refundRequests->count() > 0)
                            @foreach ($refundRequests as $refundRequest)
                                <tr>
                                    <td>
                                        <strong>#{{ $refundRequest->id }}</strong>
                                    </td>
                                    <td>
                                        @if($refundRequest->order)
                                            <div>
                                                <strong>#{{ $refundRequest->order->order_number }}</strong><br>
                                                <small class="text-muted">£{{ number_format($refundRequest->order->total, 2) }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong class="text-primary">£{{ number_format($refundRequest->refund_amount, 2) }}</strong>
                                    </td>
                                    <td>
                                        @if ($refundRequest->status == 'pending')
                                            <span class="badge bg-warning">
                                                <i class="bx bx-time me-1"></i>Pending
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
                                    </td>
                                    <td>
                                        <div class="reason-preview">
                                            {{ Str::limit($refundRequest->reason, 50) }}
                                            @if(strlen($refundRequest->reason) > 50)
                                                <a href="javascript:void(0)" class="text-primary show-full-reason"
                                                   data-reason="{{ $refundRequest->reason }}"
                                                   data-bs-toggle="modal"
                                                   data-bs-target="#reasonModal">
                                                    ...more
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            {{ $refundRequest->created_at->format('M d, Y') }}<br>
                                            <small class="text-muted">{{ $refundRequest->created_at->format('H:i A') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('refunds.show', $refundRequest->id) }}"
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="bx bx-show me-1"></i>View Details
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-center">
                                        <i class="bx bx-money" style="font-size: 48px; color: #ccc;"></i>
                                        <h6 class="mt-3 text-muted">No Refund Requests Found</h6>
                                        <p class="text-muted">You haven't submitted any refund requests yet.</p>
                                        <a href="{{ route('customer.orders.index') }}" class="btn btn-primary">
                                            <i class="bx bx-shopping-bag me-1"></i>View Orders
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                @if (isset($refundRequests) && method_exists($refundRequests, 'links') && $refundRequests->hasPages())
                    <div class="mt-4">
                        {{ $refundRequests->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Reason Modal -->
<div class="modal fade" id="reasonModal" tabindex="-1" aria-labelledby="reasonModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reasonModalLabel">
                    <i class="bx bx-edit me-2"></i>Refund Reason
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="bg-light p-3 rounded">
                    <p id="fullReason" class="mb-0"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
    .reason-preview {
        max-width: 200px;
    }

    .badge {
        font-size: 0.85rem;
    }

    .table td {
        vertical-align: middle;
    }

    .show-full-reason {
        cursor: pointer;
        text-decoration: none;
    }

    .show-full-reason:hover {
        text-decoration: underline;
    }
</style>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Show full reason in modal
    $('.show-full-reason').on('click', function() {
        const reason = $(this).data('reason');
        $('#fullReason').text(reason);
    });
});
</script>
@endpush
