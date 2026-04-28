@extends('layouts.dispensary')
@section('dispensary-content')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Orders</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{{ route('dispensary.dashboard') }}""><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Orders</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Order #{{ $order->order_number }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title">Edit Order #{{ $order->order_number }}</h5>
                </div>
                <div>
                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-primary">View Order</a>
                </div>
            </div>
            <hr>
            <form action="{{ route('orders.update', $order->id) }}" method="POST" id="editOrderForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="recalculate" value="1">
                
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-primary mb-3">Order Information</h6>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Order Number</label>
                        <input type="text" class="form-control" value="{{ $order->order_number }}" readonly>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Order Date</label>
                        <input type="text" class="form-control" value="{{ $order->created_at->format('F d, Y H:i') }}" readonly>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status</label>
                        <input type="text" class="form-control" value="{{ ucfirst($order->status) }}" readonly>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-primary mb-3">Customer Information</h6>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Customer Name</label>
                        <input type="text" class="form-control" value="{{ $order->customer->name }}" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Customer Email</label>
                        <input type="text" class="form-control" value="{{ $order->customer->email }}" readonly>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-primary mb-3">Dispensary Information</h6>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="dispensary_id" class="form-label">Select Dispensary <span class="text-danger">*</span></label>
                        <select class="form-select select2" id="dispensary_id" name="dispensary_id" required>
                            <option value="">Select Dispensary</option>
                            @foreach($dispensaries as $dispensary)
                            <option value="{{ $dispensary->id }}" {{ $order->dispensary_id == $dispensary->id ? 'selected' : '' }}>
                                {{ $dispensary->name }} ({{ $dispensary->address }}, {{ $dispensary->city }})
                            </option>
                            @endforeach
                        </select>
                        @error('dispensary_id')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-primary mb-3">Order Items</h6>
                    </div>
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product_name }}</td>
                                        <td>£{{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>£{{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="alert alert-info mt-3">
                            <i class="bx bx-info-circle"></i> To add or modify items, please cancel this order and create a new one.
                        </div>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-primary mb-3">Shipping Information</h6>
                    </div>
                    
                    @if($order->shippingDetails)
                    <div class="col-md-6 mb-3">
                        <label for="shipping_details_recipient_name" class="form-label">Recipient Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_recipient_name" name="shipping_details[recipient_name]" value="{{ $order->shippingDetails->recipient_name }}" required>
                        @error('shipping_details.recipient_name')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="shipping_details_phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_phone_number" name="shipping_details[phone_number]" value="{{ $order->shippingDetails->phone_number }}" required>
                        @error('shipping_details.phone_number')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="shipping_details_address_line1" class="form-label">Address Line 1 <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_address_line1" name="shipping_details[address_line1]" value="{{ $order->shippingDetails->address_line1 }}" required>
                        @error('shipping_details.address_line1')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="shipping_details_address_line2" class="form-label">Address Line 2</label>
                        <input type="text" class="form-control" id="shipping_details_address_line2" name="shipping_details[address_line2]" value="{{ $order->shippingDetails->address_line2 }}">
                        @error('shipping_details.address_line2')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="shipping_details_city" class="form-label">City <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_city" name="shipping_details[city]" value="{{ $order->shippingDetails->city }}" required>
                        @error('shipping_details.city')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="shipping_details_state" class="form-label">State <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_state" name="shipping_details[state]" value="{{ $order->shippingDetails->state }}" required>
                        @error('shipping_details.state')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="shipping_details_postal_code" class="form-label">Postal Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_postal_code" name="shipping_details[postal_code]" value="{{ $order->shippingDetails->postal_code }}" required>
                        @error('shipping_details.postal_code')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="shipping_details_country" class="form-label">Country <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="shipping_details_country" name="shipping_details[country]" value="{{ $order->shippingDetails->country }}" required>
                        @error('shipping_details.country')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    @else
                    <div class="col-md-12">
                        <div class="alert alert-warning">
                            <i class="bx bx-error"></i> No shipping details found for this order. Please add shipping details.
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="shipping_details_recipient_name" class="form-label">Recipient Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="shipping_details_recipient_name" name="shipping_details[recipient_name]" value="{{ old('shipping_details.recipient_name', $order->customer->name) }}" required>
                            @error('shipping_details.recipient_name')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="shipping_details_phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="shipping_details_phone_number" name="shipping_details[phone_number]" value="{{ old('shipping_details.phone_number', $order->customer->phone_number) }}" required>
                            @error('shipping_details.phone_number')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="shipping_details_address_line1" class="form-label">Address Line 1 <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="shipping_details_address_line1" name="shipping_details[address_line1]" value="{{ old('shipping_details.address_line1') }}" required>
                            @error('shipping_details.address_line1')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="shipping_details_address_line2" class="form-label">Address Line 2</label>
                            <input type="text" class="form-control" id="shipping_details_address_line2" name="shipping_details[address_line2]" value="{{ old('shipping_details.address_line2') }}">
                            @error('shipping_details.address_line2')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="shipping_details_city" class="form-label">City <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="shipping_details_city" name="shipping_details[city]" value="{{ old('shipping_details.city') }}" required>
                            @error('shipping_details.city')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="shipping_details_state" class="form-label">State <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="shipping_details_state" name="shipping_details[state]" value="{{ old('shipping_details.state') }}" required>
                            @error('shipping_details.state')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="shipping_details_postal_code" class="form-label">Postal Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="shipping_details_postal_code" name="shipping_details[postal_code]" value="{{ old('shipping_details.postal_code') }}" required>
                            @error('shipping_details.postal_code')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="shipping_details_country" class="form-label">Country <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="shipping_details_country" name="shipping_details[country]" value="{{ old('shipping_details.country', 'US') }}" required>
                            @error('shipping_details.country')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    @endif
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h6 class="text-primary mb-3">Order Details</h6>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="notes" class="form-label">Order Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $order->notes) }}</textarea>
                        @error('notes')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mx-auto">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td class="fw-bold">Subtotal:</td>
                                        <td class="text-end">${{ number_format($order->subtotal, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Tax:</td>
                                        <td class="text-end">${{ number_format($order->tax, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Shipping:</td>
                                        <td class="text-end">
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="number" class="form-control text-end" id="shipping-input" name="shipping" value="{{ old('shipping', $order->shipping) }}" step="0.01" min="0">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Discount:</td>
                                        <td class="text-end">
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="number" class="form-control text-end" id="discount-input" name="discount" value="{{ old('discount', $order->discount) }}" step="0.01" min="0">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Total:</td>
                                        <td class="text-end fw-bold">${{ number_format($order->total, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-12 text-center">
                        <button type="submit" class="btn btn-primary px-5">Update Order</button>
                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-secondary px-5 ms-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize select2 if available
        if ($.fn.select2) {
            $('.select2').select2({
                width: '100%'
            });
        }
    });
</script>
@endpush