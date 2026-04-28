@extends('layouts.superadmin')
@section('content')

<style>
    .upload-area {
        transition: all 0.3s ease;
    }
    
    .upload-area:hover {
        background-color: #f8f9fa;
        border-color: #53C0CA !important;
    }
</style>
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Products</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Bulk Import Products</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="d-flex gap-2">
                <a href="{{ route('super-admin.products.index') }}" class="btn btn-light px-3 rounded-pill">
                    <i class="bx bx-arrow-back"></i> Back to Products
                </a>
            </div>
        </div>
    </div>
    <!--end breadcrumb-->
    
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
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
    
    <!-- Import Errors -->
    @if(session('import_errors') && count(session('import_errors')) > 0)
        <div class="alert alert-warning">
            <h5 class="alert-heading"><i class="bx bx-error me-1"></i> Import Errors:</h5>
            <ul class="mb-0">
                @foreach(session('import_errors') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <div class="row">
        <!-- Import Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold">Bulk Import Products</h5>
                    <p class="text-muted">Upload a CSV or Excel file to import multiple products at once.</p>
                    
                    <form action="{{ route('super-admin.products.import.process') }}" method="POST" enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <div class="upload-area border rounded-4 d-flex flex-column align-items-center justify-content-center p-5 bg-light" id="importFileDrop" style="min-height: 200px; cursor: pointer;">
                            <input type="file" class="d-none" id="import_file" name="import_file" accept=".csv, .xls, .xlsx" onchange="previewFile(this)">
                            <div class="upload-icon mb-3">
                                <i class="bx bx-cloud-upload fs-1 text-primary"></i>
                            </div>
                            <div id="file-preview-container" class="text-center w-100 mb-2" style="display: none;">
                                <div class="d-flex align-items-center justify-content-center bg-white p-3 rounded-3 shadow-sm mx-auto" style="max-width: 320px;">
                                    <i class="bx bx-file fs-1 me-3 text-primary"></i>
                                    <div class="text-start">
                                        <h6 id="file-name" class="mb-1"></h6>
                                        <p id="file-size" class="mb-0 small text-muted"></p>
                                    </div>
                                </div>
                            </div>
                            <p class="mb-1 text-center">Drag and drop your file here</p>
                            <p class="text-muted small text-center mb-2">or</p>
                            <button type="button" class="btn btn-primary rounded-pill px-4" onclick="document.getElementById('import_file').click()">
                                <i class="bx bx-upload me-1"></i> Choose File
                            </button>
                            <div class="text-muted small mt-2 text-center">Supported formats: .csv, .xls, .xlsx (max 10MB)</div>
                            @error('import_file')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mt-4">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="update_existing" name="update_existing" value="1" checked>
                                <label class="form-check-label" for="update_existing">
                                    Update existing products if found (by SKU or title)
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="skip_errors" name="skip_errors" value="1" checked>
                                <label class="form-check-label" for="skip_errors">
                                    Continue importing even if some rows have errors
                                </label>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary py-2 rounded-pill" id="import-btn" disabled>
                                <i class="bx bx-import me-1"></i> Import Products
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Import Instructions -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold">Getting Started</h5>
                    <p class="text-muted">Follow these steps to import products:</p>
                    
                    <ol class="ps-3">
                        <li class="mb-2">Download the template file to see the required format.</li>
                        <li class="mb-2">Fill in your product data following the format.</li>
                        <li class="mb-2">Upload the file using the form.</li>
                        <li class="mb-2">Review any errors and fix if needed.</li>
                    </ol>
                    
                    <div class="d-grid gap-2 mt-4">
                       {{--  <a href="{{ route('super-admin.products.import.template') }}" class="btn btn-outline-primary rounded-pill">
                            <i class="bx bx-download me-1"></i> Download Template
                        </a>--}}
                        <a href="{{ route('super-admin.products.import.sample') }}" class="btn btn-outline-secondary rounded-pill">
                            <i class="bx bx-file me-1"></i> Download Sample Data
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold">Import Tips</h5>
                    
                    <div class="mt-3">
                        <h6 class="fw-bold"><i class="bx bx-info-circle me-1 text-primary"></i> Required Fields</h6>
                        <p class="text-muted small">The following fields are required:</p>
                        <ul class="ps-3 small">
                            <li>title</li>
                            <li>price</li>
                            <li>category_id</li>
                         </ul>
                    </div>
                    
                    <div class="mt-3">
                        <h6 class="fw-bold"><i class="bx bx-link-alt me-1 text-primary"></i> Category IDs</h6>
                        <p class="text-muted small">Make sure to use valid category IDs from your database. You can find these in the Categories section.</p>
                    </div>
                    
                    <div class="mt-3">
                        <h6 class="fw-bold"><i class="bx bx-grid-alt me-1 text-primary"></i> Variants Format</h6>
                        <p class="text-muted small">Format for variants column:</p>
                        <p class="bg-light p-2 rounded small">Size:Large,Color:Red|Size:Small,Color:Blue</p>
                        <p class="text-muted small">This creates 2 variants with Size and Color attributes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // File drop functionality
        const dropArea = document.getElementById('importFileDrop');
        const fileInput = document.getElementById('import_file');
        const importBtn = document.getElementById('import-btn');
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight() {
            dropArea.classList.add('border-primary');
        }
        
        function unhighlight() {
            dropArea.classList.remove('border-primary');
        }
        
        dropArea.addEventListener('drop', handleFileDrop, false);
        
        function handleFileDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length) {
                fileInput.files = files;
                previewFile(fileInput);
            }
        }
        
        dropArea.addEventListener('click', function() {
            fileInput.click();
        });

dropArea.addEventListener('click', function() {
            fileInput.click();
        });
    });
    
    // Preview file function
    function previewFile(input) {
        const filePreviewContainer = document.getElementById('file-preview-container');
        const fileName = document.getElementById('file-name');
        const fileSize = document.getElementById('file-size');
        const importBtn = document.getElementById('import-btn');
        
        if (input.files && input.files[0]) {
            const file = input.files[0];
            
            // Validate file type
            const allowedExtensions = ['csv', 'xls', 'xlsx'];
            const fileExtension = file.name.split('.').pop().toLowerCase();
            
            if (!allowedExtensions.includes(fileExtension)) {
                alert('Invalid file type. Please upload a CSV or Excel file.');
                input.value = '';
                filePreviewContainer.style.display = 'none';
                importBtn.disabled = true;
                return;
            }
            
            // Validate file size (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('File is too large. Maximum file size is 10MB.');
                input.value = '';
                filePreviewContainer.style.display = 'none';
                importBtn.disabled = true;
                return;
            }
            
            // Display file info
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);
            filePreviewContainer.style.display = 'block';
            importBtn.disabled = false;
        } else {
            filePreviewContainer.style.display = 'none';
            importBtn.disabled = true;
        }
    }
    
    // Format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
</script>
@endsection