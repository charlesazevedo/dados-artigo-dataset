<?php
/**
 * spatie_laravel-permission:SNIPPET_0106
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionRegistrar.php
 * Linhas ......: 150-157
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function getWildcardPermissionIndex(Model $record): array
{
    if (isset($this->wildcardPermissionsIndex[$record::class][$record->getKey()])) {
        return $this->wildcardPermissionsIndex[$record::class][$record->getKey()];
    }
    return $this->wildcardPermissionsIndex[$record::class][$record->getKey()] = app($record->getWildcardClass(), ['record' => $record])->getIndex();
}
