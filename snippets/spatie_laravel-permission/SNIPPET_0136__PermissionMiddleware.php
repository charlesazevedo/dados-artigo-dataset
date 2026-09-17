<?php
/**
 * spatie_laravel-permission:SNIPPET_0136
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Middleware/PermissionMiddleware.php
 * Linhas ......: 15-67
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Poor Naming, Static Coupling, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, $permission, ?string $guard = null)
    {
        $authGuard = Auth::guard($guard);
        $user = $authGuard->user();
        // For machine-to-machine Passport clients
        if (!$user && $request->bearerToken() && Config::usePassportClientCredentials()) {
            $user = Guard::getPassportClient($guard);
        }
        if (!$user) {
            throw UnauthorizedException::notLoggedIn();
        }
        if (!method_exists($user, 'hasAnyPermission')) {
            throw UnauthorizedException::missingTraitHasRoles($user);
        }
        $permissions = explode('|', self::parsePermissionsToString($permission));
        if (!$user->canAny($permissions)) {
            throw UnauthorizedException::forPermissions($permissions);
        }
        return $next($request);
    }
    /**
     * Specify the permission and guard for the middleware.
     */
    public static function using(array|string|BackedEnum $permission, ?string $guard = null): string
    {
        $permissionString = self::parsePermissionsToString(enum_value($permission));
        $args = is_null($guard) ? $permissionString : "{$permissionString},{$guard}";
        return static::class . ':' . $args;
    }
    protected static function parsePermissionsToString(array|string|BackedEnum $permission): string
    {
        $permission = enum_value($permission);
        if (is_array($permission)) {
            return implode('|', array_map(fn($r) => enum_value($r), $permission));
        }
        return (string) $permission;
    }
}
