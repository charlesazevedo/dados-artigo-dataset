<?php
/**
 * vlucas_phpdotenv:SNIPPET_0065
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Parser/EntryParser.php
 * Linhas ......: 121-131
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Is the given variable name quoted?
 *
 * @param string $name
 *
 * @return bool
 */
private static function isQuotedName(string $name)
{
    if (Str::len($name) < 3) {
        return false;
    }
    $first = Str::substr($name, 0, 1);
    $last = Str::substr($name, -1, 1);
    return $first === '"' && $last === '"' || $first === '\'' && $last === '\'';
}
