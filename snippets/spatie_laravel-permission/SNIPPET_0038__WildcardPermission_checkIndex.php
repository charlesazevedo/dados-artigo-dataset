<?php
/**
 * spatie_laravel-permission:SNIPPET_0038
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/WildcardPermission.php
 * Linhas ......: 88-112
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function checkIndex(array $permission, array $index): bool
{
    if (array_key_exists(strval(null), $index)) {
        return true;
    }
    if (empty($permission)) {
        return false;
    }
    $firstPermission = array_shift($permission);
    if (array_key_exists($firstPermission, $index) && $this->checkIndex($permission, $index[$firstPermission])) {
        return true;
    }
    if (array_key_exists(static::WILDCARD_TOKEN, $index)) {
        return $this->checkIndex($permission, $index[static::WILDCARD_TOKEN]);
    }
    return false;
}
