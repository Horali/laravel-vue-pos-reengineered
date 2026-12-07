<?php

namespace App\Http\Requests\Master;

use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'phone' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'level' => [
                'required',
                Rule::in([User::LEVEL_ADMIN, User::LEVEL_KASIR]),
                // An admin who demotes themselves can leave the shop with no admin at all.
                function (string $attribute, mixed $value, Closure $fail) use ($user) {
                    if ($user?->is($this->user()) && $value !== $user->level) {
                        $fail('Anda tidak bisa mengubah level akun sendiri.');
                    }
                },
            ],
            // Password and photo are required only when a user is created.
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:6'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
