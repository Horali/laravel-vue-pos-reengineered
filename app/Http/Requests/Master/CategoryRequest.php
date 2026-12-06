<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            // The photo is required only when a category is created.
            'photo' => [$this->isMethod('post') && ! $this->route('category') ? 'required' : 'nullable', 'image', 'max:2048'],
        ];
    }
}
