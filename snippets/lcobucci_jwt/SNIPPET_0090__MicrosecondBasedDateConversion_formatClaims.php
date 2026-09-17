<?php
/**
 * lcobucci_jwt:SNIPPET_0090
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Encoding/MicrosecondBasedDateConversion.php
 * Linhas ......: 15-26
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @inheritdoc */
public function formatClaims(array $claims): array
{
    foreach (RegisteredClaims::DATE_CLAIMS as $claim) {
        if (!array_key_exists($claim, $claims)) {
            continue;
        }
        $claims[$claim] = $this->convertDate($claims[$claim]);
    }
    return $claims;
}
