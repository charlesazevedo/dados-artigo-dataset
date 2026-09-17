<?php
/**
 * lcobucci_jwt:SNIPPET_0078
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/SodiumBase64Polyfill.php
 * Linhas ......: 19-98
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @internal */
final readonly class SodiumBase64Polyfill
{
    public const int SODIUM_BASE64_VARIANT_ORIGINAL = 1;
    public const int SODIUM_BASE64_VARIANT_ORIGINAL_NO_PADDING = 3;
    public const int SODIUM_BASE64_VARIANT_URLSAFE = 5;
    public const int SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING = 7;
    /** @return ($decoded is non-empty-string ? non-empty-string : string) */
    public static function bin2base64(string $decoded, int $variant): string
    {
        if (!function_exists('sodium_bin2base64')) {
            return self::bin2base64Fallback($decoded, $variant);
            // @codeCoverageIgnore
        }
        return sodium_bin2base64($decoded, $variant);
    }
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
    /**
     * @return ($encoded is non-empty-string ? non-empty-string : string)
     *
     * @throws CannotDecodeContent
     */
    public static function base642bin(string $encoded, int $variant): string
    {
        if (!function_exists('sodium_base642bin')) {
            return self::base642binFallback($encoded, $variant);
            // @codeCoverageIgnore
        }
        try {
            return sodium_base642bin($encoded, $variant, '');
        } catch (SodiumException) {
            throw CannotDecodeContent::invalidBase64String();
        }
    }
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
}
