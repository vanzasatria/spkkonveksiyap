<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'assessments' => ['required', 'array', 'min:1'],
            'assessments.*' => ['required', 'array'],
            'assessments.*.*' => ['required', 'numeric', 'min:0'],
        ];
    }
}
