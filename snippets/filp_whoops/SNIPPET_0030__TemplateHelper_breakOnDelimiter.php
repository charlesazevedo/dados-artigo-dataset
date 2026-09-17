<?php
/**
 * filp_whoops:SNIPPET_0030
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/TemplateHelper.php
 * Linhas ......: 103-111
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Type Inconsistency, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Makes sure that the given string breaks on the delimiter.
 *
 * @param  string $delimiter
 * @param  string $s
 * @return string
 */
public function breakOnDelimiter($delimiter, $s)
{
    $parts = explode($delimiter, $s);
    foreach ($parts as &$part) {
        $part = '<span class="delimiter">' . $part . '</span>';
    }
    return implode($delimiter, $parts);
}
