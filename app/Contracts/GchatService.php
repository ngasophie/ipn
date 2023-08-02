<?php

namespace App\Contracts;

interface GchatService
{
    public function verifyGchatToken(string $accessToken): ?array;
}
