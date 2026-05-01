<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Status Update</title>
</head>
<body>
    <h2>Service Status Update</h2>
    <p>Hello,</p>
    <p>The status for the service "@if($purchase->servicess->parent_id) {{ $purchase->servicess->parent->name }} - @endif{{ $purchase->servicess->name }}" for client <strong>{{ $purchase->submissions->name }}</strong> has been updated to "<strong>{{ $status }}</strong>".</p>
    
    <h4>Purchase Details:</h4>
    <ul>
        <li><strong>Client Name:</strong> {{ $purchase->submissions->name }}</li>
        <li><strong>Client Email:</strong> {{ $purchase->user->email }}</li>
        <li><strong>Service:</strong> @if($purchase->servicess->parent_id) {{ $purchase->servicess->parent->name }} - @endif{{ $purchase->servicess->name }}</li>
        <li><strong>New Status:</strong> {{ $status }}</li>
        {{-- <li><strong>Updated At:</strong> {{ now()->format('Y-m-d H:i:s') }}</li> --}}
    </ul>

    <p>You can view more details in your dashboard.</p>
    <p>Thank you,<br>Visa-Verse Team</p>
</body>
</html>