<!DOCTYPE html>
<html>
<head>
    <title>Password Reset OTP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body style="font-family: 'Poppins', sans-serif; background: #f8fafc; margin: 0; padding: 40px;">
    <div style="background: #ffffff; padding: 40px; border-radius: 16px; max-width: 600px; margin: auto; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
        {{-- <div style="text-align: center; margin-bottom: 30px;">
            <img src="https://your-logo-url.com/logo.png" alt="Logo" style="max-width: 150px;">
        </div> --}}
        
        <h2 style="color: #1a202c; font-size: 24px; margin-bottom: 20px; font-weight: 600;">Hello {{ $name }}! 👋</h2>
        
        <p style="color: #4a5568; font-size: 16px; line-height: 1.6; margin-bottom: 25px;">
            We received a request to reset your password. To proceed with the password reset, please use the OTP below:
        </p>
        
        <div style="background: #edf2f7; padding: 20px; border-radius: 12px; text-align: center; margin: 30px 0;">
            <h1 style="color: #2d3748; font-size: 36px; letter-spacing: 8px; margin: 0;">{{ $otp }}</h1>
        </div>
        
        <div style="background: #fff5f5; border-left: 4px solid #fc8181; padding: 15px; margin: 20px 0; border-radius: 4px;">
            <p style="color: #c53030; font-size: 14px; margin: 0;">
                ⚠️ This OTP will expire in 5 minutes. For security reasons, please do not share it with anyone.
            </p>
        </div>
        
        <p style="color: #718096; font-size: 14px; line-height: 1.6;">
            If you didn't request this password reset, please ignore this email or contact support if you have concerns.
        </p>
        
        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 30px 0;">
        
        <div style="text-align: center;">
            <p style="color: #4a5568; font-size: 14px; margin-bottom: 5px;">Best regards,</p>
            <p style="color: #2d3748; font-size: 16px; font-weight: 600; margin-top: 0;">The Visa-Verse Team</p>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <p style="color: #a0aec0; font-size: 12px;">
                Need help? Contact us at support@visa-verse.com
            </p>
        </div>
    </div>
</body>
</html>
