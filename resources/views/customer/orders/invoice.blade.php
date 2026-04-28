<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $invoice_no }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
        }
        .invoice-box {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .company-details {
            text-align: right;
        }
        .invoice-body {
            margin-bottom: 30px;
        }
        .address-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .address-box {
            width: 45%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .text-right {
            text-align: right;
        }
        .total-section {
            margin-top: 30px;
            text-align: right;
        }
        .thank-you {
            margin-top: 50px;
            text-align: center;
            color: #777;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="invoice-header">
            <div>
                <h2>INVOICE</h2>
                <p>Invoice #: {{ $invoice_no }}</p>
                <p>Date: {{ $date }}</p>
                <p>Order #: {{ $order->id }}</p>
            </div>
            <div class="company-details">
                <h3>myweightlosscentre</h3>
                <p>28 Maisie’s Way</p>
                <p>The Village, South Normanton, Derbyshire, DE55 2DS, United Kingdom</p>
                <p>Phone: 0162 3572757</p>
                <p>Email: info@myweightlosscentre.com</p>
            </div>
        </div>

        <div class="invoice-body">
            <div class="address-details">
                <div class="address-box">
                    <h4>Billed To:</h4>
                    <p>{{ $order->customer->name }}</p>
                    <p>{{ $order->customer->email }}</p>
                    <p>{{ $order->billing_address ?? $order->shipping_address ?? 'N/A' }}</p>
                    <p>{{ $order->billing_city ?? $order->shipping_city ?? '' }}{{ $order->billing_city ? ',' : '' }} {{ $order->billing_state ?? $order->shipping_state ?? '' }} {{ $order->billing_zip ?? $order->shipping_zip ?? '' }}</p>
                    <p>{{ $order->billing_country ?? $order->shipping_country ?? '' }}</p>
                </div>
                <div class="address-box">
                    <h4>Shipped To:</h4>
                    <p>{{ $order->shipping_name ?? $order->customer->name }}</p>
                    <p>{{ $order->shipping_address ?? 'N/A' }}</p>
                    <p>{{ $order->shipping_city ?? '' }}{{ $order->shipping_city ? ',' : '' }} {{ $order->shipping_state ?? '' }} {{ $order->shipping_zip ?? '' }}</p>
                    <p>{{ $order->shipping_country ?? '' }}</p>
                    <p>Phone: {{ $order->shipping_phone ?? 'N/A' }}</p>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items ?? [] as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>
                            @if($item->options)
                                @foreach(json_decode($item->options) as $key => $value)
                                    {{ ucfirst($key) }}: {{ $value }}<br>
                                @endforeach
                            @endif
                        </td>
                        <td>${{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="text-right">${{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total-section">
                <p><strong>Subtotal:</strong> ${{ number_format($order->subtotal ?? 0, 2) }}</p>
                <p><strong>Shipping:</strong> ${{ number_format($order->shipping_cost ?? 0, 2) }}</p>
                @if(($order->discount ?? 0) > 0)
                <p><strong>Discount:</strong> -${{ number_format($order->discount, 2) }}</p>
                @endif
                <p><strong>Tax:</strong> ${{ number_format($order->tax ?? 0, 2) }}</p>
                <h3>Total: ${{ number_format($order->total ?? 0, 2) }}</h3>
            </div>
        </div>

        <div class="thank-you">
            <h3>Thank You For Your Business!</h3>
            <p>If you have any questions about this invoice, please contact us.</p>
        </div>

        <div class="footer">
            <p>This invoice was generated on {{ now()->format('M d, Y h:i A') }}</p>
        </div>
    </div>
 
</body>
</html>