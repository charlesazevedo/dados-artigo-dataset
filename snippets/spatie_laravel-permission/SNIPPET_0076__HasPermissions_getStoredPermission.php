<?php
/**
 * spatie_laravel-permission:SNIPPET_0076
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 489-510
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  string|int|array|Permission|Collection|BackedEnum  $permissions
 * @return Permission|Permission[]|Collection
 */
protected function getStoredPermission($permissions)
{
    $permissions = enum_value($permissions);
    if (is_int($permissions) || PermissionRegistrar::isUid($permissions)) {
        return $this->getPermissionClass()::findById($permissions, $this->getDefaultGuardName());
    }
    if (is_string($permissions)) {
        return $this->getPermissionClass()::findByName($permissions, $this->getDefaultGuardName());
    }
    if (is_array($permissions)) {
        $permissions = array_map(fn($permission) => $permission instanceof Permission ? $permission->name : enum_value($permission), $permissions);
        return $this->getPermissionClass()::whereIn('name', $permissions)->whereIn('guard_name', $this->getGuardNames())->get();
    }
    return $permissions;
}
