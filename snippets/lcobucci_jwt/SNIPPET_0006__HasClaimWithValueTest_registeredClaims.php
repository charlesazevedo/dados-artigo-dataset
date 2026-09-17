<?php
/**
 * lcobucci_jwt:SNIPPET_0006
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Validation/Constraint/HasClaimWithValueTest.php
 * Linhas ......: 34-39
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @return iterable<non-empty-string, array{non-empty-string}> */
public static function registeredClaims(): iterable
{
    foreach (Token\RegisteredClaims::ALL as $claim) {
        yield $claim => [$claim];
    }
}
