<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Health Review</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #53C0CA, #45A9B6);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
        }
        .message {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #53C0CA;
        }
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #53C0CA, #45A9B6);
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 6px;
            font-weight: bold;
            margin: 20px 0;
        }
        .cta-button:hover {
            background: linear-gradient(135deg, #45A9B6, #3a9ca5);
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 14px;
        }
        .icon {
            font-size: 48px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="icon">📋</div>
        <h1>Monthly Health Review</h1>
    </div>
    
    <div class="content">
        <div class="greeting">
            Hello {{ $user->name }},
        </div>
        
        <div class="message">
            <p><strong>It's time for your monthly health review!</strong></p>
            
            <p>As part of your ongoing weight loss journey with My Weight Loss Centre, we'd like to check in on your progress and ensure your treatment is working effectively for you.</p>
            
            <p>Your monthly review helps us:</p>
            <ul>
                <li>Monitor your health and wellbeing</li>
                <li>Track your progress towards your goals</li>
                <li>Adjust your treatment if needed</li>
                <li>Ensure the medication is suitable for you</li>
            </ul>
            
            <p>Please take a few minutes to complete your health review questionnaire. It only takes about 5-10 minutes.</p>
        </div>
        
        <div style="text-align: center;">
            <a href="{{ $reviewUrl }}" class="cta-button">
                Complete Your Monthly Review
            </a>
        </div>
        
        <div class="message" style="background: #fff3cd; border-left-color: #ffc107;">
            <p><strong>⚠️ Important:</strong></p>
            <p>Regular health reviews are an essential part of your treatment. Please complete this review within the next 7 days to ensure continuity of care.</p>
        </div>
        
        <p>If you have any questions or concerns, please don't hesitate to contact us.</p>
        
        <p>Thank you for choosing My Weight Loss Centre!</p>
        
        <p>Best regards,<br>
        <strong>My Weight Loss Centre Team</strong></p>
    </div>
    
    <div class="footer">
        <p>This is an automated notification from My Weight Loss Centre.</p>
        <p>If you have questions, please contact us at support@myweightlosscentre.com</p>
    </div>
</body>
</html>

