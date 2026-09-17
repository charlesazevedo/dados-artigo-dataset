<?php
/**
 * lcobucci_jwt:SNIPPET_0074
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Token/Parser.php
 * Linhas ......: 142-149
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param array<string, mixed> $array
 * @param non-empty-string     $part
 *
 * @phpstan-assert array<non-empty-string, mixed> $array
 */
private function guardAgainstEmptyStringKeys(array $array, string $part): void
{
    foreach ($array as $key => $value) {
        if ($key === '') {
            throw InvalidTokenStructure::arrayExpected($part);
        }
    }
}
