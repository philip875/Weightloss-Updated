@extends('layouts.doctor')

@section('doctor-content')
<div class="page-content">
    <!-- Breadcrumb -->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">GP Email Logs</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('doctor.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">GP Email Logs</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm">
                                <span class="avatar-title bg-primary rounded-circle fs-3">
                                    <i class="bx bx-envelope"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Emails</p>
                            <h4 class="mb-0">{{ number_format($stats['total']) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm">
                                <span class="avatar-title bg-success rounded-circle fs-3">
                                    <i class="bx bx-check-circle"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Sent Successfully</p>
                            <h4 class="mb-0">{{ number_format($stats['sent']) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm">
                                <span class="avatar-title bg-danger rounded-circle fs-3">
                                    <i class="bx bx-error-circle"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Failed</p>
                            <h4 class="mb-0">{{ number_format($stats['failed']) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm">
                                <span class="avatar-title bg-warning rounded-circle fs-3">
                                    <i class="bx bx-time-five"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Pending</p>
                            <h4 class="mb-0">{{ number_format($stats['pending']) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('doctor.gp-email-logs.index') }}" method="GET">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Search</label>
                                <input type="text" name="search" class="form-control"
                                       placeholder="Patient, GP email, practice..."
                                       value="{{ request('search') }}">
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="">All</option>
                                    <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Date From</label>
                                <input type="date" name="date_from" class="form-control"
                                       value="{{ request('date_from') }}">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Date To</label>
                                <input type="date" name="date_to" class="form-control"
                                       value="{{ request('date_to') }}">
                            </div>

                            <div class="col-md-1">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bx bx-filter"></i>
                                    </button>
                                    <a href="{{ route('doctor.gp-email-logs.index') }}" class="btn btn-secondary">
                                        <i class="bx bx-reset"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Email Logs Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Date/Time</th>
                                    <th>Patient</th>
                                    <th>GP Practice</th>
                                    <th>GP Email</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($emailLogs as $log)
                                    <tr>
                                        <td>
                                            <div class="text-nowrap">
                                                {{ $log->created_at->format('M d, Y') }}<br>
                                                <small class="text-muted">{{ $log->created_at->format('h:i A') }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $log->patient_name }}</strong><br>
                                                <small class="text-muted">{{ $log->patient_email }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            @if($log->gp_practice_name)
                                                <div>
                                                    {{ $log->gp_practice_name }}
                                                    @if($log->gp_practice_code)
                                                        <br><code class="small">{{ $log->gp_practice_code }}</code>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="mailto:{{ $log->recipient_email }}">{{ $log->recipient_email }}</a>
                                        </td>
                                        <td>
                                            @if($log->order)
                                                <a href="{{ route('doctor.orders.show', $log->order_id) }}" class="text-primary">
                                                    #{{ $log->order->order_number }}
                                                </a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($log->status == 'sent')
                                                <span class="badge bg-success">
                                                    <i class="bx bx-check"></i> Sent
                                                </span>
                                                @if($log->sent_at)
                                                    <br><small class="text-muted">{{ $log->sent_at->diffForHumans() }}</small>
                                                @endif
                                            @elseif($log->status == 'failed')
                                                <span class="badge bg-danger">
                                                    <i class="bx bx-x"></i> Failed
                                                </span>
                                                @if($log->retry_count > 0)
                                                    <br><small class="text-muted">Retries: {{ $log->retry_count }}</small>
                                                @endif
                                            @elseif($log->status == 'pending')
                                                <span class="badge bg-warning">
                                                    <i class="bx bx-time"></i> Pending
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($log->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-info view-details"
                                                    data-log-id="{{ $log->id }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#emailDetailModal">
                                                <i class="bx bx-show"></i> Details
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="bx bx-envelope fs-1"></i>
                                                <p class="mt-2">No email logs found</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($emailLogs->hasPages())
                        <div class="mt-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted">
                                    Showing {{ $emailLogs->firstItem() }} to {{ $emailLogs->lastItem() }} of {{ $emailLogs->total() }} entries
                                </div>
                                <div>
                                    {{ $emailLogs->links() }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Email Detail Modal -->
<div class="modal fade" id="emailDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Email Log Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="emailDetailContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // View email details
    $('.view-details').on('click', function() {
        const logId = $(this).data('log-id');
        const modalContent = $('#emailDetailContent');

        // Get the log data from the table row
        const row = $(this).closest('tr');
        const logData = @json($emailLogs->items());
        const log = logData.find(l => l.id == logId);

        if (log) {
            let html = `
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="mb-3"><i class="bx bx-info-circle"></i> Email Information</h6>
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Status:</th>
                                <td>
                                    ${getStatusBadge(log.status)}
                                </td>
                            </tr>
                            <tr>
                                <th>From:</th>
                                <td>${log.from_email || '-'}</td>
                            </tr>
                            <tr>
                                <th>To:</th>
                                <td>${log.recipient_email}</td>
                            </tr>
                            <tr>
                                <th>Subject:</th>
                                <td>${log.subject}</td>
                            </tr>
                            <tr>
                                <th>Created:</th>
                                <td>${formatDate(log.created_at)}</td>
                            </tr>
                            ${log.sent_at ? `<tr><th>Sent:</th><td>${formatDate(log.sent_at)}</td></tr>` : ''}
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="mb-3"><i class="bx bx-user"></i> Patient & GP Information</h6>
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Patient:</th>
                                <td>${log.patient_name}</td>
                            </tr>
                            <tr>
                                <th>Patient Email:</th>
                                <td>${log.patient_email}</td>
                            </tr>
                            <tr>
                                <th>GP Practice:</th>
                                <td>${log.gp_practice_name || '-'}</td>
                            </tr>
                            ${log.gp_practice_code ? `<tr><th>Practice Code:</th><td><code>${log.gp_practice_code}</code></td></tr>` : ''}
                            <tr>
                                <th>Order:</th>
                                <td>${log.order ? '#' + log.order.order_number : '-'}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                ${log.order_items && log.order_items.length > 0 ? `
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6 class="mb-3"><i class="bx bx-package"></i> Order Items</h6>
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${log.order_items.map(item => `
                                        <tr>
                                            <td>${item.product_name}</td>
                                            <td>${item.quantity}</td>
                                            <td>£${parseFloat(item.price).toFixed(2)}</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                ` : ''}

                ${log.status === 'failed' && log.error_message ? `
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6 class="mb-3 text-danger"><i class="bx bx-error"></i> Error Details</h6>
                            <div class="alert alert-danger">
                                ${log.error_message}
                            </div>
                            ${log.retry_count > 0 ? `
                                <p class="text-muted">
                                    Retry attempts: ${log.retry_count}
                                    ${log.last_retry_at ? ` - Last retry: ${formatDate(log.last_retry_at)}` : ''}
                                </p>
                            ` : ''}
                        </div>
                    </div>
                ` : ''}

                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="mb-3"><i class="bx bx-shield"></i> Audit Trail</h6>
                        <table class="table table-sm">
                            <tr>
                                <th width="30%">IP Address:</th>
                                <td>${log.sent_from_ip || '-'}</td>
                            </tr>
                            ${log.message_id ? `<tr><th>Message ID:</th><td><code class="small">${log.message_id}</code></td></tr>` : ''}
                        </table>
                    </div>
                </div>
            `;

            modalContent.html(html);
        }
    });

    function getStatusBadge(status) {
        const badges = {
            'sent': '<span class="badge bg-success"><i class="bx bx-check"></i> Sent</span>',
            'failed': '<span class="badge bg-danger"><i class="bx bx-x"></i> Failed</span>',
            'pending': '<span class="badge bg-warning"><i class="bx bx-time"></i> Pending</span>',
            'bounced': '<span class="badge bg-danger"><i class="bx bx-error"></i> Bounced</span>'
        };
        return badges[status] || '<span class="badge bg-secondary">' + status + '</span>';
    }

    function formatDate(dateString) {
        if (!dateString) return '-';
        const date = new Date(dateString);
        return date.toLocaleString('en-GB', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }
});
</script>
@endpush

