<?php
/**
 * spatie_laravel-permission:SNIPPET_0066
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 266-277
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the model has any of the given permissions.
 *
 * @param  string|int|array|Permission|Collection|BackedEnum  ...$permissions
 */
public function hasAnyPermission(...$permissions): bool
{
    $permissions = collect($permissions)->flatten();
    foreach ($permissions as $permission) {
        if ($this->checkPermissionTo($permission)) {
            return true;
        }
    }
    return false;
}
