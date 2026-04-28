
@if($selectedChat)
    {{-- File Preview Above Input --}}
    <div class="file-preview-container" id="filePreviewContainer">
        @if($attachment)
            <div class="file-preview-item">
                @if(str_starts_with($attachment->getMimeType(), 'image/'))
                    <img src="{{ $attachment->temporaryUrl() }}" class="file-preview-image" alt="Preview">
                @else
                    <div class="file-icon">
                        @php
                            $mimeType = $attachment->getMimeType();
                            $fileIcon = match (true) {
                                str_starts_with($mimeType, 'image/') => 'fas fa-image text-primary',
                                str_starts_with($mimeType, 'video/') => 'fas fa-video text-danger',
                                str_starts_with($mimeType, 'audio/') => 'fas fa-music text-warning',
                                $mimeType === 'application/pdf' => 'fas fa-file-pdf text-danger',
                                in_array($mimeType, ['application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']) => 'fas fa-file-word text-primary',
                                in_array($mimeType, ['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']) => 'fas fa-file-excel text-success',
                                in_array($mimeType, ['application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation']) => 'fas fa-file-powerpoint text-warning',
                                in_array($mimeType, ['application/zip', 'application/x-rar-compressed']) => 'fas fa-file-archive text-secondary',
                                str_starts_with($mimeType, 'text/') => 'fas fa-file-alt text-info',
                                default => 'fas fa-file text-muted'
                            };
                        @endphp
                        <i class="{{ $fileIcon }}"></i>
                    </div>
                @endif
                <div class="file-details">
                    <div class="file-name">{{ $attachment->getClientOriginalName() }}</div>
                    <div class="file-size">{{ round($attachment->getSize() / 1024, 1) }} KB</div>
                    <div class="file-status">
                        @if($uploadComplete)
                            <span class="text-success"><i class="fas fa-check-circle"></i> Ready to send</span>
                        @else
                            <span class="text-primary"><i class="fas fa-spinner fa-spin"></i> Uploading...</span>
                        @endif
                    </div>
                </div>
                <button type="button" class="remove-file-btn" wire:click="clearAttachment" title="Remove file">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif
    </div>

    {{-- Message Input --}}
    <div class="chat-input-container">
        <form wire:submit.prevent="sendMessage" id="messageForm">
            <div class="input-group-enhanced">
                <!-- Attachment Button -->
                <button type="button" class="input-action-btn" onclick="document.getElementById('fileInput').click()" title="Attach file">
                    <i class="fas fa-paperclip"></i>
                </button>
                <input type="file"
                       id="fileInput"
                       style="display: none;"
                       wire:model="attachment"
                       wire:loading.attr="disabled"
                       accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.txt,.zip,.rar,.xlsx,.xls,.pptx,.ppt">

                <!-- Message Input -->
                <input type="text"
                       wire:model="newMessage"
                       wire:keydown.enter.prevent="sendMessage"
                       class="chat-input"
                       placeholder="Type your message here..."
                       autocomplete="off"
                       id="messageInput" />

                <!-- Send Button -->
                <button type="submit" class="send-btn" wire:loading.attr="disabled" title="Send message">
                    <div wire:loading.remove wire:target="sendMessage">
                        <i class="text-white fas fa-paper-plane"></i>
                    </div>
                    <div wire:loading wire:target="sendMessage">
                        <i class="text-white fas fa-spinner fa-spin"></i>
                    </div>
                </button>
            </div>
        </form>

        <!-- File Upload Status Messages -->
        <div class="upload-status-messages">
            @if($uploadComplete)
                <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>File uploaded successfully!</strong> Click "Send" to share it in the chat.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div wire:loading wire:target="attachment" class="mt-2">
                <div class="d-flex align-items-center text-primary">
                    <div class="spinner-border spinner-border-sm me-2" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <small>Uploading your file... Please wait</small>
                </div>
                <div class="progress mt-1" style="height: 4px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>
@endif

<script>
// JavaScript for enhanced UX
document.addEventListener('DOMContentLoaded', function() {
    // Enter key to send
    const messageInput = document.getElementById('messageInput');
    if (messageInput) {
        messageInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                const sendButton = document.querySelector('.send-btn');
                if (sendButton && !sendButton.disabled) {
                    sendButton.click();
                }
            }
        });
    }

    // Auto-hide success alert after 5 seconds
    Livewire.on('attachmentUploaded', () => {
        const alert = document.querySelector('.alert-success');
        if (alert) {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        }

        // Scroll to show the preview
        setTimeout(() => {
            const previewContainer = document.getElementById('filePreviewContainer');
            if (previewContainer) {
                previewContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }, 100);
    });

    // Clear message input after sending
    Livewire.on('messageSent', () => {
        if (messageInput) {
            messageInput.value = '';
        }
    });
});
</script>

<style>
.file-preview-container {
    padding: 10px;
    background: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    min-height: 50px;
}

.file-preview-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 8px;
    animation: fadeIn 0.3s ease-in;
    border-left: 4px solid #28a745;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.file-preview-image {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 4px;
    margin-right: 12px;
}

.file-icon {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e9ecef;
    border-radius: 4px;
    margin-right: 12px;
    font-size: 1.5rem;
}

.file-details {
    flex: 1;
}

.file-name {
    font-weight: 500;
    font-size: 14px;
    margin-bottom: 2px;
    word-break: break-all;
}

.file-size {
    font-size: 12px;
    color: #6c757d;
    margin-bottom: 4px;
}

.file-status {
    font-size: 12px;
    font-weight: 500;
}

.file-status .text-success {
    display: flex;
    align-items: center;
    gap: 4px;
}

.remove-file-btn {
    background: none;
    border: none;
    color: #dc3545;
    cursor: pointer;
    padding: 5px;
    font-size: 16px;
    margin-left: 10px;
}

.remove-file-btn:hover {
    color: #bd2130;
}

.upload-status-messages {
    min-height: 60px;
}

.alert-success {
    border-left: 4px solid #28a745;
}

/* Loading states */
.send-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.input-action-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.chat-input:disabled {
    background-color: #f8f9fa;
    cursor: not-allowed;
}

.progress-bar-animated {
    animation: progress-bar-stripes 1s linear infinite;
}

@keyframes progress-bar-stripes {
    0% { background-position-x: 1rem; }
}
</style>
