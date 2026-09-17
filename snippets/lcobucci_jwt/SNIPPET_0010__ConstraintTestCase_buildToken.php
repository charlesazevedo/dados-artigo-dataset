<?php
/**
 * lcobucci_jwt:SNIPPET_0010
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Validation/Constraint/ConstraintTestCase.php
 * Linhas ......: 22-32
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param array<non-empty-string, mixed> $claims
 * @param array<non-empty-string, mixed> $headers
 */
protected function buildToken(array $claims = [], array $headers = [], ?Signature $signature = null): Plain
{
    return new Plain(new DataSet($headers, ''), new DataSet($claims, ''), $signature ?? new Signature('sig+hash', 'sig+encoded'));
}
