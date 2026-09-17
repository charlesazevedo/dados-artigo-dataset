<?php
/**
 * lcobucci_jwt:SNIPPET_0035
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/HasClaimWithValue.php
 * Linhas ......: 13-42
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final readonly class HasClaimWithValue implements Constraint
{
    /** @param non-empty-string $claim */
    public function __construct(private string $claim, private mixed $expectedValue)
    {
        if (in_array($claim, Token\RegisteredClaims::ALL, true)) {
            throw CannotValidateARegisteredClaim::create($claim);
        }
    }
    public function assert(Token $token): void
    {
        if (!$token instanceof UnencryptedToken) {
            throw ConstraintViolation::error('You should pass a plain token', $this);
        }
        $claims = $token->claims();
        if (!$claims->has($this->claim)) {
            throw ConstraintViolation::error('The token does not have the claim "' . $this->claim . '"', $this);
        }
        if ($claims->get($this->claim) !== $this->expectedValue) {
            throw ConstraintViolation::error('The claim "' . $this->claim . '" does not have the expected value', $this);
        }
    }
}
