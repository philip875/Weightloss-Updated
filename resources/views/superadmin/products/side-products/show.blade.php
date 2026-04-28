@extends('layouts.superadmin')

@section('content')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Side Products</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.side-products.index') }}">Side Products</a></li>
                    <li class="breadcrumb-item active" aria-current="page">View Side Product</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('super-admin.side-products.edit', $sideProduct->id) }}" class="btn btn-primary px-3">
                <i class="bx bx-edit"></i> Edit
            </a>
            <a href="{{ route('super-admin.side-products.index') }}" class="btn btn-secondary px-3">
                <i class="bx bx-arrow-back"></i> Back
            </a>
        </div>
    </div>
    <!--end breadcrumb-->

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="text-center">
                        @if($sideProduct->image)
                            <img src="{{ asset('storage/' . $sideProduct->image) }}"
                                alt="{{ $sideProduct->name }}"
                                class="img-fluid rounded"
                                style="max-height: 300px; object-fit: contain;">
                        @else
                            <div class="rounded bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                                <i class="bx bx-image text-muted" style="font-size: 64px;"></i>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-8">
                    <h4 class="card-title mb-3">{{ $sideProduct->name }}</h4>
                    @if($sideProduct->title)
                        <h6 class="text-muted mb-3">{{ $sideProduct->title }}</h6>
                    @endif

                    <div class="mb-3">
                        <h6 class="fw-bold">Selling Point</h6>
                        <p>{{ $sideProduct->selling_point }}</p>
                    </div>

                    @if($sideProduct->description)
                        <div class="mb-3">
                            <h6 class="fw-bold">Description</h6>
                            <p>{{ $sideProduct->description }}</p>
                        </div>
                    @endif

                    <div class="mb-3">
                        <h6 class="fw-bold">Main Product</h6>
                        <div class="d-flex align-items-center">
                            <div class="recent-product-img">
                                @if($sideProduct->product->main_image)
                                <img src="{{ asset('storage/' . $sideProduct->product->main_image->filepath) }}"
                                    alt="{{ $sideProduct->product->title }}"
                                    class="rounded"
                                    style="object-fit: cover; width: 50px; height: 50px;">
                                @else
                                    <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                        style="width: 50px; height: 50px;">
                                        <i class="bx bx-image text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="ms-2">
                                <h6 class="mb-0 font-14">{{ $sideProduct->product->title }}</h6>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold">Created At</h6>
                        <p>{{ $sideProduct->created_at->format('F d, Y \a\t h:i A') }}</p>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold">Last Updated</h6>
                        <p>{{ $sideProduct->updated_at->format('F d, Y \a\t h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
