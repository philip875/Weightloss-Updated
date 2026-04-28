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
                    <li class="breadcrumb-item active" aria-current="page">Google Merchant Center</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <button type="button" class="btn btn-success" onclick="syncAllProducts()">
                    <i class="bx bx-refresh"></i> Sync All Products
                </button>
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



    <!-- Filters -->
    <div class="card mb-4 d-none">
        <div class="card-body">
            <form method="GET" action="{{ route('seo.merchant.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search products...">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sync Status</label>
                        <select class="form-select" name="sync_status">
                            <option value="">All Status</option>
                            <option value="not_synced" {{ request('sync_status') == 'not_synced' ? 'selected' : '' }}>Not Synced</option>
                            <option value="pending" {{ request('sync_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="synced" {{ request('sync_status') == 'synced' ? 'selected' : '' }}>Synced</option>
                            <option value="error" {{ request('sync_status') == 'error' ? 'selected' : '' }}>Error</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Stock Status</label>
                        <select class="form-select" name="stock_status">
                            <option value="">All Stock</option>
                            <option value="IN" {{ request('stock_status') == 'IN' ? 'selected' : '' }}>In Stock</option>
                            <option value="OUT" {{ request('stock_status') == 'OUT' ? 'selected' : '' }}>Out of Stock</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Product Status</label>
                        <select class="form-select" name="status">
                            <option value="">All Products</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-search"></i> Filter
                            </button>
                            <a href="{{ route('seo.merchant.index') }}" class="btn btn-outline-secondary">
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
            <h5 class="card-title">Products</h5>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle mb-0"  id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th>
                                <input type="checkbox" id="select-all" onchange="toggleSelectAll()">
                            </th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Sync Status</th>
                            <th>Last Synced</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                <input type="checkbox" class="product-checkbox" value="{{ $product->id }}" name="product_ids[]">
                            </td>
                        <td>
    <div class="d-flex align-items-center">
        <div class="me-3">
            @php
                $mainImage = $product->getMainImageAttribute();
            @endphp

            @if($mainImage && $mainImage->filepath && file_exists(public_path('storage/' . $mainImage->filepath)))
                <img src="{{ asset('storage/' . $mainImage->filepath) }}"
                     alt="{{ $product->title }}"
                     class="rounded"
                     width="50" height="50"
                     style="object-fit: cover;">
            @else
                <div class="rounded bg-light d-flex align-items-center justify-content-center"
                     style="width: 50px; height: 50px;">
                    <i class="bx bx-image text-muted"></i>
                </div>
            @endif
        </div>

        <div>
            <h6 class="mb-1">{{ Str::limit($product->title, 50) }}</h6>
             @if($product->barcode)
                <p class="mb-0 text-muted small">Barcode: {{ $product->barcode }}</p>
            @endif
        </div>
    </div>
</td>


                            <td>
                                <div>
                                    <strong>{{ $product->formatted_price }}</strong>
                                    @if($product->cut_price)
                                        <br><small class="text-success">Sale: £{{ number_format($product->cut_price, 2) }}</small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $product->stock_status === 'IN' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $product->availability_status }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $product->sync_status_badge_class }}">
                                    {{ ucfirst(str_replace('_', ' ', $product->sync_status)) }}
                                </span>
                                @if($product->googleMerchantProduct && $product->googleMerchantProduct->has_errors)
                                    <br><small class="text-danger">
                                        <i class="bx bx-error-circle"></i> Has Issues
                                    </small>
                                @endif
                                @if($product->googleMerchantProduct && $product->googleMerchantProduct->has_warnings)
                                    <br><small class="text-warning">
                                        <i class="bx bx-warning"></i> Warnings
                                    </small>
                                @endif
                            </td>
                            <td>
                                @if($product->googleMerchantProduct && $product->googleMerchantProduct->last_synced_at)
                                    <span class="text-success">{{ $product->googleMerchantProduct->last_synced_at->format('M d, Y H:i') }}</span>
                                @else
                                    <span class="text-muted">Never</span>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <button class="btn dropdown-toggle custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-custom">
                                        <li><a class="dropdown-item" href="{{ route('seo.merchant.show', $product) }}"><i class="bx bx-show me-1"></i> View Details</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        @if($product->sync_status !== 'synced')
                                        <li>
                                            <button class="dropdown-item sync-product" data-product-id="{{ $product->id }}">
                                                <i class="bx bx-refresh me-1"></i> Sync to Google
                                            </button>
                                        </li>
                                        @endif
                                        @if($product->googleMerchantProduct && $product->googleMerchantProduct->is_synced)
                                        <li>
                                            <button class="dropdown-item delete-from-google" data-product-id="{{ $product->id }}">
                                                <i class="bx bx-trash me-1"></i> Remove from Google
                                            </button>
                                        </li>
                                        @endif
                                        <li>
                                            <a class="dropdown-item" href="{{ url('product/' . $product->slug) }}" target="_blank">
                                                <i class="bx bx-link-external me-1"></i> View Product
                                            </a>
                                        </li>
                                     
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                        @if(count($products) == 0)
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="bx bx-package display-4"></i>
                                    <p class="mt-2">No products found.</p>
                                    <button class="btn btn-primary" onclick="syncAllProducts()">
                                        <i class="bx bx-refresh"></i> Start Syncing Products
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Bulk Actions -->
            @if(count($products) > 0)
            <div class="mt-3 d-none" id="bulk-actions">
                <div class="d-flex gap-2 align-items-center">
                    <span class="text-muted">With selected:</span>
                    <button class="btn btn-sm btn-success" onclick="bulkSync()">
                        <i class="bx bx-refresh"></i> Sync to Google
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="bulkDelete()">
                        <i class="bx bx-trash"></i> Remove from Google
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
    // Toggle select all checkboxes
    function toggleSelectAll() {
        const selectAll = document.getElementById('select-all');
        const checkboxes = document.querySelectorAll('.product-checkbox');
        const bulkActions = document.getElementById('bulk-actions');

        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAll.checked;
        });

        // Show/hide bulk actions
        bulkActions.classList.toggle('d-none', !selectAll.checked);
    }

    // Handle individual checkbox changes
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.product-checkbox');
        const bulkActions = document.getElementById('bulk-actions');
        const selectAll = document.getElementById('select-all');

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const checkedBoxes = document.querySelectorAll('.product-checkbox:checked');

                // Show bulk actions if any checkbox is checked
                bulkActions.classList.toggle('d-none', checkedBoxes.length === 0);

                // Update select all checkbox
                selectAll.checked = checkedBoxes.length === checkboxes.length;
                selectAll.indeterminate = checkedBoxes.length > 0 && checkedBoxes.length < checkboxes.length;
            });
        });
    });

    // Sync single product functionality
    document.querySelectorAll('.sync-product').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            const btn = this;
            const originalHtml = btn.innerHTML;

            btn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i> Syncing...';
            btn.disabled = true;

            fetch(`{{ url('/seo/merchant') }}/${productId}/sync`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Product synced successfully!', 'success');
                    setTimeout(() => location.reload(), 2000);
                } else {
                    showToast('Error: ' + (data.message || 'Sync failed'), 'error');
                }
            })
            .catch(error => {
                showToast('Error syncing product', 'error');
                console.error('Error:', error);
            })
            .finally(() => {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
        });
    });

    // Delete from Google functionality
    document.querySelectorAll('.delete-from-google').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            if (!confirm('Are you sure you want to remove this product from Google Merchant Center?')) {
                return;
            }

            const productId = this.dataset.productId;
            const btn = this;
            const originalHtml = btn.innerHTML;

            btn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i> Removing...';
            btn.disabled = true;

            fetch(`{{ url('/seo/merchant') }}/${productId}/delete-from-google`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Product removed from Google Merchant Center successfully!', 'success');
                    setTimeout(() => location.reload(), 2000);
                } else {
                    showToast('Error: ' + (data.message || 'Remove failed'), 'error');
                }
            })
            .catch(error => {
                showToast('Error removing product', 'error');
                console.error('Error:', error);
            })
            .finally(() => {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
        });
    });

    // Sync all products functionality
    function syncAllProducts() {
        if (!confirm('Are you sure you want to sync all products that need syncing? This may take a while.')) {
            return;
        }

        const btn = event.target;
        const originalHtml = btn.innerHTML;

        btn.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i> Syncing All...';
        btn.disabled = true;

        fetch('{{ route("seo.merchant.sync-all") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 3000);
            } else {
                showToast('Error: ' + (data.message || 'Sync all failed'), 'error');
            }
        })
        .catch(error => {
            showToast('Error during sync all', 'error');
            console.error('Error:', error);
        })
        .finally(() => {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        });
    }

    // Bulk sync selected products
    function bulkSync() {
        const checkedBoxes = document.querySelectorAll('.product-checkbox:checked');
        if (checkedBoxes.length === 0) {
            showToast('Please select products to sync', 'error');
            return;
        }

        if (!confirm(`Are you sure you want to sync ${checkedBoxes.length} selected products?`)) {
            return;
        }

        const productIds = Array.from(checkedBoxes).map(cb => cb.value);

        fetch('{{ route("seo.merchant.bulk-action") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                action: 'sync',
                product_ids: productIds
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 3000);
            } else {
                showToast('Error: ' + (data.message || 'Bulk sync failed'), 'error');
            }
        })
        .catch(error => {
            showToast('Error during bulk sync', 'error');
            console.error('Error:', error);
        });
    }

    // Bulk delete selected products
    function bulkDelete() {
        const checkedBoxes = document.querySelectorAll('.product-checkbox:checked');
        if (checkedBoxes.length === 0) {
            showToast('Please select products to remove', 'error');
            return;
        }

        if (!confirm(`Are you sure you want to remove ${checkedBoxes.length} selected products from Google Merchant Center?`)) {
            return;
        }

        const productIds = Array.from(checkedBoxes).map(cb => cb.value);

        fetch('{{ route("seo.merchant.bulk-action") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                action: 'delete',
                product_ids: productIds
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 3000);
            } else {
                showToast('Error: ' + (data.message || 'Bulk delete failed'), 'error');
            }
        })
        .catch(error => {
            showToast('Error during bulk delete', 'error');
            console.error('Error:', error);
        });
    }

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

    // Auto-dismiss success alerts
    setTimeout(() => {
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            successAlert.remove();
        }
    }, 5000);
</script>
@endsection
