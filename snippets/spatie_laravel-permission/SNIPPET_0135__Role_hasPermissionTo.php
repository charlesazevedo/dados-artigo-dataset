<?php
/**
 * spatie_laravel-permission:SNIPPET_0135
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Models/Role.php
 * Linhas ......: 211-225
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the role may perform the given permission.
 *
 * @param  string|int|\Spatie\Permission\Contracts\Permission|BackedEnum  $permission
 *
 * @throws PermissionDoesNotExist|GuardDoesNotMatch
 */
public function hasPermissionTo($permission, ?string $guardName = null): bool
{
    if ($this->getWildcardClass()) {
        return $this->hasWildcardPermission($permission, $guardName);
    }
    $permission = $this->filterPermission($permission, $guardName);
    if (!$this->getGuardNames()->contains($permission->guard_name)) {
        throw GuardDoesNotMatch::create($permission->guard_name, $guardName ? collect([$guardName]) : $this->getGuardNames());
    }
    return $this->loadMissing('permissions')->permissions->contains($permission->getKeyName(), $permission->getKey());
}
