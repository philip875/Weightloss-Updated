@extends('layouts.dispensary')
@section('dispensary-content')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Orders</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('dispensary.dashboard') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">All Orders</li>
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
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Orders</h5>
                <!-- Bulk Action Buttons -->
                <div class="bulk-actions">
                    <button type="button" class="btn btn-outline-primary" id="selectAllBtn">
                        <i class="bx bx-check-square me-1"></i>Select All
                    </button>
                    <button type="button" class="btn btn-success ms-2" id="bulkShippedBtn" >
                        <i class="bx bx-package me-1"></i>Mark as Shipped
                    </button>
                </div>
            </div>
            <hr>



            <div class="table-responsive">
                 @if($orders && $orders->count() > 0)
                <table class="table align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th><input type="checkbox" id="masterCheckbox" class="form-check-input"></th>
                            <th>#</th>
                            <th>Order No</th>
                            <th>Date/Time</th>
                            <th>Customer Name</th>
                            <th>Doctor</th>
                            <th>Dispensary</th>
                            <th>Order Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $key => $order)
                        <tr>
                            <td><input type="checkbox" class="order-checkbox" value="{{ $order->id }}" data-order-id="{{ $order->id }}"></td>
                            <td>{{ $orders->firstItem() + $key }}</td>
                            <td><a href="{{ route('dispensary.orders.show', $order->id) }}" class="text-primary fw-bold">{{ $order->order_number }}</a></td>
                            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $order->customer->name ?? 'N/A' }}</td>
                            <td>{{ $order->doctor->name ?? 'N/A' }}</td>
                            <td>{{ $order->dispensary->name ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $statusClass = [
                                        'pending' => 'status-pending',
                                        'processing' => 'status-unfulfilled',
                                        'packed' => 'status-unpaid',
                                        'shipped' => 'status-shipped',
                                        'delivered' => 'status-paid',
                                        'cancelled' => 'status-unfulfilled',
                                        'refunded' => 'status-refunded',
                                        'approved' => 'status-approved',
                                        'amended' => 'status-approved',
                                    ][$order->status] ?? 'status-unfulfilled';
                                @endphp
                                <div class="badge order-status-span {{ $statusClass }}">{{ ucfirst($order->status) }}</div>
                            </td>
                            <td>
                                <div class="d-flex order-actions">
                                    <a href="{{ route('dispensary.orders.show', $order->id) }}" class="text-primary" data-bs-toggle="tooltip" title="View Details">
                                        <i class="bx bx-show-alt me-0"></i>
                                    </a>

                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <!-- EMPTY STATE - NO TABLE STRUCTURE -->
                <div class="text-center py-5">
                    <i class="bx bx-package" style="font-size: 48px; color: #ccc;"></i>
                    <h5 class="mt-3 text-muted">No Orders Found</h5>
                    <p class="text-muted">There are no orders to display at the moment.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Bulk Shipping Modal -->
<div class="modal fade" id="bulkShippingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Shipment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form  action="{{ route('dispensary.orders.batch-ship') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>You're about to mark <span id="selectedOrdersCount">0</span> order(s) as shipped.</strong>
                        <br>
                        This action will update the status of all selected orders.
                    </div>

                    <!-- Hidden input for order IDs -->
                    <input type="hidden" name="order_ids" id="selectedOrderIds">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Mark as Shipped</button>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- Single Order Shipping Modal -->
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
<script>
        document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('bulkShippedBtn');
        if (btn) {
            btn.addEventListener('click', function () {
                const shippedModal = new bootstrap.Modal(document.getElementById('bulkShippingModal'));
                shippedModal.show();
            });
        } else {
            console.warn('#bulkShippedBtn not found in the DOM.');
        }
   const selectAllBtn = document.getElementById('selectAllBtn');
    const checkboxes = document.querySelectorAll('.order-checkbox');
    const selectedOrderIdsInput = document.getElementById('selectedOrderIds');
    const selectedOrdersCount = document.getElementById('selectedOrdersCount');
    const selectedOrdersList = document.getElementById('selectedOrdersList');

    selectAllBtn.addEventListener('click', function () {
        let selectedIds = [];

        checkboxes.forEach(function (checkbox) {
            checkbox.checked = true;
            selectedIds.push(checkbox.value);
        });

        // Update hidden input
        selectedOrderIdsInput.value = JSON.stringify(selectedIds);

        // Update UI display
        selectedOrdersCount.textContent = selectedIds.length;
        selectedOrdersList.textContent = selectedIds.join(', ');
    });

    // Optional: Sync changes when checkboxes are manually toggled
    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            let selectedIds = Array.from(checkboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.value);

            selectedOrderIdsInput.value = JSON.stringify(selectedIds);
            selectedOrdersCount.textContent = selectedIds.length;
            selectedOrdersList.textContent = selectedIds.join(', ');
        });
    });

    });
    $(document).ready(function() {
        let selectedOrders = [];

        // Master checkbox functionality
        $('#masterCheckbox').on('change', function() {
            const isChecked = this.checked;
            $('.order-checkbox').prop('checked', isChecked);
            updateSelectedOrders();
            updateSelectAllButton();
        });

        // Individual checkbox functionality
        $(document).on('change', '.order-checkbox', function() {
            updateSelectedOrders();
            updateMasterCheckbox();
            updateSelectAllButton();
        });

        // Select All button functionality
        $('#selectAllBtn').on('click', function() {
            const allChecked = $('.order-checkbox:checked').length === $('.order-checkbox').length;
            $('.order-checkbox').prop('checked', !allChecked);
            $('#masterCheckbox').prop('checked', !allChecked);
            updateSelectedOrders();
            updateSelectAllButton();
        });

        // Bulk Shipped button functionality
        $('#bulkShippedBtn').on('click', function() {
            if (selectedOrders.length === 0) {
                alert('Please select at least one order');
                return;
            }

            // Update modal with selected orders info
            $('#selectedOrdersCount').text(selectedOrders.length);
            $('#selectedOrderIds').val(selectedOrders.join(','));

            // Show order numbers in modal
            let orderNumbers = [];
            selectedOrders.forEach(function(orderId) {
                const orderRow = $(`input[data-order-id="${orderId}"]`).closest('tr');
                const orderNumber = orderRow.find('td:nth-child(3) a').text().trim();
                orderNumbers.push(orderNumber);
            });
            $('#selectedOrdersList').html('Orders: ' + orderNumbers.join(', '));

            $('#bulkShippingModal').modal('show');
        });

        function updateSelectedOrders() {
            selectedOrders = [];
            $('.order-checkbox:checked').each(function() {
                selectedOrders.push($(this).data('order-id'));
            });

            // Enable/disable bulk shipped button
            $('#bulkShippedBtn').prop('disabled', selectedOrders.length === 0);
        }

        function updateMasterCheckbox() {
            const totalCheckboxes = $('.order-checkbox').length;
            const checkedCheckboxes = $('.order-checkbox:checked').length;

            if (checkedCheckboxes === 0) {
                $('#masterCheckbox').prop('indeterminate', false);
                $('#masterCheckbox').prop('checked', false);
            } else if (checkedCheckboxes === totalCheckboxes) {
                $('#masterCheckbox').prop('indeterminate', false);
                $('#masterCheckbox').prop('checked', true);
            } else {
                $('#masterCheckbox').prop('indeterminate', true);
            }
        }

        function updateSelectAllButton() {
            const totalCheckboxes = $('.order-checkbox').length;
            const checkedCheckboxes = $('.order-checkbox:checked').length;

            if (checkedCheckboxes === totalCheckboxes && totalCheckboxes > 0) {
                $('#selectAllBtn').html('<i class="bx bx-square me-1"></i>Deselect All');
            } else {
                $('#selectAllBtn').html('<i class="bx bx-check-square me-1"></i>Select All');
            }
        }

        // Handle single order shipping modal
        $('#shippingModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var orderId = button.data('order-id');
            var form = $(this).find('#shippingForm');
            form.attr('action', "{{ route('dispensary.orders.mark-shipped', '') }}/" + orderId);
        });

        // Handle delete modal
        $('#deleteModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var orderId = button.data('order-id');
            var orderNumber = button.data('order-number');
            var modal = $(this);
            modal.find('#delete-order-number').text(orderNumber);
            modal.find('#deleteForm').attr('action', "{{ route('dispensary.orders.destroy', '') }}/" + orderId);
        });

        // Initialize DataTable
        var tableRows = $('#dataTable tbody tr').length;
        var emptyTable = tableRows === 1 && $('#dataTable tbody tr td[colspan]').length > 0;

        if (!emptyTable) {
            $('#dataTable').DataTable({
                paging: false,
                ordering: true,
                info: false,
                searching: true,
                language: {
                    emptyTable: "No records available"
                },
                columnDefs: [
                    { orderable: false, targets: [0, 8] } // Disable sorting for checkbox and actions columns
                ]
            });
        } else {
            $('#dataTable thead').hide();
            $('#dataTable_filter').hide();
        }
    });

    // Update status function (existing)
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
