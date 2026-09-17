<?php
/**
 * spatie_laravel-permission:SNIPPET_0111
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionRegistrar.php
 * Linhas ......: 326-342
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/*
 * Make the cache smaller using an array with only required fields
 */
private function getSerializedPermissionsForCache(): array
{
    $this->except = config('permission.cache.column_names_except', ['created_at', 'updated_at', 'deleted_at']);
    $permissions = $this->getPermissionsWithRoles()->map(function ($permission) {
        if (!$this->alias) {
            $this->aliasModelFields($permission);
        }
        return $this->aliasedArray($permission) + $this->getSerializedRoleRelation($permission);
    })->all();
    $roles = array_values($this->cachedRoles);
    $this->cachedRoles = [];
    return ['alias' => array_flip($this->alias)] + compact('permissions', 'roles');
}
