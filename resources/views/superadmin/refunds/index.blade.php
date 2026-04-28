@extends('layouts.superadmin')
@section('content')
<div class="page-content">
    <!-- Breadcrumb -->
    <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
        <div class="breadcrumb-title pe-3">Refund Management</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="p-0 mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Refund Requests</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-body">
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title">Refund Requests</h5>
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

            <!-- Filters -->
            <div class="mb-3 row d-none">
                <div class="col-md-4">
                    <form method="GET" action="{{ route('super-admin.refunds.index') }}">
                        <div class="input-group">
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>Processed</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="submit">Filter</button>
                        </div>
                    </form>
                </div>
                <div class="col-md-4">
                    <form method="GET" action="{{ route('super-admin.refunds.index') }}">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search by order or customer...">
                            <button class="btn btn-outline-secondary" type="submit">Search</button>
                        </div>
                    </form>
                </div>
            </div>

            <div >
                <table class="table mb-0 align-middle" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th>Request ID</th>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Requested Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($refundRequests as $refundRequest)
                            <tr>
                                <td>#{{ $refundRequest->id }}</td>
                                <td>
                                    <div>
                                        <strong>#{{ $refundRequest->order->order_number }}</strong><br>
                                        <small class="text-muted">£{{ number_format($refundRequest->order->total, 2) }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $refundRequest->customer->name }}</strong><br>
                                        <small class="text-muted">{{ $refundRequest->customer->email }}</small>
                                    </div>
                                </td>
                                <td>£{{ number_format($refundRequest->refunded_amount , 2) }}</td>
                                <td>
                                    <span class="badge {{ $refundRequest->status_badge }}">
                                        {{ ucfirst($refundRequest->status) }}
                                    </span>
                                </td>
                                <td>{{ $refundRequest->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('super-admin.refunds.show', $refundRequest->id) }}">
                                                    <i class="bx bx-show me-1"></i> View Details
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center">No refund requests found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveModalLabel">Approve Refund Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="approveForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Are you sure you want to approve this refund request?</p>
                    <div class="mb-3">
                        <label for="approve_notes" class="form-label d-none">Super Admin Notes (Optional)</label>
                        <textarea class="form-control d-none" id="approve_notes" name="admin_notes" rows="3"
                                  placeholder="Add any notes about this approval..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Reject Refund Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Please provide a reason for rejecting this refund request:</p>
                    <div class="mb-3">
                        <label for="reject_notes" class="form-label">Rejection Reason *</label>
                        <textarea class="form-control" id="reject_notes" name="admin_notes" rows="4"
                                  placeholder="Explain why this refund request is being rejected..." required></textarea>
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
<div class="modal fade" id="processModal" tabindex="-1" aria-labelledby="processModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="processModalLabel">Process Refund via Super Payments</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="processForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bx bx-info-circle me-2"></i>
                        This will process the refund through Super Payments API and cannot be undone.
                    </div>

                    <div class="mb-3">
                        <label for="brand_id" class="form-label">Brand ID (Optional)</label>
                        <input type="text" class="form-control" id="brand_id" name="brand_id"
                               placeholder="Enter brand ID if required">
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="test_mode" name="test_mode" value="1">
                        <label class="form-check-label" for="test_mode">
                            Test Mode (for testing only)
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Process Refund</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        let currentRequestId = null;

        // Approve button handler
        $('.approve-btn').on('click', function() {
            currentRequestId = $(this).data('id');
            $('#approveForm').attr('action', `/super-admin/refunds/${currentRequestId}/approve`);
            $('#approveModal').modal('show');
        });

        // Reject button handler
        $('.reject-btn').on('click', function() {
            currentRequestId = $(this).data('id');
            $('#rejectForm').attr('action', `/super-admin/refunds/${currentRequestId}/reject`);
            $('#rejectModal').modal('show');
        });

        // Process button handler
        $('.process-btn').on('click', function() {
            currentRequestId = $(this).data('id');
            $('#processForm').attr('action', `/super-admin/refunds/${currentRequestId}/process`);
            $('#processModal').modal('show');
        });

        // Form submissions with loading states
        $('#approveForm, #rejectForm, #processForm').on('submit', function() {
            $(this).find('button[type="submit"]').prop('disabled', true).text('Processing...');
        });
    });
</script>
@endpush
