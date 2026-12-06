<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', Rule::unique('products', 'code')->ignore($product)->whereNull('deleted_at')],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'ppn' => ['required', 'numeric', 'min:0', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'photo' => [$product ? 'nullable' : 'required', 'image', 'max:2048'],
        ];
    }
}
