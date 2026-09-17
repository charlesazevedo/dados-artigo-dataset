<?php
/**
 * spatie_laravel-permission:SNIPPET_0070
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 341-351
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Return all the permissions the model has, both directly and via roles.
 */
public function getAllPermissions(): Collection
{
    /** @var Collection $permissions */
    $permissions = $this->permissions;
    if (!$this instanceof Permission) {
        $permissions = $permissions->merge($this->getPermissionsViaRoles());
    }
    return $permissions->sort()->values();
}
