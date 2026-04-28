@vite(['resources/js/app.js'])
<link rel="stylesheet" href="{{ asset('assets/css/chat-area.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/video-voice-recording.css') }}">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="col-lg-6 col-md-8 col-12" id="chat">
    <div class="p-3 d-flex align-items-center justify-content-between border-bottom">
        <div class="d-flex align-items-center">
             <button class="btn d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#patientInfoOffcanvas">
               <i class="bi bi-list"></i>
           </button>
            <div class="d-flex align-items-center">
                <div>
                    <h5 class="info-label fw-bold" style="margin-left: 0px">{{ $chat->doctor->name ?? 'Doctor' }}</h5>
                </div>
            </div>
        </div>
        <div>
            <a href="{{ route('dashboard') }}"><img src="{{ asset('assets/images/icons/arrowleft.png') }}"></a>
        </div>
    </div>

    <div class="chat-tabs">
        <div class="header-tab active" data-tab="chat">Chat</div>
        <div class="header-tab" data-tab="questionnaire">Consultation</div>
        <div class="header-tab" data-tab="tracking">Tracking</div>
    </div>
    <hr>

    <div class="tab-content">
        <div class="chat-container" id="chatTab">
            <div class="chat-history">
                @if($messages->isEmpty())
                    <div class="empty-chat">
                        <p style="font-family: Poppins; font-weight: 500; font-size: 32px; line-height: 100%; color: hsla(0, 0%, 31%, 1);">
                            No previous Conversation
                        </p>
                        <div class="empty-chat-icon">
                            <img src="{{ asset('assets/images/icons/nochat.png') }}">
                        </div>
                    </div>
                @else
                    <div class="message-divider">
                        Today, {{ now()->format('F d Y') }}, at {{ now()->format('h:iA') }}
                    </div>

                    @foreach($messages as $message)
                        @php
                            $senderName = $message->sender->name ?? 'Unknown';
                            $formattedTime = $message->created_at->format('M d h:iA');
                            $isDoctor = Str::contains(strtolower($message->sender_type), 'doctor');
                            $isUser = Str::contains(strtolower($message->sender_type), 'user');

                            // Check if this message is from the currently logged-in user
                            $isOwnMessage = $isUser && $message->sender_id == auth()->id();
                        @endphp

                        @if($isDoctor || $isUser)
                            <div class="message {{ $isOwnMessage ? 'sent' : 'received' }}" data-message-id="{{ $message->id }}">
                                <div class="message-header">
                                    <span>{{ $isOwnMessage ? 'You' : $senderName }}</span>
                                    <span class="message-time">{{ $formattedTime }}</span>
                                </div>
                                <div>
                                    @if($message->type === 'text')
                                        {!! nl2br(e($message->message)) !!}
                                    @elseif($message->attachment)
                                        @php $ext = pathinfo($message->attachment, PATHINFO_EXTENSION); @endphp
                                        @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                            <img src="{{ asset('storage/' . $message->attachment) }}" alt="Image" style="max-width: 200px; border-radius: 8px;">
                                        @elseif(in_array($ext, ['mp3', 'wav']))
                                            <audio controls>
                                                <source src="{{ asset('storage/' . $message->attachment) }}" type="audio/{{ $ext }}">
                                            </audio>
                                        @elseif(in_array($ext, ['mp4', 'webm', 'ogg']))
                                            <video controls style="max-width: 200px; border-radius: 8px;">
                                                <source src="{{ asset('storage/' . $message->attachment) }}" type="video/{{ $ext }}">
                                            </video>
                                        @else
                                            <a href="{{ asset('storage/' . $message->attachment) }}" download>Download Attachment</a>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

            <input type="hidden" id="user-id" value="{{ auth()->id() }}">
            <input type="hidden" id="chat-id" value="{{ $chat->id }}">
            <audio id="notification-sound" style="display: none;">
                <source src="{{ asset('assets/sounds/notification.mp3') }}" type="audio/mpeg">
            </audio>

            <div class="chat-input">
                <div class="rich-editor">
                    <div class="editor-toolbar">
                        <select class="tool-dropdown me-2" id="formatDropdown">
                            <option value="div">Normal text</option>
                            <option value="h1">Heading 1</option>
                            <option value="h2">Heading 2</option>
                            <option value="h3">Heading 3</option>
                        </select>
                        <div class="editor-divider"></div>
                        <button class="tool-button" data-command="bold" type="button" title="Bold">
                            <i class="bi bi-type-bold"></i>
                        </button>
                        <button class="tool-button" data-command="italic" type="button" title="Italic">
                            <i class="bi bi-type-italic"></i>
                        </button>
                        <button class="tool-button" data-command="underline" type="button" title="Underline">
                            <i class="bi bi-type-underline"></i>
                        </button>
                        <button class="tool-button" data-command="strikeThrough" type="button" title="Strike Through">
                            <i class="bi bi-type-strikethrough"></i>
                        </button>
                        <div class="editor-divider"></div>
                        <button class="tool-button" data-command="insertOrderedList" type="button" title="Numbered List">
                            <i class="bi bi-list-ol"></i>
                        </button>
                        <button class="tool-button" data-command="insertUnorderedList" type="button" title="Bullet List">
                            <i class="bi bi-list-ul"></i>
                        </button>
                        <div class="editor-divider"></div>
                        <button class="tool-button" id="linkButton" type="button" title="Insert Link">
                            <i class="bi bi-link-45deg"></i>
                        </button>
                        <button class="tool-button" data-command="removeFormat" type="button" title="Clear Formatting">
                            <i class="bi bi-eraser"></i>
                        </button>
                    </div>

                    <form action="{{ route('message.send') }}" method="POST" enctype="multipart/form-data" id="messageForm">
                        @csrf
                        <input type="hidden" name="chat_id" value="{{ $chat->id }}">
                        <div class="message-input-area">
                            <div id="richMessageInput" class="rich-editor-content" contenteditable="true" placeholder="Enter a message..."></div>
                            <input type="hidden" id="hiddenMessageInput" name="message">

                            <!-- File preview container - ADD THIS -->
                            <div id="filePreviewContainer" class="file-preview-container" style="display: none;"></div>

                            <!-- Typing indicator inside input area -->
                            <div id="typingIndicator" class="typing-indicator-inline" style="display: none;">
                                <span class="typing-text">Doctor is typing</span>
                                <div class="typing-dots">
                                    <span class="dot"></span>
                                    <span class="dot"></span>
                                    <span class="dot"></span>
                                </div>
                            </div>
                        </div>

                        <div class="input-actions">
                            <div class="attachment-actions">
                                <button type="button" class="attachment-btn" id="fileUploadBtn" title="Upload File">
                                    <i class="bi bi-plus"></i>
                                </button>
                                <button type="button" class="attachment-btn" id="videoRecordBtn" title="Record Video">
                                    <i class="bi bi-camera-video"></i>
                                </button>
                                <button type="button" class="attachment-btn" id="voiceRecordBtn" title="Record Voice">
                                    <i class="bi bi-mic"></i>
                                </button>
                                <input type="file" name="attachment" id="fileInput" style="display: none;" accept="image/*,video/*,audio/*,.pdf,.doc,.docx">
                            </div>
                            <button type="submit" class="send-btn">
                                <img src="{{ asset('assets/images/icons/send.png') }}">
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Video Recording Modal -->
        <div class="modal fade" id="videoRecordModal" tabindex="-1" aria-labelledby="videoRecordModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="videoRecordModalLabel">Record Video Message</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="video-recorder-container">
                            <!-- Camera Controls for Mobile -->
                            <div class="camera-controls mb-3" id="cameraControls" style="display: none;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">
                                        <i class="bi bi-camera me-1"></i>Camera: <span id="currentCameraLabel">Front</span>
                                    </span>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="switchCameraBtn">
                                        <i class="bi bi-arrow-repeat me-1"></i>Switch Camera
                                    </button>
                                </div>
                            </div>

                            <div class="video-preview-container position-relative">
                                <video id="videoPreview" autoplay muted playsinline style="width: 100%; max-height: 400px; background: #000; border-radius: 8px;"></video>
                                <div id="recordingStatus" class="recording-status" style="display: none;">
                                    <div class="recording-indicator">
                                        <div class="recording-dot"></div>
                                        <span>Recording...</span>
                                    </div>
                                    <div class="recording-timer">00:00</div>
                                </div>
                                <!-- Camera permission overlay -->
                                <div id="cameraPermissionOverlay" class="camera-permission-overlay" style="display: none;">
                                    <div class="text-center text-white">
                                        <i class="bi bi-camera-video" style="font-size: 48px; margin-bottom: 16px;"></i>
                                        <h6>Camera Access Required</h6>
                                        <p class="small">Please allow camera access to record video messages</p>
                                        <button type="button" class="btn btn-primary btn-sm" id="requestCameraPermissionBtn">
                                            <i class="bi bi-camera me-1"></i>Allow Camera
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="video-controls mt-3">
                                <div class="d-flex justify-content-center gap-3">
                                    <button type="button" class="btn btn-outline-secondary" id="startRecordingBtn">
                                        <i class="bi bi-record-circle me-2"></i>Start Recording
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" id="stopRecordingBtn" style="display: none;">
                                        <i class="bi bi-stop-circle me-2"></i>Stop Recording
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" id="pauseRecordingBtn" style="display: none;">
                                        <i class="bi bi-pause-circle me-2"></i>Pause
                                    </button>
                                    <button type="button" class="btn btn-outline-success" id="resumeRecordingBtn" style="display: none;">
                                        <i class="bi bi-play-circle me-2"></i>Resume
                                    </button>
                                </div>
                            </div>

                            <div id="recordedVideoContainer" class="mt-3" style="display: none;">
                                <h6>Recorded Video:</h6>
                                <video id="recordedVideo" controls style="width: 100%; max-height: 300px; border-radius: 8px;"></video>
                                <div class="mt-2 d-flex justify-content-center gap-2">
                                    <button type="button" class="btn btn-outline-primary" id="retakeVideoBtn">
                                        <i class="bi bi-arrow-clockwise me-2"></i>Retake
                                    </button>
                                    <button type="button" class="btn btn-primary" id="sendVideoBtn">
                                        <i class="bi bi-send me-2"></i>Send Video
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Voice Recording Modal -->
        <div class="modal fade" id="voiceRecordModal" tabindex="-1" aria-labelledby="voiceRecordModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="voiceRecordModalLabel">Record Voice Message</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="voice-recorder-container text-center">
                            <div class="voice-visualizer mb-4">
                                <div class="voice-wave" id="voiceWave">
                                    <div class="wave-bar"></div>
                                    <div class="wave-bar"></div>
                                    <div class="wave-bar"></div>
                                    <div class="wave-bar"></div>
                                    <div class="wave-bar"></div>
                                    <div class="wave-bar"></div>
                                    <div class="wave-bar"></div>
                                    <div class="wave-bar"></div>
                                </div>
                                <div class="recording-status-voice" id="recordingStatusVoice" style="display: none;">
                                    <div class="recording-indicator">
                                        <div class="recording-dot"></div>
                                        <span>Recording...</span>
                                    </div>
                                    <div class="recording-timer-voice">00:00</div>
                                </div>
                            </div>

                            <div class="voice-controls">
                                <div class="d-flex justify-content-center gap-3">
                                    <button type="button" class="btn btn-outline-secondary" id="startVoiceRecordingBtn">
                                        <i class="bi bi-mic me-2"></i>Start Recording
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" id="stopVoiceRecordingBtn" style="display: none;">
                                        <i class="bi bi-stop-circle me-2"></i>Stop Recording
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" id="pauseVoiceRecordingBtn" style="display: none;">
                                        <i class="bi bi-pause-circle me-2"></i>Pause
                                    </button>
                                    <button type="button" class="btn btn-outline-success" id="resumeVoiceRecordingBtn" style="display: none;">
                                        <i class="bi bi-play-circle me-2"></i>Resume
                                    </button>
                                </div>
                            </div>

                            <div id="recordedAudioContainer" class="mt-4" style="display: none;">
                                <h6>Recorded Audio:</h6>
                                <audio id="recordedAudio" controls style="width: 100%; margin: 10px 0;"></audio>
                                <div class="mt-3 d-flex justify-content-center gap-2">
                                    <button type="button" class="btn btn-outline-primary" id="retakeAudioBtn">
                                        <i class="bi bi-arrow-clockwise me-2"></i>Retake
                                    </button>
                                    <button type="button" class="btn btn-primary" id="sendAudioBtn">
                                        <i class="bi bi-send me-2"></i>Send Audio
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="questionnaire-container" id="questionnaireTab" style="display: none; margin-left:30px;">
            <div class="consultation-questions-section">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Consultation Questions & Answers</h5>
                                <span class="badge" style="background-color: #53c0ca; color: white;">
                                    {{ $responses->count() }} Questions Answered
                                </span>
                            </div>
                            <div class="card-body">
                                @if($responses->count() > 0)
                                    <div class="consultation-answers" style="max-height: 400px; overflow-y: auto; padding-right: 10px;">
                                        @foreach($responses as $response)
                                            <div class="p-3 mb-4 answer-item" style="border: 1px solid rgba(83, 192, 202, 0.2); border-radius: 8px; background-color: rgba(83, 192, 202, 0.02);">
                                                <div class="mb-2 question-header">
                                                    <h6 style="color: #53c0ca; font-weight: 600; margin-bottom: 5px;">
                                                        {{ $response->question_text }}
                                                    </h6>
                                                </div>
                                                <div class="answer-content">
                                                    <div class="p-2 answer-text" style="background-color: white; border-radius: 4px; border-left: 3px solid #53c0ca;">
                                                        <strong>Answer:</strong> {{ $response->formatted_answer }}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="py-5 text-center no-answers">
                                        <div class="mb-3">
                                            <i class="bi bi-clipboard-question" style="font-size: 48px; color: #53c0ca;"></i>
                                        </div>
                                        <h5 style="color: #53c0ca;">No Consultation Questions Answered Yet</h5>
                                        <p class="text-muted">Complete the consultation process to see your answers here.</p>
                                        <a href="/consultation" class="btn" style="background-color: #53c0ca; color: white; border: none;">
                                            <i class="bi bi-plus-circle"></i> Start Consultation
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tracking-container" id="trackingTab" style="display: none;">
            <div class="weight-tracking-section">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Weight Tracking</h5>
                                <button class="btn btn-primary btn-sm" id="addWeightBtn">
                                    <i class="bi bi-plus"></i> Add Weight
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="mb-4 weight-stats">
                                    <div class="text-center row">
                                        <div class="col-md-3">
                                            <div class="stat-item">
                                                <h6>Starting Weight</h6>
                                                <h4 id="startingWeight">{{ $user->initial_weight ?? 'N/A' }}</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="stat-item">
                                                <h6>Current Weight</h6>
                                                <h4 id="currentWeight">Loading...</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="stat-item">
                                                <h6>Total Loss</h6>
                                                <h4 id="totalLoss">Loading...</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="stat-item">
                                                <h6>Records</h6>
                                                <h4 id="totalRecords">0</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="chart-container">
                                    <canvas id="weightChart" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<!-- External JavaScript for Chat Functionality -->
<script src="{{ asset('assets/js/customer-chat.js') }}"></script>


