<?php
/**
 * vlucas_phpdotenv:SNIPPET_0073
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Parser/Lines.php
 * Linhas ......: 103-112
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the given line can be the start of a multiline variable.
 *
 * @param string $line
 * @param bool   $started
 *
 * @return bool
 */
private static function looksLikeMultilineStop(string $line, bool $started)
{
    if ($line === '"') {
        return true;
    }
    return Regex::occurrences('/(?=([^\\\\]"))/', \str_replace('\\\\', '', $line))->map(static function (int $count) use ($started) {
        return $started ? $count > 1 : $count >= 1;
    })->success()->getOrElse(false);
}
