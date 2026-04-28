<?php

namespace App\Http\Requests\User;

use App\Enums\UserType;
use App\Http\Requests\AdminRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class StoreRequest extends AdminRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email:filter', Rule::unique('users', 'email')],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'password' => ['required', 'string', Password::defaults()],
            'user_type' => ['required', Rule::in(UserType::cases())],
        ];
    }
}
