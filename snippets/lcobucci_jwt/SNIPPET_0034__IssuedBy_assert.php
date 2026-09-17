<?php
/**
 * lcobucci_jwt:SNIPPET_0034
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/IssuedBy.php
 * Linhas ......: 21-29
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function assert(Token $token): void
{
    if (!$token->hasBeenIssuedBy(...$this->issuers)) {
        throw ConstraintViolation::error('The token was not issued by the given issuers', $this);
    }
}
