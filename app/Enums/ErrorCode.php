<?php

namespace App\Enums;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

enum ErrorCode: string
{
    case AUTHENTICATION_ERROR = "AUTHENTICATION_ERROR";
    case AUTHORIZATION_ERROR = "AUTHORIZATION_ERROR";
    case VALIDATION_ERROR = "VALIDATION_ERROR";
    case NOT_FOUND_ERROR = "NOT_FOUND_ERROR";
    case INTERNAL_SERVER_ERROR = "INTERNAL_SERVER_ERROR";

    /**
     * 例外に対応するエラーコードを取得する
     * 
     * @param Throwable $e
     * @return string
     */
    public static function getErrorCode(Throwable $e): string
    {
        return match (true) {
            $e instanceof AuthenticationException => self::AUTHENTICATION_ERROR->value,
            $e instanceof AuthorizationException => self::AUTHORIZATION_ERROR->value,
            $e instanceof ValidationException => self::VALIDATION_ERROR->value,
            $e instanceof ModelNotFoundException,
            $e instanceof NotFoundHttpException => self::NOT_FOUND_ERROR->value,
            default => self::INTERNAL_SERVER_ERROR->value,
        };
    }
}
