<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Comment Notification</title>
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
            padding: 20px;
            border: 1px solid #dddddd;
            border-radius: 0 0 5px 5px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            padding: 20px;
            font-size: 12px;
            color: #666666;
        }
        .comment-box {
            background-color: #f5f5f5;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin: 0;">New Comment Notification</h1>
    </div>
    
    <div class="content">
        <p>Dear {{ $mailData['user']->name }},</p>
        
        <p>We hope this email finds you well. We wanted to inform you that a new comment has been added to your form in the Visa Verse system.</p>
        
        <div class="comment-box">
            <p><strong>Comment Details:</strong></p>
            <p><strong>From:</strong> {{ $mailData['comment']['user_name'] }}</p>
            <p><strong>Comment:</strong> {{ $mailData['comment']['comment'] }}</p>
            <p><strong>Date:</strong> {{ $mailData['comment']['created_at'] }}</p>
            <p><strong>RCIC:</strong> {{ $mailData['rcic']->name ?? 'N/A' }}</p>
        </div>
        
        <p>If you have any questions or concerns regarding this comment, please don't hesitate to contact our support team at <a href="mailto:support@visaverse.ca">support@visaverse.ca</a>.</p>
        
        <p>Thank you for using Visa Verse.</p>
        
        <p>Best regards,<br>
        The Visa Verse Team</p>
    </div>
    
    <div class="footer">
        <p>This is an automated message from Visa Verse. Please do not reply to this email.</p>
        <p>&copy; {{ date('Y') }} Visa Verse. All rights reserved.</p>
    </div>
</body>
</html>