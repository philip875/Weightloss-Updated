@extends('layouts.dispensary')
@section('dispensary-content')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Orders</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('dispensary.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dispensary.orders.index') }}">Orders</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dispensary.orders.show', $order->id) }}">Order #{{ $order->order_number }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Status History</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('dispensary.orders.show', $order->id) }}" class="btn btn-primary">Back to Order</a>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title">Order #{{ $order->order_number }} Status History</h5>
                    <p class="text-secondary mb-0">Current Status: 
                        @php
                            $statusClass = [
                                'pending' => 'bg-warning',
                                'approved' => 'bg-info',
                                'shipped' => 'bg-primary',
                                'delivered' => 'bg-success',
                                'cancelled' => 'bg-danger',
                                'shipping_failed' => 'bg-danger'
                            ][$order->status] ?? 'bg-secondary';
                        @endphp
                        <span class="badge {{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                    </p>
                </div>
            </div>
            <hr>
            
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Updated By</th>
                            <th>Comment</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($statusHistory as $history)
                        <tr>
                            <td>{{ $history->created_at->format('M d, Y H:i:s') }}</td>
                            <td>
                                @php
                                    $historyStatusClass = [
                                        'pending' => 'status-pending',
                                        'approved' => 'status-approved',
                                        'shipped' => 'status-shipped',
                                        'delivered' => 'status-delivered',
                                        'cancelled' => 'status-cancelled',
                                        'shipping_failed' => 'status-shipping-failed'
                                    ][$history->status] ?? 'bg-secondary';
                                @endphp
                                <span class="badge order-status-span {{ $historyStatusClass }}">{{ ucfirst(str_replace('_', ' ', $history->status)) }}</span>
                            </td>
                            <td>
                                @if($history->user_type == 'App\\Models\\Doctor')
                                <span class="badge bg-info">Doctor</span>
                                @elseif($history->user_type == 'App\\Models\\Dispensary')
                                <span class="badge bg-primary">Dispensary</span>
                                @elseif($history->user_type == 'App\\Models\\SuperAdmin')
                                <span class="badge bg-dark">Admin</span>
                                @elseif($history->user_type == 'App\\Models\\User')
                                <span class="badge bg-success">Customer</span>
                                @else
                                <span class="badge bg-secondary">System</span>
                                @endif
                                {{ $history->user->name ?? 'Unknown' }}
                            </td>
                            <td>{{ $history->comment ?? 'No comment' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">No status history found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Doctor approval happens in doctor portal, not here -->
            
            <!-- Dispensary can only update order status when already approved -->
            <div class="mt-4">
                <h6 class="text-primary">Update Order Status</h6>
                <form action="{{ route('dispensary.orders.update-status', $order->id) }}" method="POST" class="row g-3">
                    @csrf
                    @method('PUT')
                    <div class="col-md-4">
                        <select name="status" class="form-select" required>
                            <option value="">Select New Status</option>
                            @if($order->status == 'approved')
                                <option value="shipped">Shipped</option>
                                <option value="cancelled">Cancelled</option>
                            @elseif($order->status == 'shipped')
                                <option value="delivered">Delivered</option>
                                <option value="shipping_failed">Shipping Failed</option>
                            @else
                                <option value="" disabled>No status changes available</option>
                            @endif
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="comment" class="form-control" placeholder="Add a comment (optional)">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100" {{ !in_array($order->status, ['approved', 'shipped']) ? 'disabled' : '' }}>Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection