<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0053
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Claims/IssuedAt.php
 * Linhas ......: 46-51
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * {@inheritdoc}
 */
public function validatePayload()
{
    if ($this->isFuture($this->getValue())) {
        throw new TokenInvalidException('Issued At (iat) timestamp cannot be in the future');
    }
}
