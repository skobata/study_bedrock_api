<?php

namespace App\Console\Commands;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-admin-user
                            {--e= : Email of the admin}
                            {--n= : Name of the admin}
                            {--p= : Password of the admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $inputs = [
            'email' => $this->option('e'),
            'name' => $this->option('n'),
            'password' => $this->option('p'),
            'user_type' => UserType::Admin->value,
        ];

        $rules =  [
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'name' => ['required', 'string', 'max:255'],
            'password' => [
                'required',
                'string',
                Password::min(8) // 8文字以上であること
                    ->max(50) // 50文字以下であること
                    ->mixedCase() // 大文字と小文字のアルファベットを含むこと
                    ->symbols() // 記号を1文字以上含むこと
                    ->numbers() // 数字を1文字以上含むこと
                    ->uncompromised() // 漏洩済みパスワードでないこと
            ],
            'user_type' => ['required', Rule::in(UserType::cases())],
        ];

        $validator = Validator::make($inputs, $rules);
        if ($validator->fails()) {
            $this->error('Validation failed: ' . implode(', ', $validator->errors()->all()));
            return;
        }

        User::create([
            'email' => $inputs['email'],
            'name' => $inputs['name'],
            'password' => Hash::make($inputs['password']),
            'user_type' => $inputs['user_type'],
        ]);
    }
}
