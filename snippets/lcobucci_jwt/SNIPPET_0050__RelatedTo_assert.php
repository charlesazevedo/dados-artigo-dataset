<?php
/**
 * lcobucci_jwt:SNIPPET_0050
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/RelatedTo.php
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
    if (!$token->isRelatedTo($this->subject)) {
        throw ConstraintViolation::error('The token is not related to the expected subject', $this);
    }
}
