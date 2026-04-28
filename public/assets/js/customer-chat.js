/**
 * Customer Chat Functionality
 * Handles real-time chat, file uploads, weight tracking, and consultation questions
 */

class CustomerChat {
    constructor() {
        this.userId = document.getElementById('user-id')?.value;
        this.chatId = document.getElementById('chat-id')?.value;
        this.isTyping = false;
        this.typingTimer = null;
        this.lastTypingTime = 0;
        this.weightChart = null;
        this.selectedFile = null;

        this.init();
    }

    init() {
        this.setupPusher();
        this.setupEventListeners();
        this.setupInitialState();
        this.setupVideoRecording();
        this.setupVoiceRecording();
    }

    setupPusher() {
        this.pusher = new Pusher('3bcd368075632abdeab7', {
            cluster: 'ap2',
            encrypted: true,
            enabledTransports: ['ws', 'wss'],
            forceTLS: true
        });

        this.pusher.connection.bind('connected', () => {
            this.setupChatChannels();
        });
    }

    setupChatChannels() {
        if (this.userId) {
            this.userChannel = this.pusher.subscribe(`user.chat.${this.userId}`);
            this.userChannel.bind('new.message', (data) => this.handleNewMessage(data));
            this.userChannel.bind('user.typing', (data) => this.handleTypingEvent(data));
        }

        if (this.chatId) {
            this.chatChannel = this.pusher.subscribe(`chat.${this.chatId}`);
            this.chatChannel.bind('new.message', (data) => this.handleNewMessage(data));
            this.chatChannel.bind('user.typing', (data) => this.handleTypingEvent(data));
        }
    }

    handleNewMessage(data) {
        // Skip own messages
        if (data.sender_type === 'user' ||
            (data.sender_type && data.sender_type.includes('User')) ||
            parseInt(data.sender_id) === parseInt(this.userId)) {
            return;
        }

        // Check if message already exists
        const existingMessage = document.querySelector(`[data-message-id="${data.id}"]`);
        if (existingMessage) {
            return;
        }

        this.addMessageToUI(data, false);
        this.hideTypingIndicator();
        this.playNotificationSound();
        this.showBrowserNotification(data);
    }

    handleTypingEvent(data) {
        const isFromDoctor = data.sender_type === 'doctor' ||
                           (data.sender_type && data.sender_type.includes('Doctor'));
        const isNotFromSelf = parseInt(data.sender_id) !== parseInt(this.userId);

        if (isFromDoctor && isNotFromSelf) {
            data.is_typing ? this.showTypingIndicator() : this.hideTypingIndicator();
        }
    }

    setupEventListeners() {
        this.setupFormSubmission();
        this.setupTabSwitching();
        this.setupRichTextEditor();
        this.setupFileHandling();
        this.setupTypingDetection();
        this.setupWeightTracking();
    }

