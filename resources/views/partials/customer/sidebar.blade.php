<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        @php
        use Illuminate\Support\Facades\Auth;
    @endphp

    @auth
    <div>
         <img class="logo" src="{{  asset('assets/images/avatars/weightloss-loss-logo.png') }}" style="margin-left:-35px" alt="Weight Loss Logo"  widt="60px" height="60px">
    </div>
        {{-- <div>
            <h4 class="logo-text">{{ Auth::user()->name }}</h4>
        </div> --}}
    @endauth

        <div class="toggle-icon ms-auto">
            <i class="text-black bx bx-arrow-to-left"></i>
        </div>
    </div>

    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('dashboard') }}" style="background-color: #53C0CA;">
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
                    <a href="{{ route('customer.orders.index') }}">
                        <i class="bx bx-right-arrow-alt"></i> All Orders
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bx bx-clipboard"></i></div>
                <div class="menu-title">Health Reviews</div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('consultation.reviews') }}">
                        <i class="bx bx-right-arrow-alt"></i> Health Reviews
                    </a>
                </li>
            </ul>
        </li>

        <!-- NEW: Prescribe Orders Menu -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><img src="{{ asset('assets/images/icons/list-items.png') }}"></i></div>
                <div class="menu-title">Payments & Refunds</div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('customer.prescribe.orders') }}">
                        <i class="bx bx-right-arrow-alt"></i> Payments
                    </a>
                </li>
                <li>
                    <a href="{{ route('customer.prescribe.refunds') }}">
                        <i class="bx bx-right-arrow-alt"></i> Refunds
                    </a>
                </li>
            </ul>
        </li>

        <!-- refund -->
        <li class="d-none">
            <a href="javascript:;" class="has-arrow" >
                <div class="parent-icon"><img src="{{ asset('assets/images/icons/list-items.png') }}"></div>
                <div class="menu-title">Refund Order</div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('refunds.index') }}" class="d-none">
                        <i class="bx bx-right-arrow-alt"></i> Refund Order
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <form method="POST" action="{{ route('logout') }}" id="customLogoutForm">
                @csrf
                <a href="#" onclick="event.preventDefault(); document.getElementById('customLogoutForm').submit();" style="background-color: #D9D9D9; display: flex; align-items: center; text-decoration: none; padding: 10px;">
                    <div class="parent-icon">
                        <img src="{{ asset('assets/images/icons/logout_icon.png') }}" alt="Logout Icon">
                    </div>
                    <div class="menu-title" style="margin-left: 10px;">Logout</div>
                </a>
            </form>
        </li>
    </ul>
</div>
