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
                    <li class="breadcrumb-item active" aria-current="page">Side Products</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('super-admin.side-products.create') }}" class="btn submit-btn p-2">
                <i class="bx bx-plus"></i> Add New Side Product
            </a>
        </div>
    </div>
    <!--end breadcrumb-->

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Error Message -->
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Side Products</h5>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>price</th>
                            <th>Main Product</th>
                            <th>Selling Point</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sideProducts as $sideProduct)
                        <tr>
                            <td>#{{ $sideProduct->id }}</td>
                            <td>
                                <div class="recent-product-img">
                                    @if($sideProduct->image)
                                    <img src="{{ asset('storage/' . $sideProduct->image) }}"
                                        alt="{{ $sideProduct->name }}"
                                        class="rounded"
                                        style="object-fit: cover; width: 50px; height: 50px;">
                                    @else
                                        <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                            style="width: 50px; height: 50px;">
                                            <i class="bx bx-image text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>{{ Str::limit($sideProduct->name, 30) }}</td>
                            <td>{{ Str::limit($sideProduct->price, 30) }}</td>

                            <td>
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
                                        <h6 class="mb-1 font-14">{{ Str::limit($sideProduct->product->title, 30) }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold">{{ $sideProduct->selling_point }}</span>
                            </td>
                            <td>
                                {{ $sideProduct->created_at->format('M d, Y') }}
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn dropdown-toggle custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-custom" aria-labelledby="dropdownMenuButton">
                                        <li><a class="dropdown-item" href="{{ route('super-admin.side-products.edit', $sideProduct->id) }}"><i class="bx bx-edit me-1"></i> Edit</a></li>
                                        <li><a class="dropdown-item" href="{{ route('super-admin.side-products.show', $sideProduct->id) }}"><i class="bx bx-show me-1"></i> View</a></li>
                                        <li>
                                            <form action="{{ route('super-admin.side-products.destroy', $sideProduct->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this side product?')">
                                                    <i class="bx bx-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                        @if(count($sideProducts) == 0)
                        <tr>
                            <td colspan="7" class="text-center">No side products found</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $sideProducts->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
