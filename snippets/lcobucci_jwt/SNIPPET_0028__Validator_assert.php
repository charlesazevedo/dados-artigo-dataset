<?php
/**
 * lcobucci_jwt:SNIPPET_0028
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Validator.php
 * Linhas ......: 10-25
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function assert(Token $token, Constraint ...$constraints): void
{
    if ($constraints === []) {
        throw new NoConstraintsGiven('No constraint given.');
    }
    $violations = [];
    foreach ($constraints as $constraint) {
        $this->checkConstraint($constraint, $token, $violations);
    }
    if ($violations !== []) {
        throw RequiredConstraintsViolated::fromViolations(...$violations);
    }
}
