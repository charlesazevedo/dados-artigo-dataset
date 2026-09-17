<?php
/**
 * lcobucci_jwt:SNIPPET_0096
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Encoding/UnifyAudience.php
 * Linhas ......: 13-29
 * Tipo ........: class
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final readonly class UnifyAudience implements ClaimsFormatter
{
    /** @inheritdoc */
    public function formatClaims(array $claims): array
    {
        if (!array_key_exists(RegisteredClaims::AUDIENCE, $claims) || count($claims[RegisteredClaims::AUDIENCE]) !== 1) {
            return $claims;
        }
        $claims[RegisteredClaims::AUDIENCE] = current($claims[RegisteredClaims::AUDIENCE]);
        return $claims;
    }
}
