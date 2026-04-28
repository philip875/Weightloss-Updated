@extends('layouts.superadmin')
@section('content')
<div class="page-content">
    @include('loader.loader')
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Orders</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.orders.index') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Pending Orders</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            @if(auth()->guard('doctor')->check())
            <a href="{{ route('orders.create') }}" class="btn btn-primary">Create Order</a>
            @endif
        </div>
    </div>
    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Orders</h5>
            <hr>
            
            <!-- Filters -->
           {{-- <div class="row mb-3">
                <div class="col-md-12">
                    <form action="{{ route('super-admin.orders.index') }}" method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="status" class="form-label">Order Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="">All Statuses</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="packed" {{ request('status') == 'packed' ? 'selected' : '' }}>Packed</option>
                                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="date_from" class="form-label">Date From</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="date_to" class="form-label">Date To</label>
                            <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-3 align-self-end">
                            <button type="submit" class="btn btn-primary px-4">Filter</button>
                            <a href="{{ route('super-admin.orders.index') }}" class="btn btn-outline-secondary px-4">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
--}}
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Order No</th>
                            <th>Date/Time</th>
                            <th>Customer Name</th>
                            <th>Doctor</th>
                            <th>Dispensary</th>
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
                                <a href="{{ route('super-admin.orders.show', $order->id) }}" class="text-primary fw-bold">{{ $order->order_number }}</a>
                            </td>
                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $order->customer->name ?? 'N/A' }}</td>
                            <td>{{ $order->doctor->name ?? 'N/A' }}</td>
                            <td>{{ $order->dispensary->name ?? 'N/A' }}</td>
                            <td>£{{ number_format($order->total, 2) }}</td>
                            <td>
                                @php
                                    $statusClass = [
                                        'pending' => 'bg-warning',
                                        'processing' => 'bg-info',
                                        'packed' => 'bg-primary',
                                        'shipped' => 'bg-primary',
                                        'delivered' => 'bg-success',
                                        'cancelled' => 'bg-danger',
                                        'refunded' => 'bg-danger'
                                    ][$order->status] ?? 'bg-secondary';
                                @endphp
                                <div class="badge rounded-pill {{ $statusClass }}">{{ ucfirst($order->status) }}</div>
                            </td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="{{ route('super-admin.orders.show', $order->id) }}" class="text-primary" data-bs-toggle="tooltip" title="View Details"><i class="bx bx-show-alt me-0"></i></a>
                                    
                                    @if(auth()->guard('doctor')->check() && $order->doctor_id == auth()->id() && !in_array($order->status, ['shipped', 'delivered', 'cancelled', 'refunded']))
                                    <a href="{{ route('super-admin.orders.edit', $order->id) }}" class="text-warning ms-2" data-bs-toggle="tooltip" title="Edit Order"><i class="bx bx-edit me-0"></i></a>
                                    @endif
                                    
                                    @if(auth()->guard('dispensary')->check() && $order->dispensary_id == auth()->id())
                                    <div class="dropdown ms-2">
                                        <a href="#" class="text-primary" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bx bx-cog me-0"></i>
                                        </a>
                                        <ul class="dropdown-menu">
                                            @if(in_array($order->status, ['pending']))
                                            <li><a class="dropdown-item" href="#" onclick="updateStatus({{ $order->id }}, 'processing')">Mark as Processing</a></li>
                                            @endif
                                            
                                            @if(in_array($order->status, ['processing']))
                                            <li><a class="dropdown-item" href="#" onclick="updateStatus({{ $order->id }}, 'packed')">Mark as Packed</a></li>
                                            @endif
                                            
                                            @if(in_array($order->status, ['packed']))
                                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#shippingModal" data-order-id="{{ $order->id }}">Mark as Shipped</a></li>
                                            @endif
                                            
                                            @if(in_array($order->status, ['shipped']))
                                            <li><a class="dropdown-item" href="#" onclick="updateStatus({{ $order->id }}, 'delivered')">Mark as Delivered</a></li>
                                            @endif
                                        </ul>
                                    </div>
                                    @endif
                                    
                                    @if(auth()->guard('doctor')->check() && $order->doctor_id == auth()->id() && $order->status == 'pending')
                                    <a href="#" class="text-danger ms-2" data-bs-toggle="modal" data-bs-target="#deleteModal" data-order-id="{{ $order->id }}" data-order-number="{{ $order->order_number }}"><i class="bx bx-trash me-0"></i></a>
                                    @endif
                                </div>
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
            
            <!-- <div class="mt-3">
                {{ $orders->appends(request()->query())->links() }}
            </div> -->
        </div>
    </div>
</div>

<!-- Shipping Modal -->
<div class="modal fade" id="shippingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mark Order as Shipped</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="shippingForm" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tracking_number" class="form-label">Tracking Number</label>
                        <input type="text" class="form-control" id="tracking_number" name="tracking_number" required>
                    </div>
                    <div class="mb-3">
                        <label for="shipping_carrier" class="form-label">Shipping Carrier</label>
                        <select class="form-select" id="shipping_carrier" name="shipping_carrier" required>
                            <option value="">Select a carrier</option>
                            <option value="FedEx">FedEx</option>
                            <option value="UPS">UPS</option>
                            <option value="USPS">USPS</option>
                            <option value="DHL">DHL</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Mark as Shipped</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete order <span id="delete-order-number" class="fw-bold"></span>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Handle shipping modal
    $('#shippingModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var orderId = button.data('order-id');
        var form = $(this).find('#shippingForm');
        form.attr('action', "{{ route('super-admin.orders.mark-shipped', '') }}/" + orderId);
    });
    
    // Handle delete modal
    $('#deleteModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var orderId = button.data('order-id');
        var orderNumber = button.data('order-number');
        var modal = $(this);
        modal.find('#delete-order-number').text(orderNumber);
        modal.find('#deleteForm').attr('action', "{{ route('super-admin.orders.destroy', '') }}/" + orderId);
    });
    
    // Update status function
    function updateStatus(orderId, status) {
        if (confirm('Are you sure you want to mark this order as ' + status + '?')) {
            // Create a form dynamically
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('super-admin.orders.update-status', '') }}/" + orderId;
            form.style.display = 'none';
            
            // CSRF token
            var csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = "{{ csrf_token() }}";
            form.appendChild(csrfToken);
            
            // Method PUT
            var methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'PUT';
            form.appendChild(methodField);
            
            // Status field
            var statusField = document.createElement('input');
            statusField.type = 'hidden';
            statusField.name = 'status';
            statusField.value = status;
            form.appendChild(statusField);
            
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    // Initialize DataTable if needed
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "paging": false,
            "ordering": true,
            "info": false,
            "searching": true
        });
    });
</script>
@endpush