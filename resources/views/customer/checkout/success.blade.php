@extends('layouts.customer')

@section('customer-content')
    <div class="page-content">
             <div class="row ">
                <div class="col-lg-10">
                    <!-- Success Header -->
                    <div class="card radius-10 mb-4">
                        <div class="card-body text-center py-5">
                            <div class="mb-4">
                                <i class="bx bx-check-circle text-success" style="font-size: 4rem;"></i>
                            </div>
                            <h2 class="text-success mb-3">Payment Successful!</h2>
                            <p class="text-muted mb-4">Thank you for your order. Your payment has been processed
                                successfully.</p>

                            <div class="d-flex flex-wrap text-center">
                                <div class="flex-fill border-end px-3">
                                    <h5 class="text-primary mb-0">Order #{{ $order->order_number }}</h5>
                                    <small class="text-muted">Order Number</small>
                                </div>
                                <div class="flex-fill border-end px-3">
                                    <h5 class="text-success mb-0">£{{ number_format($order->total, 2) }}</h5>
                                    <small class="text-muted">Total Amount</small>
                                </div>
                                <div class="flex-fill px-3">
                                    <h5 class="text-info mb-0">{{ $order->created_at->format('d M Y') }}</h5>
                                    <small class="text-muted">Order Date</small>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <!-- Order Details -->
                        <div class="col-lg-8">
                            <div class="card radius-10 mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Order Details</h5>
                                </div>
                                <div class="card-body">
                                    <!-- Order Items -->
                                    <div class="table-responsive">
                                        <table class="table table-borderless">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>Price</th>
                                                    <th>Quantity</th>
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($order->items as $item)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                @if ($item->product && $item->product->files->count() > 0)
                                                                    @php
                                                                        $mainFile =
                                                                            $item->product->files
                                                                                ->where('is_main', true)
                                                                                ->first() ?:
                                                                            $item->product->files->first();
                                                                    @endphp
                                                                    <img src="{{ $mainFile->url }}"
                                                                        alt="{{ $item->product_name }}" class="rounded me-3"
                                                                        width="50" height="50"
                                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center me-3"
                                                                        style="width: 50px; height: 50px; display: none;">
                                                                        <i class="bx bx-package"></i>
                                                                    </div>
                                                                @else
                                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center me-3"
                                                                        style="width: 50px; height: 50px;">
                                                                        <i class="bx bx-package"></i>
                                                                    </div>
                                                                @endif
                                                                <div>
                                                                    <h6 class="mb-0">{{ $item->product_name }}</h6>
                                                                    @if ($item->product)
                                                                        <small
                                                                            class="text-muted">{{ $item->product->SKU ?? '' }}</small>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>£{{ number_format($item->price, 2) }}</td>
                                                        <td>{{ $item->quantity }}</td>
                                                        <td>£{{ number_format($item->subtotal, 2) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <hr>

                                    <!-- Order Summary -->
                                    <div class="row">
                                        <div class="col-lg-4 ps-lg-0">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td><strong>Subtotal:</strong></td>
                                                    <td class="text-end">
                                                        <strong>£{{ number_format($order->subtotal, 2) }}</strong></td>
                                                </tr>
                                                @if ($order->shipping > 0)
                                                    <tr>
                                                        <td>Shipping:</td>
                                                        <td class="text-end">£{{ number_format($order->shipping, 2) }}</td>
                                                    </tr>
                                                @endif
                                                @if ($order->tax > 0)
                                                    <tr>
                                                        <td>Tax:</td>
                                                        <td class="text-end">£{{ number_format($order->tax, 2) }}</td>
                                                    </tr>
                                                @endif
                                                @if ($order->discount > 0)
                                                    <tr>
                                                        <td>Discount:</td>
                                                        <td class="text-end text-success">
                                                            -£{{ number_format($order->discount, 2) }}</td>
                                                    </tr>
                                                @endif
                                                <tr class="border-top">
                                                    <td><strong>Total:</strong></td>
                                                    <td class="text-end"><strong
                                                            class="h5 text-primary">£{{ number_format($order->total, 2) }}</strong>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order & Payment Status -->
                        <div class="col-lg-4 ps-lg-0">
                            <!-- Order Status -->
                            <div class="card radius-10 mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Order Status</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="me-3">
                                            @php
                                                $statusIcon = match ($order->status) {
                                                    'paid' => 'bx-check-circle text-success',
                                                    'pending' => 'bx-time-five text-warning',
                                                    'processing' => 'bx-loader-alt text-info',
                                                    'shipped' => 'bx-package text-primary',
                                                    'delivered' => 'bx-check-double text-success',
                                                    'cancelled' => 'bx-x-circle text-danger',
                                                    default => 'bx-info-circle text-secondary',
                                                };
                                            @endphp
                                            <i class="bx {{ $statusIcon }}" style="font-size: 2rem;"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ ucfirst($order->status) }}</h6>
                                            <small class="text-muted">Current Status</small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <small class="text-muted">Approval Status:</small><br>
                                        @php
                                            $approvalBadge = match ($order->approval_status) {
                                                'approved' => 'bg-success',
                                                'pending' => 'bg-warning',
                                                'rejected' => 'bg-danger',
                                                default => 'bg-secondary',
                                            };
                                        @endphp
                                        <span
                                            class="badge {{ $approvalBadge }}">{{ ucfirst($order->approval_status) }}</span>
                                    </div>

                                    @if ($order->status === 'delivered')
                                        <div class="alert alert-success">
                                            <i class="bx bx-check-circle"></i>
                                            Your order has been delivered successfully!
                                        </div>
                                    @elseif($order->status === 'shipped')
                                        <div class="alert alert-info">
                                            <i class="bx bx-package"></i>
                                            Your order is on the way!
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Payment Information -->
                            @if ($payment)
                                <div class="card radius-10 mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Payment Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <div class="d-flex align-items-center">
                                                <i class="bx bx-check-circle text-success me-2"
                                                    style="font-size: 1.5rem;"></i>
                                                <div>
                                                    <h6 class="mb-0">Payment Successful</h6>
                                                    <small class="text-muted">{{ ucfirst($payment->status) }}</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-12">
                                                <small class="text-muted">Payment ID:</small><br>
                                                <code>{{ $payment->payment_id }}</code>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Amount:</small><br>
                                                <strong>£{{ number_format($payment->amount, 2) }}</strong>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Method:</small><br>
                                                <span
                                                    class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span>
                                            </div>
                                            <div class="col-12">
                                                <small class="text-muted">Processed:</small><br>
                                                {{ $payment->created_at->format('d M Y, H:i') }}
                                            </div>
                                        </div>

                                        @if ($payment->payment_details)
                                            @php
                                                $paymentDetails = json_decode($payment->payment_details, true);
                                            @endphp
                                            @if (isset($paymentDetails['processor']))
                                                <div class="mt-3 pt-3 border-top">
                                                    <small class="text-muted">Processor:</small><br>
                                                    <strong>{{ $paymentDetails['processor'] }}</strong>
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Doctor Information -->
                            @if ($order->doctor)
                                <div class="card radius-10 mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Consulting Doctor</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            @if (isset($order->doctor->profilePhoto) && $order->doctor->profilePhoto->filepath)
                                                <img src="{{ Storage::url($order->doctor->profilePhoto->filepath) }}"
                                                    alt="{{ $order->doctor->name }}" class="rounded-circle me-3"
                                                    width="50" height="50">
                                            @else
                                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3"
                                                    style="width: 50px; height: 50px">
                                                    <i class="bx bx-user"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $order->doctor->name }}</h6>
                                                <small class="text-muted">Consulting Doctor</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row">
                        <div class="col-12 px-0"> <!-- remove side padding -->
                            <div class="card radius-10 w-100">
                                <div class="card-body text-center">
                                    <h6 class="mb-3">What's Next?</h6>
                                    <div class="d-grid gap-2 d-md-block">
                                        <a href="{{ route('customer.orders.index') }}" class="btn btn-primary">
                                            <i class="bx bx-list-ul me-2"></i>View My Orders
                                        </a>
                                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                            <i class="bx bx-home me-2"></i>Back to Dashboard
                                        </a>
                                        @if ($order->status === 'delivered')
                                            <a href="#" class="btn btn-outline-success">
                                                <i class="bx bx-star me-2"></i>Leave Review
                                            </a>
                                        @endif
                                    </div>

                                    <hr class="my-4">

                                    <div class="text-muted">
                                        <h6>Need Help?</h6>
                                        <p class="small mb-3">Contact our support team if you have any questions about your
                                            order</p>
                                        <a href="mailto:support@example.com" class="btn btn-outline-info btn-sm">
                                            <i class="bx bx-envelope me-1"></i>Contact Support
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
 @endsection
