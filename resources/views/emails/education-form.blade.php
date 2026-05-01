<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Eligibility Check Submission</title>
    <style>
        body { font-family: Arial, sans-serif; color: #222; background: #f9f9f9; }
        .container { background: #fff; padding: 24px; border-radius: 8px; max-width: 600px; margin: 30px auto; box-shadow: 0 2px 8px rgba(0,0,0,0.05);}
        h1 { color: #2d3748; font-size: 24px; margin-bottom: 24px; }
        h2 { color: #4a5568; font-size: 18px; margin-top: 32px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        th, td { text-align: left; padding: 8px 0; }
        th { width: 200px; color: #718096; font-weight: normal; }
        tr:not(:last-child) td { border-bottom: 1px solid #e2e8f0; }
        .section-title { font-weight: bold; color: #2b6cb0; margin-top: 24px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Education Form Eligibility Check Submission</h1>

        <div class="section-title">Personal Information</div>
        <table>
            <tr>
                <th>First Name:</th>
                <td>{{ $data['first_name'] }}</td>
            </tr>
            <tr>
                <th>Last Name:</th>
                <td>{{ $data['last_name'] }}</td>
            </tr>
            <tr>
                <th>Date of Birth:</th>
                <td>{{ $data['date'] }}</td>
            </tr>
            <tr>
                <th>Nationality:</th>
                <td>{{ $data['nationality'] }}</td>
            </tr>
            <tr>
                <th>Email:</th>
                <td>{{ $data['email'] }}</td>
            </tr>
            <tr>
                <th>Phone:</th>
                <td>{{ $data['phone-number'] }}</td>
            </tr>
            <tr>
                <th>Marital Status:</th>
                <td>{{ $data['marital_status'] }}</td>
            </tr>
            <tr>
                <th>Purpose:</th>
                <td>{{ $data['purpose'] }}</td>
            </tr>
        </table>

        <div class="section-title">Education Information</div>
        <table>
            <tr>
                <th>Highest Education:</th>
                <td>{{ $data['highest_education'] }}</td>
            </tr>
            <tr>
                <th>Education in Canada:</th>
                <td>{{ $data['education_in_canada'] }}</td>
            </tr>
            <tr>
                <th>ECA Completed:</th>
                <td>{{ $data['eca_completed'] }}</td>
            </tr>
            <tr>
                <th>Preferred Province:</th>
                <td>{{ $data['preferred_province'] }}</td>
            </tr>
            <tr>
                <th>University:</th>
                <td>{{ $data['university'] }}</td>
            </tr>
        </table>

        <div class="section-title">Work Experience</div>
        <table>
            <tr>
                <th>Has Work Experience:</th>
                <td>{{ $data['work_experience'] }}</td>
            </tr>
            <tr>
                <th>Years of Experience:</th>
                <td>{{ $data['experience_years'] }}</td>
            </tr>
        </table>

        <div class="section-title">Additional Information</div>
        <table>
            <tr>
                <th>Letter of Acceptance:</th>
                <td>{{ $data['letter_of_acceptance'] }}</td>
            </tr>
            <tr>
                <th>Plan to Work While Studying:</th>
                <td>{{ $data['plan_to_work'] }}</td>
            </tr>
            <tr>
                <th>Has Sufficient Funds:</th>
                <td>{{ $data['sufficient_funds'] }}</td>
            </tr>
            <tr>
                <th>English Test Taken:</th>
                <td>{{ $data['english_test'] }}</td>
            </tr>
        </table>

        <div class="section-title">Visa History</div>
        <table>
            <tr>
                <th>Previously Applied for Study Visa:</th>
                <td>{{ $data['applied_study_visa'] }}</td>
            </tr>
            <tr>
                <th>Previous Visa Refusal:</th>
                <td>{{ $data['refused_visa'] }}</td>
            </tr>
        </table>
    </div>
</body>
</html>