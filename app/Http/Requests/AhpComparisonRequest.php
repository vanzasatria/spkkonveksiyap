<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AhpComparisonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'period_id' => ['required', 'exists:ahp_periods,id'],
            'matrix' => ['required', 'array', 'size:5'],
            'matrix.*' => ['required', 'array', 'size:5'],
            'matrix.*.*' => ['required', 'numeric', 'min:0.01', 'max:9'],
        ];
    }
}
