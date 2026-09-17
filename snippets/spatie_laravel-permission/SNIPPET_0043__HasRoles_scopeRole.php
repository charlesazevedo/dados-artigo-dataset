<?php
/**
 * spatie_laravel-permission:SNIPPET_0043
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 83-106
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Scope the model query to certain roles only.
 *
 * @param  string|int|array|Role|Collection|BackedEnum  $roles
 */
public function scopeRole(Builder $query, $roles, ?string $guard = null, bool $without = false): Builder
{
    if ($roles instanceof Collection) {
        $roles = $roles->all();
    }
    $roles = array_map(function ($role) use ($guard) {
        if ($role instanceof Role) {
            return $role;
        }
        $role = enum_value($role);
        $method = is_int($role) || PermissionRegistrar::isUid($role) ? 'findById' : 'findByName';
        return $this->getRoleClass()::$method($role, $guard ?: $this->getDefaultGuardName());
    }, Arr::wrap($roles));
    $key = (new ($this->getRoleClass())())->getKeyName();
    return $query->{!$without ? 'whereHas' : 'whereDoesntHave'}('roles', fn(Builder $subQuery) => $subQuery->whereIn(Config::rolesTable() . ".{$key}", array_column($roles, $key)));
}
