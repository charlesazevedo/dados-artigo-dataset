<?php
/**
 * lcobucci_jwt:SNIPPET_0046
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/PermittedFor.php
 * Linhas ......: 17-25
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function assert(Token $token): void
{
    if (!$token->isPermittedFor($this->audience)) {
        throw ConstraintViolation::error('The token is not allowed to be used by this audience', $this);
    }
}
