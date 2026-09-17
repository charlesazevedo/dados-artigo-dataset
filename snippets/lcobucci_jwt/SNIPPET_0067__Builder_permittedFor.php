<?php
/**
 * lcobucci_jwt:SNIPPET_0067
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Token/Builder.php
 * Linhas ......: 41-47
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function permittedFor(string ...$audiences): BuilderInterface
{
    $configured = $this->claims[RegisteredClaims::AUDIENCE] ?? [];
    $toAppend = array_diff($audiences, $configured);
    return $this->newWithClaim(RegisteredClaims::AUDIENCE, array_merge($configured, $toAppend));
}
