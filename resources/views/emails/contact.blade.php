<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Contact Form Submission</title>
    <style>
        body { font-family: Arial, sans-serif; color: #222; background: #f9f9f9; }
        .container { background: #fff; padding: 24px; border-radius: 8px; max-width: 600px; margin: 30px auto; box-shadow: 0 2px 8px rgba(0,0,0,0.05);}
        h1 { color: #2d3748; font-size: 24px; margin-bottom: 24px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        th, td { text-align: left; padding: 8px 0; }
        th { width: 150px; color: #718096; font-weight: normal; }
        tr:not(:last-child) td { border-bottom: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>New Contact Form Submission</h1>
        <table>
            <tr>
                <th>Name:</th>
                <td>{{ $name }}</td>
            </tr>
            <tr>
                <th>Email:</th>
                <td>{{ $email }}</td>
            </tr>
            <tr>
                <th>Phone:</th>
                <td>{{ $phone }}</td>
            </tr>
            @if(isset($purpose) && !empty($purpose))
            <tr>
                <th>Purpose:</th>
                <td>{{ $purpose }}</td>
            </tr>
            @endif
            @if(isset($type) && !empty($type))
            <tr>
                <th>Type of service he/she wants to provide:</th>
                <td>{{ $type }}</td>
            </tr>
            @endif

            <tr>
                <th>Message:</th>
                <td style="white-space: pre-line;">{!! nl2br(e($user_message)) !!}</td>
            </tr>
        </table>
    </div>
</body>
</html>
