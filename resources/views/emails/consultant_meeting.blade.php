<!DOCTYPE html>
<html>
<head>
    <title>New Meeting Scheduled</title>
</head>
<body>
    <h1>New Meeting Scheduled</h1>
    <p>Hello,</p>
    <p>A new meeting has been scheduled with you for the following service:</p>
    <p><strong>Service:</strong> {{ $data['service_name'] }}</p>
    
    <h2>Customer Details:</h2>
    <ul>
        <li><strong>Name:</strong> {{ $data['customer_name'] }}</li>
        <li><strong>Email:</strong> {{ $data['customer_email'] }}</li>
        <li><strong>Phone:</strong> {{ $data['customer_phone'] }}</li>
    </ul>

    <h2>Meeting Details:</h2>
    @if (isset($data['meeting_time']['time']))
        {{-- Single meeting --}}
        <p><strong>Time (User's Local Time):</strong> {{ $data['meeting_time']['time'] ?? 'Not specified' }}</p>
        @if (isset($data['meeting_time']['consultant_time']))
            <p><strong>Your Time:</strong> {{ \Carbon\Carbon::parse($data['meeting_time']['consultant_time'])->format('l, F j, Y \a\t h:i A T') }}</p>
        @endif
        @if (isset($data['meeting_time']['timeConsultant']))
            <p><strong>Your Time:</strong> {{ \Carbon\Carbon::parse($data['meeting_time']['timeConsultant'])->format('l, F j, Y \a\t h:i A T') }}</p>
        @endif
    @else
        {{-- Multiple meetings possible, loop through --}}
        @foreach($data['meeting_time'] as $meeting)
            @if(is_array($meeting))
                <hr>
                <p><strong>Time (User's Local Time):</strong> {{ $meeting['time'] ?? 'Not specified' }}</p>
                @if (isset($meeting['consultant_time']))
                    <p><strong>Your Time:</strong> {{ \Carbon\Carbon::parse($meeting['consultant_time'])->format('l, F j, Y \a\t h:i A T') }}</p>
                @endif
                @if (isset($meeting['timeConsultant']))
                    <p><strong>Your Time:</strong> {{ \Carbon\Carbon::parse($meeting['timeConsultant'])->format('l, F j, Y \a\t h:i A T') }}</p>
                @endif
            @endif
        @endforeach
    @endif

    <p>Please check the dashboard for more details.</p>
    <p>Thank you.</p>
</body>
</html>
