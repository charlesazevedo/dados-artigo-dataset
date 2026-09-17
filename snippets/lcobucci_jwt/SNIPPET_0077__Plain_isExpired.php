<?php
/**
 * lcobucci_jwt:SNIPPET_0077
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Token/Plain.php
 * Linhas ......: 70-77
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function isExpired(DateTimeInterface $now): bool
{
    if (!$this->claims->has(RegisteredClaims::EXPIRATION_TIME)) {
        return false;
    }
    return $now >= $this->claims->get(RegisteredClaims::EXPIRATION_TIME);
}
