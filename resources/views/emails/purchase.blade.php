<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Service Purchase Notification</title>
</head>

<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd;">
        <h2 style="color: #2c3e50;">
            @if ($recipientType === 'user')
                @if ($data['guest'] == 'yes')
                    Thank You For Contacting With Us!
                @else
                    Thank You For Your Purchase!
                @endif
            @else
                @if ($data['guest'] == 'yes')
                    New Contact Form Notification
                @else
                    New Service Purchase Notification
                @endif
            @endif
        </h2>
        @if (isset($data['submission']) && $data['submission'])

            <p>Order ID: {{ $data['submission']->order_id }}</p>
            <h3>Customer Details</h3>
            <ul>
                <li><strong>Name:</strong> {{ $data['submission']->name }}</li>
                <li><strong>Email:</strong> {{ $data['submission']->email }}</li>
                <li><strong>Phone:</strong> {{ $data['submission']->phone }}</li>
                <li><strong>Address:</strong> {{ $data['submission']->street_address }},
                    {{ $data['submission']->city }}, {{ $data['submission']->zip_code }}</li>
                @if ($data['submission']->notes)
                    <li><strong>Notes:</strong> {{ $data['submission']->notes }}</li>
                @endif
            </ul>
        @endif

        <h3>Service Details</h3>
        @if (isset($data['service']))
            <p><strong>Service:</strong>
                @if (isset($data['parent_service']))
                    {{ $data['parent_service']->name . ' (' . $data['service']->name . ')' }}
                @else
                    {{ $data['service']->name }}
                @endif
            </p>
            @if (isset($data['service']->id) &&
                    !in_array($data['service']->id, [13, 14, 15, 16, 17, 74, 76, 85, 86, 87, 88, 89, 90, 91, 92, 93, 95, 96, 97]))
                <p><strong>Price:</strong> ${{ number_format($data['service']->price, 2) }}</p>
            @endif
        @endif
        @if (isset($data['consultant_name']))
            <p><strong>Consultant Name:</strong> {{ $data['consultant_name'] }}</p>
        @endif

        @if (isset($data['meeting_time']) && $data['meeting_time'])
            <h3>Meeting Details</h3>
            <ul>
                @if (isset($data['meeting_time']['time']))
                    <li><strong>Time:</strong> {{ $data['meeting_time']['time'] }}</li>
                @endif
                @if (isset($data['meeting_time']['consultant_time']))
                    <li><strong>Consultant Time:</strong>
                        {{ \Carbon\Carbon::parse($data['meeting_time']['consultant_time'])->format('l, F j, Y \a\t g:i A') }}
                    </li>
                @endif
                @if (isset($data['meeting_time']['timeConsultant']))
                    <li><strong>Consultant Time:</strong>
                        {{ \Carbon\Carbon::parse($data['meeting_time']['timeConsultant'])->format('l, F j, Y \a\t g:i A') }}
                    </li>
                @endif
                @if (isset($data['meeting_time']['name']))
                    <li><strong>Person Name:</strong> {{ $data['meeting_time']['name'] }}</li>
                @endif
            </ul>
        @endif

        @if (isset($data['dependency_data']) && $data['dependency_data'])
            <h3>Service Specific Details</h3>
            <ul>
                @foreach ($data['dependency_data'] as $key => $value)
                    @if ($value && $key != 'attachment')
                        <li><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong> {{ $value }}</li>
                    @endif
                @endforeach
            </ul>
        @endif

        {{-- @if (isset($data['documents']) && $data['documents'])
            <h3>Uploaded Documents</h3>
            <ul>
                @foreach ($data['documents'] as $document)
                    <li>{{ basename($document) }}</li>
                @endforeach
            </ul>
        @endif --}}
        @if (isset($data['submission']) &&
                $data['submission'] &&
                $data['service']->id !== 13 &&
                $data['service']->id !== 14 &&
                $data['service']->id !== 15 &&
                $data['service']->id !== 16 &&
                $data['service']->id !== 17)
            <h3>Order Summary</h3>
            <ul>
                <li><strong>Subtotal:</strong> ${{ number_format($data['submission']->subtotal, 2) }}</li>
                <li><strong>Discount:</strong> ${{ number_format($data['submission']->discount, 2) }}</li>
                <li><strong>VAT ({{ getVatTax() }}%):</strong> ${{ number_format($data['submission']->vat, 2) }}
                </li>
                <li><strong>Total:</strong> ${{ number_format($data['submission']->total, 2) }}</li>
            </ul>
        @endif

        @if ($recipientType === 'user')
            <p>Thank you for choosing our services. Our team will contact you soon to confirm your appointment.</p>
        @else
            <p>Please review this order and assign the appropriate team members for follow-up.</p>
        @endif

        <p style="margin-top: 20px; color: #777;">Best regards,<br>The VV Team</p>
    </div>
</body>

</html>
