<?php
/**
 * lcobucci_jwt:SNIPPET_0044
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/SignedWithOneInSet.php
 * Linhas ......: 22-37
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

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
