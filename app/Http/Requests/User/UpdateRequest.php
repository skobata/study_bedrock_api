<?php

namespace App\Http\Requests\User;

use App\Enums\UserType;
use App\Http\Requests\AdminRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends AdminRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('user')->id;
        return [
            'email' => ['nullable', 'email:filter', Rule::unique('users', 'email')->ignore($userId)],
            'name' => ['nullable', 'string', 'min:2', 'max:255'],
            'user_type' => ['nullable', Rule::in(UserType::cases())],
        ];
    }
}
