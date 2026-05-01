<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('service');
        return [
            'service_type_id' => 'required|exists:service_types,id',
            'parent_id' => 'nullable|exists:services,id',
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'commission' => 'nullable|numeric|min:0',
            'serial' => 'nullable|integer',
            'icon' => 'nullable|string',
            'description' => 'required|string',
            'formurl' => 'nullable|string',
            'button_title' => 'nullable|string',
            'button_link' => 'nullable|string',
            'type' => 'nullable|in:normal,sub-service',
        ];
    }
}
