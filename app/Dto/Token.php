<?php

namespace App\Dto;

class Token
{
    public function __construct(
        public string $accessToken,
        public ?string $refreshToken = null,
    ) {}
}
