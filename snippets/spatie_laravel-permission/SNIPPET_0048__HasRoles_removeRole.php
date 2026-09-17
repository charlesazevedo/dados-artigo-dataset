<?php
/**
 * spatie_laravel-permission:SNIPPET_0048
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 271-290
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Revoke the given role from the model.
 *
 * @param  string|int|array|Role|Collection|BackedEnum  ...$role
 * @return $this
 */
public function removeRole(...$role): static
{
    $roles = $this->collectRoles($role);
    $this->roles()->detach($roles);
    $this->unsetRelation('roles');
    if ($this instanceof Permission) {
        $this->forgetCachedPermissions();
    }
    $this->forgetWildcardPermissionIndex();
    if (Config::eventsEnabled()) {
        event(new RoleDetachedEvent($this->getModel(), $roles));
    }
    return $this;
}
