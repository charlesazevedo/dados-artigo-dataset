<?php
/**
 * spatie_laravel-permission:SNIPPET_0062
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 173-196
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Find a permission.
 *
 * @param  string|int|Permission|BackedEnum  $permission
 *
 * @throws PermissionDoesNotExist
 */
public function filterPermission($permission, ?string $guardName = null): Permission
{
    $permission = enum_value($permission);
    if (is_int($permission) || PermissionRegistrar::isUid($permission)) {
        $permission = $this->getPermissionClass()::findById($permission, $guardName ?? $this->getDefaultGuardName());
    }
    if (is_string($permission)) {
        $permission = $this->getPermissionClass()::findByName($permission, $guardName ?? $this->getDefaultGuardName());
    }
    if (!$permission instanceof Permission) {
        throw new PermissionDoesNotExist();
    }
    return $permission;
}
