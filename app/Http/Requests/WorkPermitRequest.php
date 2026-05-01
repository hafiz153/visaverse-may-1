<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WorkPermitRequest extends FormRequest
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
            'job_offer' => 'required|string',
            'occupation' => 'required|string|max:255',
            'work_experience' => 'required|string',
            'previous_work_permit' => 'required|string',
            'english_test' => 'required|string',
            'occupation_2' => 'required|string|max:255',
            'agree' => 'accepted',
        ];
    }
}