<?php
/**
 * spatie_laravel-permission:SNIPPET_0112
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionRegistrar.php
 * Linhas ......: 344-364
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function getSerializedRoleRelation(Model $permission): array
{
    if (!$permission->roles->count()) {
        return [];
    }
    if (!isset($this->alias['roles'])) {
        $this->alias['roles'] = 'r';
        $this->aliasModelFields($permission->roles[0]);
    }
    return ['r' => $permission->roles->map(function ($role) {
        if (!isset($this->cachedRoles[$role->getKey()])) {
            $this->cachedRoles[$role->getKey()] = $this->aliasedArray($role);
        }
        return $role->getKey();
    })->all()];
}
