<?php
/**
 * lcobucci_jwt:SNIPPET_0029
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Validator.php
 * Linhas ......: 28-38
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @param ConstraintViolation[] $violations */
private function checkConstraint(Constraint $constraint, Token $token, array &$violations): void
{
    try {
        $constraint->assert($token);
    } catch (ConstraintViolation $e) {
        $violations[] = $e;
    }
}
