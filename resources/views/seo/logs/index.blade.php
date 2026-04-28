@extends('layouts.seo')
@section('seo-content')
<link rel="stylesheet" href="{{ asset('assets/css/backend/category.css') }}" />

<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">SEO</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('seo.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">404 Error Logs</li>
                </ol>
            </nav>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">404 Error Suggestions</h5>
                <div>
                    <small class="text-muted">Total: {{ $suggestions->total() }} suggestions</small>
                </div>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>URL</th>
                            <th>Referer</th>
                            <th>IP</th>
                            <th>User Agent</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Last Seen</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suggestions as $log)
                        <tr id="suggestion-row-{{ $log->id }}">
                            <td>#{{ $log->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="text-break" title="{{ $log->url }}">
                                        {{ Str::limit($log->url, 50) }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                @if($log->referer)
                                    <span class="text-muted text-break" title="{{ $log->referer }}">
                                        {{ Str::limit($log->referer, 30) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">{{ $log->ip_address }}</small>
                            </td>
                            <td>
                                <small class="text-muted" title="{{ $log->user_agent }}">
                                    {{ Str::limit($log->user_agent, 40) }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-{{ $log->status === 'resolved' ? 'success' : ($log->status === 'ignored' ? 'secondary' : 'warning') }}">
                                    {{ ucfirst($log->status) }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">{{ $log->created_at->format('M d, Y H:i') }}</small>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $log->last_seen_at ? $log->last_seen_at->format('M d, H:i') : $log->created_at->format('M d, H:i') }}
                                </small>
                            </td>
                            <td>
                                <div>
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ $log->url }}" target="_blank">
                                                <i class="bx bx-link-external me-1"></i> Visit URL
                                            </a>
                                        </li>
                                        @if($log->referer)
                                        <li>
                                            <a class="dropdown-item" href="{{ $log->referer }}" target="_blank">
                                                <i class="bx bx-globe me-1"></i> Visit Referer
                                            </a>
                                        </li>
                                        @endif
                                        <li><hr class="dropdown-divider"></li>

                                        <!-- Status Change Options -->
                                        @if($log->status !== 'pending')
                                        <li>
                                            <button class="dropdown-item change-status"
                                                    data-id="{{ $log->id }}"
                                                    data-status="pending">
                                                <i class="bx bx-time me-1"></i> Mark as Pending
                                            </button>
                                        </li>
                                        @endif

                                        @if($log->status !== 'resolved')
                                        <li>
                                            <button class="dropdown-item change-status"
                                                    data-id="{{ $log->id }}"
                                                    data-status="resolved">
                                                <i class="bx bx-check me-1"></i> Mark as Resolved
                                            </button>
                                        </li>
                                        @endif

                                        @if($log->status !== 'ignored')
                                        <li>
                                            <button class="dropdown-item change-status"
                                                    data-id="{{ $log->id }}"
                                                    data-status="ignored">
                                                <i class="bx bx-x me-1"></i> Mark as Ignored
                                            </button>
                                        </li>
                                        @endif

                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button class="dropdown-item text-danger delete-suggestion"
                                                    data-id="{{ $log->id }}">
                                                <i class="bx bx-trash me-1"></i> Delete
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="bx bx-error display-4"></i>
                                    <p class="mt-2">No 404 logs found.</p>
                                    <small>Visit some non-existent pages on your website to generate logs.</small>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide success alerts after 3 seconds
    setTimeout(function() {
        const alert = document.getElementById('success-alert');
        if (alert) {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 150);
        }
    }, 3000);

    // Handle status changes
    document.querySelectorAll('.change-status').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            const suggestionId = this.dataset.id;
            const newStatus = this.dataset.status;
            const statusText = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);

            if (!confirm(`Are you sure you want to mark this suggestion as ${statusText}?`)) {
                return;
            }

            // Create form and submit
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `{{ url('/seo/suggestions') }}/${suggestionId}`;

            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';

            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'PATCH';

            const statusField = document.createElement('input');
            statusField.type = 'hidden';
            statusField.name = 'status';
            statusField.value = newStatus;

            form.appendChild(csrfToken);
            form.appendChild(methodField);
            form.appendChild(statusField);

            document.body.appendChild(form);
            form.submit();
        });
    });

    // Handle delete suggestions
    document.querySelectorAll('.delete-suggestion').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            const suggestionId = this.dataset.id;

            if (!confirm('Are you sure you want to delete this 404 suggestion? This action cannot be undone.')) {
                return;
            }

            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i> Deleting...';
            this.disabled = true;

            // Send delete request
            fetch(`{{ url('/seo/suggestions') }}/${suggestionId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove the row from table
                    const row = document.getElementById(`suggestion-row-${suggestionId}`);
                    if (row) {
                        row.style.transition = 'opacity 0.3s';
                        row.style.opacity = '0';
                        setTimeout(() => {
                            row.remove();
                            showToast('404 suggestion deleted successfully!', 'success');
                        }, 300);
                    }
                } else {
                    showToast('Error: ' + (data.message || 'Delete failed'), 'error');
                    // Restore button
                    this.innerHTML = originalText;
                    this.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error deleting suggestion', 'error');
                // Restore button
                this.innerHTML = originalText;
                this.disabled = false;
            });
        });
    });
});

// Toast notification function
function showToast(message, type) {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        <i class="bx ${type === 'success' ? 'bx-check-circle' : 'bx-error-circle'} me-1"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    document.body.appendChild(toast);

    // Auto dismiss after 5 seconds
    setTimeout(() => {
        if (toast.parentNode) {
            toast.remove();
        }
    }, 5000);
}
</script>
@endsection
