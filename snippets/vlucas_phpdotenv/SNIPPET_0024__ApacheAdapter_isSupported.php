<?php
/**
 * vlucas_phpdotenv:SNIPPET_0024
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/Adapter/ApacheAdapter.php
 * Linhas ......: 45-48
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determines if the adapter is supported.
 *
 * This happens if PHP is running as an Apache module.
 *
 * @return bool
 */
private static function isSupported()
{
    return \function_exists('apache_getenv') && \function_exists('apache_setenv');
}
