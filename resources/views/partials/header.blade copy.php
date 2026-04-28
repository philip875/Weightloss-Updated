<header>
    <div class="topbar d-flex align-items-center">
        <nav class="navbar navbar-expand">
            <div class="mobile-toggle-menu"><i class='bx bx-menu'></i></div>
            <div class="search-bar flex-grow-1">
                <div class="position-relative search-bar-box">
                    <div class="revenue-section">
                        <div class="d-flex align-items-center gap-2">
                            <h4 class="mb-0" style="font-size: 28px;">Super Admin Portal</h4>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="top-menu ms-auto">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item mobile-search-icon">
                        <a class="nav-link" href="#"><i class='bx bx-search'></i></a>
                    </li>
                    <li class="nav-item dropdown dropdown-large">
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="row row-cols-3 g-3 p-3">
                                <div class="col text-center">
                                    <div class="app-box mx-auto bg-gradient-cosmic text-white"><i class='bx bx-group'></i></div>
                                    <div class="app-title">Teams</div>
                                </div>
                                <div class="col text-center">
                                    <div class="app-box mx-auto bg-gradient-burning text-white"><i class='bx bx-atom'></i></div>
                                    <div class="app-title">Projects</div>
                                </div>
                                <div class="col text-center">
                                    <div class="app-box mx-auto bg-gradient-lush text-white"><i class='bx bx-shield'></i></div>
                                    <div class="app-title">Tasks</div>
                                </div>
                                <div class="col text-center">
                                    <div class="app-box mx-auto bg-gradient-kyoto text-dark"><i class='bx bx-notification'></i></div>
                                    <div class="app-title">Feeds</div>
                                </div>
                                <div class="col text-center">
                                    <div class="app-box mx-auto bg-gradient-blues text-dark"><i class='bx bx-file'></i></div>
                                    <div class="app-title">Files</div>
                                </div>
                                <div class="col text-center">
                                    <div class="app-box mx-auto bg-gradient-moonlit text-white"><i class='bx bx-filter-alt'></i></div>
                                    <div class="app-title">Alerts</div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item dropdown dropdown-large">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="alert-count" id="notification-count" style="display: none;">0</span>
                            <i class='bx bx-bell'></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end notification-dropdown">
                            <a href="javascript:;" onclick="markAllAsRead()">
                                <div class="msg-header">
                                    <p class="msg-header-title">Notifications</p>
                                    <p class="msg-header-clear ms-auto">Mark all as read</p>
                                </div>
                            </a>
                            <div class="header-notifications-list" id="notifications-list">
                                <div class="text-center p-3" id="no-notifications">
                                    <p class="text-muted">No new notifications</p>
                                </div>
                            </div>
                            <a href="{{ route('super-admin.orders.index') }}">
                                <div class="text-center msg-footer">View All Orders</div>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
            
            <div class="user-box dropdown">
                <a class="d-flex align-items-center nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset('assets/images/avatars/logo.png') }}" class="user-img" alt="user avatar">
                    <div class="user-info ps-3">
                        <p class="user-name mb-0">{{ Auth::guard('super_admin')->user()->name ?? 'Super Admin' }}</p>
                        <p class="designattion mb-0">{{ Auth::guard('super_admin')->user()->email ?? 'N/A' }}</p>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('super-admin.profile.edit') }}"><i class="bx bx-user"></i><span>Profile</span></a></li>
                    <li>
                        <form method="POST" action="{{ route('super-admin.logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item"><i class="bx bx-log-out-circle"></i><span>Logout</span></button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

<script>
const pusher = new Pusher('859724ea34c4d0841a2f', {
    cluster: 'ap2',
    encrypted: true,
    enabledTransports: ['ws', 'wss'],
    disabledTransports: [],
    forceTLS: true
});

pusher.connection.bind('connected', function() {
    console.log('✅ Pusher connected successfully');
});

pusher.connection.bind('disconnected', function() {
    console.log('❌ Pusher disconnected');
});

pusher.connection.bind('error', function(error) {
    console.error('❌ Pusher connection error:', error);
});

const channel = pusher.subscribe('super-admin-notifications');

channel.bind('pusher:subscription_succeeded', function() {
    console.log('✅ Successfully subscribed to super-admin-notifications channel');
});

channel.bind('pusher:subscription_error', function(error) {
    console.error('❌ Subscription error:', error);
});

let notificationCount = 0;
let notifications = [];

const notificationCountElement = document.getElementById('notification-count');
const notificationsList = document.getElementById('notifications-list');
const noNotificationsElement = document.getElementById('no-notifications');

document.addEventListener('DOMContentLoaded', function() {
    loadNotifications();
});

channel.bind('order.notification', function(data) {
    notifications.unshift(data);
    updateNotificationCount();
    updateNotificationsList();
    showBrowserNotification(data);
    playNotificationSound();
});

function testNotification() {
    const testData = {
        id: Math.floor(Math.random() * 1000),
        order_id: Math.floor(Math.random() * 1000),
        customer_name: 'Test Customer',
        customer_email: 'test@test.com',
        total_amount: 99.99,
        status: 'pending',
        created_at: 'just now',
        message: 'Test notification',
        is_read: false
    };
    
    notifications.unshift(testData);
    updateNotificationCount();
    updateNotificationsList();
    showBrowserNotification(testData);
    playNotificationSound();
}

