<?php
/**
 * lcobucci_jwt:SNIPPET_0059
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/StrictValidAt.php
 * Linhas ......: 50-59
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @throws ConstraintViolation */
private function assertExpiration(UnencryptedToken $token, DateTimeInterface $now): void
{
    if (!$token->claims()->has(Token\RegisteredClaims::EXPIRATION_TIME)) {
        throw ConstraintViolation::error('"Expiration Time" claim missing', $this);
    }
    if ($token->isExpired($now)) {
        throw ConstraintViolation::error('The token is expired', $this);
    }
}
