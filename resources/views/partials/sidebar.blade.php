<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{ asset('assets/images/avatars/logo.png') }}" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h4 class="logo-text">My Weightloss Centre</h4>
        </div>
        <div class="toggle-icon ms-auto">
            <i class="text-black bx bx-arrow-to-left"></i>
        </div>

    </div>
    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('super-admin.dashboard') }}" style="background-color: #53C0CA;">
                <div class="parent-icon"><i class="bx bx-category"></i></div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>
        <li class="d-none">
            <a href="#" class="has-arrow">
                <div class="parent-icon"><img src="{{ asset('assets/images/icons/questions (1).png') }}"></div>
                <div class="menu-title">Questionnaire</div>
            </a>
            <ul>
                <li><a href="{{ route('super-admin.consultations.index') }}"><i class="bx bx-right-arrow-alt"></i>All
                        Question</a></li>
                <li><a href="{{ route('super-admin.consultations.create') }}"><i class="bx bx-right-arrow-alt"></i>Add
                        Question</a></li>
            </ul>
        </li>
        <li class="d-none">
            <a href="#" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-category"></i></div>
                <div class="menu-title">Categories</div>
            </a>
            <ul>
                <li><a href="{{ route('super-admin.categories.index') }}"><i class="bx bx-right-arrow-alt"></i>All
                        Categories</a></li>
                <li><a href="{{ route('super-admin.categories.create') }}"><i class="bx bx-right-arrow-alt"></i>Add
                        Category</a></li>
            </ul>
        </li>
        <li class="">
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-package"></i></div> {{-- Product-related icon --}}
                <div class="menu-title">Product</div>
            </a>
            <ul>
                <li><a href="{{ route('super-admin.products.index') }}"><i class="bx bx-right-arrow-alt"></i>All
                        Product</a></li>
                <li><a href="{{ route('super-admin.products.create') }}"><i class="bx bx-right-arrow-alt"></i>Add
                        Product</a></li>
                <li><a href="{{ route('super-admin.side-products.index') }}"><i class="bx bx-right-arrow-alt"></i>Side
                        Products</a></li>
            </ul>
        </li>
              <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-box"></i></div>
                <div class="menu-title">Consultation Packages</div>
            </a>
            <ul>
                <li><a href="{{ route('super-admin.consultation-packages.index') }}"><i class="bx bx-right-arrow-alt"></i>All
                        Packages</a></li>
                <li><a href="{{ route('super-admin.consultation-packages.create') }}"><i class="bx bx-right-arrow-alt"></i>Add
                        Package</a></li>
            </ul>
        </li>
<li>
    <a href="javascript:;" class="has-arrow">
        <div class="parent-icon"><img src="{{ asset('assets/images/icons/order.png') }}"></div>
        <div class="menu-title">Orders</div>
    </a>
    <ul>
        <li>
            <a href="{{ route('super-admin.orders.index') }}">
                <i class="bx bx-right-arrow-alt"></i>All Orders
            </a>
        </li>
       <li>
    <a href="{{ route('super-admin.orders.pending') }}">
        <i class="bx bx-right-arrow-alt"></i> Pending Orders
        @php
            $pendingOrdersCount = \App\Models\OrderNotification::where('target_type', 'super_admin')
                ->where('type', 'order_pending')
                ->unread() // optional if you only want unread
                ->count();
        @endphp
        @if($pendingOrdersCount > 0)
            <span class="notification-badge" style="margin-right:20px; margin-top:20px;">
                {{ $pendingOrdersCount }}
            </span>
        @endif
    </a>
</li>

      <li>
    <a href="{{ route('super-admin.orders.approved') }}">
        <i class="bx bx-right-arrow-alt"></i> Approved Orders
        @php
            $approvedOrdersCount = \App\Models\OrderNotification::where('target_type', 'super_admin')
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
    <a href="{{ route('super-admin.orders.shipped') }}">
        <i class="bx bx-right-arrow-alt"></i> Shipped Orders
        @php
            $shippedOrdersCount = \App\Models\OrderNotification::where('target_type', 'super_admin')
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
       <li>
    <a href="{{ route('super-admin.orders.cancelled') }}">
        <i class="bx bx-right-arrow-alt"></i> Rejected Orders
        @php
            $rejectedOrdersCount = \App\Models\OrderNotification::where('target_type', 'super_admin')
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
            <a href="{{ route('super-admin.orders.delivered') }}">
                <i class="bx bx-right-arrow-alt"></i>Delivered Orders
                @php $deliveredOrdersCount = \App\Models\Order::where('status', 'delivered')->count(); @endphp
                @if($deliveredOrdersCount > 0)
                    <span class="notification-badge" style="margin-right:20px; margin-top:20px;">{{ $deliveredOrdersCount }}</span>
                @endif
            </a>
        </li>
        <li style="display:none">
            <a href="{{ route('super-admin.orders.shipping-failed') }}">
                <i class="bx bx-right-arrow-alt"></i>Shipping Failed Orders
                @php $failedOrdersCount = \App\Models\Order::where('status', 'shipping_failed')->count(); @endphp
                @if($failedOrdersCount > 0)
                    <span class="notification-badge" style="margin-right:20px; margin-top:20px;">{{ $failedOrdersCount }}</span>
                @endif
            </a>
        </li>
    </ul>
