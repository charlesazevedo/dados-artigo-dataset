<?php
/**
 * spatie_laravel-permission:SNIPPET_0035
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/WildcardPermission.php
 * Linhas ......: 23-36
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function getIndex(): array
{
    $index = [];
    foreach ($this->record->getAllPermissions() as $permission) {
        $index[$permission->guard_name] = $this->buildIndex($index[$permission->guard_name] ?? [], explode(static::PART_DELIMITER, $permission->name), $permission->name);
    }
    return $index;
}
