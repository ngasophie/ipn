<?php

namespace App\Exceptions;

use App\Support\Constants\HttpStatusCode;
use Symfony\Component\HttpKernel\Exception\HttpException;

class UnauthorizedException extends HttpException
{
    private $requiredRoles = [];

    private $requiredPermissions = [];

    public static function forRoles(array $roles, $message = ''): self
    {
        $exception                = new static(HttpStatusCode::STATUS_FORBIDDEN, $message, null, []);
        $exception->requiredRoles = $roles;

        return $exception;
    }

    public static function forPermissions(array $permissions, $message = ''): self
    {
        $exception                      = new static(HttpStatusCode::STATUS_FORBIDDEN, $message, null, []);
        $exception->requiredPermissions = $permissions;

        return $exception;
    }

    public static function forRolesOrPermissions(array $rolesOrPermissions, $message = ''): self
    {
        $exception                      = new static(HttpStatusCode::STATUS_FORBIDDEN, $message, null, []);
        $exception->requiredPermissions = $rolesOrPermissions;

        return $exception;
    }

    public static function notLoggedIn(): self
    {
        return new static(403, 'User is not logged in.', null, []);
    }

    public function getRequiredRoles(): array
    {
        return $this->requiredRoles;
    }

    public function getRequiredPermissions(): array
    {
        return $this->requiredPermissions;
    }
}
