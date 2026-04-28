<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Message from Your Prescriber</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, sans-serif; background-color:#f8f9fa; color:#333; line-height:1.6;">

    <div style="max-width:600px; margin:0 auto; background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.1);">

        <!-- Header -->
        <div style="background:linear-gradient(135deg, #53C0CA 0%, #4ba8b1 100%); color:white; padding:30px 20px; text-align:center;">
            <h1 style="margin:0; font-size:22px; font-weight:600;">💬 New Message</h1>
            <p style="margin:5px 0 0; font-size:14px; opacity:0.9;">From your prescriber {{ $doctor->name }}</p>
        </div>

        <!-- Content -->
        <div style="padding:30px 25px;">
            <div style="font-size:16px; margin-bottom:15px;">
                Hello <strong>{{ $user->name }}</strong>,
            </div>

            <p style="margin:0 0 15px; font-size:14px;">
                You have received a new message from your prescriber <strong>{{ $doctor->name }}</strong>.
            </p>

            <!-- Message Preview -->
            <div style="background:#f9f9f9; border-left:4px solid #53C0CA; padding:15px; border-radius:6px; font-size:14px; margin:20px 0;">
                {!! nl2br(e($messageContent)) !!}
                <br>
            </div>

            <!-- CTA -->
            <div style="text-align:center; margin:30px 0;">
                <a href="{{ $loginUrl }}" style="display:inline-block; background:linear-gradient(135deg, #53C0CA 0%, #4ba8b1 100%); color:white; text-decoration:none; padding:12px 25px; border-radius:6px; font-weight:600; font-size:14px;">
                    💬 Login to Reply
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div style="background-color:#f8f9fa; padding:20px; text-align:center; border-top:1px solid #e9ecef; font-size:12px; color:#666;">
            <p style="margin:0 0 10px;">
                This message was sent through your secure patient portal.<br>
                Please log in to reply and continue the conversation.
            </p>
            <p style="margin:0; color:#53C0CA; font-weight:600; font-size:14px;">
                My Weight Loss Centre
            </p>
        </div>

    </div>
</body>
</html>
