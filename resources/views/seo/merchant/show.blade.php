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
                    <li class="breadcrumb-item"><a href="{{ route('seo.merchant.index') }}">Google Merchant Center</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Product Details</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                @if($product->sync_status !== 'synced')
                <button type="button" class="btn btn-success" onclick="syncProduct({{ $product->id }})">
                    <i class="bx bx-refresh"></i> Sync to Google
                </button>
                @endif
                @if($product->googleMerchantProduct && $product->googleMerchantProduct->is_synced)
                <button type="button" class="btn btn-danger" onclick="deleteFromGoogle({{ $product->id }})">
                    <i class="bx bx-trash"></i> Remove from Google
                </button>
                @endif
                <a href="{{ route('seo.merchant.index') }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back"></i> Back to Products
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

    <!-- Product Overview -->
    <div class="card radius-10 mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Product Overview #{{ $product->id }}</h5>
                <div class="d-flex gap-2">
                    <span class="badge {{ $product->sync_status_badge_class }} fs-6">
                        {{ ucfirst(str_replace('_', ' ', $product->sync_status)) }}
                    </span>
                    <span class="badge {{ $product->stock_status === 'IN' ? 'bg-success' : 'bg-danger' }} fs-6">
                        {{ $product->availability_status }}
                    </span>
                    <span class="badge {{ $product->status === 'active' ? 'bg-primary' : 'bg-secondary' }} fs-6">
                        {{ ucfirst($product->status) }}
                    </span>
                </div>
            </div>
            <hr>

            <div class="row">
                <div class="col-md-3">
                    <div class="text-center">
                        <img src="{{ url('storage/' . $product->main_image) }}" alt="{{ $product->title }}"
                             class="img-fluid rounded" style="max-height: 300px; object-fit: cover;"
                             onerror="this.src='https://via.placeholder.com/300x300?text=No+Image'">
                    </div>
                </div>

                <div class="col-md-9">
                    <h4 class="mb-3">{{ $product->title }}</h4>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Price:</strong> {{ $product->formatted_price }}
                            @if($product->cut_price)
                                <br><strong>Sale Price:</strong> <span class="text-success">£{{ number_format($product->cut_price, 2) }}</span>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <strong>Stock Status:</strong> {{ $product->availability_status }}
                            @if($product->barcode)
                                <br><strong>Barcode:</strong> {{ $product->barcode }}
                            @endif
                        </div>
                    </div>

                    @if($product->desc)
                    <div class="mb-3">
                        <strong>Description:</strong>
                        <p class="mt-2">{{ $product->desc }}</p>
                    </div>
                    @endif


                </div>
            </div>
        </div>
    </div>

    <!-- Google Merchant Center Status -->
    <div class="card radius-10 mb-4">
        <div class="card-body">
            <h5 class="card-title">Google Merchant Center Status</h5>
            <hr>

            @if($product->googleMerchantProduct)
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <td class="fw-bold" width="200">Google Product ID:</td>
                                <td>{{ $product->googleMerchantProduct->google_product_id ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Sync Status:</td>
                                <td>
                                    <span class="badge {{ $product->googleMerchantProduct->status_badge_class }}">
                                        {{ ucfirst($product->googleMerchantProduct->sync_status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Last Synced:</td>
                                <td>
                                    @if($product->googleMerchantProduct->last_synced_at)
                                        {{ $product->googleMerchantProduct->last_synced_at->format('M d, Y H:i:s') }}
                                        <small class="text-muted">({{ $product->googleMerchantProduct->last_synced_at->diffForHumans() }})</small>
                                    @else
                                        <span class="text-muted">Never synced</span>
                                    @endif
                                </td>
                            </tr>
                            @if($product->googleMerchantProduct->google_link)
                            <tr>
                                <td class="fw-bold">Google Product Link:</td>
                                <td>
                                    <a href="{{ $product->googleMerchantProduct->google_link }}" target="_blank">
                                        {{ $product->googleMerchantProduct->google_link }}
                                        <i class="bx bx-link-external ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                            @endif
                            @if($product->googleMerchantProduct->sync_error_message)
                            <tr>
                                <td class="fw-bold">Error Message:</td>
                                <td>
                                    <div class="alert alert-danger">
                                        {{ $product->googleMerchantProduct->sync_error_message }}
                                    </div>
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                @if($product->googleMerchantProduct->google_errors)
                <div class="mt-3">
                    <h6 class="text-danger">Google Merchant Center Errors:</h6>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($product->googleMerchantProduct->google_errors as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif

                @if($product->googleMerchantProduct->google_warnings)
                <div class="mt-3">
                    <h6 class="text-warning">Google Merchant Center Warnings:</h6>
                    <div class="alert alert-warning">
                        <ul class="mb-0">
                            @foreach($product->googleMerchantProduct->google_warnings as $warning)
                                <li>{{ $warning }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif
            @else
                <div class="alert alert-info">
                    <i class="bx bx-info-circle me-2"></i>
                    This product has not been synced to Google Merchant Center yet.
                    <button class="btn btn-sm btn-primary ms-2" onclick="syncProduct({{ $product->id }})">
                        <i class="bx bx-refresh"></i> Sync Now
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Product Data for Google -->
    <div class="card radius-10 mb-4">
        <div class="card-body">
            <h5 class="card-title">Data Sent to Google Merchant Center</h5>
            <hr>

            <div class="table-responsive">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td class="fw-bold" width="200">Offer ID:</td>
                            <td>{{ $product->id }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Title:</td>
                            <td>{{ $product->title }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Description:</td>
                            <td>{{ $product->desc ?? 'No description' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Brand:</td>
                            <td>My Weightloss Centre</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Product URL:</td>
                            <td>
                                <a href="{{ url('product/' . $product->slug) }}" target="_blank">
                                    {{ url('product/' . $product->slug) }}
                                    <i class="bx bx-link-external ms-1"></i>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Image URL:</td>
                            <td>
                                <a href="{{ url('storage/' . $product->main_image) }}" target="_blank">
                                    {{ url('storage/' . $product->main_image) }}
                                    <i class="bx bx-link-external ms-1"></i>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Price:</td>
                            <td>{{ $product->price }} GBP</td>
                        </tr>
                        @if($product->cut_price)
                        <tr>
                            <td class="fw-bold">Sale Price:</td>
                            <td>{{ $product->cut_price }} GBP</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="fw-bold">Availability:</td>
                            <td>{{ $product->availability_status }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Condition:</td>
                            <td>new</td>
                        </tr>
                        @if($product->barcode)
                        <tr>
                            <td class="fw-bold">GTIN:</td>
                            <td>{{ $product->barcode }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="fw-bold">Channel:</td>
                            <td>online</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Content Language:</td>
                            <td>en</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Target Country:</td>
                            <td>GB</td>
                        </tr>
                        @if($product->color)
                        <tr>
                            <td class="fw-bold">Color:</td>
                            <td>{{ $product->color }}</td>
                        </tr>
                        @endif
                        @if($product->age_group)
                        <tr>
                            <td class="fw-bold">Age Group:</td>
                            <td>{{ $product->age_group }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="fw-bold">Gender:</td>
                            <td>{{ $product->gender ?? 'unisex' }}</td>
                        </tr>

                        @if($product->size)
                        <tr>
                            <td class="fw-bold">Size:</td>
                            <td>{{ $product->size }}</td>
                        </tr>
                        @endif
                        @if($product->question_risk)
                        <tr>
                            <td class="fw-bold">Custom Label 0:</td>
                            <td>{{ $product->question_risk }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="card radius-10">
        <div class="card-body">
            <h6 class="card-title">Actions</h6>
            <div class="d-flex gap-2 flex-wrap">
                @if($product->sync_status !== 'synced')
                <button type="button" class="btn btn-success" onclick="syncProduct({{ $product->id }})">
                    <i class="bx bx-refresh"></i> Sync to Google Merchant Center
                </button>
                @endif

                @if($product->googleMerchantProduct && $product->googleMerchantProduct->is_synced)
                <button type="button" class="btn btn-warning" onclick="syncProduct({{ $product->id }})">
                    <i class="bx bx-refresh"></i> Re-sync to Google
                </button>
                <button type="button" class="btn btn-danger" onclick="deleteFromGoogle({{ $product->id }})">
                    <i class="bx bx-trash"></i> Remove from Google
                </button>
                @endif

                <a href="{{ url('product/' . $product->slug) }}" target="_blank" class="btn btn-info">
                    <i class="bx bx-link-external"></i> View Product Page
                </a>

                <button type="button" class="btn btn-secondary" onclick="copyProductData()">
                    <i class="bx bx-copy"></i> Copy Product Data
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Sync product function
    function syncProduct(productId) {
        if (!confirm('Are you sure you want to sync this product to Google Merchant Center?')) {
            return;
        }

        const btn = event.target;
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
    }

    // Delete from Google function
    function deleteFromGoogle(productId) {
        if (!confirm('Are you sure you want to remove this product from Google Merchant Center?')) {
            return;
        }

        const btn = event.target;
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
        .then(response => {
            if (response.ok) {
                showToast('Product removed from Google successfully!', 'success');
                setTimeout(() => location.reload(), 2000);
            } else {
                showToast('Error removing product', 'error');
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
    }

    // Copy product data function
    function copyProductData() {
        const productData = {
            id: '{{ $product->id }}',
            title: '{{ addslashes($product->title) }}',
            description: '{{ addslashes($product->desc ?? "No description") }}',
            price: '{{ $product->price }}',
            availability: '{{ $product->availability_status }}',
            link: '{{ url("product/" . $product->slug) }}',
            image: '{{ url("storage/" . $product->main_image) }}'
        };

        navigator.clipboard.writeText(JSON.stringify(productData, null, 2)).then(function() {
            showToast('Product data copied to clipboard!', 'success');
        }, function(err) {
            showToast('Failed to copy product data', 'error');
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
