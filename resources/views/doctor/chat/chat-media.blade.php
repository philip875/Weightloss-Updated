{{-- Left Sidebar - Media Details --}}
<div class="col-lg-2 col-md-12 d-flex flex-column">
    <div class="media-panel h-100">
        <div class="media-panel-header">
            <i class="fas fa-images me-2"></i>
            Media & Documents
        </div>
        <div class="media-panel-content">
            @if(!empty($userMediaFiles))
                {{-- Chat Media Files with Horizontal Scroll --}}
                @php
                    $chatMediaFiles = collect($userMediaFiles)->where('category', 'Chat Media');
                @endphp

                @if($chatMediaFiles->isNotEmpty())
                    <div class="mb-3 media-category">
                        <h6 class="mb-2 fw-bold text-muted">
                            <i class="fas fa-comments me-1"></i>
                            Chat Media
                        </h6>
                        <div class="horizontal-scroll-container">
                            <div class="horizontal-media-list">
                                @foreach($chatMediaFiles as $media)
                                    <div class="horizontal-media-item"
                                         onclick="openMediaPreview('{{ asset($media['file_path']) }}', '{{ $media['file_type'] }}', '{{ $media['label'] }}')">
                                        @if(str_starts_with($media['file_type'], 'image/'))
                                            <img src="{{ asset($media['file_path']) }}"
                                                 alt="{{ $media['label'] }}" class="horizontal-media-thumbnail">
                                        @elseif(str_starts_with($media['file_type'], 'video/'))
                                            <div class="horizontal-media-thumbnail bg-secondary d-flex align-items-center justify-content-center">
                                                <i class="text-white fas fa-play"></i>
                                            </div>
                                        @else
                                            <div class="horizontal-media-thumbnail bg-info d-flex align-items-center justify-content-center">
                                                <i class="text-white fas fa-file"></i>
                                            </div>
                                        @endif
                                        <div class="horizontal-media-label">{{ $media['label'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <div class="py-4 text-center text-muted">
                    <i class="mb-3 fas fa-folder-open fa-3x"></i>
                    <p>No media files available</p>
                </div>
            @endif

            <!-- Patient Information Section -->
            @if($selectedChat && $user)
                <div class="pt-3 mt-3 border-top">
                    <h6 class="mb-2">
                        <i class="fas fa-user-circle me-1"></i>
                        Patient Details
                    </h6>
                    <div class="small">
                        <div class="mb-1">
                            <strong>Name:</strong> {{ $user->name ?? 'N/A' }}
                        </div>
                        @if($orderDetails)
                            <div class="mb-1">
                                <strong>Order ID:</strong> #{{ $orderDetails->order_number ?? 'N/A' }}
                            </div>
                            <div class="mb-1">
                                <strong>Status:</strong>
                                <span class="badge bg-success">{{ $orderDetails->status ?? 'Active' }}</span>
                            </div>
                        @endif

                        @if($user->email)
                            <div class="mb-1">
                                <strong>Email:</strong>
                                <small>{{ $user->email }}</small>
                            </div>
                        @endif

                        @if($user->phone)
                            <div class="mb-1">
                                <strong>Phone:</strong>
                                <small>{{ $user->phone }}</small>
                            </div>
                        @endif

                        <div class="mb-1">
                            <strong>Joined:</strong>
                            <small>{{ \Carbon\Carbon::parse($user->created_at)->format('M j, Y') }}</small>
                        </div>
                    </div>
                </div>

                <!-- Patient Media Accordion -->
                <div class="mt-3 accordion" id="patientMediaAccordion">
                    <!-- Patient Verification Accordion -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingVerification">
                            <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapseVerification"
                                    aria-expanded="false"
                                    aria-controls="collapseVerification">
                                <small><i class="fas fa-shield-alt me-2"></i> Patient Verification</small>
                            </button>
                        </h2>
                        <div id="collapseVerification" class="accordion-collapse collapse"
                             aria-labelledby="headingVerification"
                             data-bs-parent="#patientMediaAccordion">
                            <div class="p-2 accordion-body">
                                @php
                                    $verificationImages = [
                                        'id_front' => ['label' => 'ID Front', 'folder' => 'user_verification'],
                                        'id_back' => ['label' => 'ID Back', 'folder' => 'user_verification'],
                                        'selfie_photo' => ['label' => 'Selfie', 'folder' => 'user_verification'],
                                    ];

                                    $verificationData = [];
                                    foreach ($verificationImages as $column => $meta) {
                                        if (!empty($user->$column)) {
                                            $filename = basename($user->$column);
                                            $path = $meta['folder'].'/'.$filename;

                                            if (\Storage::disk('public')->exists($path)) {
                                                $verificationData[] = [
                                                    'label' => $meta['label'],
                                                    'path'  => $path,
                                                ];
                                            }
                                        }
                                    }
                                @endphp

                                @if (!empty($verificationData))
                                    <div class="row row-cols-1 row-cols-md-2 g-2">
                                        @foreach ($verificationData as $item)
                                            <div class="col">
                                                <div class="p-1 text-center border rounded verification-media-item">
                                                    <div class="mb-1 fw-bold" style="font-size: 9px;">{{ $item['label'] }}</div>
                                                    <img src="{{ asset('storage/' . $item['path']) }}" alt="{{ $item['label'] }}"
                                                        class="rounded cursor-pointer img-fluid verification-thumbnail"
                                                        onclick="showImagePreview('{{ asset('storage/' . $item['path']) }}')">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center text-muted">
                                        <small>No verification images uploaded.</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Body Profile Accordion -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingBodyProfile">
                            <button class="accordion-button collapsed" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapseBodyProfile"
                                    aria-expanded="false"
                                    aria-controls="collapseBodyProfile">
                                <small><i class="fas fa-user me-2"></i> Body Profile</small>
                            </button>
                        </h2>
                        <div id="collapseBodyProfile" class="accordion-collapse collapse"
                             aria-labelledby="headingBodyProfile"
                             data-bs-parent="#patientMediaAccordion">
                            <div class="p-2 accordion-body">
                                @php
                                    $bodyProfileImages = [
                                        'side_body_photo' => ['label' => 'Side Body', 'folder' => 'user_body_photos'],
                                        'front_body_photo' => ['label' => 'Front Body', 'folder' => 'user_body_photos'],
                                        'scale_photo' => ['label' => 'Scale', 'folder' => 'user_body_photos'],
                                    ];

                                    $bodyProfileData = [];
                                    foreach ($bodyProfileImages as $column => $meta) {
                                        if (!empty($user->$column)) {
                                            $filename = basename($user->$column);
                                            $path = $meta['folder'].'/'.$filename;

                                            if (\Storage::disk('public')->exists($path)) {
                                                $bodyProfileData[] = [
                                                    'label' => $meta['label'],
                                                    'path'  => $path,
                                                ];
                                            }
                                        }
                                    }
                                @endphp

                                @if (!empty($bodyProfileData))
                                    <div class="row row-cols-1 row-cols-md-2 g-2">
                                        @foreach ($bodyProfileData as $item)
                                            <div class="col">
                                                <div class="p-1 text-center border rounded verification-media-item">
                                                    <div class="mb-1 fw-bold" style="font-size: 9px;">{{ $item['label'] }}</div>
                                                    <img src="{{ asset('storage/' . $item['path']) }}" alt="{{ $item['label'] }}"
                                                        class="rounded cursor-pointer img-fluid verification-thumbnail"
                                                        onclick="showImagePreview('{{ asset('storage/' . $item['path']) }}')">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center text-muted">
                                        <small>No body profile images uploaded.</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal for Image Preview -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imagePreviewModalLabel">Image Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="text-center modal-body">
                <img id="previewImage" src="" alt="Preview" class="rounded img-fluid">
                <p id="previewLabel" class="mt-2 text-muted"></p>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for media preview -->
<script>
    function openMediaPreview(imageSrc, fileType, label = '') {
        if (fileType.startsWith('image/')) {
            const previewImage = document.getElementById('previewImage');
            const previewLabel = document.getElementById('previewLabel');

            previewImage.src = imageSrc;
            previewLabel.textContent = label || 'Image Preview';

            const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
            modal.show();
        } else if (fileType.startsWith('video/')) {
            window.open(imageSrc, '_blank');
        } else {
            window.open(imageSrc, '_blank');
        }
    }

    function showImagePreview(imageSrc) {
        openMediaPreview(imageSrc, 'image/jpeg', 'Image Preview');
    }
</script>

<style>
    .media-panel {
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .media-panel-header {
        background: #53C0CA;
        color: white;
        padding: 15px;
        border-radius: 8px 8px 0 0;
        font-weight: 600;
        font-size: 14px;
    }

    .media-panel-content {
        padding: 15px;
        flex: 1;
        overflow-y: auto;
        max-height: calc(100vh - 200px);
    }

    /* Horizontal scroll styles */
    .horizontal-scroll-container {
        overflow-x: auto;
        overflow-y: hidden;
        padding-bottom: 5px;
    }

    .horizontal-media-list {
        display: flex;
        gap: 10px;
        padding: 5px 0;
        min-width: max-content;
    }

    .horizontal-media-item {
        flex-shrink: 0;
        text-align: center;
        cursor: pointer;
        padding: 5px;
        border-radius: 6px;
        transition: background-color 0.2s;
        width: 60px;
    }

    .horizontal-media-item:hover {
        background-color: rgba(83, 192, 202, 0.1);
    }

    .horizontal-media-thumbnail {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    .horizontal-media-label {
        font-size: 9px;
        margin-top: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: #666;
    }

    /* Accordion styles */
    .accordion-button {
        background: #f8f9fa;
        border: none;
        font-size: 12px;
        padding: 8px 12px;
    }

    .accordion-button:not(.collapsed) {
        background: rgba(83, 192, 202, 0.1);
        color: #53C0CA;
        box-shadow: none;
    }

    .accordion-button:focus {
        box-shadow: none;
        border-color: #53C0CA;
    }

    .accordion-body {
        padding: 10px;
    }

    .verification-media-item {
        transition: transform 0.2s;
    }

    .verification-media-item:hover {
        transform: scale(1.02);
        background-color: rgba(83, 192, 202, 0.1);
    }

    .verification-thumbnail {
        width: 100%;
        height: 60px;
        object-fit: cover;
    }

    .badge {
        font-size: 10px;
        padding: 4px 8px;
    }

    /* Scrollbar styling */
    .horizontal-scroll-container::-webkit-scrollbar {
        height: 4px;
    }

    .horizontal-scroll-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .horizontal-scroll-container::-webkit-scrollbar-thumb {
        background: #53C0CA;
        border-radius: 10px;
    }

    .media-panel-content::-webkit-scrollbar {
        width: 6px;
    }

    .media-panel-content::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .media-panel-content::-webkit-scrollbar-thumb {
        background: #53C0CA;
        border-radius: 10px;
    }

    @media (max-width: 768px) {
        .media-panel-content {
            max-height: 300px;
            padding: 10px;
        }

        .horizontal-media-thumbnail {
            width: 40px;
            height: 40px;
        }

        .horizontal-media-item {
            width: 50px;
        }

        .verification-thumbnail {
            height: 50px;
        }
    }
</style>
