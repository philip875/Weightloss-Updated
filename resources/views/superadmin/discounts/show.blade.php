@extends('layouts.superadmin')
@section('content')
@include('loader.loader')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Discounts</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.discounts.index') }}">Discounts</a></li>
                    <li class="breadcrumb-item active" aria-current="page">View Discount</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <a href="{{ route('super-admin.discounts.edit', $discount->id) }}" class="btn btn-primary">Edit</a>
                <a href="{{ route('super-admin.discounts.toggle-status', $discount->id) }}" class="btn btn-{{ $discount->active ? 'danger' : 'success' }}">
                    {{ $discount->active ? 'Deactivate' : 'Activate' }}
                </a>
            </div>
        </div>
    </div>
    <div class="card radius-10">
        <div class="card-body">
            <h4>Discount Code Details</h4>
            <hr>

            <div class="row mb-4">
                <div class="col-md-6">
                    <h5 class="mb-3">Basic Information</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%">Code:</th>
                            <td><strong>{{ $discount->code }}</strong></td>
                        </tr>
                        <tr>
                            <th>Type:</th>
                            <td>{{ ucfirst(str_replace('_', ' ', $discount->type)) }}</td>
                        </tr>
                        <tr>
                            <th>Value:</th>
                            <td>{{ $discount->formatted_value }}</td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>
                                <span class="badge bg-{{ $discount->status_color }}">
                                    {{ $discount->status_text }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5 class="mb-3">Usage Information</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Expiry Date:</th>
                            <td>{{ $discount->expires_at}}</td>
                        </tr>
                        <tr>
                            <th>Minimum Order:</th>
                            <td>{{ $discount->minimum_order_amount ? '£'.number_format($discount->minimum_order_amount, 2) : 'None' }}</td>
                        </tr>
                        <tr>
                            <th>Usage Limit:</th>
                            <td>{{ $discount->quantity ? $discount->quantity : 'Unlimited' }}</td>
                        </tr>
                        <tr>
                            <th>Times Used:</th>
                            <td>{{ $discount->times_used }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($discount->type == 'product_specific' && $discount->products->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="mb-3">Applicable Products</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product</th>
                                    <th>Regular Price</th>
                                    <th>Discounted Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($discount->products as $key => $product)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $product->title }}</td>
                                    <td>${{ number_format($product->price, 2) }}</td>
                                    <td>
                                        @if($discount->type == 'percentage')
                                            ${{ number_format($product->price * (1 - $discount->value/100), 2) }}
                                        @else
                                            £{{ number_format(max(0, $product->price - $discount->value), 2) }}
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            @if($discount->type == 'category_specific' && $discount->categories->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="mb-3">Applicable Categories</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Category</th>
                                    <th>Products Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($discount->categories as $key => $category)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->products_count ?? 'N/A' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <h5 class="mb-3">Audit Information</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th width="20%">Created By:</th>
                            <td>{{ $discount->creator ? $discount->creator->name : 'System' }}</td>
                            <th width="20%">Created At:</th>
                            <td>{{ $discount->created_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Updated By:</th>
                            <td>{{ $discount->updater ? $discount->updater->name : 'System' }}</td>
                            <th>Last Updated:</th>
                            <td>{{ $discount->updated_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <a href="{{ route('super-admin.discounts.index') }}" class="btn btn-secondary">Back to List</a>
                    <a href="{{ route('super-admin.discounts.edit', $discount->id) }}" class="btn btn-primary">Edit</a>
                    <form action="{{ route('super-admin.discounts.destroy', $discount->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this discount code?')">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
