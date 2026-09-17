<?php
/**
 * lcobucci_jwt:SNIPPET_0086
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Encoding/JoseEncoder.php
 * Linhas ......: 21-56
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * A utilitarian class that encodes and decodes data according to JOSE specifications
 */
final readonly class JoseEncoder implements Encoder, Decoder
{
    public function jsonEncode(mixed $data): string
    {
        try {
            return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw CannotEncodeContent::jsonIssues($exception);
        }
    }
    public function jsonDecode(string $json): mixed
    {
        try {
            return json_decode(json: $json, associative: true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw CannotDecodeContent::jsonIssues($exception);
        }
    }
    public function base64UrlEncode(string $data): string
    {
        return SodiumBase64Polyfill::bin2base64($data, SodiumBase64Polyfill::SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING);
    }
    public function base64UrlDecode(string $data): string
    {
        return SodiumBase64Polyfill::base642bin($data, SodiumBase64Polyfill::SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING);
    }
}
