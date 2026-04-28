<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $order->is_prescribe ? 'Prescription Order' : 'Order Confirmation' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body style="font-family: Arial, sans-serif; background-color: #f1f1f1; margin: 0; padding: 0; color: #4a4a4a;">

    <div
        style="max-width: 600px; margin: 0 auto; background-color: #ffffff; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">

        <!-- Header -->
        <div style="background-color: #53C0CA; padding: 30px 20px; text-align: center;">
            <img src="{{ asset('assets/images/avatars/weightloss-loss-logo.png') }}" alt="{{ config('app.name') }}"
                style="max-height: 50px; margin-bottom: 10px;">
            <h1 style="color: #ffffff; margin: 0; font-weight: 300; font-size: 28px; letter-spacing: 1px;">
                {{ $order->is_prescribed ? 'Prescription Order' : 'Order Confirmation' }}
            </h1>

        </div>

        <!-- Content -->
        <div style="padding: 40px 30px;">
            <p style="margin-top: 0;">Hello {{ $order->customer->name }},</p>

            @if($order->is_prescribe)
            <p>Your prescription order has been created. Please review the details below.</p>
            @else
            <p>The prescriber has revised your order and prescribed a new treatment. Your updated order is currently
                being processed.</p>
            @endif

            <!-- Order Summary -->
            <div
                style="background-color: #f7f7f7; border-radius: 8px; padding: 20px; margin: 20px 0; border-left: 4px solid #53C0CA;">
                <h3 style="margin-top: 0; color: #53C0CA; font-weight: 600;">Order Summary</h3>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li
                        style="padding: 8px 0; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between;">
                        <span><strong>Order Number:</strong></span>
                        <span>#{{ $order->order_number }}</span>
                    </li>
                    <li
                        style="padding: 8px 0; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between;">
                        <span><strong>Order Date:</strong></span>
                        <span>{{ $order->created_at->format('F j, Y') }}</span>
                    </li>
                    <li style="padding: 8px 0; display: flex; justify-content: space-between;">
                        <span><strong>Order Total:</strong></span>
                        <span>£{{ number_format($order->total, 2) }}</span>
                    </li>
                    <li style="padding: 8px 0; display: flex; justify-content: space-between;">
                        <span><strong>Order Discount:</strong></span>
                        <span>£{{ number_format($order->discount, 2) }}</span>
                    </li>

                    @if($order->relationLoaded('discounts') && $order->discounts)
                    <li style="padding: 8px 0; display: flex; justify-content: space-between;">
                        <span><strong>Discount Code:</strong></span>
                        <span class="badge bg-success">{{ $order->discounts->code }}</span>
                    </li>
                    @endif

                    {{-- Prescription / Amendment Details --}}
                    @if($order->is_prescribe)
                    <li style="padding: 8px 0; display: flex; justify-content: space-between;">
                        <span><strong>Prescription:</strong></span>
                        <span>Yes</span>
                    </li>
                    @endif

                    @if($order->amendment_status === 'amended')
                    @if($order->amendment_reason)
                    <li style="padding: 8px 0; display: flex; justify-content: space-between;">
                        <span><strong>Reason:</strong></span>
                        <span>{{ $order->amendment_reason }}</span>
                    </li>
                    @endif
                    <li style="padding: 8px 0; display: flex; justify-content: space-between;">
                        <span><strong>Original Amount:</strong></span>
                        <span>£{{ number_format($order->original_amount, 2) }}</span>
                    </li>
                    <li style="padding: 8px 0; display: flex; justify-content: space-between;">
                        <span><strong>Amount Difference:</strong></span>
                        <span>
                            @if ($order->amount_difference > 0)
                            £{{ number_format($order->amount_difference, 2) }} (Additional payment required)
                            @elseif ($order->amount_difference < 0) £{{ number_format(abs($order->amount_difference), 2)
                                }} (Automatic refund request generated)
                                @else
                                £0.00 (No difference)
                                @endif
                        </span>
                    </li>

                    @endif
                </ul>
            </div>

            <!-- Order Items -->
            @if($order->items && count($order->items) > 0)
            <h3 style="color: #4a4a4a;">Order Items</h3>
            <table style="width: 100%; border-collapse: collapse; margin: 25px 0;">
                <thead>
                    <tr>
                        <th style="background-color: #53C0CA; color: white; padding: 12px 10px; text-align: left;">
                            Product</th>
                        <th style="background-color: #53C0CA; color: white; padding: 12px 10px; text-align: left;">
                            Quantity</th>
                        <th style="background-color: #53C0CA; color: white; padding: 12px 10px; text-align: left;">Price
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr style="background-color: #f9f9f9;">
                        <td style="padding: 10px; vertical-align: middle;">
                            @if($item->product_image)
                            <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}"
                                style="height: 40px; vertical-align: middle; margin-right: 10px;">
                            @endif
                            {{ $item->product_name }}
                        </td>
                        <td style="padding: 10px;">{{ $item->quantity }}</td>
                        <td style="padding: 10px;">£{{ number_format($item->price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif

            <!-- Doctor Approval Notice -->
            @if($order->doctor)
            <div
                style="background-color: #f7f7f7; padding: 15px; border-radius: 8px; font-style: italic; margin: 20px 0;">
                <p>Your order requires doctor approval. We will notify you once your order has been reviewed.</p>
            </div>
            @endif

            <!-- CTA Button -->
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('customer.orders.show', $order->id) }}"
                    style="display: inline-block; background-color: #53C0CA; color: white; padding: 12px 30px; text-decoration: none; border-radius: 4px; font-weight: 500; letter-spacing: 0.5px;">View
                    Your Order</a>
            </div>

            <p>If you have any questions about your order, our customer service team is here to help!</p>

            <p>Thank you for choosing us,<br>The {{ config('app.name') }} Team</p>
        </div>

        <!-- Footer -->
        <div
            style="background-color: #f7f7f7; padding: 20px; text-align: center; font-size: 0.9em; color: #777; border-top: 1px solid #e0e0e0;">
            <div style="margin: 15px 0;">
                <a href="https://www.facebook.com/people/My-Weightloss-Centre/61575954104429/" target="_blank"
                    style="color: #53C0CA; text-decoration: none; margin: 0 5px;">Facebook</a> &bull;
                <a href="https://www.tiktok.com/@myweightlosscentr" target="_blank"
                    style="color: #53C0CA; text-decoration: none; margin: 0 5px;">Tiktok</a> &bull;
                <a href="https://www.instagram.com/myweightlosscentre.co.uk/" target="_blank"
                    style="color: #53C0CA; text-decoration: none; margin: 0 5px;">Instagram</a>
            </div>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p><small>If you have questions about your order, please contact our customer service team.</small></p>
        </div>
    </div>
</body>

</html>
