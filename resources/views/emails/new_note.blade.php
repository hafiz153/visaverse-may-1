<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Note Added</title>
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
            background-color: #0066cc;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 0 0 5px 5px;
        }
        .note-box {
            background-color: #f9f9f9;
            padding: 15px;
            border-left: 4px solid #0066cc;
            margin: 15px 0;
        }
        .attachments {
            background-color: #f5f5f5;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
        }
        ul {
            list-style-type: none;
            padding-left: 0;
        }
        li {
            margin: 5px 0;
            padding: 5px;
            background-color: #fff;
            border: 1px solid #eee;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>New Note Added</h1>
    </div>
    
    <div class="content">
        <p>Hello,</p>
        
        <p>A new note has been added by <strong>{{ $note->user->name ?? 'Unknown User' }}</strong> regarding the service "<strong>{{ $note->purchase->servicess->parent ? $note->purchase->servicess->parent->name : $note->purchase->servicess->name }}</strong>".</p>
        <div class="note-box">
            <h2>Note Content:</h2>
            <p>{{ $note->note }}</p>
        </div>

        {{-- @if($note->attachments && count($note->attachments) > 0)
            <div class="attachments">
                <h2>Attachments:</h2>
                <ul>
                    @foreach($note->attachments as $attachment)
                        <li>{{ $attachment['name'] }}</li>
                    @endforeach
                </ul>
                <p><em>You can view the attachments by logging into your account.</em></p>
            </div>
        @endif --}}

        <div class="footer">
            <p>
                Thank you,<br>
                <strong>Visa Verse Team</strong>
            </p>
            <small>This is an automated message, please do not reply directly to this email.</small>
        </div>
    </div>
</body>
</html>
