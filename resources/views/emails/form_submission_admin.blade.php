<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Form Submission - VisaVerse</title>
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
        <div class="header">
            <div class="title">New Form Submission</div>
        </div>
        <div class="content">
            Hello Admin,<br><br>
            @if(isset($user) && !empty($user->name))
                <strong>{{ $user->name }}</strong>
            @else
                A user
            @endif
            has submitted a form on <strong>VisaVerse</strong>.<br><br>

            <strong>Form Name:</strong>
            @if(isset($service) && !empty($service->name))
                {{ $service->parent->name }}
            @else
                (No service info)
            @endif
            <br><br>

            <strong>RCIC Name(s):</strong>
            @if(isset($rcic) && !empty($rcic->name))
                {{ $rcic->name }}
            @else
                (No RCIC assigned)
            @endif
            <br><br>

            <br>
            <strong>VisaVerse System</strong>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} VisaVerse. All rights reserved.
        </div>
    </div>
</body>
</html>
