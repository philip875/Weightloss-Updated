<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Treatment Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 700px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .email-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #53C0CA, #45A9B6);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
        }
        .patient-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #53C0CA;
            margin: 20px 0;
        }
        .patient-info p {
            margin: 8px 0;
        }
        .patient-info strong {
            color: #53C0CA;
        }
        .order-details {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .order-details h3 {
            color: #53C0CA;
            margin-top: 0;
            font-size: 18px;
            border-bottom: 2px solid #53C0CA;
            padding-bottom: 10px;
        }
        .product-item {
            padding: 15px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .product-item:last-child {
            border-bottom: none;
        }
        .product-title {
            font-weight: 600;
            color: #003366;
            font-size: 16px;
        }
        .product-details {
            margin-left: 20px;
            color: #666;
            font-size: 14px;
        }
        .signature {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        .signature p {
            margin: 5px 0;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            color: #666;
            font-size: 13px;
            border-top: 1px solid #e9ecef;
        }
        .footer p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Patient Treatment Notification</h1>
        </div>

        <div class="content">
            <div class="greeting">
                <p>Dear Practice Manager,</p>
            </div>

            <p>I hope this letter finds you well.</p>

            <div class="patient-info">
                <p><strong>Patient Name:</strong> {{ $order->customer->name ?? 'N/A' }}</p>
                <p><strong>Date of Birth:</strong>
                    @if(isset($order->customer->date_of_birth) && $order->customer->date_of_birth)
                        {{ \Carbon\Carbon::parse($order->customer->date_of_birth)->format('d/m/Y') }}
                    @elseif(isset($order->customer->profile->date_of_birth) && $order->customer->profile->date_of_birth)
                        {{ \Carbon\Carbon::parse($order->customer->profile->date_of_birth)->format('d/m/Y') }}
                    @else
                        N/A
                    @endif
                </p>
                @if(isset($order->shippingDetails))
                    <p><strong>Address:</strong>
                        {{ collect([
                            $order->shippingDetails->address_line2 ?? null,
                            $order->shippingDetails->address_line1 ?? null,
                            $order->shippingDetails->postal_code ?? null,
                            $order->shippingDetails->state ?? null,
                            $order->shippingDetails->city ?? null,
                        ])->filter()->implode(', ') }}
                    </p>
                @endif
            </div>

            <p>I recently had a private consultation with this patient and have deemed the following medication clinically appropriate for the management of their symptoms.</p>

            <div class="order-details">
                <h3>Prescribed Medication</h3>
                <p><strong>Order Date:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}</p>

                @foreach($order->items as $index => $item)
                    <div class="product-item">
                        <div class="product-title">{{ $index + 1 }}. {{ $item->product->title ?? $item->product_name }}</div>
                        <div class="product-details">
                            @if(!empty($item->quantity))
                                <p><strong>Quantity:</strong> {{ $item->quantity }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <p>This patient has consented for us to share this information with you as their regular GP and we are taking this opportunity to do so in the interest of transparency and providing the best possible ongoing care.</p>

            <p>Please update your medical records accordingly. If there are any clinical reasons why this medication should not be issued or if you have any suggestions for clinical amendments, please let us know at your earliest convenience.</p>

            <div class="signature">
                <p>Kind Regards,</p>
                <p><strong>Mr. Ali Awwad</strong></p>
                <p>Superintendent Pharmacist</p>
                <p>GPhC: 2084469</p>
                <br>
                <p><strong>United Healthcare 4u</strong></p>
                <p>28 Maisie's Way, The Village</p>
                <p>South Normanton, Derbyshire</p>
                <p>DE55 2DS</p>
            </div>
        </div>

        <div class="footer">
            <p><strong>My Weight Loss Centre</strong></p>
            <p>This is an automated notification from My Weight Loss Centre</p>
            <p>For any queries, please contact our clinical team</p>
        </div>
    </div>
</body>
</html>

