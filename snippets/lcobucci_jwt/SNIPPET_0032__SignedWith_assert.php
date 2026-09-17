<?php
/**
 * lcobucci_jwt:SNIPPET_0032
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/SignedWith.php
 * Linhas ......: 18-31
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function assert(Token $token): void
{
    if (!$token instanceof UnencryptedToken) {
        throw ConstraintViolation::error('You should pass a plain token', $this);
    }
    if ($token->headers()->get('alg') !== $this->signer->algorithmId()) {
        throw ConstraintViolation::error('Token signer mismatch', $this);
    }
    if (!$this->signer->verify($token->signature()->hash(), $token->payload(), $this->key)) {
        throw ConstraintViolation::error('Token signature mismatch', $this);
    }
}
