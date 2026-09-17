<?php
/**
 * lcobucci_jwt:SNIPPET_0030
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Validator.php
 * Linhas ......: 40-55
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function validate(Token $token, Constraint ...$constraints): bool
{
    if ($constraints === []) {
        throw new NoConstraintsGiven('No constraint given.');
    }
    try {
        foreach ($constraints as $constraint) {
            $constraint->assert($token);
        }
        return true;
    } catch (ConstraintViolation) {
        return false;
    }
}
