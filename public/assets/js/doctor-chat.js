/**
 * Doctor Chat JavaScript
 * Handles real-time messaging, file uploads, and weight tracking for doctor interface
 */

document.addEventListener('DOMContentLoaded', function() {
    const doctorId = document.getElementById('doctor-id')?.value;
    const chatId = document.getElementById('chat-id')?.value;

    let isTyping = false;
    let typingTimer = null;
    let lastTypingTime = 0;

    const pusher = new Pusher('3bcd368075632abdeab7', {
        cluster: 'ap2',
        encrypted: true,
        enabledTransports: ['ws', 'wss'],
        forceTLS: true
    });

    let doctorChannel, userChannel, chatChannel;

    pusher.connection.bind('connected', () => {
        setupChatChannels();
    });

    function setupChatChannels() {
        if (chatId) {
            chatChannel = pusher.subscribe(`chat.${chatId}`);
            chatChannel.bind('new.message', handleNewMessage);
            chatChannel.bind('user.typing', handleTypingEvent);
        }

        if (doctorId) {
            doctorChannel = pusher.subscribe(`doctor.chat.${doctorId}`);
            doctorChannel.bind('new.message', handleNewMessage);
            doctorChannel.bind('user.typing', handleTypingEvent);
        }
    }

    function handleNewMessage(data) {
        // Skip own messages
        if (data.sender_type === 'doctor' ||
            (data.sender_type && data.sender_type.includes('Doctor')) ||
            parseInt(data.sender_id) === parseInt(doctorId)) {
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
        const isFromUser = data.sender_type === 'user' ||
                          (data.sender_type && data.sender_type.includes('User'));
        const isNotFromSelf = parseInt(data.sender_id) !== parseInt(doctorId);

        if (isFromUser && isNotFromSelf) {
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

        fetch('/doctor/chats/typing', {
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
        }).catch(err => {});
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
                <span>${isSent ? 'You' : (message.sender_name || 'Patient')}</span>
                <span class="message-time">${formattedTime}</span>
            </div>
            <div>${messageContent}</div>
        `;

        chatHistory.appendChild(messageDiv);
        chatHistory.scrollTop = chatHistory.scrollHeight;
    }

    // Function to immediately show sent message in UI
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
            const notification = new Notification('New Message from Patient', {
                body: data.message ? data.message.substring(0, 100) : 'New message received',
                icon: '/assets/images/icons/notification.png'
            });
            setTimeout(() => notification.close(), 5000);
        }
    }

    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }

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
            const fileInput = document.getElementById('fileInput');

            // Get message content
            const messageContent = richTextEditor ? richTextEditor.innerHTML.trim() : '';
            const hasMessage = messageContent.length > 0 && messageContent !== '<br>' && messageContent !== '<div><br></div>';
            const hasAttachment = fileInput?.files?.length > 0;

            // Check if we have either message or attachment
            if (!hasMessage && !hasAttachment) {
                alert('Please enter a message or select a file to send.');
                return;
            }

            const submitBtn = this.querySelector('.send-btn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.6';
            }

            // Create FormData properly
            const formData = new FormData();

            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrfToken) {
                formData.append('_token', csrfToken);
            }

            // Add required fields
            formData.append('chat_id', document.querySelector('input[name="chat_id"]').value);
            formData.append('user_id', document.querySelector('input[name="user_id"]').value);

            // Add message content (even if empty, but only if we have content)
            if (hasMessage) {
                formData.append('message', messageContent);
            }

            // Add attachment if exists
            if (hasAttachment) {
                formData.append('attachment', fileInput.files[0]);
            }

            // Create temporary message data for immediate UI display
            const tempMessageData = {
                id: 'temp-' + Date.now(),
                message: hasMessage ? messageContent : '',
                attachment: null,
                sender_type: 'doctor',
                sender_id: doctorId,
                sender_name: 'You',
                created_at: new Date().toISOString(),
                type: hasAttachment ? 'file' : 'text'
            };

            // If there's a file, add it to temp data for preview
            if (hasAttachment && fileInput.files[0]) {
                const file = fileInput.files[0];
                tempMessageData.attachment = URL.createObjectURL(file);
            }

            // Immediately add the message to UI
            addSentMessageToUI(tempMessageData);

            // Clear the input fields
            if (richTextEditor) richTextEditor.innerHTML = '';
            clearFilePreview();

            fetch(messageForm.getAttribute('action'), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken || '',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                // Replace temporary message with real one from server
                if (data.status === 'success' && data.data) {
                    const tempMessage = document.querySelector(`[data-message-id="${tempMessageData.id}"]`);
                    if (tempMessage) {
                        tempMessage.remove();
                    }
                    addSentMessageToUI(data.data);
                } else if (data.status === 'error') {
                    // Remove temporary message if there was an error
                    const tempMessage = document.querySelector(`[data-message-id="${tempMessageData.id}"]`);
                    if (tempMessage) {
                        tempMessage.remove();
                    }
                    alert('Error: ' + (data.message || 'Failed to send message'));
                }
            })
            .catch(error => {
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
                            <img src="${e.target.result}" alt="${file.name}">
                            <span>${file.name}</span>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="clearFilePreview()">×</button>
                    </div>
                `;
            } else if (file.type.startsWith('video/')) {
                previewHTML = `
                    <div class="file-preview-item">
                        <div class="file-preview-info">
                            <video src="${e.target.result}" controls style="max-width: 100px; max-height: 100px;"></video>
                            <span>${file.name}</span>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="clearFilePreview()">×</button>
                    </div>
                `;
            } else if (file.type.startsWith('audio/')) {
                previewHTML = `
                    <div class="file-preview-item">
                        <div class="file-preview-info">
                            <audio src="${e.target.result}" controls></audio>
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

        fetch('/doctor/chats/mark-read', {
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

    // Make clearFilePreview available globally
    window.clearFilePreview = clearFilePreview;

    // Weight Tracking Functions for Doctor
    let doctorWeightChart = null;

    function setupWeightTracking() {
        // Load weight data when tracking tab is shown
        const trackingTab = document.getElementById('trackingTab');
        if (trackingTab) {
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'attributes' && mutation.attributeName === 'style') {
                        if (trackingTab.style.display !== 'none') {
                            createDoctorWeightChart();
                        }
                    }
                });
            });
            observer.observe(trackingTab, { attributes: true });
        }
    }

    function createDoctorWeightChart() {
        const ctx = document.getElementById('doctorWeightChart');
        if (!ctx) {
            return;
        }

        // Get weight data from PHP (passed from controller)
        const weightData = window.weightData || {};

        // Destroy existing chart if it exists
        if (doctorWeightChart) {
            doctorWeightChart.destroy();
        }

        // Check if we have data
        if (!weightData.chartData || !weightData.chartData.labels || weightData.chartData.labels.length === 0) {
            ctx.getContext('2d').clearRect(0, 0, ctx.width, ctx.height);
            ctx.getContext('2d').font = '16px Arial';
            ctx.getContext('2d').fillStyle = '#45A9B6';
            ctx.getContext('2d').textAlign = 'center';
            ctx.getContext('2d').fillText('No weight data available', ctx.width/2, ctx.height/2);
            return;
        }

        // Calculate min and max for better Y-axis scaling
        const weights = weightData.chartData.weights;
        const minWeight = Math.min(...weights);
        const maxWeight = Math.max(...weights);
        const padding = Math.max((maxWeight - minWeight) * 0.1, 2); // At least 2kg padding

        doctorWeightChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: weightData.chartData.labels,
                datasets: [{
                    label: 'Weight (kg)',
                    data: weightData.chartData.weights,
                    borderColor: '#45A9B6',
                    backgroundColor: 'rgba(69, 169, 182, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#45A9B6',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                scales: {
                    y: {
                        min: minWeight - padding,
                        max: maxWeight + padding,
                        reverse: false, // Keep normal direction (higher at top)
                        title: {
                            display: true,
                            text: 'Weight (kg)',
                            font: {
                                size: 14,
                                weight: 'bold'
                            },
                            color: '#45A9B6'
                        },
                        grid: {
                            color: 'rgba(69, 169, 182, 0.2)'
                        },
                        ticks: {
                            color: '#45A9B6'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Date',
                            font: {
                                size: 14,
                                weight: 'bold'
                            },
                            color: '#45A9B6'
                        },
                        grid: {
                            color: 'rgba(69, 169, 182, 0.2)'
                        },
                        ticks: {
                            color: '#45A9B6'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            color: '#45A9B6',
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(69, 169, 182, 0.9)',
                        titleColor: 'white',
                        bodyColor: 'white',
                        borderColor: '#45A9B6',
                        borderWidth: 2,
                        callbacks: {
                            label: function(context) {
                                const weight = context.parsed.y;
                                const difference = weightData.chartData.weightDifferences[context.dataIndex];
                                return `Weight: ${weight} kg${difference > 0 ? ` (Lost: ${difference.toFixed(1)} kg)` : ''}`;
                            }
                        }
                    }
                }
            }
        });
    }

    // Video Recording Functionality
    let videoRecorder = null;
    let videoRecordedChunks = [];
    let videoStream = null;
    let videoRecordingTimer = null;
    let videoRecordingStartTime = null;
    let isVideoRecording = false;
    let isVideoPaused = false;
    let videoRecordModal = null;

    // Mobile camera support
    let availableCameras = [];
    let currentCameraIndex = 0;
    let currentFacingMode = 'user'; // 'user' for front, 'environment' for back
    let isMobileDevice = false;

    function setupVideoRecording() {
        // Detect mobile device
        isMobileDevice = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ||
                        ('ontouchstart' in window) ||
                        (navigator.maxTouchPoints > 0);

        const videoRecordBtn = document.getElementById('videoRecordBtn');
        videoRecordModal = new bootstrap.Modal(document.getElementById('videoRecordModal'));
        const videoPreview = document.getElementById('videoPreview');
        const startVideoRecordingBtn = document.getElementById('startRecordingBtn');
        const stopVideoRecordingBtn = document.getElementById('stopRecordingBtn');
        const pauseVideoRecordingBtn = document.getElementById('pauseRecordingBtn');
        const resumeVideoRecordingBtn = document.getElementById('resumeRecordingBtn');
        const recordedVideoContainer = document.getElementById('recordedVideoContainer');
        const recordedVideo = document.getElementById('recordedVideo');
        const retakeVideoBtn = document.getElementById('retakeVideoBtn');
        const sendVideoBtn = document.getElementById('sendVideoBtn');
        const recordingStatus = document.getElementById('recordingStatus');
        const recordingTimerElement = document.querySelector('.recording-timer');

        // Mobile camera controls
        const switchCameraBtn = document.getElementById('switchCameraBtn');
        const cameraControls = document.getElementById('cameraControls');
        const cameraPermissionOverlay = document.getElementById('cameraPermissionOverlay');
        const requestCameraPermissionBtn = document.getElementById('requestCameraPermissionBtn');

        if (videoRecordBtn) {
            videoRecordBtn.addEventListener('click', () => openVideoRecordingModal());
        }
        if (startVideoRecordingBtn) {
            startVideoRecordingBtn.addEventListener('click', () => startVideoRecording());
        }
        if (stopVideoRecordingBtn) {
            stopVideoRecordingBtn.addEventListener('click', () => stopVideoRecording());
        }
        if (pauseVideoRecordingBtn) {
            pauseVideoRecordingBtn.addEventListener('click', () => pauseVideoRecording());
        }
        if (resumeVideoRecordingBtn) {
            resumeVideoRecordingBtn.addEventListener('click', () => resumeVideoRecording());
        }
        if (retakeVideoBtn) {
            retakeVideoBtn.addEventListener('click', () => retakeVideo());
        }
        if (sendVideoBtn) {
            sendVideoBtn.addEventListener('click', () => sendVideo());
        }

        // Mobile camera switching
        if (switchCameraBtn) {
            switchCameraBtn.addEventListener('click', () => switchCamera());
        }

        if (requestCameraPermissionBtn) {
            requestCameraPermissionBtn.addEventListener('click', () => requestCameraPermission());
        }

        // Clean up when modal is hidden
        const videoModal = document.getElementById('videoRecordModal');
        if (videoModal) {
            videoModal.addEventListener('hidden.bs.modal', () => {
                if (videoStream) {
                    videoStream.getTracks().forEach(track => track.stop());
                }
                resetVideoRecorder();
            });

            // Add manual close button handler as fallback
            const closeBtn = videoModal.querySelector('.btn-close');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    if (videoStream) {
                        videoStream.getTracks().forEach(track => track.stop());
                    }
                    resetVideoRecorder();
                });
            }
        }
    }

    // Mobile camera helper functions
    async function getAvailableCameras() {
        try {
            const devices = await navigator.mediaDevices.enumerateDevices();
            availableCameras = devices.filter(device => device.kind === 'videoinput');

            // Sort cameras: front camera first, then back camera
            availableCameras.sort((a, b) => {
                const aLabel = a.label.toLowerCase();
                const bLabel = b.label.toLowerCase();

                if (aLabel.includes('front') || aLabel.includes('user')) return -1;
                if (bLabel.includes('front') || bLabel.includes('user')) return 1;
                if (aLabel.includes('back') || aLabel.includes('environment')) return 1;
                if (bLabel.includes('back') || bLabel.includes('environment')) return -1;

                return 0;
            });

            console.log('Available cameras:', availableCameras);
        } catch (error) {
            console.error('Error getting cameras:', error);
            availableCameras = [];
        }
    }

    function getMobileVideoConstraints() {
        const baseConstraints = {
            audio: true
        };

        if (isMobileDevice) {
            baseConstraints.video = {
                facingMode: currentFacingMode,
                width: { ideal: 1280, max: 1920 },
                height: { ideal: 720, max: 1080 },
                frameRate: { ideal: 30, max: 60 }
            };
        } else {
            baseConstraints.video = {
                width: { ideal: 1280 },
                height: { ideal: 720 },
                facingMode: 'user'
            };
        }

        return baseConstraints;
    }

    async function switchCamera() {
        if (availableCameras.length <= 1) {
            showToast('Only one camera available', 'info');
            return;
        }

        try {
            // Stop current stream
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
            }

            // Switch to next camera
            currentCameraIndex = (currentCameraIndex + 1) % availableCameras.length;

            // Update facing mode based on camera
            const currentCamera = availableCameras[currentCameraIndex];
            if (currentCamera.label.toLowerCase().includes('back') ||
                currentCamera.label.toLowerCase().includes('environment')) {
                currentFacingMode = 'environment';
            } else {
                currentFacingMode = 'user';
            }

            // Get new stream
            const constraints = getMobileVideoConstraints();
            videoStream = await navigator.mediaDevices.getUserMedia(constraints);

            // Update video preview
            const videoPreview = document.getElementById('videoPreview');
            if (videoPreview) {
                videoPreview.srcObject = videoStream;
                videoPreview.className = currentFacingMode === 'user' ? '' : 'back-camera';
            }

            updateCameraLabel();
            showToast(`Switched to ${currentFacingMode === 'user' ? 'front' : 'back'} camera`, 'success');
        } catch (error) {
            console.error('Error switching camera:', error);
            showToast('Failed to switch camera', 'error');
        }
    }

    function updateCameraLabel() {
        const currentCameraLabel = document.getElementById('currentCameraLabel');
        if (currentCameraLabel) {
            currentCameraLabel.textContent = currentFacingMode === 'user' ? 'Front' : 'Back';
        }
    }

    async function requestCameraPermission() {
        try {
            await openVideoRecordingModal();
        } catch (error) {
            console.error('Error requesting camera permission:', error);
            showToast('Camera permission denied', 'error');
        }
    }

    async function openVideoRecordingModal() {
        try {
            // Show camera permission overlay initially
            const cameraPermissionOverlay = document.getElementById('cameraPermissionOverlay');
            const cameraControls = document.getElementById('cameraControls');

            if (cameraPermissionOverlay) {
                cameraPermissionOverlay.style.display = 'flex';
            }

            // Get available cameras first
            await getAvailableCameras();

            // Request camera access with mobile-optimized constraints
            const constraints = getMobileVideoConstraints();
            videoStream = await navigator.mediaDevices.getUserMedia(constraints);

            const videoPreview = document.getElementById('videoPreview');
            if (videoPreview) {
                videoPreview.srcObject = videoStream;
                videoPreview.className = currentFacingMode === 'user' ? '' : 'back-camera';
            }

            // Hide permission overlay and show camera controls on mobile
            if (cameraPermissionOverlay) {
                cameraPermissionOverlay.style.display = 'none';
            }

            if (isMobileDevice && availableCameras.length > 1 && cameraControls) {
                cameraControls.style.display = 'block';
                updateCameraLabel();
            }

            videoRecordModal.show();
        } catch (error) {
            console.error('Error accessing camera:', error);
            const cameraPermissionOverlay = document.getElementById('cameraPermissionOverlay');
            if (cameraPermissionOverlay) {
                cameraPermissionOverlay.style.display = 'flex';
            }
            showToast('Unable to access camera. Please check your permissions.', 'error');
        }
    }

    function startVideoRecording() {
        if (!videoStream) return;

        videoRecordedChunks = [];
        videoRecorder = new MediaRecorder(videoStream, {
            mimeType: 'video/webm;codecs=vp9'
        });

        videoRecorder.ondataavailable = (event) => {
            if (event.data.size > 0) {
                videoRecordedChunks.push(event.data);
            }
        };

        videoRecorder.onstop = () => {
            const blob = new Blob(videoRecordedChunks, { type: 'video/webm' });
            const url = URL.createObjectURL(blob);
            const recordedVideo = document.getElementById('recordedVideo');
            const recordedVideoContainer = document.getElementById('recordedVideoContainer');
            const recordingStatus = document.getElementById('recordingStatus');
            recordedVideo.src = url;
            recordedVideoContainer.style.display = 'block';
            recordingStatus.style.display = 'none';
            stopVideoRecording();
        };

        videoRecorder.start();
        isVideoRecording = true;
        videoRecordingStartTime = Date.now();

        // Update UI
        const startVideoRecordingBtn = document.getElementById('startRecordingBtn');
        const stopVideoRecordingBtn = document.getElementById('stopRecordingBtn');
        const pauseVideoRecordingBtn = document.getElementById('pauseRecordingBtn');
        const recordingStatus = document.getElementById('recordingStatus');
        startVideoRecordingBtn.style.display = 'none';
        stopVideoRecordingBtn.style.display = 'inline-block';
        pauseVideoRecordingBtn.style.display = 'inline-block';
        recordingStatus.style.display = 'block';

        // Start timer
        startVideoTimer();
    }

    function stopVideoRecording() {
        if (videoRecorder && isVideoRecording) {
            videoRecorder.stop();
        }
        isVideoRecording = false;
        isVideoPaused = false;
        clearInterval(videoRecordingTimer);
        const startVideoRecordingBtn = document.getElementById('startRecordingBtn');
        const stopVideoRecordingBtn = document.getElementById('stopRecordingBtn');
        const pauseVideoRecordingBtn = document.getElementById('pauseRecordingBtn');
        const resumeVideoRecordingBtn = document.getElementById('resumeRecordingBtn');
        startVideoRecordingBtn.style.display = 'inline-block';
        stopVideoRecordingBtn.style.display = 'none';
        pauseVideoRecordingBtn.style.display = 'none';
        resumeVideoRecordingBtn.style.display = 'none';
    }

    function pauseVideoRecording() {
        if (videoRecorder && isVideoRecording && !isVideoPaused) {
            videoRecorder.pause();
            isVideoPaused = true;
            const pauseVideoRecordingBtn = document.getElementById('pauseRecordingBtn');
            const resumeVideoRecordingBtn = document.getElementById('resumeRecordingBtn');
            pauseVideoRecordingBtn.style.display = 'none';
            resumeVideoRecordingBtn.style.display = 'inline-block';
            clearInterval(videoRecordingTimer);
        }
    }

    function resumeVideoRecording() {
        if (videoRecorder && isVideoRecording && isVideoPaused) {
            videoRecorder.resume();
            isVideoPaused = false;
            const resumeVideoRecordingBtn = document.getElementById('resumeVideoRecordingBtn');
            const pauseVideoRecordingBtn = document.getElementById('pauseVideoRecordingBtn');
            resumeVideoRecordingBtn.style.display = 'none';
            pauseVideoRecordingBtn.style.display = 'inline-block';
            startVideoTimer();
        }
    }

    function retakeVideo() {
        const recordedVideoContainer = document.getElementById('recordedVideoContainer');
        const startVideoRecordingBtn = document.getElementById('startRecordingBtn');
        const stopVideoRecordingBtn = document.getElementById('stopRecordingBtn');
        const pauseVideoRecordingBtn = document.getElementById('pauseRecordingBtn');
        const resumeVideoRecordingBtn = document.getElementById('resumeRecordingBtn');
        const recordingStatus = document.getElementById('recordingStatus');
        recordedVideoContainer.style.display = 'none';
        startVideoRecordingBtn.style.display = 'inline-block';
        stopVideoRecordingBtn.style.display = 'none';
        pauseVideoRecordingBtn.style.display = 'none';
        resumeVideoRecordingBtn.style.display = 'none';
        recordingStatus.style.display = 'none';
        clearInterval(videoRecordingTimer);
        isVideoRecording = false;
        isVideoPaused = false;
    }

    function sendVideo() {
        if (videoRecordedChunks.length > 0) {
            const blob = new Blob(videoRecordedChunks, { type: 'video/webm' });
            sendVideoMessage(blob);
        }
    }

    function startVideoTimer() {
        videoRecordingTimer = setInterval(() => {
            const elapsed = Math.floor((Date.now() - videoRecordingStartTime) / 1000);
            const minutes = Math.floor(elapsed / 60);
            const seconds = elapsed % 60;
            const recordingTimerElement = document.querySelector('.recording-timer');
            recordingTimerElement.textContent =
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }, 1000);
    }

    function resetVideoRecorder() {
        videoRecordedChunks = [];
        const recordedVideoContainer = document.getElementById('recordedVideoContainer');
        const recordingStatus = document.getElementById('recordingStatus');
        const cameraControls = document.getElementById('cameraControls');
        const cameraPermissionOverlay = document.getElementById('cameraPermissionOverlay');

        if (recordedVideoContainer) recordedVideoContainer.style.display = 'none';
        if (recordingStatus) recordingStatus.style.display = 'none';
        if (cameraControls) cameraControls.style.display = 'none';
        if (cameraPermissionOverlay) cameraPermissionOverlay.style.display = 'none';

        clearInterval(videoRecordingTimer);
        isVideoRecording = false;
        isVideoPaused = false;

        // Reset camera state
        currentCameraIndex = 0;
        currentFacingMode = 'user';
        availableCameras = [];
    }

    function sendVideoMessage(videoBlob) {
        const formData = new FormData();
        formData.append('attachment', videoBlob, 'video-message.webm');
        formData.append('message', 'Video message');
        formData.append('chat_id', chatId);
        formData.append('user_id', document.querySelector('input[name="user_id"]').value);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

        // Show loading state
        const sendVideoBtn = document.getElementById('sendVideoBtn');
        sendVideoBtn.disabled = true;
        sendVideoBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Sending...';

        fetch('/doctor/chats/send', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Video send response:', data);
            if (data.status === 'success' || data.success) {
                // Show success message
                showToast('Video message sent successfully!', 'success');

                // Add the message to chat immediately
                addVideoMessageToChat(data.data);

                // Reset recorder first, then close modal
                resetVideoRecorder();
                videoRecordModal.hide();
            } else {
                throw new Error(data.message || 'Failed to send video message');
            }
        })
        .catch(error => {
            console.error('Error sending video:', error);
            showToast('Failed to send video message: ' + error.message, 'error');
        })
        .finally(() => {
            // Reset button state
            sendVideoBtn.disabled = false;
            sendVideoBtn.innerHTML = '<i class="bi bi-send me-2"></i>Send Video';
        });
    }

    function addVideoMessageToChat(messageData) {
        const chatHistory = document.querySelector('.chat-history');
        if (!chatHistory) return;

        // Create new message element
        const messageElement = document.createElement('div');
        messageElement.className = 'message sent';
        messageElement.setAttribute('data-message-id', messageData.id);

        messageElement.innerHTML = `
            <div class="message-header">
                <span>You</span>
                <span class="message-time">${messageData.formatted_time}</span>
            </div>
            <div>
                <video controls style="max-width: 200px; border-radius: 8px;">
                    <source src="/storage/${messageData.attachment}" type="video/webm">
                    Your browser does not support the video tag.
                </video>
            </div>
        `;

        // Add the message to the end of chat history
        chatHistory.appendChild(messageElement);

        // Scroll to bottom smoothly
        setTimeout(() => {
            chatHistory.scrollTo({
                top: chatHistory.scrollHeight,
                behavior: 'smooth'
            });
        }, 100);
    }

    // Voice Recording Functionality
    let audioRecorder = null;
    let audioRecordedChunks = [];
    let audioStream = null;
    let audioRecordingTimer = null;
    let audioRecordingStartTime = null;
    let isAudioRecording = false;
    let isAudioPaused = false;
    let voiceRecordModal = null;

    function setupVoiceRecording() {
        const voiceRecordBtn = document.getElementById('voiceRecordBtn');
        voiceRecordModal = new bootstrap.Modal(document.getElementById('voiceRecordModal'));
        const startVoiceRecordingBtn = document.getElementById('startVoiceRecordingBtn');
        const stopVoiceRecordingBtn = document.getElementById('stopVoiceRecordingBtn');
        const pauseVoiceRecordingBtn = document.getElementById('pauseVoiceRecordingBtn');
        const resumeVoiceRecordingBtn = document.getElementById('resumeVoiceRecordingBtn');
        const recordedAudioContainer = document.getElementById('recordedAudioContainer');
        const recordedAudio = document.getElementById('recordedAudio');
        const retakeAudioBtn = document.getElementById('retakeAudioBtn');
        const sendAudioBtn = document.getElementById('sendAudioBtn');
        const recordingStatusVoice = document.getElementById('recordingStatusVoice');
        const recordingTimerVoiceElement = document.querySelector('.recording-timer-voice');
        const voiceWave = document.getElementById('voiceWave');

        if (voiceRecordBtn) {
            voiceRecordBtn.addEventListener('click', () => openVoiceRecordingModal());
        }
        if (startVoiceRecordingBtn) {
            startVoiceRecordingBtn.addEventListener('click', () => startVoiceRecording());
        }
        if (stopVoiceRecordingBtn) {
            stopVoiceRecordingBtn.addEventListener('click', () => stopVoiceRecording());
        }
        if (pauseVoiceRecordingBtn) {
            pauseVoiceRecordingBtn.addEventListener('click', () => pauseVoiceRecording());
        }
        if (resumeVoiceRecordingBtn) {
            resumeVoiceRecordingBtn.addEventListener('click', () => resumeVoiceRecording());
        }
        if (retakeAudioBtn) {
            retakeAudioBtn.addEventListener('click', () => retakeAudio());
        }
        if (sendAudioBtn) {
            sendAudioBtn.addEventListener('click', () => sendAudio());
        }

        // Clean up when modal is hidden
        const voiceModal = document.getElementById('voiceRecordModal');
        if (voiceModal) {
            voiceModal.addEventListener('hidden.bs.modal', () => {
                if (audioStream) {
                    audioStream.getTracks().forEach(track => track.stop());
                }
                resetVoiceRecorder();
            });

            // Add manual close button handler as fallback
            const closeBtn = voiceModal.querySelector('.btn-close');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    if (audioStream) {
                        audioStream.getTracks().forEach(track => track.stop());
                    }
                    resetVoiceRecorder();
                });
            }
        }
    }

    async function openVoiceRecordingModal() {
        try {
            audioStream = await navigator.mediaDevices.getUserMedia({
                audio: {
                    echoCancellation: true,
                    noiseSuppression: true,
                    autoGainControl: true
                }
            });
            voiceRecordModal.show();
        } catch (error) {
            console.error('Error accessing microphone:', error);
            alert('Unable to access microphone. Please check your permissions.');
        }
    }

    function startVoiceRecording() {
        if (!audioStream) return;

        audioRecordedChunks = [];
        audioRecorder = new MediaRecorder(audioStream, {
            mimeType: 'audio/webm;codecs=opus'
        });

        audioRecorder.ondataavailable = (event) => {
            if (event.data.size > 0) {
                audioRecordedChunks.push(event.data);
            }
        };

        audioRecorder.onstop = () => {
            const blob = new Blob(audioRecordedChunks, { type: 'audio/webm' });
            const url = URL.createObjectURL(blob);
            const recordedAudio = document.getElementById('recordedAudio');
            const recordedAudioContainer = document.getElementById('recordedAudioContainer');
            const recordingStatusVoice = document.getElementById('recordingStatusVoice');
            recordedAudio.src = url;
            recordedAudioContainer.style.display = 'block';
            recordingStatusVoice.style.display = 'none';
            stopVoiceRecording();
        };

        audioRecorder.start();
        isAudioRecording = true;
        audioRecordingStartTime = Date.now();

        // Update UI
        const startVoiceRecordingBtn = document.getElementById('startVoiceRecordingBtn');
        const stopVoiceRecordingBtn = document.getElementById('stopVoiceRecordingBtn');
        const pauseVoiceRecordingBtn = document.getElementById('pauseVoiceRecordingBtn');
        const recordingStatusVoice = document.getElementById('recordingStatusVoice');
        startVoiceRecordingBtn.style.display = 'none';
        stopVoiceRecordingBtn.style.display = 'inline-block';
        pauseVoiceRecordingBtn.style.display = 'inline-block';
        recordingStatusVoice.style.display = 'block';

        // Start timer and wave animation
        startVoiceTimer();
        startWaveAnimation();
    }

    function stopVoiceRecording() {
        if (audioRecorder && isAudioRecording) {
            audioRecorder.stop();
        }
        isAudioRecording = false;
        isAudioPaused = false;
        clearInterval(audioRecordingTimer);
        stopWaveAnimation();
        const startVoiceRecordingBtn = document.getElementById('startVoiceRecordingBtn');
        const stopVoiceRecordingBtn = document.getElementById('stopVoiceRecordingBtn');
        const pauseVoiceRecordingBtn = document.getElementById('pauseVoiceRecordingBtn');
        const resumeVoiceRecordingBtn = document.getElementById('resumeVoiceRecordingBtn');
        startVoiceRecordingBtn.style.display = 'inline-block';
        stopVoiceRecordingBtn.style.display = 'none';
        pauseVoiceRecordingBtn.style.display = 'none';
        resumeVoiceRecordingBtn.style.display = 'none';
    }

    function pauseVoiceRecording() {
        if (audioRecorder && isAudioRecording && !isAudioPaused) {
            audioRecorder.pause();
            isAudioPaused = true;
            const pauseVoiceRecordingBtn = document.getElementById('pauseVoiceRecordingBtn');
            const resumeVoiceRecordingBtn = document.getElementById('resumeVoiceRecordingBtn');
            pauseVoiceRecordingBtn.style.display = 'none';
            resumeVoiceRecordingBtn.style.display = 'inline-block';
            clearInterval(audioRecordingTimer);
            stopWaveAnimation();
        }
    }

    function resumeVoiceRecording() {
        if (audioRecorder && isAudioRecording && isAudioPaused) {
            audioRecorder.resume();
            isAudioPaused = false;
            const resumeVoiceRecordingBtn = document.getElementById('resumeVoiceRecordingBtn');
            const pauseVoiceRecordingBtn = document.getElementById('pauseVoiceRecordingBtn');
            resumeVoiceRecordingBtn.style.display = 'none';
            pauseVoiceRecordingBtn.style.display = 'inline-block';
            startVoiceTimer();
            startWaveAnimation();
        }
    }

    function retakeAudio() {
        const recordedAudioContainer = document.getElementById('recordedAudioContainer');
        const startVoiceRecordingBtn = document.getElementById('startVoiceRecordingBtn');
        const stopVoiceRecordingBtn = document.getElementById('stopVoiceRecordingBtn');
        const pauseVoiceRecordingBtn = document.getElementById('pauseVoiceRecordingBtn');
        const resumeVoiceRecordingBtn = document.getElementById('resumeVoiceRecordingBtn');
        const recordingStatusVoice = document.getElementById('recordingStatusVoice');
        recordedAudioContainer.style.display = 'none';
        startVoiceRecordingBtn.style.display = 'inline-block';
        stopVoiceRecordingBtn.style.display = 'none';
        pauseVoiceRecordingBtn.style.display = 'none';
        resumeVoiceRecordingBtn.style.display = 'none';
        recordingStatusVoice.style.display = 'none';
        clearInterval(audioRecordingTimer);
        stopWaveAnimation();
        isAudioRecording = false;
        isAudioPaused = false;
    }

    function sendAudio() {
        if (audioRecordedChunks.length > 0) {
            const blob = new Blob(audioRecordedChunks, { type: 'audio/webm' });
            sendAudioMessage(blob);
        }
    }

    function startVoiceTimer() {
        audioRecordingTimer = setInterval(() => {
            const elapsed = Math.floor((Date.now() - audioRecordingStartTime) / 1000);
            const minutes = Math.floor(elapsed / 60);
            const seconds = elapsed % 60;
            const recordingTimerVoiceElement = document.querySelector('.recording-timer-voice');
            recordingTimerVoiceElement.textContent =
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }, 1000);
    }

    function startWaveAnimation() {
        const voiceWave = document.getElementById('voiceWave');
        const bars = voiceWave.querySelectorAll('.wave-bar');
        bars.forEach(bar => {
            bar.style.animation = 'wave 1s ease-in-out infinite';
        });
    }

    function stopWaveAnimation() {
        const voiceWave = document.getElementById('voiceWave');
        const bars = voiceWave.querySelectorAll('.wave-bar');
        bars.forEach(bar => {
            bar.style.animation = 'none';
        });
    }

    function resetVoiceRecorder() {
        audioRecordedChunks = [];
        const recordedAudioContainer = document.getElementById('recordedAudioContainer');
        const recordingStatusVoice = document.getElementById('recordingStatusVoice');
        recordedAudioContainer.style.display = 'none';
        recordingStatusVoice.style.display = 'none';
        clearInterval(audioRecordingTimer);
        stopWaveAnimation();
        isAudioRecording = false;
        isAudioPaused = false;
    }

    function sendAudioMessage(audioBlob) {
        const formData = new FormData();
        formData.append('attachment', audioBlob, 'voice-message.webm');
        formData.append('message', 'Voice message');
        formData.append('chat_id', chatId);
        formData.append('user_id', document.querySelector('input[name="user_id"]').value);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

        // Show loading state
        const sendAudioBtn = document.getElementById('sendAudioBtn');
        sendAudioBtn.disabled = true;
        sendAudioBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Sending...';

        fetch('/doctor/chats/send', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Audio send response:', data);
            if (data.status === 'success' || data.success) {
                // Show success message
                showToast('Voice message sent successfully!', 'success');

                // Add the message to chat immediately
                addAudioMessageToChat(data.data);

                // Reset recorder first, then close modal
                resetVoiceRecorder();
                voiceRecordModal.hide();
            } else {
                throw new Error(data.message || 'Failed to send voice message');
            }
        })
        .catch(error => {
            console.error('Error sending audio:', error);
            showToast('Failed to send voice message: ' + error.message, 'error');
        })
        .finally(() => {
            // Reset button state
            sendAudioBtn.disabled = false;
            sendAudioBtn.innerHTML = '<i class="bi bi-send me-2"></i>Send Audio';
        });
    }

    function addAudioMessageToChat(messageData) {
        const chatHistory = document.querySelector('.chat-history');
        if (!chatHistory) return;

        // Create new message element
        const messageElement = document.createElement('div');
        messageElement.className = 'message sent';
        messageElement.setAttribute('data-message-id', messageData.id);

        messageElement.innerHTML = `
            <div class="message-header">
                <span>You</span>
                <span class="message-time">${messageData.formatted_time}</span>
            </div>
            <div>
                <audio controls style="max-width: 200px;">
                    <source src="/storage/${messageData.attachment}" type="audio/webm">
                    Your browser does not support the audio tag.
                </audio>
            </div>
        `;

        // Add the message to the end of chat history
        chatHistory.appendChild(messageElement);

        // Scroll to bottom smoothly
        setTimeout(() => {
            chatHistory.scrollTo({
                top: chatHistory.scrollHeight,
                behavior: 'smooth'
            });
        }, 100);
    }

    function showToast(message, type) {
        // Create toast container if it doesn't exist
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
            toastContainer.style.zIndex = '9999';
            document.body.appendChild(toastContainer);
        }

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

    // Initialize all functions
    setupFormSubmission();
    setupTabSwitching();
    setupRichTextEditor();
    setupFileHandling();
    setupTypingDetection();
    markMessagesAsRead();
    setupInitialScroll();
    setupWeightTracking();
    setupVideoRecording();
    setupVoiceRecording();
});
