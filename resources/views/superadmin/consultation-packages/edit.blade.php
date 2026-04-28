
@extends('layouts.superadmin')
@section('content')
@section('title', 'Edit Consultation Package')
<style>
    .features-container {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        background-color: #f8f9fa;
    }
    .feature-item {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
        width: 50%;
    }
    .feature-input {
        flex: 1;
        margin-right: 10px;
    }
    .add-feature-btn {
        background: none;
        border: 2px dashed #53C0CA;
        color: #53C0CA;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
        width: 50%;
        margin-top: 10px;
    }
    .add-feature-btn:hover {
        background-color: #53C0CA;
        color: white;
    }
    .remove-feature-btn {
        background-color: #dc3545;
        border: none;
        color: white;
        padding: 5px 10px;
        border-radius: 3px;
        cursor: pointer;
    }
    .form-section {
        background: white;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .section-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
        color: #495057;
        border-bottom: 2px solid #53C0CA;
        padding-bottom: 5px;
    }
    .current-info {
        background-color: #e3f2fd;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 15px;
    }
</style>

@section('content')
     <div class="page-content">
        <!-- Page Header -->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Consultation Packages</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('super-admin.consultation-packages.index') }}">All Packages</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Package</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <a href="{{ route('super-admin.consultation-packages.index') }}" class="btn btn-secondary me-2">
                    <i class="bx bx-arrow-back"></i> Back to Packages
                </a>
                <a href="{{ route('super-admin.consultation-packages.show', $consultationPackage) }}" class="btn btn-info">
                    <i class="bx bx-show"></i> View Package
                </a>
            </div>
        </div>

        <!-- Current Package Info -->
        <div class="current-info">
            <h6 class="mb-2">Currently Editing:</h6>
            <strong>{{ $consultationPackage->package_name }}</strong>
            ({{ ucfirst($consultationPackage->treatment_type) }} - {{ $consultationPackage->dosage }} - Month {{ $consultationPackage->month_number }})
        </div>

        <form method="POST" action="{{ route('super-admin.consultation-packages.update', $consultationPackage) }}">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="form-section">
                <h5 class="section-title">Basic Information</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Package Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('package_name') is-invalid @enderror"
                               name="package_name" value="{{ old('package_name', $consultationPackage->package_name) }}"
                               placeholder="e.g., Mounjaro Kickstart" required>
                        @error('package_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Associated Product <span class="text-danger">*</span></label>
                        <select class="form-select @error('product_id') is-invalid @enderror" name="product_id" required>
                            <option value="">Select a Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ old('product_id', $consultationPackage->product_id) == $product->id ? 'selected' : '' }}>
                                    {{ $product->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Treatment Details -->
            <div class="form-section">
                <h5 class="section-title">Treatment Details</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Treatment Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('treatment_type') is-invalid @enderror" name="treatment_type" required>
                            <option value="">Select Treatment</option>
                            <option value="mounjaro" {{ old('treatment_type', $consultationPackage->treatment_type) == 'mounjaro' ? 'selected' : '' }}>Mounjaro</option>
                            <option value="wegovy" {{ old('treatment_type', $consultationPackage->treatment_type) == 'wegovy' ? 'selected' : '' }}>Wegovy</option>
                        </select>
                        @error('treatment_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Dosage <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('dosage') is-invalid @enderror"
                               name="dosage" value="{{ old('dosage', $consultationPackage->dosage) }}"
                               placeholder="e.g., 2.5mg, 0.25mg" required>
                        @error('dosage')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Month Number <span class="text-danger">*</span></label>
                        <select class="form-select @error('month_number') is-invalid @enderror" name="month_number" required>
                            <option value="">Select Month</option>
                            @for($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ old('month_number', $consultationPackage->month_number) == $i ? 'selected' : '' }}>
                                    Month {{ $i }}
                                </option>
                            @endfor
                        </select>
                        @error('month_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="form-label">Duration <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('duration') is-invalid @enderror"
                               name="duration" value="{{ old('duration', $consultationPackage->duration) }}"
                               placeholder="e.g., Week 1-4 Supply, 4 weeks" required>
                        @error('duration')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" class="form-control @error('display_order') is-invalid @enderror"
                               name="display_order" value="{{ old('display_order', $consultationPackage->display_order) }}"
                               min="0" max="999" placeholder="1">
                        @error('display_order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <div class="form-check mt-4">
                            <input class="form-check-input @error('is_maintenance') is-invalid @enderror"
                                   type="checkbox" name="is_maintenance" value="1"
                                   id="is_maintenance" {{ old('is_maintenance', $consultationPackage->is_maintenance) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_maintenance">
                                Maintenance Package
                            </label>
                        </div>
                        @error('is_maintenance')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="form-section">
                <h5 class="section-title">Description</h5>
                <div class="row">
                    <div class="col-12">
                        <label class="form-label">Package Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  name="description" rows="4"
                                  placeholder="Describe this treatment package...">{{ old('description', $consultationPackage->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Package Features -->
            <div class="form-section">
                <h5 class="section-title">Package Features</h5>
                <div class="features-container">
                    <div id="featuresContainer">
                        @php
                            $features = old('features', $consultationPackage->features ?? []);
                        @endphp
                        @if(count($features) > 0)
                            @foreach($features as $feature)
                                <div class="feature-item">
                                    <input type="text" class="form-control feature-input"
                                           name="features[]" value="{{ $feature }}"
                                           placeholder="Enter a feature...">
                                    <button type="button" class="remove-feature-btn" onclick="removeFeature(this)">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </div>
                            @endforeach
                        @else
                            <div class="feature-item">
                                <input type="text" class="form-control feature-input"
                                       name="features[]" placeholder="Enter a feature...">
                                <button type="button" class="remove-feature-btn" onclick="removeFeature(this)">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </div>
                        @endif
                    </div>

                    <button type="button" class="add-feature-btn" onclick="addFeature()">
                        <i class="bx bx-plus"></i> Add Another Feature
                    </button>
                </div>
                @error('features')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="form-section">
                <div class="d-flex justify-content-end gap-3">
                    <a href="{{ route('super-admin.consultation-packages.index') }}" class="btn btn-secondary">
                        <i class="bx bx-x"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bx bx-check"></i> Update Package
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

 <script>
function addFeature() {
    const container = document.getElementById('featuresContainer');
    const featureItem = document.createElement('div');
    featureItem.className = 'feature-item';
    featureItem.innerHTML = `
        <input type="text" class="form-control feature-input"
               name="features[]" placeholder="Enter a feature...">
        <button type="button" class="remove-feature-btn" onclick="removeFeature(this)">
            <i class="bx bx-trash"></i>
        </button>
    `;
    container.appendChild(featureItem);
}

function removeFeature(button) {
    const container = document.getElementById('featuresContainer');
    if (container.children.length > 1) {
        button.parentElement.remove();
    } else {
        // Clear the input instead of removing if it's the last one
        button.parentElement.querySelector('input').value = '';
    }
}
document.querySelector('form').addEventListener('submit', function(e) {
    const packageName = document.querySelector('input[name="package_name"]').value.trim();
    const productId = document.querySelector('select[name="product_id"]').value;
    const treatmentType = document.querySelector('select[name="treatment_type"]').value;
    const dosage = document.querySelector('input[name="dosage"]').value.trim();

    if (!packageName || !productId || !treatmentType || !dosage) {
        e.preventDefault();
        alert('Please fill in all required fields.');
        return false;
    }
});
</script>
