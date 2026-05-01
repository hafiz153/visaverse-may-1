<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VisitorRequest extends FormRequest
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
            'visit_purpose' => 'required|string',
            'sufficient_funds' => 'required|string',
            'invitation_business' => 'required|string',
            'invitation_family' => 'required|string',
            'agree' => 'accepted',
        ];
    }
}