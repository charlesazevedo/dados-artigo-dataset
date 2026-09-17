<?php
/**
 * spatie_laravel-permission:SNIPPET_0138
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Middleware/PermissionMiddleware.php
 * Linhas ......: 48-55
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Specify the permission and guard for the middleware.
 */
public static function using(array|string|BackedEnum $permission, ?string $guard = null): string
{
    $permissionString = self::parsePermissionsToString(enum_value($permission));
    $args = is_null($guard) ? $permissionString : "{$permissionString},{$guard}";
    return static::class . ':' . $args;
}
