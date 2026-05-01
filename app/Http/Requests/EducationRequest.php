<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EducationRequest extends FormRequest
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
            'date' => 'required|date',
            'nationality' => 'required|string|max:255',
            'email' => 'required|email',
            'phone-number' => 'required|string',
            'marital_status' => 'required|string',
            'purpose' => 'required|string',
            'highest_education' => 'required|string',
            'education_in_canada' => 'required|string',
            'eca_completed' => 'required|string',
            'preferred_province' => 'required|string',
            'university' => 'required|string',
            'work_experience' => 'required|string',
            'experience_years' => 'required|string',
            'letter_of_acceptance' => 'required|string',
            'plan_to_work' => 'required|string',
            'sufficient_funds' => 'required|string',
            'english_test' => 'required|string',
            'applied_study_visa' => 'required|string',
            'refused_visa' => 'required|string',
            'agree' => 'required|accepted'
        ];
    }
}