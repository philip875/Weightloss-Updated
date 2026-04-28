<div class="col-lg-3 col-md-4 sidebar d-none d-md-block">
    <div class="patient-info patient-card">
        <div class="patient-header">
            <div class="patient-avatar-section">
                <div class="patient-avatar">
                @if (isset($orderDetails) && $orderDetails->customer && $orderDetails->customer->profilePhoto)
                    <img src="{{ asset('storage/' . $orderDetails->customer->profilePhoto->filepath) }}" alt="Patient"
                            class="avatar-img">
                @elseif(isset($user) && $user->profilePhoto)
                    <img src="{{ asset('storage/' . $user->profilePhoto->filepath) }}" alt="Patient"
                            class="avatar-img">
                @elseif(isset($orderDetails) && $orderDetails->customer && $orderDetails->customer->profile_photo_path)
                    <img src="{{ asset('storage/' . $orderDetails->customer->profile_photo_path) }}" alt="Patient"
                            class="avatar-img">
                @else
                    <img src="{{ asset('assets/images/errors-images/image-paceholder.png') }}" alt="Placeholder Image"
                            class="avatar-img">
                @endif
                </div>
                <div class="patient-details">
                    <h5 class="patient-name">{{ $orderDetails->customer->name ?? $user->name ?? 'Patient Name' }}</h5>
                    <div class="patient-id">
                        <i class="fas fa-id-card me-1"></i>Patient ID: {{ $user->id ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>

        @php
        // Initialize variables with default values
        $gender = '-';
        $height = '-';
        $weight = '-';
        $bmi = '-';
        $dob = '-';
        $pregnancy = 'Nil';
        $conditions = 'No record';
        $medications = 'No record';

        // Extract information from responses
        if (isset($responses) && $responses->count() > 0) {
            foreach ($responses as $response) {
                // Decode JSON answer_data
                $answerData = is_string($response->answer_data)
                    ? json_decode($response->answer_data, true)
                    : $response->answer_data;
                $questionText = $response->question_text;
                $questionType = $response->question_type;
                $questionId = $response->question_id;

                // Map responses to patient info fields
                if ($questionText == "Let's create your body profile" || $questionId == 1) {
                    $gender = isset($answerData['option_text']) ? $answerData['option_text'] : '-';
                } elseif ($questionText == 'Height (cm)' || $questionId == 3) {
                    $height = isset($answerData['value']) ? $answerData['value'] . 'cm' : '-';
                } elseif ($questionText == 'Weight (kg)' || $questionId == 2) {
                    $weight = isset($answerData['value']) ? $answerData['value'] . 'kg' : '-';
                } elseif ($questionText == 'BMI' || $questionId == 5) {
                    $bmi = isset($answerData['value']) ? $answerData['value'] : '-';
                } elseif ($questionText == 'What is your date of birth?' || $questionId == 4) {
                    if (isset($answerData['value']) && !empty($answerData['value'])) {
                        try {
                            $dateValue = $answerData['value'];
                            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $dateValue)) {
                                $dob = $dateValue;
                            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateValue)) {
                                $dob = \Carbon\Carbon::createFromFormat('Y-m-d', $dateValue)->format('d/m/Y');
                            } elseif (preg_match('/^\d{2}-\d{2}-\d{4}$/', $dateValue)) {
                                $dob = \Carbon\Carbon::createFromFormat('d-m-Y', $dateValue)->format('d/m/Y');
                            } else {
                                $dob = \Carbon\Carbon::parse($dateValue)->format('d/m/Y');
                            }
                        } catch (Exception $e) {
                            $dob = $answerData['value'];
                        }
                    } else {
                        $dob = '-';
                    }
                } elseif ($questionText == 'Are you pregnant, breastfeeding, or trying to conceive?') {
                    $pregnancy = isset($answerData['option_text']) ? $answerData['option_text'] : 'Nil';
                } elseif (stripos($questionText, 'diagnosed with any of these conditions') !== false || $questionId == 8) {
                    if (isset($answerData['selected_options']) && is_array($answerData['selected_options'])) {
                        $conditions = implode(', ', array_column($answerData['selected_options'], 'option_text'));
                    } else {
                        $conditions = 'None';
                    }
                } elseif ($questionText == 'Are you currently taking any medications or supplements?' || $questionId == 11) {
                    if (isset($answerData['selected_options']) && is_array($answerData['selected_options'])) {
                        $medications = implode(', ', array_column($answerData['selected_options'], 'option_text'));
                    } else {
                        $medications = 'None';
                    }
                }
            }
        }
        @endphp

        <div class="health-stats-section">
            <div class="stats-header">
                <h6 style="color: #45A9B6; font-weight: 600; margin-bottom: 1rem;">
                    <i class="fas fa-heartbeat me-2"></i>Health Information
                </h6>
            </div>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-venus-mars"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Gender</div>
                        <div class="stat-value">{{ $gender }}</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-weight"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Weight</div>
                        <div class="stat-value">{{ $user['initial_weight'] }}</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-ruler-vertical"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Height</div>
                        <div class="stat-value">{{ $user['height'] }}</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">BMI</div>
                        <div class="stat-value">{{ $user['bmi'] }}</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-birthday-cake"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Date of Birth</div>
                        <div class="stat-value">{{ $dob }}</div>
                    </div>
                </div>
                <div class="stat-item eligibility-item">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Eligibility</div>
                        <div class="stat-value">
                            <span class="eligibility-badge {{ $user['is_eligible'] ? 'eligible' : 'pending' }}">
                                {{ $user['is_eligible'] ? 'Eligible' : 'Under Review' }}
                            </span>
        </div>
        </div>
        </div>
        </div>
        </div>
    </div>

    <div class="accordion enhanced-accordion" id="patientAccordion">
        <!-- Enhanced Patient Information Section -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button enhanced-button" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    <div class="accordion-title">
                        <div class="title-left">
                            <i class="fas fa-user me-2"></i>
                            <span>Patient Information</span>
                        </div>
                        <div class="title-right">
                            <!-- No count for Patient Information -->
                        </div>
                    </div>
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#patientAccordion">
                <div class="accordion-body enhanced-body">
                    @if (isset($orderDetails) && $orderDetails->customer)
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Phone Number</div>
                                <div class="info-value">{{ $orderDetails->customer->phone ?? ($orderDetails->shippingDetails->phone_number ?? 'Not provided') }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Email Address</div>
                                <div class="info-value">{{ $orderDetails->customer->email ?? 'Not provided' }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Shipping Address</div>
                                <div class="info-value">
                                @if ($orderDetails->shippingDetails)
                                    {{ $orderDetails->shippingDetails->address_line1 }}
                                    @if ($orderDetails->shippingDetails->address_line2)
                                        , {{ $orderDetails->shippingDetails->address_line2 }}
                                    @endif
                                    , {{ $orderDetails->shippingDetails->city }}
                                    , {{ $orderDetails->shippingDetails->state }}
                                    , {{ $orderDetails->shippingDetails->postal_code }}
                                    , {{ $orderDetails->shippingDetails->country }}
                                @else
                                    {{ $orderDetails->customer->address ?? 'No shipping address provided' }}
                                @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="no-data-message">
                            <i class="fas fa-info-circle"></i>
                            <span>No patient information available.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Enhanced Patient Verification Images Section -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button enhanced-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    <div class="accordion-title">
                        <div class="title-left">
                            <i class="fas fa-id-card me-2"></i>
                            <span>Patient Verification</span>
                        </div>
                        <div class="title-right">
                            @php
                                $verificationFiles = isset($user) ? $user->getVerificationFiles() : collect([]);
                                $existingVerificationFiles = $verificationFiles->filter(function($file) {
                                    return \Storage::disk('public')->exists($file->filepath);
                                });
                            @endphp
                            <span class="file-count-badge">{{ $existingVerificationFiles->count() }}</span>
                        </div>
                    </div>
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#patientAccordion">
                <div class="accordion-body enhanced-body">
                    <!-- Enhanced Upload Button for Verification -->
                    <div class="upload-section">
                        <button class="upload-btn" onclick="openUploadModal('verification')">
                            <i class="fas fa-plus me-2"></i>Add Verification Documents
                        </button>
                    </div>

                    @if (isset($user) && $existingVerificationFiles->count() > 0)
                        @php
                            // Group files by document type
                            $groupedFiles = $existingVerificationFiles->groupBy(function ($file) {
                                return $file->meta_data['document_type'] ?? 'unknown';
                            });
                        @endphp

                        @foreach($groupedFiles as $documentType => $files)
                            <div class="mb-4">
                                <h6 class="mb-2 text-capitalize text-muted">
                                    {{ str_replace('_', ' ', $documentType) }}
                                    <span class="badge bg-secondary ms-1">{{ $files->count() }}</span>
                                </h6>
                                <div class="row row-cols-2 row-cols-md-2 g-2">
                                    @foreach($files as $file)
                                        <div class="col">
                                            <div class="p-2 border rounded shadow-sm position-relative media-item">
                                                <img src="{{ asset('storage/' . $file->filepath) }}"
                                                     alt="{{ $documentType }}"
                                                     class="rounded cursor-pointer img-fluid"
                                                     onclick="showImagePreview('{{ asset('storage/' . $file->filepath) }}', '{{ $documentType }}', '{{ $file->filename }}', '{{ $file->created_at ? $file->created_at->format('M d, Y H:i') : 'N/A' }}', {{ $file->id }})">

                                                @if($file->is_main)
                                                    <span class="top-0 p-1 position-absolute start-0">
                                                        <i class="fas fa-star text-warning" title="Main Image"></i>
                                                    </span>
                                                @endif

                                                <!-- Delete button -->
                                                <button class="top-0 p-1 m-1 position-absolute d-none end-0 btn btn-sm btn-danger"
                                                        onclick="deleteImage({{ $file->id }}, 'verification')"
                                                        title="Delete image">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>

                                                <div class="mt-1 text-center">
                                                    <small class="text-muted">{{ $file->getReadableSize() }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                    @else
                        <div class="text-center no-data-message text-muted">
                            <i class="mb-3 fas fa-id-card fa-3x"></i>
                            <p>No verification documents available.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Enhanced Body Profile Images Section -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button enhanced-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    <div class="accordion-title">
                        <div class="title-left">
                            <i class="fas fa-user-circle me-2"></i>
                            <span>Body Profile</span>
                        </div>
                        <div class="title-right">
                            @php
                                $bodyPhotos = isset($user) ? $user->getBodyPhotos() : collect([]);
                                $existingBodyPhotos = $bodyPhotos->filter(function($photo) {
                                    return \Storage::disk('public')->exists($photo->filepath);
                                });
                            @endphp
                            <span class="file-count-badge">{{ $existingBodyPhotos->count() }}</span>
                        </div>
                    </div>
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#patientAccordion">
                <div class="accordion-body enhanced-body">
                    <!-- Enhanced Upload Button for Body Photos -->
                    <div class="upload-section">
                        <button class="upload-btn" onclick="openUploadModal('body_photo')">
                            <i class="fas fa-plus me-2"></i>Add Body Photos
                        </button>
                    </div>

                    @if (isset($user) && $existingBodyPhotos->count() > 0)
                        @php
                            // Group files by photo type
                            $groupedPhotos = $existingBodyPhotos->groupBy(function ($file) {
                                return $file->meta_data['photo_type'] ?? 'unknown';
                            });
                        @endphp

                        @foreach($groupedPhotos as $photoType => $photos)
                            <div class="mb-4">
                                <h6 class="mb-2 text-capitalize text-muted">
                                    {{ str_replace('_', ' ', $photoType) }}
                                    <span class="badge bg-secondary ms-1">{{ $photos->count() }}</span>
                                </h6>
                                <div class="row row-cols-2 row-cols-md-2 g-2">
                                    @foreach($photos as $photo)
                                        <div class="col">
                                            <div class="p-2 border rounded shadow-sm position-relative media-item">
                                                <img src="{{ asset('storage/' . $photo->filepath) }}"
                                                     alt="{{ $photoType }}"
                                                     class="rounded cursor-pointer img-fluid"
                                                     onclick="showImagePreview('{{ asset('storage/' . $photo->filepath) }}', '{{ $photoType }}', '{{ $photo->filename }}', '{{ $photo->created_at ? $photo->created_at->format('M d, Y H:i') : 'N/A' }}', {{ $photo->id }})">

                                                @if($photo->is_main)
                                                    <span class="top-0 p-1 position-absolute start-0">
                                                        <i class="fas fa-star text-warning" title="Main Image"></i>
                                                    </span>
                                                @endif

                                                <!-- Delete button -->
                                                <button class="top-0 p-1 m-1 position-absolute d-none end-0 btn btn-sm btn-danger"
                                                        onclick="deleteImage({{ $photo->id }}, 'body_photo')"
                                                        title="Delete image">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>

                                                <div class="mt-1 text-center">
                                                    <small class="text-muted">{{ $photo->getReadableSize() }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                    @else
                        <div class="text-center no-data-message text-muted">
                            <i class="mb-3 fas fa-user fa-3x"></i>
                            <p>No body profile photos available.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
<!-- Enhanced Order List -->
<div class="accordion-item">
    <h2 class="accordion-header" id="headingFour">
        <button class="accordion-button enhanced-button collapsed" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
            <div class="accordion-title">
                <div class="title-left">
                    <i class="fas fa-shopping-bag me-2"></i>
                    <span>Order List</span>
                </div>
                <div class="title-right">
                    <span class="file-count-badge">{{ count($orderlist) }}</span>
                </div>
            </div>
        </button>
    </h2>
    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#patientAccordion">
        <div class="accordion-body enhanced-body">
            @forelse($orderlist as $order)
                <div class="order-item-card">
                    <div class="order-info">
                        <div class="order-number">
                            <i class="fas fa-receipt me-2"></i>Order #{{ $order->order_number }}
                        </div>
                        <div class="order-date d-none">
                            {{ $order->created_at ? $order->created_at->format('M d, Y') : 'N/A' }}
                        </div>
                    </div>
                    <div class="order-action">
                        <a href="{{ route('orders.view', $order->id) }}" class="view-btn">
                            <i class="fas fa-eye me-1"></i>View
                        </a>
                    </div>
                </div>
            @empty
                <div class="no-data-message">
                    <i class="fas fa-box-open"></i>
                    <span>No orders available at the moment.</span>
                </div>
            @endforelse
        </div>
    </div>
</div>


    </div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">Upload Images</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="uploadForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="uploadType" name="upload_type" value="">

                        <div class="mb-3">
                            <label for="fileInput" class="form-label">Select Images</label>
                            <input type="file" class="form-control" id="fileInput" name="documents[]"
                                   multiple accept="image/*,.heic,.heif" required>
                            <div class="form-text">You can select multiple images. Supported formats: JPEG, PNG, WebP, HEIC</div>
                        </div>

                        <div class="mb-3">
                            <label for="imageType" class="form-label">Image Type</label>
                            <select class="form-select" id="imageType" name="image_type" required>
                                <!-- Options will be populated by JavaScript -->
                            </select>
                        </div>

                        <div id="filePreview" class="mb-3"></div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="uploadBtn" onclick="uploadImages()">
                        <i class="fas fa-upload me-1"></i>Upload
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imagePreviewModalLabel">Image Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="text-center modal-body">
                    <img id="previewImage" src="" alt="Preview" class="mb-3 rounded img-fluid">

                </div>

            </div>
        </div>
    </div>

    <script>
        let currentImageId = null;
        let currentImageType = null;

        function openUploadModal(type) {
            currentImageType = type;
            document.getElementById('uploadType').value = type;

            const imageTypeSelect = document.getElementById('imageType');
            imageTypeSelect.innerHTML = '';

            if (type === 'verification') {
                const options = [
                    { value: 'id_front', label: 'ID Front' },
                    { value: 'id_back', label: 'ID Back' },
                    { value: 'selfie_photo', label: 'Selfie Photo' },
                    { value: 'additional', label: 'Additional Document' }
                ];
                options.forEach(option => {
                    imageTypeSelect.innerHTML += `<option value="${option.value}">${option.label}</option>`;
                });
            } else if (type === 'body_photo') {
                const options = [
                    { value: 'side_body', label: 'Side Body' },
                    { value: 'front_body', label: 'Front Body' },
                    { value: 'scale_weight', label: 'Scale/Weight' },
                    { value: 'back_body', label: 'Back Body' },
                    { value: 'progress', label: 'Progress Photo' },
                    { value: 'additional', label: 'Additional Photo' }
                ];
                options.forEach(option => {
                    imageTypeSelect.innerHTML += `<option value="${option.value}">${option.label}</option>`;
                });
            }

            const modal = new bootstrap.Modal(document.getElementById('uploadModal'));
            modal.show();
        }

        function uploadImages() {
            const form = document.getElementById('uploadForm');
            const formData = new FormData(form);
            const uploadBtn = document.getElementById('uploadBtn');

            // Clear any existing chat file inputs to prevent interference
            const chatFileInputs = document.querySelectorAll('#fileInput:not(#uploadModal #fileInput)');
            chatFileInputs.forEach(input => {
                if (input.value) {
                    input.value = '';
                }
            });

            // Add the selected image types for each file
            const files = document.getElementById('fileInput').files;
            const selectedType = document.getElementById('imageType').value;

            for (let i = 0; i < files.length; i++) {
                if (currentImageType === 'verification') {
                    formData.append('document_types[]', selectedType);
                } else {
                    formData.append('photo_types[]', selectedType);
                }
            }

            uploadBtn.disabled = true;
            uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Uploading...';

            const endpoint = currentImageType === 'verification'
                ? '/api/consultation/upload-verification'
                : '/api/consultation/upload-body-photos';

            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Images uploaded successfully!', 'success');
                    bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
                    location.reload(); // Refresh to show new images
                } else {
                    showToast(data.message || 'Upload failed', 'error');
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                showToast('Upload failed. Please try again.', 'error');
            })
            .finally(() => {
                uploadBtn.disabled = false;
                uploadBtn.innerHTML = '<i class="fas fa-upload me-1"></i>Upload';
            });
        }

        function deleteImage(imageId, type) {
            if (confirm('Are you sure you want to delete this image?')) {
                // For now, show a message that delete functionality needs backend implementation
                showToast('Delete functionality requires backend implementation', 'error');

                // Uncomment when routes are added:
                /*
                const endpoint = type === 'verification'
                    ? `/api/verification/documents/${imageId}`
                    : `/api/body-photos/${imageId}`;

                fetch(endpoint, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Image deleted successfully!', 'success');
                        location.reload();
                    } else {
                        showToast(data.message || 'Delete failed', 'error');
                    }
                })
                .catch(error => {
                    console.error('Delete error:', error);
                    showToast('Delete failed. Please try again.', 'error');
                });
                */
            }
        }

        function showImagePreview(imageSrc, type = '', filename = '', date = '', imageId = null) {
            const previewImage = document.getElementById('previewImage');
            const imageTypeSpan = document.getElementById('imageType');
            const imageFilename = document.getElementById('imageFilename');
            const imageDate = document.getElementById('imageDate');

            previewImage.src = imageSrc;
            imageTypeSpan.textContent = type ? type.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()) : '-';
            imageFilename.textContent = filename || 'Unknown';
            imageDate.textContent = date || 'Unknown';

            currentImageId = imageId;

            const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
            modal.show();
        }

        function deleteCurrentImage() {
            if (currentImageId) {
                deleteImage(currentImageId, currentImageType);
                bootstrap.Modal.getInstance(document.getElementById('imagePreviewModal')).hide();
            }
        }

        function showToast(message, type) {
            const toastContainer = document.getElementById('toast-container') || createToastContainer();
            const toastId = 'toast-' + Date.now();
            const toastClass = type === 'success' ? 'bg-success' : 'bg-danger';
            const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';

            const toastHTML = `
                <div id="${toastId}" class="toast ${toastClass} text-white" role="alert">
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

        // File input change handler for preview
        document.getElementById('fileInput').addEventListener('change', function(e) {
            const files = e.target.files;
            const preview = document.getElementById('filePreview');
            preview.innerHTML = '';

            if (files.length > 0) {
                preview.innerHTML = `<strong>Selected ${files.length} file(s):</strong><br>`;
                Array.from(files).forEach(file => {
                    preview.innerHTML += `<small class="text-muted">${file.name} (${(file.size/1024).toFixed(1)}KB)</small><br>`;
                });
            }
        });
    </script>
</div>

<style>
/* Enhanced Patient Sidebar Styles */
.sidebar {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 20px rgba(69, 169, 182, 0.1);
    border: 1px solid rgba(69, 169, 182, 0.1);
}

.patient-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(69, 169, 182, 0.08);
    border: 1px solid rgba(69, 169, 182, 0.1);
    margin-bottom: 1.5rem;
}

.patient-header {
    margin-bottom: 1.5rem;
}

.patient-avatar-section {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.patient-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid #45A9B6;
    box-shadow: 0 4px 8px rgba(69, 169, 182, 0.2);
}

.avatar-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.patient-details {
    flex: 1;
}

.patient-name {
    color: #45A9B6;
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 0.25rem;
}

.patient-id {
    color: #666;
    font-size: 0.9rem;
}

.health-stats-section {
    background: linear-gradient(135deg, rgba(69, 169, 182, 0.02) 0%, rgba(69, 169, 182, 0.05) 100%);
    border-radius: 8px;
    padding: 1rem;
    border-left: 4px solid #45A9B6;
}

.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.75rem;
}

.stat-item {
    background: white;
    border-radius: 8px;
    padding: 0.75rem;
    border: 1px solid rgba(69, 169, 182, 0.1);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    min-height: 60px; /* Fixed height for alignment */
}

.stat-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(69, 169, 182, 0.15);
    border-color: #45A9B6;
}

.stat-icon {
    width: 32px;
    height: 32px;
    background: #45A9B6;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    flex-shrink: 0; /* Prevent icon from shrinking */
}

.stat-content {
    flex: 1;
}

.stat-label {
    color: #666;
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
}

.stat-value {
    color: #45A9B6;
    font-weight: 600;
    font-size: 0.9rem;
}

.eligibility-badge.eligible {
    background-color: #28a745;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
}

.eligibility-badge.pending {
    background-color: #ffc107;
    color: #45A9B6;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
}

/* Enhanced Accordion Styles */
.enhanced-accordion {
    border: none;
}

.accordion-item {
    border: none;
    margin-bottom: 0.75rem;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(69, 169, 182, 0.05);
}

.enhanced-button {
    background: linear-gradient(135deg, #45A9B6 0%, #45A9B6 100%);
    color: white;
    border: none;
    padding: 1rem 1.25rem;
    font-weight: 600;
    transition: all 0.3s ease;
    text-align: left !important;
    display: flex !important;
    align-items: center !important;
    width: 100%;
    justify-content: space-between !important;
}

.enhanced-button:hover {
    background: linear-gradient(135deg, #45A9B6 0%, #45A9B6 100%);
    color: white;
    opacity: 0.9;
}

.enhanced-button:not(.collapsed) {
    background: linear-gradient(135deg, #45A9B6 0%, #45A9B6 100%);
    color: white;
}

.accordion-title {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    width: 100% !important;
    text-align: left !important;
}

.title-left {
    display: flex !important;
    align-items: center !important;
    flex: 1 !important;
    text-align: left !important;
}

.title-right {
    display: flex !important;
    align-items: center !important;
    margin-left: auto !important;
}

/* Override Bootstrap accordion button styles */
.accordion-button {
    text-align: left !important;
    justify-content: space-between !important;
}

.accordion-button::after {
    margin-left: auto !important;
}

.file-count-badge {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
}

.enhanced-body {
    background: white;
    padding: 1.25rem;
    border-top: 1px solid rgba(69, 169, 182, 0.1);
}

.info-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(69, 169, 182, 0.1);
    min-height: 50px; /* Fixed height for alignment */
}

.info-item:last-child {
    border-bottom: none;
}

.info-icon {
    width: 32px;
    height: 32px;
    background: #45A9B6;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    flex-shrink: 0; /* Prevent icon from shrinking */
}

.info-content {
    flex: 1;
}

.info-label {
    color: #666;
    font-size: 0.85rem;
    margin-bottom: 0.25rem;
}

.info-value {
    color: #45A9B6;
    font-weight: 500;
    font-size: 0.9rem;
}

.upload-section {
    margin-bottom: 1rem;
}

.upload-btn {
    background: #45A9B6;
    color: white;
    border: none;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
    width: 100%;
}

.upload-btn:hover {
    background: #45A9B6;
    color: white;
    opacity: 0.9;
    transform: translateY(-1px);
}

.order-item-card {
    background: white;
    border: 1px solid rgba(69, 169, 182, 0.1);
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 0.75rem;
    transition: all 0.3s ease;
    display: flex;
    justify-content: space-between;
    align-items: center;
    min-height: 60px; /* Fixed height for alignment */
}

.order-item-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(69, 169, 182, 0.15);
    border-color: #45A9B6;
}

.order-info {
    flex: 1;
}

.order-number {
    color: #45A9B6;
    font-weight: 600;
    font-size: 0.95rem;
    margin-bottom: 0.25rem;
}

.order-date {
    color: #666;
    font-size: 0.8rem;
}

.view-btn {
    background: #45A9B6;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.view-btn:hover {
    background: #45A9B6;
    color: white;
    opacity: 0.9;
    transform: translateY(-1px);
}

.no-data-message {
    text-align: center;
    padding: 2rem;
    color: #666;
}

.no-data-message i {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    color: #45A9B6;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .patient-avatar-section {
        flex-direction: column;
        text-align: center;
    }
}
</style>
