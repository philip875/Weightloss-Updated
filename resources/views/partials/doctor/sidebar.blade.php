<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
                   @php
    $doctor = Auth::guard('doctor')->user();
    $photo = $doctor?->profilePhoto?->filepath;
@endphp

<img src="{{ $photo ? asset('storage/' . $photo) : asset('assets/images/avatars/logo.png') }}" class="user-img" alt="user avatar">

        </div>
        @auth
    <div>
        <h4 class="logo-text">{{ Auth::user()->name }}</h4>
    </div>
@endauth

        <div class="toggle-icon ms-auto">
            <i class="text-black bx bx-arrow-to-left"></i>
        </div>
    </div>

    <ul class="metismenu" id="menu">
        <!-- Dashboard -->
        <li>
            <a href="{{ route('doctor.dashboard') }}" style="background-color: #53C0CA;">
                <div class="parent-icon">
                    <i class="bx bx-category"></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>

        <!-- Orders Section -->
        <li style="display:none">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon">
                    <img src="{{ asset('assets/images/icons/list-items.png') }}" alt="Orders">
                </div>
                <div class="menu-title">Orders</div>
            </a>
            <ul>
                <li><a href="{{ route('doctor.orders.index') }}"><i class="bx bx-right-arrow-alt"></i> View All Orders</a></li>
            </ul>
        </li>

     <li>
    <a href="javascript:;" class="has-arrow">
        <div class="parent-icon">
            <img src="{{ asset('assets/images/icons/list-items.png') }}" alt="Patients">
        </div>
        <div class="menu-title">Patients</div>
    </a>
    <ul>
        <li>
            <a href="{{ route('doctor.patients.all') }}">
                <i class="bx bx-right-arrow-alt"></i> Approved Patients
                @php
                    $approvedPatientsCount = \App\Models\OrderNotification::where('target_type', 'doctor')
                        ->where('type', 'order_approved')
                        ->unread()
                        ->count();
                @endphp
                @if($approvedPatientsCount > 0)
                    <span class="notification-badge" style="margin-right:20px; margin-top:20px;">
                        {{ $approvedPatientsCount }}
                    </span>
                @endif
            </a>
        </li>

        <li>
            <a href="{{ route('doctor.patients.awaiting') }}">
                <i class="bx bx-right-arrow-alt"></i> Awaiting Patients
                @php
                    $awaitingPatientsCount = \App\Models\OrderNotification::where('target_type', 'doctor')
                        ->where('type', 'order_pending')
                        ->unread()
                        ->count();
                @endphp
                @if($awaitingPatientsCount > 0)
                    <span class="notification-badge" style="margin-right:20px; margin-top:20px;">
                        {{ $awaitingPatientsCount }}
                    </span>
                @endif
            </a>
        </li>

        <li>
            <a href="{{ route('doctor.patients.rejected') }}">
                <i class="bx bx-right-arrow-alt"></i> Rejected Patients
                @php
                    $rejectedPatientsCount = \App\Models\OrderNotification::where('target_type', 'doctor')
                        ->where('type', 'order_rejected')
                        ->unread()
                        ->count();
                @endphp
                @if($rejectedPatientsCount > 0)
                    <span class="notification-badge" style="margin-right:20px; margin-top:20px;">
                        {{ $rejectedPatientsCount }}
                    </span>
                @endif
            </a>
        </li>
    </ul>
</li>

  <li>
    <a href="javascript:;" class="has-arrow">
        <div class="parent-icon">
            <img src="{{ asset('assets/images/icons/list-items.png') }}" alt="Patients">
        </div>
        <div class="menu-title">Chats</div>
    </a>
    <ul>
        <li>
            <a href="{{ route('doctor.new.chat.index') }}">
                <i class="bx bx-right-arrow-alt"></i> Chats
            </a>
        </li>
    </ul>
  </li>

  <!-- GP Email Logs -->
  <li>
    <a href="{{ route('doctor.gp-email-logs.index') }}">
        <div class="parent-icon">
            <i class="bx bx-envelope"></i>
        </div>
        <div class="menu-title">GP Email Logs</div>
    </a>
  </li>
    </ul>
</div>
