@extends('layouts.superadmin')

@section('styles')
<!-- Include Choices.js CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
<style>
    .choices__inner {
        padding: 6px 7.5px 3px;
        border-radius: 0.25rem;
        border: 1px solid #ced4da;
        min-height: 38px;
    }
    .choices__list--multiple .choices__item {
        background-color: #0d6efd;
        border: none;
    }
    .choices__list--multiple .choices__item.is-highlighted {
        background-color: #0b5ed7;
        border: none;
    }
</style>
@endsection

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
                    <li class="breadcrumb-item active" aria-current="page">Edit Side Product</li>
                </ol>
            </nav>
        </div>
    </div>
    <!--end breadcrumb-->

    <!-- Error Message -->
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card">
        <div class="card-body p-4">
            <h5 class="card-title">Edit Side Product</h5>
            <hr/>
            <form action="{{ route('super-admin.side-products.update', $sideProduct->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-body mt-4">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="border border-3 p-4 rounded">
                                <div class="mb-3">
                                    <label for="product_id" class="form-label">Main Product <span class="text-danger">*</span></label>
                                    <select name="product_id" id="product_id" class="form-control @error('product_id') is-invalid @enderror" required>
                                        <option value="">Select Main Product</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" {{ (old('product_id', $sideProduct->product_id) == $product->id) ? 'selected' : '' }}>
                                                {{ $product->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('product_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                    <div class="mb-3">
                                    <label for="price" class="form-label">Price</label>
                                    <input type="text" name="price" id="price" class="form-control @error('price') is-invalid @enderror"
       placeholder="Product price" value="{{ old('price', $sideProduct->price ?? '') }}">
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                           placeholder="Product name" value="{{ old('name', $sideProduct->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                                           placeholder="Product title" value="{{ old('title', $sideProduct->title) }}">
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                              rows="4" placeholder="Product description">{{ old('description', $sideProduct->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="image" class="form-label">Product Image</label>
                                    @if($sideProduct->image)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $sideProduct->image) }}"
                                                alt="{{ $sideProduct->name }}"
                                                class="img-thumbnail"
                                                style="max-height: 100px;">
                                            <small class="d-block">Current image</small>
                                        </div>
                                    @endif
                                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror"
                                           accept="image/*">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Upload a new product image (optional). Max size: 2MB</small>
                                </div>

                                <div class="mb-3">
                                    <label for="selling_point" class="form-label">Selling Point <span class="text-danger">*</span></label>
                                    <input type="text" name="selling_point" id="selling_point" class="form-control @error('selling_point') is-invalid @enderror"
                                           placeholder="E.g., Vitamins to protect hair and nails" value="{{ old('selling_point', $sideProduct->selling_point) }}" required>
                                    @error('selling_point')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Describe why customers should buy this side product.</small>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary px-4">Update Side Product</button>
                                    <a href="{{ route('super-admin.side-products.index') }}" class="btn btn-secondary px-4">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Include Choices.js -->
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Choices.js for main product select
        const mainProductSelect = new Choices('#product_id', {
            searchEnabled: true,
            itemSelectText: '',
            shouldSort: true,
            placeholder: true,
            placeholderValue: 'Select Main Product'
        });
    });
</script>
@endsection
