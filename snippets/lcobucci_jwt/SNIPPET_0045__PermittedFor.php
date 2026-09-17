<?php
/**
 * lcobucci_jwt:SNIPPET_0045
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/PermittedFor.php
 * Linhas ......: 10-26
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final readonly class PermittedFor implements Constraint
{
    /** @param non-empty-string $audience */
    public function __construct(private string $audience)
    {
    }
    public function assert(Token $token): void
    {
        if (!$token->isPermittedFor($this->audience)) {
            throw ConstraintViolation::error('The token is not allowed to be used by this audience', $this);
        }
    }
}
