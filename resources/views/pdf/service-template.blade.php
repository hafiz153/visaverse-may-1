<!DOCTYPE html>
<html>

<head>
    <title>{{ $purchase->form->name }}</title>
    <style>
        @page {
            margin: 0;
            margin-bottom: 40px;
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            line-height: 1.6;
        }

        .container {
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            border-bottom: 2px solid #2c5282;
            background: #f7fafc;
        }

        .header h1 {
            color: #2c5282;
            font-size: 28px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .service-title {
            background: #edf2f7;
            padding: 15px 25px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .service-title h2 {
            color: #2d3748;
            margin: 0;
            font-size: 22px;
            text-align: center;
        }

        .content {
            margin-top: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .content h3 {
            color: #2c5282;
            padding: 20px 25px;
            margin: 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .form-data {
            padding: 20px;
        }

        .form-row {
            display: table;
            width: 100%;
            table-layout: fixed;
            border-spacing: 10px;
        }

        .form-col {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .form-group {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-sizing: border-box;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #4a5568;
            font-size: 14px;
        }

        .form-control {
            width: calc(100% - 20px);
            padding: 10px;
            border: 1px solid #cbd5e0;
            border-radius: 6px;
            background-color: white;
            font-size: 14px;
            color: #2d3748;
            box-sizing: border-box;
        }

        .no-data {
            padding: 30px;
            text-align: center;
            color: #718096;
            font-style: italic;
        }
    </style>
</head>

<body>
    <div class="container">
        {{-- <div class="header">
            <h1>Form Details</h1>
        </div> --}}

        <div class="service-title">
            <h2>{{ $purchase->form->name }}</h2>
        </div>

        <div class="content">
            <h3>Submitted Data</h3>
            @if($purchase->updated_data && $purchase->updated_data)
                @php
                    $formData = json_decode($purchase->updated_data, true);
                    // Filter out unwanted keys
                    $formData = array_filter($formData, function ($key) {
                        return !in_array($key, ['purchase_id', 'i_want_service_in']);
                    }, ARRAY_FILTER_USE_KEY);
                @endphp
                <div class="form-data">
                    @if(is_array($formData))
                        @foreach(array_chunk($formData, 2, true) as $chunk)
                            <div class="form-row">
                                @foreach($chunk as $key => $value)
                                    <div class="form-col">
                                        <div class="form-group">
                                            <label class="form-label">{{ Str::title(str_replace('_', ' ', $key)) }}</label>
                                            <input type="text" class="form-control"
                                                value="{{ is_array($value) ? implode(', ', $value) : $value }}" readonly>
                                        </div>
                                    </div>
                                @endforeach
                                @for($i = count($chunk); $i < 2; $i++)
                                    <div class="form-col"></div>
                                @endfor
                            </div>
                        @endforeach
                    @else
                        <p class="no-data">No form data available.</p>
                    @endif
                </div>
            @else
                <p class="no-data">No submission data found for this service.</p>
            @endif
        </div>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->getFont("Arial", "normal");
            $size = 10;
            $y = $pdf->get_height() - 28; // distance from bottom
            $x = $pdf->get_width() / 2 - 30; // centered

            // Correct working placeholders
            $pdf->page_text($x, $y, "Page {PAGE_NUM} of {PAGE_COUNT}", $font, $size, [0,0,0]);
        }
    </script>
</body>

</html>
