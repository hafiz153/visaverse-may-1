<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome to VisaVerse!</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }
        .email-container {
            background: #fff;
            max-width: 600px;
            margin: 40px auto;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            padding: 32px 24px;
        }
        .header {
            text-align: center;
            padding-bottom: 16px;
        }
        .header img {
            max-width: 120px;
            margin-bottom: 12px;
        }
        .title {
            font-size: 28px;
            color: #1a202c;
            margin-bottom: 8px;
        }
        .content {
            font-size: 16px;
            color: #444;
            line-height: 1.7;
            margin-bottom: 24px;
        }
        .cta-btn {
            display: inline-block;
            background: #2563eb;
            color: #fff !important;
            padding: 12px 32px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 16px;
        }
        .footer {
            margin-top: 32px;
            font-size: 13px;
            color: #888;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="email-container">
        {{-- <div class="header">
            <img src="{{ asset('logo.png') }}" alt="VisaVerse Logo">
            <div class="title">Welcome to VisaVerse!</div>
        </div> --}}
        <div class="content">
            @if(isset($user) && !empty($user->name))
                Hi {{ $user->name }},
            @else
                Hi there,
            @endif
            <br><br>
            Thank you for registering with <strong>VisaVerse</strong>! We're excited to have you join our community.<br><br>
            You can now log in to your account and start exploring our services designed to make your visa journey easier.<br><br>
            <a href="{{ route('auth.loginpage') }}" class="cta-btn">Login to Your Account</a>
            <br><br>
            If you have any questions or need assistance, feel free to reply to this email or contact our support team.<br><br>
            Welcome aboard!<br>
            <strong>The VisaVerse Team</strong>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} VisaVerse. All rights reserved.
        </div>
    </div>
</body>
</html>
