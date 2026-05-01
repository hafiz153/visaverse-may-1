<!DOCTYPE html>
<html lang="en" xml:lang="en">
<head>
    <title>Purchase Invoice</title>
    <style>
        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 40px;
            color: #2c3e50;
            background: #fff;
            line-height: 1.6;
        }
        .invoice-header {
            border-bottom: 2px solid #3498db;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .company-logo {
            max-width: 200px;
            margin-bottom: 20px;
        }
        h1 { 
            color: #2c3e50;
            font-size: 28px;
            font-weight: 300;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse;
            margin: 30px 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        th, td { 
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e1e1e1;
        }
        th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        td {
            color: #34495e;
        }
        .status {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .pending { 
            background-color: #fff3cd; 
            color: #856404;
            border: 1px solid #ffeeba;
        }
        .under-review { 
            background-color: #cce5ff; 
            color: #004085;
            border: 1px solid #b8daff;
        }
        .in-progress { 
            background-color: #d4edda; 
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .invoice-footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e1e1e1;
            font-size: 12px;
            color: #7f8c8d;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="invoice-header">
        <h1>Purchase Invoice</h1>
        <div style="color: #7f8c8d; margin-top: 10px;">Invoice #{{ $purchase[0]->submissions->order_id }}</div>
    </div>

    <table>
        <tr>
            <th>Order ID</th>
            <td>#{{ $purchase[0]->submissions->order_id }}</td>
        </tr>
        <tr>
            <th>Purchase Date</th>
            <td>{{ $purchase[0]->created_at->format('M d, Y') }}</td>
        </tr>
        <tr>
            <th>Service Name</th>
            <td>{{ $purchase[0]->servicess->name }}{{ $purchase[0]->servicess->parent ? ' (' . $purchase[0]->servicess->parent->name . ')' : '' }}</td>
        </tr>
        <tr>
            <th>RCIC Consultant</th>
            <td>{{ $purchase[0]->rcic ? $purchase[0]->rcic->name : 'Not assigned' }}</td>
        </tr>
        <tr>
            <th>Subtotal</th>
            <td style="font-weight: 600; color: #2c3e50">${{ number_format($purchase[0]->submissions->subtotal ?? 0, 2) }}</td>
        </tr>
        <tr>
            <th>Discount</th>
            <td style="font-weight: 600; color: #2c3e50">-${{ number_format($purchase[0]->submissions->discount ?? 0, 2) }}</td>
        </tr>
        <tr>
            <th>VAT ({{getVatTax()}}%)</th>
            <td style="font-weight: 600; color: #2c3e50">${{ number_format($purchase[0]->submissions->vat ?? 0, 2) }}</td>
        </tr>
        <tr>
            <th>Total</th>
            <td style="font-weight: 600; color: #2c3e50">${{ number_format($purchase[0]->submissions->total ?? 0, 2) }}</td>
        </tr>
        <tr>
            <th>Meeting Time</th>
            <td>{{ $purchase[0]->meeting_time ?? 'Not scheduled' }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td><span class="status {{ strtolower($purchase[0]->status) }}">{{ $purchase[0]->status }}</span></td>
        </tr>
    </table>

    <div class="invoice-footer">
        <p>Thank you for choosing Visa-Verse. For any questions or assistance, please contact our support team.</p>
        <p>© {{ date('Y') }} Visa-Verse. All rights reserved.</p>
    </div>
</body>
</html>
