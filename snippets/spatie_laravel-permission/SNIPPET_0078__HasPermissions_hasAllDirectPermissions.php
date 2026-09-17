<?php
/**
 * spatie_laravel-permission:SNIPPET_0078
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 547-558
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Check if the model has All of the requested Direct permissions.
 *
 * @param  string|int|array|Permission|Collection|BackedEnum  ...$permissions
 */
public function hasAllDirectPermissions(...$permissions): bool
{
    $permissions = collect($permissions)->flatten();
    foreach ($permissions as $permission) {
        if (!$this->hasDirectPermission($permission)) {
            return false;
        }
    }
    return true;
}
