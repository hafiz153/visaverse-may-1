<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Meeting Link</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #003366;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #ffffff;
            padding: 30px;
            border: 1px solid #dddddd;
            border-radius: 0 0 5px 5px;
        }
        .meeting-link {
            background-color: #f8f9fa;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            text-align: center;
        }
        .meeting-link a {
            color: #0066cc;
            text-decoration: none;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dddddd;
            color: #666666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Meeting Link for Your Consultation</h1>
    </div>
    
    <div class="content">
        <p>Dear {{ $purchase->submissions->user->name }},</p>
        
        <p>We're pleased to inform you that your meeting link for the service "<strong>{{ $purchase->servicess->parent ? $purchase->servicess->parent->name : $purchase->servicess->name }}</strong>" has been successfully set up.</p>
        
        <div class="meeting-link">
            <p>Please click the button below to join your meeting:</p>
            <a href="{{ $purchase->meeting_link }}" style="display: inline-block; background-color: #003366; color: white; padding: 12px 25px; border-radius: 5px; text-decoration: none; margin: 10px 0;">
                Join Meeting
            </a>
            <p style="font-size: 12px; color: #666;">Or copy this link: {{ $purchase->meeting_link }}</p>
        </div>
        
        <p>If you experience any technical difficulties or have questions, please don't hesitate to contact our support team.</p>
        
        <div class="footer">
            <p>Best regards,<br>
            <strong>Visa Verse Team</strong></p>
            
            <p style="font-size: 12px; color: #999;">
                This is an automated message. Please do not reply directly to this email.
            </p>
        </div>
    </div>
</body>
</html>