function loadNotifications() {
    fetch('{{ route("super-admin.notifications.index") }}', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            notifications = data.notifications.map(notification => ({
                id: notification.id,
                order_id: notification.order.id,
                customer_name: notification.order.customer ? notification.order.customer.name : 'Guest Customer',
                total_amount: notification.order.total || 0,
                status: notification.order.status,
                created_at: formatTimeAgo(notification.created_at),
                message: `New consultation order from ${notification.order.customer ? notification.order.customer.name : 'Guest Customer'}`,
                is_read: notification.is_read
            }));
            
            updateNotificationCount();
            updateNotificationsList();
        }
    })
    .catch(error => {
        console.error('❌ Error loading notifications:', error);
    });
}

function updateNotificationCount() {
    const unreadCount = notifications.filter(n => !n.is_read).length;
    
    notificationCountElement.textContent = unreadCount;
    notificationCountElement.style.display = unreadCount > 0 ? 'inline-flex' : 'none';
}

function updateNotificationsList() {
    if (notifications.length === 0) {
        noNotificationsElement.style.display = 'block';
        notificationsList.innerHTML = '';
        return;
    }
    
    noNotificationsElement.style.display = 'none';
    
    const notificationsHtml = notifications.slice(0, 10).map(notification => `
        <a class="dropdown-item notification-item ${!notification.is_read ? 'unread' : ''}" 
           href="javascript:void(0)" 
           onclick="handleNotificationClick(${notification.id})">
            <div class="d-flex align-items-center">
                <div class="notify bg-light-success text-success">
                    <i class="bx bx-cart-alt"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="msg-name">
                        New Order #${notification.order_id}
                        <span class="msg-time">${notification.created_at}</span>
                    </h6>
                    <p class="msg-info">
                        ${notification.customer_name} - £${parseFloat(notification.total_amount).toFixed(2)}
                    </p>
                </div>
            </div>
        </a>
    `).join('');
    
    notificationsList.innerHTML = notificationsHtml;
}

function handleNotificationClick(notificationId) {
    markAsRead(notificationId);
    window.location.href = '{{ route("super-admin.orders.index") }}';
}

function markAsRead(notificationId) {
    fetch('{{ route("super-admin.notifications.mark-all-read") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            notification_id: notificationId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const notification = notifications.find(n => n.id === notificationId);
            if (notification) {
                notification.is_read = true;
                updateNotificationCount();
                updateNotificationsList();
            }
        }
    })
    .catch(error => {
        console.error('❌ Error marking notification as read:', error);
    });
}

function markAllAsRead() {
    fetch('{{ route("super-admin.notifications.mark-all-read") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            notifications.forEach(notification => {
                notification.is_read = true;
            });
            updateNotificationCount();
            updateNotificationsList();
        }
    })
    .catch(error => {
        console.error('❌ Error marking all notifications as read:', error);
    });
}

function showBrowserNotification(data) {
    if (Notification.permission === 'granted') {
        const notification = new Notification('New Order Received', {
            body: `${data.customer_name} placed an order for £${parseFloat(data.total_amount).toFixed(2)}`,
            icon: '{{ asset("assets/images/avatars/logo.png") }}',
            tag: 'order-' + data.order_id
        });
        
        setTimeout(() => notification.close(), 5000);
    } else if (Notification.permission !== 'denied') {
        Notification.requestPermission().then(permission => {
            if (permission === 'granted') {
                showBrowserNotification(data);
            }
        });
    }
}

function playNotificationSound() {
    try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.frequency.value = 800;
        oscillator.type = 'sine';
        
        gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
        
        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.5);
    } catch (e) {
        console.log('🔇 Audio play failed:', e);
    }
}

function formatTimeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now - date) / 1000);
    
    if (diffInSeconds < 60) {
        return diffInSeconds + ' sec ago';
    } else if (diffInSeconds < 3600) {
        return Math.floor(diffInSeconds / 60) + ' min ago';
    } else if (diffInSeconds < 86400) {
        return Math.floor(diffInSeconds / 3600) + ' hrs ago';
    } else {
        return Math.floor(diffInSeconds / 86400) + ' days ago';
    }
}

if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission();
}
</script>
            }
        });
    }
}
</script>

<style>
.alert-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    font-size: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    z-index: 1;
}

.notification-dropdown {
    width: 350px !important;
    max-width: 350px !important;
    max-height: 400px;
    overflow: hidden;
}

.header-notifications-list {
    max-height: 300px;
    overflow-y: auto;
    overflow-x: hidden;
}

.notification-item {
    padding: 12px 16px;
    border-bottom: 1px solid #f0f0f0;
    white-space: normal;
    word-wrap: break-word;
}

.notification-item:hover {
    background-color: #f8f9fa;
}

.notification-item.unread {
    background-color: #e8f4f8;
    border-left: 3px solid #007bff;
}

.notify {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    flex-shrink: 0;
}

.msg-name {
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 4px;
    line-height: 1.3;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.msg-info {
    font-size: 12px;
    color: #6c757d;
    margin: 0;
    line-height: 1.3;
}

.msg-time {
    font-size: 10px;
    color: #999;
    white-space: nowrap;
    margin-left: 8px;
}

.msg-header {
    padding: 12px 16px;
    border-bottom: 1px solid #dee2e6;
    background-color: #f8f9fa;
}

.msg-header-title {
    font-size: 14px;
    font-weight: 600;
    margin: 0;
}

.msg-header-clear {
    font-size: 12px;
    color: #007bff;
    margin: 0;
    cursor: pointer;
}

.msg-footer {
    padding: 10px;
    background-color: #f8f9fa;
    border-top: 1px solid #dee2e6;
    font-size: 12px;
    font-weight: 500;
    color: #007bff;
}

.header-notifications-list::-webkit-scrollbar {
    width: 6px;
}

.header-notifications-list::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.header-notifications-list::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.header-notifications-list::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

@media (max-width: 768px) {
    .notification-dropdown {
        width: 300px !important;
        max-width: 300px !important;
    }
}
</style>