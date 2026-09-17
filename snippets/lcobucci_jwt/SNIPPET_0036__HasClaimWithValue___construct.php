<?php
/**
 * lcobucci_jwt:SNIPPET_0036
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Validation/Constraint/HasClaimWithValue.php
 * Linhas ......: 16-21
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @param non-empty-string $claim */
public function __construct(private string $claim, private mixed $expectedValue)
{
    if (in_array($claim, Token\RegisteredClaims::ALL, true)) {
        throw CannotValidateARegisteredClaim::create($claim);
    }
}
