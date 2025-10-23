<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;
use Laravel\Sanctum\Http\Middleware\CheckForAnyAbility;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $routeName = $request->route()->getName();
        if (empty($routeName)) {
            throw new AuthorizationException;
        }

        $permissionConfig = $this->getPermissionConfig($routeName);
        if (!isset($permissionConfig)) {
            return app(CheckForAnyAbility::class)->handle($request, $next, $routeName);
        }

        list($typePermissions, $permissions) = $this->explodePermissionConfig($permissionConfig);

        if ($typePermissions === 'any') {
            return app(CheckForAnyAbility::class)->handle($request, $next, ...$permissions);
        } elseif ($typePermissions === 'all') {
            return app(CheckAbilities::class)->handle($request, $next, ...$permissions);
        }

        throw new AuthorizationException;
    }

    private function getPermissionConfig($routeName)
    {
        $permissions = config('permissions');
        return $permissions[$routeName] ?? null;
    }

    private function explodePermissionConfig($permissionConfig)
    {
        $typePermissions = $permissionConfig['type'] ?? null;
        $permissions = $permissionConfig['permissions'] ?? null;
        if (!$typePermissions || !is_array($permissions)) {
            throw new AuthorizationException;
        }

        return [$typePermissions, $permissions];
    }
}
