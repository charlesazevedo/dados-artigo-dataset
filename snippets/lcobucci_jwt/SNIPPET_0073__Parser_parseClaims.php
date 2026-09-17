<?php
/**
 * lcobucci_jwt:SNIPPET_0073
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Token/Parser.php
 * Linhas ......: 111-134
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Parses the claim set from a string
 *
 * @param non-empty-string $data
 *
 * @return array<non-empty-string, mixed>
 *
 * @throws InvalidTokenStructure When parsed content isn't an array or contains non-parseable dates.
 */
private function parseClaims(string $data): array
{
    $claims = $this->decoder->jsonDecode($this->decoder->base64UrlDecode($data));
    if (!is_array($claims)) {
        throw InvalidTokenStructure::arrayExpected('claims');
    }
    $this->guardAgainstEmptyStringKeys($claims, 'claims');
    if (array_key_exists(RegisteredClaims::AUDIENCE, $claims)) {
        $claims[RegisteredClaims::AUDIENCE] = (array) $claims[RegisteredClaims::AUDIENCE];
    }
    foreach (RegisteredClaims::DATE_CLAIMS as $claim) {
        if (!array_key_exists($claim, $claims)) {
            continue;
        }
        $claims[$claim] = $this->convertDate($claims[$claim]);
    }
    return $claims;
}
