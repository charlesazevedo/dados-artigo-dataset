<?php
/**
 * filp_whoops:SNIPPET_0039
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/SystemFacade.php
 * Linhas ......: 27-34
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param callable $handler
 * @param int      $types
 *
 * @return callable|null
 */
public function setErrorHandler(callable $handler, $types = 'use-php-defaults')
{
    // Since PHP 5.4 the constant E_ALL contains all errors (even E_STRICT)
    if ($types === 'use-php-defaults') {
        $types = E_ALL;
    }
    return set_error_handler($handler, $types);
}
