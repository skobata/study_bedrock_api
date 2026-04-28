<?php

namespace App\Services;

use App\Dto\Token;
use App\Models\PersonalAccessToken;
use App\Models\User;
use Illuminate\Support\Str;

class TokenService
{
    private ?string $refreshTokenHashFunction;

    private ?int $refreshTokenExpirationMinutes;

    private const REFRESH_TOKEN_LENGTH = 64;


    /**
     * TokenService constructor.
     */
    public function __construct()
    {
        $this->refreshTokenHashFunction = config('sanctum.refresh_token_hash_function');
        $this->refreshTokenExpirationMinutes = config('sanctum.refresh_token_expiration');
    }

    /**
     * ユーザーにリフレッシュトークンを追加する
     *
     * @param User $user トークンを追加するユーザー
     * @return Token 生成されたトークン情報
     */
    public function generateToken(User $user): Token
    {
        // アクセストークン作成
        $token = $user->createToken('auth_token');

        // リフレッシュトークン作成
        $plainRefresh = Str::random(self::REFRESH_TOKEN_LENGTH);
        $tokenModel = $token->accessToken;
        $tokenModel->refresh_token = hash($this->refreshTokenHashFunction, $plainRefresh);
        $tokenModel->refresh_expires_at = now()->addMinutes($this->refreshTokenExpirationMinutes);
        $tokenModel->save();

        return new Token(
            accessToken: $token->plainTextToken,
            refreshToken: $plainRefresh
        );
    }

    /**
     * リフレッシュトークンから対応するPersonalAccessTokenを取得する
     * 
     * @param string $refreshToken クライアントから受け取ったリフレッシュトークン
     * @return PersonalAccessToken|null 対応するPersonalAccessTokenモデル、見つからない場合はnull
     */
    public function getToken(string $refreshToken): PersonalAccessToken|null
    {
        $hashedToken = hash($this->refreshTokenHashFunction, $refreshToken);
        return PersonalAccessToken::where('refresh_token', $hashedToken)->first();
    }
}
