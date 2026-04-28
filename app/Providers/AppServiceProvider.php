<?php

namespace App\Providers;

use Illuminate\Validation\Rules\Password;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // パスワードのデフォルトルールをAuthServiceProviderのgetPasswordRuleメソッドで定義したルールに変更
        Password::defaults(
            static fn() => Password::min(8) // 8文字以上であること
                ->max(50) // 50文字以下であること
                ->mixedCase() // 大文字と小文字のアルファベットを含むこと
                ->symbols() // 記号を1文字以上含むこと
                ->numbers() // 数字を1文字以上含むこと
                ->uncompromised() // 漏洩済みパスワードでないこと
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {}
}
