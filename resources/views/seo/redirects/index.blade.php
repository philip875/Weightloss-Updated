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
                    <li class="breadcrumb-item active" aria-current="page">Redirects</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <a href="{{ route('seo.redirects.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus"></i> Create Redirect
                </a>

            </div>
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

    <!-- Statistics Cards -->
    <div class="row mb-4 d-none">
        <div class="col-md-2">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-1">{{ $stats['total'] }}</h4>
                            <p class="mb-0">Total Redirects</p>
                        </div>
                        <i class="bx bx-shuffle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-1">{{ $stats['active'] }}</h4>
                            <p class="mb-0">Active</p>
                        </div>
                        <i class="bx bx-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-1">{{ $stats['inactive'] }}</h4>
                            <p class="mb-0">Inactive</p>
                        </div>
                        <i class="bx bx-x-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-1">{{ $stats['manual'] }}</h4>
                            <p class="mb-0">Manual</p>
                        </div>
                        <i class="bx bx-edit fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-1">{{ $stats['automatic'] }}</h4>
                            <p class="mb-0">Automatic</p>
                        </div>
                        <i class="bx bx-cog fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-dark text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-1">{{ number_format($stats['total_hits']) }}</h4>
                            <p class="mb-0">Total Hits</p>
                        </div>
                        <i class="bx bx-trending-up fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4 d-none">
        <div class="card-body">
            <form method="GET" action="{{ route('seo.redirects.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search URLs or notes...">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Type</label>
                        <select class="form-select" name="type">
                            <option value="">All Types</option>
                            <option value="manual" {{ request('type') == 'manual' ? 'selected' : '' }}>Manual</option>
                            <option value="automatic" {{ request('type') == 'automatic' ? 'selected' : '' }}>Automatic</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Status Code</label>
                        <select class="form-select" name="status_code">
                            <option value="">All Codes</option>
                            <option value="301" {{ request('status_code') == '301' ? 'selected' : '' }}>301 - Permanent</option>
                            <option value="302" {{ request('status_code') == '302' ? 'selected' : '' }}>302 - Temporary</option>
                            <option value="303" {{ request('status_code') == '303' ? 'selected' : '' }}>303 - See Other</option>
                            <option value="307" {{ request('status_code') == '307' ? 'selected' : '' }}>307 - Temporary</option>
                            <option value="308" {{ request('status_code') == '308' ? 'selected' : '' }}>308 - Permanent</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-search"></i> Filter
                            </button>
                            <a href="{{ route('seo.redirects.index') }}" class="btn btn-outline-secondary">
                                <i class="bx bx-x"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Redirects</h5>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>From URL</th>
                            <th>To URL</th>
                            <th>Status Code</th>
                            <th>Type</th>
                            <th>Hits</th>
                            <th>Status</th>
                            <th>Last Hit</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($redirects as $redirect)
                        <tr>
                            <td>#{{ $redirect->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $redirect->from_url }}</h6>
                                        @if($redirect->notes)
                                            <p class="mb-0 text-muted small">{{ Str::limit($redirect->notes, 50) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ $redirect->to_url }}" target="_blank" class="text-decoration-none">
                                    {{ $redirect->to_url }}
                                    <i class="bx bx-link-external ms-1"></i>
                                </a>
                            </td>
                            <td>
                                <span class="badge bg-{{ $redirect->status_code == 301 ? 'success' : ($redirect->status_code == 302 ? 'warning' : 'info') }}">
                                    {{ $redirect->status_code }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $redirect->type == 'manual' ? 'primary' : 'secondary' }}">
                                    {{ ucfirst($redirect->type) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-dark">{{ number_format($redirect->hits) }}</span>
                            </td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" class="status-switch" {{ $redirect->status == 'active' ? 'checked' : '' }}
                                           onchange="updateStatus({{ $redirect->id }}, this.checked)">
                                    <span class="slider"></span>
                                </label>
                            </td>
                            <td>
                                @if($redirect->last_hit)
                                    <span class="text-success">{{ $redirect->last_hit->format('M d, Y H:i') }}</span>
                                @else
                                    <span class="text-muted">Never</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted">{{ $redirect->created_at->format('M d, Y') }}</span>
                            </td>
                            <td>
                                <div>
                                    <button class="btn dropdown-toggle custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-custom">
                                         <li><a class="dropdown-item" href="{{ route('seo.redirects.edit', $redirect) }}"><i class="bx bx-edit me-1"></i> Edit</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item" href="{{ $redirect->from_url }}" target="_blank">
                                                <i class="bx bx-link-external me-1"></i> Test Redirect
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('seo.redirects.destroy', $redirect) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this redirect?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="bx bx-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                        @if(count($redirects) == 0)
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="bx bx-shuffle display-4"></i>
                                    <p class="mt-2">No redirects found.</p>
                                    <a href="{{ route('seo.redirects.create') }}" class="btn btn-primary">
                                        <i class="bx bx-plus"></i> Create Your First Redirect
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $redirects->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Bulk Import Modal -->
<div class="modal fade" id="bulkImportModal" tabindex="-1" aria-labelledby="bulkImportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bulkImportModalLabel">Bulk Import Redirects</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('seo.redirects.bulk-import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="file" class="form-label">Choose CSV/Excel File</label>
                        <input type="file" class="form-control" id="file" name="file" accept=".csv,.xlsx,.xls" required>
                        <div class="form-text">
                            Upload a CSV or Excel file with columns: from_url, to_url, status_code, type, status, notes
                        </div>
                    </div>
                    <div class="alert alert-info">
                        <strong>File Format:</strong>
                        <ul class="mb-0">
                            <li>from_url: Source URL to redirect from</li>
                            <li>to_url: Target URL to redirect to</li>
                            <li>status_code: 301, 302, 303, 307, or 308</li>
                            <li>type: manual or automatic</li>
                            <li>status: active or inactive</li>
                            <li>notes: Optional description</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Import Redirects</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Function to update status via AJAX
    function updateStatus(id, status) {
        fetch(`{{ url('/seo/redirects') }}/${id}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                status: status ? 'active' : 'inactive'
            })
        })
        .then(response => {
            if (response.ok) {
                showToast('Status updated successfully!', 'success');
            } else {
                showToast('Error updating status', 'error');
                // Revert checkbox state
                const checkbox = document.querySelector(`input[onchange*="${id}"]`);
                if (checkbox) checkbox.checked = !status;
            }
        })
        .catch(error => {
            showToast('Error updating status', 'error');
            console.error('Error:', error);
            // Revert checkbox state
            const checkbox = document.querySelector(`input[onchange*="${id}"]`);
            if (checkbox) checkbox.checked = !status;
        });
    }

    // Toast notification function
    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(toast);

        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 5000);
    }

    // Auto-dismiss success alerts
    setTimeout(() => {
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            successAlert.remove();
        }
    }, 5000);
</script>
@endsection
