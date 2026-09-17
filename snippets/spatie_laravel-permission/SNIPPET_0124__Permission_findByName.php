<?php
/**
 * spatie_laravel-permission:SNIPPET_0124
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Models/Permission.php
 * Linhas ......: 103-113
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Find a permission by its name (and optionally guardName).
 *
 * @return PermissionContract|Permission
 *
 * @throws PermissionDoesNotExist
 */
public static function findByName(BackedEnum|string $name, ?string $guardName = null): PermissionContract
{
    $name = enum_value($name);
    $guardName ??= Guard::getDefaultName(static::class);
    $permission = static::getPermission(['name' => $name, 'guard_name' => $guardName]);
    if (!$permission) {
        throw PermissionDoesNotExist::create($name, $guardName);
    }
    return $permission;
}
