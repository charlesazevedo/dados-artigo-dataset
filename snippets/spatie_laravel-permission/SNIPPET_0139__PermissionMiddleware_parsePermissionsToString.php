<?php
/**
 * spatie_laravel-permission:SNIPPET_0139
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Middleware/PermissionMiddleware.php
 * Linhas ......: 57-66
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Poor Naming, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected static function parsePermissionsToString(array|string|BackedEnum $permission): string
{
    $permission = enum_value($permission);
    if (is_array($permission)) {
        return implode('|', array_map(fn($r) => enum_value($r), $permission));
    }
    return (string) $permission;
}
