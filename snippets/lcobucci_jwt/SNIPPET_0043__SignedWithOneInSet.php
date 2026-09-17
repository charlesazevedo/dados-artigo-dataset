<?php
/**
 * lcobucci_jwt:SNIPPET_0043
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/SignedWithOneInSet.php
 * Linhas ......: 12-38
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Dead Code, High Method Complexity (HMC)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final readonly class SignedWithOneInSet implements SignedWithInterface
{
    /** @var array<SignedWithUntilDate> */
    private array $constraints;
    public function __construct(SignedWithUntilDate ...$constraints)
    {
        $this->constraints = $constraints;
    }
    public function assert(Token $token): void
    {
        $errorMessage = 'It was not possible to verify the signature of the token, reasons:';
        foreach ($this->constraints as $constraint) {
            try {
                $constraint->assert($token);
                return;
            } catch (ConstraintViolation $violation) {
                $errorMessage .= PHP_EOL . '- ' . $violation->getMessage();
            }
        }
        throw ConstraintViolation::error($errorMessage, $this);
    }
}
