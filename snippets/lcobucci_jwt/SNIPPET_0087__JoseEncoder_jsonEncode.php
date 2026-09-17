<?php
/**
 * lcobucci_jwt:SNIPPET_0087
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Encoding/JoseEncoder.php
 * Linhas ......: 23-30
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function jsonEncode(mixed $data): string
{
    try {
        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw CannotEncodeContent::jsonIssues($exception);
    }
}
