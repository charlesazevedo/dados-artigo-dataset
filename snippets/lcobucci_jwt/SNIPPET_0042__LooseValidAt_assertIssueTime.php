<?php
/**
 * lcobucci_jwt:SNIPPET_0042
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/LooseValidAt.php
 * Linhas ......: 61-66
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @throws ConstraintViolation */
private function assertIssueTime(Token $token, DateTimeInterface $now): void
{
    if (!$token->hasBeenIssuedBefore($now)) {
        throw ConstraintViolation::error('The token was issued in the future', $this);
    }
}