</li>


        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><img src="{{ asset('assets/images/icons/user-group.png') }}"></div>
                <div class="menu-title">Refunds</div>
            </a>
            <ul>
                <li><a href="{{ route('super-admin.refunds.index') }}"><i class="bx bx-right-arrow-alt"></i>Refund
                        Order Request</a></li>
            </ul>
        </li>
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-purchase-tag"></i></div> {{-- Discount-related icon --}}
                <div class="menu-title">Discount</div>
            </a>
            <ul>
                <li><a href="{{ route('super-admin.discounts.index') }}"><i class="bx bx-right-arrow-alt"></i>All
                        Discounts</a></li>
                <li><a href="{{ route('super-admin.discounts.create') }}"><i class="bx bx-right-arrow-alt"></i>Add
                        Discount</a></li>
            </ul>
        </li>



        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><img
                        src="{{ asset('assets/images/icons/6051344_bag_care_doctor_health_hospital_icon 1 (1).png') }}">
                </div>
                <div class="menu-title">Prescriber</div>
            </a>
            <ul>
                <li><a href="{{ route('super-admin.prescriber.index') }}"><i
                            class="bx bx-right-arrow-alt"></i>Profile</a></li>
                <li><a href="{{ route('super-admin.prescriber.create') }}"><i class="bx bx-right-arrow-alt"></i>Create
                        New</a></li>
            </ul>
        </li>
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><img src="{{ asset('assets/images/icons/drugstore.png') }}"></div>
                <div class="menu-title">Dispensaries</div>
            </a>
            <ul>
                <li><a href="{{ route('super-admin.dispensaries.index') }}"><i
                            class="bx bx-right-arrow-alt"></i>Dispensaries List</a></li>
                <li><a href="{{ route('super-admin.dispensaries.create') }}"><i
                            class="bx bx-right-arrow-alt"></i>Create New</a></li>
            </ul>
        </li>

         <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><img src="{{ asset('assets/images/icons/user-group.png') }}"></div>
                <div class="menu-title">Users</div>
            </a>
            <ul>
                <li><a href="{{ route('super-admin.customers.index') }}"><i class="bx bx-right-arrow-alt"></i>All
                        Users</a></li>
                <li class="d-none"><a href="{{ route('super-admin.customers.index') }}"><i class="bx bx-right-arrow-alt "></i>Add New
                        Users</a></li>
            </ul>
        </li>

        <!-- GP Locations Management -->
        <li>
            <a href="{{ route('super-admin.gp-locations.index') }}">
                <div class="parent-icon"><i class="bx bx-buildings"></i></div>
                <div class="menu-title">GP Locations</div>
                @php
                    $gpWithoutEmail = \App\Models\GpLocation::whereNull('gp_email')->count();
                @endphp
                @if($gpWithoutEmail > 0)
                    <span class="badge bg-warning ms-auto" style="font-size: 10px;">
                        {{ number_format($gpWithoutEmail) }}
                    </span>
                @endif
            </a>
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
            <a href="{{ route('super-admin.chat.index') }}">
                <i class="bx bx-right-arrow-alt"></i> Chats
            </a>
        </li>


    </ul>
  </li>
        <li>
            <form method="POST" action="{{ route('super-admin.logout') }}" id="customLogoutForm">
                @csrf
                <a href="#"
                    onclick="event.preventDefault(); document.getElementById('customLogoutForm').submit();"
                    style="background-color: #D9D9D9; display: flex; align-items: center; text-decoration: none; padding: 10px;">
                    <div class="parent-icon">
                        <img src="{{ asset('assets/images/icons/logout_icon.png') }}" alt="Logout Icon">
                    </div>
                    <div class="menu-title" style="margin-left: 10px;">Logout</div>
                </a>
            </form>
        </li>

    </ul>

</div>
