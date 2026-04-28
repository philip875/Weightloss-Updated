<div class="offcanvas offcanvas-start" tabindex="-1" id="patientInfoOffcanvas" aria-labelledby="patientInfoOffcanvasLabel">
 <div class="offcanvas-header position-absolute end-0">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body p-0">
        <!-- Doctor Information Section -->
        <div class="offcanvas-body p-0 pt-4"> <!-- Added pt-4 to account for close button -->
        <!-- Doctor Information Section -->
        <div class="doctor-info p-3 mb-3 bg-light">
                   @if (isset($orderDetails) && $orderDetails->customer)
                    <h5 class="mb-1">{{ $orderDetails->customer->name ?? 'Patient Name' }}</h5>
                    @endif
                 </div>
            </div>

        <div class="accordion" id="patientAccordion">
            <!-- Patient Information Section -->
            <div class="accordion-item border-0">
                <h5 class="accordion-header" id="headingOne">
                    <button class="accordion-button p-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        <h5>Patient Information</h5>
                    </button>
                </h5>
                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#patientAccordion">
                    <div class="accordion-body p-3">
                        <div class="mb-2">
                            <div class="fw-bold mb-1">Phone number:</div>
                            <div>
                                @if(isset($orderDetails) && $orderDetails->customer && $orderDetails->customer->phone)
                                    {{ $orderDetails->customer->phone }}
                                @elseif(isset($orderDetails) && $orderDetails->shippingDetails && $orderDetails->shippingDetails->phone_number)
                                    {{ $orderDetails->shippingDetails->phone_number }}
                                @elseif(isset($user) && $user->phone)
                                    {{ $user->phone }}
                                @else
                                    Not provided
                                @endif
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="fw-bold mb-1">Email Address:</div>
                            <div>
                                @if(isset($orderDetails) && $orderDetails->customer && $orderDetails->customer->email)
                                    {{ $orderDetails->customer->email }}
                                @elseif(isset($user) && $user->email)
                                    {{ $user->email }}
                                @else
                                    Not provided
                                @endif
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="fw-bold mb-1">Shipping Address:</div>
                            <div>
                                @if(isset($orderDetails) && $orderDetails->shippingDetails)
                                    {{ $orderDetails->shippingDetails->address_line1 }}
                                    @if($orderDetails->shippingDetails->address_line2)
                                        , {{ $orderDetails->shippingDetails->address_line2 }}
                                    @endif
                                    , {{ $orderDetails->shippingDetails->city }}
                                    , {{ $orderDetails->shippingDetails->state }}
                                    , {{ $orderDetails->shippingDetails->postal_code }}
                                    , {{ $orderDetails->shippingDetails->country }}
                                @elseif(isset($orderDetails) && $orderDetails->customer && $orderDetails->customer->address)
                                    {{ $orderDetails->customer->address }}
                                    @if($orderDetails->customer->city)
                                        , {{ $orderDetails->customer->city }}
                                    @endif
                                    @if($orderDetails->customer->state)
                                        , {{ $orderDetails->customer->state }}
                                    @endif
                                    @if($orderDetails->customer->zip_code)
                                        , {{ $orderDetails->customer->zip_code }}
                                    @endif
                                @elseif(isset($user) && $user->address)
                                    {{ $user->address }}
                                    @if($user->city)
                                        , {{ $user->city }}
                                    @endif
                                    @if($user->state)
                                        , {{ $user->state }}
                                    @endif
                                    @if($user->zip_code)
                                        , {{ $user->zip_code }}
                                    @endif
                                @else
                                    Not provided
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
        </div>
    </div>
</div>


