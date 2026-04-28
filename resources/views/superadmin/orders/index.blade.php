
@extends('layouts.superadmin')
@section('content')
<div class="page-content">
    @include('loader.loader')
    <!--breadcrumb-->
    <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
        <div class="breadcrumb-title pe-3">Orders</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="p-0 mb-0 breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('super-admin.orders.index') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        @php
                            $statusLabel = 'All Orders';
                            if(isset($order) && isset($order->status)) {
                                switch($order->status) {
                                    case 'pending':
                                        $statusLabel = 'Pending Orders';
                                        break;
                                    case 'processing':
                                        $statusLabel = 'Processing Orders';
                                        break;
                                    case 'completed':
                                        $statusLabel = 'Completed Orders';
                                        break;
                                    case 'cancelled':
                                        $statusLabel = 'Cancelled Orders';
                                        break;
                                    default:
                                        $statusLabel = ucfirst($order->status) . ' Orders';
                                }
                            } elseif(isset($currentStatus) && !empty($currentStatus)) {
                                switch($currentStatus) {
                                    case 'pending':
                                        $statusLabel = 'Pending Orders';
                                        break;
                                    case 'processing':
                                        $statusLabel = 'Processing Orders';
                                        break;
                                    case 'completed':
                                        $statusLabel = 'Completed Orders';
                                        break;
                                    case 'cancelled':
                                        $statusLabel = 'Cancelled Orders';
                                        break;
                                    default:
                                        $statusLabel = ucfirst($currentStatus) . ' Orders';
                                }
                            }
                        @endphp
                        <a href="#">{{ $statusLabel }}</a>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Orders</h5>
            <hr>

            <div class="table-responsive">
                @if($orders->count() > 0)
                <table class="table mb-0 align-middle" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Order No</th>
                            <th>Date/Time</th>
                            <th>Customer Name</th>
                            <th>Prescriber</th>
                            <th>Dispensary</th>
                            <th>Total Amt</th>
                            <th>Order Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $key => $order)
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
                                        'pending' => 'status-pending',
                                        'processing' => 'status-unfulfilled',
                                        'packed' => 'status-unpaid',
                                        'shipped' => 'status-shipped',
                                        'delivered' => 'status-paid',
                                        'cancelled' => 'status-cancelled',
                                        'refunded' => 'status-refunded',
                                        'rejected' => 'status-rejected',
                                        'approved' => 'status-paid'
                                    ][$order->status] ?? 'status-unfulfilled';
                                @endphp
                                <div class="badge order-status-span {{ $statusClass }}">{{ ucfirst($order->status) }}</div>
                            </td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="{{ route('super-admin.orders.show', $order->id) }}" class="text-primary" data-bs-toggle="tooltip" title="View Details"><i class="bx bx-show-alt me-0"></i></a>
                                    @if(auth()->guard('dispensary')->check() && $order->dispensary_id == auth()->id())
                                    <div class="dropdown ms-2 d-none">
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
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="py-4 text-center">
                    <i class="bx bx-package" style="font-size: 48px; color: #ccc;"></i>
                    <h5 class="mt-3 text-muted">No Orders Found</h5>
                    <p class="text-muted">There are no orders to display at the moment.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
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

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Destroy any existing DataTable first
    if ($.fn.DataTable.isDataTable('#dataTable')) {
        $('#dataTable').DataTable().destroy();
    }

    // Only initialize DataTable if table exists and has data
    if ($('#dataTable').length > 0) {
        $('#dataTable').DataTable({
            responsive: true,
            lengthChange: false,
            order: [],
            dom: 'Bfrtip',
            paging: true,
            ordering: true,
            info: false,
            searching: true,
            autoWidth: false,
            columnDefs: [
                {
                    "targets": 0,
                    "searchable": false,
                    "orderable": false,
                    "width": "5%"
                },
                {
                    "targets": 8,
                    "searchable": false,
                    "orderable": false,
                    "width": "10%"
                }
            ],
            buttons: [
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fas fa-file-pdf"></i> Save PDF',
                    className: 'btn btn-outline-danger btn-sm',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7] // Exclude actions column
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fas fa-print"></i> Print',
                    className: 'btn btn-outline-primary btn-sm',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7] // Exclude actions column
                    }
                }
            ],
            initComplete: function() {
                // Custom search styling
                $('#dataTable_filter label').contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();

                $('#dataTable_filter input')
                    .addClass('form-control form-control-sm')
                    .attr('placeholder', 'Search orders...')
                    .css('margin-left', '0.5em');
            },
            language: {
                emptyTable: "No orders found",
                zeroRecords: "No matching orders found",
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "Showing 0 to 0 of 0 entries",
                infoFiltered: "(filtered from _MAX_ total entries)",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            }
        });
    }

    // Auto hide success message
    setTimeout(function() {
        $("#success-alert").fadeOut("slow");
    }, 3000);
});

// Modal handlers
$('#shippingModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var orderId = button.data('order-id');
    var form = $(this).find('#shippingForm');
    form.attr('action', "{{ route('dispensary.orders.mark-shipped', '') }}/" + orderId);
});

// Update status function
function updateStatus(orderId, status) {
    if (confirm('Are you sure you want to mark this order as ' + status + '?')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ route('dispensary.orders.update-status', '') }}/" + orderId;
        form.style.display = 'none';

        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = "{{ csrf_token() }}";
        form.appendChild(csrfToken);

        var methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'PUT';
        form.appendChild(methodField);

        var statusField = document.createElement('input');
        statusField.type = 'hidden';
        statusField.name = 'status';
        statusField.value = status;
        form.appendChild(statusField);

        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
