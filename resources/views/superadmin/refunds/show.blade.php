@extends('layouts.superadmin')
@section('content')
<div class="page-content">
    <!-- Breadcrumb -->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Refund Details</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.refunds.index') }}">Refunds</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Request #{{ $refundRequest->id }}</li>
                </ol>
            </nav>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Refund Request Details -->
        <div class="col-md-8">
            <div class="card radius-10">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title">Refund Request #{{ $refundRequest->id }}</h5>
                        <span class="badge {{ $refundRequest->status_badge }} fs-6">
                            {{ ucfirst($refundRequest->status) }}
                        </span>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Request Information</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Request Date:</strong></td>
                                    <td>{{ $refundRequest->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Refund Amount:</strong></td>
                                    <td>£{{ number_format($refundRequest->refunded_amount , 2) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Currency:</strong></td>
                                    <td>{{ $refundRequest->currency }}</td>
                                </tr>
                                @if($refundRequest->processed_at)
                                <tr>
                                    <td><strong>Processed Date:</strong></td>
                                    <td>{{ $refundRequest->processed_at->format('M d, Y H:i') }}</td>
                                </tr>
                                @endif
                                @if($refundRequest->refund_transaction_id)
                                <tr>
                                    <td><strong>Refund Transaction ID:</strong></td>
                                    <td><code>{{ $refundRequest->refund_transaction_id }}</code></td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Order Information</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Order Number:</strong></td>
                                    <td>#{{ $refundRequest->order->order_number }}</td>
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
                                    <td><strong>Transaction ID:</strong></td>
                                    <td><code>{{ $refundRequest->transaction_id }}</code></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6>Customer Information</h6>
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <strong>{{ $refundRequest->customer->name }}</strong><br>
                                <span class="text-muted">{{ $refundRequest->customer->email }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6>Refund Reason</h6>
                        <div class="bg-light p-3 rounded">
                            {{ $refundRequest->reason }}
                        </div>
                    </div>

                    @if($refundRequest->admin_notes)
                    <div class="mb-4">
                        <h6>Admin Notes</h6>
                        <div class="bg-light p-3 rounded">
                            {{ $refundRequest->admin_notes }}
                        </div>
                        @if($refundRequest->processedBy)
                        <small class="text-muted">
                            By {{ $refundRequest->processedBy->name }} on {{ $refundRequest->processed_at->format('M d, Y H:i') }}
                        </small>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions Panel -->
        <div class="col-md-4">
            <div class="card radius-10">
                <div class="card-body">
                    <h5 class="card-title">Actions</h5>

                    @if($refundRequest->status === 'pending')
                        <div class="d-grid gap-2">
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#approveModal">
                                <i class="bx bx-check me-1"></i> Approve Request
                            </button>
                            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                <i class="bx bx-x me-1"></i> Reject Request
                            </button>
                        </div>
                    @elseif($refundRequest->status === 'approved')
                        <div class="d-grid">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#processModal">
                                <i class="bx bx-credit-card me-1"></i> Process Refund
                            </button>
                        </div>
                        <div class="alert alert-info mt-3">
                            <small><i class="bx bx-info-circle me-1"></i> This request has been approved the refund request.</small>
                        </div>
                    @elseif($refundRequest->status === 'processed')
                        <div class="alert alert-success">
                            <i class="bx bx-check-circle me-1"></i> Refund has been processed successfully.
                        </div>
                    @elseif($refundRequest->status === 'rejected')
                        <div class="alert alert-danger">
                            <i class="bx bx-x-circle me-1"></i> This refund request has been rejected.
                        </div>
                    @endif

                    <hr>
                    <a href="{{ route('super-admin.refunds.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bx bx-arrow-back me-1"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4 border-0">
            <div class="modal-header bg-success text-white rounded-top-4">
                <h5 class="modal-title">Approve Refund Request</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('super-admin.refunds.approve', $refundRequest) }}" method="POST">
                @csrf
                <div class="modal-body px-5 text-center ">
                    <p class="fs-6">
                        Are you sure you want to approve this refund request for
                        <strong>£{{ number_format($refundRequest->refund_amount, 2) }}</strong>?
                    </p>
                    <div class="mb-4 d-none ">
                        <label for="admin_notes" class="form-label fw-semibold text-center w-100">Admin Notes (Optional)</label>
                        <textarea class="form-control mx-auto" id="admin_notes" name="admin_notes" rows="3"
                                  placeholder="Add any notes about this approval..." style="max-width: 400px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer justify-content-center bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success px-4">Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Refund Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('super-admin.refunds.reject', $refundRequest) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Please provide a reason for rejecting this refund request:</p>
                    <div class="mb-3">
                        <label for="admin_notes" class="form-label">Rejection Reason *</label>
                        <textarea class="form-control" id="admin_notes" name="admin_notes" rows="4" placeholder="Explain why this refund request is being rejected..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Process Refund Modal -->
<div class="modal fade" id="processModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-5 border-0">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title">Process Refund via Super Payments</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('super-admin.refunds.process', $refundRequest) }}" method="POST">
                @csrf
                <div class="modal-body px-5 text-center">

                    <div class="alert alert-warning d-flex align-items-center rounded-3 shadow-sm text-start">
                        <i class="bx bx-error-alt me-2 fs-4 text-warning"></i>
                        <div>
                            This will process a refund of
                            <strong>£{{ number_format($refundRequest->refund_amount, 2) }}</strong>
                            through Super Payments API. This action cannot be undone.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="amount" class="form-label fw-semibold">Refund Amount</label>
                        <input type="text" class="form-control mx-auto" style="max-width: 300px;"
                               id="amount" name="amount"
                               placeholder="{{ number_format($refundRequest->refund_amount, 2) }}"
                               value="{{ number_format($refundRequest->refund_amount, 2) }}">
                    </div>

                    <!-- Optional future input field -->
                    <!--
                    <div class="mb-4">
                        <label for="brand_id" class="form-label fw-semibold">Brand ID (Optional)</label>
                        <input type="text" class="form-control mx-auto" style="max-width: 300px;"
                               id="brand_id" name="brand_id"
                               placeholder="Enter brand ID if required">
                    </div>
                    -->

                    <div class="form-check d-flex justify-content-center mb-3">
                        <input class="form-check-input me-2" type="checkbox" id="test_mode" name="test_mode" value="1">
                        <label class="form-check-label" for="test_mode">
                            Test Mode (no real money will be processed)
                        </label>
                    </div>
                </div>

                <div class="modal-footer justify-content-center bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Process Refund</button>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection
