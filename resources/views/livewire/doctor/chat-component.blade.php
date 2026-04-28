
{{-- Updated Three-Column Doctor Chat Component --}}
<div wire:ignore.self>
    <div>
        <!-- FontAwesome CDN for Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Chat Styles -->
        <link rel="stylesheet" href="{{ asset('doctor/css/chat.css') }}">

        <!-- Additional styles for three-column layout -->
        <style>
            .three-column-layout {
                height: calc(100vh - 120px);
                min-height: 600px;
            }

            .media-panel, .prescription-panel {
                background: #f8f9fa;
                border: 1px solid #e9ecef;
                border-radius: 8px;
                overflow-y: auto;
                max-height: 100%;
            }

            .media-panel-header, .prescription-panel-header {
                background: #fff;
                border-bottom: 1px solid #e9ecef;
                padding: 15px;
                font-weight: 600;
                color: #495057;
            }

            .media-panel-content, .prescription-panel-content {
                padding: 15px;
            }

            .media-item {
                border: 1px solid #dee2e6;
                border-radius: 6px;
                padding: 10px;
                margin-bottom: 10px;
                background: #fff;
                cursor: pointer;
                transition: all 0.2s ease;
            }

            .media-item:hover {
                border-color: #007bff;
                box-shadow: 0 2px 4px rgba(0,123,255,0.1);
            }

            .media-thumbnail {
                width: 60px;
                height: 60px;
                object-fit: cover;
                border-radius: 4px;
                margin-right: 10px;
            }

            .prescription-form {
                background: #fff;
                border-radius: 6px;
                padding: 15px;
                margin-bottom: 15px;
                border: 1px solid #dee2e6;
            }

            .prescription-history {
                max-height: 300px;
                overflow-y: auto;
                background: #fff;
                border-radius: 6px;
                border: 1px solid #dee2e6;
            }

            .prescription-item {
                padding: 12px 15px;
                border-bottom: 1px solid #f1f3f4;
                cursor: pointer;
                transition: background-color 0.2s ease;
            }

            .prescription-item:hover {
                background-color: #f8f9fa;
            }

            .prescription-item:last-child {
                border-bottom: none;
            }

            @media (max-width: 1200px) {
                .media-panel, .prescription-panel {
                    margin-bottom: 15px;
                }
            }

            @media (max-width: 768px) {
                .three-column-layout .col-lg-2,
                .three-column-layout .col-lg-3 {
                    margin-bottom: 15px;
                }
            }
        </style>

        <div class="container-fluid p-3">
            <div class="chat-container">
                <div class="row h-100 g-3 three-column-layout">
                    @include('doctor.chat.chat-media', ['orders' => $orders, 'selectedOrderId' => $selectedOrderId])
                    {{-- Center - Orders List & Chat Messages --}}
                    <div class="col-lg-7 col-md-12 d-flex flex-column">
                        <div class="row h-100 g-0">
                            {{-- Orders Sidebar --}}
                            <div class="col-lg-4 col-md-12 border-end">
                                @include('doctor.chat.chat-sidebar', ['orders' => $orders, 'selectedOrderId' => $selectedOrderId])
                            </div>

                            {{-- Chat Area --}}
                            <div class="col-lg-8 col-md-12 d-flex flex-column">
                                {{-- Chat Header --}}
                                @include('doctor.chat.chat-header', ['selectedChat' => $selectedChat])

                                {{-- Messages Area --}}
                                @if($selectedChat)
                                    @include('doctor.chat.chat-messages', ['messages' => $messages])
                                @else
                                    @include('doctor.chat.chat-empty-state')
                                @endif

                                {{-- Chat Input --}}
                                @include('doctor.chat.chat-input', ['selectedChat' => $selectedChat])
                            </div>
                        </div>
                    </div>
                    @include('doctor.chat.right-sidebar', ['orders' => $orders, 'selectedOrderId' => $selectedOrderId])
 

                </div>
            </div>

            <!-- Hidden inputs for Pusher configuration -->
            <input type="hidden" id="doctor-id" value="{{ Auth::guard('doctor')->id() }}">
            <input type="hidden" id="chat-id" value="{{ $selectedChat->id ?? '' }}">

            <!-- Audio notification -->
            <audio id="notification-sound" preload="auto">
                <source src="/assets/sounds/notification.mp3" type="audio/mpeg">
                <source src="/assets/sounds/notification.wav" type="audio/wav">
            </audio>

            <!-- Image Modal -->
            <div class="modal fade" id="imageModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Media Preview</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img id="modalImage" src="" alt="Image" style="max-width: 100%; height: auto;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pusher CDN -->
            <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

            <!-- Chat JavaScript -->
            <script src="{{ asset('doctor/js/chat.js') }}"></script>

            <!-- Additional JavaScript for media preview -->
            <script>
                function openMediaPreview(filePath, fileType) {
                    if (fileType.startsWith('image/')) {
                        document.getElementById('modalImage').src = filePath;
                        new bootstrap.Modal(document.getElementById('imageModal')).show();
                    } else if (fileType.startsWith('video/')) {
                        // Handle video preview
                        window.open(filePath, '_blank');
                    } else {
                        // Handle document download
                        const link = document.createElement('a');
                        link.href = filePath;
                        link.download = '';
                        link.click();
                    }
                }

                // Auto-scroll prescription history
                document.addEventListener('DOMContentLoaded', function() {
                    const prescriptionHistory = document.querySelector('.prescription-history');
                    if (prescriptionHistory) {
                        prescriptionHistory.scrollTop = prescriptionHistory.scrollHeight;
                    }
                });
            </script>
        </div>
    </div>
</div>
