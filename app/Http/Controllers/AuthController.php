<?php

namespace App\Http\Controllers;

use App\Auth\UserAuth;
use App\Aws\Nova2Lite;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\LogoutRequest;
use App\Services\TokenService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Response;

class AuthController extends Controller
{
    /**
     * ユーザーのログイン処理
     * 
     * @param LoginRequest $request
     */
    public function login(LoginRequest $request, TokenService $tokenService, Nova2Lite $nova2Lite)
    {
        $credentials = $request->validated();
        if (!UserAuth::attempt($credentials)) {
            throw new AuthenticationException();
        }

        // 既存のトークンを削除してクリーンな状態にする
        $user = UserAuth::user();
        $user->tokens()->delete();

        // アクセストークンとリフレッシュトークンを生成
        $token = $tokenService->generateToken($user);

        // Nova2Liteクラスのキャッシュを削除
        $nova2Lite->clearCachedMessages();

        return response()->json([
            'accessToken' => $token->accessToken,
            'refreshToken' => $token->refreshToken,
        ], Response::HTTP_OK);
    }

    /**
     * ユーザーのログアウト処理
     */
    public function logout(LogoutRequest $request)
    {
        $request->user()->tokens()->delete();
        return response()->json([
            'message' => __('message.authentication.logged_out'),
        ], Response::HTTP_OK);
    }
}
