<?php
/**
 * lcobucci_jwt:SNIPPET_0060
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/StrictValidAt.php
 * Linhas ......: 62-71
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @throws ConstraintViolation */
private function assertMinimumTime(UnencryptedToken $token, DateTimeInterface $now): void
{
    if (!$token->claims()->has(Token\RegisteredClaims::NOT_BEFORE)) {
        throw ConstraintViolation::error('"Not Before" claim missing', $this);
    }
    if (!$token->isMinimumTimeBefore($now)) {
        throw ConstraintViolation::error('The token cannot be used yet', $this);
    }
}
