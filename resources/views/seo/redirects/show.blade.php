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
                    <li class="breadcrumb-item"><a href="{{ route('seo.redirects.index') }}">Redirects</a></li>
                    <li class="breadcrumb-item active" aria-current="page">View Redirect</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <a href="{{ route('seo.redirects.edit', $redirect) }}" class="btn btn-primary">
                    <i class="bx bx-edit"></i> Edit
                </a>
                <a href="{{ $redirect->from_url }}" target="_blank" class="btn btn-outline-success">
                    <i class="bx bx-link-external"></i> Test Redirect
                </a>
                <a href="{{ route('seo.redirects.index') }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back"></i> Back to Redirects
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

    <!-- Main Redirect Details -->
    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Redirect Details #{{ $redirect->id }}</h5>
                <div class="d-flex gap-2">
                    <span class="badge bg-{{ $redirect->status == 'active' ? 'success' : 'secondary' }} fs-6">
                        {{ ucfirst($redirect->status) }}
                    </span>
                    <span class="badge bg-{{ $redirect->type == 'manual' ? 'primary' : 'info' }} fs-6">
                        {{ ucfirst($redirect->type) }}
                    </span>
                    <span class="badge bg-{{ $redirect->status_code == 301 ? 'success' : ($redirect->status_code == 302 ? 'warning' : 'info') }} fs-6">
                        {{ $redirect->status_code }}
                    </span>
                </div>
            </div>
            <hr>

            <div class="row">
                <div class="col-md-6">
                    <h6>From URL</h6>
                    <div class="p-3 bg-light rounded mb-3">
                        <code class="fs-6">{{ $redirect->from_url }}</code>
                        <a href="{{ $redirect->from_url }}" target="_blank" class="ms-2">
                            <i class="bx bx-link-external"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <h6>To URL</h6>
                    <div class="p-3 bg-light rounded mb-3">
                        <code class="fs-6">{{ $redirect->to_url }}</code>
                        <a href="{{ $redirect->to_url }}" target="_blank" class="ms-2">
                            <i class="bx bx-link-external"></i>
                        </a>
                    </div>
                </div>
            </div>

            @if($redirect->notes)
            <div class="mb-3">
                <h6>Notes</h6>
                <div class="p-3 bg-light rounded">
                    {{ $redirect->notes }}
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-1">{{ number_format($redirect->hits) }}</h4>
                            <p class="mb-0">Total Hits</p>
                        </div>
                        <i class="bx bx-trending-up fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="mb-1">{{ $redirect->status_code }}</h6>
                            <p class="mb-0">Status Code</p>
                        </div>
                        <i class="bx bx-transfer fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="mb-1">{{ $redirect->created_at->format('M d, Y') }}</h6>
                            <p class="mb-0">Created</p>
                        </div>
                        <i class="bx bx-calendar fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="mb-1">
                                @if($redirect->last_hit)
                                    {{ $redirect->last_hit->format('M d, Y') }}
                                @else
                                    Never
                                @endif
                            </h6>
                            <p class="mb-0">Last Hit</p>
                        </div>
                        <i class="bx bx-time fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Information -->
    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Detailed Information</h5>
            <hr>

            <div class="table-responsive">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td class="fw-bold" width="200">ID:</td>
                            <td>#{{ $redirect->id }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">From URL:</td>
                            <td>
                                <code>{{ $redirect->from_url }}</code>
                                <a href="{{ $redirect->from_url }}" target="_blank" class="ms-2">
                                    <i class="bx bx-link-external"></i> Test
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">To URL:</td>
                            <td>
                                <code>{{ $redirect->to_url }}</code>
                                <a href="{{ $redirect->to_url }}" target="_blank" class="ms-2">
                                    <i class="bx bx-link-external"></i> Visit
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Status Code:</td>
                            <td>
                                <span class="badge bg-{{ $redirect->status_code == 301 ? 'success' : ($redirect->status_code == 302 ? 'warning' : 'info') }}">
                                    {{ $redirect->status_code }}
                                </span>
                                @if($redirect->status_code == 301)
                                    <small class="text-muted ms-2">Permanent Redirect</small>
                                @elseif($redirect->status_code == 302)
                                    <small class="text-muted ms-2">Temporary Redirect</small>
                                @elseif($redirect->status_code == 303)
                                    <small class="text-muted ms-2">See Other</small>
                                @elseif($redirect->status_code == 307)
                                    <small class="text-muted ms-2">Temporary Redirect (Preserves Method)</small>
                                @elseif($redirect->status_code == 308)
                                    <small class="text-muted ms-2">Permanent Redirect (Preserves Method)</small>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Type:</td>
                            <td>
                                <span class="badge bg-{{ $redirect->type == 'manual' ? 'primary' : 'secondary' }}">
                                    {{ ucfirst($redirect->type) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Status:</td>
                            <td>
                                <span class="badge bg-{{ $redirect->status == 'active' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($redirect->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Total Hits:</td>
                            <td>
                                <span class="badge bg-dark">{{ number_format($redirect->hits) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Created By:</td>
                            <td>
                                @if($redirect->creator)
                                    {{ $redirect->creator->name ?? 'N/A' }}
                                @else
                                    <span class="text-muted">Unknown</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Created:</td>
                            <td>{{ $redirect->created_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Last Updated:</td>
                            <td>{{ $redirect->updated_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Last Hit:</td>
                            <td>
                                @if($redirect->last_hit)
                                    {{ $redirect->last_hit->format('M d, Y H:i:s') }}
                                    <small class="text-muted">({{ $redirect->last_hit->diffForHumans() }})</small>
                                @else
                                    <span class="text-muted">Never accessed</span>
                                @endif
                            </td>
                        </tr>
                        @if($redirect->notes)
                        <tr>
                            <td class="fw-bold">Notes:</td>
                            <td>{{ $redirect->notes }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="card radius-10 mt-4">
        <div class="card-body">
            <h6 class="card-title">Actions</h6>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('seo.redirects.edit', $redirect) }}" class="btn btn-primary">
                    <i class="bx bx-edit"></i> Edit Redirect
                </a>
                <a href="{{ $redirect->from_url }}" target="_blank" class="btn btn-success">
                    <i class="bx bx-link-external"></i> Test Redirect
                </a>
                <button type="button" class="btn btn-info" onclick="copyToClipboard('{{ $redirect->from_url }}')">
                    <i class="bx bx-copy"></i> Copy From URL
                </button>
                <button type="button" class="btn btn-info" onclick="copyToClipboard('{{ $redirect->to_url }}')">
                    <i class="bx bx-copy"></i> Copy To URL
                </button>
                <button type="button" class="btn btn-warning" onclick="toggleStatus({{ $redirect->id }}, '{{ $redirect->status }}')">
                    <i class="bx bx-power-off"></i>
                    {{ $redirect->status == 'active' ? 'Deactivate' : 'Activate' }}
                </button>
                <form method="POST" action="{{ route('seo.redirects.destroy', $redirect) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this redirect?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bx bx-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- SEO Tips -->
    <div class="card radius-10 mt-4">
        <div class="card-body">
            <h6 class="card-title">SEO Best Practices</h6>
            <div class="row">
                <div class="col-md-6">
                    <h6>Status Code Guidelines:</h6>
                    <ul class="small">
                        <li><strong>301:</strong> Use for permanent moves - passes link equity</li>
                        <li><strong>302:</strong> Use for temporary moves - doesn't pass link equity</li>
                        <li><strong>307/308:</strong> Use when you need to preserve HTTP method</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>Redirect Tips:</h6>
                    <ul class="small">
                        <li>Avoid redirect chains (A→B→C)</li>
                        <li>Update internal links instead of relying on redirects</li>
                        <li>Monitor redirect performance regularly</li>
                        <li>Use 301 redirects for SEO value transfer</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Copy to clipboard function
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            showToast('Copied to clipboard: ' + text, 'success');
        }, function(err) {
            showToast('Failed to copy to clipboard', 'error');
        });
    }

    // Toggle status function
    function toggleStatus(id, currentStatus) {
        const newStatus = currentStatus === 'active' ? 'inactive' : 'active';

        fetch(`{{ url('/seo/redirects') }}/${id}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                status: newStatus
            })
        })
        .then(response => {
            if (response.ok) {
                showToast('Status updated successfully!', 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast('Error updating status', 'error');
            }
        })
        .catch(error => {
            showToast('Error updating status', 'error');
            console.error('Error:', error);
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
        }, 4000);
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
