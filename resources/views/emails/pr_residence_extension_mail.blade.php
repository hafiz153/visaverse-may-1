<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PR Residence Extension Eligibility Submission</title>
    <style>
        body { font-family: Arial, sans-serif; color: #222; background: #f9f9f9; }
        .container { background: #fff; padding: 24px; border-radius: 8px; max-width: 600px; margin: 30px auto; box-shadow: 0 2px 8px rgba(0,0,0,0.05);}
        h1 { color: #2d3748; font-size: 24px; margin-bottom: 24px; }
        h2 { color: #4a5568; font-size: 18px; margin-top: 32px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        th, td { text-align: left; padding: 8px 0; }
        th { width: 220px; color: #718096; font-weight: normal; }
        tr:not(:last-child) td { border-bottom: 1px solid #e2e8f0; }
        .section-title { font-weight: bold; color: #2b6cb0; margin-top: 24px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>PR Residence Extension Eligibility Submission</h1>

        <div class="section-title">Personal Information</div>
        <table>
            <tr>
                <th>First Name:</th>
                <td>{{ $data['first_name'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Last Name:</th>
                <td>{{ $data['last_name'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Date of Birth:</th>
                <td>{{ $data['date_of_birth'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Nationality:</th>
                <td>{{ $data['nationality'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Email:</th>
                <td>{{ $data['email'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Phone Number:</th>
                <td>{{ $data['phone_number'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Marital Status:</th>
                <td>{{ $data['marital_status'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Purpose:</th>
                <td>{{ $data['purpose'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Current Address:</th>
                <td>{{ $data['current_address'] ?? '' }}</td>
            </tr>
        </table>

        <div class="section-title">Current Visa Information</div>
        <table>
            <tr>
                <th>Current Visa DOB:</th>
                <td>{{ $data['current_visa_dob'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Current Visa Type:</th>
                <td>{{ $data['current_visa_type'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Current Visa DOB 2:</th>
                <td>{{ $data['current_visa_dob2'] ?? '' }}</td>
            </tr>
        </table>

        <div class="section-title">Assessment Information</div>
        <table>
            <tr>
                <th>Assessment Visa Type:</th>
                <td>{{ $data['assessment_visa_type'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Assessment Reason:</th>
                <td>{{ $data['assessment_reason'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Extension Duration:</th>
                <td>{{ $data['extension_duration'] ?? '' }}</td>
            </tr>
        </table>

        <div class="section-title">Education & Financial Information</div>
        <table>
            <tr>
                <th>Highest Education:</th>
                <td>{{ $data['highest_education'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Sufficient Funds:</th>
                <td>{{ $data['sufficient_funds'] ?? '' }}</td>
            </tr>
            <tr>
                <th>Financial Support:</th>
                <td>{{ $data['financial_support'] ?? '' }}</td>
            </tr>
        </table>
    </div>
</body>
</html>