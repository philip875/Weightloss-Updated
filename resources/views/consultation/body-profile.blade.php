@extends('consultation.layout')
@section('title', 'Upload Photos - myBMI Consultation')
@section('additional-styles')
<style>
    :root {
        --primary-color: #53C0CA;
        --primary-hover: #47a8b2;
        --success-color: #046975;
        --danger-color: #dc3545;
        --warning-color: #ffc107;
        --light-bg: #f8f9fa;
        --border-color: #e9ecef;
    }

    .upload-section {
        margin: 1.5rem 0;
        padding: 1.5rem;
        background: var(--light-bg);
        border-radius: 15px;
        border: 1px solid var(--border-color);
    }

    .tips-box {
        background: rgba(83, 192, 202, 0.1);
        border: 1px solid rgba(83, 192, 202, 0.3);
        border-radius: 10px;
        padding: 1.5rem;
        margin: 1.5rem 0;
    }

    .tips-box h6 {
        color: var(--primary-color);
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .tips-box ul {
        margin-bottom: 0;
    }

    .tips-box li {
        margin-bottom: 0.75rem;
        color: var(--primary-color);
        font-size: 0.95rem;
        line-height: 1.4;
    }

    .photo-upload-container {
        margin: 1.5rem 0;
    }

    .photo-upload-item {
        background: white;
        border: 2px solid var(--border-color);
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .photo-upload-item:hover {
        border-color: var(--primary-color);
        box-shadow: 0 4px 15px rgba(83, 192, 202, 0.1);
    }

    .photo-upload-item.completed {
        border-color: var(--success-color);
        background: rgba(40, 167, 69, 0.05);
    }

    .upload-dropzone {
        border: 3px dashed var(--border-color);
        border-radius: 12px;
        padding: 2rem 1rem;
        text-align: center;
        background: var(--light-bg);
        transition: all 0.3s ease;
        cursor: pointer;
        min-height: 120px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .upload-dropzone:hover {
        border-color: var(--primary-color);
        background: rgba(83, 192, 202, 0.05);
    }

    .upload-dropzone.dragover {
        border-color: var(--primary-color);
        background: rgba(83, 192, 202, 0.1);
    }

    .upload-buttons {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        justify-content: center;
        margin-top: 1rem;
    }

    .photo-preview {
        position: relative;
        margin-top: 1rem;
        border-radius: 10px;
        overflow: hidden;
    }

    .photo-preview img {
        width: 100%;
        height: 300px;
        object-fit: contain;
        border-radius: 10px;
        border: 2px solid var(--success-color);
    }
    .photo-preview .remove-photo {
        position: absolute;
        top: 10px;
        right: 10px;
        background: var(--danger-color);
        color: white;
        border: none;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        cursor: pointer;
        z-index: 10;
    }

    .photo-preview .photo-status {
        position: absolute;
        bottom: 10px;
        left: 10px;
        background: var(--success-color);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .photo-type-icon {
        width: 60px;
        height: 60px;
        background: rgba(83, 192, 202, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: var(--primary-color);
        font-size: 1.5rem;
    }

    .photo-type-title {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 0.5rem;
        text-align: center;
    }

    .photo-type-description {
        color: #6c757d;
        font-size: 0.9rem;
        text-align: center;
        margin-bottom: 1rem;
        line-height: 1.4;
    }

    .example-preview-container {
        margin-bottom: 1.5rem;
        text-align: center;
    }

    .example-preview-container img {
        max-width: 200px;
        max-height: 250px;
        height: auto;
        border-radius: 10px;
        border: 2px dashed var(--border-color);
        object-fit: contain;
    }

    .example-preview-container p {
        margin-top: 0.5rem;
        font-size: 0.85rem;
        color: #6c757d;
    }

    @media (max-width: 576px) {
        .example-preview-container img {
            max-width: 150px;
            max-height: 200px;
        }
    }

    .photo-preview .photo-size {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(40, 167, 69, 0.9);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    .btn-primary:hover {
        background-color: var(--primary-hover);
        border-color: var(--primary-hover);
    }

    .text-primary {
        color: var(--primary-color) !important;
    }

    .alert-info {
        background-color: rgba(83, 192, 202, 0.1);
        border-color: rgba(83, 192, 202, 0.3);
        color: var(--primary-color);
    }

    .progress-indicator {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 1.5rem 0;
        padding: 1rem;
        background: white;
        border-radius: 10px;
        border: 1px solid var(--border-color);
    }

    .progress-item {
        display: flex;
        align-items: center;
        color: #6c757d;
    }

    .progress-item.completed {
        color: var(--success-color);
    }

    .progress-item i {
        margin-right: 0.5rem;
    }

    /* Camera Modal Styles */
    .camera-preview {
        width: 100%;
        max-width: 500px;
        height: 300px;
        background: #000;
        border-radius: 10px;
        margin: 1rem auto;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.1rem;
        overflow: hidden;
    }

    #camera-video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .card-body {
            padding: 1.5rem !important;
        }

        .upload-section {
            padding: 1rem;
            margin: 1rem 0;
        }

        .tips-box {
            padding: 1rem;
        }

        .photo-upload-item {
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .upload-dropzone {
            padding: 1.5rem 1rem;
            min-height: 100px;
        }

        .upload-buttons {
            flex-direction: column;
            align-items: center;
        }

        .upload-buttons .btn {
            width: 100%;
            max-width: 200px;
        }

        .photo-preview img {
            height: 150px;
        }

        .photo-type-icon {
            width: 50px;
            height: 50px;
            font-size: 1.2rem;
        }

        .btn-lg {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }

        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 1rem;
        }

        .d-flex.justify-content-between h3 {
            order: -1;
        }

        .progress-indicator {
            flex-direction: column;
            gap: 0.5rem;
        }

        .camera-preview {
            height: 250px;
            max-width: 100%;
        }
    }

    @media (max-width: 576px) {
        .tips-box li {
            font-size: 0.85rem;
        }

        .upload-dropzone {
            padding: 1rem;
        }

        .photo-preview .remove-photo {
            width: 30px;
            height: 30px;
            font-size: 0.9rem;
        }

        .photo-type-description {
            font-size: 0.85rem;
        }

        .modal-dialog {
            margin: 1rem;
        }
    }
</style>
@endsection
@section('content')
<?php $currentStep = 5; ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="main-card">
            <div class="p-5 card-body">
                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <a href="{{ route('consultation.questions') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i> Back to Questions
                    </a>
                    <h3 class="mb-0 text-center">Upload Photos</h3>
                    <div style="width: 180px;" class="d-none d-md-block"></div>
                </div>

                <div class="text-center alert alert-info">
                    <p class="mb-0">Please upload the following photos to help us track your progress and ensure the best treatment plan</p>
                </div>

                <!-- Progress Indicator -->
                <div class="progress-indicator">
                    <div class="progress-item" id="side-progress">
                        <i class="fas fa-circle"></i>
                        <span>Side Body Photo</span>
                    </div>
                    <div class="progress-item" id="front-progress">
                        <i class="fas fa-circle"></i>
                        <span>Front Body Photo</span>
                    </div>
                    <div class="progress-item" id="scale-progress">
                        <i class="fas fa-circle"></i>
                        <span>Scale Weight Photo</span>
                    </div>
                </div>

                <!-- Tips Section -->
                <div class="tips-box">
                    <h6><i class="fas fa-camera me-2"></i>Tips for good photos</h6>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Ensure good lighting and clear visibility</li>
                        <li><i class="fas fa-check text-success me-2"></i>Stand straight and relaxed for body photos</li>
                        <li><i class="fas fa-check text-success me-2"></i>For side photo: Stand next to a door frame to help detect your height accurately</li>
                        <li><i class="fas fa-check text-success me-2"></i>Make sure the scale display is clearly readable</li>
                        <li><i class="fas fa-check text-success me-2"></i>Photos should be recent (taken within the last 7 days)</li>
                        <li><i class="fas fa-check text-success me-2"></i>Wear form-fitting clothes or underwear for accurate assessment</li>
                    </ul>
                </div>

                <!-- Upload Section -->
                <div class="upload-section">
                    <h5 class="mb-4 text-center text-primary">
                        <i class="fas fa-images me-2"></i>Upload & Take Pictures
                    </h5>

                    <div class="photo-upload-container">
                        <!-- Side Body Photo -->
                        <div class="photo-upload-item" id="side-photo-container">
                            <div class="photo-type-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <h6 class="photo-type-title">Side Body Photo</h6>
                            <p class="photo-type-description">Take a photo from your side showing your full body profile. Stand straight next to a door frame with arms at your sides.</p>

                            <!-- Example Preview Image -->
                            <div class="example-preview-container" id="side-example-preview">
                                <img src="{{ asset('front-end/assets/imgs/verification/side-body-photo.png') }}" alt="Side body photo example">
                                <p><i class="fas fa-info-circle me-1"></i>Example photo - Upload your actual side body photo</p>
                            </div>

                            <div class="upload-dropzone" id="side-photo-dropzone">
                                <i class="mb-2 fas fa-camera fa-2x text-muted"></i>
                                <p class="mb-2">Take a photo or upload from gallery</p>
                                <div class="upload-buttons">
                                    <button type="button" class="btn btn-primary btn-sm" id="take-side-photo-btn">
                                        <i class="fas fa-camera me-1"></i>Take Photo
                                    </button>
                                    <button type="button" class="btn btn-outline-primary btn-sm" id="upload-side-photo-btn">
                                        <i class="fas fa-upload me-1"></i>Upload Photo
                                    </button>
                                </div>
                                <input type="file" id="side-photo-upload" accept="image/*" style="display: none;">
                            </div>
                            <div id="side-photo-preview" style="display: none;"></div>
                        </div>

                        <!-- Front Body Photo -->
                        <div class="photo-upload-item" id="front-photo-container">
                            <div class="photo-type-icon">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <h6 class="photo-type-title">Front Body Photo</h6>
                            <p class="photo-type-description">Take a photo facing forward showing your full body. Stand straight and look directly at the camera.</p>

                            <!-- Example Preview Image -->
                            <div class="example-preview-container" id="front-example-preview">
                                <img src="{{ asset('front-end/assets/imgs/verification/front-body-photo.png') }}" alt="Front body photo example">
                                <p><i class="fas fa-info-circle me-1"></i>Example photo - Upload your actual front body photo</p>
                            </div>

                            <div class="upload-dropzone" id="front-photo-dropzone">
                                <i class="mb-2 fas fa-camera fa-2x text-muted"></i>
                                <p class="mb-2">Take a photo or upload from gallery</p>
                                <div class="upload-buttons">
                                    <button type="button" class="btn btn-primary btn-sm" id="take-front-photo-btn">
                                        <i class="fas fa-camera me-1"></i>Take Photo
                                    </button>
                                    <button type="button" class="btn btn-outline-primary btn-sm" id="upload-front-photo-btn">
                                        <i class="fas fa-upload me-1"></i>Upload Photo
                                    </button>
                                </div>
                                <input type="file" id="front-photo-upload" accept="image/*" style="display: none;">
                            </div>
                            <div id="front-photo-preview" style="display: none;"></div>
                        </div>

                        <!-- Scale Weight Photo -->
                        <div class="photo-upload-item" id="scale-photo-container">
                            <div class="photo-type-icon">
                                <i class="fas fa-weight"></i>
                            </div>
                            <h6 class="photo-type-title">Scale Weight Photo</h6>
                            <p class="photo-type-description">Take a clear photo of your weight display on the scale. Ensure the numbers are clearly visible and readable.</p>

                            <div class="upload-dropzone" id="scale-photo-dropzone">
                                <i class="mb-2 fas fa-camera fa-2x text-muted"></i>
                                <p class="mb-2">Take a photo or upload from gallery</p>
                                <div class="upload-buttons">
                                    <button type="button" class="btn btn-primary btn-sm" id="take-scale-photo-btn">
                                        <i class="fas fa-camera me-1"></i>Take Photo
                                    </button>
                                    <button type="button" class="btn btn-outline-primary btn-sm" id="upload-scale-photo-btn">
                                        <i class="fas fa-upload me-1"></i>Upload Photo
                                    </button>
                                </div>
                                <input type="file" id="scale-photo-upload" accept="image/*" style="display: none;">
                            </div>
                            <div id="scale-photo-preview" style="display: none;"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <button type="button" class="btn btn-success btn-lg" id="continue-to-next" disabled>
                        Continue <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Camera Modal -->
<div class="modal fade" id="cameraModal" tabindex="-1" aria-labelledby="cameraModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cameraModalLabel">Take Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="text-center modal-body">
                <div class="camera-preview">
                    <video id="camera-video" autoplay playsinline style="width: 100%; height: 100%; object-fit: cover;"></video>
                </div>
                <canvas id="camera-canvas" style="display: none;"></canvas>
                <p class="mt-2 mb-0 text-muted" id="camera-instructions">Position yourself according to the photo type requirements</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="capture-photo-btn">
                    <i class="fas fa-camera me-2"></i>Capture Photo
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let sidePhotoFile = null;
    let frontPhotoFile = null;
    let scalePhotoFile = null;
    let uploadedFiles = [];
    let stream = null;
    let currentPhotoType = null;
    let cameraSupported = false;

    // Photo types configuration
    const photoTypes = [
        { type: 'side', label: 'Side Body Photo', instruction: 'Stand sideways next to a door frame showing your full body profile for height measurement' },
        { type: 'front', label: 'Front Body Photo', instruction: 'Face the camera showing your full body' },
        { type: 'scale', label: 'Scale Weight Photo', instruction: 'Focus on the scale display showing your weight clearly' }
    ];

    // Image compression configuration
    const COMPRESSION_CONFIG = {
        maxWidth: 1920,          // Maximum width
        maxHeight: 1920,         // Maximum height
        quality: 0.8,            // JPEG quality (0.1 to 1.0)
        maxFileSizeKB: 600,      // Target max file size in KB (larger for body photos)
        format: 'image/jpeg'     // Output format
    };

    // Supported image types including HEIC
    const SUPPORTED_IMAGE_TYPES = [
        'image/jpeg',
        'image/jpg',
        'image/png',
        'image/gif',
        'image/webp',
        'image/heic',
        'image/heif'
    ];

    // HEIC CONVERSION FUNCTION
    async function convertHeicToJpeg(file) {
        return new Promise((resolve, reject) => {
            // Check if heic2any library is available
            if (typeof heic2any === 'undefined') {
                // Fallback: try to load heic2any library dynamically
                const script = document.createElement('script');
                script.src = 'https://cdn.jsdelivr.net/npm/heic2any@0.0.4/dist/heic2any.min.js';
                script.onload = () => {
                    convertWithHeic2any(file).then(resolve).catch(reject);
                };
                script.onerror = () => {
                    reject(new Error('HEIC conversion library not available. Please convert to JPEG and try again.'));
                };
                document.head.appendChild(script);
            } else {
                convertWithHeic2any(file).then(resolve).catch(reject);
            }
        });
    }

    async function convertWithHeic2any(file) {
        try {
            const convertedBlob = await heic2any({
                blob: file,
                toType: 'image/jpeg',
                quality: 0.8
            });

            // Convert blob to File
            const convertedFile = new File(
                [convertedBlob],
                file.name.replace(/\.(heic|heif)$/i, '.jpg'),
                { type: 'image/jpeg' }
            );

            return convertedFile;
        } catch (error) {
            throw new Error('Failed to convert HEIC image. Please try converting to JPEG first.');
        }
    }

    // Check if file is HEIC/HEIF
    function isHeicFile(file) {
        const heicExtensions = ['.heic', '.heif'];
        const heicMimeTypes = ['image/heic', 'image/heif'];

        const hasHeicExtension = heicExtensions.some(ext =>
            file.name.toLowerCase().endsWith(ext)
        );
        const hasHeicMimeType = heicMimeTypes.includes(file.type.toLowerCase());

        return hasHeicExtension || hasHeicMimeType;
    }

    // IMAGE COMPRESSION FUNCTIONS
    function compressImage(file, config = COMPRESSION_CONFIG) {
        return new Promise((resolve, reject) => {

            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            const img = new Image();

            img.onload = function() {
                try {
                    // Calculate new dimensions
                    const { width, height } = calculateDimensions(
                        img.width,
                        img.height,
                        config.maxWidth,
                        config.maxHeight
                    );

                    // Set canvas dimensions
                    canvas.width = width;
                    canvas.height = height;

                    // Enable image smoothing for better quality
                    ctx.imageSmoothingEnabled = true;
                    ctx.imageSmoothingQuality = 'high';

                    // Draw and compress
                    ctx.drawImage(img, 0, 0, width, height);

                    // Convert to blob with compression
                    canvas.toBlob(
                        (blob) => {
                            if (!blob) {
                                reject(new Error('Compression failed'));
                                return;
                            }

                            const originalSizeKB = file.size / 1024;
                            const compressedSizeKB = blob.size / 1024;
                            // If still too large, compress further
                            if (compressedSizeKB > config.maxFileSizeKB && config.quality > 0.3) {
                                const newConfig = {
                                    ...config,
                                    quality: Math.max(0.3, config.quality - 0.1)
                                };

                                const newFile = new File([blob], file.name, { type: config.format });
                                compressImage(newFile, newConfig).then(resolve).catch(reject);
                                return;
                            }

                            // Create compressed file
                            const compressedFile = new File(
                                [blob],
                                file.name.replace(/\.[^/.]+$/, '.jpg'),
                                { type: config.format }
                            );

                            resolve(compressedFile);
                        },
                        config.format,
                        config.quality
                    );

                } catch (error) {
                    reject(error);
                }
            };

            img.onerror = function() {
                reject(new Error('Failed to load image'));
            };

            // Load image
            const reader = new FileReader();
            reader.onload = (e) => img.src = e.target.result;
            reader.onerror = () => reject(new Error('Failed to read file'));
            reader.readAsDataURL(file);
        });
    }

    function calculateDimensions(originalWidth, originalHeight, maxWidth, maxHeight) {
        let { width, height } = { width: originalWidth, height: originalHeight };

        // Calculate scaling ratio
        const ratio = Math.min(maxWidth / width, maxHeight / height);

        if (ratio < 1) {
            width = Math.round(width * ratio);
            height = Math.round(height * ratio);
        }

        return { width, height };
    }

    // Initialize photo upload handlers
    photoTypes.forEach(photoType => {
        const uploadBtn = document.getElementById(`upload-${photoType.type}-photo-btn`);
        const takePhotoBtn = document.getElementById(`take-${photoType.type}-photo-btn`);
        const fileInput = document.getElementById(`${photoType.type}-photo-upload`);
        const dropzone = document.getElementById(`${photoType.type}-photo-dropzone`);

        // Set accept attribute to include HEIC files
        if (fileInput) {
            fileInput.accept = 'image/*,.heic,.heif';
        }

        // Upload button click
        uploadBtn.addEventListener('click', function() {
            // Clear the input value to allow re-upload of same file
            fileInput.value = '';
            fileInput.click();
        });

        // Take photo button click with permission check
        takePhotoBtn.addEventListener('click', async function() {
            currentPhotoType = photoType;

            // Check camera permission before opening modal
            try {
                await requestCameraPermission();
                openCameraModal();
            } catch (error) {
                console.error('Camera permission denied:', error);
                showToast('Camera access denied. Please allow camera permissions in your browser.', 'error');
            }
        });

        // File input change with validation
        fileInput.addEventListener('change', function(e) {
            if (e.target.files[0]) {
                validateAndHandlePhoto(e.target.files[0], photoType.type, photoType.label);
            }
        });

        // Enhanced drag and drop functionality
        dropzone.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });

        dropzone.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });

        dropzone.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                validateAndHandlePhoto(files[0], photoType.type, photoType.label);
            }
        });
    });

    // Request camera permission before opening modal
    async function requestCameraPermission() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            throw new Error('Camera not supported');
        }

        try {
            // Request permission first with minimal constraints
            const testStream = await navigator.mediaDevices.getUserMedia({
                video: {
                    width: { ideal: 640 },
                    height: { ideal: 480 }
                }
            });

            // Stop the test stream immediately
            testStream.getTracks().forEach(track => track.stop());
            cameraSupported = true;

            return true;
        } catch (error) {
            cameraSupported = false;
            throw error;
        }
    }

    // UPDATED: Validate photo before handling with HEIC support and enhanced checks
    async function validateAndHandlePhoto(file, type, label) {
        // Check if file exists and is not empty
        if (!file || file.size === 0) {
            showToast('Invalid file selected. Please choose a valid image file.', 'error');
            return;
        }

        // Enhanced file type validation including HEIC
        const isValidImageType = SUPPORTED_IMAGE_TYPES.some(mimeType =>
            file.type === mimeType
        );
        const hasValidImageExtension = /\.(jpg|jpeg|png|gif|webp|heic|heif)$/i.test(file.name);

        if (!isValidImageType && !hasValidImageExtension) {
            showToast('Please upload a valid image file (JPEG, PNG, GIF, WebP, or HEIC)', 'error');
            return;
        }

        // Check for PDF files specifically
        if (file.type === 'application/pdf') {
            showToast('PDF files are not allowed. Please upload an image file.', 'error');
            return;
        }

        // File size validation (minimum 1KB, maximum 25MB)
        if (file.size < 1024) {
            showToast('Image file is too small. Please select a proper image file.', 'error');
            return;
        }

        if (file.size > 25 * 1024 * 1024) { // 25MB max (increased for HEIC)
            showToast('Image file is too large. Maximum size is 25MB.', 'error');
            return;
        }

        // File name validation
        if (file.name.length > 255) {
            showToast('File name is too long. Please rename the file.', 'error');
            return;
        }

        try {
            // Show processing message
            const originalSizeKB = (file.size / 1024).toFixed(1);
            let processedFile = file;

            // Convert HEIC to JPEG if needed
            if (isHeicFile(file)) {
                showToast('Processing HEIC image...', 'info');
                try {
                    processedFile = await convertHeicToJpeg(file);
                    showToast('HEIC image converted successfully!', 'success');
                } catch (error) {
                    console.error('HEIC conversion error:', error);
                    showToast(error.message || 'Failed to convert HEIC image. Please try converting to JPEG first.', 'error');
                    return;
                }
            }

            // Compress the image (HEIC-converted or original)
            const compressedFile = await compressImage(processedFile);

            const compressedSizeKB = (compressedFile.size / 1024).toFixed(1);
            const compressionRatio = ((1 - compressedFile.size / file.size) * 100).toFixed(1);

            // Additional validation: Check if compressed image is valid
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    // Image loaded successfully, proceed with upload
                    if (img.width < 100 || img.height < 100) {
                        showToast('Image resolution is too low. Please upload a higher quality image.', 'error');
                        return;
                    }
                    handlePhotoUpload(compressedFile, type, label, e.target.result, compressedSizeKB);
                };
                img.onerror = function() {
                    showToast('Invalid image file after processing. Please select a different image.', 'error');
                };
                img.src = e.target.result;
            };
            reader.onerror = function() {
                showToast('Failed to read the processed image file. Please try again.', 'error');
            };
            reader.readAsDataURL(compressedFile);

        } catch (error) {
            console.error('Processing error:', error);
            showToast('Failed to process image. Please try again with a different image.', 'error');
        }
    }

    // Camera modal functions
    function openCameraModal() {
        const modal = new bootstrap.Modal(document.getElementById('cameraModal'));
        const modalTitle = document.getElementById('cameraModalLabel');
        const instructions = document.getElementById('camera-instructions');

        modalTitle.textContent = `Take ${currentPhotoType.label}`;
        instructions.textContent = currentPhotoType.instruction;

        modal.show();

        // Add event listener for when modal is shown
        document.getElementById('cameraModal').addEventListener('shown.bs.modal', function() {
            startCamera();
        }, { once: true });
    }

    // Enhanced camera startup with better error handling and mobile back camera support
    async function startCamera() {
        try {
            // Show loading state
            const video = document.getElementById('camera-video');
            video.style.display = 'none';

            const loadingDiv = document.createElement('div');
            loadingDiv.id = 'camera-loading';
            loadingDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i><p>Starting camera...</p>';
            loadingDiv.style.cssText = 'display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: white;';
            video.parentNode.insertBefore(loadingDiv, video);

            // Detect mobile device
            const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);

            // Use back camera for mobile devices (better for body photos)
            const constraints = {
                video: {
                    facingMode: isMobile ? { ideal: 'environment' } : 'user',
                    width: { ideal: 1280, max: 1920 },
                    height: { ideal: 720, max: 1080 },
                    aspectRatio: { ideal: 16/9 }
                }
            };

            try {
                stream = await navigator.mediaDevices.getUserMedia(constraints);
            } catch (backCameraError) {
                console.log('Back camera not available, trying front camera...');
                // Fallback to front camera
                const frontConstraints = {
                    video: {
                        facingMode: 'user',
                        width: { ideal: 1280, max: 1920 },
                        height: { ideal: 720, max: 1080 }
                    }
                };
                stream = await navigator.mediaDevices.getUserMedia(frontConstraints);
            }

            // Remove loading and show video
            const loading = document.getElementById('camera-loading');
            if (loading) loading.remove();

            video.srcObject = stream;
            video.style.display = 'block';

            // Enable capture button when video starts playing
            video.addEventListener('loadedmetadata', function() {
                document.getElementById('capture-photo-btn').disabled = false;
            }, { once: true });

        } catch (error) {
            console.error('Camera access failed:', error);

            // Remove loading
            const loading = document.getElementById('camera-loading');
            if (loading) loading.remove();

            // Show error message in video area
            const video = document.getElementById('camera-video');
            const errorDiv = document.createElement('div');
            errorDiv.innerHTML = `
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: white; text-align: center; padding: 1rem;">
                    <i class="mb-2 fas fa-exclamation-triangle fa-2x"></i>
                    <p>Camera access denied or not available</p>
                    <small>Please check camera permissions in your browser settings</small>
                </div>
            `;
            video.parentNode.insertBefore(errorDiv, video);

            // Disable capture button
            document.getElementById('capture-photo-btn').disabled = true;

            showToast('Camera access denied. Please allow camera permissions and try again.', 'error');
        }
    }

    // Stop camera with cleanup
    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(track => {
                track.stop();
            });
            stream = null;
        }

        // Reset video element
        const video = document.getElementById('camera-video');
        video.srcObject = null;
        video.style.display = 'block';

        // Remove any error messages
        const errorElements = video.parentNode.querySelectorAll('div:not([id])');
        errorElements.forEach(el => el.remove());

        // Reset capture button
        document.getElementById('capture-photo-btn').disabled = false;
    }

    // Enhanced photo capture with compression
    document.getElementById('capture-photo-btn').addEventListener('click', function() {
        if (!stream) {
            showToast('Camera is not ready. Please wait or try again.', 'error');
            return;
        }
        capturePhoto();
    });

    async function capturePhoto() {
        const video = document.getElementById('camera-video');
        const canvas = document.getElementById('camera-canvas');
        const context = canvas.getContext('2d');

        // Check if video is ready
        if (video.videoWidth === 0 || video.videoHeight === 0) {
            showToast('Camera is not ready. Please wait for the video to load.', 'error');
            return;
        }

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0);

        // Convert to blob with compression
        canvas.toBlob(async function(blob) {
            if (!blob || blob.size === 0) {
                showToast('Failed to capture photo. Please try again.', 'error');
                return;
            }

            try {
                const filename = `${currentPhotoType.type}-photo-${Date.now()}.jpg`;
                const file = new File([blob], filename, { type: 'image/jpeg' });
                // Compress the captured photo
                const compressedFile = await compressImage(file);
                const compressedSizeKB = (compressedFile.size / 1024).toFixed(1);

                // Convert compressed blob to data URL for preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    handlePhotoUpload(compressedFile, currentPhotoType.type, currentPhotoType.label, e.target.result, compressedSizeKB);
                };
                reader.readAsDataURL(compressedFile);

                // Close modal and stop camera
                const modal = bootstrap.Modal.getInstance(document.getElementById('cameraModal'));
                modal.hide();
                stopCamera();

            } catch (error) {
                console.error('Photo capture compression error:', error);
                showToast('Failed to process captured photo. Please try again.', 'error');
            }
        }, 'image/jpeg', 0.8); // Initial quality for camera capture
    }

    // UPDATED: Enhanced photo upload handler with file size display and example image hiding
    function handlePhotoUpload(file, type, label, dataUrl, fileSizeKB) {
        // Store file based on type
        if (type === 'side') {
            sidePhotoFile = file;
            // Hide example image for side photo
            const sideExample = document.getElementById('side-example-preview');
            if (sideExample) sideExample.style.display = 'none';
        } else if (type === 'front') {
            frontPhotoFile = file;
            // Hide example image for front photo
            const frontExample = document.getElementById('front-example-preview');
            if (frontExample) frontExample.style.display = 'none';
        } else if (type === 'scale') {
            scalePhotoFile = file;
        }

        // Update uploaded files array for backend
        const existingIndex = uploadedFiles.findIndex(f => f.name.includes(type));
        if (existingIndex !== -1) {
            uploadedFiles[existingIndex] = file;
        } else {
            uploadedFiles.push(file);
        }

        const previewContainer = document.getElementById(`${type}-photo-preview`);
        const photoContainer = document.getElementById(`${type}-photo-container`);
        const progressItem = document.getElementById(`${type}-progress`);

        previewContainer.innerHTML = `
            <div class="photo-preview">
                <img src="${dataUrl}" alt="${label}">
                <button type="button" class="remove-photo" onclick="removePhoto('${type}')">
                    <i class="fas fa-times"></i>
                </button>
                <div class="photo-status">
                    <i class="fas fa-check me-1"></i>Ready to Upload
                </div>
                <div class="photo-size">${fileSizeKB}KB</div>
            </div>
        `;

        previewContainer.style.display = 'block';
        photoContainer.classList.add('completed');
        progressItem.classList.add('completed');

        // Hide upload dropzone
        document.getElementById(`${type}-photo-dropzone`).style.display = 'none';

        checkAllPhotosUploaded();

    }

    // Remove photo function with example image restoration
    window.removePhoto = function(type) {
        const previewContainer = document.getElementById(`${type}-photo-preview`);
        const photoContainer = document.getElementById(`${type}-photo-container`);
        const progressItem = document.getElementById(`${type}-progress`);
        const dropzone = document.getElementById(`${type}-photo-dropzone`);
        const fileInput = document.getElementById(`${type}-photo-upload`);

        // Clear file input value to allow re-upload of same file
        fileInput.value = '';

        // Clear file based on type and show example image again
        if (type === 'side') {
            sidePhotoFile = null;
            // Show example image again
            const sideExample = document.getElementById('side-example-preview');
            if (sideExample) sideExample.style.display = 'block';
        } else if (type === 'front') {
            frontPhotoFile = null;
            // Show example image again
            const frontExample = document.getElementById('front-example-preview');
            if (frontExample) frontExample.style.display = 'block';
        } else if (type === 'scale') {
            scalePhotoFile = null;
        }

        // Remove from uploaded files array
        uploadedFiles = uploadedFiles.filter(file => !file.name.includes(type));

        // Reset UI
        previewContainer.style.display = 'none';
        previewContainer.innerHTML = '';
        photoContainer.classList.remove('completed');
        progressItem.classList.remove('completed');
        dropzone.style.display = 'flex';

        checkAllPhotosUploaded();
        showToast('Photo removed', 'info');
    };

    // Check if all photos are uploaded
    function checkAllPhotosUploaded() {
        const continueBtn = document.getElementById('continue-to-next');
        const allPhotosUploaded = sidePhotoFile && frontPhotoFile && scalePhotoFile;

        continueBtn.disabled = !allPhotosUploaded;

        if (allPhotosUploaded) {
            continueBtn.innerHTML = 'Continue <i class="fas fa-arrow-right ms-2"></i>';
        } else {
            const remainingCount = 3 - uploadedFiles.length;

        }

        return allPhotosUploaded;
    }

    // Enhanced continue button with better error handling
    document.getElementById('continue-to-next').addEventListener('click', async function() {
        if (!checkAllPhotosUploaded()) {
            showToast('Please upload all 3 required photos before continuing', 'error');
            return;
        }

        // Prepare form data with proper ordering
        const formData = new FormData();
        const orderedFiles = [sidePhotoFile, frontPhotoFile, scalePhotoFile];

        orderedFiles.forEach((file, index) => {
            if (file) {
                formData.append(`documents[${index}]`, file);
            }
        });

        setButtonLoading('continue-to-next', true);

        try {
            const response = await fetch('/api/consultation/upload-body-photos', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': getCSRFToken()
                },
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                showToast('All photos uploaded successfully! Redirecting...', 'success');
                setTimeout(() => {
                    window.location.href = '/consultation/products';
                }, 1500);
            } else {
                throw new Error(result.message || 'Upload failed');
            }
        } catch (error) {
            console.error('Upload error:', error);
            showToast(error.message || 'Upload failed. Please check your connection and try again.', 'error');
        } finally {
            setButtonLoading('continue-to-next', false);
        }
    });

    // Enhanced modal cleanup
    document.getElementById('cameraModal').addEventListener('hidden.bs.modal', function() {
        stopCamera();
    });

    // Helper functions
    function showToast(message, type = 'info') {
        // Create toast element if it doesn't exist
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            toastContainer.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999;';
            document.body.appendChild(toastContainer);
        }

        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'error' ? 'danger' : type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'info'} alert-dismissible fade show`;
        toast.style.cssText = 'margin-bottom: 10px; min-width: 300px;';
        toast.innerHTML = `
            ${message}
        `;

        toastContainer.appendChild(toast);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 5000);
    }

    function setButtonLoading(buttonId, loading) {
        const button = document.getElementById(buttonId);
        const removeButtons = document.querySelectorAll('.remove-photo');

        if (loading) {
            // Disable main button and show loading
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Uploading Photos...';

            // Disable all remove buttons during upload
            removeButtons.forEach(removeBtn => {
                removeBtn.disabled = true;
                removeBtn.style.opacity = '0.5';
                removeBtn.style.cursor = 'not-allowed';
            });

        } else {
            const allPhotosUploaded = checkAllPhotosUploaded();
            button.disabled = !allPhotosUploaded;

            if (allPhotosUploaded) {
                button.innerHTML = 'Continue <i class="fas fa-arrow-right ms-2"></i>';
            } else {
                const remainingCount = 3 - uploadedFiles.length;
                button.innerHTML = `Upload ${remainingCount} more photo(s) <i class="fas fa-upload ms-2"></i>`;
            }

            // Re-enable all remove buttons
            removeButtons.forEach(removeBtn => {
                removeBtn.disabled = false;
                removeBtn.style.opacity = '1';
                removeBtn.style.cursor = 'pointer';
            });
        }
    }

    function getCSRFToken() {
        const token = document.querySelector('meta[name="csrf-token"]');
        if (!token) {
            console.error('CSRF token not found');
            return '';
        }
        return token.getAttribute('content');
    }
});
</script>
@endsection
