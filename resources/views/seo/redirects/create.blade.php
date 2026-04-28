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
                    <li class="breadcrumb-item active" aria-current="page">Create Redirect</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('seo.redirects.index') }}" class="btn btn-outline-primary">
                <i class="bx bx-arrow-back"></i> Back to Redirects
            </a>
        </div>
    </div>

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bx bx-error-circle me-1"></i>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Create New Redirect</h5>
            <hr>

            <form method="POST" action="{{ route('seo.redirects.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="from_url" class="form-label">From URL <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('from_url') is-invalid @enderror"
                                   id="from_url" name="from_url" value="{{ old('from_url') }}"
                                   placeholder="/old-page" required>
                            <div class="form-text">
                                Enter only the path (e.g., /old-page, /contact-us)
                            </div>
                            @error('from_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="to_url" class="form-label">To URL <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('to_url') is-invalid @enderror"
                                   id="to_url" name="to_url" value="{{ old('to_url') }}"
                                   placeholder="/new-page" required>
                            <div class="form-text">
                                Enter the destination path (e.g., /new-page, /about-us)
                            </div>
                            @error('to_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="status_code" class="form-label">Status Code <span class="text-danger">*</span></label>
                            <select class="form-select @error('status_code') is-invalid @enderror" id="status_code" name="status_code" required>
                                <option value="301" {{ old('status_code', '301') == '301' ? 'selected' : '' }}>301 - Permanent</option>
                                <option value="302" {{ old('status_code') == '302' ? 'selected' : '' }}>302 - Temporary</option>
                                <option value="303" {{ old('status_code') == '303' ? 'selected' : '' }}>303 - See Other</option>
                                <option value="307" {{ old('status_code') == '307' ? 'selected' : '' }}>307 - Temporary</option>
                                <option value="308" {{ old('status_code') == '308' ? 'selected' : '' }}>308 - Permanent</option>
                            </select>
                            @error('status_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="manual" {{ old('type', 'manual') == 'manual' ? 'selected' : '' }}>Manual</option>
                                <option value="automatic" {{ old('type') == 'automatic' ? 'selected' : '' }}>Automatic</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror"
                              id="notes" name="notes" rows="3"
                              placeholder="Optional notes about this redirect">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-check"></i> Create Redirect
                    </button>
                    <a href="{{ route('seo.redirects.index') }}" class="btn btn-outline-secondary">
                        <i class="bx bx-x"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Quick Help -->
    <div class="card radius-10 mt-4">
        <div class="card-body">
            <h6 class="card-title">Quick Help</h6>
            <div class="row">
                <div class="col-md-6">
                    <h6>Status Codes:</h6>
                    <ul class="small">
                        <li><strong>301 - Permanent:</strong> The page has permanently moved</li>
                        <li><strong>302 - Temporary:</strong> The page has temporarily moved</li>
                        <li><strong>307 - Temporary:</strong> Same as 302 but preserves HTTP method</li>
                        <li><strong>308 - Permanent:</strong> Same as 301 but preserves HTTP method</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>URL Examples:</h6>
                    <ul class="small">
                        <li><strong>From URL:</strong> /old-page, /blog/old-post</li>
                        <li><strong>To URL:</strong> /new-page, https://example.com</li>
                        <li><strong>Note:</strong> From URL should be relative to your domain</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // URL validation and formatting
    document.getElementById('from_url').addEventListener('input', function() {
        let value = this.value.trim();

        // Remove any protocol and domain
        value = value.replace(/^https?:\/\/[^\/]+/, '');
        value = value.replace(/:\d+/, ''); // Remove port

        // Ensure it starts with /
        if (value && !value.startsWith('/')) {
            value = '/' + value;
        }

        this.value = value;
    });

    document.getElementById('to_url').addEventListener('input', function() {
        let value = this.value.trim();

        // Only clean if it's not an external URL
        if (!value.startsWith('http')) {
            // Remove any protocol and domain
            value = value.replace(/^https?:\/\/[^\/]+/, '');
            value = value.replace(/:\d+/, ''); // Remove port

            // Ensure it starts with /
            if (value && !value.startsWith('/')) {
                value = '/' + value;
            }
        }

        this.value = value;
    });

    // Status code help tooltips
    document.getElementById('status_code').addEventListener('change', function() {
        const help = {
            '301': 'Permanent redirect - Use when the page has permanently moved',
            '302': 'Temporary redirect - Use when the page has temporarily moved',
            '303': 'See Other - Redirect after POST request',
            '307': 'Temporary redirect - Same as 302 but preserves HTTP method',
            '308': 'Permanent redirect - Same as 301 but preserves HTTP method'
        };

        const helpText = help[this.value];
        if (helpText) {
            showToast(helpText, 'info');
        }
    });

    // Toast notification function
    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : type === 'info' ? 'info' : 'danger'} alert-dismissible fade show position-fixed`;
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
</script>
@endsection
