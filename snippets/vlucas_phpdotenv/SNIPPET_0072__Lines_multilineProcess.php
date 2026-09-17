<?php
/**
 * vlucas_phpdotenv:SNIPPET_0072
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Parser/Lines.php
 * Linhas ......: 59-79
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Used to make all multiline variable process.
 *
 * @param bool     $multiline
 * @param string   $line
 * @param string[] $buffer
 *
 * @return array{bool,string, string[]}
 */
private static function multilineProcess(bool $multiline, string $line, array $buffer)
{
    $startsOnCurrentLine = $multiline ? false : self::looksLikeMultilineStart($line);
    // check if $line can be multiline variable
    if ($startsOnCurrentLine) {
        $multiline = true;
    }
    if ($multiline) {
        \array_push($buffer, $line);
        if (self::looksLikeMultilineStop($line, $startsOnCurrentLine)) {
            $multiline = false;
            $line = \implode("\n", $buffer);
            $buffer = [];
        }
    }
    return [$multiline, $line, $buffer];
}
