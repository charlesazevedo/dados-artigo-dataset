<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0047
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1739-1746
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function flattenHeaders(array $httpHeaders): string
{
    $key = '';
    foreach ($httpHeaders as $name => $value) {
        $key .= "{$name}: {$value}" . PHP_EOL;
    }
    return trim($key);
}
