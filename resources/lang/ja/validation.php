<?php

return [
    'required' => ':attribute は必須です。',
    'min' => [
        'string' =>  ':attribute は :min 文字以上で入力してください。',
    ],
    'max' => [
        'string' => ':attribute は :max 文字以下で入力してください。',
    ],
    'unique' => 'この:attribute はすでに登録されています。',
    'email' => ':attribute は正しいメールアドレス形式で入力してください。',
    'password' => [
        'mixed' => ':attribute は大文字・小文字を含めてください。',
        'letters' => ':attribute はアルファベットを含めてください。',
        'numbers' => ':attribute は数字を含めてください。',
        'symbols' => ':attribute は記号を含めてください。',
        'uncompromised' => 'この:attribute は安全ではありません。別のものを設定してください。',
    ],
    'attributes' => [
        'email' => 'メールアドレス',
        'name' => '名前',
        'password' => 'パスワード',
        'message' => 'メッセージ',
        'refresh_token' => 'リフレッシュトークン',
        'user_type' => 'ユーザタイプ',
    ],
];
