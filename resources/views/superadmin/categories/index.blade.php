@extends('layouts.superadmin')
@section('content')
@include('loader.loader')
<link rel="stylesheet" href="{{ asset('assets/css/backend/category.css') }}" />
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Categories</div>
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
            <a href="{{ route('super-admin.categories.create') }}"  class="btn submit-btn p-2">
                <i class="bx bx-plus"></i> Add New Category
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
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
            <h5 class="card-title">Categories</h5>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Parent</th>
                            <th>Products</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Action</th>
                        </tr>

                    </thead>
                    <tbody>
                        @foreach($categories as $key => $category)
                        <tr>
                            <td>#{{ $category->id }}</td>
                            <td>
                                @if($category->getMainImageAttribute())
                                    <img src="{{ asset('storage/' . $category->getMainImageAttribute()->filepath) }}"
                                        alt="{{ $category->name }}" class="rounded" width="50" height="50"
                                        style="object-fit: cover;">
                                @else
                                    <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                        style="width: 50px; height: 50px;">
                                        <i class="bx bx-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $category->name }}</h6>
                                        <p class="mb-0 text-muted small">{{ $category->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($category->parent)
                                    <span class="badge bg-info">{{ $category->parent->name }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $category->products->count() }}</span>
                            </td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" class="status-switch" {{ $category->is_active ? 'checked' : '' }}
                                           onchange="updateStatus({{ $category->id }}, this.checked)">
                                    <span class="slider"></span>
                                </label>
                            </td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" class="featured-switch" {{ $category->is_featured ? 'checked' : '' }}
                                           onchange="updateFeatured({{ $category->id }}, this.checked)">
                                    <span class="slider"></span>
                                </label>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn dropdown-toggle custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-custom" aria-labelledby="dropdownMenuButton">
                                        <li><a class="dropdown-item" href="{{ route('super-admin.categories.edit', $category->id) }}"><i class="bx bx-edit me-1"></i> Edit</a></li>
                                        <li>
                                            <form action="{{ route('super-admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this category?')">
                                                    <i class="bx bx-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                        @if(count($categories) == 0)
                        <tr>
                            <td colspan="8" class="text-center">No categories found</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
<script>
    // Function to update status via AJAX with form submit
    function updateStatus(id, status) {
        // Create a form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/super-admin/categories/${id}/status`;
        form.style.display = 'none';

        // Add CSRF token - find it in any existing form
        let token = '';
        const forms = document.querySelectorAll('form');
        for (let i = 0; i < forms.length; i++) {
            const formToken = forms[i].querySelector('input[name="_token"]');
            if (formToken) {
                token = formToken.value;
                break;
            }
        }

        const csrfField = document.createElement('input');
        csrfField.type = 'hidden';
        csrfField.name = '_token';
        csrfField.value = token;

        // Add status field
        const statusField = document.createElement('input');
        statusField.type = 'hidden';
        statusField.name = 'is_active';
        statusField.value = status ? 1 : 0;

        // Append fields to form
        form.appendChild(csrfField);
        form.appendChild(statusField);

        // Append form to document and submit
        document.body.appendChild(form);
        form.submit();
    }

    // Function to update featured status via AJAX with form submit
    function updateFeatured(id, featured) {
        // Create a form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/super-admin/categories/${id}/featured`;
        form.style.display = 'none';

        // Add CSRF token - find it in any existing form
        let token = '';
        const forms = document.querySelectorAll('form');
        for (let i = 0; i < forms.length; i++) {
            const formToken = forms[i].querySelector('input[name="_token"]');
            if (formToken) {
                token = formToken.value;
                break;
            }
        }

        const csrfField = document.createElement('input');
        csrfField.type = 'hidden';
        csrfField.name = '_token';
        csrfField.value = token;

        // Add featured field
        const featuredField = document.createElement('input');
        featuredField.type = 'hidden';
        featuredField.name = 'is_featured';
        featuredField.value = featured ? 1 : 0;

        // Append fields to form
        form.appendChild(csrfField);
        form.appendChild(featuredField);

        // Append form to document and submit
        document.body.appendChild(form);
        form.submit();
    }
</script>
@endsection
