@extends('layouts.doctor')

@section('doctor-content')
<div class="page-content">

    <!-- Table Card -->
    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Orders</h5>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Order No</th>
                            <th>Date/Time</th>
                            <th>Customer Name</th>
                            <th>Doctor</th>
                             <th>Total Amt</th>
                            <th>Order Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $key => $order)
                        <tr>
                            <td>{{ $orders->firstItem() + $key }}</td>
                            <td>
                                <a href="{{ route('doctor.orders.show', $order->id) }}" class="text-primary fw-bold">{{ $order->order_number }}</a>
                            </td>
                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $order->customer->name ?? 'N/A' }}</td>
                            <td>{{ $order->doctor->name ?? 'N/A' }}</td>
                             <td>£{{ number_format($order->total, 2) }}</td>
                            <td>
                                @php
                                    $statusClass = [
                                        'pending' => 'status-pending',
                                        'processing' => 'status-unfulfilled',
                                        'packed' => 'status-unpaid',
                                        'shipped' => 'status-shipped',
                                        'delivered' => 'status-paid',
                                        'cancelled' => 'status-unfulfilled',
                                        'refunded' => 'status-refunded'
                                    ][$order->status] ?? 'status-unfulfilled';
                                @endphp
                                <div class="badge order-status-span {{ $statusClass }}">{{ ucfirst($order->status) }}</div>
                            </td>
                            <td>
                                <a href="{{ route('doctor.orders.show', $order->id) }}" class="btn view-btn">
                                    <img src="{{ asset('assets/images/icons/Eye.png') }}"> View
                                </a>
                                <a href="{{ route('doctor.chat.index') }}" class="btn view-btn">
    <img src="{{ asset('assets/images/icons/Eye.png') }}"> Chat
</a>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">No orders found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
