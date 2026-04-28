// Fix image preview and selfie camera functionality without adding new styles
function initializeIDVerification() {
    // Initialize file upload previews
    initializeFileUploads();

    // Initialize webcam functionality
    initializeWebcam();
}

// Handle file uploads and previews
function initializeFileUploads() {
    const fileInputs = document.querySelectorAll('.id-upload-input');

    fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const fileNameElement = this.parentElement.querySelector('.file-name');
            const previewElement = this.parentElement.querySelector('.upload-preview');

            if (this.files && this.files[0]) {
                // Update file name display
                fileNameElement.textContent = this.files[0].name;

                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Clear previous preview
                    previewElement.innerHTML = '';

                    // Create image element
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.classList.add('img-fluid');

                    // Add image to preview container
                    previewElement.appendChild(img);
                    previewElement.classList.remove('d-none');
                };

                // Read the image file
                reader.readAsDataURL(this.files[0]);
            } else {
                // Reset to default if no file selected
                fileNameElement.textContent = 'No file selected';
                previewElement.innerHTML = '';
                previewElement.classList.add('d-none');
            }
        });
    });
}

// Handle webcam functionality
function initializeWebcam() {
    const startWebcamBtn = document.getElementById('start-webcam');
    const captureWebcamBtn = document.getElementById('capture-webcam');
    const retakePhotoBtn = document.getElementById('retake-photo');
    const webcamElement = document.getElementById('webcam-element');
    const selfiePreview = document.getElementById('selfie-preview');
    const selfieData = document.getElementById('selfie-data');

    let stream = null;

    // Start webcam button
    if (startWebcamBtn) {
        startWebcamBtn.addEventListener('click', function() {
            // Request access to webcam
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(function(mediaStream) {
                    stream = mediaStream;
                    webcamElement.srcObject = stream;
                    webcamElement.classList.remove('d-none');
                    startWebcamBtn.classList.add('d-none');
                    captureWebcamBtn.classList.remove('d-none');
                    selfiePreview.classList.add('d-none');
                })
                .catch(function(error) {
                    console.error('Error accessing webcam:', error);
                    alert('Unable to access your camera. Please make sure you have granted permission or try using a different browser.');
                });
        });
    }

    // Capture photo button
    if (captureWebcamBtn) {
        captureWebcamBtn.addEventListener('click', function() {
            // Create a canvas element to capture the image
            const canvas = document.createElement('canvas');
            canvas.width = webcamElement.videoWidth;
            canvas.height = webcamElement.videoHeight;

            // Draw the video frame onto the canvas
            const context = canvas.getContext('2d');
            context.drawImage(webcamElement, 0, 0, canvas.width, canvas.height);

            // Convert the canvas to a data URL and save it
            const dataUrl = canvas.toDataURL('image/png');
            selfieData.value = dataUrl;

            // Display the captured image
            selfiePreview.innerHTML = '';
            const img = document.createElement('img');
            img.src = dataUrl;
            img.classList.add('img-fluid');
            selfiePreview.appendChild(img);

            // Update UI
            webcamElement.classList.add('d-none');
            selfiePreview.classList.remove('d-none');
            captureWebcamBtn.classList.add('d-none');
            retakePhotoBtn.classList.remove('d-none');

            // Hide error message if it was displayed
            document.getElementById('selfie-error').style.display = 'none';

            // Stop webcam stream
            if (stream) {
                stream.getTracks().forEach(track => {
                    track.stop();
                });
            }
        });
    }

    // Retake photo button
    if (retakePhotoBtn) {
        retakePhotoBtn.addEventListener('click', function() {
            // Reset selfie data
            selfieData.value = '';

            // Reset UI to initial state
            retakePhotoBtn.classList.add('d-none');
            startWebcamBtn.classList.remove('d-none');
            selfiePreview.classList.add('d-none');
        });
    }
}

// Update validateIDVerification function to include selfie validation
function validateIDVerification() {
    const verificationForm = document.getElementById('step-verification');
    let isValid = true;

    // Validate ID upload
    const idFrontInput = document.getElementById('id-front');
    const idBackInput = document.getElementById('id-back');

    if (!idFrontInput.files || idFrontInput.files.length === 0) {
        document.getElementById('id-front-error').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('id-front-error').style.display = 'none';
    }

    if (!idBackInput.files || idBackInput.files.length === 0) {
        document.getElementById('id-back-error').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('id-back-error').style.display = 'none';
    }

    // Validate selfie
    const selfieData = document.getElementById('selfie-data');
    if (!selfieData.value) {
        document.getElementById('selfie-error').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('selfie-error').style.display = 'none';
    }

    // If valid, proceed to products step
    if (isValid) {
        // Show loading indicator
        const continueButton = verificationForm.querySelector('button[onclick="validateIDVerification()"]');
        if (continueButton) {
            continueButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            continueButton.disabled = true;
        }

        // Simulate verification process
        setTimeout(() => {
            nextStep('products');
            if (continueButton) {
                continueButton.innerHTML = 'Continue';
                continueButton.disabled = false;
            }
        }, 1500);
    }
}

// Initialize everything when DOM is loaded but don't add custom styles
document.addEventListener("DOMContentLoaded", function() {
    // Make sure verification is in the step flow but don't modify existing visibility
    if (stepNames) {
        stepNames.verification = "ID Verification";
    }

    // Initialize verification if the step exists
    if (document.getElementById('step-verification')) {
        initializeIDVerification();

        // Override the back button in verification step
        const verificationBackButton = document.querySelector('#step-verification .btn-secondary');
        if (verificationBackButton) {
            verificationBackButton.onclick = function() {
                // Go back to account step
                prevStep('verification');
                return false;
            };
        }
    }
});

// Make sure all necessary functions are exposed to the global scope
window.validateIDVerification = validateIDVerification;
window.initializeIDVerification = initializeIDVerification;
