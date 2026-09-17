<?php
/**
 * vlucas_phpdotenv:SNIPPET_0074
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Parser/Lines.php
 * Linhas ......: 121-126
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the line in the file is a comment or whitespace.
 *
 * @param string $line
 *
 * @return bool
 */
private static function isCommentOrWhitespace(string $line)
{
    $line = \trim($line);
    return $line === '' || isset($line[0]) && $line[0] === '#';
}
