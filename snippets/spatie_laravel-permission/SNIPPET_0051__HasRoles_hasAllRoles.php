<?php
/**
 * spatie_laravel-permission:SNIPPET_0051
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 390-417
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the model has all of the given role(s).
 *
 * @param  string|array|Role|Collection|BackedEnum  $roles
 */
public function hasAllRoles($roles, ?string $guard = null): bool
{
    $this->loadMissing('roles');
    $roles = enum_value($roles);
    if (is_string($roles) && str_contains($roles, '|')) {
        $roles = $this->convertPipeToArray($roles);
    }
    if (is_string($roles)) {
        return $this->hasRole($roles, $guard);
    }
    if ($roles instanceof Role) {
        return $this->roles->contains($roles->getKeyName(), $roles->getKey());
    }
    $roles = collect()->make($roles)->map(fn($role) => $role instanceof Role ? $role->name : enum_value($role));
    $roleNames = $guard ? $this->roles->where('guard_name', $guard)->pluck('name') : $this->getRoleNames();
    $roleNames = $roleNames->transform(fn($roleName) => enum_value($roleName));
    return $roles->intersect($roleNames) == $roles;
}
