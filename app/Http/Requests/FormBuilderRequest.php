<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FormBuilderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'boolean',

            // Steps validation
            'steps' => 'required|array|min:1',
            'steps.*.name' => 'required|string',
            'steps.*.description' => 'nullable|string',

            // Sections validation (NEW)
            'steps.*.sections' => 'required|array|min:1',
            'steps.*.sections.*.title' => 'nullable|string',

            // Groups validation (path updated)
            'steps.*.sections.*.groups' => 'required|array|min:1',
            'steps.*.sections.*.groups.*.title' => 'nullable|string',
            'steps.*.sections.*.groups.*.description' => 'nullable|string',
            'steps.*.sections.*.groups.*.col_count' => 'required|integer|min:1|max:12',

            // Parent Fields validation (path updated)
            'steps.*.sections.*.groups.*.fields' => 'required|array|min:1',
            'steps.*.sections.*.groups.*.fields.*.type' => 'required|string',
            'steps.*.sections.*.groups.*.fields.*.label' => 'nullable|string',
            'steps.*.sections.*.groups.*.fields.*.name' => 'required|string',
            'steps.*.sections.*.groups.*.fields.*.placeholder' => 'nullable|string',
            'steps.*.sections.*.groups.*.fields.*.tooltip' => 'nullable|string',
            'steps.*.sections.*.groups.*.fields.*.title' => 'nullable|string',
            'steps.*.sections.*.groups.*.fields.*.description' => 'nullable|string',
            'steps.*.sections.*.groups.*.fields.*.col_count' => 'required|integer|min:1|max:12',
            'steps.*.sections.*.groups.*.fields.*.aria_describedby' => 'nullable|string',
            'steps.*.sections.*.groups.*.fields.*.required' => 'nullable|boolean',
            'steps.*.sections.*.groups.*.fields.*.options' => 'nullable|array',
            'steps.*.sections.*.groups.*.fields.*.options.*.label' => 'nullable|string',
            'steps.*.sections.*.groups.*.fields.*.options.*.value' => 'nullable|string',

            // Child Fields validation (path updated)
            'steps.*.sections.*.groups.*.fields.*.child_fields' => 'nullable|array',
            'steps.*.sections.*.groups.*.fields.*.child_fields.*.type' => 'required_with:steps.*.sections.*.groups.*.fields.*.child_fields|string',
            'steps.*.sections.*.groups.*.fields.*.child_fields.*.label' => 'nullable|string',
            'steps.*.sections.*.groups.*.fields.*.child_fields.*.name' => 'required_with:steps.*.sections.*.groups.*.fields.*.child_fields|string',
            'steps.*.sections.*.groups.*.fields.*.child_fields.*.col_count' => 'required_with:steps.*.sections.*.groups.*.fields.*.child_fields|min:1|max:12',
            'steps.*.sections.*.groups.*.fields.*.child_fields.*.aria_describedby' => 'nullable|string',
            'steps.*.sections.*.groups.*.fields.*.child_fields.*.placeholder' => 'nullable|string',
            'steps.*.sections.*.groups.*.fields.*.child_fields.*.required' => 'nullable|boolean',
            'steps.*.sections.*.groups.*.fields.*.child_fields.*.options' => 'nullable|array',
            'steps.*.sections.*.groups.*.fields.*.child_fields.*.options.*.label' => 'nullable|string',
            'steps.*.sections.*.groups.*.fields.*.child_fields.*.options.*.value' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'steps.required' => 'At least one step is required.',
            'steps.*.sections.required' => 'Each step must have at least one section.',
            'steps.*.sections.*.groups.required' => 'Each section must have at least one field group.',
            'steps.*.sections.*.groups.*.fields.required' => 'Each group must have at least one field.',
            'steps.*.name.required' => 'The step name is required.',
            'steps.*.sections.*.groups.*.fields.*.name.required' => 'The parent field name is required.',
            'steps.*.sections.*.groups.*.fields.*.child_fields.*.name.required_with' => 'The child field name is required.',
            'steps.*.sections.*.groups.*.fields.*.child_fields.*.type.required_with' => 'The child field type is required.',
        ];
    }
}