<?php
/**
 * spatie_laravel-permission:SNIPPET_0068
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 300-307
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the model has, via roles, the given permission.
 */
protected function hasPermissionViaRole(Permission $permission): bool
{
    if ($this instanceof Role) {
        return false;
    }
    return $this->hasRole($permission->roles);
}
