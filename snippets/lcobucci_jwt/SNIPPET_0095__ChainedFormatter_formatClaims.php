<?php
/**
 * lcobucci_jwt:SNIPPET_0095
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: src/Encoding/ChainedFormatter.php
 * Linhas ......: 29-36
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
    foreach ($this->formatters as $formatter) {
        $claims = $formatter->formatClaims($claims);
    }
    return $claims;
}
