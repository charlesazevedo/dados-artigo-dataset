<?php
/**
 * lcobucci_jwt:SNIPPET_0100
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Signer/Key/InMemory.php
 * Linhas ......: 82-87
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @phpstan-assert non-empty-string $contents */
private static function guardAgainstEmptyKey(string $contents): void
{
    if ($contents === '') {
        throw InvalidKeyProvided::cannotBeEmpty();
    }
}
