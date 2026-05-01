<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChatbotRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        if ($this->hasFile('file')) {
            return [
                'question' => 'nullable|string',
                'answer' => 'nullable|string',
                'file' => 'required|file|mimes:csv,txt',
            ];
        }

        return [
            'question' => 'required|string',
            'answer' => 'required|string',
            'file' => 'nullable|file|mimes:csv,txt',
        ];
    }

    public function messages()
    {
        return [
            'question.required' => 'The question field is required when not uploading a file',
            'answer.required' => 'The answer field is required when not uploading a file',
            'file.mimes' => 'The file must be a CSV or TXT file',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->hasFile('file')) {
                $question = $this->input('question');
                $answer = $this->input('answer');
                
                if (empty(trim($question))) {
                    $validator->errors()->add('question', 'The question cannot be empty or only whitespace');
                }
                
                if (empty(trim($answer))) {
                    $validator->errors()->add('answer', 'The answer cannot be empty or only whitespace');
                }
            }
        });
    }
}