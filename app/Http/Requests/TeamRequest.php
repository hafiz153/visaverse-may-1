<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TeamRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
            'email' => 'nullable|email',
            'position' => 'required|string',
            'linkedin_url' => 'required|string|url',
            'message' => 'nullable|string',
            'category_id' =>'required|exists:categories,id',
            'service_id' => 'required|array|exists:services,id',
            'service_id.*' => 'required|exists:services,id',
            'photo' =>'required',
            'experience' => 'nullable|string',
            'specialization' => 'nullable|string',
            'reg_no' => 'nullable|string',
            'language' => 'nullable|string',
            'about' => 'nullable|string',
            'about_image' => 'nullable|string',
            'expertise' => 'nullable|string',
            'services' => 'nullable',
            'unavailable_days' => 'nullable|array',
            'unavailable_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'unavailable_times' => 'nullable|array',
            'unavailable_times.*.start' => 'required|date_format:H:i',
            'unavailable_times.*.end' => 'required|date_format:H:i|after:unavailable_times.*.start',
            'serial' => 'nullable|integer',
        ];
    }
}