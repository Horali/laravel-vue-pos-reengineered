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
            // Deleted products keep their code (products.code is unique), so they count here too.
            'code' => ['required', 'string', 'max:255', Rule::unique('products', 'code')->ignore($product)],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'ppn' => ['required', 'numeric', 'min:0', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'photo' => [$product ? 'nullable' : 'required', 'image', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Kode ini sudah dipakai produk lain, juga produk yang sudah dihapus.',
            'category_id.exists' => 'Kategori ini sudah dihapus, pilih kategori lain.',
        ];
    }
}
