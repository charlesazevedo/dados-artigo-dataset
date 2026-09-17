<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0052
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Claims/IssuedAt.php
 * Linhas ......: 32-41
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
    $this->commonValidateCreate($value);
    if ($this->isFuture($value)) {
        throw new InvalidClaimException($this);
    }
    return $value;
}
