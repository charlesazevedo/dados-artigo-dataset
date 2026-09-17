<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0050
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Claims/Collection.php
 * Linhas ......: 103-115
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Ensure that the given claims array is keyed by the claim name.
 *
 * @param  mixed  $items
 * @return array
 */
private function sanitizeClaims($items)
{
    $claims = [];
    foreach ($items as $key => $value) {
        if (!is_string($key) && $value instanceof Claim) {
            $key = $value->getName();
        }
        $claims[$key] = $value;
    }
    return $claims;
}
