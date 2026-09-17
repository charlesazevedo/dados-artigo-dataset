<?php
/**
 * spatie_laravel-permission:SNIPPET_0037
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/WildcardPermission.php
 * Linhas ......: 77-86
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function implies(string $permission, string $guardName, array $index): bool
{
    if (!array_key_exists($guardName, $index)) {
        return false;
    }
    $permission = explode(static::PART_DELIMITER, $permission);
    return $this->checkIndex($permission, $index[$guardName]);
}
