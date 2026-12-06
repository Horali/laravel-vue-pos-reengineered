<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DiscountRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'product_code' => ['required', Rule::exists('products', 'code')->whereNull('deleted_at')],
            'amount' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return ['product_code.exists' => 'Produk dengan kode ini tidak ditemukan.'];
    }
}
