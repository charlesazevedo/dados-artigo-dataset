<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0015
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: php-templates/translations.php
 * Linhas ......: 73-105
 * Tipo ........: function
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

function vsCodeTranslationValue($key, $value, $file, $lines): ?array
{
    if (is_array($value)) {
        return null;
    }
    $lineNumber = 1;
    $keys = explode('.', $key);
    $currentKey = array_shift($keys);
    foreach ($lines as $line) {
        if (strpos($line[1], '"' . $currentKey . '"') !== false || strpos($line[1], "'" . $currentKey . "'") !== false) {
            $lineNumber = $line[0];
            $currentKey = array_shift($keys);
        }
        if ($currentKey === null) {
            break;
        }
    }
    return ['v' => $value, 'p' => $file, 'li' => $lineNumber, 'pa' => preg_match_all("/\\:([A-Za-z0-9_]+)/", $value, $matches) ? $matches[1] : []];
}
