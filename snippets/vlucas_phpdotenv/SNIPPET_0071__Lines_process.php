<?php
/**
 * vlucas_phpdotenv:SNIPPET_0071
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Parser/Lines.php
 * Linhas ......: 33-48
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Process the array of lines of environment variables.
 *
 * This will produce an array of raw entries, one per variable.
 *
 * @param string[] $lines
 *
 * @return string[]
 */
public static function process(array $lines)
{
    $output = [];
    $multiline = false;
    $multilineBuffer = [];
    foreach ($lines as $line) {
        [$multiline, $line, $multilineBuffer] = self::multilineProcess($multiline, $line, $multilineBuffer);
        if (!$multiline && !self::isCommentOrWhitespace($line)) {
            $output[] = $line;
        }
    }
    return $output;
}
