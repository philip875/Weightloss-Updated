<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quarterly Health Review</title>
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
            background: linear-gradient(135deg, #28a745, #20c997);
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
            border-left: 4px solid #28a745;
        }
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 6px;
            font-weight: bold;
            margin: 20px 0;
        }
        .cta-button:hover {
            background: linear-gradient(135deg, #20c997, #17a589);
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
        .milestone {
            background: linear-gradient(135deg, #fff3cd, #ffe5a1);
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #ffc107;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="icon">🎯</div>
        <h1>Quarterly Health Review</h1>
    </div>
    
    <div class="content">
        <div class="greeting">
            Hello {{ $user->name }},
        </div>
        
        <div class="milestone">
            <p style="margin: 0; font-size: 18px;"><strong>🎉 Congratulations on reaching your 3-month milestone!</strong></p>
        </div>
        
        <div class="message">
            <p><strong>It's time for your comprehensive quarterly health review!</strong></p>
            
            <p>Three months into your weight loss journey is an important milestone. This comprehensive review helps us:</p>
            
            <ul>
                <li><strong>Assess your overall progress</strong> - Review how far you've come</li>
                <li><strong>Evaluate treatment effectiveness</strong> - Ensure your medication is working optimally</li>
                <li><strong>Monitor health changes</strong> - Check for any new conditions or concerns</li>
                <li><strong>Adjust your care plan</strong> - Make any necessary modifications</li>
                <li><strong>Set new goals</strong> - Plan for the next quarter</li>
            </ul>
            
            <p>This detailed review is more comprehensive than your monthly check-ins and helps us provide you with the best possible care.</p>
        </div>
        
        <div style="text-align: center;">
            <a href="{{ $reviewUrl }}" class="cta-button">
                Complete Your Quarterly Review
            </a>
        </div>
        
        <div class="message" style="background: #d1ecf1; border-left-color: #0c5460;">
            <p><strong>💡 What to Expect:</strong></p>
            <p>Your quarterly review includes:</p>
            <ul>
                <li>Updated health questionnaire</li>
                <li>Progress assessment</li>
                <li>Medication effectiveness evaluation</li>
                <li>Weight and lifestyle review</li>
            </ul>
            <p>Allow approximately 10-15 minutes to complete.</p>
        </div>
        
        <div class="message" style="background: #fff3cd; border-left-color: #ffc107;">
            <p><strong>⚠️ Important:</strong></p>
            <p>Quarterly reviews are a critical part of your ongoing care. Please complete this review within the next 7 days to maintain continuity of your treatment plan.</p>
        </div>
        
        <p>We're here to support you every step of the way. If you have any questions or concerns, please don't hesitate to reach out.</p>
        
        <p>Thank you for trusting us with your health journey!</p>
        
        <p>Best regards,<br>
        <strong>My Weight Loss Centre Team</strong></p>
    </div>
    
    <div class="footer">
        <p>This is an automated notification from My Weight Loss Centre.</p>
        <p>If you have questions, please contact us at support@myweightlosscentre.com</p>
    </div>
</body>
</html>

