<?php

namespace App\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserAuth extends Auth
{

    /**
     * 現在認証されているユーザーを取得する
     * 
     * 型認識のためのラッパーメソッド
     * 
     * @return User|null
     */
    public static function user(): ?User
    {
        return Auth::user();
    }
}
