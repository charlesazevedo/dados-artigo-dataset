<?php
/**
 * vlucas_phpdotenv:SNIPPET_0019
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/Adapter/PutenvAdapter.php
 * Linhas ......: 43-46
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
 * @return bool
 */
private static function isSupported()
{
    return \function_exists('getenv') && \function_exists('putenv');
}
