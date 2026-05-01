<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|string',
            'button_title' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'ads_type' => 'nullable|in:modal,secondary,primary',
            'ads_category' => 'nullable|in:subscription,normal',
            'identifier' => 'nullable|string|max:255',
            'status' => 'nullable|boolean',
            'hide' => 'nullable|in:auto,manual',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.required' => 'The ad title is required',
            'description.required' => 'The ad description is required',
        ];
    }
}
