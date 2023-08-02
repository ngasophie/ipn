<?php

namespace App\Contracts;

use Illuminate\Contracts\Auth\Authenticatable;

interface AuthService
{
    /**
     * Log the given username into the application.
     */
    public function loginByUsername(string $username, bool $remember = false): bool|Authenticatable;
}
