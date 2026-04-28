<header class="app-header">
    <div class="container-fluid">
        <div class="header-content">
            <!-- Left side: Logo/Brand -->
            <div class="logo-area d-flex align-items-center gap-3">
                <div class="logo-img rounded-circle d-flex align-items-center justify-content-center me-2 p-2" style="width: 40px; height: 40px; overflow: hidden;">
                    <span class="text-white fw-bold" style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%;">
                        @if(isset($orderDetails) && $orderDetails->doctor && $orderDetails->doctor->profilePhoto)
                            <img src="{{ asset('storage/' . $orderDetails->doctor->profilePhoto->filepath) }}" alt="Doctor Image" style="width: 100%; height: 100%; object-fit: cover;">
                        @elseif(isset($doctor) && $doctor->profilePhoto)
                            <img src="{{ asset('storage/' . $doctor->profilePhoto->filepath) }}" alt="Doctor Image" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <img src="{{ asset('assets/images/avatars/17.png') }}" alt="Doctor Image" style="width: 100%; height: 100%; object-fit: cover;">
                        @endif
                    </span>
                </div>
                <div>
                    <div class="fw-bold">
                        @if(isset($orderDetails) && $orderDetails->doctor)
                            Dr. {{ $orderDetails->doctor->name ?? 'Doctor Name' }}
                        @else
                            {{ $doctor->name ?? 'Doctor Name' }}
                        @endif
                    </div>
                    <div class="text-muted small">
                        @if(isset($orderDetails) && $orderDetails->doctor)
                            {{ $orderDetails->doctor->speciality ?? 'General Practitioner' }}
                        @else
                            {{ $doctor->speciality ?? 'General Practitioner' }}
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right side: Profile and notifications -->
            <div class="header-actions">
                <!-- Notification bell -->
                <div class="notification-bell d-none">
                    <button class="btn-icon">
                        <i class="bi bi-bell"></i>
                        <span class="notification-dot"></span>
                    </button>
                </div>

             <!-- User profile dropdown -->
<div class="profile-dropdown dropdown">
    <button class="profile-toggle" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <div class="profile-avatar" style="width: 40px; height: 40px; overflow: hidden;">
            @if(isset($orderDetails) && $orderDetails->doctor && $orderDetails->doctor->profilePhoto)
                <img src="{{ asset('storage/' . $orderDetails->doctor->profilePhoto->filepath) }}" alt="Doctor Profile" class="rounded-circle" style="width: 100%; height: 100%; object-fit: cover;">
            @elseif(isset($doctor) && $doctor->profilePhoto)
                <img src="{{ asset('storage/' . $doctor->profilePhoto->filepath) }}" alt="Doctor Profile" class="rounded-circle" style="width: 100%; height: 100%; object-fit: cover;">
            @else
                <img src="{{ asset('assets/images/avatars/17.png') }}" alt="Doctor Profile" class="rounded-circle" style="width: 100%; height: 100%; object-fit: cover;">
            @endif
        </div>
        <i class="bi bi-chevron-down ms-1 d-none d-md-inline-block"></i>
    </button>

    <!-- Dropdown menu -->
    <ul class="dropdown-menu dropdown-menu-end shadow-sm profile-dropdown-menu" aria-labelledby="profileDropdown">
        <li>
            <div class="user-profile-header px-3 py-2">
                <div class="d-flex align-items-center">
                    <div class="avatar me-3" style="width: 40px; height: 40px; overflow: hidden;">
                        @if(isset($orderDetails) && $orderDetails->doctor && $orderDetails->doctor->profilePhoto)
                            <img src="{{ asset('storage/' . $orderDetails->doctor->profilePhoto->filepath) }}" alt="Doctor Image" style="width: 100%; height: 100%; object-fit: cover;">
                        @elseif(isset($doctor) && $doctor->profilePhoto)
                            <img src="{{ asset('storage/' . $doctor->profilePhoto->filepath) }}" alt="Doctor Image" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <img src="{{ asset('assets/images/avatars/17.png') }}" alt="Doctor Image" style="width: 100%; height: 100%; object-fit: cover;">
                        @endif
                    </div>
                    <div class="user-details">
                        <h6 class="mb-0">
                            @if(isset($orderDetails) && $orderDetails->doctor)
                                Dr. {{ $orderDetails->doctor->name ?? 'Doctor Name' }}
                            @else
                                Dr. {{ $doctor->name ?? 'Doctor Name' }}
                            @endif
                        </h6>
                        <p class="text-muted small mb-0">
                            @if(isset($orderDetails) && $orderDetails->doctor)
                                {{ $orderDetails->doctor->email ?? 'doctor@example.com' }}
                            @else
                                {{ $doctor->email ?? 'doctor@example.com' }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <a class="dropdown-item" href="{{ route('doctor.profile.edit') }}">
                <i class="bx bx-user me-2"></i> Profile
            </a>
        </li>
        <li>
            <form method="POST" action="{{ route('doctor.logout') }}">
                @csrf
                <button type="submit" class="dropdown-item">
                    <i class="bx bx-log-out-circle me-2"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</div>
            </div>
        </div>
    </div>
</header>

<script>
// Header Component JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Profile dropdown functionality (if not using Bootstrap's dropdown)
    initProfileDropdown();

    // Notification functionality
    initNotifications();
});

// Profile dropdown functionality
function initProfileDropdown() {
    // This is only needed if you're not using Bootstrap's dropdown
    // If using Bootstrap 5, the dropdown will work automatically with data-bs-toggle="dropdown"

    // For demonstration purposes - handling click events for dropdown items
    const dropdownItems = document.querySelectorAll('.profile-dropdown-menu .dropdown-item');

    dropdownItems.forEach(item => {
        item.addEventListener('click', function(e) {
            const action = this.textContent.trim();

            // Handle different actions
            if (action.includes('Sign Out')) {
                e.preventDefault();
                console.log('Signing out...');
                // Add your sign out logic here
                // window.location.href = '/logout';
            } else if (action.includes('My Profile')) {
                e.preventDefault();
                console.log('Opening profile...');
                // Add your profile navigation logic here
                // window.location.href = '/profile';
            }

            // Close dropdown manually if not using Bootstrap
            // document.querySelector('.profile-dropdown-menu').classList.remove('show');
        });
    });
}

// Notification functionality
function initNotifications() {
    const notificationBell = document.querySelector('.notification-bell .btn-icon');

    if (notificationBell) {
        notificationBell.addEventListener('click', function() {
            console.log('Notification bell clicked');

            // Example: Toggle notification panel (you would implement this)
            // toggleNotificationPanel();

            // Example: Mark notifications as read (remove the dot)
            const dot = document.querySelector('.notification-dot');
            if (dot) {
                // Animate the dot disappearing
                dot.style.transition = 'transform 0.2s, opacity 0.2s';
                dot.style.transform = 'scale(0)';
                dot.style.opacity = '0';

                // Remove the dot after animation completes
                setTimeout(() => {
                    dot.style.display = 'none';
                }, 200);
            }
        });
    }
}

// Example function for a notification panel (implement as needed)
function toggleNotificationPanel() {
    // This would be your implementation to show/hide a notification panel
    console.log('Toggle notification panel');
}
</script>
