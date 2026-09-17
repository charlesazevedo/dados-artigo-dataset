<?php
/**
 * lcobucci_jwt:SNIPPET_0041
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/LooseValidAt.php
 * Linhas ......: 53-58
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @throws ConstraintViolation */
private function assertMinimumTime(Token $token, DateTimeInterface $now): void
{
    if (!$token->isMinimumTimeBefore($now)) {
        throw ConstraintViolation::error('The token cannot be used yet', $this);
    }
}
