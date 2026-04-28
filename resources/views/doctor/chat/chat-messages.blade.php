{{-- Chat Messages Component --}}
<div class="chat-messages flex-grow-1" id="messagesContainer">
    @forelse($messages as $message)
        @php
            $isCurrentUserMessage = $message['is_sent_by_current_user'] ?? false;
        @endphp
        
        <div class="message-wrapper {{ $isCurrentUserMessage ? 'sent' : 'received' }}">
            @if(!$isCurrentUserMessage)
                <div class="message-avatar">
                    {{ strtoupper(substr($message['sender_name'] ?? 'U', 0, 2)) }}
                </div>
            @endif
            
            <div class="message-content">
                <div class="message-bubble {{ $isCurrentUserMessage ? 'sent' : 'received' }}">
                    @if($message['content'])
                        {!! nl2br($message['content']) !!}
                    @endif

                    @if($message['attachment'] ?? false)
                        <div class="message-attachment">
                            @php
                                $extension = pathinfo($message['attachment'], PATHINFO_EXTENSION);
                                $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                $isAudio = in_array(strtolower($extension), ['mp3', 'wav', 'ogg']);
                                $isVideo = in_array(strtolower($extension), ['mp4', 'avi', 'mov', 'webm']);
                            @endphp

                            @if($isImage)
                                <img src="{{ asset('storage/' . $message['attachment']) }}"
                                     alt="Image"
                                     onclick="openImageModal(this.src)"
                                     loading="lazy">
                            @elseif($isAudio)
                                <audio controls preload="metadata">
                                    <source src="{{ asset('storage/' . $message['attachment']) }}" type="audio/{{ $extension }}">
                                    Your browser does not support the audio element.
                                </audio>
                            @elseif($isVideo)
                                <video controls style="max-width: 100%; border-radius: 8px;" preload="metadata">
                                    <source src="{{ asset('storage/' . $message['attachment']) }}" type="video/{{ $extension }}">
                                    Your browser does not support the video element.
                                </video>
                            @else
                                <div class="file-attachment">
                                    @php
                                        $extension = strtolower($extension);
                                        $fileIcon = match (true) {
                                            $extension === 'pdf' => 'fas fa-file-pdf text-danger',
                                            in_array($extension, ['doc', 'docx']) => 'fas fa-file-word text-primary',
                                            in_array($extension, ['xls', 'xlsx']) => 'fas fa-file-excel text-success',
                                            in_array($extension, ['ppt', 'pptx']) => 'fas fa-file-powerpoint text-warning',
                                            in_array($extension, ['zip', 'rar']) => 'fas fa-file-archive text-secondary',
                                            in_array($extension, ['txt', 'rtf']) => 'fas fa-file-alt text-info',
                                            default => 'fas fa-file text-muted'
                                        };
                                    @endphp
                                    <i class="{{ $fileIcon }}"></i>
                                    <a href="{{ asset('storage/' . $message['attachment']) }}"
                                       target="_blank"
                                       download
                                       class="file-download-link">
                                        {{ basename($message['attachment']) }}
                                    </a>
                                    <small class="file-size text-muted">
                                        (Click to download)
                                    </small>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
                
                <div class="message-info {{ $isCurrentUserMessage ? 'sent-info' : 'received-info' }}">
                    <div class="message-time {{ $isCurrentUserMessage ? 'text-end me-2' : 'text-muted ms-2' }}">
                        @if(!$isCurrentUserMessage)
                            <small class="sender-name">{{ $message['sender_name'] }}</small> •
                        @endif
                        {{ $message['created_at']->format('g:i A') }}
                    </div>
                </div>
            </div>
            
            @if($isCurrentUserMessage)
                <div class="message-avatar sent-avatar">
                    {{ strtoupper(substr($message['sender_name'] ?? 'D', 0, 2)) }}
                </div>
            @endif
        </div>
    @empty
        <div class="py-5 text-center text-muted">
            <i class="mb-3 fas fa-comment-dots fa-3x"></i>
            <p>Start the conversation...</p>
        </div>
    @endforelse
</div>

<style>
.file-attachment {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    margin-top: 8px;
    transition: all 0.2s ease;
}

.file-attachment:hover {
    background: #e9ecef;
    border-color: #adb5bd;
}

.file-attachment i {
    font-size: 1.2rem;
    min-width: 20px;
}

.file-download-link {
    color: #495057;
    text-decoration: none;
    font-weight: 500;
    flex: 1;
}

.file-download-link:hover {
    color: #007bff;
    text-decoration: underline;
}

.file-size {
    font-size: 0.75rem;
    white-space: nowrap;
}

.message-attachment video {
    max-width: 100%;
    max-height: 300px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.message-attachment audio {
    width: 100%;
    max-width: 300px;
}

.message-attachment img {
    max-width: 100%;
    max-height: 300px;
    border-radius: 8px;
    cursor: pointer;
    transition: transform 0.2s ease;
}

.message-attachment img:hover {
    transform: scale(1.02);
}
</style>