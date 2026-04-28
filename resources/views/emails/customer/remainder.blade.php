<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Reminder</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }

        .email-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }

        .reminder-badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .urgency-low {
            background-color: #e3f2fd;
            color: #1976d2;
        }

        .urgency-medium {
            background-color: #fff3e0;
            color: #f57c00;
        }

        .urgency-high {
            background-color: #ffebee;
            color: #c62828;
        }

        .order-info {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #007bff;
        }

        .progress-container {
            background-color: #e9ecef;
            border-radius: 10px;
            height: 20px;
            margin: 15px 0;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            transition: width 0.3s ease;
            border-radius: 10px;
        }

        .progress-low {
            background-color: #28a745;
        }

        .progress-medium {
            background-color: #ffc107;
        }

        .progress-high {
            background-color: #dc3545;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            margin: 10px 5px;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .btn-urgent {
            background-color: #dc3545;
        }

        .btn-urgent:hover {
            background-color: #c82333;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }

        .countdown-info {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }

        .time-remaining {
            font-size: 18px;
            font-weight: bold;
            color: #856404;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="header">
            <div class="logo">{{ config('app.name') }}</div>
            <h1>{{ $reminderType }}</h1>
            <span class="reminder-badge urgency-{{ $urgencyLevel }}">
                {{ $percentage }}% Time Elapsed
            </span>
        </div>

        <div class="content">
            <p>Dear {{ $order->customer->name }},</p>

            @if ($percentage == 100)
                <p><strong>This is your final reminder</strong> regarding your order. The reminder period set by your
                    doctor has now completed.</p>
            @elseif($percentage >= 75)
                <p><strong>Urgent reminder:</strong> {{ $percentage }}% of the time set by your doctor has elapsed.
                    Please take note of your order status.</p>
            @else
                <p>This is a reminder about your order. {{ $percentage }}% of the time set by your doctor has elapsed.
                </p>
            @endif

            <div class="order-info">
                <h3>📋 Order Details:</h3>
                <p><strong>Order Number:</strong> #{{ $order->order_number }}</p>
                <p><strong>Order Date:</strong> {{ $order->created_at->format('F d, Y') }}</p>
                <p><strong>Total Amount:</strong> £{{ number_format($order->total, 2) }}</p>
                <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                @if ($order->doctor)
                    <p><strong>Doctor:</strong> {{ $order->doctor->name }}</p>
                @endif
            </div>

            <!-- Progress Bar -->
            <div class="progress-container">
                <div class="progress-bar progress-{{ $urgencyLevel }}" style="width: {{ $percentage }}%"></div>
            </div>
            <p style="text-align: center; margin-top: 5px;">
                <strong>{{ $percentage }}% of reminder period completed</strong>
            </p>

            @if ($percentage < 100)
                @php
                    $remainingTime = $reminder->getRemainingTime();
                @endphp
                @if ($remainingTime)
                    <div class="countdown-info">
                        <p><strong>⏰ Time Remaining:</strong></p>
                        <div class="time-remaining">
                            {{ $remainingTime->days }} days, {{ $remainingTime->h }} hours,
                            {{ $remainingTime->i }} minutes
                        </div>
                    </div>
                @endif
            @endif


            <div style="text-align: center; margin: 30px 0;">
                @if ($percentage >= 75)
                    <a href="{{ url('/orders/' . $order->id . '/view') }}" class="btn btn-urgent">View Order
                        Details</a>
                @else
                    <a href="{{ url('/orders/' . $order->id . '/view') }}" class="btn">View Order Details</a>
                @endif

                @if ($order->doctor)
                    <a href="{{ url('/customer-chat?user=' . $order->doctor->id . '&order_id=' . $order->id) }}"
                        class="btn">Contact Your Doctor</a>
                @endif
            </div>

            @if ($percentage == 100)
                <div
                    style="background-color: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; padding: 15px; margin: 20px 0;">
                    <p><strong> Final Notice:</strong> This was your final reminder. If you have any questions about
                        your order or need assistance, please contact your doctor or our support team immediately.</p>
                </div>
            @else
                <p>If you have any questions about your order or need assistance, please don't hesitate to contact us.
                </p>
            @endif

            <!-- Next Reminder Info -->
            @if ($percentage < 100)
                @php
                    $nextPercentage = null;
                    if ($percentage < 25) {
                        $nextPercentage = 25;
                    } elseif ($percentage < 50) {
                        $nextPercentage = 50;
                    } elseif ($percentage < 75) {
                        $nextPercentage = 75;
                    } elseif ($percentage < 100) {
                        $nextPercentage = 100;
                    }
                @endphp

                @if ($nextPercentage)
                    <div
                        style="background-color: #e7f3ff; border: 1px solid #b3d9ff; border-radius: 5px; padding: 15px; margin: 20px 0;">
                        <p style="margin: 0;"><strong>📧 Next Reminder:</strong> You will receive your next email when
                            {{ $nextPercentage }}% of the time has elapsed.</p>
                    </div>
                @endif
            @endif

            <p>Best regards,<br>
                <strong>{{ config('app.name') }} Team</strong>
            </p>
        </div>

        <div class="footer">
            <p>This is an automated reminder email about your order.</p>
            <p>You received this email because your doctor set a reminder for your order.</p>
            <p>If you no longer wish to receive these reminders, please contact your doctor.</p>
        </div>
    </div>
</body>

</html>
