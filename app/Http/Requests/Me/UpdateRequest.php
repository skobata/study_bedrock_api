<?php

namespace App\Http\Requests\Me;

use App\Http\Requests\UserRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateRequest extends UserRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $meId = $this->user()?->id;
        return [
            'email' => ['nullable', 'email:filter', Rule::unique('users', 'email')->ignore($meId)],
            'name' => ['nullable', 'string', 'min:2', 'max:255'],
            'password' => ['nullable', 'string', Password::defaults()],
        ];
    }
}
