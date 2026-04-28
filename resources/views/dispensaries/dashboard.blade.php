@extends('layouts.dispensary')
@section('dispensary-content')
<style>
/* Dashboard Card Styles */
.card-h5-dashboard {
    font-weight: 600;
    font-size: 60px;
    margin: 0;
    text-align: right;
    color: white;
}

.card-text {
    width: 141px;
    height: 27px;
    color: rgba(255, 255, 255, 1);
    font-size: 18px;
    font-weight: 600;
}

/* Background Gradients for Cards */
.bg-gradient-blue {
    background: linear-gradient(98.86deg, #6BAAFC 0%, #305FEC 100%);
}

.bg-gradient-red {
    background: linear-gradient(98.86deg, #EF5E7A 0%, #D35385 100%);
}

.bg-gradient-purple {
    background: linear-gradient(98.86deg, #D623FE 0%, #A530F2 100%);
}

.bg-gradient-orange {
    background: linear-gradient(98.86deg, #FEA623 0%, #C97900 100%);
}

.bg-gradient-green {
    background: linear-gradient(98.86deg, #28C76F 0%, #108D4D 100%);
}

/* Card Icon (Shadow Background Image) */
.card-icon {
    font-weight: 900;
    font-size: 62px;
    position: absolute;
    left: -3px;
    top: 83px;
    transform: rotate(-30deg);
    color: rgba(255, 255, 255, 0.13);
}
</style>

<div class="page-content">
    <div class="row row-cols-1 row-cols-md-3 row-cols-xl-3">
        <!-- All Orders -->
        <div class="col ">
            <div class="card radius-10 bg-gradient-orange position-relative">
                <div class="text-center text-white card-body">
                    <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (4).png') }}">
                    <p class="mb-1 card-text">All Orders</p>
                    <h5 class="mb-0 card-h5-dashboard">{{ $totalOrders }}</h5>
                </div>
            </div>
        </div>

        <!-- Shipped Orders -->
        <div class="col">
            <div class="card radius-10 bg-gradient-blue position-relative">
                <div class="text-center text-white card-body">
                    <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (2).png') }}">
                    <p class="mb-1 card-text">Shipped Orders</p>
                    <h5 class="mb-0 card-h5-dashboard">{{ $shippedCount }}</h5>
                </div>
            </div>
        </div>

        <!-- Approved Orders -->
        <div class="col">
            <div class="card radius-10 bg-gradient-purple position-relative">
                <div class="text-center text-white card-body">
                    <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (3).png') }}">
                    <p class="mb-1 card-text">Approved Orders</p>
                    <h5 class="mb-0 card-h5-dashboard">{{ $approvedCount }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!--End Row-->
    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="mb-1 filter-col" style="width:670px !important">
                    <button class="btn filter-btn active" data-status="all">All</button>
                    <button class="btn filter-btn" data-status="shipped">Shipped Orders</button>
                    <button class="btn filter-btn" data-status="approved">Approved Orders</button>
                </div>
            </div>
            <hr>

            <div class="table-responsive">
                <!-- CRITICAL: CONDITIONAL RENDERING TO AVOID COLUMN COUNT ISSUES -->
                @if($recentOrders && $recentOrders->count() > 0)
                <table id="ordersTable" class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="orderth">Order</th>
                            <th class="orderth">Date</th>
                            <th class="orderth">Customer</th>
                            <th class="orderth">Prescriber</th>
                            <th class="orderth">Status</th>
                            <th class="orderth">Items</th>
                            <th class="orderth">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                        <tr data-status="{{ $order->status }}">
                            <td>#{{ $order->order_number }}</td>
                            <td>{{ $order->created_at->format('d M, Y') }}</td>
                            <td>{{ $order->customer->name ?? 'N/A' }}</td>
                            <td>{{ $order->doctor->name ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $statusClass = [
                                        'pending' => 'status-pending',
                                        'approved' => 'status-approved',
                                        'shipped' => 'status-shipped',
                                        'delivered' => 'status-paid',
                                        'cancelled' => 'status-unfulfilled',
                                        'shipping_failed' => 'status-unfulfilled'
                                    ][$order->status] ?? 'status-unfulfilled';
                                @endphp
                                <span class="badge order-status-span {{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                            </td>
                            <td>{{ $order->items->count() }} items</td>
                            <td>
                                <a class="btn view-btn" href="{{ route('dispensary.orders.show', $order->id) }}">
                                    <img src="{{ asset('assets/images/icons/Eye.png') }}"> View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <!-- EMPTY STATE - NO TABLE STRUCTURE -->
                <div class="py-5 text-center">
                    <i class="bx bx-package" style="font-size: 48px; color: #ccc;"></i>
                    <h5 class="mt-3 text-muted">No Recent Orders</h5>
                    <p class="text-muted">There are no recent orders to display.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')

@endpush
