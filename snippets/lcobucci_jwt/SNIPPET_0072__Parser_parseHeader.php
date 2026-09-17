<?php
/**
 * lcobucci_jwt:SNIPPET_0072
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Token/Parser.php
 * Linhas ......: 81-100
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Parses the header from a string
 *
 * @param non-empty-string $data
 *
 * @return array<non-empty-string, mixed>
 *
 * @throws UnsupportedHeaderFound When an invalid header is informed.
 * @throws InvalidTokenStructure  When parsed content isn't an array.
 */
private function parseHeader(string $data): array
{
    $header = $this->decoder->jsonDecode($this->decoder->base64UrlDecode($data));
    if (!is_array($header)) {
        throw InvalidTokenStructure::arrayExpected('headers');
    }
    $this->guardAgainstEmptyStringKeys($header, 'headers');
    if (array_key_exists('enc', $header)) {
        throw UnsupportedHeaderFound::encryption();
    }
    if (!array_key_exists('typ', $header)) {
        $header['typ'] = 'JWT';
    }
    return $header;
}
