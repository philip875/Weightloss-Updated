<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{ asset('assets/images/avatars/logo.png') }}" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h4 class="logo-text">My Weightloss Centre</h4>
        </div>
        <div class="toggle-icon ms-auto">
            <i class="bx bx-arrow-to-left text-black"></i>
        </div>
    </div>

    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('dispensary.dashboard') }}" style="background-color: #53C0CA;">
                <div class="parent-icon"><i class="bx bx-category"></i></div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><img src="{{ asset('assets/images/icons/list-items.png') }}"></div>
                <div class="menu-title">Orders</div>
            </a>
            <ul>
            <li>
    <a href="{{ route('dispensary.orders.index') }}">
        <i class="bx bx-right-arrow-alt"></i> All Orders
    </a>
</li>

<li>
    <a href="{{ route('dispensary.orders.approved') }}">
        <i class="bx bx-right-arrow-alt"></i> Approved Orders
        @php
            $approvedOrdersCount = \App\Models\OrderNotification::where('target_type', 'dispensary')
                ->where('type', 'order_approved')
                ->unread()
                ->count();
        @endphp
        @if($approvedOrdersCount > 0)
            <span class="notification-badge" style="margin-right:20px; margin-top:20px;">
                {{ $approvedOrdersCount }}
            </span>
        @endif
    </a>
</li>

<li>
    <a href="{{ route('dispensary.orders.shipped') }}">
        <i class="bx bx-right-arrow-alt"></i> Shipped Orders
        @php
            $shippedOrdersCount = \App\Models\OrderNotification::where('target_type', 'dispensary')
                ->where('type', 'order_shipped')
                ->unread()
                ->count();
        @endphp
        @if($shippedOrdersCount > 0)
            <span class="notification-badge" style="margin-right:20px; margin-top:20px;">
                {{ $shippedOrdersCount }}
            </span>
        @endif
    </a>
</li>

<li style="display: none">
    <a href="{{ route('dispensary.orders.cancelled') }}">
        <i class="bx bx-right-arrow-alt"></i> Rejected Orders
        @php
            $rejectedOrdersCount = \App\Models\OrderNotification::where('target_type', 'dispensary')
                ->where('type', 'order_rejected')
                ->unread()
                ->count();
        @endphp
        @if($rejectedOrdersCount > 0)
            <span class="notification-badge" style="margin-right:20px; margin-top:20px;">
                {{ $rejectedOrdersCount }}
            </span>
        @endif
    </a>
</li>

<li style="display: none">
    <a href="{{ route('dispensary.orders.delivered') }}">
        <i class="bx bx-right-arrow-alt"></i> Delivered Orders
        @php
            $deliveredOrdersCount = \App\Models\OrderNotification::where('target_type', 'dispensary')
                ->where('type', 'order_delivered')
                ->unread()
                ->count();
        @endphp
        @if($deliveredOrdersCount > 0)
            <span class="notification-badge" style="margin-right:20px; margin-top:20px;">
                {{ $deliveredOrdersCount }}
            </span>
        @endif
    </a>
</li>

<li style="display: none">
    <a href="{{ route('dispensary.orders.shipping-failed') }}">
        <i class="bx bx-right-arrow-alt"></i> Shipping Failed Orders
        @php
            $failedOrdersCount = \App\Models\OrderNotification::where('target_type', 'dispensary')
                ->where('type', 'order_shipping_failed')
                ->unread()
                ->count();
        @endphp
        @if($failedOrdersCount > 0)
            <span class="notification-badge" style="margin-right:20px; margin-top:20px;">
                {{ $failedOrdersCount }}
            </span>
        @endif
    </a>
</li>


        <li>
            <a href="{{ route('dispensary.dashboard') }}" style="background-color: #D9D9D9;">
                <div class="parent-icon">
                    <img src="{{ asset('assets/images/icons/logout_icon.png') }}">
                </div>
                <div class="menu-title">Logout</div>
            </a>
        </li>
    </ul>
</div>
