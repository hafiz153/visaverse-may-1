<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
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
            //
            'title'         => 'required|string|max:255',
            'slug'          => 'unique:posts,slug,'.$this->id,
            'content'       => 'required|string',
            'status'        => 'required|string',
            'category_id'   => 'required|integer',
            'photo'         => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048'
        ];
    }

    /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.required'        => 'Title is required.',
            'category_id.required'  => 'Category is required.',
            'status.required'       => 'Status is required.',
        ];
    }
}
