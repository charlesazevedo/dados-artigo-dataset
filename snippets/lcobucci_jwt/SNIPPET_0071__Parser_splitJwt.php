<?php
/**
 * lcobucci_jwt:SNIPPET_0071
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Token/Parser.php
 * Linhas ......: 60-69
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Splits the JWT string into an array
 *
 * @param non-empty-string $jwt
 *
 * @return string[]
 *
 * @throws InvalidTokenStructure When JWT doesn't have all parts.
 */
private function splitJwt(string $jwt): array
{
    $data = explode('.', $jwt);
    if (count($data) !== 3) {
        throw InvalidTokenStructure::missingOrNotEnoughSeparators();
    }
    return $data;
}
