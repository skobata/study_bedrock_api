<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\UserRequest;

class LogoutRequest extends UserRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }
}
