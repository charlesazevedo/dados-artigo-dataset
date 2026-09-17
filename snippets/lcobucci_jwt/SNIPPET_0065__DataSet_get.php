<?php
/**
 * lcobucci_jwt:SNIPPET_0065
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Token/DataSet.php
 * Linhas ......: 16-19
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @param non-empty-string $name */
public function get(string $name, mixed $default = null): mixed
{
    return $this->data[$name] ?? $default;
}
