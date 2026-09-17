<?php
/**
 * lcobucci_jwt:SNIPPET_0033
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/IssuedBy.php
 * Linhas ......: 10-30
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final readonly class IssuedBy implements Constraint
{
    /** @var non-empty-string[] */
    private array $issuers;
    /** @param non-empty-string ...$issuers */
    public function __construct(string ...$issuers)
    {
        $this->issuers = $issuers;
    }
    public function assert(Token $token): void
    {
        if (!$token->hasBeenIssuedBy(...$this->issuers)) {
            throw ConstraintViolation::error('The token was not issued by the given issuers', $this);
        }
    }
}
