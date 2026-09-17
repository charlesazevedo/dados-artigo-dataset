<?php
/**
 * filp_whoops:SNIPPET_0006
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/Util/SystemFacadeTest.php
 * Linhas ......: 169-176
 * Tipo ........: function
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

function set_error_handler(callable $handler, $types = 'use-php-defaults')
{
    // Workaround for PHP 5.5
    if ($types === 'use-php-defaults') {
        $types = E_ALL | E_STRICT;
    }
    return SystemFacadeTest::delegate('set_error_handler', func_get_args());
}
