<?php
/**
 * lcobucci_jwt:SNIPPET_0055
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/IdentifiedBy.php
 * Linhas ......: 17-25
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function assert(Token $token): void
{
    if (!$token->isIdentifiedBy($this->id)) {
        throw ConstraintViolation::error('The token is not identified with the expected ID', $this);
    }
}
