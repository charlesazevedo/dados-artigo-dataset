<?php
/**
 * lcobucci_jwt:SNIPPET_0082
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/SodiumBase64Polyfill.php
 * Linhas ......: 81-97
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return ($encoded is non-empty-string ? non-empty-string : string)
 *
 * @throws CannotDecodeContent
 */
public static function base642binFallback(string $encoded, int $variant): string
{
    if ($variant === self::SODIUM_BASE64_VARIANT_URLSAFE || $variant === self::SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING) {
        $encoded = strtr($encoded, '-_', '+/');
    }
    $decoded = base64_decode($encoded, true);
    if (!is_string($decoded)) {
        throw CannotDecodeContent::invalidBase64String();
    }
    return $decoded;
}
