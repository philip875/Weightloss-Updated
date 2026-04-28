<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Message from Patient</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header {
            background: linear-gradient(135deg, #53C0CA 0%, #4ba8b1 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            position: relative;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="3" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="80" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .logo {
            width: 60px;
            height: 60px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .header p {
            margin: 5px 0 0;
            opacity: 0.9;
            font-size: 16px;
        }

        .content {
            padding: 40px 30px;
        }

        .greeting {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }

        .patient-info {
            background-color: #f8f9fa;
            border-left: 4px solid #53C0CA;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .patient-name {
            color: #53C0CA;
            font-weight: 600;
            font-size: 18px;
            margin: 0 0 5px;
            display: flex;
            align-items: center;
        }

        .patient-name::before {
            content: "👤";
            margin-right: 8px;
            font-size: 20px;
        }

        .message-label {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }

        .message-content {
            background-color: #ffffff;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            font-size: 16px;
            color: #333;
            position: relative;
            word-wrap: break-word;
            line-height: 1.5;
        }

        .message-content::before {
            content: '';
            position: absolute;
            top: -8px;
            left: 20px;
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-bottom: 8px solid #e9ecef;
        }

        .message-content::after {
            content: '';
            position: absolute;
            top: -6px;
            left: 20px;
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-bottom: 8px solid #ffffff;
        }

        .cta-section {
            text-align: center;
            margin: 30px 0;
        }

        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #53C0CA 0%, #4ba8b1 100%);
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            transition: transform 0.2s ease;
            box-shadow: 0 4px 15px rgba(83, 192, 202, 0.3);
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(83, 192, 202, 0.4);
        }

        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, #e9ecef, transparent);
            margin: 30px 0;
        }

        .footer {
            background-color: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }

        .footer-text {
            color: #666;
            font-size: 14px;
            margin: 0 0 15px;
        }

        .company-name {
            color: #53C0CA;
            font-weight: 600;
            font-size: 16px;
            margin: 0;
        }

        .timestamp {
            background-color: #e9ecef;
            color: #666;
            font-size: 12px;
            padding: 8px 12px;
            border-radius: 20px;
            display: inline-block;
            margin-top: 15px;
        }

        /* Debug styling - can be removed in production */
        .debug-info {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 4px;
            padding: 10px;
            margin: 10px 0;
            font-size: 12px;
            color: #856404;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            .content {
                padding: 20px 15px;
            }

            .header {
                padding: 20px 15px;
            }

            .header h1 {
                font-size: 20px;
            }

            .message-content {
                padding: 15px;
            }

            .cta-button {
                padding: 12px 25px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="logo">📩</div>
                <h1>New  Message From {{ $user->name}}</h1>
            </div>
        </div>

        <!-- Content -->
        <div class="content">

            <div class="greeting">
                Hello <strong>Dr. {{ $doctor->name ?? 'Unknown prescriber' }}</strong>,
            </div>


            <div class="message-content">
                @if(isset($messageContent) && !empty($messageContent))
                    {!! nl2br(e($messageContent)) !!}
                @else
                    <em>No message content available</em>
                @endif
            </div>

            <div class="divider"></div>

            <div class="cta-section">
                @if(isset($chatUrl))
                    <a href="{{ $chatUrl }}" class="cta-button">
                        💬 Reply to Patient
                    </a>
                @else
                    <a href="{{ config('app.url') }}/doctor/dashboard/chat?user_id={{ $user->id ?? '' }}" class="cta-button">
                        💬 Reply to Patient
                    </a>
                @endif
            </div>

            <div class="timestamp">
                📅 Received on {{ $currentDate ?? now()->format('M d, Y \a\t h:i A') }}
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p class="footer-text">
                This message was sent through the secure patient portal.
                Please log in to your prescriber dashboard to view the full conversation and reply.
            </p>
            <p class="company-name">My Weight Loss Centre</p>
            <p class="footer-text" style="margin-top: 15px; font-size: 12px; color: #999;">
                📧 If you have trouble clicking the button above, copy and paste this link into your browser:<br>
                @if(isset($chatUrl))
                    <span style="color: #53C0CA;">{{ $chatUrl }}</span>
                @else
                    <span style="color: #53C0CA;">{{ config('app.url') }}/doctor/dashboard/chat?user_id={{ $user->id ?? '' }}</span>
                @endif
            </p>
        </div>
    </div>
</body>
</html>
