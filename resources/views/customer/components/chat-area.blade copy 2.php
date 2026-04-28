@vite(['resources/js/app.js'])
<div class="col-lg-6 col-md-8 col-12" id="chat">
    <!-- Chat Header -->
    <div class="p-3 d-flex align-items-center justify-content-between border-bottom">
        <div class="d-flex align-items-center">
            <button class="btn d-md-none me-2" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#patientInfoOffcanvas">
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

    <!-- Chat Tabs -->
    <div class="chat-tabs">
        <div class="header-tab active" data-tab="chat">Chat</div>
        <div class="header-tab" data-tab="questionnaire">Consultation</div>
        <div class="header-tab" data-tab="tracking">Tracking</div>
    </div>
    <hr>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Chat Tab -->
        <div class="chat-container" id="chatTab">
            <div class="chat-history">
                @if($messages->isEmpty())
                <div class="empty-chat">
                    <p
                        style="font-family: Poppins; font-weight: 500; font-size: 32px; line-height: 100%; color: hsla(0, 0%, 31%, 1);">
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
                        {!! $message->message !!}
                        @elseif($message->attachment)
                        @php $ext = pathinfo($message->attachment, PATHINFO_EXTENSION); @endphp
                        @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                        <img src="{{ asset('storage/' . $message->attachment) }}" alt="Image"
                            style="max-width: 200px; border-radius: 8px;">
                        @elseif(in_array($ext, ['mp4', 'avi', 'mov', 'wmv', 'webm']))
                        <video controls style="max-width: 300px; border-radius: 8px;">
                            <source src="{{ asset('storage/' . $message->attachment) }}" type="video/{{ $ext }}">
                            Your browser does not support the video tag.
                        </video>
                        @elseif(in_array($ext, ['mp3', 'wav', 'ogg']))
                        <audio controls>
                            <source src="{{ asset('storage/' . $message->attachment) }}" type="audio/{{ $ext }}">
                        </audio>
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

            <!-- Hidden inputs for JavaScript -->
            <input type="hidden" id="user-id" value="{{ auth()->id() }}">
            <input type="hidden" id="chat-id" value="{{ $chat->id }}">
            <audio id="notification-sound" style="display: none;">
                <source src="{{ asset('assets/sounds/notification.mp3') }}" type="audio/mpeg">
            </audio>

            <!-- Chat Input -->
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
                        <button class="tool-button" data-command="insertOrderedList" type="button"
                            title="Numbered List">
                            <i class="bi bi-list-ol"></i>
                        </button>
                        <button class="tool-button" data-command="insertUnorderedList" type="button"
                            title="Bullet List">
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

                    <form id="messageForm">
                        @csrf
                        <input type="hidden" name="chat_id" value="{{ $chat->id }}">

                        <!-- File Preview Section - MOVED ABOVE MESSAGE INPUT -->
                        <div id="filePreview" class="file-preview-container" style="display: none;">
                            <!-- File preview will be inserted here -->
                        </div>

                        <div class="message-input-area">
                            <div id="richMessageInput" class="rich-editor-content" contenteditable="true"
                                placeholder="Enter a message..."></div>
                            <input type="hidden" id="hiddenMessageInput" name="message">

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
                                <button type="button" class="attachment-btn" id="fileUploadBtn" title="Attach File">
                                    <i class="bi bi-plus"></i>
                                </button>
                                <input type="file" name="attachment" id="fileInput" style="display: none;"
                                    accept="image/*,video/*">
                            </div>
                            <button type="submit" class="send-btn" title="Send Message">
                                <img src="{{ asset('assets/images/icons/send.png') }}">
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Questionnaire Tab -->
        <div class="questionnaire-container" id="questionnaireTab" style="display: none; margin-left:30px;">
            <div class="questionnaire-list" style="max-height: 400px; overflow-y: auto; padding-right: 10px;">
                @if(isset($responses) && $responses->count() > 0)
                @foreach($responses as $index => $response)
                @php
                $answerData = $response->answer_data;
                $questionText = $response->question_text;
                $questionType = $response->question_type;
                $questionId = $response->question_id;
                $displayAnswer = '';

                if ($questionType === 'radio' && isset($answerData['option_text'])) {
                $displayAnswer = $answerData['option_text'];
                } elseif ($questionType === 'checkbox' && isset($answerData['selected_options']) &&
                is_array($answerData['selected_options'])) {
                $displayAnswer = implode(', ', array_column($answerData['selected_options'], 'option_text'));
                } elseif (($questionType === 'text' || $questionType === 'textarea') && isset($answerData['value'])) {
                $displayAnswer = $answerData['value'];
                } elseif (($questionType === 'date' || $questionType === 'text_date') && isset($answerData['value'])) {
                $dateValue = $answerData['value'];
                $dateValue = str_replace('\/', '/', $dateValue);

                try {
                $formattedDate = \Carbon\Carbon::parse($dateValue)->format('d/m/Y');
                $displayAnswer = $formattedDate;
                } catch (\Exception $e) {
                $displayAnswer = $dateValue;
                }
                } elseif ($questionType === 'select' && isset($answerData['option_text'])) {
                $displayAnswer = $answerData['option_text'];
                } elseif ($questionType === 'multiple_choice' && isset($answerData['selected_options'])) {
                if (is_array($answerData['selected_options'])) {
                $displayAnswer = implode(', ', array_column($answerData['selected_options'], 'option_text'));
                } else {
                $displayAnswer = $answerData['selected_options'];
                }
                } elseif (isset($answerData['value'])) {
                $displayAnswer = $answerData['value'];
                } else {
                $displayAnswer = 'N/A';
                }
                @endphp

                <div class="mb-3 question-item">
                    <div class="question-header">
                        <h6 class="mb-2 question-text">{{ $questionText }}</h6>
                    </div>
                    <div class="answer-content">
                        <div class="answer-value">{{ $displayAnswer }}</div>
                    </div>
                </div>
                @endforeach
                @else
                <div class="no-data-message">
                    <p>No questionnaire data available for this patient.</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Weight Tracking Tab -->
        <div class="tracking-container" id="trackingTab" style="display: none;">
            <div class="p-3 tracking-content">
                <!-- Hidden data for JavaScript -->
                <div data-initial-weight="{{ $user['initial_weight'] ?? 0 }}"
                    data-target-weight="{{ $user['target_weight'] ?? 0 }}" style="display: none;"></div>

                <div class="mb-4 tracking-header">
                    <h6 class="mb-3">Weight Progress Tracking</h6>

                    <!-- Weight Summary Cards -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">Starting Weight</h5>
                                    <h3 class="card-text">{{ $user['initial_weight'] ?? 'N/A' }}</h3>
                                    <small class="text-muted">kg</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5 class="card-title text-success">Target Weight</h5>
                                    <h3 class="card-text">{{ $user['target_weight'] ?? 'N/A' }}</h3>
                                    <small class="text-muted">kg</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5 class="card-title text-info">Current Weight</h5>
                                    <h3 class="card-text" id="currentWeightDisplay">
                                        {{ $user['initial_weight'] ?? 'N/A' }}</h3>
                                    <small class="text-muted">kg</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    @php
                    $initialWeight = floatval($user['initial_weight'] ?? 0);
                    $targetWeight = floatval($user['target_weight'] ?? 0);
                    $currentWeight = $initialWeight;

                    if ($initialWeight > 0 && $targetWeight > 0 && $initialWeight != $targetWeight) {
                    $totalLoss = $initialWeight - $targetWeight;
                    $currentLoss = $initialWeight - $currentWeight;
                    $progressPercent = ($currentLoss / $totalLoss) * 100;
                    $progressPercent = max(0, min(100, $progressPercent));
                    } else {
                    $progressPercent = 0;
                    }
                    @endphp

                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Progress to Goal</span>
                            <span id="progressPercentage">{{ number_format($progressPercent, 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar"
                                style="width: {{ $progressPercent }}%;" id="progressBar"
                                aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>

                    <!-- Add Weight Button -->
                    <div class="mb-3">
                        <button class="btn btn-primary" onclick="openWeightModal()">
                            <i class="fas fa-plus me-1"></i>Add Weight Entry
                        </button>
                    </div>
                </div>

                <!-- Weight Chart -->
                <div class="weight-chart-container">
                    <canvas id="weightChart" width="400" height="200"></canvas>
                </div>

                <!-- Recent Weight Entries -->
                <div class="mt-4">
                    <h6 class="mb-3">Recent Entries</h6>
                    <div id="weightEntriesList" class="list-group">
                        <!-- Weight entries will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Weight Entry Modal -->
<div class="modal fade" id="weightModal" tabindex="-1" aria-labelledby="weightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="weightModalLabel">Add Weight Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="weightForm">
                    @csrf
                    <div class="mb-3">
                        <label for="weightValue" class="form-label">Weight (kg)</label>
                        <input type="number" class="form-control" id="weightValue" name="weight" step="0.1" min="30"
                            max="300" required>
                        <div class="form-text">Enter your weight in kilograms</div>
                    </div>
                    <div class="mb-3">
                        <label for="weightDate" class="form-label">Date</label>
                        <input type="date" class="form-control" id="weightDate" name="date" value="{{ date('Y-m-d') }}"
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="weightNotes" class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" id="weightNotes" name="notes" rows="3"
                            placeholder="Any additional notes about your progress..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveWeightEntry()">
                    <i class="fas fa-save me-1"></i>Save Entry
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Load Scripts -->
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Load our organized JavaScript files -->
<script src="{{ asset('customer/js/utils.js') }}"></script>
<script src="{{ asset('customer/js/weight-tracking.js') }}"></script>
<script src="{{ asset('customer/js/chat.js') }}"></script>
</script>

<style>
/* Typing indicator inside input area */
.typing-indicator-inline {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    background-color: #f8f9fa;
    border-radius: 15px;
    margin: 5px 0;
    font-size: 14px;
    color: #6c757d;
}

.typing-indicator-inline .typing-text {
    font-style: italic;
}

.typing-indicator-inline .typing-dots {
    display: flex;
    gap: 3px;
}

.typing-indicator-inline .dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: #6c757d;
    animation: typing-bounce 1.4s infinite ease-in-out;
}

.typing-indicator-inline .dot:nth-child(1) {
    animation-delay: -0.32s;
}

.typing-indicator-inline .dot:nth-child(2) {
    animation-delay: -0.16s;
}

.typing-indicator-inline .dot:nth-child(3) {
    animation-delay: -0.16s;
}

@keyframes typing-bounce {

    0%,
    80%,
    100% {
        transform: scale(0);
        opacity: 0.5;
    }

    40% {
        transform: scale(1);
        opacity: 1;
    }
}

/* Rich text editor improvements */
.rich-editor-content {
    min-height: 60px;
    max-height: 150px;
    overflow-y: auto;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    margin: 10px 0;
}

.rich-editor-content:focus {
    outline: none;
    border-color: #007bff;
}

/* Formatting display in editor */
.rich-editor-content h1 {
    font-size: 1.5rem;
    font-weight: bold;
    margin: 0.5rem 0;
}

.rich-editor-content h2 {
    font-size: 1.3rem;
    font-weight: bold;
    margin: 0.4rem 0;
}

.rich-editor-content h3 {
    font-size: 1.1rem;
    font-weight: bold;
    margin: 0.3rem 0;
}

.rich-editor-content a {
    color: #007bff;
    text-decoration: underline;
}

.rich-editor-content strong {
    font-weight: bold;
}

.rich-editor-content em {
    font-style: italic;
}

.rich-editor-content u {
    text-decoration: underline;
}

.rich-editor-content strike {
    text-decoration: line-through;
}

.rich-editor-content ul {
    list-style-type: disc;
    margin-left: 20px;
}

.rich-editor-content ol {
    list-style-type: decimal;
    margin-left: 20px;
}

/* Message alignment fix */
.message.sent {
    margin-left: auto;
    margin-right: 0;
    text-align: right;
}

.message.received {
    margin-left: 0;
    margin-right: auto;
    text-align: left;
}

.send-btn:disabled {
    cursor: not-allowed;
}

.editor-toolbar {
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 8px;
    border-bottom: 1px solid #eee;
    background-color: #f8f9fa;
    border-radius: 8px 8px 0 0;
}

.tool-button {
    background: none;
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 4px 8px;
    cursor: pointer;
    transition: all 0.2s;
}

.tool-button:hover {
    background-color: #e9ecef;
    border-color: #adb5bd;
}

.tool-button:active {
    background-color: #dee2e6;
}

.editor-divider {
    width: 1px;
    height: 20px;
    background-color: #dee2e6;
    margin: 0 5px;
}
