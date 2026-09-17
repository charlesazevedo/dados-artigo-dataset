<?php
/**
 * lcobucci_jwt:SNIPPET_0037
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/HasClaimWithValue.php
 * Linhas ......: 23-41
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, High Method Complexity (HMC)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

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
