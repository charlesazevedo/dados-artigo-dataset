<?php
/**
 * spatie_laravel-permission:SNIPPET_0075
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 459-478
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Revoke the given permission(s).
 *
 * @param  Permission|Permission[]|string|string[]|BackedEnum  $permission
 * @return $this
 */
public function revokePermissionTo($permission): static
{
    $storedPermission = $this->getStoredPermission($permission);
    $this->permissions()->detach($storedPermission);
    if ($this instanceof Role) {
        $this->forgetCachedPermissions();
    }
    if (Config::eventsEnabled()) {
        event(new PermissionDetachedEvent($this->getModel(), $storedPermission));
    }
    $this->forgetWildcardPermissionIndex();
    $this->unsetRelation('permissions');
    return $this;
}
