<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $criterionId = $this->route('criterion')?->id ?? $this->route('criterion');

        return [
            'code' => ['required', 'string', 'max:10', Rule::unique('criteria', 'code')->ignore($criterionId)],
            'name' => ['required', 'string', 'max:255'],
            'definition' => ['nullable', 'string'],
            'attribute' => ['required', Rule::in(['cost', 'benefit'])],
            'unit' => ['nullable', 'string', 'max:50'],
        ];
    }
}
