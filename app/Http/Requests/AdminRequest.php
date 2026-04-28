<?php

namespace App\Http\Requests;

use App\Auth\UserAuth;
use App\Enums\UserType;
use Illuminate\Foundation\Http\FormRequest;

class AdminRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        return UserAuth::user()?->user_type === UserType::Admin;
    }
}
