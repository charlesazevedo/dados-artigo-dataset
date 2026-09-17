<?php
/**
 * spatie_laravel-permission:SNIPPET_0060
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 108-129
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Scope the model query to certain permissions only.
 *
 * @param  string|int|array|Permission|Collection|BackedEnum  $permissions
 */
public function scopePermission(Builder $query, $permissions, bool $without = false): Builder
{
    $permissions = $this->convertToPermissionModels($permissions);
    $permissionKey = (new ($this->getPermissionClass())())->getKeyName();
    $roleKey = (new ($this instanceof Role ? static::class : $this->getRoleClass())())->getKeyName();
    $rolesWithPermissions = $this instanceof Role ? [] : array_unique(array_reduce($permissions, fn($result, $permission) => array_merge($result, $permission->roles->all()), []));
    return $query->where(fn(Builder $query) => $query->{!$without ? 'whereHas' : 'whereDoesntHave'}('permissions', fn(Builder $subQuery) => $subQuery->whereIn(Config::permissionsTable() . ".{$permissionKey}", array_column($permissions, $permissionKey)))->when(count($rolesWithPermissions), fn($whenQuery) => $whenQuery->{!$without ? 'orWhereHas' : 'whereDoesntHave'}('roles', fn(Builder $subQuery) => $subQuery->whereIn(Config::rolesTable() . ".{$roleKey}", array_column($rolesWithPermissions, $roleKey)))));
}
