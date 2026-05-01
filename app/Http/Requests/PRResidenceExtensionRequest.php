<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PRResidenceExtensionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|string|max:255',
            'nationality' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:20',
            'marital_status' => 'required|string',
            'purpose' => 'required|string',
            'current_address' => 'required|string|max:255',
            'current_visa_dob' => 'required|string|max:255',
            'current_visa_type' => 'required|string',
            'highest_education' => 'required|string',
            'current_visa_dob2' => 'required|string|max:255',
            'agree_current_visa' => 'accepted',
            'assessment_visa_type' => 'required|string',
            'assessment_reason' => 'required|string',
            'extension_duration' => 'required|string',
            'sufficient_funds' => 'required|string',
            'financial_support' => 'required|string',
            'agree_assessment' => 'accepted',
        ];
    }
}