<?php
/**
 * spatie_laravel-permission:SNIPPET_0069
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 327-336
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Return all the permissions the model has via roles.
 */
public function getPermissionsViaRoles(): Collection
{
    if ($this instanceof Role || $this instanceof Permission) {
        return collect();
    }
    return $this->loadMissing('roles', 'roles.permissions')->roles->flatMap(fn($role) => $role->permissions)->sort()->values();
}
