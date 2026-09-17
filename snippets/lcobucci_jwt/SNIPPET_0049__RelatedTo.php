<?php
/**
 * lcobucci_jwt:SNIPPET_0049
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/RelatedTo.php
 * Linhas ......: 10-26
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final readonly class RelatedTo implements Constraint
{
    /** @param non-empty-string $subject */
    public function __construct(private string $subject)
    {
    }
    public function assert(Token $token): void
    {
        if (!$token->isRelatedTo($this->subject)) {
            throw ConstraintViolation::error('The token is not related to the expected subject', $this);
        }
    }
}
