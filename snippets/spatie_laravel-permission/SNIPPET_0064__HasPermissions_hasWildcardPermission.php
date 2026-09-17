<?php
/**
 * spatie_laravel-permission:SNIPPET_0064
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 221-245
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Validates a wildcard permission against all permissions of a user.
 *
 * @param  string|int|Permission|BackedEnum  $permission
 */
protected function hasWildcardPermission($permission, ?string $guardName = null): bool
{
    $guardName = $guardName ?? $this->getDefaultGuardName();
    $permission = enum_value($permission);
    if (is_int($permission) || PermissionRegistrar::isUid($permission)) {
        $permission = $this->getPermissionClass()::findById($permission, $guardName);
    }
    if ($permission instanceof Permission) {
        $guardName = $permission->guard_name ?? $guardName;
        $permission = $permission->name;
    }
    if (!is_string($permission)) {
        throw WildcardPermissionInvalidArgument::create();
    }
    return app($this->getWildcardClass(), ['record' => $this])->implies($permission, $guardName, app(PermissionRegistrar::class)->getWildcardPermissionIndex($this));
}
