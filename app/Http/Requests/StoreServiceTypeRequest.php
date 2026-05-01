<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceTypeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route("serviceType");
        return [
            'name' => 'required|string|max:255|unique:service_types,name,'.$id,
            'description' => 'required|string',
        ];
    }
}
