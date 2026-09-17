<?php
/**
 * spatie_laravel-permission:SNIPPET_0113
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionRegistrar.php
 * Linhas ......: 366-376
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function getHydratedPermissionCollection(): Collection
{
    $permissionInstance = (new ($this->getPermissionClass())())->newInstance([], true);
    return Collection::make(array_map(fn($item) => (clone $permissionInstance)->setRawAttributes($this->aliasedArray(array_diff_key($item, ['r' => 0])), true)->setRelation('roles', $this->getHydratedRoleCollection($item['r'] ?? [])), $this->permissions['permissions']));
}
