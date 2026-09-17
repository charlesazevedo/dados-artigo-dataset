<?php
/**
 * lcobucci_jwt:SNIPPET_0080
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/SodiumBase64Polyfill.php
 * Linhas ......: 37-56
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @return ($decoded is non-empty-string ? non-empty-string : string) */
public static function bin2base64Fallback(string $decoded, int $variant): string
{
    $encoded = base64_encode($decoded);
    if ($variant === self::SODIUM_BASE64_VARIANT_URLSAFE || $variant === self::SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING) {
        $encoded = strtr($encoded, '+/', '-_');
    }
    if ($variant === self::SODIUM_BASE64_VARIANT_ORIGINAL_NO_PADDING || $variant === self::SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING) {
        $encoded = rtrim($encoded, '=');
    }
    return $encoded;
}
