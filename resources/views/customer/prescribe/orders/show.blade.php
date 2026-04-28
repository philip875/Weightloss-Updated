@extends('layouts.customer')
@section('customer-content')
    <div class="page-content">
        <!-- Breadcrumb -->
        <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
            <div class="breadcrumb-title pe-3">Prescribe Order Details</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="p-0 mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('customer.prescribe.orders') }}">Prescribe Orders</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Order #{{ $order->order_number }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Order Overview Cards -->
        <div class="mb-4 row">
            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Order Status</p>
                                @php
                                    $statusClass = [
                                        'pending'    => 'status-pending',
                                        'processing' => 'status-unfulfilled',
                                        'packed'     => 'status-unpaid',
                                        'shipped'    => 'status-shipped',
                                        'delivered'  => 'status-paid',
                                        'cancelled'  => 'status-cancelled',
                                        'refunded'   => 'status-refunded',
                                        'approved'   => 'status-approved',
                                        'rejected'   => 'status-rejected',
                                        'prescribed' => 'status-prescribed',
                                        'amended'    => 'status-amended',
                                    ][$order->status] ?? 'bg-secondary';
                                @endphp
                                <h4 class="my-1"><span class="badge {{ $statusClass }}">{{ ucfirst($order->status) }}</span></h4>
                            </div>
                            <div class="text-primary ms-auto font-35">
                                <i class="bx bx-plus-medical"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Order Total</p>
                                <h4 class="my-1 text-success">£{{ number_format($order->total, 2) }}</h4>
                                @if($order->original_amount && $order->original_amount != $order->total)
                                    <small class="text-muted">Original: £{{ number_format($order->original_amount, 2) }}</small>
                                @endif
                            </div>
                            <div class="text-success ms-auto font-35">
                                <i class="bx bx-pound"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Payment Status</p>
                                @if($paymentSummary['pending_amount'] > 0)
                                    <h4 class="my-1 text-warning">Pending</h4>
                                    <small class="text-muted">£{{ number_format($paymentSummary['pending_amount'], 2) }} due</small>
                                @else
                                    <h4 class="my-1 text-success">Paid</h4>
                                    <small class="text-muted">£{{ number_format($paymentSummary['total_paid'], 2) }} paid</small>
                                @endif
                            </div>
                            <div class="text-info ms-auto font-35">
                                <i class="bx bx-credit-card"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Amendment Status</p>
                                @if($order->amendment_status)
                                    @php
                                        $amendmentClass = [
                                            'amended' => 'text-info',
                                            'original' => 'text-warning',
                                        ][$order->amendment_status] ?? 'text-secondary';
                                    @endphp
                                    <h4 class="my-1 {{ $amendmentClass }}">{{ ucfirst($order->amendment_status) }}</h4>
                                @else
                                    <h4 class="my-1 text-muted">Not Amended</h4>
                                @endif
                            </div>
                            <div class="text-warning ms-auto font-35">
                                <i class="bx bx-edit"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Order Details -->
            <div class="col-lg-8">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="mb-4 d-flex align-items-center justify-content-between">
                            <h5 class="card-title">Order Information</h5>
                        </div>

                        <!-- Basic Order Info -->
                        <div class="mb-4 row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold">Order Number:</td>
                                        <td>#{{ $order->order_number }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Order Date:</td>
                                        <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Status:</td>
                                        <td><span class="badge {{ $statusClass }}">{{ ucfirst($order->status) }}</span></td>
                                    </tr>
                                    @if($order->amendment_reason)
                                        <tr>
                                            <td class="fw-bold">Amendment Reason:</td>
                                            <td>{{ $order->amendment_reason }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold">Subtotal:</td>
                                        <td>£{{ number_format($order->subtotal, 2) }}</td>
                                    </tr>
                                    @if($order->shipping > 0)
                                        <tr>
                                            <td class="fw-bold">Shipping:</td>
                                            <td>£{{ number_format($order->shipping, 2) }}</td>
                                        </tr>
                                    @endif
                                    @if($order->discount > 0)
                                        <tr>
                                            <td class="fw-bold">Discount:</td>
                                            <td>-£{{ number_format($order->discount, 2) }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td class="fw-bold">Total:</td>
                                        <td class="fs-5 fw-bold">£{{ number_format($order->total, 2) }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="mb-4">
                            <h6 class="mb-3">Prescribed Items</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                            <tr>
                                                <td>{{ $item->product_name }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>£{{ number_format($item->price, 2) }}</td>
                                                <td>£{{ number_format($item->price * $item->quantity, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Notes -->
                        @if($order->notes)
                            <div class="mb-4">
                                <h6>Notes</h6>
                                <div class="alert alert-info">
                                    {{ $order->notes }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Payment History -->
                <div class="mt-4 card radius-10">
                    <div class="card-body">
                        <h5 class="card-title">Payment History</h5>
                        <hr>

                        <div class="mb-3 row">
                            <div class="col-md-3">
                                <div class="p-3 text-center rounded bg-light">
                                    <h6 class="text-success">Total Paid</h6>
                                    <h4 class="text-success">£{{ number_format($paymentSummary['total_paid'], 2) }}</h4>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 text-center rounded bg-light">
                                    <h6 class="text-danger">Total Refunded</h6>
                                    <h4 class="text-danger">£{{ number_format($paymentSummary['total_refunded'], 2) }}</h4>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 text-center rounded bg-light">
                                    <h6 class="text-warning">Pending</h6>
                                    <h4 class="text-warning">£{{ number_format($paymentSummary['pending_amount'], 2) }}</h4>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 text-center rounded bg-light">
                                    <h6 class="text-info">Order Total</h6>
                                    <h4 class="text-info">£{{ number_format($order->total, 2) }}</h4>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Payment Method</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->allPayments as $payment)
                                        <tr>
                                            <td>{{ $payment->created_at->format('M d, Y H:i') }}</td>
                                            <td>
                                                @php
                                                    $typeLabels = [
                                                        'original' => 'Original Payment',
                                                        'amendment_additional' => 'Additional Payment',
                                                        'amendment_refund' => 'Refund',
                                                        null => 'Original Payment'
                                                    ];
                                                @endphp
                                                <span class="badge bg-secondary">{{ $typeLabels[$payment->payment_type] ?? 'Payment' }}</span>
                                            </td>
                                            <td>
                                                @if($payment->payment_type == 'amendment_refund')
                                                    -£{{ number_format($payment->amount, 2) }}
                                                @else
                                                    £{{ number_format($payment->amount, 2) }}
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $statusClass = [
                                                        'pending' => 'bg-warning',
                                                        'paid' => 'bg-success',
                                                        'failed' => 'bg-danger',
                                                        'cancelled' => 'bg-secondary',
                                                    ][$payment->status] ?? 'bg-secondary';
                                                @endphp
                                                <span class="badge {{ $statusClass }}">{{ ucfirst($payment->status) }}</span>
                                            </td>
                                            <td>{{ $payment->payment_method ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Prescriber Info -->
                @if($order->doctor)
                    <div class="card radius-10">
                        <div class="card-body">
                            <h6 class="card-title">Prescriber Information</h6>
                            <hr>
                            <div class="mb-3 d-flex align-items-center">
                                <div class="doctor-image me-3">
                                    @if (isset($order->doctor->profilePhoto) && $order->doctor->profilePhoto->filepath)
                                        <img src="{{ Storage::url($order->doctor->profilePhoto->filepath) }}"
                                            alt="{{ $order->doctor->name }}" class="rounded-circle"
                                            width="60" height="60">
                                    @else
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                            style="width: 60px; height: 60px">
                                            <i class="bx bx-user fs-3"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $order->doctor->name }}</h6>
                                    <small class="text-muted">Prescriber</small>
                                </div>
                            </div>
                            <a href="{{ route('chat.index', ['user' => $order->doctor->id, 'order_id' => $order->id]) }}"
                               class="btn btn-primary w-100">
                                <i class="bx bx-chat me-2"></i>Chat with Prescriber
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Shipping Information -->
                @if($order->shippingDetails)
                    <div class="card radius-10">
                        <div class="card-body">
                            <h6 class="card-title">Shipping Information</h6>
                            <hr>
                            <address>
                                <strong>{{ $order->shippingDetails->first_name }} {{ $order->shippingDetails->last_name }}</strong><br>
                                {{ $order->shippingDetails->address_line_1 }}<br>
                                @if($order->shippingDetails->address_line_2)
                                    {{ $order->shippingDetails->address_line_2 }}<br>
                                @endif
                                {{ $order->shippingDetails->city }}, {{ $order->shippingDetails->state }}<br>
                                {{ $order->shippingDetails->postal_code }}<br>
                                {{ $order->shippingDetails->country }}
                            </address>
                            @if($order->shippingDetails->phone)
                                <p><strong>Phone:</strong> {{ $order->shippingDetails->phone }}</p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Recent Refunds -->
                @if($order->refundRequests->count() > 0)
                    <div class="card radius-10">
                        <div class="card-body">
                            <h6 class="card-title">Refund Requests</h6>
                            <hr>
                            @foreach($order->refundRequests as $refund)
                                <div class="mb-2 d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">{{ $refund->created_at->format('M d, Y') }}</small>
                                        <br>
                                        <span class="fw-bold">£{{ number_format($refund->refund_amount, 2) }}</span>
                                    </div>
                                    <div>
                                        @php
                                            $refundStatusClass = [
                                                'pending' => 'bg-warning',
                                                'approved' => 'bg-info',
                                                'processed' => 'bg-success',
                                                'rejected' => 'bg-danger',
                                            ][$refund->status] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $refundStatusClass }}">{{ ucfirst($refund->status) }}</span>
                                    </div>
                                </div>
                                @if($refund->reason)
                                    <small class="text-muted">{{ Str::limit($refund->reason, 100) }}</small>
                                @endif
                                <hr>
                            @endforeach
                            <a href="{{ route('customer.prescribe.refunds') }}" class="btn btn-outline-primary btn-sm w-100">
                                View All Refunds
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .status-prescribed {
            background-color: #28a745 !important;
            color: white;
        }

        .status-amended {
            background-color: #17a2b8 !important;
            color: white;
        }

        @media print {
            .breadcrumb, .dropdown, .btn {
                display: none !important;
            }
        }
    </style>
@endsection
