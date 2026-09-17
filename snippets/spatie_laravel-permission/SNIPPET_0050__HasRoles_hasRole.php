<?php
/**
 * spatie_laravel-permission:SNIPPET_0050
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 321-371
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Complex Method, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the model has (one of) the given role(s).
 *
 * @param  string|int|array|Role|Collection|BackedEnum  $roles
 */
public function hasRole($roles, ?string $guard = null): bool
{
    $this->loadMissing('roles');
    if (is_string($roles) && str_contains($roles, '|')) {
        $roles = $this->convertPipeToArray($roles);
    }
    if ($roles instanceof BackedEnum) {
        $roles = $roles->value;
        return $this->roles->when($guard, fn($q) => $q->where('guard_name', $guard))->pluck('name')->contains(fn($name) => enum_value($name) == $roles);
    }
    if (is_int($roles) || PermissionRegistrar::isUid($roles)) {
        $key = (new ($this->getRoleClass())())->getKeyName();
        return $guard ? $this->roles->where('guard_name', $guard)->contains($key, $roles) : $this->roles->contains($key, $roles);
    }
    if (is_string($roles)) {
        return $guard ? $this->roles->where('guard_name', $guard)->contains('name', $roles) : $this->roles->contains('name', $roles);
    }
    if ($roles instanceof Role) {
        return $this->roles->contains($roles->getKeyName(), $roles->getKey());
    }
    if (is_array($roles)) {
        foreach ($roles as $role) {
            if ($this->hasRole($role, $guard)) {
                return true;
            }
        }
        return false;
    }
    if ($roles instanceof Collection) {
        return $roles->intersect($guard ? $this->roles->where('guard_name', $guard) : $this->roles)->isNotEmpty();
    }
    throw new TypeError('Unsupported type for $roles parameter to hasRole().');
}
