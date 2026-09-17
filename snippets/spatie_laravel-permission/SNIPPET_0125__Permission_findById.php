<?php
/**
 * spatie_laravel-permission:SNIPPET_0125
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Models/Permission.php
 * Linhas ......: 122-132
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Find a permission by its id (and optionally guardName).
 *
 * @return PermissionContract|Permission
 *
 * @throws PermissionDoesNotExist
 */
public static function findById(int|string $id, ?string $guardName = null): PermissionContract
{
    $guardName ??= Guard::getDefaultName(static::class);
    $permission = static::getPermission([(new static())->getKeyName() => $id, 'guard_name' => $guardName]);
    if (!$permission) {
        throw PermissionDoesNotExist::withId($id, $guardName);
    }
    return $permission;
}
