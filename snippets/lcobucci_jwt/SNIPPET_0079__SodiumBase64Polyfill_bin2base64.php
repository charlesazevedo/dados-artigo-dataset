<?php
/**
 * lcobucci_jwt:SNIPPET_0079
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/SodiumBase64Polyfill.php
 * Linhas ......: 27-34
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @return ($decoded is non-empty-string ? non-empty-string : string) */
public static function bin2base64(string $decoded, int $variant): string
{
    if (!function_exists('sodium_bin2base64')) {
        return self::bin2base64Fallback($decoded, $variant);
        // @codeCoverageIgnore
    }
    return sodium_bin2base64($decoded, $variant);
}
