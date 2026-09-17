<?php
/**
 * spatie_laravel-permission:SNIPPET_0061
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 147-164
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  string|int|array|Permission|Collection|BackedEnum  $permissions
 *
 * @throws PermissionDoesNotExist
 */
protected function convertToPermissionModels($permissions): array
{
    if ($permissions instanceof Collection) {
        $permissions = $permissions->all();
    }
    return array_map(function ($permission) {
        if ($permission instanceof Permission) {
            return $permission;
        }
        $permission = enum_value($permission);
        $method = is_int($permission) || PermissionRegistrar::isUid($permission) ? 'findById' : 'findByName';
        return $this->getPermissionClass()::$method($permission, $this->getDefaultGuardName());
    }, Arr::wrap($permissions));
}
