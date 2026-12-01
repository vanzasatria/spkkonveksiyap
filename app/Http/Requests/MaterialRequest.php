<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $materialId = $this->route('material')?->id ?? $this->route('material');

        return [
            'code' => ['required', 'string', 'max:20', Rule::unique('materials', 'code')->ignore($materialId)],
            'name' => ['required', 'string', 'max:255'],
            'definition' => ['nullable', 'string'],
            'unit' => ['required', 'string', 'max:30'],
        ];
    }
}
