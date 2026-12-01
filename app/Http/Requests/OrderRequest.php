<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $orderId = $this->route('order')?->id ?? $this->route('order');

        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('orders', 'code')->ignore($orderId)],
            'customer_name' => ['required', 'string', 'max:255'],
            'material_id' => ['required', 'exists:materials,id'],
            'quantity' => ['required', 'numeric', 'min:1'],
            'unit' => ['required', 'string', 'max:30'],
            'specification' => ['nullable', 'string', 'max:255'],
            'deadline' => ['required', 'date'],
        ];
    }
}
