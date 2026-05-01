<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PRResidenceRequest extends FormRequest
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
            'pr_live_permanently' => 'required|string',
            'pr_age_range' => 'required|string',
            'pr_education_level' => 'required|string',
            'pr_work_experience' => 'required|string',
            'pr_language_test' => 'required|string',
            'pr_language_score' => 'required|string',
            'agree' => 'required|accepted',
        ];
    }
}