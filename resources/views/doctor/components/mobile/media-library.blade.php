  <!-- Media Library Section -->
        <div class="accordion-item border-0">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed p-3" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    <h5>Media Library</h5>
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#patientAccordion">
                <div class="accordion-body p-3">
                    @php
                        $imageColumns = [
                            'id_front' => 'user_verification',
                            'id_back' => 'user_verification',
                            'selfie_photo' => 'user_verification',
                            'side_body_photo' => 'user_body_photos',
                            'front_body_photo' => 'user_body_photos',
                            'scale_photo' => 'user_body_photos',
                        ];

                        $images = [];

                        if (isset($user)) {
                            foreach ($imageColumns as $column => $folder) {
                                if (!empty($user->$column)) {
                                    $filename = basename($user->$column);
                                    $imagePath = $folder . '/' . $filename;

                                    if (\Storage::disk('public')->exists($imagePath)) {
                                        $images[] = $imagePath;
                                    }
                                }
                            }
                        }
                    @endphp

                    @if (!empty($images))
                        <div class="row row-cols-2 row-cols-md-3 g-3">
                            @foreach ($images as $image)
                                <div class="col">
                                    <div class="media-item border p-2 rounded shadow-sm">
                                        <img src="{{ asset('storage/' . $image) }}" alt="User Image"
                                            class="img-fluid rounded cursor-pointer"
                                            onclick="showImagePreview('{{ asset('storage/' . $image) }}')">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="no-data-message text-muted text-center">
                            <p>No images available for this user.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Modal for Image Preview -->
        <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Image Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="previewImage" src="" alt="Preview" class="img-fluid rounded">
                    </div>
                </div>
            </div>
        </div>

        <!-- JS for image preview -->
        <script>
            function showImagePreview(imageSrc) {
                const previewImage = document.getElementById('previewImage');
                previewImage.src = imageSrc;
                const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
                modal.show();
            }
        </script>
