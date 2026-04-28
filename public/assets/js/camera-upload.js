/**
 * Camera Upload Functionality for Consultation Reorder
 * Separate JavaScript file for camera access and photo capture
 */

let currentStream = null;
let currentPhotoType = null;
let capturedImageData = null;

/**
 * Open camera modal for specific photo type
 * @param {string} photoType - 'body-photos' or 'verification'
 */
function openCamera(photoType) {
    currentPhotoType = photoType;
    const modal = new bootstrap.Modal(document.getElementById('cameraModal'));
    modal.show();

    // Reset modal state
    resetCameraModal();
}

/**
 * Reset camera modal to initial state
 */
function resetCameraModal() {
    const video = document.getElementById('camera-video');
    const canvas = document.getElementById('camera-canvas');
    const preview = document.getElementById('camera-preview');
    const capturedImage = document.getElementById('captured-image');

    // Hide video and preview
    video.style.display = 'none';
    preview.style.display = 'none';
    // Reset buttons
    document.getElementById('start-camera-btn').style.display = 'inline-block';
    document.getElementById('capture-btn').style.display = 'none';
    document.getElementById('retake-btn').style.display = 'none';
    document.getElementById('save-photo-btn').style.display = 'none';

    // Clear any existing image
    capturedImage.src = '';
    capturedImageData = null;

    // Stop any existing stream
    if (currentStream) {
        currentStream.getTracks().forEach(track => track.stop());
        currentStream = null;
    }
}

/**
 * Start camera stream
 */
async function startCamera() {
    try {
        // Request camera access
        currentStream = await navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: 'user', // Front camera
                width: { ideal: 1280 },
                height: { ideal: 720 }
            }
        });

        const video = document.getElementById('camera-video');
        video.srcObject = currentStream;
        video.style.display = 'block';

        // Update buttons
        document.getElementById('start-camera-btn').style.display = 'none';
        document.getElementById('capture-btn').style.display = 'inline-block';

        // Show success message
        showNotification('Camera started successfully!', 'success');

    } catch (error) {
        console.error('Error accessing camera:', error);
        showNotification('Unable to access camera. Please check permissions.', 'error');

        // Reset buttons
        document.getElementById('start-camera-btn').style.display = 'inline-block';
        document.getElementById('capture-btn').style.display = 'none';
    }
}

/**
 * Capture photo from camera stream
 */
function capturePhoto() {
    const video = document.getElementById('camera-video');
    const canvas = document.getElementById('camera-canvas');
    const preview = document.getElementById('camera-preview');
    const capturedImage = document.getElementById('captured-image');

    // Set canvas dimensions - limit to reasonable size
    let width = video.videoWidth;
    let height = video.videoHeight;
    const maxDimension = 1280;

    if (width > maxDimension || height > maxDimension) {
        const ratio = Math.min(maxDimension / width, maxDimension / height);
        width = Math.floor(width * ratio);
        height = Math.floor(height * ratio);
    }

    canvas.width = width;
    canvas.height = height;

    // Draw video frame to canvas with better quality
    const context = canvas.getContext('2d');
    context.imageSmoothingEnabled = true;
    context.imageSmoothingQuality = 'high';
    context.drawImage(video, 0, 0, width, height);

    // Convert canvas to blob with compression
    canvas.toBlob(function(blob) {
        // Create object URL for preview
        const imageUrl = URL.createObjectURL(blob);
        capturedImage.src = imageUrl;

        // Store image data
        capturedImageData = {
            blob: blob,
            url: imageUrl,
            type: currentPhotoType
        };

        // Show preview and update buttons
        preview.style.display = 'block';
        document.getElementById('capture-btn').style.display = 'none';
        document.getElementById('retake-btn').style.display = 'inline-block';
        document.getElementById('save-photo-btn').style.display = 'inline-block';

        // Stop camera stream
        if (currentStream) {
            currentStream.getTracks().forEach(track => track.stop());
            currentStream = null;
        }

        video.style.display = 'none';

        const sizeMB = (blob.size / (1024 * 1024)).toFixed(2);
        showNotification(`Photo captured! Size: ${sizeMB} MB`, 'success');
    }, 'image/jpeg', 0.75);
}

/**
 * Retake photo
 */
function retakePhoto() {
    // Reset preview
    document.getElementById('camera-preview').style.display = 'none';
    document.getElementById('captured-image').src = '';
    capturedImageData = null;

    // Restart camera
    startCamera();
}

/**
 * Save captured photo
 */
function savePhoto() {
    if (!capturedImageData) {
        showNotification('No photo to save!', 'error');
        return;
    }

    try {
        // Create a File object from the blob
        const file = new File([capturedImageData.blob], `camera_photo_${Date.now()}.jpg`, {
            type: 'image/jpeg'
        });

        // Create a FileList-like object
        const fileList = {
            0: file,
            length: 1,
            item: function(index) {
                return index === 0 ? file : null;
            }
        };

        // Handle the file upload using existing function
        handleFileUpload(fileList, currentPhotoType);

        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('cameraModal'));
        modal.hide();

        showNotification('Photo saved successfully!', 'success');

    } catch (error) {
        console.error('Error saving photo:', error);
        showNotification('Error saving photo. Please try again.', 'error');
    }
}

/**
 * Show notification message
 * @param {string} message - Notification message
 * @param {string} type - 'success' or 'error'
 */
function showNotification(message, type = 'success') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';

    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

    // Add to page
    document.body.appendChild(notification);

    // Auto remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 3000);
}

/**
 * Check camera permissions and availability
 */
function checkCameraSupport() {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        console.warn('Camera API not supported');
        return false;
    }
    return true;
}

// Initialize camera support check when page loads
document.addEventListener('DOMContentLoaded', function() {
    if (!checkCameraSupport()) {
        // Hide camera buttons if not supported
        document.querySelectorAll('[onclick*="openCamera"]').forEach(button => {
            button.style.display = 'none';
        });
    }
});

// Clean up camera stream when modal is hidden
document.getElementById('cameraModal').addEventListener('hidden.bs.modal', function() {
    if (currentStream) {
        currentStream.getTracks().forEach(track => track.stop());
        currentStream = null;
    }

    // Clean up object URLs
    if (capturedImageData && capturedImageData.url) {
        URL.revokeObjectURL(capturedImageData.url);
    }

    resetCameraModal();
});
