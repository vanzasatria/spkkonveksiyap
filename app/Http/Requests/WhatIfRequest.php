<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WhatIfRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'order_id' => ['required', 'exists:orders,id'],
            'weights' => ['required', 'array', 'size:5'],
            'weights.*' => ['required', 'numeric', 'min:0', 'max:100'],
            'scenario_type' => ['nullable', 'in:harga,kualitas,mendesak,custom'],
            'name' => ['nullable', 'string', 'max:255'],
        ];
    }
}
