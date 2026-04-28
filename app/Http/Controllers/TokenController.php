<?php

namespace App\Http\Controllers;

use App\Http\Requests\Token\RefreshRequest;
use App\Services\TokenService;
use Illuminate\Auth\AuthenticationException;

class TokenController extends Controller
{
    /**
     * リフレッシュトークンを使用して新しいアクセストークンを生成する
     * 
     * @param RefreshRequest $request
     * @param TokenService $tokenService
     */
    public function refresh(
        RefreshRequest $request,
        TokenService $tokenService
    ) {
        // リフレッシュトークンをデータベースで検索
        $token = $tokenService->getToken($request->input('refresh_token'));

        // トークンが見つからない場合はエラーを返す
        if (!$token) {
            throw new AuthenticationException();
        }

        // トークンの有効期限を確認
        if ($token->refresh_expires_at && $token->refresh_expires_at->isPast()) {
            throw new AuthenticationException();
        }

        // 新しいアクセストークンを生成
        $newToken = $tokenService->generateToken($token->tokenable);

        // 新しいアクセストークンを返す
        return response()->json([
            'accessToken' => $newToken->accessToken,
            'refreshToken' => $newToken->refreshToken,
        ]);
    }
}
