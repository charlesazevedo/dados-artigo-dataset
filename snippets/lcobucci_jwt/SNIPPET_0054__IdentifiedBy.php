<?php
/**
 * lcobucci_jwt:SNIPPET_0054
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/IdentifiedBy.php
 * Linhas ......: 10-26
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Other, Static Coupling, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final readonly class IdentifiedBy implements Constraint
{
    /** @param non-empty-string $id */
    public function __construct(private string $id)
    {
    }
    public function assert(Token $token): void
    {
        if (!$token->isIdentifiedBy($this->id)) {
            throw ConstraintViolation::error('The token is not identified with the expected ID', $this);
        }
    }
}
