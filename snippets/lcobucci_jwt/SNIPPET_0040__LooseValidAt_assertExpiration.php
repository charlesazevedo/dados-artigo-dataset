<?php
/**
 * lcobucci_jwt:SNIPPET_0040
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/LooseValidAt.php
 * Linhas ......: 45-50
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @throws ConstraintViolation */
private function assertExpiration(Token $token, DateTimeInterface $now): void
{
    if ($token->isExpired($now)) {
        throw ConstraintViolation::error('The token is expired', $this);
    }
}
