@extends('layouts.superadmin')
@section('content')
@include('loader.loader')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Category</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                     <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"><i class="bx bx-home-alt"></i></a>
                     <li class="breadcrumb-item"><a href="{{ route('super-admin.categories.index') }}">Categories</a></li>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Add New Category</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('super-admin.categories.index') }}" class="btn btn-primary px-4">
                <i class="bx bx-arrow-back"></i> Back to List
            </a>
        </div>
    </div>
    <!--end breadcrumb-->

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="card-title fw-bold">Edit Category: {{ $category->name }}</h5>
            <hr class="my-3"/>
            <div class="form-body mt-4">
                <form action="{{ route('super-admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <!-- Left Column: Basic Information -->
                        <div class="col-lg-8">
                            <div class="card shadow-none border">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">Basic Information</h6>
                                </div>
                                <div class="card-body p-4">
                                    <div class="mb-3">
                                        <label for="name" class="form-label fw-bold">Category Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control rounded-3 shadow-sm @error('name') is-invalid @enderror"
                                            id="name" name="name" placeholder="Enter category name" value="{{ old('name', $category->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3 d-none">
                                        <label for="slug" class="form-label fw-bold">Slug</label>
                                        <input type="text" class="form-control rounded-3 shadow-sm @error('slug') is-invalid @enderror"
                                            id="slug" name="slug" placeholder="Enter slug or leave empty for auto-generation" value="{{ old('slug', $category->slug) }}">
                                        <div class="form-text text-muted">
                                            Leave empty to automatically generate from name.
                                            Only lowercase letters, numbers, and hyphens.
                                        </div>
                                        @error('slug')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="parent_id" class="form-label fw-bold">Parent Category</label>
                                        <select class="form-select rounded-3 shadow-sm @error('parent_id') is-invalid @enderror"
                                            id="parent_id" name="parent_id">
                                            <option value="">No Parent (Top Level Category)</option>
                                            @foreach($parentCategories as $parentCategory)
                                                <option value="{{ $parentCategory->id }}" {{ old('parent_id', $category->parent_id) == $parentCategory->id ? 'selected' : '' }}>
                                                    {{ $parentCategory->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('parent_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label fw-bold">Description</label>
                                        <textarea class="form-control rounded-3 shadow-sm @error('description') is-invalid @enderror"
                                            id="description" name="description" rows="4" placeholder="Enter category description">{{ old('description', $category->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3 d-none">
                                        <label for="sort_order" class="form-label fw-bold">Sort Order</label>
                                        <input type="number" class="form-control rounded-3 shadow-sm @error('sort_order') is-invalid @enderror"
                                            id="sort_order" name="sort_order" placeholder="Enter sort order" value="{{ old('sort_order', $category->sort_order) }}" min="0">
                                        <div class="form-text text-muted">Categories with lower numbers will appear first.</div>
                                        @error('sort_order')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- SEO Information -->
                            <div class="card shadow-none border mt-4">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">SEO Information</h6>
                                </div>
                                <div class="card-body p-4">
                                    <div class="mb-3">
                                        <label for="meta_title" class="form-label fw-bold">Meta Title</label>
                                        <input type="text" class="form-control rounded-3 shadow-sm @error('meta_title') is-invalid @enderror"
                                            id="meta_title" name="meta_title" placeholder="Enter meta title"
                                            value="{{ old('meta_title', $category->meta_data['meta_title'] ?? '') }}">
                                        @error('meta_title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="meta_description" class="form-label fw-bold">Meta Description</label>
                                        <textarea class="form-control rounded-3 shadow-sm @error('meta_description') is-invalid @enderror"
                                            id="meta_description" name="meta_description" rows="3" placeholder="Enter meta description">{{ old('meta_description', $category->meta_data['meta_description'] ?? '') }}</textarea>
                                        @error('meta_description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="meta_keywords" class="form-label fw-bold">Meta Keywords</label>
                                        <input type="text" class="form-control rounded-3 shadow-sm @error('meta_keywords') is-invalid @enderror"
                                            id="meta_keywords" name="meta_keywords" placeholder="Enter meta keywords (comma separated)"
                                            value="{{ old('meta_keywords', $category->meta_data['meta_keywords'] ?? '') }}">
                                        @error('meta_keywords')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Image and Status -->
                        <div class="col-lg-4">
                            <div class="card shadow-none border">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">Category Image</h6>
                                </div>
                                <div class="card-body p-4">
                                    <div class="mb-3">
                                        <label for="image" class="form-label fw-bold">Category Image</label>
                                        <input type="file" class="form-control rounded-3 shadow-sm @error('image') is-invalid @enderror"
                                            id="image" name="image" accept="image/*" onchange="previewImage(this)">
                                        <div class="form-text text-muted">Recommended size: 600x600px. Max: 2MB</div>
                                        @error('image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="text-center mt-3">
                                        <div class="image-preview-container">
                                            @if($category->getMainImageAttribute())
                                                <img id="imagePreview" src="{{ asset('storage/' . $category->getMainImageAttribute()->filepath) }}"
                                                    class="img-fluid rounded shadow-sm" alt="{{ $category->name }}" style="max-height: 200px; width: auto;">
                                            @else
                                                <img id="imagePreview" src="{{ asset('assets/images/errors-images/image-paceholder.png') }}"
                                                    class="img-fluid rounded shadow-sm" alt="Placeholder Image" style="max-height: 200px; width: auto;">
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="card shadow-none border mt-4">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">Status</h6>
                                </div>
                                <div class="card-body p-4">
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                            {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="is_active">Active</label>
                                    </div>
                                    <div class="form-text text-muted mb-3">Active categories will be visible on the website.</div>

                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1"
                                            {{ old('is_featured', $category->is_featured) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="is_featured">Featured</label>
                                    </div>
                                    <div class="form-text text-muted">Featured categories will be highlighted on the website.</div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-primary py-2 rounded-3">
                                    <i class="bx bx-save me-1"></i> Update Category
                                </button>
                                <a href="{{ route('super-admin.categories.index') }}" class="btn btn-light py-2 rounded-3">
                                    <i class="bx bx-x me-1"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-generate slug from name
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');

        if (nameInput && slugInput) {
            nameInput.addEventListener('input', function() {
                if (!slugInput.value || slugInput.value === '') {
                    slugInput.value = this.value
                        .toLowerCase()
                        .replace(/[^a-z0-9]+/g, '-')
                        .replace(/-+/g, '-')
                        .replace(/^-|-$/g, '');
                }
            });
        }
    });

    // Preview image before upload
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
            }

            reader.readAsDataURL(input.files[0]);
        } else {
            preview.src = '{{ $category->getMainImageAttribute() ? asset("storage/" . $category->getMainImageAttribute()->filepath) : asset("assets/images/placeholder.png") }}';
        }
    }
</script>
@endsection
