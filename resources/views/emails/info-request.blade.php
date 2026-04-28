<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Information required</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.5; max-width: 600px; margin: 0 auto; padding: 24px;">
    <h2 style="color: #0f172a; margin-top: 0;">Your prescriber needs more information</h2>

    <p>Hello,</p>

    <p>
        Dr. {{ e($doctor->name ?? 'Your prescriber') }} has reviewed your order
        @if(!empty($order->order_number))
            (<strong>{{ e($order->order_number) }}</strong>)
        @endif
        and needs some additional information from you before it can be approved.
    </p>

    <div style="background: #f9fafb; border-left: 4px solid #2563eb; padding: 16px; margin: 20px 0; border-radius: 4px;">
        <strong>Question from your prescriber:</strong>
        <p style="margin: 8px 0 0 0; white-space: pre-wrap;">{{ e($question) }}</p>
    </div>

    <p>
        Please sign in to your account and reply from your secure chat so your prescriber can
        continue reviewing your order.
    </p>

    <p style="margin: 28px 0;">
        <a href="{{ $portalUrl }}"
           style="background: #2563eb; color: #ffffff; padding: 12px 20px; border-radius: 6px; text-decoration: none; font-weight: 600;">
            Reply in the portal
        </a>
    </p>

    <p style="color: #6b7280; font-size: 13px;">
        For your security, please do not reply with medical details by email. Use the secure portal chat instead.
    </p>
</body>
</html>
