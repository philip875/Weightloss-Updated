<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Update - My Weightloss Centre</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f4;font-family:Arial,sans-serif;">
  <div style="max-width:600px;margin:0 auto;background-color:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 0 10px rgba(0,0,0,0.1);">

    <!-- Header -->
    <div style="background-color:#00a8cc;padding:20px;text-align:center;">
      <img src="{{ asset('assets/images/avatars/weightloss-loss-logo.png') }}" alt="My Weightloss Centre Logo" style="max-width:150px;height:auto;margin-bottom:10px;">
      <h2 style="color:#ffffff;margin:0;">My Weightloss Centre</h2>
      <p style="color:#ffffff;margin:5px 0 0;">Prescription & Order Update</p>
    </div>

    <!-- Body -->
    <div style="padding:30px;">
      <p style="font-size:16px;color:#333;margin:0 0 10px;">Hi {{ $order->user->name ?? 'Customer' }},</p>
      <p style="font-size:16px;color:#333;margin:0 0 20px;">
<p style="font-size:16px;color:#333;margin:0 0 20px;">
  Your order <strong>#{{ $order->order_number }}</strong> has been updated. The status changed from
  <strong style="color:#00a8cc;">{{ ucfirst($previousStatus) }}</strong> to
  <strong style="color:#00a8cc;">{{ ucfirst($order->status) }}</strong>.
</p>

{{-- Reason for status update --}}
@switch(strtolower($order->status))
    @case('shipped')
        <p style="font-size:16px;margin-bottom:10px;"><strong>Shipped by:</strong> {{ $order->dispensary->name ?? 'Dispensary Team' }}</p>
        {{-- Add shipping details here --}}
      @if($order->shippingDetails)
  <div style="margin-bottom: 30px; border: 1px solid #eee; padding: 15px; border-radius: 6px; background-color: #fafafa;">
    <h3 style="margin: 0 0 10px; color: #00a8cc;">Shipping Details</h3>
    <p style="margin: 4px 0;"><strong>Recipient:</strong> {{ $order->shippingDetails->recipient_name }}</p>
    @php
        $fullAddress = collect([
            $order->shippingDetails->address_line1,
            $order->shippingDetails->address_line2,
            $order->shippingDetails->city,
            $order->shippingDetails->state,
            $order->shippingDetails->postcode,
            $order->shippingDetails->country,
        ])->filter()->implode(', ');
    @endphp
    <p style="margin: 4px 0;"><strong>Address:</strong> {{ $fullAddress }}</p>
  </div>
@endif
        @break

    @case('delivered')
        <p style="font-size:16px;margin-bottom:10px;"><strong>Delivered by:</strong> {{ $order->dispensary->name ?? 'Dispensary Team' }}</p>
        @break

    @case('approved')
        <p style="font-size:16px;margin-bottom:10px;"><strong>Approved by:</strong> {{ $order->doctor->name ?? 'Doctor' }}</p>
        @break

    @case('rejected')
        <p style="font-size:16px;margin-bottom:10px;"><strong>Rejected by:</strong> {{ $order->doctor->name ?? 'Doctor' }}</p>
        @break

    @case('refunded')
        <p style="font-size:16px;margin-bottom:10px;"><strong>Refunded by:</strong> My Weightloss Centre</p>
        @break

    @case('cancelled')
        <p style="font-size:16px;margin-bottom:10px;"><strong>Cancelled by:</strong>My Weightloss Centr</p>
        @break

    @default
        <p style="font-size:16px;margin-bottom:10px;"><strong>Status updated by:</strong>My Weightloss Centre</p>
@endswitch
      <!-- Order Items Table -->
      <h3 style="color:#00a8cc;margin-bottom:10px;">Order Items</h3>
      <table style="width:100%;border-collapse:collapse;font-size:14px;margin-bottom:20px;">
        <thead style="background-color:#f0f0f0;">
          <tr>
            <th style="text-align:left;padding:10px;">Product</th>
            <th style="text-align:left;padding:10px;">Price</th>
            <th style="text-align:left;padding:10px;">Qty</th>
            <th style="text-align:right;padding:10px;">Total</th>
          </tr>
        </thead>
        <tbody>
          @foreach($order->items as $item)
            @php
              $mainImage = null;
              if ($item->product && $item->product->files) {
                  $mainImage = $item->product->files->firstWhere('is_main', true);
              }
            @endphp
            <tr style="border-bottom:1px solid #eee;">
              <td style="padding:10px;vertical-align:top;">
                <div style="display:flex;align-items:center;">
                  @if($mainImage)
                    <img src="{{ asset('storage/' . $mainImage->filepath) }}" alt="{{ $item->product_name }}" style="width:40px;height:auto;margin-right:10px;border-radius:4px;">
                  @else
                    <div style="width:40px;height:40px;background-color:#f0f0f0;display:flex;align-items:center;justify-content:center;margin-right:10px;border-radius:4px;">📦</div>
                  @endif
                  <span>{{ $item->product_name }}</span>
                </div>
              </td>
              <td style="padding:10px;">£{{ number_format($item->price, 2) }}</td>
              <td style="padding:10px;">{{ $item->quantity }}</td>
              <td style="padding:10px;text-align:right;">£{{ number_format($item->subtotal, 2) }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot style="background-color:#fafafa;">
          <tr>
            <td colspan="3" style="padding:10px;text-align:right;font-weight:bold;">Subtotal</td>
            <td style="padding:10px;text-align:right;">£{{ number_format($order->subtotal, 2) }}</td>
          </tr>
          <tr>
            <td colspan="3" style="padding:10px;text-align:right;">Shipping</td>
            <td style="padding:10px;text-align:right;">£{{ number_format($order->shipping, 2) }}</td>
          </tr>
          @if($order->discount > 0)
          <tr>
            <td colspan="3" style="padding:10px;text-align:right;">Discount</td>
            <td style="padding:10px;text-align:right;">-£{{ number_format($order->discount, 2) }}</td>
          </tr>
          @endif
          <tr>
            <td colspan="3" style="padding:10px;text-align:right;font-weight:bold;">Total</td>
            <td style="padding:10px;text-align:right;font-weight:bold;">£{{ number_format($order->total, 2) }}</td>
          </tr>
        </tfoot>
      </table>
   <!-- CTA Button -->
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('orders.view', $order->id) }}" style="display: inline-block; background-color: #53C0CA; color: white; padding: 12px 30px; text-decoration: none; border-radius: 4px; font-weight: 500; letter-spacing: 0.5px;">View Your Order</a>
            </div>
      <!-- What’s next -->
      <div style="text-align:center;margin-top:30px;">
        <h4 style="color:#00a8cc;">What happens next?</h4>
        <p style="color:#555;">Your treatment will be shipped shortly. You’ll receive tracking information once it's dispatched.</p>
      </div>
    </div>
    <!-- Footer -->
    <div style="background-color:#00a8cc;color:white;padding:20px;text-align:center;font-size:12px;">
      <p style="margin:0;">© {{ date('Y') }} My Weightloss Centre. All rights reserved.</p>
      <p style="margin:5px 0 0;">
        <a href="#" style="color:#ffffff;text-decoration:underline;">Unsubscribe</a> |
        <a href="{{ route('contact-us.index') }}" style="color:#ffffff;text-decoration:underline;">Contact Us</a>
      </p>
    </div>
  </div>
</body>
</html>
