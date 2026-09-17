<?php
/**
 * lcobucci_jwt:SNIPPET_0081
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/SodiumBase64Polyfill.php
 * Linhas ......: 63-74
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
