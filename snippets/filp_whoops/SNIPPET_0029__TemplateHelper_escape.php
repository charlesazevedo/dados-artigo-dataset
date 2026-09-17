<?php
/**
 * filp_whoops:SNIPPET_0029
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/TemplateHelper.php
 * Linhas ......: 58-77
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Escapes a string for output in an HTML document
 *
 * @param  string $raw
 * @return string
 */
public function escape($raw)
{
    $flags = ENT_QUOTES;
    // HHVM has all constants defined, but only ENT_IGNORE
    // works at the moment
    if (defined("ENT_SUBSTITUTE") && !defined("HHVM_VERSION")) {
        $flags |= ENT_SUBSTITUTE;
    } else {
        // This is for 5.3.
        // The documentation warns of a potential security issue,
        // but it seems it does not apply in our case, because
        // we do not blacklist anything anywhere.
        $flags |= ENT_IGNORE;
    }
    $raw = str_replace(chr(9), '    ', $raw);
    return htmlspecialchars($raw, $flags, "UTF-8");
}
