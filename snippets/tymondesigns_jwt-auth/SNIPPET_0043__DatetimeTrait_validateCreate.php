<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0043
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Claims/DatetimeTrait.php
 * Linhas ......: 52-59
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * {@inheritdoc}
 */
public function validateCreate($value)
{
    if (!is_numeric($value)) {
        throw new InvalidClaimException($this);
    }
    return $value;
}
