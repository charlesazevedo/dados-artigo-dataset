<?php
/**
 * lcobucci_jwt:SNIPPET_0088
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Encoding/JoseEncoder.php
 * Linhas ......: 32-39
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function jsonDecode(string $json): mixed
{
    try {
        return json_decode(json: $json, associative: true, flags: JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw CannotDecodeContent::jsonIssues($exception);
    }
}
