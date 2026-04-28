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
                    <li class="breadcrumb-item active" aria-current="page">All Discounts</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('super-admin.discounts.create') }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> Create Discount
            </a>
        </div>
    </div>
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <h5 class="mb-0">Discount Codes</h5>
                <form action="{{ route('super-admin.discounts.index') }}" method="GET" class=" d-none ms-auto position-relative">
                    <div class="position-absolute top-50 translate-middle-y search-icon px-3"><i class="bx bx-search"></i></div>
                    <input type="text" class="form-control ps-5" name="search" value="{{ request('search') }}" placeholder="Search discount...">
                </form>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Expiry</th>
                            <th>Usage</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($discounts as $key => $discount)
                        <tr>
                            <td>{{ $discounts->firstItem() + $key }}</td>
                            <td><strong>{{ $discount->code }}</strong></td>
                            <td>{{ ucfirst(str_replace('_', ' ', $discount->type)) }}</td>
                            <td>{{ $discount->value }}</td>
                            <td>{{ \Carbon\Carbon::parse($discount->expires_at)->format('d-m-Y h:i A') }}</td>
                            <td>{{ $discount->times_used }} / {{ $discount->quantity }}</td>
                             <td>
                               {{--  <a href="{{ route('super-admin.discounts.toggle-status', $discount->id) }}" class="text-{{ $discount->active ? 'danger' : 'success' }} ms-3" data-bs-toggle="tooltip" title="{{ $discount->active ? 'Deactivate' : 'Activate' }}">
                                        <i style="font-size: 30px;" class="bx bx-toggle-{{ $discount->active ? 'right' : 'left' }} me-0"></i>
                                    </a>
                                    --}}
                                <span class="text-{{ $discount->active ? 'success' : 'danger' }}">
                                        <strong>{{ $discount->active ? 'Valid' : 'Invalid' }}</strong>
                                    </span>                              </span>
                            </td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('super-admin.discounts.show', $discount->id) }}" class="text-primary" data-bs-toggle="tooltip" title="View Details">
                                        <i class="bx bx-show-alt fs-5"></i>
                                    </a>
                                    <a href="{{ route('super-admin.discounts.edit', $discount->id) }}" class="text-warning" data-bs-toggle="tooltip" title="Edit">
                                        <i class="bx bx-edit fs-5"></i>
                                    </a>
                                    <form action="{{ route('super-admin.discounts.destroy', $discount->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this discount code?')" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-danger bg-transparent border-0 p-0 m-0" data-bs-toggle="tooltip" title="Delete">
                                            <i class="bx bx-trash fs-5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No discount codes found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $discounts->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
