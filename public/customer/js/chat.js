
 document.addEventListener('DOMContentLoaded', function() {
    // Chat-specific variables
    const userId = document.getElementById('user-id')?.value;
    const chatId = document.getElementById('chat-id')?.value;

    let isTyping = false;
    let typingTimer = null;
    let lastTypingTime = 0;

    // Initialize chat only if chat elements exist
    if (document.getElementById('chat')) {
        initializeChat();
    }

    // Initialize image upload modal if it exists
    if (document.getElementById('uploadModal')) {
        initializeImageUpload();
    }

    function initializeChat() {
        const pusher = new Pusher('3bcd368075632abdeab7', {
            cluster: 'ap2',
            encrypted: true,
            enabledTransports: ['ws', 'wss'],
            forceTLS: true
        });

        pusher.connection.bind('connected', () => {
             setupChatChannels();
        });

        setupChatFunctions();
    }

    function setupChatChannels() {
        if (userId) {
            const userChannel = pusher.subscribe(`user.chat.${userId}`);
            userChannel.bind('new.message', handleNewMessage);
            userChannel.bind('user.typing', handleTypingEvent);
         }

        if (chatId) {
            const chatChannel = pusher.subscribe(`chat.${chatId}`);
            chatChannel.bind('new.message', handleNewMessage);
            chatChannel.bind('user.typing', handleTypingEvent);
         }
    }

    function setupChatFunctions() {
        setupFormSubmission();
        setupTabSwitching();
        setupRichTextEditor();
        setupFileHandling();
        setupTypingDetection();
        markMessagesAsRead();
        setupInitialScroll();
    }

    function handleNewMessage(data) {

        // Skip own messages
        if (data.sender_type === 'user' ||
            (data.sender_type && data.sender_type.includes('User')) ||
            parseInt(data.sender_id) === parseInt(userId)) {
             return;
        }

        // Check if message already exists
        const existingMessage = document.querySelector(`[data-message-id="${data.id}"]`);
        if (existingMessage) {
             return;
        }

         addMessageToUI(data, false);
        hideTypingIndicator();
        playNotificationSound();
        showBrowserNotification(data);
    }

    function handleTypingEvent(data) {

        const isFromDoctor = data.sender_type === 'doctor' ||
                           (data.sender_type && data.sender_type.includes('Doctor'));
        const isNotFromSelf = parseInt(data.sender_id) !== parseInt(userId);

        if (isFromDoctor && isNotFromSelf) {
             data.is_typing ? showTypingIndicator() : hideTypingIndicator();
        }
    }

    function setupTypingDetection() {
        const richTextEditor = document.getElementById('richMessageInput');

        if (richTextEditor) {
            richTextEditor.addEventListener('input', function() {
                const now = Date.now();
                if (now - lastTypingTime < 1000) return;

                lastTypingTime = now;
                if (typingTimer) clearTimeout(typingTimer);

                if (!isTyping) {
                    sendTypingEvent(true);
                    isTyping = true;
                }

                typingTimer = setTimeout(() => {
                    sendTypingEvent(false);
                    isTyping = false;
                }, 2000);
            });

            richTextEditor.addEventListener('blur', function() {
                if (isTyping) {
                    sendTypingEvent(false);
                    isTyping = false;
                    if (typingTimer) clearTimeout(typingTimer);
                }
            });
        }
    }

    function sendTypingEvent(typing) {
        if (!chatId) return;

        fetch('/chats/typing', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                chat_id: chatId,
                is_typing: typing
            })
        }).catch(err => console.warn('Typing failed:', err));
    }

    function showTypingIndicator() {
        const typingIndicator = document.getElementById('typingIndicator');
        if (typingIndicator) {
            typingIndicator.style.display = 'flex';
        }
    }

    function hideTypingIndicator() {
        const typingIndicator = document.getElementById('typingIndicator');
        if (typingIndicator) {
            typingIndicator.style.display = 'none';
        }
    }

    function addMessageToUI(message, isSent = false) {

        const chatHistory = document.querySelector('.chat-history');
        if (!chatHistory) {
            console.error('Chat history element not found');
            return;
        }

        const emptyChat = document.querySelector('.empty-chat');
        if (emptyChat) emptyChat.remove();

        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${isSent ? 'sent' : 'received'}`;
        messageDiv.dataset.messageId = message.id;

        const messageTime = new Date(message.created_at);
        const formattedTime = messageTime.toLocaleDateString('en-US', {
            month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit'
        });

        let messageContent = message.message || '';
        if (message.attachment) {
            const ext = message.attachment.split('.').pop().toLowerCase();
            if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {
                messageContent = `<img src="/storage/${message.attachment}" alt="Image" style="max-width: 200px; border-radius: 8px;">`;
            } else if (['mp3', 'wav'].includes(ext)) {
                messageContent = `<audio controls><source src="/storage/${message.attachment}" type="audio/${ext}"></audio>`;
            } else if (['mp4', 'webm', 'ogg'].includes(ext)) {
                messageContent = `<video controls style="max-width: 200px; border-radius: 8px;"><source src="/storage/${message.attachment}" type="video/${ext}"></video>`;
            } else {
                messageContent = `<a href="/storage/${message.attachment}" download>Download Attachment</a>`;
            }
        }

        messageDiv.innerHTML = `
            <div class="message-header">
                <span>${isSent ? 'You' : (message.sender_name || 'Doctor')}</span>
                <span class="message-time">${formattedTime}</span>
            </div>
            <div>${messageContent}</div>
        `;

        chatHistory.appendChild(messageDiv);
        chatHistory.scrollTop = chatHistory.scrollHeight;
    }

    function addSentMessageToUI(messageData) {
         addMessageToUI(messageData, true);
    }

    function playNotificationSound() {
        const audio = document.getElementById('notification-sound');
        if (audio) {
            audio.currentTime = 0;
            audio.play().catch(() => {});
        }
    }

    function showBrowserNotification(data) {
        if (Notification.permission === 'granted') {
            const notification = new Notification('New Message from Doctor', {
                body: data.message ? data.message.substring(0, 100) : 'New message received',
                icon: '/assets/images/icons/notification.png'
            });
            setTimeout(() => notification.close(), 5000);
        }
    }

    // FIXED: Proper form submission with file attachment handling
    function setupFormSubmission() {
        const messageForm = document.getElementById('messageForm');
        if (!messageForm) return;

        messageForm.addEventListener('submit', function(e) {
            e.preventDefault();

            if (isTyping) {
                sendTypingEvent(false);
                isTyping = false;
                if (typingTimer) clearTimeout(typingTimer);
            }

            const richTextEditor = document.getElementById('richMessageInput');
            const hiddenMessageInput = document.getElementById('hiddenMessageInput');
            const fileInput = document.getElementById('fileInput');

            // FIX: Properly set the message content
            if (richTextEditor && hiddenMessageInput) {
                hiddenMessageInput.value = richTextEditor.innerHTML;
            }

            const formData = new FormData(this);
            const hasMessage = richTextEditor && richTextEditor.innerHTML.trim().length > 0;
            const hasAttachment = fileInput?.files?.length > 0;

            if (!hasMessage && !hasAttachment) {
                alert('Please enter a message or select a file.');
                return;
            }

            const submitBtn = this.querySelector('.send-btn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.6';
            }

            // Create temporary message data for immediate UI display
            const tempMessageData = {
                id: 'temp-' + Date.now(),
                message: richTextEditor ? richTextEditor.innerHTML : '',
                attachment: null,
                sender_type: 'user',
                sender_id: userId,
                sender_name: 'You',
                created_at: new Date().toISOString(),
                type: hasAttachment ? 'file' : 'text'
            };

            // If there's a file, add it to temp data
            if (hasAttachment && fileInput.files[0]) {
                const file = fileInput.files[0];
                // Create object URL for preview
                tempMessageData.attachment = URL.createObjectURL(file);
                tempMessageData.fileName = file.name;
            }

            // Immediately add the message to UI
            addSentMessageToUI(tempMessageData);

            // Clear the input fields
            if (richTextEditor) richTextEditor.innerHTML = '';
            clearFilePreview();

            // FIX: Use the correct form action and method
            fetch(messageForm.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                // Replace temporary message with real one from server
                if (data.status === 'success' && data.data) {
                    const tempMessage = document.querySelector(`[data-message-id="${tempMessageData.id}"]`);
                    if (tempMessage) {
                        tempMessage.remove();
                    }
                    addSentMessageToUI(data.data);
                } else {
                    throw new Error(data.message || 'Failed to send message');
                }
            })
            .catch(error => {
                console.error('Failed to send message:', error);
                // Remove temporary message if sending failed
                const tempMessage = document.querySelector(`[data-message-id="${tempMessageData.id}"]`);
                if (tempMessage) {
                    tempMessage.remove();
                }
                alert('Failed to send message. Please try again.');
            })
            .finally(() => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                }
                if (fileInput) fileInput.value = '';
            });
        });
    }

    function setupTabSwitching() {
        const tabs = document.querySelectorAll('.header-tab');
        const tabContents = document.querySelectorAll('.tab-content > div');

        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                tabContents.forEach(content => content.style.display = 'none');

                const tabName = this.getAttribute('data-tab');
                const activeContent = document.getElementById(tabName + 'Tab');
                if (activeContent) activeContent.style.display = 'block';
            });
        });
    }

    function setupRichTextEditor() {
        const richTextEditor = document.getElementById('richMessageInput');
        const toolButtons = document.querySelectorAll('.tool-button');
        const formatDropdown = document.getElementById('formatDropdown');
        const linkButton = document.getElementById('linkButton');

        if (richTextEditor) {
            richTextEditor.contentEditable = true;
            richTextEditor.focus();

            toolButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const command = this.getAttribute('data-command');

                    if (command) {
                        document.execCommand(command, false, null);
                        richTextEditor.focus();
                    }
                });
            });

            if (formatDropdown) {
                formatDropdown.addEventListener('change', function() {
                    const selectedFormat = this.value;
                    document.execCommand('formatBlock', false, selectedFormat);
                    richTextEditor.focus();
                });
            }

            if (linkButton) {
                linkButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    const url = prompt('Enter URL:');
                    if (url) {
                        document.execCommand('createLink', false, url);
                    }
                    richTextEditor.focus();
                });
            }
        }
    }

    // FIXED: Proper file handling
    function setupFileHandling() {
        const fileInput = document.getElementById('fileInput');
        const fileUploadBtn = document.getElementById('fileUploadBtn');
        const filePreviewContainer = document.getElementById('filePreviewContainer');

        if (fileUploadBtn && fileInput) {
            fileUploadBtn.addEventListener('click', () => fileInput.click());
        }

        if (fileInput && filePreviewContainer) {
            fileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    showFilePreview(file);
                }
            });
        }
    }

    function showFilePreview(file) {
        const filePreviewContainer = document.getElementById('filePreviewContainer');
        if (!filePreviewContainer) return;

        const reader = new FileReader();

        reader.onload = function(e) {
            let previewHTML = '';

            if (file.type.startsWith('image/')) {
                previewHTML = `
                    <div class="file-preview-item">
                        <div class="file-preview-info">
                            <img src="${e.target.result}" alt="${file.name}" style="max-width: 60px; max-height: 60px;">
                            <span>${file.name}</span>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="clearFilePreview()">×</button>
                    </div>
                `;
            } else if (file.type.startsWith('video/')) {
                previewHTML = `
                    <div class="file-preview-item">
                        <div class="file-preview-info">
                            <video src="${e.target.result}" style="max-width: 60px; max-height: 60px;" muted></video>
                            <span>${file.name}</span>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="clearFilePreview()">×</button>
                    </div>
                `;
            } else if (file.type.startsWith('audio/')) {
                previewHTML = `
                    <div class="file-preview-item">
                        <div class="file-preview-info">
                            <audio src="${e.target.result}" controls style="max-width: 200px;"></audio>
                            <span>${file.name}</span>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="clearFilePreview()">×</button>
                    </div>
                `;
            } else {
                previewHTML = `
                    <div class="file-preview-item">
                        <div class="file-preview-info">
                            <i class="bi bi-file-earmark" style="font-size: 24px; margin-right: 10px;"></i>
                            <span>${file.name}</span>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="clearFilePreview()">×</button>
                    </div>
                `;
            }

            filePreviewContainer.innerHTML = previewHTML;
            filePreviewContainer.style.display = 'block';
        };

        reader.readAsDataURL(file);
    }

    function clearFilePreview() {
        const fileInput = document.getElementById('fileInput');
        const filePreviewContainer = document.getElementById('filePreviewContainer');

        if (fileInput) fileInput.value = '';
        if (filePreviewContainer) {
            filePreviewContainer.style.display = 'none';
            filePreviewContainer.innerHTML = '';
        }
    }

    function markMessagesAsRead() {
        if (!chatId) return;

        fetch('/chat/mark-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ chat_id: chatId })
        }).catch(() => {});
    }

    function setupInitialScroll() {
        const chatHistory = document.querySelector('.chat-history');
        if (chatHistory) chatHistory.scrollTop = chatHistory.scrollHeight;
    }

    // Make clearFilePreview available globally but namespaced
    window.chatUtils = {
        clearFilePreview: clearFilePreview
    };
});

// Image Upload Modal JavaScript - Separate from chat
function initializeImageUpload() {
    let currentImageId = null;
    let currentImageType = null;

    // Make functions available globally but namespaced
    window.imageUpload = {
        openUploadModal: function(type) {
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
        },

        uploadImages: function() {
            const form = document.getElementById('uploadForm');
            const formData = new FormData(form);
            const uploadBtn = document.getElementById('uploadBtn');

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
                    this.showToast('Images uploaded successfully!', 'success');
                    bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
                    location.reload();
                } else {
                    this.showToast(data.message || 'Upload failed', 'error');
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                this.showToast('Upload failed. Please try again.', 'error');
            })
            .finally(() => {
                uploadBtn.disabled = false;
                uploadBtn.innerHTML = '<i class="fas fa-upload me-1"></i>Upload';
            });
        },

        deleteImage: function(imageId, type) {
            if (confirm('Are you sure you want to delete this image?')) {
                this.showToast('Delete functionality requires backend implementation', 'error');
            }
        },

        showImagePreview: function(imageSrc, type = '', filename = '', date = '', imageId = null) {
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
        },

        deleteCurrentImage: function() {
            if (currentImageId) {
                this.deleteImage(currentImageId, currentImageType);
                bootstrap.Modal.getInstance(document.getElementById('imagePreviewModal')).hide();
            }
        },

        showToast: function(message, type) {
            const toastContainer = document.getElementById('toast-container') || this.createToastContainer();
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
        },

        createToastContainer: function() {
            const container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'top-0 p-3 toast-container position-fixed end-0';
            container.style.zIndex = '9999';
            document.body.appendChild(container);
            return container;
        }
    };

    // File input change handler for image upload modal
    const modalFileInput = document.getElementById('fileInput');
    if (modalFileInput) {
        modalFileInput.addEventListener('change', function(e) {
            const files = e.target.files;
            const preview = document.getElementById('filePreview');
            if (preview) {
                preview.innerHTML = '';

                if (files.length > 0) {
                    preview.innerHTML = `<strong>Selected ${files.length} file(s):</strong><br>`;
                    Array.from(files).forEach(file => {
                        preview.innerHTML += `<small class="text-muted">${file.name} (${(file.size/1024).toFixed(1)}KB)</small><br>`;
                    });
                }
            }
        });
    }
}

// Initialize Bootstrap tooltips if needed
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap components
    if (typeof bootstrap !== 'undefined') {
        // Tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Popovers
        const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
        const popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });
    }
});