    setupInitialState() {
        this.markMessagesAsRead();
        this.setupInitialScroll();

        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }
    }

    setupFormSubmission() {
        const messageForm = document.getElementById('messageForm');
        if (!messageForm) return;

        messageForm.addEventListener('submit', (e) => {
            e.preventDefault();

            if (this.isTyping) {
                this.sendTypingEvent(false);
                this.isTyping = false;
                if (this.typingTimer) clearTimeout(this.typingTimer);
            }

            const richTextEditor = document.getElementById('richMessageInput');
            const fileInput = document.getElementById('fileInput');

            // Better check for message content - handle empty HTML properly
            let hasMessage = false;
            let messageContent = '';

            if (richTextEditor) {
                messageContent = richTextEditor.innerHTML.trim();
                const textContent = richTextEditor.textContent || richTextEditor.innerText || '';
                hasMessage = textContent.trim().length > 0;

                // Clean up empty HTML tags
                if (messageContent === '<br>' ||
                    messageContent === '<div><br></div>' ||
                    messageContent === '<p><br></p>' ||
                    messageContent === '<div></div>' ||
                    messageContent === '<p></p>') {
                    messageContent = '';
                    hasMessage = false;
                }
            }

            const hasAttachment = fileInput?.files?.length > 0;

            if (!hasMessage && !hasAttachment) {
                alert('Please enter a message or select a file to send.');
                return;
            }

            const submitBtn = messageForm.querySelector('.send-btn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.6';
            }

            // Create FormData properly
            const formData = new FormData();
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            formData.append('_token', csrfToken || '');
            formData.append('chat_id', this.chatId);

            // Only add message if we have actual content
            if (hasMessage) {
                formData.append('message', messageContent);
            }

            // Add file if selected
            if (hasAttachment) {
                formData.append('attachment', fileInput.files[0]);
            }

            // Debug logging
            console.log('Sending form data:');
            for (let [key, value] of formData.entries()) {
                if (value instanceof File) {
                    console.log(key, `File: ${value.name} (${value.size} bytes, ${value.type})`);
                } else {
                    console.log(key, value);
                }
            }

            // Create temporary message data for immediate UI display
            const tempMessageData = {
                id: 'temp-' + Date.now(),
                message: hasMessage ? messageContent : '',
                attachment: null,
                sender_type: 'user',
                sender_id: this.userId,
                sender_name: 'You',
                created_at: new Date().toISOString(),
                type: 'text'
            };

            // If there's a file, add it to temp data
            if (hasAttachment && fileInput.files[0]) {
                const file = fileInput.files[0];
                tempMessageData.attachment = URL.createObjectURL(file);

                // Determine file type
                const extension = file.name.split('.').pop().toLowerCase();
                if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)) {
                    tempMessageData.type = 'image';
                } else if (['mp4', 'webm', 'avi', 'mov', 'mkv', '3gp'].includes(extension)) {
                    tempMessageData.type = 'video';
                } else if (['mp3', 'wav', 'ogg', 'm4a'].includes(extension)) {
                    tempMessageData.type = 'audio';
                } else {
                    tempMessageData.type = 'file';
                }
            }

            // Immediately add the message to UI
            this.addSentMessageToUI(tempMessageData);

            // Clear the input fields
            if (richTextEditor) richTextEditor.innerHTML = '';
            this.clearFilePreview();

            fetch(messageForm.getAttribute('action'), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken || '',
                    'X-Requested-With': 'XMLHttpRequest'
                    // Don't set Content-Type when using FormData - browser will set it with boundary
                },
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Server response:', data);
                // Replace temporary message with real one from server
                if (data.status === 'success' && data.data) {
                    const tempMessage = document.querySelector(`[data-message-id="${tempMessageData.id}"]`);
                    if (tempMessage) {
                        tempMessage.remove();
                    }
                    this.addSentMessageToUI(data.data);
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
                console.error('Error sending message:', error);
                // Remove temporary message if sending failed
                const tempMessage = document.querySelector(`[data-message-id="${tempMessageData.id}"]`);
                if (tempMessage) {
                    tempMessage.remove();
                }
                alert('Failed to send message: ' + error.message);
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

    setupTabSwitching() {
        const tabs = document.querySelectorAll('.header-tab');
        const tabContents = document.querySelectorAll('.tab-content > div');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                tabContents.forEach(content => content.style.display = 'none');

                const tabName = tab.getAttribute('data-tab');
                const activeContent = document.getElementById(tabName + 'Tab');
                if (activeContent) activeContent.style.display = 'block';
            });
        });
    }

    setupRichTextEditor() {
        const richTextEditor = document.getElementById('richMessageInput');
        const toolButtons = document.querySelectorAll('.tool-button');
        const formatDropdown = document.getElementById('formatDropdown');
        const linkButton = document.getElementById('linkButton');

        if (richTextEditor) {
            richTextEditor.contentEditable = true;
            richTextEditor.focus();

            toolButtons.forEach(button => {
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    const command = button.getAttribute('data-command');

                    if (command) {
                        document.execCommand(command, false, null);
                        richTextEditor.focus();
                    }
                });
            });

            if (formatDropdown) {
                formatDropdown.addEventListener('change', () => {
                    const selectedFormat = formatDropdown.value;
                    document.execCommand('formatBlock', false, selectedFormat);
                    richTextEditor.focus();
                });
            }

            if (linkButton) {
                linkButton.addEventListener('click', (e) => {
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

    setupFileHandling() {
        const fileInput = document.getElementById('fileInput');
        const fileUploadBtn = document.getElementById('fileUploadBtn');

        if (fileUploadBtn && fileInput) {
            fileUploadBtn.addEventListener('click', () => fileInput.click());
        }

        if (fileInput) {
            fileInput.addEventListener('change', (e) => {
                if (e.target.files && e.target.files[0]) {
                    const file = e.target.files[0];
                    this.validateAndPreviewFile(file);
                }
            });
        }
    }

    validateAndPreviewFile(file) {
        // Validate file - match server limits
        const maxSize = 50 * 1024 * 1024; // 50MB to match server
        const allowedTypes = [
            // Images
            'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp',
            // Videos
            'video/mp4', 'video/webm', 'video/avi', 'video/mov', 'video/mkv', 'video/3gp',
            // Audio
            'audio/mp3', 'audio/wav', 'audio/ogg', 'audio/m4a',
            // Documents
            'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/plain'
        ];

        if (file.size > maxSize) {
            alert('File size must be less than 50MB');
            this.clearFilePreview();
            return;
        }

        if (!allowedTypes.includes(file.type)) {
            alert('File type not supported. Allowed: Images (JPG, PNG, GIF, WebP), Videos (MP4, WebM, AVI, MOV, MKV), Audio (MP3, WAV, OGG), Documents (PDF, DOC, DOCX, TXT)');
            this.clearFilePreview();
            return;
        }

        this.selectedFile = file;
        this.showFilePreview(file);
    }

    showFilePreview(file) {
        const filePreviewContainer = document.getElementById('filePreviewContainer');
        if (!filePreviewContainer) {
            console.warn('File preview container not found');
            return;
        }

        const reader = new FileReader();

        reader.onload = (e) => {
            let previewHTML = '';

            if (file.type.startsWith('image/')) {
                previewHTML = `
                    <div class="file-preview-item">
                        <div class="file-preview-info">
                            <img src="${e.target.result}" alt="${file.name}" style="max-width: 100px; max-height: 100px; border-radius: 4px; margin-right: 10px;">
                            <div>
                                <div class="file-name">${file.name}</div>
                                <div class="file-size">${this.formatFileSize(file.size)}</div>
                            </div>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="customerChat.clearFilePreview()">×</button>
                    </div>
                `;
            } else if (file.type.startsWith('video/')) {
                previewHTML = `
                    <div class="file-preview-item">
                        <div class="file-preview-info">
                            <video src="${e.target.result}" controls style="max-width: 100px; max-height: 100px; border-radius: 4px; margin-right: 10px;"></video>
                            <div>
                                <div class="file-name">${file.name}</div>
                                <div class="file-size">${this.formatFileSize(file.size)}</div>
                            </div>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="customerChat.clearFilePreview()">×</button>
                    </div>
                `;
            } else if (file.type.startsWith('audio/')) {
                previewHTML = `
                    <div class="file-preview-item">
                        <div class="file-preview-info">
                            <audio src="${e.target.result}" controls style="margin-right: 10px;"></audio>
                            <div>
                                <div class="file-name">${file.name}</div>
                                <div class="file-size">${this.formatFileSize(file.size)}</div>
                            </div>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="customerChat.clearFilePreview()">×</button>
                    </div>
                `;
            } else {
                previewHTML = `
                    <div class="file-preview-item">
                        <div class="file-preview-info">
                            <i class="bi bi-file-earmark" style="font-size: 24px; margin-right: 10px;"></i>
                            <div>
                                <div class="file-name">${file.name}</div>
                                <div class="file-size">${this.formatFileSize(file.size)}</div>
                            </div>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="customerChat.clearFilePreview()">×</button>
                    </div>
                `;
            }

            filePreviewContainer.innerHTML = previewHTML;
            filePreviewContainer.style.display = 'block';
        };

        reader.readAsDataURL(file);
    }

    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    clearFilePreview() {
        const fileInput = document.getElementById('fileInput');
        const filePreviewContainer = document.getElementById('filePreviewContainer');

        if (fileInput) fileInput.value = '';
        if (filePreviewContainer) {
            filePreviewContainer.style.display = 'none';
            filePreviewContainer.innerHTML = '';
        }

        this.selectedFile = null;
    }

    setupTypingDetection() {
        const richTextEditor = document.getElementById('richMessageInput');

        if (richTextEditor) {
            richTextEditor.addEventListener('input', () => {
                const now = Date.now();
                if (now - this.lastTypingTime < 1000) return;

                this.lastTypingTime = now;
                if (this.typingTimer) clearTimeout(this.typingTimer);

                if (!this.isTyping) {
                    this.sendTypingEvent(true);
                    this.isTyping = true;
                }

                this.typingTimer = setTimeout(() => {
                    this.sendTypingEvent(false);
                    this.isTyping = false;
                }, 2000);
            });

            richTextEditor.addEventListener('blur', () => {
                if (this.isTyping) {
                    this.sendTypingEvent(false);
                    this.isTyping = false;
                    if (this.typingTimer) clearTimeout(this.typingTimer);
                }
            });
        }
    }

    sendTypingEvent(typing) {
        if (!this.chatId) return;

        fetch('/chats/typing', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                chat_id: this.chatId,
                is_typing: typing
            })
        }).catch(err => {});
    }

    showTypingIndicator() {
        const typingIndicator = document.getElementById('typingIndicator');
        if (typingIndicator) {
            typingIndicator.style.display = 'flex';
        }
    }

    hideTypingIndicator() {
        const typingIndicator = document.getElementById('typingIndicator');
        if (typingIndicator) {
            typingIndicator.style.display = 'none';
        }
    }

    addMessageToUI(message, isSent = false) {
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
            if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
                messageContent = `<img src="/storage/${message.attachment}" alt="Image" style="max-width: 200px; border-radius: 8px;">`;
            } else if (['mp3', 'wav', 'ogg', 'm4a'].includes(ext)) {
                messageContent = `<audio controls><source src="/storage/${message.attachment}" type="audio/${ext}"></audio>`;
            } else if (['mp4', 'webm', 'avi', 'mov', 'mkv', '3gp'].includes(ext)) {
                messageContent = `<video controls style="max-width: 200px; border-radius: 8px;"><source src="/storage/${message.attachment}" type="video/${ext}">Your browser does not support the video tag.</video>`;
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

    addSentMessageToUI(messageData) {
        this.addMessageToUI(messageData, true);
    }

    playNotificationSound() {
        const audio = document.getElementById('notification-sound');
        if (audio) {
            audio.currentTime = 0;
            audio.play().catch(() => {});
        }
    }

    showBrowserNotification(data) {
        if (Notification.permission === 'granted') {
            const notification = new Notification('New Message from Doctor', {
                body: data.message ? data.message.substring(0, 100) : 'New message received',
                icon: '/assets/images/icons/notification.png'
            });
            setTimeout(() => notification.close(), 5000);
        }
    }

    markMessagesAsRead() {
        if (!this.chatId) return;

        fetch('/chat/mark-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ chat_id: this.chatId })
        }).catch(() => {});
    }

    setupInitialScroll() {
        const chatHistory = document.querySelector('.chat-history');
        if (chatHistory) chatHistory.scrollTop = chatHistory.scrollHeight;
    }

    // Weight Tracking Functions
    setupWeightTracking() {
        const addWeightBtn = document.getElementById('addWeightBtn');
        if (addWeightBtn) {
            addWeightBtn.addEventListener('click', () => this.showAddWeightModal());
        }

        // Load weight data when tracking tab is shown
        const trackingTab = document.getElementById('trackingTab');
        if (trackingTab) {
            const observer = new MutationObserver((mutations) => {
                mutations.forEach((mutation) => {
                    if (mutation.type === 'attributes' && mutation.attributeName === 'style') {
                        if (trackingTab.style.display !== 'none') {
                            this.loadWeightData();
                        }
                    }
                });
            });
            observer.observe(trackingTab, { attributes: true });
        }
    }

    loadWeightData() {
        fetch('/weight-tracking/data')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    this.updateWeightStats(data);
                    this.createWeightChart(data.data);
                    this.loadRecentRecords();
                }
            })
            .catch(error => {
                // Handle error silently
            });
    }

    updateWeightStats(data) {
        const currentWeightEl = document.getElementById('currentWeight');
        const totalLossEl = document.getElementById('totalLoss');
        const totalRecordsEl = document.getElementById('totalRecords');
        const monthlyProgressEl = document.getElementById('monthlyProgress');

        if (currentWeightEl) {
            currentWeightEl.textContent = data.currentWeight + ' kg';
        }

        if (totalLossEl) {
            const loss = data.totalWeightLoss;
            totalLossEl.textContent = (loss > 0 ? '-' : '+') + Math.abs(loss).toFixed(1) + ' kg';
        }

        if (totalRecordsEl) {
            totalRecordsEl.textContent = data.totalRecords;
        }

        // Show monthly progress if we have data
        if (data.monthlyLoss && data.totalRecords > 0) {
            if (monthlyProgressEl) {
                monthlyProgressEl.style.display = 'block';

                const firstMonthEl = document.getElementById('firstMonthLoss');
                const secondMonthEl = document.getElementById('secondMonthLoss');
                const avgPerMonthEl = document.getElementById('avgPerMonth');

                if (firstMonthEl) firstMonthEl.textContent = '-' + data.monthlyLoss.firstMonth + ' kg';
                if (secondMonthEl) secondMonthEl.textContent = '-' + data.monthlyLoss.secondMonth + ' kg';
                if (avgPerMonthEl) avgPerMonthEl.textContent = '-' + data.monthlyLoss.averagePerMonth + ' kg';
            }
        }
    }

    createWeightChart(chartData) {
        const ctx = document.getElementById('weightChart');
        if (!ctx) {
            return;
        }

        // Destroy existing chart if it exists
        if (this.weightChart) {
            this.weightChart.destroy();
        }

        // Check if we have data
        if (!chartData.labels || chartData.labels.length === 0) {
            ctx.getContext('2d').clearRect(0, 0, ctx.width, ctx.height);
            ctx.getContext('2d').font = '16px Arial';
            ctx.getContext('2d').fillStyle = '#53C0CA';
            ctx.getContext('2d').textAlign = 'center';
            ctx.getContext('2d').fillText('No weight data available', ctx.width/2, ctx.height/2);
            return;
        }

        // Calculate min and max for better Y-axis scaling
        const weights = chartData.weights;
        const minWeight = Math.min(...weights);
        const maxWeight = Math.max(...weights);
        const padding = Math.max((maxWeight - minWeight) * 0.1, 2); // At least 2kg padding

        this.weightChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Weight (kg)',
                    data: chartData.weights,
                    borderColor: '#53C0CA',
                    backgroundColor: 'rgba(83, 192, 202, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#53C0CA',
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
                            color: '#53C0CA'
                        },
                        grid: {
                            color: 'rgba(83, 192, 202, 0.2)'
                        },
                        ticks: {
                            color: '#53C0CA'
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
                            color: '#53C0CA'
                        },
                        grid: {
                            color: 'rgba(83, 192, 202, 0.2)'
                        },
                        ticks: {
                            color: '#53C0CA'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            color: '#53C0CA',
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(83, 192, 202, 0.9)',
                        titleColor: 'white',
                        bodyColor: 'white',
                        borderColor: '#53C0CA',
                        borderWidth: 2,
                        callbacks: {
                            label: function(context) {
                                const weight = context.parsed.y;
                                const difference = chartData.weightDifferences[context.dataIndex];
                                return `Weight: ${weight} kg${difference > 0 ? ` (Lost: ${difference.toFixed(1)} kg)` : ''}`;
                            }
                        }
                    }
                }
            }
        });
    }

    loadRecentRecords() {
        fetch('/weight-tracking/records?per_page=5')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    this.displayRecentRecords(data.data.data);
                }
            })
            .catch(error => {
                // Handle error silently
            });
    }

    displayRecentRecords(records) {
        const container = document.getElementById('recentRecords');
        if (!container) return;

        if (records.length === 0) {
            container.innerHTML = `
                <div class="text-center text-muted">
                    <i class="bi bi-clock-history"></i>
                    <p>No weight records yet</p</div>
            `;
            return;
        }

        const html = records.map(record => {
            const date = new Date(record.recorded_date).toLocaleDateString();
            const difference = record.weight_difference;
            const diffClass = difference > 0 ? 'text-danger' : 'text-success';
            const diffText = difference > 0 ? `+${difference.toFixed(1)}` : difference.toFixed(1);

            return `
                <div class="p-2 mb-2 border rounded record-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>${record.weight} kg</strong>
                        <small class="text-muted d-block">${date}</small>
                    </div>
                    <div class="text-end">
                        <small class="${diffClass}">${diffText} kg</small>
                        ${record.notes ? `<small class="text-muted d-block">${record.notes.substring(0, 20)}...</small>` : ''}
                    </div>
                </div>
            `;
        }).join('');

        container.innerHTML = html;
    }

    showAddWeightModal() {
        const modalHtml = `
            <div class="modal fade" id="addWeightModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Weight Record</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="addWeightForm">
                                <div class="mb-3">
                                    <label for="weight" class="form-label">Weight (kg)</label>
                                    <input type="number" class="form-control" id="weight" name="weight" step="0.1" min="20" max="500" required>
                                </div>
                                <div class="mb-3">
                                    <label for="recorded_date" class="form-label">Date</label>
                                    <input type="date" class="form-control" id="recorded_date" name="recorded_date" max="${new Date().toISOString().split('T')[0]}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="recorded_time" class="form-label">Time</label>
                                    <input type="time" class="form-control" id="recorded_time" name="recorded_time" value="${new Date().toTimeString().slice(0, 5)}">
                                </div>
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Notes (optional)</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3" maxlength="500"></textarea>
                                </div>
                                <div class="mb-3 d-none">
                                    <label for="photo" class="form-label">Photo (optional)</label>
                                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" onclick="customerChat.submitWeightRecord()">Add Record</button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Remove existing modal if any
        const existingModal = document.getElementById('addWeightModal');
        if (existingModal) {
            existingModal.remove();
        }

        // Add modal to body
        document.body.insertAdjacentHTML('beforeend', modalHtml);

        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('addWeightModal'));
        modal.show();

        // Set default date to today
        document.getElementById('recorded_date').value = new Date().toISOString().split('T')[0];
    }

    submitWeightRecord() {
        const form = document.getElementById('addWeightForm');
        const formData = new FormData(form);

        fetch('/weight-tracking/records', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('addWeightModal'));
                modal.hide();

                // Reload data to update graph and stats
                this.loadWeightData();

                // Show success message
                alert('Weight record added successfully!');
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('An error occurred while adding the weight record.');
        });
    }

    // Video Recording Functionality
    setupVideoRecording() {
        this.videoRecorder = null;
        this.videoRecordedChunks = [];
        this.videoStream = null;
        this.videoRecordingTimer = null;
        this.videoRecordingStartTime = null;
        this.isVideoRecording = false;
        this.isVideoPaused = false;

        // Mobile camera support
        this.availableCameras = [];
        this.currentCameraIndex = 0;
        this.currentFacingMode = 'user'; // 'user' for front, 'environment' for back
        this.isMobileDevice = false;

        // Detect mobile device
        this.isMobileDevice = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ||
                        ('ontouchstart' in window) ||
                        (navigator.maxTouchPoints > 0);

        this.videoRecordBtn = document.getElementById('videoRecordBtn');
        this.videoRecordModal = new bootstrap.Modal(document.getElementById('videoRecordModal'));
        this.videoPreview = document.getElementById('videoPreview');
        this.startVideoRecordingBtn = document.getElementById('startRecordingBtn');
        this.stopVideoRecordingBtn = document.getElementById('stopRecordingBtn');
        this.pauseVideoRecordingBtn = document.getElementById('pauseRecordingBtn');
        this.resumeVideoRecordingBtn = document.getElementById('resumeRecordingBtn');
        this.recordedVideoContainer = document.getElementById('recordedVideoContainer');
        this.recordedVideo = document.getElementById('recordedVideo');
        this.retakeVideoBtn = document.getElementById('retakeVideoBtn');
        this.sendVideoBtn = document.getElementById('sendVideoBtn');
        this.recordingStatus = document.getElementById('recordingStatus');
        this.recordingTimerElement = document.querySelector('.recording-timer');

        // Mobile camera controls
        this.switchCameraBtn = document.getElementById('switchCameraBtn');
        this.cameraControls = document.getElementById('cameraControls');
        this.cameraPermissionOverlay = document.getElementById('cameraPermissionOverlay');
        this.requestCameraPermissionBtn = document.getElementById('requestCameraPermissionBtn');

        if (this.videoRecordBtn) {
            this.videoRecordBtn.addEventListener('click', () => this.openVideoRecordingModal());
        }
        if (this.startVideoRecordingBtn) {
            this.startVideoRecordingBtn.addEventListener('click', () => this.startVideoRecording());
        }
        if (this.stopVideoRecordingBtn) {
            this.stopVideoRecordingBtn.addEventListener('click', () => this.stopVideoRecording());
        }
        if (this.pauseVideoRecordingBtn) {
            this.pauseVideoRecordingBtn.addEventListener('click', () => this.pauseVideoRecording());
        }
        if (this.resumeVideoRecordingBtn) {
            this.resumeVideoRecordingBtn.addEventListener('click', () => this.resumeVideoRecording());
        }
        if (this.retakeVideoBtn) {
            this.retakeVideoBtn.addEventListener('click', () => this.retakeVideo());
        }
        if (this.sendVideoBtn) {
            this.sendVideoBtn.addEventListener('click', () => this.sendVideo());
        }

        // Mobile camera switching
        if (this.switchCameraBtn) {
            this.switchCameraBtn.addEventListener('click', () => this.switchCamera());
        }

        if (this.requestCameraPermissionBtn) {
            this.requestCameraPermissionBtn.addEventListener('click', () => this.requestCameraPermission());
        }

        // Clean up when modal is hidden
        const videoModal = document.getElementById('videoRecordModal');
        if (videoModal) {
            videoModal.addEventListener('hidden.bs.modal', () => {
                if (this.videoStream) {
                    this.videoStream.getTracks().forEach(track => track.stop());
                }
                this.resetVideoRecorder();
            });

            // Add manual close button handler as fallback
            const closeBtn = videoModal.querySelector('.btn-close');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    if (this.videoStream) {
                        this.videoStream.getTracks().forEach(track => track.stop());
                    }
                    this.resetVideoRecorder();
                });
            }
        }
    }

    // Mobile camera helper functions
    async getAvailableCameras() {
        try {
            const devices = await navigator.mediaDevices.enumerateDevices();
            this.availableCameras = devices.filter(device => device.kind === 'videoinput');

            // Sort cameras: front camera first, then back camera
            this.availableCameras.sort((a, b) => {
                const aLabel = a.label.toLowerCase();
                const bLabel = b.label.toLowerCase();

                if (aLabel.includes('front') || aLabel.includes('user')) return -1;
                if (bLabel.includes('front') || bLabel.includes('user')) return 1;
                if (aLabel.includes('back') || aLabel.includes('environment')) return 1;
                if (bLabel.includes('back') || bLabel.includes('environment')) return -1;

                return 0;
            });

            console.log('Available cameras:', this.availableCameras);
        } catch (error) {
            console.error('Error getting cameras:', error);
            this.availableCameras = [];
        }
    }

    getMobileVideoConstraints() {
        const baseConstraints = {
            audio: true
        };

        if (this.isMobileDevice) {
            baseConstraints.video = {
                facingMode: this.currentFacingMode,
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

    async switchCamera() {
        if (this.availableCameras.length <= 1) {
            this.showToast('Only one camera available', 'info');
            return;
        }

        try {
            // Stop current stream
            if (this.videoStream) {
                this.videoStream.getTracks().forEach(track => track.stop());
            }

            // Switch to next camera
            this.currentCameraIndex = (this.currentCameraIndex + 1) % this.availableCameras.length;

            // Update facing mode based on camera
            const currentCamera = this.availableCameras[this.currentCameraIndex];
            if (currentCamera.label.toLowerCase().includes('back') ||
                currentCamera.label.toLowerCase().includes('environment')) {
                this.currentFacingMode = 'environment';
            } else {
                this.currentFacingMode = 'user';
            }

            // Get new stream
            const constraints = this.getMobileVideoConstraints();
            this.videoStream = await navigator.mediaDevices.getUserMedia(constraints);

            // Update video preview
            if (this.videoPreview) {
                this.videoPreview.srcObject = this.videoStream;
                this.videoPreview.className = this.currentFacingMode === 'user' ? '' : 'back-camera';
            }

            this.updateCameraLabel();
            this.showToast(`Switched to ${this.currentFacingMode === 'user' ? 'front' : 'back'} camera`, 'success');
        } catch (error) {
            console.error('Error switching camera:', error);
            this.showToast('Failed to switch camera', 'error');
        }
    }

    updateCameraLabel() {
        const currentCameraLabel = document.getElementById('currentCameraLabel');
        if (currentCameraLabel) {
            currentCameraLabel.textContent = this.currentFacingMode === 'user' ? 'Front' : 'Back';
        }
    }

    async requestCameraPermission() {
        try {
            await this.openVideoRecordingModal();
        } catch (error) {
            console.error('Error requesting camera permission:', error);
            this.showToast('Camera permission denied', 'error');
        }
    }

    async openVideoRecordingModal() {
        try {
            // Show camera permission overlay initially
            if (this.cameraPermissionOverlay) {
                this.cameraPermissionOverlay.style.display = 'flex';
            }

            // Get available cameras first
            await this.getAvailableCameras();

            // Request camera access with mobile-optimized constraints
            const constraints = this.getMobileVideoConstraints();
            this.videoStream = await navigator.mediaDevices.getUserMedia(constraints);

            if (this.videoPreview) {
                this.videoPreview.srcObject = this.videoStream;
                this.videoPreview.className = this.currentFacingMode === 'user' ? '' : 'back-camera';
            }

            // Hide permission overlay and show camera controls on mobile
            if (this.cameraPermissionOverlay) {
                this.cameraPermissionOverlay.style.display = 'none';
            }

            if (this.isMobileDevice && this.availableCameras.length > 1 && this.cameraControls) {
                this.cameraControls.style.display = 'block';
                this.updateCameraLabel();
            }

            this.videoRecordModal.show();
        } catch (error) {
            console.error('Error accessing camera:', error);
            if (this.cameraPermissionOverlay) {
                this.cameraPermissionOverlay.style.display = 'flex';
            }
            this.showToast('Unable to access camera. Please check your permissions.', 'error');
        }
    }

    startVideoRecording() {
        if (!this.videoStream) return;

        this.videoRecordedChunks = [];
        this.videoRecorder = new MediaRecorder(this.videoStream, {
            mimeType: 'video/webm;codecs=vp9'
        });

        this.videoRecorder.ondataavailable = (event) => {
            if (event.data.size > 0) {
                this.videoRecordedChunks.push(event.data);
            }
        };

        this.videoRecorder.onstop = () => {
            const blob = new Blob(this.videoRecordedChunks, { type: 'video/webm' });
            const url = URL.createObjectURL(blob);
            this.recordedVideo.src = url;
            this.recordedVideoContainer.style.display = 'block';
            this.recordingStatus.style.display = 'none';
            this.stopVideoRecording();
        };

        this.videoRecorder.start();
        this.isVideoRecording = true;
        this.videoRecordingStartTime = Date.now();

        // Update UI
        this.startVideoRecordingBtn.style.display = 'none';
        this.stopVideoRecordingBtn.style.display = 'inline-block';
        this.pauseVideoRecordingBtn.style.display = 'inline-block';
        this.recordingStatus.style.display = 'block';

        // Start timer
        this.startVideoTimer();
    }

    stopVideoRecording() {
        if (this.videoRecorder && this.isVideoRecording) {
            this.videoRecorder.stop();
        }
        this.isVideoRecording = false;
        this.isVideoPaused = false;
        clearInterval(this.videoRecordingTimer);
        this.startVideoRecordingBtn.style.display = 'inline-block';
        this.stopVideoRecordingBtn.style.display = 'none';
        this.pauseVideoRecordingBtn.style.display = 'none';
        this.resumeVideoRecordingBtn.style.display = 'none';
    }

    pauseVideoRecording() {
        if (this.videoRecorder && this.isVideoRecording && !this.isVideoPaused) {
            this.videoRecorder.pause();
            this.isVideoPaused = true;
            this.pauseVideoRecordingBtn.style.display = 'none';
            this.resumeVideoRecordingBtn.style.display = 'inline-block';
            clearInterval(this.videoRecordingTimer);
        }
    }

    resumeVideoRecording() {
        if (this.videoRecorder && this.isVideoRecording && this.isVideoPaused) {
            this.videoRecorder.resume();
            this.isVideoPaused = false;
            this.resumeVideoRecordingBtn.style.display = 'none';
            this.pauseVideoRecordingBtn.style.display = 'inline-block';
            this.startVideoTimer();
        }
    }

    retakeVideo() {
        this.recordedVideoContainer.style.display = 'none';
        this.startVideoRecordingBtn.style.display = 'inline-block';
        this.stopVideoRecordingBtn.style.display = 'none';
        this.pauseVideoRecordingBtn.style.display = 'none';
        this.resumeVideoRecordingBtn.style.display = 'none';
        this.recordingStatus.style.display = 'none';
        clearInterval(this.videoRecordingTimer);
        this.isVideoRecording = false;
        this.isVideoPaused = false;
    }

    sendVideo() {
        if (this.videoRecordedChunks.length > 0) {
            const blob = new Blob(this.videoRecordedChunks, { type: 'video/webm' });
            this.sendVideoMessage(blob);
        }
    }

    startVideoTimer() {
        this.videoRecordingTimer = setInterval(() => {
            const elapsed = Math.floor((Date.now() - this.videoRecordingStartTime) / 1000);
            const minutes = Math.floor(elapsed / 60);
            const seconds = elapsed % 60;
            this.recordingTimerElement.textContent =
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }, 1000);
    }

    resetVideoRecorder() {
        this.videoRecordedChunks = [];
        if (this.recordedVideoContainer) this.recordedVideoContainer.style.display = 'none';
        if (this.recordingStatus) this.recordingStatus.style.display = 'none';
        if (this.cameraControls) this.cameraControls.style.display = 'none';
        if (this.cameraPermissionOverlay) this.cameraPermissionOverlay.style.display = 'none';

        clearInterval(this.videoRecordingTimer);
        this.isVideoRecording = false;
        this.isVideoPaused = false;

        // Reset camera state
        this.currentCameraIndex = 0;
        this.currentFacingMode = 'user';
        this.availableCameras = [];
    }

    sendVideoMessage(videoBlob) {
        const formData = new FormData();
        formData.append('attachment', videoBlob, 'video-message.webm');
        formData.append('message', 'Video message');
        formData.append('chat_id', this.chatId);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

        // Show loading state
        this.sendVideoBtn.disabled = true;
        this.sendVideoBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Sending...';

        fetch('/message/send', {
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
                this.showToast('Video message sent successfully!', 'success');

                // Add the message to chat immediately
                this.addVideoMessageToChat(data.data);

                // Reset recorder first, then close modal
                this.resetVideoRecorder();
                this.videoRecordModal.hide();
            } else {
                throw new Error(data.message || 'Failed to send video message');
            }
        })
        .catch(error => {
            console.error('Error sending video:', error);
            this.showToast('Failed to send video message: ' + error.message, 'error');
        })
        .finally(() => {
            // Reset button state
            this.sendVideoBtn.disabled = false;
            this.sendVideoBtn.innerHTML = '<i class="bi bi-send me-2"></i>Send Video';
        });
    }

    addVideoMessageToChat(messageData) {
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
    setupVoiceRecording() {
        this.audioRecorder = null;
        this.audioRecordedChunks = [];
        this.audioStream = null;
        this.audioRecordingTimer = null;
        this.audioRecordingStartTime = null;
        this.isAudioRecording = false;
        this.isAudioPaused = false;

        this.voiceRecordBtn = document.getElementById('voiceRecordBtn');
        this.voiceRecordModal = new bootstrap.Modal(document.getElementById('voiceRecordModal'));
        this.startVoiceRecordingBtn = document.getElementById('startVoiceRecordingBtn');
        this.stopVoiceRecordingBtn = document.getElementById('stopVoiceRecordingBtn');
        this.pauseVoiceRecordingBtn = document.getElementById('pauseVoiceRecordingBtn');
        this.resumeVoiceRecordingBtn = document.getElementById('resumeVoiceRecordingBtn');
        this.recordedAudioContainer = document.getElementById('recordedAudioContainer');
        this.recordedAudio = document.getElementById('recordedAudio');
        this.retakeAudioBtn = document.getElementById('retakeAudioBtn');
        this.sendAudioBtn = document.getElementById('sendAudioBtn');
        this.recordingStatusVoice = document.getElementById('recordingStatusVoice');
        this.recordingTimerVoiceElement = document.querySelector('.recording-timer-voice');
        this.voiceWave = document.getElementById('voiceWave');

        if (this.voiceRecordBtn) {
            this.voiceRecordBtn.addEventListener('click', () => this.openVoiceRecordingModal());
        }
        if (this.startVoiceRecordingBtn) {
            this.startVoiceRecordingBtn.addEventListener('click', () => this.startVoiceRecording());
        }
        if (this.stopVoiceRecordingBtn) {
            this.stopVoiceRecordingBtn.addEventListener('click', () => this.stopVoiceRecording());
        }
        if (this.pauseVoiceRecordingBtn) {
            this.pauseVoiceRecordingBtn.addEventListener('click', () => this.pauseVoiceRecording());
        }
        if (this.resumeVoiceRecordingBtn) {
            this.resumeVoiceRecordingBtn.addEventListener('click', () => this.resumeVoiceRecording());
        }
        if (this.retakeAudioBtn) {
            this.retakeAudioBtn.addEventListener('click', () => this.retakeAudio());
        }
        if (this.sendAudioBtn) {
            this.sendAudioBtn.addEventListener('click', () => this.sendAudio());
        }

        // Clean up when modal is hidden
        const voiceModal = document.getElementById('voiceRecordModal');
        if (voiceModal) {
            voiceModal.addEventListener('hidden.bs.modal', () => {
                if (this.audioStream) {
                    this.audioStream.getTracks().forEach(track => track.stop());
                }
                this.resetVoiceRecorder();
            });

            // Add manual close button handler as fallback
            const closeBtn = voiceModal.querySelector('.btn-close');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    if (this.audioStream) {
                        this.audioStream.getTracks().forEach(track => track.stop());
                    }
                    this.resetVoiceRecorder();
                });
            }
        }
    }

    async openVoiceRecordingModal() {
        try {
            this.audioStream = await navigator.mediaDevices.getUserMedia({
                audio: {
                    echoCancellation: true,
                    noiseSuppression: true,
                    autoGainControl: true
                }
            });
            this.voiceRecordModal.show();
        } catch (error) {
            console.error('Error accessing microphone:', error);
            alert('Unable to access microphone. Please check your permissions.');
        }
    }

    startVoiceRecording() {
        if (!this.audioStream) return;

        this.audioRecordedChunks = [];
        this.audioRecorder = new MediaRecorder(this.audioStream, {
            mimeType: 'audio/webm;codecs=opus'
        });

        this.audioRecorder.ondataavailable = (event) => {
            if (event.data.size > 0) {
                this.audioRecordedChunks.push(event.data);
            }
        };

        this.audioRecorder.onstop = () => {
            const blob = new Blob(this.audioRecordedChunks, { type: 'audio/webm' });
            const url = URL.createObjectURL(blob);
            this.recordedAudio.src = url;
            this.recordedAudioContainer.style.display = 'block';
            this.recordingStatusVoice.style.display = 'none';
            this.stopVoiceRecording();
        };

        this.audioRecorder.start();
        this.isAudioRecording = true;
        this.audioRecordingStartTime = Date.now();

        // Update UI
        this.startVoiceRecordingBtn.style.display = 'none';
        this.stopVoiceRecordingBtn.style.display = 'inline-block';
        this.pauseVoiceRecordingBtn.style.display = 'inline-block';
        this.recordingStatusVoice.style.display = 'block';

        // Start timer and wave animation
        this.startVoiceTimer();
        this.startWaveAnimation();
    }

    stopVoiceRecording() {
        if (this.audioRecorder && this.isAudioRecording) {
            this.audioRecorder.stop();
        }
        this.isAudioRecording = false;
        this.isAudioPaused = false;
        clearInterval(this.audioRecordingTimer);
        this.stopWaveAnimation();
        this.startVoiceRecordingBtn.style.display = 'inline-block';
        this.stopVoiceRecordingBtn.style.display = 'none';
        this.pauseVoiceRecordingBtn.style.display = 'none';
        this.resumeVoiceRecordingBtn.style.display = 'none';
    }

    pauseVoiceRecording() {
        if (this.audioRecorder && this.isAudioRecording && !this.isAudioPaused) {
            this.audioRecorder.pause();
            this.isAudioPaused = true;
            this.pauseVoiceRecordingBtn.style.display = 'none';
            this.resumeVoiceRecordingBtn.style.display = 'inline-block';
            clearInterval(this.audioRecordingTimer);
            this.stopWaveAnimation();
        }
    }

    resumeVoiceRecording() {
        if (this.audioRecorder && this.isAudioRecording && this.isAudioPaused) {
            this.audioRecorder.resume();
            this.isAudioPaused = false;
            this.resumeVoiceRecordingBtn.style.display = 'none';
            this.pauseVoiceRecordingBtn.style.display = 'inline-block';
            this.startVoiceTimer();
            this.startWaveAnimation();
        }
    }

    retakeAudio() {
        this.recordedAudioContainer.style.display = 'none';
        this.startVoiceRecordingBtn.style.display = 'inline-block';
        this.stopVoiceRecordingBtn.style.display = 'none';
        this.pauseVoiceRecordingBtn.style.display = 'none';
        this.resumeVoiceRecordingBtn.style.display = 'none';
        this.recordingStatusVoice.style.display = 'none';
        clearInterval(this.audioRecordingTimer);
        this.stopWaveAnimation();
        this.isAudioRecording = false;
        this.isAudioPaused = false;
    }

    sendAudio() {
        if (this.audioRecordedChunks.length > 0) {
            const blob = new Blob(this.audioRecordedChunks, { type: 'audio/webm' });
            this.sendAudioMessage(blob);
        }
    }

    startVoiceTimer() {
        this.audioRecordingTimer = setInterval(() => {
            const elapsed = Math.floor((Date.now() - this.audioRecordingStartTime) / 1000);
            const minutes = Math.floor(elapsed / 60);
            const seconds = elapsed % 60;
            this.recordingTimerVoiceElement.textContent =
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }, 1000);
    }

    startWaveAnimation() {
        const bars = this.voiceWave.querySelectorAll('.wave-bar');
        bars.forEach(bar => {
            bar.style.animation = 'wave 1s ease-in-out infinite';
        });
    }

    stopWaveAnimation() {
        const bars = this.voiceWave.querySelectorAll('.wave-bar');
        bars.forEach(bar => {
            bar.style.animation = 'none';
        });
    }

    resetVoiceRecorder() {
        this.audioRecordedChunks = [];
        this.recordedAudioContainer.style.display = 'none';
        this.recordingStatusVoice.style.display = 'none';
        clearInterval(this.audioRecordingTimer);
        this.stopWaveAnimation();
        this.isAudioRecording = false;
        this.isAudioPaused = false;
    }

    sendAudioMessage(audioBlob) {
        const formData = new FormData();
        formData.append('attachment', audioBlob, 'voice-message.webm');
        formData.append('message', 'Voice message');
        formData.append('chat_id', this.chatId);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

        // Show loading state
        this.sendAudioBtn.disabled = true;
        this.sendAudioBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Sending...';

        fetch('/message/send', {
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
                this.showToast('Voice message sent successfully!', 'success');

                // Add the message to chat immediately
                this.addAudioMessageToChat(data.data);

                // Reset recorder first, then close modal
                this.resetVoiceRecorder();
                this.voiceRecordModal.hide();
            } else {
                throw new Error(data.message || 'Failed to send voice message');
            }
        })
        .catch(error => {
            console.error('Error sending audio:', error);
            this.showToast('Failed to send voice message: ' + error.message, 'error');
        })
        .finally(() => {
            // Reset button state
            this.sendAudioBtn.disabled = false;
            this.sendAudioBtn.innerHTML = '<i class="bi bi-send me-2"></i>Send Audio';
        });
    }

    addAudioMessageToChat(messageData) {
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

    showToast(message, type) {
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
}

// Initialize chat when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.customerChat = new CustomerChat();
});

// Make functions available globally for onclick handlers
window.clearFilePreview = function() {
    if (window.customerChat) {
        window.customerChat.clearFilePreview();
    }
};

window.submitWeightRecord = function() {
    if (window.customerChat) {
        window.customerChat.submitWeightRecord();
    }
};
