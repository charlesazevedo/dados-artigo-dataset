<?php
/**
 * lcobucci_jwt:SNIPPET_0068
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Token/Builder.php
 * Linhas ......: 92-99
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function withClaim(string $name, mixed $value): BuilderInterface
{
    if (in_array($name, RegisteredClaims::ALL, true)) {
        throw RegisteredClaimGiven::forClaim($name);
    }
    return $this->newWithClaim($name, $value);
}
