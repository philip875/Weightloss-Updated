<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reminder: Unread Message from Your Prescriber</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Arial', sans-serif; background-color: #f8f9fa; color: #333; line-height: 1.6;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">

        <!-- Header -->
        <div style="background: linear-gradient(135deg, #53C0CA 0%, #4ba8b1 100%); color: white; padding: 30px 20px; text-align: center; position: relative;">
            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('data:image/svg+xml,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; viewBox=&quot;0 0 100 100&quot;><circle cx=&quot;20&quot; cy=&quot;20&quot; r=&quot;2&quot; fill=&quot;rgba(255,255,255,0.1)&quot;/><circle cx=&quot;80&quot; cy=&quot;40&quot; r=&quot;3&quot; fill=&quot;rgba(255,255,255,0.1)&quot;/><circle cx=&quot;40&quot; cy=&quot;80&quot; r=&quot;2&quot; fill=&quot;rgba(255,255,255,0.1)&quot;/></svg>');"></div>

            <div style="position: relative; z-index: 1;">
                <div style="width: 60px; height: 60px; background-color: rgba(255, 255, 255, 0.2); border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                               <img src="{{ asset('assets/images/avatars/weightloss-loss-logo.png') }}" alt="{{ config('app.name') }}" style="max-height: 50px; margin-bottom: 10px;">
                </div>
                <h1 style="margin: 0; font-size: 24px; font-weight: 600;">Message Reminder</h1>
                <p style="margin: 5px 0 0; opacity: 0.9; font-size: 16px;">You have an unread message waiting</p>
            </div>
        </div>

        <!-- Content -->
        <div style="padding: 40px 30px;">
            <div style="font-size: 18px; color: #333; margin-bottom: 20px;">
                Hello <strong>{{ $user->name }}</strong>,
            </div>

            <p style="font-size: 16px; color: #666; margin-bottom: 25px;">
                You received a message from your prescriber <strong>{{ $intervalText }}</strong> ago, but haven't responded yet. Your prescriber may be waiting for your reply.
            </p>

            <!-- Doctor Info -->
            <div style="background-color: #f8f9fa; border-left: 4px solid #53C0CA; padding: 20px; border-radius: 8px; margin-bottom: 25px;">
                <div style="color: #53C0CA; font-weight: 600; font-size: 18px; margin: 0 0 5px; display: flex; align-items: center;">
                    <span style="margin-right: 8px; font-size: 20px;">👨‍⚕️</span>
                    {{ $chatMessage->chat->doctor->name ?? 'Your Prescriber' }}
                </div>
                <div style="color: #333; font-size: 14px; margin-bottom: 8px;">
                    <strong>Sent:</strong> {{ $chatMessage->created_at->format('M j, Y \a\t g:i A') }}
                </div>
            </div>

            <!-- Message Content -->
            <div style="background-color: #ffffff; border: 2px solid #e9ecef; border-radius: 12px; padding: 20px; margin: 20px 0; font-size: 16px; color: #333; position: relative;">
                <div style="position: absolute; top: -8px; left: 20px; width: 0; height: 0; border-left: 8px solid transparent; border-right: 8px solid transparent; border-bottom: 8px solid #e9ecef;"></div>
                <div style="position: absolute; top: -6px; left: 20px; width: 0; height: 0; border-left: 8px solid transparent; border-right: 8px solid transparent; border-bottom: 8px solid #ffffff;"></div>
                {{ Str::limit($chatMessage->message, 200) }}
            </div>

            <!-- Divider -->
            <div style="height: 1px; background: linear-gradient(to right, transparent, #e9ecef, transparent); margin: 30px 0;"></div>

            <!-- CTA Section -->
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $loginUrl }}" style="display: inline-block; background: linear-gradient(135deg, #53C0CA 0%, #4ba8b1 100%); color: white; text-decoration: none; padding: 15px 30px; border-radius: 8px; font-weight: 600; font-size: 16px; box-shadow: 0 4px 15px rgba(83, 192, 202, 0.3);">
                    💬 Reply to Message
                </a>
            </div>

            <div style="background-color: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; padding: 15px; margin: 20px 0; text-align: center;">
                <p style="margin: 0; color: #856404; font-size: 14px;">
                    <strong>Why is this important?</strong><br>
                    Your prescriber sent this message because they care about your health journey.
                    Timely communication helps ensure you receive the best possible care and support.
                </p>
            </div>

            <div style="background-color: #e9ecef; color: #666; font-size: 12px; padding: 8px 12px; border-radius: 20px; display: inline-block; margin-top: 15px;">
                📅 Reminder sent on {{ now()->format('M d, Y \a\t h:i A') }}
            </div>
        </div>
    </div>

    <!-- Mobile Responsive Styles -->
    <style>
        @media (max-width: 600px) {
            .email-container {
                margin: 0 10px !important;
            }

            .content {
                padding: 20px 15px !important;
            }

            .header {
                padding: 20px 15px !important;
            }

            .header h1 {
                font-size: 20px !important;
            }

            .message-content {
                padding: 15px !important;
            }

            .cta-button {
                padding: 12px 25px !important;
                font-size: 14px !important;
            }
        }
    </style>
</body>
</html>
