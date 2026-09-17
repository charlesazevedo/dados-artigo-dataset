<?php
/**
 * lcobucci_jwt:SNIPPET_0058
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/StrictValidAt.php
 * Linhas ......: 36-47
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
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
    $now = $this->clock->now();
    $this->assertIssueTime($token, $now->add($this->leeway));
    $this->assertMinimumTime($token, $now->add($this->leeway));
    $this->assertExpiration($token, $now->sub($this->leeway));
}
