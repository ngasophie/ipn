<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;

class AuthController extends Controller
{
    protected $authService;

    /**
     * RolePermission Constructor.
     */
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }
}
