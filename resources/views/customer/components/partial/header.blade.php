@php
    $userImage = $user->profilePhoto ? asset('storage/' . $user->profilePhoto->filepath) : asset('assets/images/avatars/17.png');
@endphp

<header class="app-header">
    <div class="container-fluid">
        <div class="header-content">
            <!-- Left side: Logo/Brand -->
            <div class="logo-area d-flex align-items-center gap-3">
                <div class="logo-img rounded-circle d-flex align-items-center justify-content-center me-2 p-2">
                    <span class="text-white fw-bold">
                        <img src="{{ $userImage }}" alt="User Image" class="ms-2 rounded-circle" width="40" height="40" style="object-fit: cover;">
                    </span>
                </div>
                <div>
                    <div class="fw-bold">{{ $user->name ?? 'Patient Name' }}</div>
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
                        <div class="profile-avatar">
                            <img src="{{ $userImage }}" alt="User Profile" class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                        </div>
                        <i class="bi bi-chevron-down ms-1 d-none d-md-inline-block"></i>
                    </button>

                    <!-- Dropdown menu -->
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm profile-dropdown-menu" aria-labelledby="profileDropdown">
                        <li>
                            <div class="user-profile-header px-3 py-2">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <img src="{{ $userImage }}" alt="Patient Image" class="rounded-circle" width="48" height="48" style="object-fit: cover;">
                                    </div>
                                    <div class="user-details">
                                        <h6 class="mb-0">{{ $user->name ?? 'Patient Name' }}</h6>
                                        <p class="text-muted small mb-0">{{ $user->email ?? '@email.com' }}</p>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <!-- Edit Profile Link -->
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i> My Profile
                            </a>
                        </li>

                        <!-- Logout Button -->
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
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
