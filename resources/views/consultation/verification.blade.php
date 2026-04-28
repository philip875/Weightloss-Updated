@extends('consultation.layout')

@section('title', 'Identity Verification - myBMI Consultation')

@section('additional-styles')
<style>
    :root {
        --primary-color: #53C0CA;
        --primary-hover: #47a8b2;
        --success-color: #28a745;
        --danger-color: #dc3545;
        --warning-color: #ffc107;
        --light-bg: #f8f9fa;
        --border-color: #e9ecef;
    }

    .verification-section {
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
        margin: 1rem 0;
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
        margin-bottom: 0.5rem;
        color: var(--primary-color);
        font-size: 0.9rem;
    }

    .upload-dropzone {
        border: 3px dashed var(--border-color);
        border-radius: 15px;
        padding: 2rem 1rem;
        text-align: center;
        background: var(--light-bg);
        transition: all 0.3s ease;
        cursor: pointer;
        margin: 1rem 0;
        min-height: 150px;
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

    .file-preview {
        position: relative;
        margin-bottom: 1rem;
        border-radius: 10px;
        overflow: hidden;
    }

    .file-preview img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px solid var(--success-color);
    }

    .file-preview .remove-file {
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

    .file-preview .file-type {
        position: absolute;
        bottom: 10px;
        left: 10px;
        background: rgba(0,0,0,0.8);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .selfie-guidelines {
        background: rgba(83, 192, 202, 0.05);
        border: 1px solid rgba(83, 192, 202, 0.2);
        border-radius: 10px;
        padding: 1.5rem;
        margin: 1rem 0;
    }

    .selfie-guidelines h6 {
        color: var(--primary-color);
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .selfie-guidelines ul {
        margin-bottom: 0;
    }

    .selfie-guidelines li {
        margin-bottom: 0.5rem;
        color: var(--primary-color);
        font-size: 0.9rem;
    }

    .camera-preview {
        width: 100%;
        max-width: 400px;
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

    .camera-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
    }

    .selfie-upload-zone {
        border: 3px dashed var(--border-color);
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
        background: var(--light-bg);
        transition: all 0.3s ease;
        margin: 1rem 0;
        min-height: 120px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .selfie-upload-zone:hover {
        border-color: var(--primary-color);
        background: rgba(83, 192, 202, 0.05);
    }

    .selfie-upload-zone.dragover {
        border-color: var(--primary-color);
        background: rgba(83, 192, 202, 0.1);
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

    /* Camera Modal Styles */
    #camera-video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
    }

    /* Mobile Camera Recording Styles */
    .camera-permission-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        z-index: 10;
    }

    .camera-controls {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 12px 16px;
    }

    #camera-video {
        transform: scaleX(-1); /* Mirror effect for front camera */
    }

    #camera-video.back-camera {
        transform: scaleX(1); /* No mirror for back camera */
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .card-body {
            padding: 1.5rem !important;
        }

        .verification-section {
            padding: 1rem;
            margin: 1rem 0;
        }

        .tips-box, .selfie-guidelines {
            padding: 1rem;
        }

        .upload-dropzone, .selfie-upload-zone {
            padding: 1.5rem 1rem;
            min-height: 120px;
        }

        .upload-buttons {
            flex-direction: column;
            align-items: center;
        }

        .upload-buttons .btn {
            width: 100%;
            max-width: 200px;
        }

        .file-preview img {
            height: 150px;
        }

        .camera-preview {
            height: 250px;
            max-width: 100%;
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
    }

    @media (max-width: 576px) {
        .tips-box li, .selfie-guidelines li {
            font-size: 0.85rem;
        }

        .upload-dropzone, .selfie-upload-zone {
            padding: 1rem;
        }

        .file-preview .remove-file {
            width: 30px;
            height: 30px;
            font-size: 0.9rem;
        }

        .modal-dialog {
            margin: 1rem;
        }
    }
</style>
@endsection

@section('content')
<?php $currentStep = 3; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="main-card">
            <div class="p-5 card-body">
                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <a href="{{ route('consultation.bmi') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i> Back to BMI
                    </a>
                    <h3 class="mb-0 text-center">Identity Verification</h3>
                    <div style="width: 180px;" class="d-none d-md-block"></div>
                </div>

                <div class="text-center alert alert-info">
                    <p class="mb-0">For your security and to comply with regulations, we need to verify your identity</p>
                </div>

                <!-- ID Document Upload Section -->
                <div class="verification-section">
                    <h5 class="mb-3 text-primary">
                        <i class="fas fa-id-card me-2"></i>Upload Your ID Documents
                    </h5>

                    <div class="tips-box">
                        <h6><i class="fas fa-lightbulb me-2"></i>Tips for successful verification</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Use a valid government-issued ID (passport, driving license, or national ID card)</li>
                            <li><i class="fas fa-check text-success me-2"></i>Ensure all four corners of your ID are visible in the photo</li>
                            <li><i class="fas fa-check text-success me-2"></i>Make sure the text on your ID is clearly readable</li>
                            <li><i class="fas fa-check text-success me-2"></i>Use good lighting and avoid glare or shadows</li>
                            <li><i class="fas fa-check text-success me-2"></i>Hold your device steady when taking photos</li>
                        </ul>
                    </div>

                    <!-- Front ID Upload -->
                    <div class="mb-4">
                        <h6 class="mb-3">Front of ID Document</h6>
                        <div class="upload-dropzone" id="front-id-dropzone">
                            <i class="mb-3 fas fa-id-card fa-3x text-muted"></i>
                            <p class="mb-2">Take a photo or upload from gallery</p>
                            <div class="upload-buttons">
                                <button type="button" class="btn btn-primary btn-sm" id="take-front-id-btn">
                                    <i class="fas fa-camera me-1"></i>Take Photo
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="upload-front-id-btn">
                                    <i class="fas fa-upload me-1"></i>Upload Photo
                                </button>
                            </div>
                            <input type="file" id="front-id-upload" accept="image/*" style="display: none;">
                        </div>
                        <div class="mt-3 uploaded-files" id="front-id-preview" style="display: none;"></div>
                    </div>

                    <!-- Back ID Upload -->
                    <div class="mb-4">
                        <h6 class="mb-3">Back of ID Document</h6>
                        <div class="upload-dropzone" id="back-id-dropzone">
                            <i class="mb-3 fas fa-id-card fa-3x text-muted"></i>
                            <p class="mb-2">Take a photo or upload from gallery</p>
                            <div class="upload-buttons">
                                <button type="button" class="btn btn-primary btn-sm" id="take-back-id-btn">
                                    <i class="fas fa-camera me-1"></i>Take Photo
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="upload-back-id-btn">
                                    <i class="fas fa-upload me-1"></i>Upload Photo
                                </button>
                            </div>
                            <input type="file" id="back-id-upload" accept="image/*" style="display: none;">
                        </div>
                        <div class="mt-3 uploaded-files" id="back-id-preview" style="display: none;"></div>
                    </div>
                </div>

                <!-- Selfie Section -->
                <div class="verification-section">
                    <h5 class="mb-3 text-primary">
                        <i class="fas fa-user-circle me-2"></i>Take a Selfie
                    </h5>

                    <div class="selfie-guidelines">
                        <h6><i class="fas fa-camera me-2"></i>Selfie Guidelines</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Look directly at the camera</li>
                            <li><i class="fas fa-check text-success me-2"></i>Ensure good lighting on your face</li>
                            <li><i class="fas fa-check text-success me-2"></i>Remove glasses, hats, or face coverings</li>
                            <li><i class="fas fa-check text-success me-2"></i>Keep a neutral expression</li>
                            <li><i class="fas fa-check text-success me-2"></i>Hold the camera steady</li>
                        </ul>
                    </div>

                    <div class="text-center">
                        <div class="camera-preview" id="camera-preview">
                            <p>Take a selfie or upload from gallery</p>
                        </div>

                        <div class="selfie-upload-zone" id="selfie-dropzone">
                            <i class="mb-2 fas fa-user-circle fa-2x text-muted"></i>
                            <p class="mb-2">Take a selfie or upload from gallery</p>
                            <div class="upload-buttons">
                                <button type="button" class="btn btn-success btn-sm" id="take-selfie-btn">
                                    <i class="fas fa-camera me-1"></i>Take Selfie
                                </button>
                                <button type="button" class="btn btn-outline-success btn-sm" id="upload-selfie-btn">
                                    <i class="fas fa-upload me-1"></i>Upload Selfie
                                </button>
                            </div>
                            <input type="file" id="selfie-upload" accept="image/*" style="display: none;">
                        </div>
                    </div>

                    <div class="mt-4 uploaded-files" id="selfie-preview" style="display: none;"></div>
                </div>

                <div class="mt-4 text-center">
                    <button type="button" class="btn btn-success btn-lg" id="continue-to-bmi" disabled>
                        Next <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Camera Modal -->
<div class="modal fade" id="cameraModal" tabindex="-1" aria-labelledby="cameraModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cameraModalLabel">Take Photo</h5>
               <button type="button" class="btn btn-sm" data-bs-dismiss="modal" aria-label="Close">
  <i class="fas fa-times"></i>
</button>
            </div>
            <div class="text-center modal-body">
                <!-- Camera Controls for Mobile -->
                <div class="camera-controls mb-3" id="cameraControls" style="display: none;">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">
                            <i class="fas fa-camera me-1"></i>Camera: <span id="currentCameraLabel">Front</span>
                        </span>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="switchCameraBtn">
                            <i class="fas fa-sync-alt me-1"></i>Switch Camera
                        </button>
                    </div>
                </div>

                <div class="camera-preview position-relative">
                    <video id="camera-video" autoplay playsinline style="width: 100%; height: 100%; object-fit: cover;"></video>
                    <!-- Camera permission overlay -->
                    <div id="cameraPermissionOverlay" class="camera-permission-overlay" style="display: none;">
                        <div class="text-center text-white">
                            <i class="fas fa-camera" style="font-size: 48px; margin-bottom: 16px;"></i>
                            <h6>Camera Access Required</h6>
                            <p class="small">Please allow camera access to take photos</p>
                            <button type="button" class="btn btn-primary btn-sm" id="requestCameraPermissionBtn">
                                <i class="fas fa-camera me-1"></i>Allow Camera
                            </button>
                        </div>
                    </div>
                </div>
                <canvas id="camera-canvas" style="display: none;"></canvas>
                <p class="mt-2 mb-0 text-muted" id="camera-instructions">Position your document or face according to the guidelines</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary cancle-button" data-bs-dismiss="modal" >Cancel</button>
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
    let frontIdFile = null;
    let backIdFile = null;
    let selfieFile = null;
    let stream = null;
    let uploadedFiles = [];
    let currentUploadType = null;
    let cameraPermissionGranted = false;

    // Mobile camera support
    let availableCameras = [];
    let currentCameraIndex = 0;
    let currentFacingMode = 'user'; // 'user' for front, 'environment' for back
    let isMobileDevice = false;

    // Upload types configuration
    const uploadTypes = [
        { type: 'front-id', label: 'Front ID', instruction: 'Position your ID document with all corners visible and text readable' },
        { type: 'back-id', label: 'Back ID', instruction: 'Position the back of your ID document clearly in the frame' },
        { type: 'selfie', label: 'Selfie', instruction: 'Look directly at the camera with good lighting on your face' }
    ];

    // Image compression configuration
    const COMPRESSION_CONFIG = {
        maxWidth: 1920,          // Maximum width
        maxHeight: 1920,         // Maximum height
        quality: 0.8,            // JPEG quality (0.1 to 1.0)
        maxFileSizeKB: 500,      // Target max file size in KB
        format: 'image/jpeg'     // Output format
    };

    // Supported image types including HEIC
    const SUPPORTED_IMAGE_TYPES = [
        'image/jpeg',
        'image/jpg',
        'image/png',
        'image/webp',
        'image/heic',
        'image/heif'
    ];

    // Setup all upload handlers
    uploadTypes.forEach(uploadType => {
        // Upload button handlers
        const uploadBtn = document.getElementById(`upload-${uploadType.type}-btn`);
        const takePhotoBtn = document.getElementById(`take-${uploadType.type}-btn`);
        const fileInput = document.getElementById(`${uploadType.type}-upload`);
        const dropzone = document.getElementById(`${uploadType.type}-dropzone`);

        // Set accept attribute to include HEIC files
        if (fileInput) {
            fileInput.accept = 'image/*,.heic,.heif';
        }

        // Upload button click
        if (uploadBtn) {
            uploadBtn.addEventListener('click', function() {
                fileInput.click();
            });
        }

        // Take photo button click
        if (takePhotoBtn) {
            takePhotoBtn.addEventListener('click', async function() {
                currentUploadType = uploadType;

                // Check camera permissions before opening modal
                const hasPermission = await checkCameraPermission();
                if (hasPermission) {
                    openCameraModal();
                } else {
                    showCameraPermissionError();
                }
            });
        }

        // File input change
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                if (e.target.files[0]) {
                    handleFileUpload(e.target.files[0], uploadType.type, uploadType.label);
                }
            });
        }

        // Drag and drop functionality
        if (dropzone) {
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
                    handleFileUpload(files[0], uploadType.type, uploadType.label);
                }
            });
        }
    });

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

                            console.log(`Compression: ${originalSizeKB.toFixed(1)}KB → ${compressedSizeKB.toFixed(1)}KB`);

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

    // Mobile device detection
    isMobileDevice = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ||
                    ('ontouchstart' in window) ||
                    (navigator.maxTouchPoints > 0);

    // Mobile camera helper functions
    async function getAvailableCameras() {
        try {
            const devices = await navigator.mediaDevices.enumerateDevices();
            availableCameras = devices.filter(device => device.kind === 'videoinput');

            // Sort cameras: front camera first, then back camera
            availableCameras.sort((a, b) => {
                const aLabel = a.label.toLowerCase();
                const bLabel = b.label.toLowerCase();

                if (aLabel.includes('front') || aLabel.includes('user')) return -1;
                if (bLabel.includes('front') || bLabel.includes('user')) return 1;
                if (aLabel.includes('back') || aLabel.includes('environment')) return 1;
                if (bLabel.includes('back') || aLabel.includes('environment')) return -1;

                return 0;
            });

            console.log('Available cameras:', availableCameras);
        } catch (error) {
            console.error('Error getting cameras:', error);
            availableCameras = [];
        }
    }

    function getMobileVideoConstraints() {
        const baseConstraints = {};

        if (isMobileDevice) {
            baseConstraints.video = {
                facingMode: currentFacingMode,
                width: { ideal: 1280, max: 1920 },
                height: { ideal: 720, max: 1080 },
                frameRate: { ideal: 30, max: 60 }
            };
        } else {
            baseConstraints.video = {
                width: { ideal: 1280 },
                height: { ideal: 720 },
                facingMode: 'user'
            };
        }

        return baseConstraints;
    }

    async function switchCamera() {
        if (availableCameras.length <= 1) {
            showToast('Only one camera available', 'info');
            return;
        }

        try {
            // Stop current stream
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }

            // Switch to next camera
            currentCameraIndex = (currentCameraIndex + 1) % availableCameras.length;

            // Update facing mode based on camera
            const currentCamera = availableCameras[currentCameraIndex];
            if (currentCamera.label.toLowerCase().includes('back') ||
                currentCamera.label.toLowerCase().includes('environment')) {
                currentFacingMode = 'environment';
            } else {
                currentFacingMode = 'user';
            }

            // Get new stream
            const constraints = getMobileVideoConstraints();
            stream = await navigator.mediaDevices.getUserMedia(constraints);

            // Update video preview
            const video = document.getElementById('camera-video');
            if (video) {
                video.srcObject = stream;
                video.className = currentFacingMode === 'user' ? '' : 'back-camera';
            }

            updateCameraLabel();
            showToast(`Switched to ${currentFacingMode === 'user' ? 'front' : 'back'} camera`, 'success');
        } catch (error) {
            console.error('Error switching camera:', error);
            showToast('Failed to switch camera', 'error');
        }
    }

    function updateCameraLabel() {
        const currentCameraLabel = document.getElementById('currentCameraLabel');
        if (currentCameraLabel) {
            currentCameraLabel.textContent = currentFacingMode === 'user' ? 'Front' : 'Back';
        }
    }

    async function requestCameraPermission() {
        try {
            await openCameraModal();
        } catch (error) {
            console.error('Error requesting camera permission:', error);
            showToast('Camera permission denied', 'error');
        }
    }

    // Check camera permission
    async function checkCameraPermission() {
        try {
            // Check if getUserMedia is supported
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                showToast('Camera not supported in this browser', 'error');
                return false;
            }

            // Check current permission status
            if (navigator.permissions) {
                const permission = await navigator.permissions.query({ name: 'camera' });

                if (permission.state === 'denied') {
                    return false;
                }

                if (permission.state === 'granted') {
                    cameraPermissionGranted = true;
                    return true;
                }
            }

            // Try to get camera access to check permission
            try {
                const testStream = await navigator.mediaDevices.getUserMedia({
                    video: { width: { ideal: 640 }, height: { ideal: 480 } }
                });

                // Stop the test stream immediately
                testStream.getTracks().forEach(track => track.stop());
                cameraPermissionGranted = true;
                return true;
            } catch (error) {
                console.error('Camera permission test failed:', error);
                return false;
            }
        } catch (error) {
            console.error('Permission check failed:', error);
            return false;
        }
    }

    // Show camera permission error
    function showCameraPermissionError() {
        const errorMessage = `
            <div class="alert alert-warning" role="alert">
                <h6><i class="fas fa-exclamation-triangle me-2"></i>Camera Access Required</h6>
                <p class="mb-2">Please allow camera access to take photos. You can:</p>
                <ul class="mb-2">
                    <li>Click the camera icon in your browser's address bar and allow access</li>
                    <li>Go to browser settings and enable camera for this website</li>
                    <li>Use the "Upload Photo" button to select from gallery instead</li>
                </ul>
                <button type="button" class="btn btn-sm btn-primary" onclick="this.closest('.alert').remove(); location.reload();">
                    <i class="fas fa-refresh me-1"></i>Try Again
                </button>
            </div>
        `;

        // Show error in the appropriate upload zone
        const dropzone = document.getElementById(`${currentUploadType.type}-dropzone`);
        const existingAlert = dropzone.parentElement.querySelector('.alert');
        if (existingAlert) existingAlert.remove();

        dropzone.insertAdjacentHTML('afterend', errorMessage);

        showToast('Camera access denied. Please enable camera permissions or upload from gallery.', 'error');
    }

    // Camera functionality
    function openCameraModal() {
        const modal = new bootstrap.Modal(document.getElementById('cameraModal'));
        const modalTitle = document.getElementById('cameraModalLabel');
        const instructions = document.getElementById('camera-instructions');
        const cameraControls = document.getElementById('cameraControls');
        const cameraPermissionOverlay = document.getElementById('cameraPermissionOverlay');

        modalTitle.textContent = `Take ${currentUploadType.label}`;
        instructions.textContent = currentUploadType.instruction;

        // Show camera permission overlay initially
        if (cameraPermissionOverlay) {
            cameraPermissionOverlay.style.display = 'flex';
        }

        modal.show();
        startCamera();
    }

    // Start camera
    async function startCamera() {
        const video = document.getElementById('camera-video');
        const captureBtn = document.getElementById('capture-photo-btn');
        const cameraControls = document.getElementById('cameraControls');
        const cameraPermissionOverlay = document.getElementById('cameraPermissionOverlay');

        try {
            // Show loading state
            video.style.background = '#000';
            video.innerHTML = '<div style="color: white; text-align: center; line-height: 300px;">Loading camera...</div>';
            captureBtn.disabled = true;

            // Get available cameras first
            await getAvailableCameras();

            // Use mobile-optimized constraints
            const constraints = getMobileVideoConstraints();

            // For selfies, default to front camera; for documents, default to back camera
            if (currentUploadType.type === 'selfie') {
                currentFacingMode = 'user';
            } else {
                currentFacingMode = 'environment';
            }

            // Update constraints with proper facing mode
            constraints.video.facingMode = currentFacingMode;

            stream = await navigator.mediaDevices.getUserMedia(constraints);
            video.srcObject = stream;
            video.className = currentFacingMode === 'user' ? '' : 'back-camera';

            // Hide permission overlay and show camera controls on mobile
            if (cameraPermissionOverlay) {
                cameraPermissionOverlay.style.display = 'none';
            }

            if (isMobileDevice && availableCameras.length > 1 && cameraControls) {
                cameraControls.style.display = 'block';
                updateCameraLabel();
            }

            // Enable capture button when video loads
            video.addEventListener('loadedmetadata', function() {
                captureBtn.disabled = false;
            });

        } catch (error) {
            console.error('Camera start error:', error);

            // Try fallback with any available camera
            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 1280, min: 640 },
                        height: { ideal: 720, min: 480 }
                    }
                });
                video.srcObject = stream;

                video.addEventListener('loadedmetadata', function() {
                    captureBtn.disabled = false;
                });

            } catch (fallbackError) {
                console.error('Fallback camera error:', fallbackError);
                video.innerHTML = '<div style="color: red; text-align: center; line-height: 300px; padding: 20px;">Camera unavailable. Please use upload option instead.</div>';
                captureBtn.disabled = true;

                if (cameraPermissionOverlay) {
                    cameraPermissionOverlay.style.display = 'flex';
                }

                setTimeout(() => {
                    bootstrap.Modal.getInstance(document.getElementById('cameraModal')).hide();
                    showCameraPermissionError();
                }, 2000);
            }
        }
    }

    // Stop camera
    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }
        const video = document.getElementById('camera-video');
        video.srcObject = null;
    }

    // Capture photo
    document.getElementById('capture-photo-btn').addEventListener('click', function() {
        capturePhoto();
    });

    function capturePhoto() {
        const video = document.getElementById('camera-video');
        const canvas = document.getElementById('camera-canvas');
        const context = canvas.getContext('2d');

        // Validate video is ready
        if (!video.videoWidth || !video.videoHeight) {
            showToast('Camera not ready. Please wait and try again.', 'error');
            return;
        }

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        // Clear canvas first
        context.clearRect(0, 0, canvas.width, canvas.height);
        context.drawImage(video, 0, 0);

        // Validate canvas has content
        const imageData = context.getImageData(0, 0, canvas.width, canvas.height);
        const isBlank = imageData.data.every((pixel, index) => {
            // Check if all pixels are black (empty) or white (blank)
            return index % 4 !== 3 && (pixel === 0 || pixel === 255);
        });

        if (isBlank) {
            showToast('Unable to capture image. Please ensure camera is working and try again.', 'error');
            return;
        }

        // Convert to blob with compression
        canvas.toBlob(function(blob) {
            if (!blob || blob.size === 0) {
                showToast('Failed to capture image. Please try again.', 'error');
                return;
            }

            const filename = `${currentUploadType.type}-${Date.now()}.jpg`;
            const file = new File([blob], filename, { type: 'image/jpeg' });

            // Additional file size validation
            if (file.size < 1000) { // Less than 1KB is likely empty
                showToast('Captured image is too small. Please try again.', 'error');
                return;
            }

            handleFileUpload(file, currentUploadType.type, currentUploadType.label);

            // Close modal and stop camera
            bootstrap.Modal.getInstance(document.getElementById('cameraModal')).hide();
            stopCamera();
        }, 'image/jpeg', 0.8); // Apply compression to camera captures too
    }

    // UPDATED FILE UPLOAD HANDLER WITH HEIC SUPPORT AND COMPRESSION
    async function handleFileUpload(file, type, label) {
        if (!file) {
            showToast('No file selected', 'error');
            return;
        }

        // Enhanced file type validation including HEIC
        const isValidImageType = SUPPORTED_IMAGE_TYPES.some(mimeType =>
            file.type === mimeType
        );
        const hasValidImageExtension = /\.(jpg|jpeg|png|webp|heic|heif)$/i.test(file.name);

        if (!isValidImageType && !hasValidImageExtension) {
            showToast('Please upload a valid image file (JPEG, PNG, WebP, or HEIC)', 'error');
            return;
        }

        // Simple size check
        if (file.size < 1000) {
            showToast('Image file is too small. Please upload a valid image.', 'error');
            return;
        }

        if (file.size > 20 * 1024 * 1024) { // 25MB max
            showToast('Image file is too large. Please upload an image smaller than 20MB.', 'error');
            return;
        }

        try {
            // Show processing progress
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

            // Compress the image
            const compressedFile = await compressImage(processedFile);

            const compressedSizeKB = (compressedFile.size / 1024).toFixed(1);
            const compressionRatio = ((1 - compressedFile.size / file.size) * 100).toFixed(1);

            console.log(`Image processed: ${originalSizeKB}KB → ${compressedSizeKB}KB (${compressionRatio}% reduction)`);

            // Store compressed file
            if (type === 'front-id') {
                frontIdFile = compressedFile;
            } else if (type === 'back-id') {
                backIdFile = compressedFile;
            } else if (type === 'selfie') {
                selfieFile = compressedFile;
            }

            // Update uploaded files array
            const existingIndex = uploadedFiles.findIndex(f => f.name.includes(type));
            if (existingIndex !== -1) {
                uploadedFiles[existingIndex] = compressedFile;
            } else {
                uploadedFiles.push(compressedFile);
            }

            // Display preview
            const reader = new FileReader();
            reader.onload = function(e) {
                displayImagePreview(e.target.result, type, label, compressedSizeKB);
            };
            reader.readAsDataURL(compressedFile);
        } catch (error) {
            console.error('Processing error:', error);
            showToast('Failed to process image. Please try again.', 'error');
        }
    }

    // Updated display function with file size info
    function displayImagePreview(imageSrc, type, label, fileSizeKB) {
        const previewContainer = document.getElementById(type + '-preview');

        previewContainer.innerHTML = `
            <div class="file-preview">
                <img src="${imageSrc}" alt="${label}" style="max-width: 100%; height: auto;">
                <button type="button" class="remove-file" onclick="removeFile('${type}')">
                    <i class="fas fa-times"></i>
                </button>
                <div class="file-type">${label}</div>
                <div class="file-size">${fileSizeKB}KB</div>
            </div>
        `;
        previewContainer.style.display = 'block';

        if (type === 'selfie') {
            const cameraPreview = document.getElementById('camera-preview');
            cameraPreview.innerHTML = `<img src="${imageSrc}" alt="Selfie" style="width: 100%; height: 100%; object-fit: cover;">`;
            document.getElementById('selfie-dropzone').style.display = 'none';
        } else {
            document.getElementById(type + '-dropzone').style.display = 'none';
        }

        checkAllUploaded();
    }

    // Remove file
    window.removeFile = function(type, fileIndex) {
        if (type === 'front-id') {
            frontIdFile = null;
            document.getElementById('front-id-preview').style.display = 'none';
            document.getElementById('front-id-dropzone').style.display = 'flex';
        } else if (type === 'back-id') {
            backIdFile = null;
            document.getElementById('back-id-preview').style.display = 'none';
            document.getElementById('back-id-dropzone').style.display = 'flex';
        } else if (type === 'selfie') {
            selfieFile = null;
            document.getElementById('selfie-preview').style.display = 'none';
            document.getElementById('camera-preview').innerHTML = '<p>Take a selfie or upload from gallery</p>';
            document.getElementById('selfie-dropzone').style.display = 'flex';
        }

        // Remove from uploaded files array
        if (fileIndex >= 0 && fileIndex < uploadedFiles.length) {
            uploadedFiles.splice(fileIndex, 1);
        }

        checkAllUploaded();
    };

    // Check if all files are uploaded
    function checkAllUploaded() {
        const continueBtn = document.getElementById('continue-to-bmi');
        if (frontIdFile && backIdFile && selfieFile) {
            continueBtn.disabled = false;
        } else {
            continueBtn.disabled = true;
        }
    }

    // Continue button with compressed files
    document.getElementById('continue-to-bmi').addEventListener('click', async function() {
        if (uploadedFiles.length === 0) {
            showToast('Please upload at least one document', 'error');
            return;
        }

        const formData = new FormData();
        uploadedFiles.forEach((file, index) => {
            formData.append(`documents[${index}]`, file);
        });

        setButtonLoading('continue-to-bmi', true);

        try {
            const response = await fetch('/api/consultation/upload-verification', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': getCSRFToken()
                },
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                showToast('Documents uploaded successfully!', 'success');
                window.location.href = '/consultation/questions';
            } else {
                throw new Error(result.message || 'Upload failed');
            }
        } catch (error) {
            showToast(error.message || 'Upload failed. Please try again.', 'error');
        } finally {
            setButtonLoading('continue-to-bmi', false);
        }
    });

    // Mobile camera switching event listeners
    document.getElementById('switchCameraBtn')?.addEventListener('click', switchCamera);
    document.getElementById('requestCameraPermissionBtn')?.addEventListener('click', requestCameraPermission);

    // Clean up camera when modal is closed
    document.getElementById('cameraModal').addEventListener('hidden.bs.modal', function() {
        stopCamera();
        // Reset camera state
        currentCameraIndex = 0;
        currentFacingMode = 'user';
        availableCameras = [];
    });

    // Helper functions
    function showToast(message, type) {
        // Enhanced toast implementation
        const toastContainer = document.getElementById('toast-container') || createToastContainer();

        const toastId = 'toast-' + Date.now();
        const toastClass = type === 'success' ? 'bg-success' : type === 'error' ? 'bg-danger' : 'bg-info';
        const iconClass = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-triangle' : 'fa-info-circle';

        const toastHTML = `
            <div id="${toastId}" class="toast ${toastClass} text-white" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-body">
                    <i class="fas ${iconClass} me-2"></i>${message}
                </div>
            </div>
        `;

        toastContainer.insertAdjacentHTML('beforeend', toastHTML);
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement, { delay: 4000 });

        toast.show();

        toastElement.addEventListener('hidden.bs.toast', function() {
            toastElement.remove();
        });
    }

    function createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
        return container;
    }

    function setButtonLoading(buttonId, loading) {
        const button = document.getElementById(buttonId);
        const cancelButtons = document.querySelectorAll('.remove-file');

        if (loading) {
            // Disable main button and show loading
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Uploading...';

            // Disable all cancel buttons during upload
            cancelButtons.forEach(cancelBtn => {
                cancelBtn.disabled = true;
                cancelBtn.style.opacity = '0.5';
                cancelBtn.style.cursor = 'not-allowed';
            });

        } else {
            // Re-enable main button
            button.disabled = !(frontIdFile && backIdFile && selfieFile);
            button.innerHTML = 'Next <i class="fas fa-arrow-right ms-2"></i>';

            // Re-enable all cancel buttons
            cancelButtons.forEach(cancelBtn => {
                cancelBtn.disabled = false;
                cancelBtn.style.opacity = '1';
                cancelBtn.style.cursor = 'pointer';
            });
        }
    }

    function getCSRFToken() {
        return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    }
});
</script>
@endsection
