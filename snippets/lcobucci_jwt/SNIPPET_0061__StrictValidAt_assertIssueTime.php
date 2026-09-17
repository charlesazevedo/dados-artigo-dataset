<?php
/**
 * lcobucci_jwt:SNIPPET_0061
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/StrictValidAt.php
 * Linhas ......: 74-83
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @throws ConstraintViolation */
private function assertIssueTime(UnencryptedToken $token, DateTimeInterface $now): void
{
    if (!$token->claims()->has(Token\RegisteredClaims::ISSUED_AT)) {
        throw ConstraintViolation::error('"Issued At" claim missing', $this);
    }
    if (!$token->hasBeenIssuedBefore($now)) {
        throw ConstraintViolation::error('The token was issued in the future', $this);
    }
}
