<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter Subscription Confirmation</title>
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
            background-color: #003366;
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #ffffff;
            padding: 30px;
            border: 1px solid #e5e5e5;
            border-radius: 0 0 5px 5px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .button {
            display: inline-block;
            padding: 12px 25px;
            background-color: #0066cc;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">VisaVerse</div>
        <h1>Welcome to Our Newsletter!</h1>
    </div>
    
    <div class="content">
        <p>Dear Subscriber,</p>
        
        <p>Thank you for subscribing to the VisaVerse newsletter! We're excited to confirm that your email address <strong>{{ $email }}</strong> has been successfully added to our mailing list.</p>
        
        <p>As a subscriber, you'll receive:</p>
        <ul>
            <li>Latest updates on visa regulations</li>
            <li>Travel tips and guidelines</li>
            <li>Immigration news and insights</li>
            <li>Exclusive offers and resources</li>
        </ul>

        <p>Stay tuned for our upcoming newsletters packed with valuable information!</p>
        
        
        <p><small>If you didn't subscribe to our newsletter, please disregard this email or contact our support team.</small></p>
    </div>

    <div class="footer">
        <p>Best regards,<br>The VisaVerse Team</p>
        <p>&copy; {{ date('Y') }} VisaVerse. All rights reserved.</p>
    </div>
</body>
</html>