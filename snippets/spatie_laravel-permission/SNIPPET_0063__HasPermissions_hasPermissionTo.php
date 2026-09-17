<?php
/**
 * spatie_laravel-permission:SNIPPET_0063
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 205-214
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the model may perform the given permission.
 *
 * @param  string|int|Permission|BackedEnum  $permission
 *
 * @throws PermissionDoesNotExist
 */
public function hasPermissionTo($permission, ?string $guardName = null): bool
{
    if ($this->getWildcardClass()) {
        return $this->hasWildcardPermission($permission, $guardName);
    }
    $permission = $this->filterPermission($permission, $guardName);
    return $this->hasDirectPermission($permission) || $this->hasPermissionViaRole($permission);
}
