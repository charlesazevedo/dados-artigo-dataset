<?php
/**
 * spatie_laravel-permission:SNIPPET_0137
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Middleware/PermissionMiddleware.php
 * Linhas ......: 17-43
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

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
