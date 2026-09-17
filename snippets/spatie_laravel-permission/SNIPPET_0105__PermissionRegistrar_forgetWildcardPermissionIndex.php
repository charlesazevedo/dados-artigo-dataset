<?php
/**
 * spatie_laravel-permission:SNIPPET_0105
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionRegistrar.php
 * Linhas ......: 139-148
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function forgetWildcardPermissionIndex(?Model $record = null): void
{
    if ($record) {
        unset($this->wildcardPermissionsIndex[$record::class][$record->getKey()]);
        return;
    }
    $this->wildcardPermissionsIndex = [];
}
